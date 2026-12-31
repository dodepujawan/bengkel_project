<?php

namespace App\Services;

use App\Models\AccountingSetting;
use App\Models\SparePart;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockOpnameService
{
    public function latestPostedPurchaseUnitCostCents(int $sparePartId): ?int
    {
        $item = DB::table('purchase_items')
            ->join('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->where('purchase_items.spare_part_id', $sparePartId)
            ->where('purchases.status', 'posted')
            ->where('purchase_items.quantity', '>', 0)
            ->where('purchase_items.subtotal', '>', 0)
            ->orderByDesc('purchases.posted_at')
            ->orderByDesc('purchase_items.id')
            ->select(['purchase_items.quantity', 'purchase_items.subtotal'])
            ->first();

        if (! $item) {
            return null;
        }

        return (int) round(((float) $item->subtotal * 100) / (int) $item->quantity);
    }

    public function reconcile(
        int $sparePartId,
        int $physicalQuantity,
        int $systemStockSnapshot,
        ?string $fallbackUnitCost,
        ?string $reference,
        ?string $notes,
        int $userId,
    ): ?StockMovement {
        return DB::transaction(function () use ($sparePartId, $physicalQuantity, $systemStockSnapshot, $fallbackUnitCost, $reference, $notes, $userId) {
            $part = SparePart::query()->lockForUpdate()->findOrFail($sparePartId);
            $accounting = AccountingSetting::query()->first();
            if (! $accounting) {
                throw ValidationException::withMessages(['accounting' => 'Atur tanggal mulai pembukuan terlebih dahulu.']);
            }
            if ($part->stock !== $systemStockSnapshot) {
                throw ValidationException::withMessages([
                    'lines' => "Stok sistem {$part->name} berubah setelah opname dimulai. Muat ulang dan hitung ulang barang tersebut.",
                ]);
            }

            $fifo = app(FifoInventoryService::class);
            $layerQuantity = $fifo->availableQuantity($part->id);
            if ($layerQuantity !== $part->stock) {
                throw ValidationException::withMessages([
                    'lines' => "Stok FIFO {$part->name} ({$layerQuantity}) tidak sama dengan stok master ({$part->stock}). Selesaikan rekonsiliasi FIFO sebelum opname.",
                ]);
            }

            $difference = $physicalQuantity - $part->stock;
            if ($difference === 0) {
                if (! $part->fifo_opening_confirmed) {
                    $part->update(['fifo_opening_confirmed' => true]);
                }

                return null;
            }

            $movementQuantity = abs($difference);
            $valueCents = 0;
            if ($difference > 0) {
                $unitCostCents = $this->latestPostedPurchaseUnitCostCents($part->id)
                    ?? ($fallbackUnitCost === null ? null : $fifo->cents($fallbackUnitCost));
                if ($unitCostCents === null || $unitCostCents < 1) {
                    throw ValidationException::withMessages([
                        'lines' => "Tidak ada riwayat pembelian posted untuk {$part->name}. Isi biaya fallback untuk surplus stok.",
                    ]);
                }
                if ($unitCostCents > intdiv(99999999999999, $movementQuantity)) {
                    throw ValidationException::withMessages(['lines' => "Nilai surplus {$part->name} melebihi batas transaksi."]);
                }

                $valueCents = $unitCostCents * $movementQuantity;
                $part->update([
                    'stock' => $physicalQuantity,
                    'fifo_opening_confirmed' => true,
                ]);
                $movement = $part->movements()->create([
                    'type' => 'opname',
                    'quantity' => $movementQuantity,
                    'stock_before' => $systemStockSnapshot,
                    'stock_after' => $physicalQuantity,
                    'reference' => $reference ?: 'Stock opname',
                    'notes' => trim(implode(' ', array_filter([
                        $notes,
                        'Surplus; biaya unit '.$fifo->money($unitCostCents).'.',
                    ]))) ?: null,
                ]);
                $fifo->receive($part->id, 'stock_opname', $movement->id, $movementQuantity, $valueCents, now());

                app(AccountingService::class)->post(
                    now()->toDateString(),
                    'OPN-'.$movement->id,
                    'Surplus stock opname '.$part->sku,
                    'stock_opname',
                    $movement->id,
                    $userId,
                    [
                        ['account' => '12000000', 'debit' => $valueCents],
                        ['account' => '42000000', 'credit' => $valueCents],
                    ],
                );

                return $movement;
            }

            $consumption = $fifo->consume($part->id, $movementQuantity, null, now());
            $valueCents = $consumption['cost_cents'];
            $part->update([
                'stock' => $physicalQuantity,
                'fifo_opening_confirmed' => true,
            ]);
            $movement = $part->movements()->create([
                'type' => 'opname',
                'quantity' => $movementQuantity,
                'stock_before' => $systemStockSnapshot,
                'stock_after' => $physicalQuantity,
                'reference' => $reference ?: 'Stock opname',
                'notes' => trim(implode(' ', array_filter([
                    $notes,
                    'Defisit; nilai FIFO '.$fifo->money($valueCents).'.',
                ]))) ?: null,
            ]);

            if ($valueCents > 0) {
                app(AccountingService::class)->post(
                    now()->toDateString(),
                    'OPN-'.$movement->id,
                    'Defisit stock opname '.$part->sku,
                    'stock_opname',
                    $movement->id,
                    $userId,
                    [
                        ['account' => '62000000', 'debit' => $valueCents],
                        ['account' => '12000000', 'credit' => $valueCents],
                    ],
                );
            }

            return $movement;
        });
    }
}
