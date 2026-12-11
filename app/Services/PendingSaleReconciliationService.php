<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SparePart;
use Illuminate\Support\Facades\DB;

class PendingSaleReconciliationService
{
    public function reconcile(Sale $sale, int $userId): bool
    {
        return DB::transaction(function () use ($sale, $userId) {
            $sale = Sale::query()->lockForUpdate()->with('items')->findOrFail($sale->id);
            if ($sale->status !== 'finished' || $sale->stock_status !== 'PENDING') {
                return $sale->stock_status === 'POSTED';
            }

            $partLines = $sale->items->where('item_type', 'part');
            if ($partLines->isEmpty()) {
                $sale->update(['stock_status' => 'POSTED']);

                return true;
            }

            $requested = $partLines->groupBy('spare_part_id')
                ->map(fn ($lines) => $lines->sum('quantity'));
            $parts = SparePart::query()
                ->whereIn('id', $requested->keys())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($parts->count() !== $requested->count()) {
                return false;
            }

            $hasOlderPendingSale = Sale::query()
                ->where('status', 'finished')
                ->where('stock_status', 'PENDING')
                ->whereKeyNot($sale->id)
                ->where(function ($query) use ($sale) {
                    $query->where('finished_at', '<', $sale->finished_at)
                        ->orWhere(function ($query) use ($sale) {
                            $query->where('finished_at', $sale->finished_at)
                                ->where('id', '<', $sale->id);
                        });
                })
                ->whereHas('items', fn ($query) => $query
                    ->where('item_type', 'part')
                    ->whereIn('spare_part_id', $requested->keys()))
                ->exists();

            if ($hasOlderPendingSale) {
                return false;
            }

            $fifo = app(FifoInventoryService::class);
            foreach ($requested as $partId => $quantity) {
                $part = $parts->get($partId);
                if (! $part->fifo_opening_confirmed
                    || $part->stock < $quantity
                    || $fifo->availableQuantity($part->id, $sale->finished_at) < $quantity) {
                    return false;
                }
            }

            $totalCostCents = 0;
            foreach ($partLines as $line) {
                $cost = $fifo->consume($line->spare_part_id, $line->quantity, $line->id, $sale->finished_at);
                $line->update(['cost_total' => $fifo->money($cost['cost_cents'])]);
                $totalCostCents += $cost['cost_cents'];
            }

            foreach ($requested as $partId => $quantity) {
                $part = $parts->get($partId);
                $before = $part->stock;
                $after = $before - $quantity;
                $part->update(['stock' => $after]);
                $part->movements()->create([
                    'type' => 'keluar',
                    'quantity' => $quantity,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference' => $sale->number,
                    'notes' => 'Penjualan '.$sale->number,
                ]);
            }

            $sale->update(['stock_status' => 'POSTED']);
            app(AccountingService::class)->recordSaleCost($sale, $userId, $totalCostCents);

            return true;
        });
    }

    public function reconcilePendingForPart(int $sparePartId, int $userId): void
    {
        $pendingSaleIds = Sale::query()
            ->where('status', 'finished')
            ->where('stock_status', 'PENDING')
            ->whereHas('items', fn ($query) => $query
                ->where('item_type', 'part')
                ->where('spare_part_id', $sparePartId))
            ->orderBy('finished_at')
            ->orderBy('id')
            ->pluck('id');

        foreach ($pendingSaleIds as $saleId) {
            $this->reconcile(Sale::query()->findOrFail($saleId), $userId);
        }
    }
}
