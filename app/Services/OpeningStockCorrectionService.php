<?php

namespace App\Services;

use App\Models\AccountingSetting;
use App\Models\InventoryCostLayer;
use App\Models\JournalEntry;
use App\Models\OpeningStockBatch;
use App\Models\OpeningStockCorrection;
use App\Models\PurchaseItem;
use App\Models\SaleItem;
use App\Models\SparePart;
use App\Models\StockMovement;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OpeningStockCorrectionService
{
    public const TYPES = ['qty_naik', 'qty_turun', 'harga_pokok'];

    public function unpostBatch(OpeningStockBatch $batch, int $userId): void
    {
        DB::transaction(function () use ($batch, $userId) {
            $lockedBatch = OpeningStockBatch::query()
                ->whereKey($batch->id)
                ->where('user_id', $userId)
                ->where('status', 'posted')
                ->lockForUpdate()
                ->firstOrFail();

            $lines = array_values((array) $lockedBatch->lines);
            $existingPartIds = [];
            $newSkus = [];
            foreach ($lines as $line) {
                if (! empty($line['part_id'])) {
                    $existingPartIds[] = (int) $line['part_id'];
                } elseif (trim((string) ($line['sku'] ?? '')) !== '') {
                    $newSkus[] = mb_strtolower(trim((string) $line['sku']));
                }
            }
            $existingPartIds = array_values(array_unique($existingPartIds));

            $newParts = [];
            foreach (array_unique($newSkus) as $sku) {
                $part = SparePart::query()->whereRaw('LOWER(sku) = ?', [$sku])->first();
                if ($part) {
                    $newParts[] = $part;
                }
            }
            $allPartIds = array_values(array_unique(array_merge(
                $existingPartIds,
                array_map(fn (SparePart $part) => $part->id, $newParts),
            )));

            if ($allPartIds === []) {
                throw ValidationException::withMessages(['batch' => 'Batch tidak memiliki barang yang dapat dibatalkan.']);
            }

            if (SaleItem::query()->where('item_type', 'part')->whereIn('spare_part_id', $allPartIds)->exists()
                || PurchaseItem::query()->whereIn('spare_part_id', $allPartIds)->exists()
                || OpeningStockCorrection::query()->where('batch_id', $lockedBatch->id)->exists()
                || OpeningStockCorrection::query()->whereIn('part_id', $allPartIds)->exists()) {
                throw ValidationException::withMessages(['batch' => 'Barang pada batch ini sudah dipakai transaksi atau koreksi. Batch posted tidak dapat dibatalkan; gunakan Koreksi Saldo Awal.']);
            }

            $parts = SparePart::query()->whereIn('id', $allPartIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            foreach ($allPartIds as $partId) {
                $part = $parts->get($partId);
                if (! $part) {
                    throw ValidationException::withMessages(['batch' => 'Barang pada batch sudah tidak tersedia.']);
                }
                $otherMovements = StockMovement::query()
                    ->where('spare_part_id', $partId)
                    ->where(fn ($query) => $query
                        ->where(fn ($q) => $q->where('reference', '!=', 'Saldo awal batch')->where('reference', 'not like', 'OSB%'))
                        ->orWhereNull('notes')
                        ->orWhere('notes', '!=', 'Saldo awal batch untuk '.$part->sku))
                    ->exists();
                $otherLayers = InventoryCostLayer::query()
                    ->where('spare_part_id', $partId)
                    ->where('source_type', '!=', 'staged_opening_batch')
                    ->exists();
                if ($otherMovements || $otherLayers) {
                    throw ValidationException::withMessages(['batch' => "Barang {$part->name} sudah memiliki mutasi atau layer lain. Gunakan Koreksi Saldo Awal."]);
                }
            }

            $movements = StockMovement::query()
                ->whereIn('spare_part_id', $allPartIds)
                ->where(fn ($query) => $query->where('reference', 'Saldo awal batch')->orWhere('reference', 'like', 'OSB%'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get();
            $movementIds = $movements->pluck('id')->all();

            JournalEntry::query()
                ->where('source_type', 'opening_stock_batch')
                ->where('source_id', $lockedBatch->id)
                ->delete();
            InventoryCostLayer::query()
                ->where('source_type', 'staged_opening_batch')
                ->whereIn('source_id', $movementIds)
                ->delete();
            StockMovement::query()->whereIn('id', $movementIds)->delete();

            foreach ($movements as $movement) {
                $part = $parts->get($movement->spare_part_id);
                if (! $part) {
                    continue;
                }
                $isNewSku = in_array(mb_strtolower($part->sku), array_unique($newSkus), true);
                if ($isNewSku) {
                    $part->delete();
                } else {
                    $part->update([
                        'stock' => $movement->stock_before,
                        'fifo_opening_confirmed' => false,
                    ]);
                }
            }

            $lockedBatch->update([
                'status' => 'draft',
                'transaction_number' => null,
                'posted_at' => null,
                'posted_by' => null,
            ]);
        });
    }

    public function correct(
        OpeningStockBatch $batch,
        SparePart $part,
        string $type,
        int $quantity,
        ?string $unitCost,
        string $reason,
        string $correctionDate,
        int $userId,
    ): OpeningStockCorrection {
        if (! in_array($type, self::TYPES, true)) {
            throw ValidationException::withMessages(['type' => 'Jenis koreksi tidak dikenali.']);
        }

        return DB::transaction(function () use ($batch, $part, $type, $quantity, $unitCost, $reason, $correctionDate, $userId) {
            $lockedBatch = OpeningStockBatch::query()
                ->whereKey($batch->id)
                ->where('status', 'posted')
                ->lockForUpdate()
                ->firstOrFail();
            $lockedPart = SparePart::query()->whereKey($part->id)->lockForUpdate()->firstOrFail();
            $setting = AccountingSetting::query()->lockForUpdate()->first();
            if (! $setting) {
                throw ValidationException::withMessages(['accounting' => 'Pembukuan belum aktif.']);
            }

            $line = collect((array) $lockedBatch->lines)
                ->first(fn ($row) => (int) ($row['part_id'] ?? 0) === $lockedPart->id);
            if (! $line) {
                throw ValidationException::withMessages(['part_id' => 'Barang ini bukan bagian dari batch yang dipilih.']);
            }

            $postedUnitCostCents = (int) round((float) ($line['unit_cost'] ?? 0) * 100);
            if ($postedUnitCostCents < 1) {
                throw ValidationException::withMessages(['part_id' => 'Harga pokok batch asal tidak valid.']);
            }

            $movement = StockMovement::query()
                ->where('spare_part_id', $lockedPart->id)
                ->where(fn ($query) => $query->where('reference', 'Saldo awal batch')->orWhere('reference', 'like', 'OSB%'))
                ->where('notes', 'Saldo awal batch untuk '.$lockedPart->sku)
                ->orderBy('id')
                ->first();
            $layer = $movement
                ? InventoryCostLayer::query()
                    ->where('source_type', 'staged_opening_batch')
                    ->where('source_id', $movement->id)
                    ->lockForUpdate()
                    ->first()
                : null;
            if (! $layer) {
                throw ValidationException::withMessages(['part_id' => 'Layer saldo awal batch untuk barang ini tidak ditemukan.']);
            }

            $fifo = app(FifoInventoryService::class);
            $accounting = app(AccountingService::class);
            $number = $this->nextCorrectionNumber();
            $description = 'Koreksi saldo awal '.$lockedBatch->transaction_number.' · '.$lockedPart->sku;

            $stockBefore = (int) $lockedPart->stock;
            $remainingQty = (int) $layer->quantity_remaining;
            $remainingValueCents = $fifo->cents($layer->value_remaining);
            $newStock = $stockBefore;
            $deltaQuantity = null;
            $oldValue = $stockBefore;
            $newValue = $stockBefore;
            $deltaAmountCents = 0;
            $journalLines = [];
            $layerAction = null;
            $stockMovementType = null;
            $stockMovementQuantity = 0;

            if ($type === 'qty_naik') {
                if ($quantity < 1) {
                    throw ValidationException::withMessages(['quantity' => 'Jumlah penambahan harus lebih dari nol.']);
                }
                $valueCents = $postedUnitCostCents * $quantity;
                if ($valueCents > intdiv(99999999999999, 1)) {
                    throw ValidationException::withMessages(['quantity' => 'Nilai koreksi melebihi batas transaksi.']);
                }
                if ($stockBefore + $quantity > 4294967295) {
                    throw ValidationException::withMessages(['quantity' => 'Stok setelah koreksi melebihi kapasitas.']);
                }
                $newStock = $stockBefore + $quantity;
                $deltaQuantity = $quantity;
                $newValue = $newStock;
                $deltaAmountCents = $valueCents;
                $layerAction = null;
                $stockMovementType = 'masuk';
                $stockMovementQuantity = $quantity;
                $journalLines = [
                    ['account' => '12000000', 'debit' => $valueCents],
                    ['account' => '39000000', 'credit' => $valueCents],
                ];
            } elseif ($type === 'qty_turun') {
                if ($quantity < 1) {
                    throw ValidationException::withMessages(['quantity' => 'Jumlah pengurangan harus lebih dari nol.']);
                }
                if ($quantity > $remainingQty || $quantity > $stockBefore) {
                    throw ValidationException::withMessages(['quantity' => "Sisa layer saldo awal {$lockedPart->name} hanya {$remainingQty} unit. Pengurangan melebihi sisa yang belum terpakai; alokasi penjualan yang sudah ada tidak dapat diubah."]);
                }
                $takenValueCents = $quantity === $remainingQty
                    ? $remainingValueCents
                    : (int) round($remainingValueCents * $quantity / $remainingQty);
                $newStock = $stockBefore - $quantity;
                $deltaQuantity = $quantity;
                $newValue = $newStock;
                $deltaAmountCents = -$takenValueCents;
                $layerAction = ['quantity' => -$quantity, 'value_cents' => -$takenValueCents];
                $stockMovementType = 'opname';
                $stockMovementQuantity = $quantity;
                $journalLines = [
                    ['account' => '39000000', 'debit' => $takenValueCents],
                    ['account' => '12000000', 'credit' => $takenValueCents],
                ];
            } else {
                $newUnitCostCents = (int) round((float) $unitCost * 100);
                if ($newUnitCostCents < 1 || $newUnitCostCents > 999999999999) {
                    throw ValidationException::withMessages(['unit_cost' => 'Harga pokok koreksi harus lebih dari nol.']);
                }
                if ($remainingQty < 1) {
                    throw ValidationException::withMessages(['part_id' => "Sisa layer saldo awal {$lockedPart->name} sudah habis; tidak ada nilai persediaan yang dapat disesuaikan."]);
                }
                $newValueCents = $newUnitCostCents * $remainingQty;
                if ($newValueCents > 99999999999999) {
                    throw ValidationException::withMessages(['unit_cost' => 'Nilai persediaan setelah koreksi melebihi batas transaksi.']);
                }
                $deltaAmountCents = $newValueCents - $remainingValueCents;
                if ($deltaAmountCents === 0) {
                    throw ValidationException::withMessages(['unit_cost' => 'Harga pokok koreksi sama dengan nilai yang tercatat; tidak ada perubahan.']);
                }
                $oldValue = $accounting->money($postedUnitCostCents);
                $newValue = $accounting->money($newUnitCostCents);
                $deltaQuantity = $remainingQty;
                $layerAction = ['quantity' => 0, 'value_cents' => 0, 'replace_remaining' => $remainingQty, 'replace_value_cents' => $newValueCents];
                $journalLines = $deltaAmountCents > 0
                    ? [['account' => '12000000', 'debit' => $deltaAmountCents], ['account' => '39000000', 'credit' => $deltaAmountCents]]
                    : [['account' => '39000000', 'debit' => -$deltaAmountCents], ['account' => '12000000', 'credit' => -$deltaAmountCents]];
            }

            $correction = OpeningStockCorrection::query()->create([
                'number' => $number,
                'batch_id' => $lockedBatch->id,
                'part_id' => $lockedPart->id,
                'type' => $type,
                'old_value' => $oldValue,
                'new_value' => $newValue,
                'delta_quantity' => $deltaQuantity,
                'delta_amount' => $accounting->money($deltaAmountCents),
                'reason' => $reason,
                'correction_date' => $correctionDate,
                'user_id' => $userId,
            ]);

            if ($stockMovementType !== null) {
                $lockedPart->update(['stock' => $newStock]);
                $stockMovement = $lockedPart->movements()->create([
                    'type' => $stockMovementType,
                    'quantity' => $stockMovementQuantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $newStock,
                    'reference' => $number,
                    'notes' => $description,
                ]);
            }

            if ($layerAction !== null && $layerAction['quantity'] !== 0) {
                $layer->update([
                    'quantity_remaining' => $remainingQty + $layerAction['quantity'],
                    'value_remaining' => $fifo->money($remainingValueCents + $layerAction['value_cents']),
                ]);
            }
            $effectiveDate = Carbon::parse($correctionDate)->startOfDay();
            if (isset($layerAction['replace_remaining'])) {
                $layer->update([
                    'quantity_remaining' => 0,
                    'value_remaining' => $fifo->money(0),
                ]);
                $fifo->receive(
                    $lockedPart->id,
                    'opening_stock_correction',
                    $correction->id,
                    $layerAction['replace_remaining'],
                    $layerAction['replace_value_cents'],
                    $effectiveDate,
                );
            } elseif ($type === 'qty_naik') {
                $fifo->receive(
                    $lockedPart->id,
                    'opening_stock_correction',
                    $correction->id,
                    $quantity,
                    $valueCents,
                    $effectiveDate,
                );
            }

            $entry = $accounting->post(
                $correctionDate,
                $number,
                $description,
                'opening_stock_correction',
                $correction->id,
                $userId,
                $journalLines,
            );
            $correction->update(['journal_entry_id' => $entry->id]);

            return $correction->fresh();
        });
    }

    private function nextCorrectionNumber(): string
    {
        $year = (int) now()->format('Y');
        DB::table('opening_stock_correction_number_sequences')->insertOrIgnore([
            'year' => $year,
            'last_number' => 0,
        ]);
        $sequence = DB::table('opening_stock_correction_number_sequences')->where('year', $year)->lockForUpdate()->first();
        if ($sequence->last_number >= 9999999) {
            throw ValidationException::withMessages(['number' => 'Nomor koreksi saldo awal tahun ini sudah mencapai batas.']);
        }
        $nextNumber = (int) $sequence->last_number + 1;
        DB::table('opening_stock_correction_number_sequences')->where('year', $year)->update(['last_number' => $nextNumber]);

        return 'KOS'.now()->format('y').str_pad((string) $nextNumber, 7, '0', STR_PAD_LEFT);
    }
}
