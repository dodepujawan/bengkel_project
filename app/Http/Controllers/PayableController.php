<?php

namespace App\Http\Controllers;

use App\Models\AccountingSetting;
use App\Models\JournalEntry;
use App\Models\PayableReceipt;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use App\Models\PurchaseReturn;
use App\Models\Supplier;
use App\Services\AccountingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PayableController extends Controller
{
    public function index(Request $request): View
    {
        [$start, $end] = $this->period($request);
        $suppliers = $this->summaries($start, $end);
        $totals = [
            'opening' => $suppliers->sum('opening_balance_cents'),
            'purchases' => $suppliers->sum('purchases_cents'),
            'payments' => $suppliers->sum('payments_cents'),
            'returns' => $suppliers->sum('returns_cents'),
            'ending' => $suppliers->sum('ending_balance_cents'),
        ];

        return view('purchases.debt-summary', compact('suppliers', 'start', 'end', 'totals'));
    }

    public function receipts(): View
    {
        return view('purchases.payable-receipts', [
            'receipts' => PayableReceipt::query()
                ->with('supplier')
                ->withCount('items')
                ->latest('paid_at')
                ->paginate(20),
            'isList' => true,
        ]);
    }

    public function card(Request $request, Supplier $supplier): View
    {
        [$start, $end] = $this->period($request);
        $summary = $this->summaries($start, $end)->firstWhere('id', $supplier->id);
        $accounting = app(AccountingService::class);
        $openingBalanceCents = (int) ($summary?->opening_balance_cents ?? 0);
        $transactions = collect();
        $periodRange = [$start->toDateTimeString(), $end->toDateTimeString()];

        Purchase::query()
            ->where('supplier_id', $supplier->id)
            ->where('status', 'posted')
            ->whereBetween('posted_at', $periodRange)
            ->get(['id', 'number', 'posted_at', 'total'])
            ->each(function (Purchase $purchase) use ($transactions, $accounting): void {
                $transactions->push([
                    'sort_at' => $purchase->posted_at->format('Y-m-d H:i:s'),
                    'sort_order' => 0,
                    'id' => $purchase->id,
                    'date' => $purchase->posted_at,
                    'number' => $purchase->number,
                    'description' => 'Pembelian',
                    'purchase_cents' => $accounting->cents($purchase->total),
                    'payment_cents' => 0,
                    'return_cents' => 0,
                ]);
            });

        PurchasePayment::query()
            ->whereHas('purchase', fn (Builder $query) => $query
                ->where('supplier_id', $supplier->id)
                ->where('status', 'posted'))
            ->whereBetween('paid_at', $periodRange)
            ->with(['purchase', 'payableReceipt'])
            ->get()
            ->each(function (PurchasePayment $payment) use ($transactions, $accounting): void {
                $transactions->push([
                    'sort_at' => $payment->paid_at->format('Y-m-d H:i:s'),
                    'sort_order' => 1,
                    'id' => $payment->id,
                    'date' => $payment->paid_at,
                    'number' => $payment->payableReceipt?->number ?? 'BYR-'.$payment->id,
                    'description' => 'Pembayaran '.$payment->purchase->number.' · '.$payment->method,
                    'purchase_cents' => 0,
                    'payment_cents' => $accounting->cents($payment->amount),
                    'return_cents' => 0,
                ]);
            });

        PurchaseReturn::query()
            ->whereHas('purchase', fn (Builder $query) => $query
                ->where('supplier_id', $supplier->id)
                ->where('status', 'posted'))
            ->where('settlement_method', 'supplier_credit')
            ->whereBetween('return_date', [$start->toDateString(), $end->toDateString()])
            ->with('purchase')
            ->get()
            ->each(function (PurchaseReturn $return) use ($transactions, $accounting): void {
                $transactions->push([
                    'sort_at' => $return->return_date->toDateString().' 23:59:59',
                    'sort_order' => 2,
                    'id' => $return->id,
                    'date' => $return->return_date,
                    'number' => $return->number ?? 'RETUR-'.$return->id,
                    'description' => 'Potongan retur '.$return->purchase->number,
                    'purchase_cents' => 0,
                    'payment_cents' => 0,
                    'return_cents' => $accounting->cents($return->total),
                ]);
            });

        $runningBalanceCents = $openingBalanceCents;
        $rows = collect([[
            'date' => $start,
            'number' => 'SALDO AWAL',
            'description' => 'Saldo sebelum periode',
            'purchase_cents' => 0,
            'payment_cents' => 0,
            'return_cents' => 0,
            'balance_cents' => $runningBalanceCents,
        ]]);
        $transactions->sortBy(fn (array $transaction) => sprintf(
            '%s-%d-%012d',
            $transaction['sort_at'],
            $transaction['sort_order'],
            $transaction['id'],
        ))->each(function (array $transaction) use (&$runningBalanceCents, $rows): void {
            $runningBalanceCents += $transaction['purchase_cents']
                - $transaction['payment_cents']
                - $transaction['return_cents'];
            $rows->push([...$transaction, 'balance_cents' => $runningBalanceCents]);
        });

        return view('purchases.debt-card', [
            'supplier' => $supplier,
            'start' => $start,
            'end' => $end,
            'summary' => [
                'opening_balance_cents' => $openingBalanceCents,
                'purchases_cents' => (int) ($summary?->purchases_cents ?? 0),
                'payments_cents' => (int) ($summary?->payments_cents ?? 0),
                'returns_cents' => (int) ($summary?->returns_cents ?? 0),
                'ending_balance_cents' => $runningBalanceCents,
            ],
            'rows' => $rows,
        ]);
    }

    private function period(Request $request): array
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);
        $start = CarbonImmutable::parse($filters['start_date'] ?? now()->startOfMonth()->toDateString())->startOfDay();
        $end = CarbonImmutable::parse($filters['end_date'] ?? now()->endOfMonth()->toDateString())->endOfDay();
        if ($start->greaterThan($end)) {
            throw ValidationException::withMessages(['start_date' => 'Tanggal awal tidak boleh melewati tanggal akhir.']);
        }

        return [$start, $end];
    }

    private function summaries(CarbonImmutable $start, CarbonImmutable $end)
    {
        $accounting = app(AccountingService::class);
        $startDateTime = $start->toDateTimeString();
        $endDateTime = $end->toDateTimeString();
        $startDate = $start->toDateString();
        $endDate = $end->toDateString();

        $openingPurchases = Purchase::query()
            ->where('status', 'posted')
            ->whereNotNull('supplier_id')
            ->where('posted_at', '<', $startDateTime)
            ->selectRaw('supplier_id, SUM(total) AS amount')
            ->groupBy('supplier_id')
            ->pluck('amount', 'supplier_id');
        $openingPayments = DB::table('purchase_payments')
            ->join('purchases', 'purchases.id', '=', 'purchase_payments.purchase_id')
            ->where('purchases.status', 'posted')
            ->whereNotNull('purchases.supplier_id')
            ->where('purchase_payments.paid_at', '<', $startDateTime)
            ->selectRaw('purchases.supplier_id AS supplier_id, SUM(purchase_payments.amount) AS amount')
            ->groupBy('purchases.supplier_id')
            ->pluck('amount', 'supplier_id');
        $openingReturns = DB::table('purchase_returns')
            ->join('purchases', 'purchases.id', '=', 'purchase_returns.purchase_id')
            ->where('purchases.status', 'posted')
            ->whereNotNull('purchases.supplier_id')
            ->where('purchase_returns.settlement_method', 'supplier_credit')
            ->where('purchase_returns.return_date', '<', $startDate)
            ->selectRaw('purchases.supplier_id AS supplier_id, SUM(purchase_returns.total) AS amount')
            ->groupBy('purchases.supplier_id')
            ->pluck('amount', 'supplier_id');

        $periodPurchases = Purchase::query()
            ->where('status', 'posted')
            ->whereNotNull('supplier_id')
            ->whereBetween('posted_at', [$startDateTime, $endDateTime])
            ->selectRaw('supplier_id, SUM(total) AS amount')
            ->groupBy('supplier_id')
            ->pluck('amount', 'supplier_id');
        $periodPayments = DB::table('purchase_payments')
            ->join('purchases', 'purchases.id', '=', 'purchase_payments.purchase_id')
            ->where('purchases.status', 'posted')
            ->whereNotNull('purchases.supplier_id')
            ->whereBetween('purchase_payments.paid_at', [$startDateTime, $endDateTime])
            ->selectRaw('purchases.supplier_id AS supplier_id, SUM(purchase_payments.amount) AS amount')
            ->groupBy('purchases.supplier_id')
            ->pluck('amount', 'supplier_id');
        $periodReturns = DB::table('purchase_returns')
            ->join('purchases', 'purchases.id', '=', 'purchase_returns.purchase_id')
            ->where('purchases.status', 'posted')
            ->whereNotNull('purchases.supplier_id')
            ->where('purchase_returns.settlement_method', 'supplier_credit')
            ->whereBetween('purchase_returns.return_date', [$startDate, $endDate])
            ->selectRaw('purchases.supplier_id AS supplier_id, SUM(purchase_returns.total) AS amount')
            ->groupBy('purchases.supplier_id')
            ->pluck('amount', 'supplier_id');

        return Supplier::query()
            ->orderBy('name')
            ->get(['id', 'name', 'phone'])
            ->each(function (Supplier $supplier) use (
                $accounting,
                $openingPurchases,
                $openingPayments,
                $openingReturns,
                $periodPurchases,
                $periodPayments,
                $periodReturns,
            ): void {
                $openingCents = $accounting->cents($openingPurchases->get($supplier->id, 0))
                    - $accounting->cents($openingPayments->get($supplier->id, 0))
                    - $accounting->cents($openingReturns->get($supplier->id, 0));
                $purchaseCents = $accounting->cents($periodPurchases->get($supplier->id, 0));
                $paymentCents = $accounting->cents($periodPayments->get($supplier->id, 0));
                $returnCents = $accounting->cents($periodReturns->get($supplier->id, 0));
                $endingCents = $openingCents + $purchaseCents - $paymentCents - $returnCents;
                $supplier->setAttribute('opening_balance_cents', $openingCents);
                $supplier->setAttribute('purchases_cents', $purchaseCents);
                $supplier->setAttribute('payments_cents', $paymentCents);
                $supplier->setAttribute('returns_cents', $returnCents);
                $supplier->setAttribute('ending_balance_cents', $endingCents);
            })
            ->filter(fn (Supplier $supplier) => $supplier->opening_balance_cents !== 0
                || $supplier->purchases_cents !== 0
                || $supplier->payments_cents !== 0
                || $supplier->returns_cents !== 0)
            ->values();
    }

    public function create(Request $request): View
    {
        $filters = $request->validate([
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
        ]);

        return $this->receiptForm(isset($filters['supplier_id']) ? (int) $filters['supplier_id'] : null, null);
    }

    public function edit(PayableReceipt $receipt): View
    {
        return $this->receiptForm($receipt->supplier_id, $receipt->load(['items', 'payments']));
    }

    private function receiptForm(?int $supplierId, ?PayableReceipt $editingReceipt): View
    {
        $balanceSql = 'total - paid - COALESCE((SELECT SUM(purchase_returns.total) FROM purchase_returns WHERE purchase_returns.purchase_id = purchases.id AND purchase_returns.settlement_method = ?), 0)';
        $supplierSummaries = Purchase::query()
            ->where('status', 'posted')
            ->whereNotNull('supplier_id')
            ->whereRaw($balanceSql.' > 0', ['supplier_credit'])
            ->select('supplier_id')
            ->selectRaw('COUNT(*) AS debt_count')
            ->selectRaw('SUM('.$balanceSql.') AS debt_total', ['supplier_credit'])
            ->groupBy('supplier_id')
            ->get()
            ->keyBy('supplier_id');
        $suppliers = Supplier::query()
            ->whereIn('id', $supplierSummaries->keys())
            ->orderBy('name')
            ->get(['id', 'name', 'phone']);
        if ($supplierId && ! $suppliers->contains('id', $supplierId)) {
            $selectedSupplierForEdit = Supplier::query()->find($supplierId);
            if ($selectedSupplierForEdit) {
                $suppliers->push($selectedSupplierForEdit);
            }
        }
        $suppliers->each(function (Supplier $supplier) use ($supplierSummaries): void {
            $summary = $supplierSummaries->get($supplier->id);
            $supplier->setAttribute('debt_count', (int) ($summary->debt_count ?? 0));
            $supplier->setAttribute('debt_total', $summary->debt_total ?? '0.00');
        });

        $purchases = Purchase::query()
            ->where('status', 'posted')
            ->where('supplier_id', $supplierId ?? 0)
            ->with('returns')
            ->withCount('items')
            ->where(function (Builder $query) use ($editingReceipt): void {
                $query->whereRaw(
                    'total - paid - COALESCE((SELECT SUM(purchase_returns.total) FROM purchase_returns WHERE purchase_returns.purchase_id = purchases.id AND purchase_returns.settlement_method = ?), 0) > 0',
                    ['supplier_credit'],
                );
                if ($editingReceipt) {
                    $query->orWhereHas('payments', fn (Builder $payments) => $payments
                        ->where('payable_receipt_id', $editingReceipt->id));
                    $query->orWhereHas('payableReceiptItems', fn (Builder $items) => $items
                        ->where('payable_receipt_id', $editingReceipt->id));
                }
            })
            ->latest('posted_at')
            ->get();
        $accounting = app(AccountingService::class);
        $receiptItems = $editingReceipt?->items->keyBy('purchase_id') ?? collect();
        $receiptPayments = $editingReceipt?->payments->keyBy('purchase_id') ?? collect();
        foreach ($purchases as $purchase) {
            $receiptItem = $receiptItems->get($purchase->id);
            $receiptPayment = $receiptPayments->get($purchase->id);
            $currentPostedAmountCents = $receiptPayment ? $accounting->cents($receiptPayment->amount) : 0;
            $purchase->setAttribute('receipt_allocation', $receiptItem?->amount ?? $receiptPayment?->amount ?? '');
            $purchase->setAttribute(
                'editable_remaining',
                $accounting->money($accounting->cents($purchase->remaining) + $currentPostedAmountCents),
            );
            $purchase->setAttribute(
                'supplier_return_credit',
                $purchase->returns->where('settlement_method', 'supplier_credit')->sum('total'),
            );
        }

        return view('purchases.payable-receipts', [
            'isList' => false,
            'suppliers' => $suppliers,
            'selectedSupplierId' => $supplierId,
            'selectedSupplier' => $supplierId ? Supplier::query()->find($supplierId) : null,
            'purchases' => $purchases,
            'editingReceipt' => $editingReceipt,
            'receipts' => collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
        ]);

        return $this->saveReceipt($request, Supplier::query()->findOrFail($validated['supplier_id']), null);
    }

    public function update(Request $request, PayableReceipt $receipt): RedirectResponse
    {
        return $this->saveReceipt($request, $receipt->supplier, $receipt);
    }

    public function destroy(PayableReceipt $receipt): RedirectResponse
    {
        $number = $receipt->number;
        $accounting = app(AccountingService::class);
        DB::transaction(function () use ($receipt, $accounting): void {
            $lockedReceipt = PayableReceipt::query()->lockForUpdate()->findOrFail($receipt->id);
            $payments = PurchasePayment::query()
                ->where('payable_receipt_id', $lockedReceipt->id)
                ->lockForUpdate()
                ->get();
            $purchases = Purchase::query()
                ->whereIn('id', $payments->pluck('purchase_id')->unique())
                ->with('returns')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($payments as $payment) {
                $purchase = $purchases->get($payment->purchase_id);
                if (! $purchase) {
                    throw ValidationException::withMessages(['receipt' => 'Faktur pada bukti hutang tidak ditemukan; penghapusan dibatalkan.']);
                }

                $newPaidCents = max(0, $accounting->cents($purchase->paid) - $accounting->cents($payment->amount));
                $purchase->update(['paid' => $accounting->money($newPaidCents)]);
                $payment->delete();
            }

            JournalEntry::query()
                ->where('source_type', 'payable_receipt')
                ->where('source_id', $lockedReceipt->id)
                ->first()
                ?->delete();
            $lockedReceipt->delete();
        }, 3);

        return redirect()->route('debts.receipts.index')->with('success', 'Bukti '.$number.' berhasil dihapus.');
    }

    private function saveReceipt(Request $request, Supplier $supplier, ?PayableReceipt $receipt): RedirectResponse
    {
        $setting = AccountingSetting::query()->first();
        $requestedIntent = $request->input('intent');
        if ($requestedIntent === 'post' && ! $setting) {
            throw ValidationException::withMessages([
                'accounting' => 'Mulai pembukuan dan atur saldo awal kas/bank sebelum memposting transaksi.',
            ]);
        }

        $dateRules = ['required', 'date', 'before_or_equal:today'];
        if ($setting) {
            $dateRules[] = 'after_or_equal:'.$setting->start_date->toDateString();
        }
        $rules = [
            'allocations' => ['required', 'array', 'min:1'],
            'allocations.*' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'method' => ['required', Rule::in(['cash', 'transfer'])],
            'intent' => ['required', Rule::in(['draft', 'post'])],
            'bank_account_code' => [
                'nullable',
                Rule::requiredIf($request->input('method') === 'transfer'),
                Rule::in(['11100000']),
            ],
            'paid_at' => $dateRules,
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
        if ($receipt) {
            $rules['number'] = [
                'required',
                'string',
                'max:20',
                Rule::unique('payable_receipts', 'number')->ignore($receipt->id),
            ];
        }
        $data = $request->validate($rules);

        $purchaseIds = collect(array_keys($data['allocations']))
            ->map(function (int|string $id): int {
                if (! ctype_digit((string) $id) || (int) $id < 1) {
                    throw ValidationException::withMessages(['allocations' => 'Faktur yang dipilih tidak valid.']);
                }

                return (int) $id;
            });
        if ($purchaseIds->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages(['allocations' => 'Faktur yang sama tidak boleh dikirim lebih dari sekali.']);
        }
        $bankAccountCode = $data['method'] === 'transfer' ? $data['bank_account_code'] : null;
        $supplierId = $supplier->id;
        $savedReceipt = null;
        $accounting = app(AccountingService::class);

        DB::transaction(function () use (
            $request,
            $supplierId,
            $receipt,
            $purchaseIds,
            $data,
            $bankAccountCode,
            $accounting,
            &$savedReceipt,
        ): void {
            Supplier::query()->lockForUpdate()->findOrFail($supplierId);
            $lockedReceipt = $receipt
                ? PayableReceipt::query()->lockForUpdate()->findOrFail($receipt->id)
                : null;
            if ($lockedReceipt && (int) $lockedReceipt->supplier_id !== (int) $supplierId) {
                abort(404);
            }
            if ($lockedReceipt?->status === 'posted' && $data['intent'] === 'draft') {
                throw ValidationException::withMessages(['intent' => 'Bukti hutang yang sudah diposting tidak dapat dikembalikan menjadi draft.']);
            }

            $currentPayments = $lockedReceipt
                ? PurchasePayment::query()->where('payable_receipt_id', $lockedReceipt->id)->lockForUpdate()->get()
                : collect();
            $allPurchaseIds = $purchaseIds->concat($currentPayments->pluck('purchase_id'))->unique()->values();
            if ($allPurchaseIds->isEmpty()) {
                throw ValidationException::withMessages(['allocations' => 'Pilih setidaknya satu faktur dan isi jumlah yang dibayar.']);
            }

            $purchases = Purchase::query()
                ->whereIn('id', $allPurchaseIds)
                ->where('supplier_id', $supplierId)
                ->where('status', 'posted')
                ->with('returns')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            if ($purchases->count() !== $allPurchaseIds->count()) {
                throw ValidationException::withMessages(['allocations' => 'Satu atau beberapa faktur bukan milik supplier ini atau tidak dapat dibayar.']);
            }

            $currentPaymentsByPurchase = $currentPayments->keyBy('purchase_id');
            $newAmounts = [];
            $purchasePaidValues = [];
            $totalCents = 0;
            foreach ($purchases as $purchase) {
                $oldAmountCents = $currentPaymentsByPurchase->has($purchase->id)
                    ? $accounting->cents($currentPaymentsByPurchase->get($purchase->id)->amount)
                    : 0;
                $inputAmount = $data['allocations'][$purchase->id] ?? null;
                $newAmountCents = $inputAmount === null || $inputAmount === ''
                    ? 0
                    : $accounting->cents($inputAmount);
                $returnsCents = $purchase->returns
                    ->where('settlement_method', 'supplier_credit')
                    ->sum(fn (PurchaseReturn $return) => $accounting->cents($return->total));
                $basePaidCents = max(0, $accounting->cents($purchase->paid) - $oldAmountCents);
                $availableCents = max(0, $accounting->cents($purchase->total) - $basePaidCents - $returnsCents);
                if ($newAmountCents > $availableCents) {
                    throw ValidationException::withMessages([
                        'allocations.'.$purchase->id => 'Jumlah bayar melebihi saldo faktur setelah potongan retur.',
                    ]);
                }

                $newAmounts[$purchase->id] = $newAmountCents;
                $purchasePaidValues[$purchase->id] = $basePaidCents + $newAmountCents;
                $totalCents += $newAmountCents;
            }
            if ($data['intent'] === 'post' && $totalCents < 1) {
                throw ValidationException::withMessages(['allocations' => 'Isi jumlah pembayaran pada setidaknya satu faktur.']);
            }
            if ($totalCents > $accounting->cents('999999999999.99')) {
                throw ValidationException::withMessages(['allocations' => 'Total pembayaran melebihi batas maksimum bukti hutang.']);
            }

            $paidAt = $data['paid_at'].' 12:00:00';
            $receiptData = [
                'supplier_id' => $supplierId,
                'method' => $data['method'],
                'status' => $data['intent'] === 'post' ? 'posted' : 'draft',
                'bank_account_code' => $bankAccountCode,
                'total' => $accounting->money($totalCents),
                'notes' => $data['notes'] ?? null,
                'paid_at' => $paidAt,
            ];
            if ($lockedReceipt) {
                $receiptData['number'] = $data['number'];
                $lockedReceipt->update($receiptData);
                $savedReceipt = $lockedReceipt;
            } else {
                $receiptData['number'] = $this->nextReceiptNumber();
                $receiptData['user_id'] = $request->user()->id;
                $savedReceipt = PayableReceipt::query()->create($receiptData);
            }

            $savedReceipt->items()->delete();
            foreach ($purchases as $purchase) {
                $newAmountCents = $newAmounts[$purchase->id] ?? 0;
                if ($newAmountCents > 0) {
                    $savedReceipt->items()->create([
                        'purchase_id' => $purchase->id,
                        'amount' => $accounting->money($newAmountCents),
                    ]);
                }
            }

            if ($data['intent'] === 'post') {
                foreach ($purchases as $purchase) {
                    $newAmountCents = $newAmounts[$purchase->id] ?? 0;
                    $currentPayment = $currentPaymentsByPurchase->get($purchase->id);
                    $purchase->update(['paid' => $accounting->money($purchasePaidValues[$purchase->id])]);

                    if ($newAmountCents === 0) {
                        $currentPayment?->delete();
                        continue;
                    }

                    $paymentData = [
                        'payable_receipt_id' => $savedReceipt->id,
                        'method' => $data['method'],
                        'amount' => $accounting->money($newAmountCents),
                        'notes' => $data['notes'] ?? null,
                        'user_id' => $request->user()->id,
                        'paid_at' => $paidAt,
                    ];
                    if ($currentPayment) {
                        $currentPayment->update($paymentData);
                    } else {
                        $purchase->payments()->create($paymentData);
                    }
                }
                $accounting->recordPayableReceipt($savedReceipt, $request->user()->id);
            }
        }, 3);

        return redirect()->route('debts.edit', $savedReceipt)
            ->with('success', $data['intent'] === 'post'
                ? 'Bukti '.$savedReceipt->number.' berhasil diposting.'
                : 'Draft '.$savedReceipt->number.' berhasil disimpan.');
    }

    private function nextReceiptNumber(): string
    {
        $year = (int) now()->format('Y');
        DB::table('payable_receipt_sequences')->insertOrIgnore([
            'year' => $year,
            'last_number' => 0,
        ]);
        $sequence = DB::table('payable_receipt_sequences')->where('year', $year)->lockForUpdate()->first();
        if ($sequence->last_number >= 9999999) {
            throw ValidationException::withMessages(['number' => 'Nomor bukti hutang tahun ini sudah mencapai batas.']);
        }

        $nextNumber = $sequence->last_number + 1;
        DB::table('payable_receipt_sequences')->where('year', $year)->update(['last_number' => $nextNumber]);

        return 'BH'.now()->format('y').str_pad((string) $nextNumber, 7, '0', STR_PAD_LEFT);
    }
}
