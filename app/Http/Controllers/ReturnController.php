<?php

namespace App\Http\Controllers;

use App\Models\AccountingSetting;
use App\Models\InventoryCostLayer;
use App\Models\JournalEntry;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalesReturn;
use App\Models\SalesReturnItem;
use App\Models\SalesReturnFifoAllocation;
use App\Models\SaleItemFifoAllocation;
use App\Models\SparePart;
use App\Services\AccountingService;
use App\Services\FifoInventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReturnController extends Controller
{
    public function salesIndex(): View
    {
        $sales = Sale::query()
            ->with(['customer', 'user'])
            ->withCount('items')
            ->where('status', 'finished')
            ->where('stock_status', 'POSTED')
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('journal_entries')
                    ->whereColumn('journal_entries.source_id', 'sales.id')
                    ->where('journal_entries.source_type', 'sale');
            })
            ->latest('finished_at')
            ->paginate(12);

        return view('returns.sales_index', compact('sales'));
    }

    public function purchasesIndex(): View
    {
        $purchases = Purchase::query()
            ->with('supplier')
            ->withCount('items')
            ->where('status', 'posted')
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('journal_entries')
                    ->whereColumn('journal_entries.source_id', 'purchases.id')
                    ->where('journal_entries.source_type', 'purchase');
            })
            ->latest('posted_at')
            ->paginate(12);

        return view('returns.purchases_index', compact('purchases'));
    }

    public function createSale(Sale $sale): View|RedirectResponse
    {
        if ($sale->status !== 'finished' || $sale->stock_status !== 'POSTED'
            || ! JournalEntry::query()->where('source_type', 'sale')->where('source_id', $sale->id)->exists()) {
            return redirect()->route('sales.show', $sale)->withErrors(['sale' => 'Retur hanya dapat dibuat dari transaksi yang sudah selesai.']);
        }

        $sale->load('items');
        $returned = SalesReturnItem::query()
            ->whereIn('sale_item_id', $sale->items->pluck('id'))
            ->selectRaw('sale_item_id, SUM(quantity) AS returned_quantity')
            ->groupBy('sale_item_id')
            ->pluck('returned_quantity', 'sale_item_id');

        return view('returns.sales_create', compact('sale', 'returned'));
    }

    public function storeSale(Request $request, Sale $sale): RedirectResponse
    {
        $data = $request->validate([
            'return_date' => ['required', 'date', 'after_or_equal:'.$sale->finished_at?->toDateString(), 'before_or_equal:today'],
            'settlement_method' => ['required', Rule::in(['cash', 'receivable'])],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.sale_item_id' => ['required', 'integer', 'distinct', 'exists:sale_items,id'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
        ]);
        $data['items'] = array_values(array_filter($data['items'], fn ($line) => (int) ($line['quantity'] ?? 0) > 0));
        if ($data['items'] === []) {
            throw ValidationException::withMessages(['items' => 'Masukkan jumlah retur minimal satu barang atau jasa.']);
        }

        DB::transaction(function () use ($request, $sale, $data) {
            if (! AccountingSetting::query()->exists()) {
                throw ValidationException::withMessages(['accounting' => 'Atur saldo awal akuntansi sebelum mencatat retur.']);
            }
            $sale = Sale::query()->lockForUpdate()->findOrFail($sale->id);
            if ($sale->status !== 'finished' || $sale->stock_status !== 'POSTED') {
                throw ValidationException::withMessages(['sale' => 'Retur hanya dapat dibuat dari transaksi yang sudah selesai.']);
            }
            if (! JournalEntry::query()->where('source_type', 'sale')->where('source_id', $sale->id)->exists()) {
                throw ValidationException::withMessages(['sale' => 'Retur tidak tersedia untuk transaksi sebelum tanggal mulai akuntansi.']);
            }

            $return = SalesReturn::query()->create([
                'sale_id' => $sale->id,
                'return_date' => $data['return_date'],
                'settlement_method' => $data['settlement_method'],
                'total' => '0.00',
                'notes' => $data['notes'] ?? null,
                'user_id' => $request->user()->id,
            ]);
            $return->update(['number' => $this->nextSalesReturnNumber()]);

            $fifo = app(FifoInventoryService::class);
            $accounting = app(AccountingService::class);
            $partIds = [];
            $totalAmountCents = 0;
            $totalCostCents = 0;
            $items = [];

            foreach ($data['items'] as $line) {
                $saleItem = SaleItem::query()->where('sale_id', $sale->id)->lockForUpdate()->findOrFail($line['sale_item_id']);
                $previousReturns = SalesReturnItem::query()->where('sale_item_id', $saleItem->id)->get();
                $remainingQuantity = $saleItem->quantity - $previousReturns->sum('quantity');
                if ($line['quantity'] > $remainingQuantity) {
                    throw ValidationException::withMessages(['items' => "Jumlah retur {$saleItem->name} melebihi sisa yang dapat diretur."]);
                }

                $remainingAmount = $fifo->cents($saleItem->subtotal) - $previousReturns->sum(fn ($item) => $fifo->cents($item->amount));
                $amountCents = $line['quantity'] === $remainingQuantity
                    ? $remainingAmount
                    : (int) round($remainingAmount * $line['quantity'] / $remainingQuantity);
                $costCents = 0;
                $allocationSlices = [];
                if ($saleItem->item_type === 'part') {
                    $remainingToAllocate = $line['quantity'];
                    $allocations = SaleItemFifoAllocation::query()
                        ->where('sale_item_id', $saleItem->id)
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get();
                    foreach ($allocations as $allocation) {
                        if ($remainingToAllocate === 0) {
                            break;
                        }
                        $alreadyReturned = SalesReturnFifoAllocation::query()
                            ->where('sale_item_fifo_allocation_id', $allocation->id)
                            ->get();
                        $availableQuantity = $allocation->quantity - $alreadyReturned->sum('quantity');
                        if ($availableQuantity < 1) {
                            continue;
                        }
                        $availableCostCents = $fifo->cents($allocation->cost_total)
                            - $alreadyReturned->sum(fn ($row) => $fifo->cents($row->cost_total));
                        $takenQuantity = min($remainingToAllocate, $availableQuantity);
                        $takenCostCents = $takenQuantity === $availableQuantity
                            ? $availableCostCents
                            : (int) round($availableCostCents * $takenQuantity / $availableQuantity);
                        $allocationSlices[] = [$allocation->id, $takenQuantity, $takenCostCents];
                        $costCents += $takenCostCents;
                        $remainingToAllocate -= $takenQuantity;
                    }
                    if ($remainingToAllocate > 0) {
                        throw ValidationException::withMessages(['items' => "Biaya FIFO untuk {$saleItem->name} tidak tersedia untuk retur."]);
                    }
                }

                $returnItem = $return->items()->create([
                    'sale_item_id' => $saleItem->id,
                    'quantity' => $line['quantity'],
                    'amount' => $fifo->money($amountCents),
                    'cost_total' => $fifo->money($costCents),
                ]);
                if ($saleItem->item_type === 'part') {
                    foreach ($allocationSlices as [$allocationId, $quantity, $cost]) {
                        $returnItem->fifoAllocations()->create([
                            'sale_item_fifo_allocation_id' => $allocationId,
                            'quantity' => $quantity,
                            'cost_total' => $fifo->money($cost),
                        ]);
                    }
                    $partIds[] = $saleItem->spare_part_id;
                    $fifo->receive($saleItem->spare_part_id, 'sales_return', $returnItem->id, $line['quantity'], $costCents);
                }

                $totalAmountCents += $amountCents;
                $totalCostCents += $costCents;
                $items[] = [$saleItem, $line['quantity']];
            }

            if ($data['settlement_method'] === 'receivable') {
                $previousCredits = SalesReturn::query()
                    ->where('sale_id', $sale->id)
                    ->where('settlement_method', 'receivable')
                    ->whereKeyNot($return->id)
                    ->get()
                    ->sum(fn (SalesReturn $return) => $fifo->cents($return->total));
                $availableReceivable = max(0, $fifo->cents($sale->total) - $fifo->cents($sale->paid) - $previousCredits);
                if ($totalAmountCents > $availableReceivable) {
                    throw ValidationException::withMessages(['settlement_method' => 'Nilai retur melebihi piutang pelanggan yang masih terbuka. Pilih pengembalian kas jika uang perlu direfund.']);
                }
            } else {
                $previousCashRefunds = SalesReturn::query()
                    ->where('sale_id', $sale->id)
                    ->where('settlement_method', 'cash')
                    ->whereKeyNot($return->id)
                    ->get()
                    ->sum(fn (SalesReturn $return) => $fifo->cents($return->total));
                $cashReceived = max(0, $fifo->cents($sale->paid) - $fifo->cents($sale->change));
                if ($totalAmountCents > $cashReceived - $previousCashRefunds) {
                    throw ValidationException::withMessages(['settlement_method' => 'Nilai refund melebihi pembayaran yang sudah diterima.']);
                }
            }

            $parts = SparePart::query()->whereIn('id', array_unique($partIds))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            foreach ($items as [$saleItem, $quantity]) {
                if ($saleItem->item_type !== 'part') {
                    continue;
                }
                $part = $parts->get($saleItem->spare_part_id);
                $before = $part->stock;
                if ($before + $quantity > 4294967295) {
                    throw ValidationException::withMessages(['items' => "Stok {$part->name} melebihi kapasitas."]);
                }
                $part->update(['stock' => $before + $quantity]);
                $part->movements()->create([
                    'type' => 'retur_jual',
                    'quantity' => $quantity,
                    'stock_before' => $before,
                    'stock_after' => $before + $quantity,
                    'reference' => $return->number,
                    'notes' => 'Retur penjualan '.$sale->number,
                ]);
            }

            $return->update(['total' => $fifo->money($totalAmountCents)]);
            $settlementAccount = $data['settlement_method'] === 'cash' ? '11000000' : '11200000';
            if ($totalAmountCents + $totalCostCents > 0) {
                $accounting->post($data['return_date'], $return->number, 'Retur penjualan '.$sale->number, 'sales_return', $return->id, $request->user()->id, [
                    ['account' => '41900000', 'debit' => $totalAmountCents],
                    ['account' => $settlementAccount, 'credit' => $totalAmountCents],
                    ['account' => '12000000', 'debit' => $totalCostCents],
                    ['account' => '51000000', 'credit' => $totalCostCents],
                ]);
            }
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Retur penjualan berhasil dicatat dan stok serta jurnal sudah diperbarui.');
    }

    public function createPurchase(Purchase $purchase): View|RedirectResponse
    {
        if ($purchase->status !== 'posted' || ! JournalEntry::query()->where('source_type', 'purchase')->where('source_id', $purchase->id)->exists()) {
            return redirect()->route('purchases.show', $purchase)->withErrors(['purchase' => 'Retur hanya dapat dibuat dari pembelian yang sudah diposting.']);
        }

        $purchase->load('items');
        $layers = InventoryCostLayer::query()
            ->where('source_type', 'purchase')
            ->whereIn('source_id', $purchase->items->pluck('id'))
            ->get()
            ->keyBy('source_id');

        return view('returns.purchases_create', compact('purchase', 'layers'));
    }

    public function storePurchase(Request $request, Purchase $purchase): RedirectResponse
    {
        $data = $request->validate([
            'return_date' => ['required', 'date', 'after_or_equal:'.$purchase->posted_at?->toDateString(), 'before_or_equal:today'],
            'settlement_method' => ['required', Rule::in(['supplier_credit', 'refund_due'])],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.purchase_item_id' => ['required', 'integer', 'distinct', 'exists:purchase_items,id'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
        ]);
        $data['items'] = array_values(array_filter($data['items'], fn ($line) => (int) ($line['quantity'] ?? 0) > 0));
        if ($data['items'] === []) {
            throw ValidationException::withMessages(['items' => 'Masukkan jumlah retur minimal satu barang.']);
        }

        DB::transaction(function () use ($request, $purchase, $data) {
            if (! AccountingSetting::query()->exists()) {
                throw ValidationException::withMessages(['accounting' => 'Atur saldo awal akuntansi sebelum mencatat retur.']);
            }
            $purchase = Purchase::query()->lockForUpdate()->findOrFail($purchase->id);
            if ($purchase->status !== 'posted') {
                throw ValidationException::withMessages(['purchase' => 'Retur hanya dapat dibuat dari pembelian yang sudah diposting.']);
            }
            if (! JournalEntry::query()->where('source_type', 'purchase')->where('source_id', $purchase->id)->exists()) {
                throw ValidationException::withMessages(['purchase' => 'Retur tidak tersedia untuk transaksi sebelum tanggal mulai akuntansi.']);
            }

            $return = PurchaseReturn::query()->create([
                'purchase_id' => $purchase->id,
                'return_date' => $data['return_date'],
                'settlement_method' => $data['settlement_method'],
                'subtotal' => '0.00',
                'tax_amount' => '0.00',
                'total' => '0.00',
                'notes' => $data['notes'] ?? null,
                'user_id' => $request->user()->id,
            ]);
            $return->update(['number' => $this->nextPurchaseReturnNumber()]);

            $fifo = app(FifoInventoryService::class);
            $dppCents = 0;
            foreach ($data['items'] as $line) {
                $item = $purchase->items()->lockForUpdate()->findOrFail($line['purchase_item_id']);
                $costCents = $fifo->returnPurchaseLayer($item->id, $line['quantity']);
                $return->items()->create([
                    'purchase_item_id' => $item->id,
                    'quantity' => $line['quantity'],
                    'amount' => $fifo->money($costCents),
                ]);
                $part = SparePart::query()->whereKey($item->spare_part_id)->lockForUpdate()->firstOrFail();
                if ($part->stock < $line['quantity']) {
                    throw ValidationException::withMessages(['items' => "Stok {$part->name} tidak mencukupi untuk retur pembelian."]);
                }
                $before = $part->stock;
                $part->update(['stock' => $before - $line['quantity']]);
                $part->movements()->create([
                    'type' => 'retur_beli',
                    'quantity' => $line['quantity'],
                    'stock_before' => $before,
                    'stock_after' => $before - $line['quantity'],
                    'reference' => $return->number,
                    'notes' => 'Retur pembelian '.$purchase->number,
                ]);
                $dppCents += $costCents;
            }

            $previousPurchaseReturns = PurchaseReturn::query()
                ->where('purchase_id', $purchase->id)
                ->whereKeyNot($return->id)
                ->get();
            $remainingDppCents = $fifo->cents($purchase->subtotal)
                - $previousPurchaseReturns->sum(fn (PurchaseReturn $return) => $fifo->cents($return->subtotal));
            $remainingTaxCents = $fifo->cents($purchase->tax_amount)
                - $previousPurchaseReturns->sum(fn (PurchaseReturn $return) => $fifo->cents($return->tax_amount));
            $taxCents = $purchase->tax_mode === 'non_ppn'
                ? 0
                : ($dppCents === $remainingDppCents
                    ? $remainingTaxCents
                    : ($remainingDppCents > 0 ? (int) round($remainingTaxCents * $dppCents / $remainingDppCents) : 0));
            $totalCents = $dppCents + $taxCents;
            if ($data['settlement_method'] === 'supplier_credit') {
                $previousCredits = PurchaseReturn::query()
                    ->where('purchase_id', $purchase->id)
                    ->where('settlement_method', 'supplier_credit')
                    ->whereKeyNot($return->id)
                    ->get()
                    ->sum(fn (PurchaseReturn $return) => $fifo->cents($return->total));
                $availablePayable = max(0, $fifo->cents($purchase->total) - $fifo->cents($purchase->paid) - $previousCredits);
                if ($totalCents > $availablePayable) {
                    throw ValidationException::withMessages(['settlement_method' => 'Nilai retur melebihi utang supplier yang masih terbuka. Pilih pengembalian yang menjadi piutang ke supplier.']);
                }
            }

            $return->update([
                'subtotal' => $fifo->money($dppCents),
                'tax_amount' => $fifo->money($taxCents),
                'total' => $fifo->money($totalCents),
            ]);
            $accountCode = $data['settlement_method'] === 'supplier_credit' ? '21000000' : '11300000';
            if ($totalCents > 0) {
                app(AccountingService::class)->post($data['return_date'], $return->number, 'Retur pembelian '.$purchase->number, 'purchase_return', $return->id, $request->user()->id, [
                    ['account' => $accountCode, 'debit' => $totalCents],
                    ['account' => '12000000', 'credit' => $dppCents],
                    ['account' => '13000000', 'credit' => $taxCents],
                ]);
            }
        });

        return redirect()->route('purchases.show', $purchase)->with('success', 'Retur pembelian berhasil dicatat dan stok serta jurnal sudah diperbarui.');
    }

    private function nextSalesReturnNumber(): string
    {
        $year = (int) now()->format('Y');
        DB::table('sales_return_number_sequences')->insertOrIgnore([
            'year' => $year,
            'last_number' => 0,
        ]);
        $sequence = DB::table('sales_return_number_sequences')->where('year', $year)->lockForUpdate()->first();
        if ($sequence->last_number >= 9999999) {
            throw ValidationException::withMessages(['number' => 'Nomor retur penjualan tahun ini sudah mencapai batas.']);
        }
        $nextNumber = $sequence->last_number + 1;
        DB::table('sales_return_number_sequences')->where('year', $year)->update(['last_number' => $nextNumber]);

        return 'RJ'.now()->format('y').str_pad((string) $nextNumber, 7, '0', STR_PAD_LEFT);
    }

    private function nextPurchaseReturnNumber(): string
    {
        $year = (int) now()->format('Y');
        DB::table('purchase_return_number_sequences')->insertOrIgnore([
            'year' => $year,
            'last_number' => 0,
        ]);
        $sequence = DB::table('purchase_return_number_sequences')->where('year', $year)->lockForUpdate()->first();
        if ($sequence->last_number >= 9999999) {
            throw ValidationException::withMessages(['number' => 'Nomor retur pembelian tahun ini sudah mencapai batas.']);
        }
        $nextNumber = $sequence->last_number + 1;
        DB::table('purchase_return_number_sequences')->where('year', $year)->update(['last_number' => $nextNumber]);

        return 'RB'.now()->format('y').str_pad((string) $nextNumber, 7, '0', STR_PAD_LEFT);
    }
}
