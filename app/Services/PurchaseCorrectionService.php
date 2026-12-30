<?php

namespace App\Services;

use App\Models\AccountingSetting;
use App\Models\InventoryCostLayer;
use App\Models\JournalEntry;
use App\Models\Purchase;
use App\Models\PurchaseCorrection;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturn;
use App\Models\SaleItemFifoAllocation;
use App\Models\SparePart;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseCorrectionService
{
    public function unavailableReason(Purchase $purchase): ?string
    {
        if ($purchase->status !== 'posted'
            || ! JournalEntry::query()->where('source_type', 'purchase')->where('source_id', $purchase->id)->exists()) {
            return 'Koreksi hanya dapat dibuat dari pembelian yang sudah diposting dalam pembukuan.';
        }

        if (PurchaseReturn::query()->where('purchase_id', $purchase->id)->exists()) {
            return 'Pembelian ini sudah memiliki retur. Koreksi invoice tidak tersedia setelah retur diposting.';
        }

        $items = $purchase->items()->get();
        $layers = InventoryCostLayer::query()
            ->where('source_type', 'purchase')
            ->whereIn('source_id', $items->pluck('id'))
            ->get()
            ->keyBy('source_id');

        foreach ($items as $item) {
            $layer = $layers->get($item->id);
            if (! $layer) {
                return 'Layer FIFO invoice tidak ditemukan; koreksi otomatis ditolak agar stok tetap akurat.';
            }
            if (SaleItemFifoAllocation::query()->where('inventory_cost_layer_id', $layer->id)->exists()) {
                return 'Stok dari invoice ini sudah dipakai transaksi penjualan. Koreksi otomatis ditolak agar HPP penjualan posted tidak berubah.';
            }
            if ((int) $layer->quantity_received !== (int) $item->quantity
                || (int) $layer->quantity_remaining !== (int) $item->quantity) {
                return 'Sisa layer FIFO invoice tidak utuh. Koreksi otomatis hanya tersedia sebelum stok invoice dipakai atau diretur.';
            }
        }

        return null;
    }

    public function correct(Purchase $purchase, array $data, int $userId): PurchaseCorrection
    {
        return DB::transaction(function () use ($purchase, $data, $userId) {
            $lockedPurchase = Purchase::query()->lockForUpdate()->findOrFail($purchase->id);
            if (! AccountingSetting::query()->exists()) {
                throw ValidationException::withMessages(['purchase' => 'Pembukuan belum aktif.']);
            }
            if ($reason = $this->unavailableReason($lockedPurchase)) {
                throw ValidationException::withMessages(['purchase' => $reason]);
            }

            $items = $lockedPurchase->items()->orderBy('id')->lockForUpdate()->get();
            $submitted = collect($data['items'])->keyBy(fn (array $line) => (int) $line['purchase_item_id']);
            if ($submitted->count() !== $items->count()
                || $submitted->keys()->sort()->values()->all() !== $items->pluck('id')->sort()->values()->all()) {
                throw ValidationException::withMessages(['items' => 'Baris koreksi tidak sesuai dengan invoice. Muat ulang halaman ini.']);
            }

            $layers = InventoryCostLayer::query()
                ->where('source_type', 'purchase')
                ->whereIn('source_id', $items->pluck('id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('source_id');
            $partIds = $items->pluck('spare_part_id')->unique()->sort()->values();
            $parts = SparePart::query()->whereIn('id', $partIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            $maximumCents = 99999999999999;
            $lineSubtotalCents = 0;
            $lines = [];
            $quantityDeltasByPart = [];
            foreach ($items as $item) {
                $input = $submitted->get($item->id);
                $quantity = (int) $input['quantity'];
                $unitCostCents = (int) round((float) $input['unit_cost'] * 100);
                if ($quantity > 0 && $unitCostCents > intdiv($maximumCents, $quantity)) {
                    throw ValidationException::withMessages(['items' => "Subtotal barang {$item->name} melebihi batas nilai transaksi."]);
                }

                $grossCents = $unitCostCents * $quantity;
                $discountCents = (int) round($grossCents * (float) $item->discount_percent / 100);
                $subtotalCents = $grossCents - $discountCents;
                if ($lineSubtotalCents > $maximumCents - $subtotalCents) {
                    throw ValidationException::withMessages(['items' => 'Total pembelian melebihi batas nilai transaksi.']);
                }
                $lineSubtotalCents += $subtotalCents;
                $quantityDeltasByPart[$item->spare_part_id] = ($quantityDeltasByPart[$item->spare_part_id] ?? 0) + $quantity - (int) $item->quantity;
                $lines[] = [
                    'item' => $item,
                    'quantity' => $quantity,
                    'unit_cost_cents' => $unitCostCents,
                    'discount_cents' => $discountCents,
                    'subtotal_cents' => $subtotalCents,
                ];
            }

            $taxMode = $lockedPurchase->tax_mode;
            $subtotalCents = $taxMode === 'include'
                ? intdiv($lineSubtotalCents * 100 + intdiv(111, 2), 111)
                : $lineSubtotalCents;
            $taxCents = match ($taxMode) {
                'exclude' => intdiv($subtotalCents * 11 + 50, 100),
                'include' => $lineSubtotalCents - $subtotalCents,
                default => 0,
            };
            $totalCents = $taxMode === 'exclude' ? $subtotalCents + $taxCents : $lineSubtotalCents;
            if ($totalCents > $maximumCents) {
                throw ValidationException::withMessages(['items' => 'Total pembelian termasuk PPN melebihi batas transaksi.']);
            }

            $oldSubtotalCents = app(AccountingService::class)->cents($lockedPurchase->subtotal);
            $oldTaxCents = app(AccountingService::class)->cents($lockedPurchase->tax_amount);
            $oldTotalCents = app(AccountingService::class)->cents($lockedPurchase->total);
            if ($subtotalCents === $oldSubtotalCents && $taxCents === $oldTaxCents
                && collect($lines)->every(fn (array $line) => $line['quantity'] === (int) $line['item']->quantity
                    && $line['unit_cost_cents'] === app(AccountingService::class)->cents($line['item']->unit_cost))) {
                throw ValidationException::withMessages(['items' => 'Tidak ada perubahan pada qty atau harga pembelian.']);
            }

            foreach ($quantityDeltasByPart as $partId => $delta) {
                $part = $parts->get($partId);
                if (! $part || (int) $part->stock + $delta < 0 || (int) $part->stock + $delta > 4294967295) {
                    throw ValidationException::withMessages(['items' => 'Perubahan qty akan membuat stok barang tidak valid.']);
                }
            }

            $lineValuesTotal = array_sum(array_column($lines, 'subtotal_cents'));
            $allocatedCents = 0;
            foreach ($lines as $index => &$line) {
                $line['inventory_cents'] = $index === array_key_last($lines)
                    ? $subtotalCents - $allocatedCents
                    : ($lineValuesTotal > 0 ? (int) round($subtotalCents * $line['subtotal_cents'] / $lineValuesTotal) : 0);
                $allocatedCents += $line['inventory_cents'];
            }
            unset($line);

            $accounting = app(AccountingService::class);
            $correction = PurchaseCorrection::query()->create([
                'purchase_id' => $lockedPurchase->id,
                'correction_date' => $data['correction_date'],
                'subtotal_before' => $accounting->money($oldSubtotalCents),
                'subtotal_after' => $accounting->money($subtotalCents),
                'tax_before' => $accounting->money($oldTaxCents),
                'tax_after' => $accounting->money($taxCents),
                'total_before' => $accounting->money($oldTotalCents),
                'total_after' => $accounting->money($totalCents),
                'reason' => $data['reason'],
                'user_id' => $userId,
            ]);
            $number = 'KPB'.now()->format('y').str_pad((string) $correction->id, 7, '0', STR_PAD_LEFT);
            $correction->update(['number' => $number]);

            $stockDeltas = [];
            foreach ($lines as $line) {
                /** @var PurchaseItem $item */
                $item = $line['item'];
                $layer = $layers->get($item->id);
                if (! $layer || (int) $layer->quantity_remaining !== (int) $item->quantity) {
                    throw ValidationException::withMessages(['items' => "Layer FIFO {$item->name} berubah. Muat ulang dan periksa stok sebelum mengoreksi."]);
                }

                $oldQuantity = (int) $item->quantity;
                $oldUnitCost = $item->unit_cost;
                $oldSubtotal = $item->subtotal;
                $item->update([
                    'quantity' => $line['quantity'],
                    'unit_cost' => $accounting->money($line['unit_cost_cents']),
                    'discount_amount' => $accounting->money($line['discount_cents']),
                    'subtotal' => $accounting->money($line['subtotal_cents']),
                ]);
                $layer->update([
                    'quantity_received' => $line['quantity'],
                    'quantity_remaining' => $line['quantity'],
                    'value_remaining' => $accounting->money($line['inventory_cents']),
                ]);
                $correction->items()->create([
                    'purchase_item_id' => $item->id,
                    'quantity_before' => $oldQuantity,
                    'quantity_after' => $line['quantity'],
                    'unit_cost_before' => $oldUnitCost,
                    'unit_cost_after' => $accounting->money($line['unit_cost_cents']),
                    'subtotal_before' => $oldSubtotal,
                    'subtotal_after' => $accounting->money($line['subtotal_cents']),
                ]);
                $stockDeltas[$item->spare_part_id] = ($stockDeltas[$item->spare_part_id] ?? 0)
                    + $line['quantity'] - $oldQuantity;
            }

            foreach ($stockDeltas as $partId => $delta) {
                if ($delta === 0) {
                    continue;
                }
                $part = $parts->get($partId);
                $before = (int) $part->stock;
                $after = $before + $delta;
                $part->update(['stock' => $after]);
                $part->movements()->create([
                    'type' => $delta > 0 ? 'masuk' : 'opname',
                    'quantity' => abs($delta),
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference' => $number,
                    'notes' => 'Koreksi pembelian '.$lockedPurchase->number,
                ]);
            }

            $lockedPurchase->update([
                'subtotal' => $accounting->money($subtotalCents),
                'tax_amount' => $accounting->money($taxCents),
                'total' => $accounting->money($totalCents),
            ]);

            $deltaSubtotal = $subtotalCents - $oldSubtotalCents;
            $deltaTax = $taxCents - $oldTaxCents;
            $deltaTotal = $totalCents - $oldTotalCents;
            $journalLines = [];
            if ($deltaTotal > 0) {
                if ($deltaSubtotal > 0) $journalLines[] = ['account' => '12000000', 'debit' => $deltaSubtotal];
                if ($deltaTax > 0) $journalLines[] = ['account' => '13000000', 'debit' => $deltaTax];
                $refundApplied = min($deltaTotal, max(0, $accounting->cents($lockedPurchase->paid) - $oldTotalCents));
                if ($refundApplied > 0) $journalLines[] = ['account' => '11300000', 'credit' => $refundApplied];
                if ($deltaTotal > $refundApplied) $journalLines[] = ['account' => '21000000', 'credit' => $deltaTotal - $refundApplied];
            } elseif ($deltaTotal < 0) {
                if ($deltaSubtotal < 0) $journalLines[] = ['account' => '12000000', 'credit' => -$deltaSubtotal];
                if ($deltaTax < 0) $journalLines[] = ['account' => '13000000', 'credit' => -$deltaTax];
                $reduction = -$deltaTotal;
                $payableReduced = min($reduction, max(0, $oldTotalCents - $accounting->cents($lockedPurchase->paid)));
                if ($payableReduced > 0) $journalLines[] = ['account' => '21000000', 'debit' => $payableReduced];
                if ($reduction > $payableReduced) $journalLines[] = ['account' => '11300000', 'debit' => $reduction - $payableReduced];
            }

            if ($journalLines !== []) {
                $entry = $accounting->post(
                    $data['correction_date'],
                    $number,
                    'Koreksi pembelian '.$lockedPurchase->number,
                    'purchase_correction',
                    $correction->id,
                    $userId,
                    $journalLines,
                );
                $correction->update(['journal_entry_id' => $entry->id]);
            }

            return $correction->fresh(['items.purchaseItem']);
        });
    }
}
