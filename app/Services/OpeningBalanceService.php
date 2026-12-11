<?php

namespace App\Services;

use App\Models\AccountingSetting;
use App\Models\SaleItem;
use App\Models\SparePart;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OpeningBalanceService
{
    /**
     * Catat (atau konfirmasi) saldo awal persediaan sebuah spare part.
     *
     * Menambah $additionalQuantity unit pada stok, membentuk layer biaya FIFO
     * untuk seluruh stok lama yang belum berlayer, serta membukukan jurnal
     * saldo awal (debit 12000000 / kredit 39000000) bila akuntansi sudah aktif.
     */
    public function record(SparePart $sparePart, int $additionalQuantity, string|float $unitCost, int $userId): void
    {
        DB::transaction(function () use ($sparePart, $additionalQuantity, $unitCost, $userId) {
            $part = SparePart::query()->lockForUpdate()->findOrFail($sparePart->id);
            $hasPendingSale = SaleItem::query()
                ->where('item_type', 'part')
                ->where('spare_part_id', $part->id)
                ->whereHas('sale', fn ($query) => $query
                    ->where('status', 'finished')
                    ->where('stock_status', 'PENDING'))
                ->exists();
            if ($part->fifo_opening_confirmed && (! $hasPendingSale || $additionalQuantity < 1)) {
                throw ValidationException::withMessages(['opening' => "Saldo FIFO {$part->name} sudah dikonfirmasi. Stok tambahan hanya dapat dimasukkan untuk memenuhi invoice pending."]);
            }
            $setting = AccountingSetting::query()->first();
            if (! $setting) {
                throw ValidationException::withMessages(['accounting' => 'Atur tanggal mulai pembukuan terlebih dahulu.']);
            }

            $fifo = app(FifoInventoryService::class);
            $unlayeredQuantity = max(0, $part->stock - $fifo->availableQuantity($part->id));
            $openingQuantity = $unlayeredQuantity + $additionalQuantity;
            if ($openingQuantity === 0 && $hasPendingSale) {
                throw ValidationException::withMessages(['additional_quantity' => 'Invoice barang ini masih pending. Masukkan saldo lama yang benar sebelum mengonfirmasi stok nol.']);
            }
            $newStock = $part->stock + $additionalQuantity;
            if ($newStock > 4294967295) {
                throw ValidationException::withMessages(['additional_quantity' => 'Stok melebihi kapasitas.']);
            }

            $valueCents = 0;
            $movement = null;
            if ($openingQuantity > 0) {
                $unitCostCents = $fifo->cents($unitCost);
                if ($unitCostCents < 1) {
                    throw ValidationException::withMessages(['unit_cost' => 'Harga pokok harus lebih dari nol untuk saldo stok yang memiliki jumlah.']);
                }
                if ($unitCostCents > intdiv(99999999999999, $openingQuantity)) {
                    throw ValidationException::withMessages(['unit_cost' => 'Nilai saldo awal melebihi batas transaksi.']);
                }
                $valueCents = $unitCostCents * $openingQuantity;
                $before = $part->stock;
                if ($additionalQuantity > 0) {
                    $part->update(['stock' => $newStock]);
                }
                $movement = $part->movements()->create([
                    'type' => $additionalQuantity > 0 ? 'masuk' : 'opname',
                    'quantity' => $additionalQuantity,
                    'stock_before' => $before,
                    'stock_after' => $newStock,
                    'reference' => 'Saldo awal bertahap',
                    'notes' => 'Layer FIFO saldo lama untuk '.$part->sku,
                ]);
                $fifo->receive(
                    $part->id,
                    'staged_opening',
                    $movement->id,
                    $openingQuantity,
                    $valueCents,
                    Carbon::parse($setting->start_date)->startOfDay(),
                );
            }

            $part->update(['fifo_opening_confirmed' => true]);
            if ($valueCents > 0) {
                app(AccountingService::class)->post(
                    $setting->start_date->toDateString(),
                    'OPEN-'.$part->sku,
                    'Saldo awal persediaan '.$part->sku,
                    'opening_stock',
                    $movement->id,
                    $userId,
                    [
                        ['account' => '12000000', 'debit' => $valueCents],
                        ['account' => '39000000', 'credit' => $valueCents],
                    ],
                );
            }
        });
    }
}
