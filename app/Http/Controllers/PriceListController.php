<?php

namespace App\Http\Controllers;

use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\Service;
use App\Models\SparePart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PriceListController extends Controller
{
    public function index(): View
    {
        $lists = PriceList::query()->with('items')->orderBy('is_default')->orderBy('name')->get();
        $items = $lists->flatMap->items;
        $parts = SparePart::query()
            ->whereIn('id', $items->where('item_type', 'part')->pluck('spare_part_id')->filter()->unique())
            ->get(['id', 'sku', 'name']);
        $services = Service::query()
            ->whereIn('id', $items->where('item_type', 'service')->pluck('service_id')->filter()->unique())
            ->get(['id', 'code', 'name']);

        return view('pricing.index', compact('lists', 'parts', 'services'));
    }

    public function destroyItem(PriceList $priceList, PriceListItem $priceListItem): RedirectResponse
    {
        abort_unless($priceListItem->price_list_id === $priceList->id, 404);
        $priceListItem->delete();

        return back()->with('success', 'Harga khusus berhasil dihapus.');
    }

    public function searchItems(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q'));
        $type = $request->query('type') === 'service' ? 'service' : 'part';
        if ($term === '') {
            return response()->json([]);
        }

        $results = $type === 'part'
            ? SparePart::query()
                ->where(function ($query) use ($term) {
                    $query->where('sku', 'like', '%'.$term.'%')
                        ->orWhere('name', 'like', '%'.$term.'%');
                })
                ->orderBy('name')
                ->limit(10)
                ->get(['id', 'sku', 'name'])
                ->map(fn ($part) => ['id' => $part->id, 'code' => $part->sku, 'name' => $part->name])
            : Service::query()
                ->where('is_active', true)
                ->where(function ($query) use ($term) {
                    $query->where('code', 'like', '%'.$term.'%')
                        ->orWhere('name', 'like', '%'.$term.'%');
                })
                ->orderBy('name')
                ->limit(10)
                ->get(['id', 'code', 'name'])
                ->map(fn ($service) => ['id' => $service->id, 'code' => $service->code, 'name' => $service->name]);

        return response()->json($results->values());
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
