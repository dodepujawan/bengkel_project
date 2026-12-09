<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Customer;
use App\Models\Service;
use App\Models\SparePart;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SalesController extends Controller
{
    public function index(): View
    {
        return view('sales.index', [
            'sales' => Sale::query()->with('user')->withCount('items')->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('sales.create', [
            'draft' => null,
            'initialItems' => [],
            'customers' => Customer::query()->orderBy('name')->get(['id', 'name', 'phone']),
        ]);
    }

    public function editDraft(Sale $sale): View|RedirectResponse
    {
        if ($sale->status !== 'draft') {
            return redirect()->route('sales.show', $sale);
        }

        $sale->load('items.sparePart');

        return view('sales.create', [
            'draft' => $sale,
            'customers' => Customer::query()->orderBy('name')->get(['id', 'name', 'phone']),
            'initialItems' => $sale->items->map(fn ($item) => [
                'type' => $item->item_type,
                'id' => $item->item_type === 'part' ? $item->spare_part_id : $item->service_id,
                'code' => $item->code,
                'name' => $item->name,
                'price' => (float) $item->unit_price,
                'stock' => $item->item_type === 'part' ? ($item->sparePart?->stock ?? 0) : null,
                'unit' => $item->item_type === 'part' ? ($item->sparePart?->unit ?? 'pcs') : 'jasa',
                'quantity' => $item->quantity,
                'discount_percent' => (float) $item->discount_percent,
            ])->all(),
        ]);
    }

    public function searchCatalog(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q'));

        $partsOnly = $request->query('type') === 'part';

        if (mb_strlen($term) < 2 && ! $partsOnly) {
            return response()->json([]);
        }

        $services = $partsOnly ? collect() : Service::query()
            ->where('is_active', true)
            ->where(fn (Builder $query) => $query->where('code', 'like', "%{$term}%")->orWhere('name', 'like', "%{$term}%"))
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(fn (Service $service) => [
                'type' => 'service',
                'id' => $service->id,
                'code' => $service->code,
                'name' => $service->name,
                'price' => (float) $service->price,
                'stock' => null,
                'unit' => 'jasa',
            ]);

        $parts = SparePart::query()
            ->when($term !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query->where('sku', 'like', "%{$term}%")->orWhere('name', 'like', "%{$term}%")))
            ->when($partsOnly, fn (Builder $query) => $query->where('stock', '>', 0))
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(fn (SparePart $part) => [
                'type' => 'part',
                'id' => $part->id,
                'code' => $part->sku,
                'name' => $part->name,
                'price' => (float) $part->selling_price,
                'stock' => $part->stock,
                'unit' => $part->unit,
            ]);

        return response()->json($services->concat($parts)->values());
    }

    public function storeDraft(Request $request): JsonResponse
    {
        $data = $this->validatedDraft($request, true);
        $sale = $this->persistDraft($data, $request);

        return response()->json($this->draftPayload($sale));
    }

    public function updateDraft(Request $request, Sale $sale): JsonResponse
    {
        $data = $this->validatedDraft($request, false);
        $sale = $this->persistDraft($data, $request, $sale);

        return response()->json($this->draftPayload($sale));
    }

    public function destroyDraft(Sale $sale): RedirectResponse
    {
        DB::transaction(function () use ($sale) {
            $draft = Sale::query()->lockForUpdate()->findOrFail($sale->id);

            if ($draft->status !== 'draft') {
                throw ValidationException::withMessages(['sale' => 'Invoice yang sudah diposting tidak dapat dihapus.']);
            }

            $draft->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Draft transaksi berhasil dihapus.');
    }

    public function finish(Request $request, Sale $sale): RedirectResponse|JsonResponse
    {
        $payment = $request->validate([
            'payment_method' => ['required', Rule::in(['cash', 'credit', 'qris', 'gojek', 'transfer', 'debit', 'ovo', 'dana', 'other'])],
            'paid' => ['required', 'numeric', 'min:0'],
        ]);

        $sale = DB::transaction(function () use ($request, $sale, $payment) {
            $sale = Sale::query()->lockForUpdate()->with('items')->findOrFail($sale->id);

            if ($sale->status !== 'draft') {
                throw ValidationException::withMessages(['sale' => 'Transaksi ini sudah selesai.']);
            }

            if ($sale->items->isEmpty()) {
                throw ValidationException::withMessages(['items' => 'Tambahkan minimal satu item sebelum menyelesaikan transaksi.']);
            }

            $totalCents = (int) round((float) $sale->total * 100);
            $paidCents = (int) round((float) $payment['paid'] * 100);
            $changeCents = 0;

            if ($payment['payment_method'] === 'cash') {
                if ($paidCents < $totalCents) {
                    throw ValidationException::withMessages(['paid' => 'Pembayaran tunai kurang dari total transaksi.']);
                }

                $changeCents = $paidCents - $totalCents;
            } elseif ($payment['payment_method'] === 'credit') {
                if ($paidCents > $totalCents) {
                    throw ValidationException::withMessages(['paid' => 'Pembayaran kredit tidak boleh melebihi total transaksi.']);
                }
            } elseif ($paidCents !== $totalCents) {
                throw ValidationException::withMessages(['paid' => 'Pembayaran non-tunai harus sama dengan total transaksi.']);
            }

            $partLines = $sale->items->where('item_type', 'part');
            $partIds = $partLines->pluck('spare_part_id')->filter()->unique()->sort()->values();
            $parts = SparePart::query()
                ->whereIn('id', $partIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $requestedParts = $partLines->groupBy('spare_part_id')->map(fn ($lines) => $lines->sum('quantity'));

            if ($parts->count() !== $requestedParts->count()) {
                throw ValidationException::withMessages(['items' => 'Ada spare part yang sudah tidak tersedia. Periksa kembali Draft.']);
            }

            foreach ($requestedParts as $partId => $quantity) {
                if ($parts->get($partId)->stock < $quantity) {
                    throw ValidationException::withMessages(['items' => "Stok {$parts->get($partId)->name} tidak mencukupi untuk menyelesaikan transaksi."]);
                }
            }

            foreach ($partLines as $line) {
                $part = $parts->get($line->spare_part_id);
                $before = $part->stock;
                $after = $before - $line->quantity;
                $part->update(['stock' => $after]);
                $part->movements()->create([
                    'type' => 'keluar',
                    'quantity' => $line->quantity,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference' => $sale->number,
                    'notes' => 'Penjualan '.$sale->number,
                ]);
            }

            $sale->update([
                'status' => 'finished',
                'payment_method' => $payment['payment_method'],
                'paid' => $this->money($paidCents),
                'change' => $this->money($changeCents),
                'finished_at' => now(),
                'user_id' => $request->user()->id,
            ]);

            return $sale;
        });

        if ($request->expectsJson()) {
            return response()->json(['redirect' => route('sales.show', $sale)]);
        }

        return redirect()->route('sales.show', $sale)->with('success', 'Transaksi selesai dan nota siap dicetak.');
    }

    public function show(Sale $sale): View|RedirectResponse
    {
        if ($sale->status === 'draft') {
            return redirect()->route('sales.edit', $sale);
        }

        return view('sales.show', [
            'sale' => $sale->load(['items', 'user']),
            'discountTotal' => $sale->items()->sum('discount_amount'),
        ]);
    }

    private function validatedDraft(Request $request, bool $creating): array
    {
        $itemRules = $creating
            ? ['required', 'array', 'min:1', 'max:100']
            : ['present', 'array', 'max:100'];

        return $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_name' => ['nullable', 'string', 'max:160'],
            'customer_phone' => ['nullable', 'string', 'max:40'],
            'vehicle_plate' => ['nullable', 'string', 'max:24'],
            'vehicle_model' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => $itemRules,
            'items.*.type' => ['required', Rule::in(['service', 'part'])],
            'items.*.id' => ['required', 'integer', 'min:1'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:9999'],
            'items.*.discount_percent' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);
    }

    private function persistDraft(array $data, Request $request, ?Sale $draft = null): Sale
    {
        return DB::transaction(function () use ($data, $request, $draft) {
            if ($draft) {
                $draft = Sale::query()->lockForUpdate()->findOrFail($draft->id);

                if ($draft->status !== 'draft') {
                    throw ValidationException::withMessages(['sale' => 'Transaksi yang sudah selesai tidak dapat diubah.']);
                }
            }

            $partIds = collect($data['items'])->where('type', 'part')->pluck('id')->unique()->sort()->values();
            $serviceIds = collect($data['items'])->where('type', 'service')->pluck('id')->unique()->values();
            $parts = SparePart::query()->whereIn('id', $partIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $services = Service::query()->where('is_active', true)->whereIn('id', $serviceIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            if ($parts->count() !== $partIds->count() || $services->count() !== $serviceIds->count()) {
                throw ValidationException::withMessages(['items' => 'Ada jasa atau spare part yang sudah tidak tersedia. Muat ulang form transaksi.']);
            }

            $preparedItems = [];
            $totalCents = 0;
            foreach ($data['items'] as $line) {
                $catalogItem = $line['type'] === 'part' ? $parts->get($line['id']) : $services->get($line['id']);
                $code = $line['type'] === 'part' ? $catalogItem->sku : $catalogItem->code;
                $price = (float) ($line['type'] === 'part' ? $catalogItem->selling_price : $catalogItem->price);
                $unitPriceCents = (int) round($price * 100);
                $grossCents = $unitPriceCents * $line['quantity'];
                $discountPercent = (float) $line['discount_percent'];
                $discountCents = (int) round($grossCents * $discountPercent / 100);
                $subtotalCents = $grossCents - $discountCents;
                $totalCents += $subtotalCents;
                $preparedItems[] = [
                    'type' => $line['type'],
                    'id' => $catalogItem->id,
                    'code' => $code,
                    'name' => $catalogItem->name,
                    'quantity' => $line['quantity'],
                    'stock' => $line['type'] === 'part' ? $catalogItem->stock : null,
                    'unit' => $line['type'] === 'part' ? $catalogItem->unit : 'jasa',
                    'unit_price' => $this->money($unitPriceCents),
                    'discount_percent' => number_format($discountPercent, 2, '.', ''),
                    'discount_amount' => $this->money($discountCents),
                    'subtotal' => $this->money($subtotalCents),
                ];
            }

            $draft ??= new Sale([
                'number' => 'TRX-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'status' => 'draft',
                'user_id' => $request->user()->id,
            ]);
            $customer = isset($data['customer_id']) ? Customer::query()->findOrFail($data['customer_id']) : null;
            $draft->fill([
                'customer_id' => $customer?->id,
                'customer_name' => $customer?->name ?? ($data['customer_name'] ?? null),
                'customer_phone' => $customer?->phone ?? ($data['customer_phone'] ?? null),
                'vehicle_plate' => $data['vehicle_plate'] ?? null,
                'vehicle_model' => $data['vehicle_model'] ?? null,
                'payment_method' => 'cash',
                'total' => $this->money($totalCents),
                'paid' => '0.00',
                'notes' => $data['notes'] ?? null,
            ]);
            $draft->save();
            $draft->items()->delete();

            foreach ($preparedItems as $line) {
                $draft->items()->create([
                    'item_type' => $line['type'],
                    'service_id' => $line['type'] === 'service' ? $line['id'] : null,
                    'spare_part_id' => $line['type'] === 'part' ? $line['id'] : null,
                    'code' => $line['code'],
                    'name' => $line['name'],
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'discount_percent' => $line['discount_percent'],
                    'discount_amount' => $line['discount_amount'],
                    'subtotal' => $line['subtotal'],
                ]);
            }

            return $draft->load('items');
        });
    }

    private function draftPayload(Sale $sale): array
    {
        $sale->load('items.sparePart');

        return [
            'id' => $sale->id,
            'number' => $sale->number,
            'status' => $sale->status,
            'total' => (float) $sale->total,
            'items' => $sale->items->map(fn ($item) => [
                'type' => $item->item_type,
                'id' => $item->item_type === 'part' ? $item->spare_part_id : $item->service_id,
                'code' => $item->code,
                'name' => $item->name,
                'price' => (float) $item->unit_price,
                'discount_percent' => (float) $item->discount_percent,
                'stock' => $item->item_type === 'part' ? $item->sparePart?->stock ?? 0 : null,
                'unit' => $item->item_type === 'part' ? $item->sparePart?->unit ?? 'pcs' : 'jasa',
                'quantity' => $item->quantity,
            ])->all(),
        ];
    }

    private function money(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }

    public function storeService(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:80', 'unique:services,code'],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'duration_minutes' => ['required', 'integer', 'min:0', 'max:65535'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        Service::create($data);

        return redirect()->route('sales.index')->with('success', 'Jasa berhasil ditambahkan ke katalog.');
    }

    public function updateService(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:80', Rule::unique('services', 'code')->ignore($service->id)],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'duration_minutes' => ['required', 'integer', 'min:0', 'max:65535'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $service->update($data);

        return redirect()->route('sales.index')->with('success', 'Data jasa berhasil diperbarui.');
    }

    public function destroyService(Service $service): RedirectResponse
    {
        if ($service->saleItems()->exists()) {
            $service->update(['is_active' => false]);

            return redirect()->route('sales.index')->with('success', 'Jasa memiliki riwayat transaksi dan telah dinonaktifkan.');
        }

        $service->delete();

        return redirect()->route('sales.index')->with('success', 'Jasa berhasil dihapus.');
    }
}
