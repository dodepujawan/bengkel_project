<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PriceList;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $term = trim((string) request()->query('q'));
        $query = Customer::query()->with('priceList');
        if ($term !== '') {
            $query->where(function ($builder) use ($term) {
                $builder->where('name', 'like', '%'.$term.'%')
                    ->orWhere('code', 'like', '%'.$term.'%')
                    ->orWhere('phone', 'like', '%'.$term.'%');
            });
        }

        return view('customers.index', [
            'customers' => $query->orderBy('name')->paginate(20)->withQueryString(),
            'search' => $term,
            'priceLists' => PriceList::query()->where('is_active', true)->where('is_default', false)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['nullable', 'string', 'max:24', 'unique:customers,code'],
            'name' => ['required', 'string', 'max:160'],
            'address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'vehicle_plate' => ['nullable', 'string', 'max:24'],
            'vehicle_color' => ['nullable', 'string', 'max:40'],
            'vehicle_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'price_list_id' => ['nullable', 'integer', Rule::exists('price_lists', 'id')->where(fn ($query) => $query->where('is_active', true))],
        ]);
        DB::transaction(function () use ($data): void {
            $customer = Customer::query()->create($data);
            if (! $customer->code) {
                $customer->update(['code' => $this->generatedCode($customer->id)]);
            }
        });

        return redirect()->route('customers.index')->with('success', 'Customer berhasil ditambahkan.');
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['nullable', 'string', 'max:24', Rule::unique('customers', 'code')->ignore($customer->id)],
            'name' => ['required', 'string', 'max:160'],
            'address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:160'],
            'vehicle_plate' => ['nullable', 'string', 'max:24'],
            'vehicle_color' => ['nullable', 'string', 'max:40'],
            'vehicle_year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'price_list_id' => ['nullable', 'integer', Rule::exists('price_lists', 'id')->where(fn ($query) => $query->where('is_active', true))],
        ]);
        $data['code'] = $data['code'] ?: $customer->code ?: $this->generatedCode($customer->id);
        $customer->update($data);

        return redirect()->route('customers.index')->with('success', 'Data customer berhasil diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer berhasil dihapus. Data transaksi sebelumnya tetap tersimpan.');
    }

    private function generatedCode(int $id): string
    {
        $base = 'CUS-'.str_pad((string) $id, 6, '0', STR_PAD_LEFT);
        $code = $base;
        $suffix = 1;
        while (Customer::query()->where('code', $code)->exists()) {
            $code = $base.'-'.$suffix++;
        }

        return $code;
    }
}
