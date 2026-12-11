<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\MasterUnit;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:80', 'unique:spare_parts,sku'],
            'name' => ['required', 'string', 'max:160'],
            'brand' => ['nullable', 'string', 'max:100'],
            'vehicle_model' => ['nullable', 'string', 'max:120'],
            'unit' => ['required', 'string', 'max:24'],
            'initial_stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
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
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
        ]);

        $data['selling_price'] = $data['hj1'];
        foreach (['hj2', 'hj3', 'hj4', 'hj5'] as $field) {
            $data[$field] = $data[$field] ?? $data['hj1'];
        }

        DB::transaction(function () use ($data) {
            $initialStock = $data['initial_stock'];
            unset($data['initial_stock']);
            $part = SparePart::create([
                ...$data,
                'stock' => $initialStock,
            ]);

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
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:80', Rule::unique('spare_parts', 'sku')->ignore($sparePart->id)],
            'name' => ['required', 'string', 'max:160'],
            'brand' => ['nullable', 'string', 'max:100'],
            'vehicle_model' => ['nullable', 'string', 'max:120'],
            'unit' => ['required', 'string', 'max:24'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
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
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
        ]);

        $data['selling_price'] = $data['hj1'];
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
                'part' => $sparePart->fresh('units'),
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
