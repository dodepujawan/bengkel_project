<?php

namespace App\Http\Controllers;

use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\Service;
use App\Models\SparePart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PriceListController extends Controller
{
    public function index(): View
    {
        $lists = PriceList::query()->with('items')->orderByDesc('is_default')->orderBy('name')->get();
        $parts = SparePart::query()->orderBy('name')->get(['id', 'sku', 'name', 'selling_price']);
        $services = Service::query()->where('is_active', true)->orderBy('name')->get(['id', 'code', 'name', 'price']);

        return view('pricing.index', compact('lists', 'parts', 'services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'alpha_dash', 'unique:price_lists,code'],
            'name' => ['required', 'string', 'max:120'],
        ]);
        PriceList::query()->create($data);

        return back()->with('success', 'Multi harga berhasil ditambahkan.');
    }

    public function update(Request $request, PriceList $priceList): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        if ($priceList->is_default) {
            $data['is_active'] = true;
        }
        $priceList->update(['name' => $data['name'], 'is_active' => (bool) ($data['is_active'] ?? false)]);

        return back()->with('success', 'Multi harga berhasil diperbarui.');
    }

    public function updateItem(Request $request, PriceList $priceList): RedirectResponse
    {
        $data = $request->validate([
            'item_type' => ['required', Rule::in(['part', 'service'])],
            'item_id' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);
        $columns = $data['item_type'] === 'part'
            ? ['spare_part_id' => $data['item_id'], 'service_id' => null]
            : ['spare_part_id' => null, 'service_id' => $data['item_id']];
        PriceListItem::query()->updateOrCreate(
            ['price_list_id' => $priceList->id, 'item_type' => $data['item_type'], ...$columns],
            ['price' => $data['price']],
        );

        return back()->with('success', 'Harga berhasil disimpan.');
    }
}
