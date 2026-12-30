<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\AccountingSetting;
use App\Models\MasterUnit;
use App\Models\SparePart;
use App\Models\SparePartUnit;
use App\Models\StockOpnameDraft;
use App\Models\StockMovement;
use App\Models\Setting;
use App\Models\Supplier;
use App\Services\OpeningBalanceService;
use Illuminate\Database\Eloquent\Builder;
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
            ->with(['category', 'supplier'])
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
            'allParts' => SparePart::query()->orderBy('name')->get(['id', 'sku', 'name', 'stock']),
            'categories' => Category::query()->withCount('spareParts')->orderBy('name')->get(),
            'brands' => Brand::query()->withCount('spareParts')->orderBy('name')->get(),
            'masterUnits' => MasterUnit::query()->orderBy('name')->get(['id', 'name']),
            'suppliers' => Supplier::query()->orderBy('name')->get(),
            'recentMovements' => StockMovement::query()->with('sparePart')->latest()->limit(8)->get(),
            'lowStockParts' => SparePart::query()->with('category')->whereColumn('stock', '<=', 'minimum_stock')->orderBy('stock')->limit(6)->get(),
            'accountingEnabled' => \App\Models\AccountingSetting::query()->exists(),
            'hjNames' => \App\Models\Setting::hjPriceNames(),
            'stats' => [
                'part_count' => SparePart::count(),
                'unit_count' => SparePart::sum('stock'),
                'inventory_value' => SparePart::query()->sum(DB::raw('stock * purchase_price')),
                'low_stock_count' => SparePart::whereColumn('stock', '<=', 'minimum_stock')->count(),
            ],
        ]);
    }

    public function units(): View
    {
        return view('inventory.units', [
            'units' => MasterUnit::query()->orderBy('name')->paginate(20),
        ]);
    }

    public function storeMasterUnit(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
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

    public function update(Request $request, SparePart $sparePart): RedirectResponse|\Illuminate\Http\JsonResponse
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
            'type' => ['required', Rule::in(['masuk', 'keluar', 'opname'])],
            'quantity' => ['required', 'integer', 'min:0'],
            'reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($data['type'] !== 'opname' && $data['quantity'] < 1) {
            throw ValidationException::withMessages(['quantity' => 'Jumlah mutasi harus lebih dari nol.']);
        }

        DB::transaction(function () use ($data, $sparePart) {
            $part = SparePart::query()->lockForUpdate()->findOrFail($sparePart->id);
            $before = $part->stock;

            $after = match ($data['type']) {
                'masuk' => $before + $data['quantity'],
                'keluar' => $before - $data['quantity'],
                'opname' => $data['quantity'],
            };

            if ($after < 0) {
                throw ValidationException::withMessages(['quantity' => 'Stok tidak mencukupi untuk barang keluar.']);
            }

            $part->update(['stock' => $after]);
            $part->movements()->create([
                'type' => $data['type'],
                'quantity' => abs($after - $before),
                'stock_before' => $before,
                'stock_after' => $after,
                'reference' => $data['reference'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return redirect()->route('inventory.index')->with('success', 'Mutasi stok berhasil dicatat.');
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
        $parts = SparePart::query()
            ->with(['category', 'brandRelation', 'supplier', 'units'])
            ->orderBy('name')
            ->get()
            ->map(fn (SparePart $part) => [
                'id' => $part->id,
                'sku' => $part->sku,
                'name' => $part->name,
                'unit' => $part->unit,
                'stock' => $part->stock,
                'minimum_stock' => $part->minimum_stock,
                'purchase_price' => $part->purchase_price,
                'selling_price' => $part->selling_price,
                'fifo_opening_confirmed' => $part->fifo_opening_confirmed,
            ])
            ->values();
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

        return view('inventory.opname', [
            'parts' => $parts,
            'drafts' => $drafts,
            'draft' => $draft,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'brands' => Brand::query()->orderBy('name')->get(['id', 'name']),
            'suppliers' => Supplier::query()->orderBy('name')->get(['id', 'name']),
            'accountingEnabled' => AccountingSetting::query()->exists(),
        ]);
    }

    public function storeOpname(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'intent' => ['nullable', Rule::in(['draft', 'post'])],
            'draft_id' => ['nullable', 'integer', 'exists:stock_opname_drafts,id'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.part_id' => ['nullable', 'integer', 'exists:spare_parts,id'],
            'lines.*.sku' => ['required_without:lines.*.part_id', 'nullable', 'string', 'max:80'],
            'lines.*.name' => ['required_without:lines.*.part_id', 'nullable', 'string', 'max:160'],
            'lines.*.unit' => ['required_without:lines.*.part_id', 'nullable', 'string', 'max:24'],
            'lines.*.quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'lines.*.unit_cost' => ['required', 'numeric', 'min:0'],
            'lines.*.purchase_price' => ['nullable', 'numeric', 'min:0'],
            'lines.*.selling_price' => ['nullable', 'numeric', 'min:0'],
            'lines.*.minimum_stock' => ['nullable', 'integer', 'min:0'],
            'lines.*.category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'lines.*.new_category' => ['nullable', 'string', 'max:100'],
            'lines.*.brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'lines.*.new_brand' => ['nullable', 'string', 'max:100'],
            'lines.*.supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'lines.*.extra_unit_name' => ['nullable', 'string', 'max:24'],
            'lines.*.extra_unit_conversion' => ['nullable', 'integer', 'min:1', 'max:4294967295'],
            'lines.*.location' => ['nullable', 'string', 'max:120'],
        ]);

        $lines = array_values($data['lines']);
        $newSkus = [];
        foreach ($lines as $line) {
            if (! empty($line['part_id'])) {
                continue;
            }
            $sku = trim((string) ($line['sku'] ?? ''));
            $key = mb_strtolower($sku);
            if (isset($newSkus[$key]) || SparePart::query()->where('sku', $sku)->exists()) {
                throw ValidationException::withMessages(['lines' => "SKU {$sku} sudah terdaftar atau muncul lebih dari sekali."]);
            }
            $newSkus[$key] = true;
            if (! empty($line['extra_unit_name']) && empty($line['extra_unit_conversion'])) {
                throw ValidationException::withMessages(['lines' => 'Isi per satuan tambahan wajib diisi jika satuan tambahan digunakan.']);
            }
        }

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
            if (! empty($data['draft_id'])) {
                StockOpnameDraft::query()
                    ->where('user_id', $request->user()->id)
                    ->where('status', 'draft')
                    ->lockForUpdate()
                    ->findOrFail($data['draft_id'])
                    ->delete();
            }
            $this->applyOpnameLines($lines, (int) $request->user()->id);
        });

        return redirect()->route('inventory.opname')->with('success', 'Stok opname berhasil diproses sebagai saldo awal.');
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
            $this->applyOpnameLines($lockedDraft->lines ?? [], (int) $request->user()->id);
            $lockedDraft->delete();
        });

        return redirect()->route('inventory.opname')->with('success', 'Draft stok opname berhasil diproses.');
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
            'lines.*.part_id' => ['nullable', 'integer', 'exists:spare_parts,id'],
            'lines.*.sku' => ['required_without:lines.*.part_id', 'nullable', 'string', 'max:80'],
            'lines.*.name' => ['required_without:lines.*.part_id', 'nullable', 'string', 'max:160'],
            'lines.*.unit' => ['required_without:lines.*.part_id', 'nullable', 'string', 'max:24'],
            'lines.*.quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'lines.*.unit_cost' => ['required', 'numeric', 'min:0'],
        ])->validate();

        $newSkus = [];
        $partIds = [];
        foreach ($lines as $line) {
            if (! empty($line['part_id'])) {
                if (isset($partIds[$line['part_id']])) {
                    throw ValidationException::withMessages(['lines' => 'Barang yang sama hanya boleh dimasukkan satu kali dalam satu sesi opname.']);
                }
                $partIds[$line['part_id']] = true;
            } else {
                $sku = trim((string) $line['sku']);
                $key = mb_strtolower($sku);
                if (isset($newSkus[$key]) || SparePart::query()->where('sku', $sku)->exists()) {
                    throw ValidationException::withMessages(['lines' => "SKU {$sku} sudah terdaftar atau muncul lebih dari sekali."]);
                }
                $newSkus[$key] = true;
            }
        }

        foreach ($lines as $line) {
            $part = null;
            if (! empty($line['part_id'])) {
                $part = SparePart::query()->lockForUpdate()->findOrFail($line['part_id']);
            } else {
                $categoryId = $line['category_id'] ?? null;
                if (! empty($line['new_category'])) {
                    $categoryId = Category::query()->firstOrCreate(['name' => trim($line['new_category'])])->id;
                }
                $brandId = $line['brand_id'] ?? null;
                $brandName = null;
                if (! empty($line['new_brand'])) {
                    $brandName = trim($line['new_brand']);
                    $brandId = Brand::query()->firstOrCreate(['name' => $brandName])->id;
                } elseif ($brandId) {
                    $brandName = Brand::query()->whereKey($brandId)->value('name');
                }
                $sellingPrice = (float) ($line['selling_price'] ?? 0);
                $part = SparePart::query()->create([
                    'sku' => trim($line['sku']),
                    'name' => trim($line['name']),
                    'unit' => trim($line['unit']),
                    'stock' => 0,
                    'minimum_stock' => (int) ($line['minimum_stock'] ?? 0),
                    'purchase_price' => $line['purchase_price'] ?? $line['unit_cost'],
                    'selling_price' => $sellingPrice,
                    'hj1' => $sellingPrice,
                    'hj2' => $sellingPrice,
                    'hj3' => $sellingPrice,
                    'hj4' => $sellingPrice,
                    'hj5' => $sellingPrice,
                    'brand' => $brandName,
                    'brand_id' => $brandId,
                    'category_id' => $categoryId,
                    'supplier_id' => $line['supplier_id'] ?? null,
                    'location' => $line['location'] ?? null,
                ]);

                if (! empty($line['extra_unit_name'])) {
                    $part->units()->create([
                        'name' => trim($line['extra_unit_name']),
                        'conversion_quantity' => (int) $line['extra_unit_conversion'],
                    ]);
                }
            }

            $physicalQuantity = (int) $line['quantity'];
            if ($physicalQuantity < $part->stock) {
                throw ValidationException::withMessages([
                    'lines' => "Jumlah fisik {$part->name} lebih kecil dari stok sistem ({$part->stock}). Koreksi stok berkurang belum didukung; jangan proses opname ini.",
                ]);
            }

            $additionalQuantity = $physicalQuantity - $part->stock;
            if ($part->fifo_opening_confirmed && $additionalQuantity > 0) {
                throw ValidationException::withMessages([
                    'lines' => "Saldo FIFO {$part->name} sudah dikonfirmasi. Tambahan stok harus dicatat melalui pembelian.",
                ]);
            }
            if (! $part->fifo_opening_confirmed || $additionalQuantity > 0) {
                app(OpeningBalanceService::class)->record(
                    $part,
                    $additionalQuantity,
                    $line['unit_cost'],
                    $userId,
                );
            }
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
