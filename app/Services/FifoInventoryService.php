<?php

namespace App\Services;

use App\Models\InventoryCostLayer;
use App\Models\SaleItemFifoAllocation;
use App\Models\SparePart;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

class FifoInventoryService
{
    public function receive(
        int $sparePartId,
        string $sourceType,
        int $sourceId,
        int $quantity,
        int $valueCents,
        ?CarbonInterface $effectiveAt = null,
    ): InventoryCostLayer
    {
        return InventoryCostLayer::query()->create([
            'spare_part_id' => $sparePartId,
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'quantity_received' => $quantity,
            'quantity_remaining' => $quantity,
            'value_remaining' => $this->money($valueCents),
            'created_at' => now(),
            'effective_at' => $effectiveAt ?? now(),
        ]);
    }

    public function availableQuantity(int $sparePartId, ?CarbonInterface $asOf = null): int
    {
        return (int) InventoryCostLayer::query()
            ->where('spare_part_id', $sparePartId)
            ->where('quantity_remaining', '>', 0)
            ->when($asOf, fn ($query) => $query->where('effective_at', '<=', $asOf))
            ->sum('quantity_remaining');
    }

    public function consume(int $sparePartId, int $quantity, ?int $saleItemId = null, ?CarbonInterface $asOf = null): array
    {
        $layers = InventoryCostLayer::query()
            ->where('spare_part_id', $sparePartId)
            ->where('quantity_remaining', '>', 0)
            ->when($asOf, fn ($query) => $query->where('effective_at', '<=', $asOf))
            ->orderBy('effective_at')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($layers->sum('quantity_remaining') < $quantity) {
            $partName = SparePart::query()->whereKey($sparePartId)->value('name') ?? 'Barang';
            throw ValidationException::withMessages([
                'items' => "Lapisan biaya FIFO untuk {$partName} belum mencukupi. Lengkapi saldo awal persediaan terlebih dahulu.",
            ]);
        }

        $remainingQuantity = $quantity;
        $totalCostCents = 0;
        $allocations = [];

        foreach ($layers as $layer) {
            if ($remainingQuantity === 0) {
                break;
            }

            $layerQuantity = (int) $layer->quantity_remaining;
            $takenQuantity = min($remainingQuantity, $layerQuantity);
            $layerValueCents = $this->cents($layer->value_remaining);
            $takenValueCents = $takenQuantity === $layerQuantity
                ? $layerValueCents
                : (int) round($layerValueCents * $takenQuantity / $layerQuantity);

            $layer->update([
                'quantity_remaining' => $layerQuantity - $takenQuantity,
                'value_remaining' => $this->money($layerValueCents - $takenValueCents),
            ]);

            if ($saleItemId !== null) {
                $allocations[] = SaleItemFifoAllocation::query()->create([
                    'sale_item_id' => $saleItemId,
                    'inventory_cost_layer_id' => $layer->id,
                    'quantity' => $takenQuantity,
                    'cost_total' => $this->money($takenValueCents),
                ]);
            }

            $totalCostCents += $takenValueCents;
            $remainingQuantity -= $takenQuantity;
        }

        return ['cost_cents' => $totalCostCents, 'allocations' => $allocations];
    }

    public function returnPurchaseLayer(int $purchaseItemId, int $quantity): int
    {
        $layer = InventoryCostLayer::query()
            ->where('source_type', 'purchase')
            ->where('source_id', $purchaseItemId)
            ->lockForUpdate()
            ->first();

        if (! $layer || $layer->quantity_remaining < $quantity) {
            throw ValidationException::withMessages([
                'items' => 'Jumlah retur melebihi stok yang masih tersedia dari pembelian tersebut.',
            ]);
        }

        $availableQuantity = (int) $layer->quantity_remaining;
        $availableValueCents = $this->cents($layer->value_remaining);
        $returnedValueCents = $quantity === $availableQuantity
            ? $availableValueCents
            : (int) round($availableValueCents * $quantity / $availableQuantity);

        $layer->update([
            'quantity_remaining' => $availableQuantity - $quantity,
            'value_remaining' => $this->money($availableValueCents - $returnedValueCents),
        ]);

        return $returnedValueCents;
    }

    public function cents(string|float|int $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    public function money(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }
}
