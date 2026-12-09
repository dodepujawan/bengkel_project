<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\SparePart;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(): View
    {
        return view('purchases.index', [
            'purchases' => Purchase::query()->with('supplier')->withCount('items')->latest()->paginate(15),
        ]);
    }

    public function debts(): View
    {
        $postedPurchases = Purchase::query()->where('status', 'posted');

        return view('purchases.debts', [
            'debts' => (clone $postedPurchases)
                ->with('supplier')
                ->whereColumn('paid', '<', 'total')
                ->latest('posted_at')
                ->paginate(10, ['*'], 'debts_page'),
            'report' => (clone $postedPurchases)
                ->with('supplier')
                ->latest('posted_at')
                ->paginate(15, ['*'], 'report_page'),
            'debtTotal' => (clone $postedPurchases)
                ->whereColumn('paid', '<', 'total')
                ->sum(DB::raw('total - paid')),
            'debtCount' => (clone $postedPurchases)
                ->whereColumn('paid', '<', 'total')
                ->count(),
        ]);
    }

    public function create(): View
    {
        return view('purchases.create', [
            'purchase' => null,
            'suppliers' => Supplier::query()->orderBy('name')->get(),
            'parts' => SparePart::query()->orderBy('name')->get(['id', 'sku', 'name', 'unit', 'stock', 'purchase_price']),
            'initialItems' => [['spare_part_id' => '', 'quantity' => 1, 'unit_cost' => 0]],
        ]);
    }

    public function editDraft(Purchase $purchase): View|RedirectResponse
    {
        if ($purchase->status !== 'draft') {
            return redirect()->route('purchases.show', $purchase);
        }

        return view('purchases.create', [
            'purchase' => $purchase->load('items'),
            'suppliers' => Supplier::query()->orderBy('name')->get(),
            'parts' => SparePart::query()->orderBy('name')->get(['id', 'sku', 'name', 'unit', 'stock', 'purchase_price']),
            'initialItems' => $purchase->items->map(fn ($item) => [
                'spare_part_id' => $item->spare_part_id,
                'quantity' => $item->quantity,
                'unit_cost' => (float) $item->unit_cost,
                'discount_percent' => (float) $item->discount_percent,
            ])->all(),
        ]);
    }

    public function storeDraft(Request $request): JsonResponse|RedirectResponse
    {
        $purchase = $this->persistDraft($this->validatedDraft($request), $request);

        if ($request->expectsJson()) {
            return response()->json(['id' => $purchase->id, 'number' => $purchase->number]);
        }

        return redirect()->route('purchases.edit', $purchase)->with('success', 'Draft pembelian berhasil disimpan.');
    }

    public function updateDraft(Request $request, Purchase $purchase): JsonResponse|RedirectResponse
    {
        $purchase = $this->persistDraft($this->validatedDraft($request), $request, $purchase);

        if ($request->expectsJson()) {
            return response()->json(['id' => $purchase->id, 'number' => $purchase->number]);
        }

        return redirect()->route('purchases.edit', $purchase)->with('success', 'Draft pembelian berhasil diperbarui.');
    }

    public function destroyDraft(Purchase $purchase): RedirectResponse
    {
        DB::transaction(function () use ($purchase) {
            $draft = Purchase::query()->lockForUpdate()->findOrFail($purchase->id);

            if ($draft->status !== 'draft') {
                throw ValidationException::withMessages(['purchase' => 'Pembelian yang sudah diposting tidak dapat dihapus.']);
            }

            $draft->delete();
        });

        return redirect()->route('purchases.index')->with('success', 'Draft pembelian berhasil dihapus.');
    }

    public function post(Request $request, Purchase $purchase): JsonResponse|RedirectResponse
    {
        $payment = $request->validate([
            'payment_method' => ['required', Rule::in(['cash', 'transfer', 'credit'])],
            'paid' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);

        $purchase = DB::transaction(function () use ($request, $purchase, $payment) {
            $purchase = Purchase::query()->lockForUpdate()->with('items')->findOrFail($purchase->id);

            if ($purchase->status !== 'draft') {
                throw ValidationException::withMessages(['purchase' => 'Pembelian ini sudah diposting.']);
            }
            if (! $purchase->supplier_id || ! Supplier::query()->whereKey($purchase->supplier_id)->exists()) {
                throw ValidationException::withMessages(['supplier_id' => 'Pilih supplier yang masih aktif sebelum posting.']);
            }
            if ($purchase->items->isEmpty()) {
                throw ValidationException::withMessages(['items' => 'Tambahkan minimal satu barang sebelum posting pembelian.']);
            }

            $totalCents = (int) round((float) $purchase->total * 100);
            $tenderedCents = (int) round((float) $payment['paid'] * 100);
            $paidCents = $tenderedCents;
            $changeCents = 0;

            if ($payment['payment_method'] === 'credit') {
                if ($tenderedCents > $totalCents) {
                    throw ValidationException::withMessages(['paid' => 'Pembayaran kredit tidak boleh melebihi total pembelian.']);
                }
            } elseif ($payment['payment_method'] === 'cash') {
                if ($tenderedCents < $totalCents) {
                    throw ValidationException::withMessages(['paid' => 'Pembayaran tunai harus mencukupi total pembelian.']);
                }
                $paidCents = $totalCents;
                $changeCents = $tenderedCents - $totalCents;
            } elseif ($tenderedCents !== $totalCents) {
                throw ValidationException::withMessages(['paid' => 'Pembayaran non-tunai harus sama dengan total pembelian.']);
            }

            $partIds = $purchase->items->pluck('spare_part_id')->filter()->unique()->sort()->values();
            $parts = SparePart::query()->whereIn('id', $partIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            if ($parts->count() !== $partIds->count()) {
                throw ValidationException::withMessages(['items' => 'Ada barang yang sudah dihapus. Periksa kembali Draft pembelian.']);
            }

            foreach ($purchase->items as $item) {
                $part = $parts->get($item->spare_part_id);
                $before = $part->stock;
                $after = $before + $item->quantity;
                if ($after > 4294967295) {
                    throw ValidationException::withMessages(['items' => "Jumlah stok {$part->name} melebihi kapasitas."]);
                }
                $part->update(['stock' => $after]);
                $part->movements()->create([
                    'type' => 'masuk',
                    'quantity' => $item->quantity,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference' => $purchase->number,
                    'notes' => 'Pembelian dari '.$purchase->supplier?->name,
                ]);
            }

            $purchase->update([
                'status' => 'posted',
                'payment_method' => $payment['payment_method'],
                'paid' => $this->money($paidCents),
                'change' => $this->money($changeCents),
                'posted_at' => now(),
                'user_id' => $request->user()->id,
            ]);

            if ($paidCents > 0) {
                $purchase->payments()->create([
                    'method' => $payment['payment_method'],
                    'amount' => $this->money($paidCents),
                    'user_id' => $request->user()->id,
                    'paid_at' => now(),
                ]);
            }

            return $purchase;
        });

        if ($request->expectsJson()) {
            return response()->json(['redirect' => route('purchases.show', $purchase)]);
        }

        return redirect()->route('purchases.show', $purchase)->with('success', 'Pembelian diposting, stok diperbarui, dan invoice supplier dibuat.');
    }

    public function show(Purchase $purchase): View|RedirectResponse
    {
        if ($purchase->status === 'draft') {
            return redirect()->route('purchases.edit', $purchase);
        }

        $purchase->load(['supplier', 'items', 'payments.user', 'user']);

        return view('purchases.show', [
            'purchase' => $purchase,
            'discountTotal' => $purchase->items->sum(fn ($item) => (float) $item->discount_amount),
        ]);
    }

    public function storePayment(Request $request, Purchase $purchase): RedirectResponse
    {
        $data = $request->validate([
            'method' => ['required', Rule::in(['cash', 'transfer'])],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999.99'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $purchase, $data) {
            $lockedPurchase = Purchase::query()->lockForUpdate()->findOrFail($purchase->id);
            if ($lockedPurchase->status !== 'posted') {
                throw ValidationException::withMessages(['purchase' => 'Pembayaran hanya dapat dicatat untuk pembelian yang sudah diposting.']);
            }

            $amountCents = (int) round((float) $data['amount'] * 100);
            if ($amountCents < 1) {
                throw ValidationException::withMessages(['amount' => 'Jumlah pembayaran minimal Rp 0,01.']);
            }
            $paidCents = (int) round((float) $lockedPurchase->paid * 100);
            $totalCents = (int) round((float) $lockedPurchase->total * 100);
            if ($amountCents > $totalCents - $paidCents) {
                throw ValidationException::withMessages(['amount' => 'Pembayaran melebihi sisa utang supplier.']);
            }

            $lockedPurchase->payments()->create([
                'method' => $data['method'],
                'amount' => $this->money($amountCents),
                'notes' => $data['notes'] ?? null,
                'user_id' => $request->user()->id,
                'paid_at' => now(),
            ]);
            $lockedPurchase->update(['paid' => $this->money($paidCents + $amountCents)]);
        });

        $destination = $request->routeIs('debts.payments.store') ? 'debts.index' : 'purchases.show';

        return redirect()->route($destination, $destination === 'debts.index' ? [] : ['purchase' => $purchase])
            ->with('success', 'Pembayaran utang supplier berhasil dicatat.');
    }

    private function validatedDraft(Request $request): array
    {
        return $request->validate([
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'supplier_invoice_number' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.spare_part_id' => ['required', 'integer', 'exists:spare_parts,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999999'],
            'items.*.unit_cost' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'items.*.discount_percent' => ['required', 'numeric', 'min:0', 'max:100', 'decimal:0,2'],
        ]);
    }

    private function persistDraft(array $data, Request $request, ?Purchase $draft = null): Purchase
    {
        return DB::transaction(function () use ($data, $request, $draft) {
            if ($draft) {
                $draft = Purchase::query()->lockForUpdate()->findOrFail($draft->id);
                if ($draft->status !== 'draft') {
                    throw ValidationException::withMessages(['purchase' => 'Pembelian yang sudah diposting tidak dapat diubah.']);
                }
            }

            $partIds = collect($data['items'])->pluck('spare_part_id')->unique()->sort()->values();
            $parts = SparePart::query()->whereIn('id', $partIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            if ($parts->count() !== $partIds->count()) {
                throw ValidationException::withMessages(['items' => 'Ada barang yang tidak tersedia. Muat ulang form pembelian.']);
            }

            $totalCents = 0;
            $maxCents = 99999999999999;
            $lines = [];
            foreach ($data['items'] as $line) {
                $part = $parts->get($line['spare_part_id']);
                $unitCostCents = (int) round((float) $line['unit_cost'] * 100);
                if ($unitCostCents > intdiv($maxCents, $line['quantity'])) {
                    throw ValidationException::withMessages(['items' => 'Subtotal satu barang melebihi batas nilai pembelian.']);
                }
                $grossCents = $unitCostCents * $line['quantity'];
                $discountPercent = (float) $line['discount_percent'];
                $discountCents = (int) round($grossCents * $discountPercent / 100);
                $subtotalCents = $grossCents - $discountCents;
                if ($totalCents > $maxCents - $subtotalCents) {
                    throw ValidationException::withMessages(['items' => 'Total pembelian melebihi batas nilai transaksi.']);
                }
                $totalCents += $subtotalCents;
                $lines[] = [
                    'part' => $part,
                    'quantity' => $line['quantity'],
                    'unit_cost' => $this->money($unitCostCents),
                    'discount_percent' => number_format($discountPercent, 2, '.', ''),
                    'discount_amount' => $this->money($discountCents),
                    'subtotal' => $this->money($subtotalCents),
                ];
            }

            $draft ??= new Purchase([
                'number' => $this->nextPurchaseNumber(),
                'status' => 'draft',
                'user_id' => $request->user()->id,
            ]);
            $draft->fill([
                'supplier_id' => $data['supplier_id'],
                'supplier_invoice_number' => $data['supplier_invoice_number'] ?? null,
                'notes' => $data['notes'] ?? null,
                'total' => $this->money($totalCents),
            ]);
            $draft->save();
            $draft->items()->delete();

            foreach ($lines as $line) {
                $draft->items()->create([
                    'spare_part_id' => $line['part']->id,
                    'sku' => $line['part']->sku,
                    'name' => $line['part']->name,
                    'quantity' => $line['quantity'],
                    'unit_cost' => $line['unit_cost'],
                    'discount_percent' => $line['discount_percent'],
                    'discount_amount' => $line['discount_amount'],
                    'subtotal' => $line['subtotal'],
                ]);
            }

            return $draft;
        });
    }

    private function money(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }

    private function nextPurchaseNumber(): string
    {
        $year = (int) now()->format('Y');
        DB::table('purchase_number_sequences')->insertOrIgnore([
            'year' => $year,
            'last_number' => 0,
        ]);
        $sequence = DB::table('purchase_number_sequences')->where('year', $year)->lockForUpdate()->first();
        $nextNumber = $sequence->last_number + 1;
        DB::table('purchase_number_sequences')->where('year', $year)->update(['last_number' => $nextNumber]);

        return sprintf('PB-%04d-%06d', $year, $nextNumber);
    }
}
