<?php

namespace App\Http\Controllers;

use App\Models\AccountingSetting;
use App\Models\Brand;
use App\Models\Category;
use App\Models\MasterUnit;
use App\Models\Setting;
use App\Models\SparePart;
use App\Models\SparePartUnit;
use App\Models\StockMovement;
use App\Models\StockOpnameDraft;
use App\Models\Supplier;
use App\Services\OpeningBalanceService;
use App\Services\StockOpnameService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $categoryId = $request->query('category');

        $parts = SparePart::query()
            ->with(['brandRelation', 'category', 'supplier'])
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('vehicle_model', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, fn (Builder $query) => $query->where('category_id', $categoryId))
            ->when($request->boolean('low_stock'), fn (Builder $query) => $query->whereColumn('stock', '<=', 'minimum_stock'))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('inventory.index', [
            'parts' => $parts,
            'categories' => Category::query()->withCount('spareParts')->orderBy('name')->get(),
            'brands' => Brand::query()->withCount('spareParts')->orderBy('name')->get(),
            'masterUnits' => MasterUnit::query()->orderBy('name')->get(['id', 'name']),
            'suppliers' => Supplier::query()->orderBy('name')->get(),
            'recentMovements' => StockMovement::query()->with('sparePart')->latest()->limit(8)->get(),
            'lowStockParts' => SparePart::query()->with('category')->whereColumn('stock', '<=', 'minimum_stock')->orderBy('stock')->limit(6)->get(),
            'accountingEnabled' => AccountingSetting::query()->exists(),
            'hjNames' => Setting::hjPriceNames(),
            'stats' => [
                'part_count' => SparePart::count(),
                'unit_count' => SparePart::sum('stock'),
                'inventory_value' => SparePart::query()->sum(DB::raw('stock * purchase_price')),
                'low_stock_count' => SparePart::whereColumn('stock', '<=', 'minimum_stock')->count(),
            ],
        ]);
    }

    public function searchCatalog(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search'));

        $parts = SparePart::query()
            ->select(['id', 'sku', 'name', 'stock'])
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->limit(50)
            ->get();

        return response()->json(['parts' => $parts]);
    }

    public function partUnits(SparePart $sparePart): JsonResponse
    {
        $units = $sparePart->units()
            ->orderBy('name')
            ->get(['id', 'spare_part_id', 'name', 'conversion_quantity', 'hj1', 'hj2', 'hj3', 'hj4', 'hj5']);

        return response()->json(['units' => $units]);
    }

    public function units(): View
    {
        return view('inventory.units', [
            'units' => MasterUnit::query()->orderBy('name')->paginate(20),
        ]);
    }

    public function storeMasterUnit(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:24', 'unique:master_units,name'],
        ]);
        $unit = MasterUnit::query()->create($data);

        if ($request->expectsJson()) {
            return response()->json(['id' => $unit->id, 'name' => $unit->name], 201);
        }

        return back()->with('success', 'Master satuan berhasil ditambahkan.');
    }

    public function updateMasterUnit(Request $request, MasterUnit $unit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:24', Rule::unique('master_units', 'name')->ignore($unit->id)],
        ]);
        $unit->update($data);

        return back()->with('success', 'Master satuan berhasil diperbarui.');
    }

    public function destroyMasterUnit(MasterUnit $unit): RedirectResponse
    {
        $unit->delete();

        return back()->with('success', 'Master satuan berhasil dihapus.');
    }

    public function storeUnit(Request $request, SparePart $sparePart): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:24'],
            'conversion_quantity' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'hj1' => ['nullable', 'integer', 'min:0'],
            'hj2' => ['nullable', 'integer', 'min:0'],
            'hj3' => ['nullable', 'integer', 'min:0'],
            'hj4' => ['nullable', 'integer', 'min:0'],
            'hj5' => ['nullable', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($data, $sparePart) {
            SparePart::query()->lockForUpdate()->findOrFail($sparePart->id);
            if (SparePartUnit::query()->where('spare_part_id', $sparePart->id)->where('name', $data['name'])->exists()) {
                throw ValidationException::withMessages(['name' => 'Satuan tersebut sudah terdaftar untuk spare part ini.']);
            }

            $sparePart->units()->create([
                ...$data,
                'hj1' => $data['hj1'] ?? 0,
                'hj2' => $data['hj2'] ?? 0,
                'hj3' => $data['hj3'] ?? 0,
                'hj4' => $data['hj4'] ?? 0,
                'hj5' => $data['hj5'] ?? 0,
            ]);
        });

        return back()->with('success', 'Satuan tambahan berhasil ditambahkan.');
    }

    public function destroyUnit(SparePart $sparePart, SparePartUnit $unit): RedirectResponse
    {
        DB::transaction(function () use ($sparePart, $unit) {
            $lockedPart = SparePart::query()->lockForUpdate()->findOrFail($sparePart->id);
            $lockedUnit = SparePartUnit::query()
                ->where('spare_part_id', $lockedPart->id)
                ->lockForUpdate()
                ->findOrFail($unit->id);

            if ($lockedUnit->is_default) {
                throw ValidationException::withMessages(['unit' => 'Satuan utama tidak dapat dihapus.']);
            }

            $lockedUnit->delete();
        });

        return back()->with('success', 'Satuan tambahan berhasil dihapus.');
    }

    private function normalizePriceInput(mixed $value, bool $integer = false): mixed
    {
        if (! is_string($value)) {
            return $value;
        }
        $text = trim($value);
        if ($text === '') {
            return $value;
        }
        if (str_contains($text, ',')) {
            $parts = explode(',', $text);
            if (count($parts) === 2) {
                $text = str_replace('.', '', $parts[0]).'.'.$parts[1];
            }
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $text)) {
            $text = str_replace('.', '', $text);
        }
        if ($integer && preg_match('/^\d+\.0+$/', $text)) {
            $text = explode('.', $text)[0];
        }

        return $text;
    }

    private function normalizePartPriceInputs(Request $request): void
    {
        $merge = [
            'purchase_price' => $this->normalizePriceInput($request->input('purchase_price')),
            'service_price' => $this->normalizePriceInput($request->input('service_price')),
        ];
        foreach (['hj1', 'hj2', 'hj3', 'hj4', 'hj5'] as $field) {
            $merge[$field] = $this->normalizePriceInput($request->input($field), true);
        }
        $units = $request->input('units');
        if (is_array($units)) {
            $merge['units'] = $units;
            foreach ($units as $index => $unit) {
                foreach (['hj1', 'hj2', 'hj3', 'hj4', 'hj5'] as $field) {
                    $merge['units'][$index][$field] = $this->normalizePriceInput($unit[$field] ?? null, true);
                }
            }
        }
        $request->merge($merge);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizePartPriceInputs($request);
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:80', 'unique:spare_parts,sku'],
            'name' => ['required', 'string', 'max:160'],
            'brand' => ['nullable', 'string', 'max:100'],
            'vehicle_model' => ['nullable', 'string', 'max:120'],
            'unit' => ['required', 'string', 'max:24'],
            'initial_stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'service_price' => ['nullable', 'numeric', 'min:0'],
            'hj1' => ['required', 'integer', 'min:0'],
            'hj2' => ['nullable', 'integer', 'min:0'],
            'hj3' => ['nullable', 'integer', 'min:0'],
            'hj4' => ['nullable', 'integer', 'min:0'],
            'hj5' => ['nullable', 'integer', 'min:0'],
            'hj1_description' => ['nullable', 'string', 'max:60'],
            'hj2_description' => ['nullable', 'string', 'max:60'],
            'hj3_description' => ['nullable', 'string', 'max:60'],
            'hj4_description' => ['nullable', 'string', 'max:60'],
            'hj5_description' => ['nullable', 'string', 'max:60'],
            'location' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'units' => ['nullable', 'array'],
            'units.*.name' => ['required', 'string', 'max:24'],
            'units.*.conversion_quantity' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'units.*.hj1' => ['nullable', 'integer', 'min:0'],
            'units.*.hj2' => ['nullable', 'integer', 'min:0'],
            'units.*.hj3' => ['nullable', 'integer', 'min:0'],
            'units.*.hj4' => ['nullable', 'integer', 'min:0'],
            'units.*.hj5' => ['nullable', 'integer', 'min:0'],
        ]);

        $this->assertUniqueUnitNames($data['units'] ?? []);

        $data['selling_price'] = $data['hj1'];
        if (array_key_exists('brand_id', $data)) {
            $data['brand'] = $data['brand_id']
                ? Brand::query()->whereKey($data['brand_id'])->value('name')
                : null;
        }
        foreach (['hj2', 'hj3', 'hj4', 'hj5'] as $field) {
            $data[$field] = $data[$field] ?? $data['hj1'];
        }

        DB::transaction(function () use ($data) {
            $initialStock = $data['initial_stock'];
            $units = $data['units'] ?? [];
            unset($data['initial_stock']);
            unset($data['units']);
            $part = SparePart::create([
                ...$data,
                'stock' => $initialStock,
            ]);

            foreach ($units as $unit) {
                $part->units()->create([
                    ...$unit,
                    'hj1' => $unit['hj1'] ?? 0,
                    'hj2' => $unit['hj2'] ?? 0,
                    'hj3' => $unit['hj3'] ?? 0,
                    'hj4' => $unit['hj4'] ?? 0,
                    'hj5' => $unit['hj5'] ?? 0,
                ]);
            }

            if ($part->stock > 0) {
                $part->movements()->create([
                    'type' => 'masuk',
                    'quantity' => $part->stock,
                    'stock_before' => 0,
                    'stock_after' => $part->stock,
                    'reference' => 'Saldo awal',
                ]);
            }
        });

        return redirect()->route('inventory.index')->with('success', 'Spare part berhasil ditambahkan.');
    }

    public function update(Request $request, SparePart $sparePart): RedirectResponse|JsonResponse
    {
        $this->normalizePartPriceInputs($request);
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:80', Rule::unique('spare_parts', 'sku')->ignore($sparePart->id)],
            'name' => ['required', 'string', 'max:160'],
            'brand' => ['nullable', 'string', 'max:100'],
            'vehicle_model' => ['nullable', 'string', 'max:120'],
            'unit' => ['required', 'string', 'max:24'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'service_price' => ['nullable', 'numeric', 'min:0'],
            'hj1' => ['required', 'integer', 'min:0'],
            'hj2' => ['nullable', 'integer', 'min:0'],
            'hj3' => ['nullable', 'integer', 'min:0'],
            'hj4' => ['nullable', 'integer', 'min:0'],
            'hj5' => ['nullable', 'integer', 'min:0'],
            'hj1_description' => ['nullable', 'string', 'max:60'],
            'hj2_description' => ['nullable', 'string', 'max:60'],
            'hj3_description' => ['nullable', 'string', 'max:60'],
            'hj4_description' => ['nullable', 'string', 'max:60'],
            'hj5_description' => ['nullable', 'string', 'max:60'],
            'location' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
        ]);

        $data['selling_price'] = $data['hj1'];
        if (array_key_exists('brand_id', $data)) {
            $data['brand'] = $data['brand_id']
                ? Brand::query()->whereKey($data['brand_id'])->value('name')
                : null;
        }
        foreach (['hj2', 'hj3', 'hj4', 'hj5'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = $data[$field] ?? $data['hj1'];
            } elseif ($sparePart->{$field} === null) {
                $data[$field] = $data['hj1'];
            }
        }

        $sparePart->update($data);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data spare part berhasil diperbarui.',
                'part' => $sparePart->fresh(['units', 'category', 'brandRelation', 'supplier']),
            ]);
        }

        return redirect()->route('inventory.index')->with('success', 'Data spare part berhasil diperbarui.');
    }

    public function destroy(SparePart $sparePart): RedirectResponse
    {
        if ($sparePart->movements()->exists()) {
            return back()->with('error', 'Spare part dengan riwayat mutasi tidak dapat dihapus.');
        }

        $sparePart->delete();

        return redirect()->route('inventory.index')->with('success', 'Spare part berhasil dihapus.');
    }

    public function storeMovement(Request $request, SparePart $sparePart): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['opname'])],
            'quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'unit_cost' => ['nullable', 'numeric', 'decimal:0,2', 'gt:0', 'max:999999999999.99'],
            'reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        app(StockOpnameService::class)->reconcile(
            $sparePart->id,
            (int) $data['quantity'],
            (int) $sparePart->stock,
            isset($data['unit_cost']) ? (string) $data['unit_cost'] : null,
            $data['reference'] ?? null,
            $data['notes'] ?? null,
            (int) $request->user()->id,
        );

        return redirect()->route('inventory.index')->with('success', 'Opname stok berhasil direkonsiliasi bersama FIFO dan jurnal.');
    }

    public function storeOpeningBalance(Request $request, SparePart $sparePart): RedirectResponse
    {
        $data = $request->validate([
            'additional_quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
        ]);

        app(OpeningBalanceService::class)->record(
            $sparePart,
            (int) $data['additional_quantity'],
            $data['unit_cost'],
            (int) $request->user()->id,
        );

        return redirect()->route('inventory.index')->with('success', 'Saldo awal persediaan berhasil dicatat.');
    }

    public function opname(Request $request): View
    {
        $drafts = StockOpnameDraft::query()
            ->where('user_id', $request->user()->id)
            ->where('status', 'draft')
            ->latest()
            ->get();
        $draft = null;
        if ($request->filled('draft')) {
            $draft = $drafts->firstWhere('id', (int) $request->query('draft'));
            abort_unless($draft, 404);
        }
        $draftLines = $draft?->lines;
        if (is_array($draftLines)) {
            $partsById = SparePart::query()
                ->whereIn('id', collect($draftLines)->pluck('part_id')->filter()->unique())
                ->get(['id', 'sku', 'name', 'unit'])
                ->keyBy('id');
            $draftLines = array_map(function (array $line) use ($partsById) {
                $part = $partsById->get($line['part_id'] ?? null);
                if (! $part) {
                    return $line;
                }

                return [
                    ...$line,
                    'sku' => $part->sku,
                    'name' => $part->name,
                    'unit' => $part->unit,
                ];
            }, $draftLines);
        }

        return view('inventory.opname', [
            'drafts' => $drafts,
            'draft' => $draft,
            'draftLines' => $draftLines,
            'accountingEnabled' => AccountingSetting::query()->exists(),
        ]);
    }

    public function searchOpnameCatalog(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search'));
        if ($search !== '' && mb_strlen($search) < 2) {
            return response()->json(['parts' => []]);
        }

        $parts = SparePart::query()
            ->select(['id', 'sku', 'name', 'unit', 'stock'])
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->limit(30)
            ->get();

        $latestCosts = DB::table('purchase_items')
            ->join('purchases', 'purchases.id', '=', 'purchase_items.purchase_id')
            ->whereIn('purchase_items.spare_part_id', $parts->pluck('id'))
            ->where('purchases.status', 'posted')
            ->where('purchase_items.quantity', '>', 0)
            ->where('purchase_items.subtotal', '>', 0)
            ->orderByDesc('purchases.posted_at')
            ->orderByDesc('purchase_items.id')
            ->get(['purchase_items.spare_part_id', 'purchase_items.quantity', 'purchase_items.subtotal'])
            ->unique('spare_part_id')
            ->keyBy('spare_part_id');

        return response()->json([
            'parts' => $parts->map(function (SparePart $part) use ($latestCosts) {
                $purchase = $latestCosts->get($part->id);

                return [
                    'id' => $part->id,
                    'sku' => $part->sku,
                    'name' => $part->name,
                    'unit' => $part->unit,
                    'stock' => $part->stock,
                    'latest_purchase_unit_cost' => $purchase
                        ? number_format(round(((float) $purchase->subtotal * 100) / (int) $purchase->quantity) / 100, 2, '.', '')
                        : null,
                ];
            })->values(),
        ]);
    }

    public function storeOpname(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'intent' => ['nullable', Rule::in(['draft', 'post'])],
            'draft_id' => ['nullable', 'integer', 'exists:stock_opname_drafts,id'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.part_id' => ['required', 'integer', 'exists:spare_parts,id'],
            'lines.*.system_stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'lines.*.quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'lines.*.fallback_unit_cost' => ['nullable', 'numeric', 'decimal:0,2', 'gt:0', 'max:999999999999.99'],
            'lines.*.reference' => ['nullable', 'string', 'max:120'],
            'lines.*.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $lines = array_values($data['lines']);
        $this->assertUniqueOpnameParts($lines);

        if (($data['intent'] ?? 'post') === 'draft') {
            DB::transaction(function () use ($request, $data, $lines) {
                $draft = null;
                if (! empty($data['draft_id'])) {
                    $draft = StockOpnameDraft::query()
                        ->where('user_id', $request->user()->id)
                        ->where('status', 'draft')
                        ->lockForUpdate()
                        ->findOrFail($data['draft_id']);
                }
                $payload = ['lines' => $lines, 'status' => 'draft'];
                if ($draft) {
                    $draft->update($payload);
                } else {
                    StockOpnameDraft::query()->create([
                        ...$payload,
                        'user_id' => $request->user()->id,
                    ]);
                }
            });

            return redirect()->route('inventory.opname')->with('success', 'Draft tersimpan.');
        }

        if (! AccountingSetting::query()->exists()) {
            throw ValidationException::withMessages(['accounting' => 'Mulai pembukuan dan atur saldo awal sebelum memproses stok opname.']);
        }

        DB::transaction(function () use ($request, $lines, $data) {
            $this->applyOpnameLines($lines, (int) $request->user()->id);
            if (! empty($data['draft_id'])) {
                StockOpnameDraft::query()
                    ->where('user_id', $request->user()->id)
                    ->where('status', 'draft')
                    ->lockForUpdate()
                    ->findOrFail($data['draft_id'])
                    ->delete();
            }
        });

        return redirect()->route('inventory.opname')->with('success', 'Stok opname berhasil direkonsiliasi dengan layer FIFO dan jurnal.');
    }

    public function processOpnameDraft(Request $request, StockOpnameDraft $draft): RedirectResponse
    {
        if (! AccountingSetting::query()->exists()) {
            throw ValidationException::withMessages(['accounting' => 'Mulai pembukuan dan atur saldo awal sebelum memproses stok opname.']);
        }

        DB::transaction(function () use ($request, $draft) {
            $lockedDraft = StockOpnameDraft::query()
                ->where('user_id', $request->user()->id)
                ->where('status', 'draft')
                ->lockForUpdate()
                ->findOrFail($draft->id);
            $lines = $lockedDraft->lines ?? [];
            if (collect($lines)->contains(fn ($line) => ! is_array($line) || ! array_key_exists('system_stock', $line))) {
                throw ValidationException::withMessages([
                    'lines' => 'Draft ini dibuat sebelum snapshot stok tersedia. Buka draft, hitung ulang barang, lalu simpan kembali sebelum diproses.',
                ]);
            }
            $this->applyOpnameLines($lines, (int) $request->user()->id);
            $lockedDraft->delete();
        });

        return redirect()->route('inventory.opname')->with('success', 'Draft opname berhasil direkonsiliasi dengan layer FIFO dan jurnal.');
    }

    public function destroyOpnameDraft(Request $request, StockOpnameDraft $draft): RedirectResponse
    {
        DB::transaction(function () use ($request, $draft) {
            StockOpnameDraft::query()
                ->where('user_id', $request->user()->id)
                ->where('status', 'draft')
                ->lockForUpdate()
                ->findOrFail($draft->id)
                ->delete();
        });

        return redirect()->route('inventory.opname')->with('success', 'Draft stok opname berhasil dihapus.');
    }

    private function applyOpnameLines(array $lines, int $userId): void
    {
        Validator::make(['lines' => $lines], [
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.part_id' => ['required', 'integer', 'exists:spare_parts,id'],
            'lines.*.system_stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'lines.*.quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'lines.*.fallback_unit_cost' => ['nullable', 'numeric', 'decimal:0,2', 'gt:0', 'max:999999999999.99'],
            'lines.*.reference' => ['nullable', 'string', 'max:120'],
            'lines.*.notes' => ['nullable', 'string', 'max:1000'],
        ])->validate();

        $this->assertUniqueOpnameParts($lines);
        usort($lines, fn (array $a, array $b) => (int) $a['part_id'] <=> (int) $b['part_id']);
        foreach ($lines as $line) {
            app(StockOpnameService::class)->reconcile(
                (int) $line['part_id'],
                (int) $line['quantity'],
                (int) $line['system_stock'],
                isset($line['fallback_unit_cost']) ? (string) $line['fallback_unit_cost'] : null,
                $line['reference'] ?? null,
                $line['notes'] ?? null,
                $userId,
            );
        }
    }

    private function assertUniqueOpnameParts(array $lines): void
    {
        $partIds = array_column($lines, 'part_id');
        if (count($partIds) !== count(array_unique($partIds))) {
            throw ValidationException::withMessages(['lines' => 'Barang yang sama hanya boleh dimasukkan satu kali dalam satu sesi opname.']);
        }
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:categories,name']]);
        Category::create($data);

        return redirect()->route('inventory.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
        ]);
        $category->update($data);

        return redirect()->route('inventory.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('inventory.index')->with('success', 'Kategori berhasil dihapus.');
    }

    public function storeBrand(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:brands,name'],
        ]);

        Brand::query()->create($data);

        return back()->with('success', 'Merek berhasil ditambahkan.');
    }

    public function updateBrand(Request $request, Brand $brand): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('brands', 'name')->ignore($brand->id)],
        ]);

        DB::transaction(function () use ($brand, $data) {
            $lockedBrand = Brand::query()->lockForUpdate()->findOrFail($brand->id);
            $oldName = $lockedBrand->name;
            $lockedBrand->update($data);
            SparePart::query()->where('brand_id', $lockedBrand->id)->update(['brand' => $data['name']]);

            // Barang legacy mungkin hanya menyimpan teks merek, tanpa brand_id.
            SparePart::query()->whereNull('brand_id')->where('brand', $oldName)->update(['brand' => $data['name']]);
        });

        return back()->with('success', 'Merek berhasil diperbarui.');
    }

    public function destroyBrand(Brand $brand): RedirectResponse
    {
        DB::transaction(function () use ($brand) {
            $lockedBrand = Brand::query()->lockForUpdate()->findOrFail($brand->id);
            SparePart::query()->where('brand_id', $lockedBrand->id)->update([
                'brand_id' => null,
                'brand' => null,
            ]);
            $lockedBrand->delete();
        });

        return back()->with('success', 'Merek berhasil dihapus.');
    }

    public function updateHjNames(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hj1_name' => ['nullable', 'string', 'max:40'],
            'hj2_name' => ['nullable', 'string', 'max:40'],
            'hj3_name' => ['nullable', 'string', 'max:40'],
            'hj4_name' => ['nullable', 'string', 'max:40'],
            'hj5_name' => ['nullable', 'string', 'max:40'],
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data as $key => $name) {
                Setting::setSetting($key, trim((string) $name));
            }
        });

        return back()->with('success', 'Nama tingkatan harga jual berhasil diperbarui.');
    }

    private function assertUniqueUnitNames(array $units): void
    {
        $seen = [];
        foreach ($units as $unit) {
            $name = trim((string) ($unit['name'] ?? ''));
            $key = mb_strtolower($name);
            if (isset($seen[$key])) {
                throw ValidationException::withMessages(['units' => 'Nama satuan tambahan tidak boleh duplikat.']);
            }
            $seen[$key] = true;
        }
    }

    public function storeSupplier(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);
        Supplier::create($data);

        return redirect()->route('inventory.index')->with('success', 'Pemasok berhasil ditambahkan.');
    }

    public function destroySupplier(Supplier $supplier): RedirectResponse
    {
        if ($supplier->purchases()->exists()) {
            return back()->with('error', 'Supplier dengan riwayat pembelian tidak dapat dihapus.');
        }

        $supplier->delete();

        return redirect()->route('inventory.index')->with('success', 'Pemasok berhasil dihapus.');
    }
}
