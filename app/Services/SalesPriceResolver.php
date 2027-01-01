<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\Service;
use App\Models\SparePart;
use Illuminate\Database\Eloquent\Model;

class SalesPriceResolver
{
    public const SOURCES = ['customer', 'hj1', 'hj2', 'hj3', 'hj4', 'hj5'];

    public function priceListFor(?int $customerId): ?PriceList
    {
        if (! $customerId) {
            return null;
        }

        $priceListId = Customer::query()->whereKey($customerId)->value('price_list_id');
        if (! $priceListId) {
            return null;
        }

        return PriceList::query()
            ->whereKey($priceListId)
            ->where('is_active', true)
            ->where('is_default', false)
            ->whereHas('items')
            ->first();
    }

    public function defaultSource(?int $customerId): string
    {
        if (! $customerId) {
            return 'hj1';
        }

        $source = Customer::query()->whereKey($customerId)->value('default_price_source');

        return in_array($source, ['hj1', 'hj2', 'hj3', 'hj4', 'hj5'], true) ? $source : 'hj1';
    }

    public function resolve(string $type, Model $item, ?PriceList $priceList, string $priceSource): float
    {
        if (! in_array($priceSource, self::SOURCES, true)) {
            $priceSource = 'hj1';
        }

        if ($type === 'part') {
            /** @var SparePart $item */
            if ($priceSource === 'customer') {
                $price = $this->listPrice('part', (int) $item->id, $priceList);

                if ($price !== null) {
                    return $price;
                }

                $hj1 = (float) $item->hj1;

                return $hj1 > 0 ? $hj1 : (float) $item->selling_price;
            }

            return $this->hjPrice($item, $priceSource);
        }

        /** @var Service $item */
        if ($priceSource === 'customer') {
            $price = $this->listPrice('service', (int) $item->id, $priceList);

            return $price ?? (float) $item->price;
        }

        return (float) $item->price;
    }

    private function hjPrice(SparePart $part, string $priceSource): float
    {
        $value = (float) $part->{$priceSource};
        if ($priceSource === 'hj4') {
            if ($value > 0) {
                return $value;
            }

            return (float) $part->hj1 + (float) $part->service_price;
        }

        if ($value > 0) {
            return $value;
        }

        return (float) $part->selling_price;
    }

    public function hj4Components(SparePart $part): array
    {
        $hj4 = (float) $part->hj4;
        $service = (float) $part->service_price;
        $hj1 = (float) $part->hj1;
        $goods = $hj4 > 0 ? $hj4 - $service : $hj1;

        return [
            'hj1' => $hj1,
            'hj4' => $hj4,
            'service_price' => $service,
            'goods_unit_price' => round($goods, 2),
            'installation_unit_price' => round($service, 2),
            'indicator_mismatch' => abs($goods - $hj1) > 0.009,
        ];
    }

    private function listPrice(string $type, int $itemId, ?PriceList $priceList): ?float
    {
        if (! $priceList) {
            return null;
        }

        $query = PriceListItem::query()
            ->where('price_list_id', $priceList->id)
            ->where('item_type', $type);
        if ($type === 'part') {
            $query->where('spare_part_id', $itemId);
        } else {
            $query->where('service_id', $itemId);
        }
        $price = $query->value('price');

        return $price === null ? null : (float) $price;
    }
}
