<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SalePayment;
use App\Models\SalesReturn;
use App\Models\ReceivableReceipt;
use App\Models\JournalEntry;
use App\Models\AccountingSetting;
use App\Models\Customer;
use App\Models\PriceList;
use App\Models\Service;
use App\Models\SparePart;
use App\Models\SaleItem;
use App\Models\Setting;
use App\Services\AccountingService;
use App\Services\FifoInventoryService;
use App\Services\PendingSaleReconciliationService;
use App\Services\SalesPriceResolver;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SalesController extends Controller
{
    public function index(): View
    {
        return view('sales.index', [
            'sales' => Sale::query()->with('user')->withCount('items')->latest()->paginate(12),
            'pendingStockCount' => Sale::query()->where('status', 'finished')->where('stock_status', 'PENDING')->count(),
        ]);
    }

    public function receivables(Request $request): View
    {
        [$start, $end] = $this->receivablePeriod($request);
        $customers = $this->receivableSummaries($start, $end);
        $totals = [
            'opening' => $customers->sum('opening_balance_cents'),
            'receivables' => $customers->sum('receivables_cents'),
            'payments' => $customers->sum('payments_cents'),
            'returns' => $customers->sum('returns_cents'),
            'ending' => $customers->sum('ending_balance_cents'),
        ];

        return view('sales.receivable-summary', compact('customers', 'start', 'end', 'totals'));
    }

    public function receivableReceipts(): View
    {
        return view('sales.receivables', [
            'receipts' => ReceivableReceipt::query()
                ->with('customer')
                ->withCount('items')
                ->latest('paid_at')
                ->paginate(20),
            'isList' => true,
        ]);
    }

    public function receivableCustomerCard(Request $request, Customer $customer): View
    {
        [$start, $end] = $this->receivablePeriod($request);
        $summary = $this->receivableSummaries($start, $end)->firstWhere('id', $customer->id);
        $accounting = app(AccountingService::class);
        $openingBalanceCents = (int) ($summary?->opening_balance_cents ?? 0);
        $transactions = collect();
        $periodRange = [$start->toDateTimeString(), $end->toDateTimeString()];

        Sale::query()
            ->where('customer_id', $customer->id)
            ->where('status', 'finished')
            ->whereBetween('finished_at', $periodRange)
            ->get(['id', 'number', 'finished_at', 'total'])
            ->each(function (Sale $sale) use ($transactions, $accounting): void {
                $transactions->push([
                    'sort_at' => $sale->finished_at->format('Y-m-d H:i:s'),
                    'sort_order' => 0,
                    'id' => $sale->id,
                    'date' => $sale->finished_at,
                    'number' => $sale->number,
                    'description' => 'Penjualan',
                    'receivable_cents' => $accounting->cents($sale->total),
                    'payment_cents' => 0,
                    'return_cents' => 0,
                ]);
            });

        SalePayment::query()
            ->whereHas('sale', fn (Builder $query) => $query
                ->where('customer_id', $customer->id)
                ->where('status', 'finished'))
            ->whereBetween('paid_at', $periodRange)
            ->with(['sale', 'receivableReceipt'])
            ->get()
            ->each(function (SalePayment $payment) use ($transactions, $accounting): void {
                $transactions->push([
                    'sort_at' => $payment->paid_at->format('Y-m-d H:i:s'),
                    'sort_order' => 2,
                    'id' => $payment->id,
                    'date' => $payment->paid_at,
                    'number' => $payment->receivableReceipt?->number ?? 'PBYR-'.$payment->id,
                    'description' => 'Pembayaran '.$payment->sale->number.' · '.$payment->method,
                    'receivable_cents' => 0,
                    'payment_cents' => $accounting->cents($payment->amount),
                    'return_cents' => 0,
                ]);
            });

        SalesReturn::query()
            ->whereHas('sale', fn (Builder $query) => $query
                ->where('customer_id', $customer->id)
                ->where('status', 'finished'))
            ->where('settlement_method', 'receivable')
            ->whereBetween('return_date', [$start->toDateString(), $end->toDateString()])
            ->with('sale')
            ->get()
            ->each(function (SalesReturn $return) use ($transactions, $accounting): void {
                $transactions->push([
                    'sort_at' => $return->return_date->toDateString().' 23:59:59',
                    'sort_order' => 1,
                    'id' => $return->id,
                    'date' => $return->return_date,
                    'number' => $return->number ?? 'RETUR-'.$return->id,
                    'description' => 'Potongan retur '.$return->sale->number,
                    'receivable_cents' => 0,
                    'payment_cents' => 0,
                    'return_cents' => $accounting->cents($return->total),
                ]);
            });

        $runningBalanceCents = $openingBalanceCents;
        $rows = collect([[
            'date' => $start,
            'number' => 'SALDO AWAL',
            'description' => 'Saldo sebelum periode',
            'receivable_cents' => 0,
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
            $runningBalanceCents += $transaction['receivable_cents']
                - $transaction['payment_cents']
                - $transaction['return_cents'];
            $rows->push([...$transaction, 'balance_cents' => $runningBalanceCents]);
        });

        return view('sales.receivable-card', [
            'customer' => $customer,
            'start' => $start,
            'end' => $end,
            'summary' => [
                'opening_balance_cents' => $openingBalanceCents,
                'receivables_cents' => (int) ($summary?->receivables_cents ?? 0),
                'payments_cents' => (int) ($summary?->payments_cents ?? 0),
                'returns_cents' => (int) ($summary?->returns_cents ?? 0),
                'ending_balance_cents' => $runningBalanceCents,
            ],
            'rows' => $rows,
        ]);
    }

    private function receivablePeriod(Request $request): array
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);
        $startDate = $filters['start_date'] ?? now()->startOfMonth()->toDateString();
        $endDate = $filters['end_date'] ?? now()->endOfMonth()->toDateString();
        $start = CarbonImmutable::parse($startDate)->startOfDay();
        $end = CarbonImmutable::parse($endDate)->endOfDay();
        if ($start->greaterThan($end)) {
            throw ValidationException::withMessages(['start_date' => 'Tanggal awal tidak boleh melewati tanggal akhir.']);
        }

        return [$start, $end];
    }

    private function receivableSummaries(CarbonImmutable $start, CarbonImmutable $end)
    {
        $accounting = app(AccountingService::class);
        $startDateTime = $start->toDateTimeString();
        $endDateTime = $end->toDateTimeString();
        $startDate = $start->toDateString();
        $endDate = $end->toDateString();

        $openingSales = Sale::query()
            ->where('status', 'finished')
            ->whereNotNull('customer_id')
            ->where('finished_at', '<', $startDateTime)
            ->selectRaw('customer_id, SUM(total) AS amount')
            ->groupBy('customer_id')
            ->pluck('amount', 'customer_id');
        $openingPayments = DB::table('sale_payments')
            ->join('sales', 'sales.id', '=', 'sale_payments.sale_id')
            ->where('sales.status', 'finished')
            ->whereNotNull('sales.customer_id')
            ->where('sale_payments.paid_at', '<', $startDateTime)
            ->selectRaw('sales.customer_id AS customer_id, SUM(sale_payments.amount) AS amount')
            ->groupBy('sales.customer_id')
            ->pluck('amount', 'customer_id');
        $openingReturns = DB::table('sales_returns')
            ->join('sales', 'sales.id', '=', 'sales_returns.sale_id')
            ->where('sales.status', 'finished')
            ->whereNotNull('sales.customer_id')
            ->where('sales_returns.settlement_method', 'receivable')
            ->where('sales_returns.return_date', '<', $startDate)
            ->selectRaw('sales.customer_id AS customer_id, SUM(sales_returns.total) AS amount')
            ->groupBy('sales.customer_id')
            ->pluck('amount', 'customer_id');

        $periodSales = Sale::query()
            ->where('status', 'finished')
            ->whereNotNull('customer_id')
            ->whereBetween('finished_at', [$startDateTime, $endDateTime])
            ->selectRaw('customer_id, SUM(total) AS amount')
            ->groupBy('customer_id')
            ->pluck('amount', 'customer_id');
        $periodPayments = DB::table('sale_payments')
            ->join('sales', 'sales.id', '=', 'sale_payments.sale_id')
            ->where('sales.status', 'finished')
            ->whereNotNull('sales.customer_id')
            ->whereBetween('sale_payments.paid_at', [$startDateTime, $endDateTime])
            ->selectRaw('sales.customer_id AS customer_id, SUM(sale_payments.amount) AS amount')
            ->groupBy('sales.customer_id')
            ->pluck('amount', 'customer_id');
        $periodReturns = DB::table('sales_returns')
            ->join('sales', 'sales.id', '=', 'sales_returns.sale_id')
            ->where('sales.status', 'finished')
            ->whereNotNull('sales.customer_id')
            ->where('sales_returns.settlement_method', 'receivable')
            ->whereBetween('sales_returns.return_date', [$startDate, $endDate])
            ->selectRaw('sales.customer_id AS customer_id, SUM(sales_returns.total) AS amount')
            ->groupBy('sales.customer_id')
            ->pluck('amount', 'customer_id');

        return Customer::query()
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'phone'])
            ->each(function (Customer $customer) use (
                $accounting,
                $openingSales,
                $openingPayments,
                $openingReturns,
                $periodSales,
                $periodPayments,
                $periodReturns,
            ): void {
                $openingCents = $accounting->cents($openingSales->get($customer->id, 0))
                    - $accounting->cents($openingPayments->get($customer->id, 0))
                    - $accounting->cents($openingReturns->get($customer->id, 0));
                $receivableCents = $accounting->cents($periodSales->get($customer->id, 0));
                $paymentCents = $accounting->cents($periodPayments->get($customer->id, 0));
                $returnCents = $accounting->cents($periodReturns->get($customer->id, 0));
                $endingCents = $openingCents + $receivableCents - $paymentCents - $returnCents;
                $customer->setAttribute('opening_balance_cents', $openingCents);
                $customer->setAttribute('receivables_cents', $receivableCents);
                $customer->setAttribute('payments_cents', $paymentCents);
                $customer->setAttribute('returns_cents', $returnCents);
                $customer->setAttribute('ending_balance_cents', $endingCents);
            })
            ->filter(fn (Customer $customer) => $customer->opening_balance_cents !== 0
                || $customer->receivables_cents !== 0
                || $customer->payments_cents !== 0
                || $customer->returns_cents !== 0)
            ->values();
    }

    public function createReceivableReceipt(Request $request): View
    {
        $filters = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
        ]);

        return $this->receivableReceiptForm(isset($filters['customer_id']) ? (int) $filters['customer_id'] : null, null);
    }

    public function editReceivableReceipt(ReceivableReceipt $receipt): View
    {
        return $this->receivableReceiptForm($receipt->customer_id, $receipt->load(['items', 'payments']));
    }

    private function receivableReceiptForm(
        ?int $customerId,
        ?ReceivableReceipt $editingReceipt,
    ): View {
        $balanceSql = 'total - paid - COALESCE((SELECT SUM(sales_returns.total) FROM sales_returns WHERE sales_returns.sale_id = sales.id AND sales_returns.settlement_method = ?), 0)';
        $customerSummaries = Sale::query()
            ->where('status', 'finished')
            ->whereNotNull('customer_id')
            ->whereRaw($balanceSql.' > 0', ['receivable'])
            ->select('customer_id')
            ->selectRaw('COUNT(*) AS receivable_count')
            ->selectRaw('SUM('.$balanceSql.') AS receivable_total', ['receivable'])
            ->groupBy('customer_id')
            ->get()
            ->keyBy('customer_id');
        $customers = Customer::query()
            ->whereIn('id', $customerSummaries->keys())
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'phone']);
        if ($customerId && ! $customers->contains('id', $customerId)) {
            $selectedCustomerForEdit = Customer::query()->find($customerId);
            if ($selectedCustomerForEdit) {
                $customers->push($selectedCustomerForEdit);
            }
        }
        $customers->each(function (Customer $customer) use ($customerSummaries): void {
            $summary = $customerSummaries->get($customer->id);
            $customer->setAttribute('receivable_count', (int) ($summary->receivable_count ?? 0));
            $customer->setAttribute('receivable_total', $summary->receivable_total ?? '0.00');
        });

        $receivables = Sale::query()
            ->where('status', 'finished')
            ->where('customer_id', $customerId ?? 0)
            ->with(['customer', 'returns'])
            ->withCount('items')
            ->where(function (Builder $query) use ($editingReceipt): void {
                $query->whereRaw(
                    'total - paid - COALESCE((SELECT SUM(sales_returns.total) FROM sales_returns WHERE sales_returns.sale_id = sales.id AND sales_returns.settlement_method = ?), 0) > 0',
                    ['receivable'],
                );
                if ($editingReceipt) {
                    $query->orWhereHas('payments', fn (Builder $payments) => $payments
                        ->where('receivable_receipt_id', $editingReceipt->id));
                    $query->orWhereHas('receivableReceiptItems', fn (Builder $items) => $items
                        ->where('receivable_receipt_id', $editingReceipt->id));
                }
            })
            ->latest('finished_at')
            ->get();
        $accounting = app(AccountingService::class);
        $receiptItems = $editingReceipt?->items->keyBy('sale_id') ?? collect();
        $receiptPayments = $editingReceipt?->payments->keyBy('sale_id') ?? collect();
        foreach ($receivables as $sale) {
            $receiptItem = $receiptItems->get($sale->id);
            $receiptPayment = $receiptPayments->get($sale->id);
            $currentPostedAmountCents = $receiptPayment ? $accounting->cents($receiptPayment->amount) : 0;
            $sale->setAttribute('receipt_allocation', $receiptItem?->amount ?? $receiptPayment?->amount ?? '');
            $sale->setAttribute(
                'editable_remaining',
                $accounting->money($accounting->cents($sale->remaining) + $currentPostedAmountCents),
            );
            $sale->setAttribute(
                'receivable_return_credit',
                $sale->returns->where('settlement_method', 'receivable')->sum('total'),
            );
        }

        return view('sales.receivables', [
            'isList' => false,
            'customers' => $customers,
            'selectedCustomerId' => $customerId,
            'selectedCustomer' => $customerId ? Customer::query()->find($customerId) : null,
            'receivables' => $receivables,
            'editingReceipt' => $editingReceipt,
            'receipts' => collect(),
        ]);
    }

    public function storeReceivablePayment(Request $request, Sale $sale): RedirectResponse
    {
        $data = $request->validate([
            'method' => ['required', Rule::in(['cash', 'transfer'])],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999.99'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $customerId = null;

        DB::transaction(function () use ($request, $sale, $data, &$customerId): void {
            $lockedSale = Sale::query()->lockForUpdate()->findOrFail($sale->id);
            if ($lockedSale->status !== 'finished' || $lockedSale->customer_id === null) {
                throw ValidationException::withMessages(['sale' => 'Pembayaran hanya dapat dicatat untuk nota customer yang sudah selesai.']);
            }

            $accounting = app(AccountingService::class);
            $amountCents = $accounting->cents($data['amount']);
            if ($amountCents < 1) {
                throw ValidationException::withMessages(['amount' => 'Jumlah pembayaran minimal Rp 0,01.']);
            }

            $paidCents = $accounting->cents($lockedSale->paid);
            $totalCents = $accounting->cents($lockedSale->total);
            $creditedReturnsCents = SalesReturn::query()
                ->where('sale_id', $lockedSale->id)
                ->where('settlement_method', 'receivable')
                ->get()
                ->sum(fn (SalesReturn $return) => $accounting->cents($return->total));
            $remainingCents = max(0, $totalCents - $paidCents - $creditedReturnsCents);
            if ($remainingCents < 1) {
                throw ValidationException::withMessages(['sale' => 'Nota ini sudah lunas.']);
            }
            if ($amountCents > $remainingCents) {
                throw ValidationException::withMessages(['amount' => 'Pembayaran melebihi sisa piutang nota.']);
            }

            $payment = $lockedSale->payments()->create([
                'method' => $data['method'],
                'amount' => $accounting->money($amountCents),
                'notes' => $data['notes'] ?? null,
                'user_id' => $request->user()->id,
                'paid_at' => now(),
            ]);
            $newPaidCents = $paidCents + $amountCents;
            $newRemainingCents = max(0, $totalCents - $newPaidCents - $creditedReturnsCents);
            $lockedSale->update([
                'paid' => $accounting->money($newPaidCents),
                'payment_status' => $newRemainingCents === 0 ? 'PAID' : 'PARTIAL',
            ]);
            $accounting->recordSalePayment($payment, $lockedSale, $request->user()->id);
            $customerId = $lockedSale->customer_id;
        });

        return redirect()->route('receivables.index', ['customer_id' => $customerId])
            ->with('success', 'Pembayaran piutang berhasil dicatat.');
    }

    public function storeReceivableReceipt(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
        ]);

        return $this->saveReceivableReceipt($request, Customer::query()->findOrFail($validated['customer_id']), null);
    }

    public function updateReceivableReceipt(Request $request, ReceivableReceipt $receipt): RedirectResponse
    {
        return $this->saveReceivableReceipt($request, $receipt->customer, $receipt);
    }

    public function destroyReceivableReceipt(ReceivableReceipt $receipt): RedirectResponse
    {
        $number = $receipt->number;
        $accounting = app(AccountingService::class);
        DB::transaction(function () use ($receipt, $accounting): void {
            $lockedReceipt = ReceivableReceipt::query()->lockForUpdate()->findOrFail($receipt->id);
            $payments = SalePayment::query()
                ->where('receivable_receipt_id', $lockedReceipt->id)
                ->lockForUpdate()
                ->get();
            $sales = Sale::query()
                ->whereIn('id', $payments->pluck('sale_id')->unique())
                ->with('returns')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($payments as $payment) {
                $sale = $sales->get($payment->sale_id);
                if (! $sale) {
                    throw ValidationException::withMessages(['receipt' => 'Nota pada bukti AR tidak ditemukan; penghapusan dibatalkan.']);
                }

                $newPaidCents = max(0, $accounting->cents($sale->paid) - $accounting->cents($payment->amount));
                $returnsCents = $sale->returns
                    ->where('settlement_method', 'receivable')
                    ->sum(fn (SalesReturn $return) => $accounting->cents($return->total));
                $remainingCents = max(0, $accounting->cents($sale->total) - $newPaidCents - $returnsCents);
                $sale->update([
                    'paid' => $accounting->money($newPaidCents),
                    'payment_status' => $remainingCents === 0
                        ? 'PAID'
                        : ($newPaidCents > 0 ? 'PARTIAL' : 'UNPAID'),
                ]);
                $payment->delete();
            }

            JournalEntry::query()
                ->where('source_type', 'receivable_receipt')
                ->where('source_id', $lockedReceipt->id)
                ->first()
                ?->delete();
            $lockedReceipt->delete();
        }, 3);

        return redirect()->route('receivables.receipts.index')->with('success', 'Bukti '.$number.' berhasil dihapus.');
    }

    private function saveReceivableReceipt(
        Request $request,
        Customer $customer,
        ?ReceivableReceipt $receipt,
    ): RedirectResponse {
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
                Rule::unique('receivable_receipts', 'number')->ignore($receipt->id),
            ];
        }
        $data = $request->validate($rules);

        $allocationIds = collect(array_keys($data['allocations']))
            ->map(function (int|string $id): int {
                if (! ctype_digit((string) $id) || (int) $id < 1) {
                    throw ValidationException::withMessages(['allocations' => 'Nota yang dipilih tidak valid.']);
                }

                return (int) $id;
            });
        if ($allocationIds->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages(['allocations' => 'Nota yang sama tidak boleh dikirim lebih dari sekali.']);
        }
        $bankAccountCode = $data['method'] === 'transfer' ? $data['bank_account_code'] : null;
        $customerId = $customer->id;
        $savedReceipt = null;
        $accounting = app(AccountingService::class);

        DB::transaction(function () use (
            $request,
            $customerId,
            $receipt,
            $allocationIds,
            $data,
            $bankAccountCode,
            $accounting,
            &$savedReceipt,
        ): void {
            Customer::query()->lockForUpdate()->findOrFail($customerId);
            $lockedReceipt = $receipt
                ? ReceivableReceipt::query()->lockForUpdate()->findOrFail($receipt->id)
                : null;
            if ($lockedReceipt && (int) $lockedReceipt->customer_id !== (int) $customerId) {
                abort(404);
            }
            if ($lockedReceipt?->status === 'posted' && $data['intent'] === 'draft') {
                throw ValidationException::withMessages(['intent' => 'Bukti AR yang sudah diposting tidak dapat dikembalikan menjadi draft.']);
            }

            $currentPayments = $lockedReceipt
                ? SalePayment::query()->where('receivable_receipt_id', $lockedReceipt->id)->lockForUpdate()->get()
                : collect();
            $saleIds = $allocationIds->concat($currentPayments->pluck('sale_id'))->unique()->values();
            if ($saleIds->isEmpty()) {
                throw ValidationException::withMessages(['allocations' => 'Pilih setidaknya satu nota dan isi jumlah yang dibayar.']);
            }

            $sales = Sale::query()
                ->whereIn('id', $saleIds)
                ->where('customer_id', $customerId)
                ->where('status', 'finished')
                ->with('returns')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            if ($sales->count() !== $saleIds->count()) {
                throw ValidationException::withMessages(['allocations' => 'Satu atau beberapa nota bukan milik customer ini atau tidak dapat dibayar.']);
            }

            $currentPaymentsBySale = $currentPayments->keyBy('sale_id');
            $newAmounts = [];
            $salePaidValues = [];
            $totalCents = 0;
            foreach ($sales as $sale) {
                $oldAmountCents = $currentPaymentsBySale->has($sale->id)
                    ? $accounting->cents($currentPaymentsBySale->get($sale->id)->amount)
                    : 0;
                $inputAmount = $data['allocations'][$sale->id] ?? null;
                $newAmountCents = $inputAmount === null || $inputAmount === ''
                    ? 0
                    : $accounting->cents($inputAmount);
                $returnsCents = $sale->returns
                    ->where('settlement_method', 'receivable')
                    ->sum(fn (SalesReturn $return) => $accounting->cents($return->total));
                $basePaidCents = max(0, $accounting->cents($sale->paid) - $oldAmountCents);
                $availableCents = max(
                    0,
                    $accounting->cents($sale->total) - $basePaidCents - $returnsCents,
                );
                if ($newAmountCents > $availableCents) {
                    throw ValidationException::withMessages([
                        'allocations.'.$sale->id => 'Jumlah bayar melebihi saldo nota setelah potongan retur.',
                    ]);
                }

                $newAmounts[$sale->id] = $newAmountCents;
                $salePaidValues[$sale->id] = $basePaidCents + $newAmountCents;
                $totalCents += $newAmountCents;
            }
            if ($data['intent'] === 'post' && $totalCents < 1) {
                throw ValidationException::withMessages(['allocations' => 'Isi jumlah pembayaran pada setidaknya satu nota.']);
            }
            if ($totalCents > $accounting->cents('999999999999.99')) {
                throw ValidationException::withMessages(['allocations' => 'Total pembayaran melebihi batas maksimum bukti AR.']);
            }

            $paidAt = $data['paid_at'].' 12:00:00';
            $receiptData = [
                'customer_id' => $customerId,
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
                $receiptData['number'] = $this->nextReceivableReceiptNumber();
                $receiptData['user_id'] = $request->user()->id;
                $savedReceipt = ReceivableReceipt::query()->create($receiptData);
            }

            $savedReceipt->items()->delete();
            foreach ($sales as $sale) {
                $newAmountCents = $newAmounts[$sale->id] ?? 0;
                if ($newAmountCents > 0) {
                    $savedReceipt->items()->create([
                        'sale_id' => $sale->id,
                        'amount' => $accounting->money($newAmountCents),
                    ]);
                }
            }

            if ($data['intent'] === 'post') {
                foreach ($sales as $sale) {
                    $newAmountCents = $newAmounts[$sale->id] ?? 0;
                    $currentPayment = $currentPaymentsBySale->get($sale->id);
                    $newPaidCents = $salePaidValues[$sale->id];
                    $returnsCents = $sale->returns
                        ->where('settlement_method', 'receivable')
                        ->sum(fn (SalesReturn $return) => $accounting->cents($return->total));
                    $remainingCents = max(0, $accounting->cents($sale->total) - $newPaidCents - $returnsCents);
                    $sale->update([
                        'paid' => $accounting->money($newPaidCents),
                        'payment_status' => $remainingCents === 0
                            ? 'PAID'
                            : ($newPaidCents > 0 ? 'PARTIAL' : 'UNPAID'),
                    ]);

                    if ($newAmountCents === 0) {
                        $currentPayment?->delete();
                        continue;
                    }

                    $paymentData = [
                        'receivable_receipt_id' => $savedReceipt->id,
                        'method' => $data['method'],
                        'amount' => $accounting->money($newAmountCents),
                        'notes' => $data['notes'] ?? null,
                        'user_id' => $request->user()->id,
                        'paid_at' => $paidAt,
                    ];
                    if ($currentPayment) {
                        $currentPayment->update($paymentData);
                    } else {
                        $sale->payments()->create($paymentData);
                    }
                }
                $accounting->recordReceivableReceipt($savedReceipt, $request->user()->id);
            }
        }, 3);

        return redirect()->route('receivables.edit', $savedReceipt)
            ->with('success', $data['intent'] === 'post'
                ? 'Bukti '.$savedReceipt->number.' berhasil diposting.'
                : 'Draft '.$savedReceipt->number.' berhasil disimpan.');
    }

    private function nextReceivableReceiptNumber(): string
    {
        $year = (int) now()->format('Y');
        DB::table('receivable_receipt_sequences')->insertOrIgnore([
            'year' => $year,
            'last_number' => 0,
        ]);
        $sequence = DB::table('receivable_receipt_sequences')->where('year', $year)->lockForUpdate()->first();
        if ($sequence->last_number >= 9999999) {
            throw ValidationException::withMessages(['number' => 'Nomor bukti AR tahun ini sudah mencapai batas.']);
        }

        $nextNumber = $sequence->last_number + 1;
        DB::table('receivable_receipt_sequences')->where('year', $year)->update(['last_number' => $nextNumber]);

        return 'AR'.now()->format('y').str_pad((string) $nextNumber, 7, '0', STR_PAD_LEFT);
    }

    public function pendingStock(): View
    {
        $sales = Sale::query()
            ->where('status', 'finished')
            ->where('stock_status', 'PENDING')
            ->with(['items.sparePart', 'user'])
            ->orderBy('finished_at')
            ->orderBy('id')
            ->paginate(20);
        $fifo = app(FifoInventoryService::class);
        foreach ($sales as $sale) {
            foreach ($sale->items->where('item_type', 'part') as $item) {
                $available = $item->sparePart
                    ? $fifo->availableQuantity($item->spare_part_id, $sale->finished_at)
                    : 0;
                $item->setAttribute('fifo_available', $available);
                $item->setAttribute('stock_shortage', max(0, $item->quantity - min($available, $item->sparePart?->stock ?? 0)));
            }
        }

        return view('sales.pending_stock', [
            'sales' => $sales,
            'unconfirmedParts' => SparePart::query()
                ->where(function ($query) {
                    $query->where('fifo_opening_confirmed', false)
                        ->orWhereIn('id', SaleItem::query()
                            ->where('item_type', 'part')
                            ->whereHas('sale', fn ($query) => $query
                                ->where('status', 'finished')
                                ->where('stock_status', 'PENDING'))
                            ->select('spare_part_id'));
                })
                ->withSum(['inventoryCostLayers as fifo_quantity' => fn ($query) => $query->where('quantity_remaining', '>', 0)], 'quantity_remaining')
                ->orderBy('name')
                ->get(),
            'startDate' => AccountingSetting::query()->value('start_date'),
        ]);
    }

    public function reconcileStock(Request $request, Sale $sale): RedirectResponse
    {
        $posted = app(PendingSaleReconciliationService::class)->reconcile($sale, $request->user()->id);
        if (! $posted) {
            return back()->with('error', 'Stok atau layer FIFO belum mencukupi, atau transaksi yang lebih lama untuk barang ini masih menunggu rekonsiliasi.');
        }

        return back()->with('success', "Stok invoice {$sale->number} berhasil direkonsiliasi dan HPP FIFO dicatat.");
    }

    public function create(): View
    {
        $context = $this->priceSourceContext(null, null);

        return view('sales.create', [
            'draft' => null,
            'initialItems' => [],
            'customers' => Customer::query()->orderBy('name')->get(['id', 'code', 'name', 'phone', 'vehicle_plate']),
            'accountingEnabled' => AccountingSetting::query()->exists(),
            'priceSourceOptions' => $context['options'],
            'priceSource' => $context['source'],
            'customerPriceLists' => $this->customerPriceLists(),
            'hjNames' => Setting::hjPriceNames(),
        ]);
    }

    public function editDraft(Sale $sale): View|RedirectResponse
    {
        if ($sale->status !== 'draft') {
            return redirect()->route('sales.show', $sale);
        }

        $sale->load('items.sparePart', 'items.service');
        $context = $this->priceSourceContext($sale->customer_id, $sale->price_source);
        $resolver = app(SalesPriceResolver::class);
        $priceList = $resolver->priceListFor($sale->customer_id);
        $priceSource = $sale->price_source ?: $resolver->defaultSource($sale->customer_id);

        return view('sales.create', [
            'draft' => $sale,
            'customers' => Customer::query()->orderBy('name')->get(['id', 'code', 'name', 'phone', 'vehicle_plate']),
            'initialItems' => $this->cartItemsFor($sale),
            'accountingEnabled' => AccountingSetting::query()->exists(),
            'priceSourceOptions' => $context['options'],
            'priceSource' => $context['source'],
            'customerPriceLists' => $this->customerPriceLists(),
            'hjNames' => Setting::hjPriceNames(),
        ]);
    }

    private function cartItemsFor(Sale $sale): array
    {
        $sale->load(['items' => fn ($query) => $query->orderBy('id'), 'items.sparePart', 'items.service']);
        $resolver = app(SalesPriceResolver::class);
        $priceList = $resolver->priceListFor($sale->customer_id);
        $priceSource = $sale->price_source ?: $resolver->defaultSource($sale->customer_id);
        $childrenByParentId = $sale->items->whereNotNull('parent_sale_item_id')->groupBy('parent_sale_item_id');

        return $sale->items->whereNull('parent_sale_item_id')->map(function ($item) use (
            $resolver,
            $priceList,
            $priceSource,
            $childrenByParentId,
        ) {
            $catalogItem = $item->item_type === 'part' ? $item->sparePart : $item->service;
            $lineSource = $item->price_source ?: $priceSource;
            $sourcePrice = $catalogItem
                ? $resolver->resolve($item->item_type, $catalogItem, $priceList, $lineSource)
                : (float) $item->unit_price;
            $components = $item->item_type === 'part' && $catalogItem
                ? $resolver->hj4Components($catalogItem)
                : null;
            $hj4Part = $lineSource === 'hj4' && $components !== null;
            $line = [
                'type' => $item->item_type,
                'id' => $item->item_type === 'part' ? $item->spare_part_id : $item->service_id,
                'code' => $item->code,
                'name' => $item->name,
                'price' => (float) $item->unit_price,
                'source_price' => $hj4Part ? $components['goods_unit_price'] : round($sourcePrice, 2),
                'price_source' => $lineSource,
                'stock' => $item->item_type === 'part' ? ($item->sparePart?->stock ?? 0) : null,
                'unit' => $item->item_type === 'part' ? ($item->sparePart?->unit ?? 'pcs') : 'jasa',
                'quantity' => $item->quantity,
                'discount_percent' => (float) $item->discount_percent,
                'is_manual_price' => (bool) $item->is_manual_price,
            ];
            if ($item->item_type === 'part' && $catalogItem) {
                $line = array_merge($line, $this->partCatalogFields($catalogItem, $priceList, $resolver));
            }
            if ($hj4Part) {
                $child = $childrenByParentId->get($item->id)?->first();
                $installationActive = $item->installation_quantity !== null
                    && $components['installation_unit_price'] > 0;
                $line['installation'] = $installationActive ? [
                    'quantity' => (int) $item->installation_quantity,
                    'unit_price' => $child ? (float) $child->unit_price : $components['installation_unit_price'],
                    'source_price' => $components['installation_unit_price'],
                    'is_manual_price' => (bool) ($child?->is_manual_price ?? false),
                    'discount_percent' => (float) ($child?->discount_percent ?? 0),
                ] : null;
            }

            return $line;
        })->values()->all();
    }

    private function partCatalogFields(SparePart $part, ?PriceList $priceList, SalesPriceResolver $resolver): array
    {
        $components = $resolver->hj4Components($part);
        $prices = [];
        foreach (SalesPriceResolver::SOURCES as $source) {
            $prices[$source] = $source === 'hj4'
                ? $components['goods_unit_price']
                : round($resolver->resolve('part', $part, $priceList, $source), 2);
        }

        return [
            'hj1' => $components['hj1'],
            'hj4' => $components['hj4'],
            'service_price' => $components['service_price'],
            'goods_unit_price' => $components['goods_unit_price'],
            'installation_unit_price' => $components['installation_unit_price'],
            'indicator_mismatch' => $components['indicator_mismatch'],
            'prices' => $prices,
        ];
    }

    private function customerPriceLists(): array
    {
        $priceLists = PriceList::query()
            ->where('is_active', true)
            ->where('is_default', false)
            ->whereHas('items')
            ->pluck('name', 'id');
        $map = [];
        foreach (Customer::query()->whereNotNull('price_list_id')->get(['id', 'price_list_id']) as $customer) {
            if ($priceLists->has($customer->price_list_id)) {
                $map[(string) $customer->id] = $priceLists->get($customer->price_list_id);
            }
        }

        return $map;
    }

    private function priceSourceContext(?int $customerId, ?string $selected): array
    {
        $resolver = app(SalesPriceResolver::class);
        $priceList = $resolver->priceListFor($customerId);
        $hjNames = Setting::hjPriceNames();
        $options = [];
        if ($priceList) {
            $options[] = ['value' => 'customer', 'label' => 'Harga Khusus - '.$priceList->name];
        }
        foreach (['hj1', 'hj2', 'hj3', 'hj4'] as $key) {
            $options[] = ['value' => $key, 'label' => $hjNames[$key] ?? strtoupper($key)];
        }
        $values = array_column($options, 'value');
        $source = $selected && in_array($selected, $values, true) ? $selected : $resolver->defaultSource($customerId);

        return ['options' => $options, 'source' => $source, 'priceList' => $priceList];
    }

    public function searchCatalog(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q'));
        $type = $request->query('type');
        $exact = $request->boolean('exact');
        $customerId = $request->integer('customer_id') ?: null;
        $priceSource = (string) $request->query('price_source', 'hj1');
        if (! in_array($priceSource, SalesPriceResolver::SOURCES, true)) {
            $priceSource = 'hj1';
        }
        $resolver = app(SalesPriceResolver::class);
        $priceList = $resolver->priceListFor($customerId);

        if ($exact && $term === '') {
            return response()->json([]);
        }

        $services = $type === 'part' ? collect() : Service::query()
            ->where('is_active', true)
            ->when($term !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $exact
                ? $query->whereRaw('LOWER(code) = ?', [mb_strtolower($term)])
                : $query->where('code', 'like', "%{$term}%")->orWhere('name', 'like', "%{$term}%")))
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(fn (Service $service) => [
                'type' => 'service',
                'id' => $service->id,
                'code' => $service->code,
                'name' => $service->name,
                'price' => $resolver->resolve('service', $service, $priceList, $priceSource),
                'stock' => null,
                'unit' => 'jasa',
            ]);

        $parts = $type === 'service' ? collect() : SparePart::query()
            ->when($term !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $exact
                ? $query->whereRaw('LOWER(sku) = ?', [mb_strtolower($term)])
                : $query->where('sku', 'like', "%{$term}%")->orWhere('name', 'like', "%{$term}%")))
            ->orderBy('name')
            ->limit(8)
            ->get()
            ->map(function (SparePart $part) use ($resolver, $priceList, $priceSource) {
                $components = $resolver->hj4Components($part);

                return [
                    'type' => 'part',
                    'id' => $part->id,
                    'code' => $part->sku,
                    'name' => $part->name,
                    'price' => $priceSource === 'hj4'
                        ? $components['goods_unit_price']
                        : $resolver->resolve('part', $part, $priceList, $priceSource),
                    'stock' => $part->stock,
                    'unit' => $part->unit,
                    'price_source' => $priceSource,
                ] + $this->partCatalogFields($part, $priceList, $resolver);
            });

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
            if (! AccountingSetting::query()->exists()) {
                throw ValidationException::withMessages(['accounting' => 'Mulai pembukuan dan atur saldo awal kas/bank sebelum memposting transaksi.']);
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
            $requested = $partLines->groupBy('spare_part_id')->map(fn ($lines) => $lines->sum('quantity'));
            $partIds = $requested->keys()->sort()->values();
            $fifo = app(FifoInventoryService::class);
            $parts = $partIds->isEmpty()
                ? collect()
                : SparePart::query()->whereIn('id', $partIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            if ($parts->count() !== $partIds->count()) {
                throw ValidationException::withMessages(['items' => 'Ada barang yang sudah dihapus. Periksa kembali transaksi.']);
            }
            foreach ($requested as $partId => $qty) {
                $part = $parts->get($partId);
                if ($part->stock < $qty) {
                    throw ValidationException::withMessages(['items' => "Stok tidak mencukupi untuk {$part->name}. Tambah stok dulu melalui Pembelian atau Saldo Awal."]);
                }
                if ($fifo->availableQuantity($part->id, now()) < $qty) {
                    throw ValidationException::withMessages(['items' => "Layer FIFO tidak mencukupi untuk {$part->name}. Periksa saldo awal atau pembelian barang ini."]);
                }
            }

            $sale->update([
                'status' => 'finished',
                'payment_status' => $paidCents >= $totalCents ? 'PAID' : ($paidCents > 0 ? 'PARTIAL' : 'UNPAID'),
                'stock_status' => 'POSTED',
                'payment_method' => $payment['payment_method'],
                'paid' => $this->money($paidCents),
                'change' => $this->money($changeCents),
                'finished_at' => now(),
                'user_id' => $request->user()->id,
            ]);

            $receivedCents = $payment['payment_method'] === 'cash' ? $totalCents : $paidCents;
            if ($receivedCents > 0) {
                $sale->payments()->create([
                    'method' => $payment['payment_method'],
                    'amount' => app(AccountingService::class)->money($receivedCents),
                    'notes' => 'Pembayaran saat transaksi selesai',
                    'user_id' => $request->user()->id,
                    'paid_at' => $sale->finished_at,
                ]);
            }

            $sale->load('items');
            app(AccountingService::class)->recordSale($sale, $request->user()->id);

            $totalCostCents = 0;
            foreach ($partLines as $line) {
                $cost = $fifo->consume($line->spare_part_id, $line->quantity, $line->id, now());
                $line->update(['cost_total' => $fifo->money($cost['cost_cents'])]);
                $totalCostCents += $cost['cost_cents'];
            }

            foreach ($requested as $partId => $qty) {
                $part = $parts->get($partId);
                $before = $part->stock;
                $after = $before - $qty;
                $part->update(['stock' => $after]);
                $part->movements()->create([
                    'type' => 'keluar',
                    'quantity' => $qty,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'reference' => $sale->number,
                    'notes' => 'Penjualan '.$sale->number,
                ]);
            }

            app(AccountingService::class)->recordSaleCost($sale, $request->user()->id, $totalCostCents);

            return $sale->fresh();
        });

        if ($request->expectsJson()) {
            return response()->json(['redirect' => route('sales.show', $sale)]);
        }

        return redirect()->route('sales.show', $sale)->with('success', 'Transaksi selesai, stok dan HPP FIFO tercatat, dan nota siap dicetak.');
    }

    public function show(Request $request, Sale $sale): View|RedirectResponse
    {
        if ($sale->status === 'draft') {
            return redirect()->route('sales.edit', $sale);
        }

        return view('sales.show', [
            'sale' => $sale->load(['items', 'user', 'returns.items.saleItem']),
            'discountTotal' => $sale->items()->sum('discount_amount'),
            'qzSignedPrintingAvailable' => is_readable(config('services.qz.certificate_path'))
                && is_readable(config('services.qz.private_key_path')),
            'defaultPrinterName' => $request->user()?->default_printer_name,
            'returnable' => $sale->stock_status === 'POSTED'
                && JournalEntry::query()->where('source_type', 'sale')->where('source_id', $sale->id)->exists(),
        ]);
    }

    public function rawPrintData(Sale $sale): JsonResponse
    {
        abort_if($sale->status !== 'finished', 404);

        $sale->loadMissing(['items', 'user']);
        $discountTotal = (float) $sale->items->sum('discount_amount');

        return response()->json([
            'workshop' => 'FINLEDGER WORKSHOP',
            'number' => $sale->number,
            'date' => $sale->created_at?->format('d/m/Y H:i') ?? '-',
            'customer' => $sale->customer_name ?: 'Pelanggan umum',
            'vehicle_model' => $sale->vehicle_model,
            'vehicle_plate' => $sale->vehicle_plate,
            'cashier' => $sale->user?->name ?? 'Pengguna dihapus',
            'payment_label' => strtoupper($sale->payment_method),
            'subtotal' => (float) $sale->total + $discountTotal,
            'discount' => $discountTotal,
            'total' => (float) $sale->total,
            'paid' => (float) $sale->paid,
            'change' => (float) $sale->change,
            'remaining' => (float) $sale->remaining,
            'items' => $sale->items->map(fn ($item) => [
                'name' => $item->name,
                'code' => $item->code,
                'quantity' => $item->quantity,
                'unit_price' => (float) $item->unit_price,
                'discount_percent' => (float) $item->discount_percent,
                'discount_amount' => (float) $item->discount_amount,
                'subtotal' => (float) $item->subtotal,
                'is_installation' => $item->parent_sale_item_id !== null,
            ])->values(),
        ]);
    }

    public function saveDefaultPrinter(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'printer_name' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->forceFill([
            'default_printer_name' => trim($validated['printer_name']),
        ])->save();

        return response()->json([
            'printer_name' => $request->user()->default_printer_name,
            'message' => 'Printer default berhasil disimpan untuk user ini.',
        ]);
    }

    public function qzCertificate(): \Illuminate\Http\Response
    {
        $path = config('services.qz.certificate_path');
        abort_unless(is_string($path) && is_readable($path), 503, 'Sertifikat QZ Tray belum dikonfigurasi.');

        return response(file_get_contents($path), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function qzSignature(Request $request): \Illuminate\Http\Response
    {
        $validated = $request->validate([
            'request' => ['required', 'string', 'size:64', 'regex:/\A[a-f0-9]{64}\z/i'],
            'algorithm' => ['required', Rule::in(['SHA1', 'SHA512'])],
        ]);
        $path = config('services.qz.private_key_path');
        abort_unless(is_string($path) && is_readable($path), 503, 'Kunci privat QZ Tray belum dikonfigurasi.');

        $privateKey = openssl_pkey_get_private(file_get_contents($path));
        abort_unless($privateKey !== false, 503, 'Kunci privat QZ Tray tidak valid.');
        $signature = '';
        $algorithm = $validated['algorithm'] === 'SHA1' ? OPENSSL_ALGO_SHA1 : OPENSSL_ALGO_SHA512;
        $signed = openssl_sign($validated['request'], $signature, $privateKey, $algorithm);
        openssl_free_key($privateKey);
        abort_unless($signed, 500, 'Pesan QZ Tray gagal ditandatangani.');

        return response(base64_encode($signature), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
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
            'price_level' => ['nullable', 'integer', 'min:1', 'max:5'],
            'price_source' => ['nullable', 'string', Rule::in(SalesPriceResolver::SOURCES)],
            'items' => $itemRules,
            'items.*.type' => ['required', Rule::in(['service', 'part'])],
            'items.*.id' => ['required', 'integer', 'min:1'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:9999'],
            'items.*.discount_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'items.*.is_manual_price' => ['sometimes', 'boolean'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'items.*.price_source' => ['nullable', 'string', Rule::in(SalesPriceResolver::SOURCES)],
            'items.*.installation' => ['nullable', 'array'],
            'items.*.installation.quantity' => ['required_with:items.*.installation', 'integer', 'min:0', 'max:9999'],
            'items.*.installation.discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.installation.is_manual_price' => ['sometimes', 'boolean'],
            'items.*.installation.unit_price' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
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

            $customer = isset($data['customer_id']) ? Customer::query()->findOrFail($data['customer_id']) : null;
            $resolver = app(SalesPriceResolver::class);
            $priceList = $resolver->priceListFor($customer?->id);
            $priceSource = $data['price_source'] ?? null;
            if (! $priceSource && isset($data['price_level']) && (int) $data['price_level'] >= 1 && (int) $data['price_level'] <= 4) {
                $priceSource = 'hj'.(int) $data['price_level'];
            }
            if (! $priceSource || ! in_array($priceSource, SalesPriceResolver::SOURCES, true)) {
                $priceSource = $resolver->defaultSource($customer?->id);
            }
            $manualPrices = [];
            $manualInstallations = [];
            if ($draft) {
                $existingItems = $draft->items()->orderBy('id')->get();
                $parentKeys = $existingItems->whereNull('parent_sale_item_id')
                    ->mapWithKeys(fn ($item) => [$item->id => 'part:'.$item->spare_part_id]);
                foreach ($existingItems as $existingItem) {
                    if ($existingItem->parent_sale_item_id !== null) {
                        if ($existingItem->is_manual_price) {
                            $parentKey = $parentKeys->get($existingItem->parent_sale_item_id);
                            if ($parentKey) {
                                $manualInstallations[$parentKey] = (float) $existingItem->unit_price;
                            }
                        }
                        continue;
                    }
                    if (! $existingItem->is_manual_price) {
                        continue;
                    }
                    $key = $existingItem->item_type.':'.($existingItem->item_type === 'part' ? $existingItem->spare_part_id : $existingItem->service_id);
                    $manualPrices[$key] = (float) $existingItem->unit_price;
                }
            }
            $preparedItems = [];
            $totalCents = 0;
            foreach ($data['items'] as $line) {
                $catalogItem = $line['type'] === 'part' ? $parts->get($line['id']) : $services->get($line['id']);
                $code = $line['type'] === 'part' ? $catalogItem->sku : $catalogItem->code;
                $key = $line['type'].':'.$catalogItem->id;
                $installationInput = $line['installation'] ?? null;
                $lineSource = ! empty($line['price_source']) && in_array($line['price_source'], SalesPriceResolver::SOURCES, true)
                    ? $line['price_source']
                    : $priceSource;
                $isHj4Part = $line['type'] === 'part' && $lineSource === 'hj4';

                if ($installationInput !== null && ! $isHj4Part) {
                    throw ValidationException::withMessages(['items' => 'Pemasangan hanya diperbolehkan pada spare part dengan sumber harga HJ4.']);
                }

                $components = $isHj4Part ? $resolver->hj4Components($catalogItem) : null;
                if ($components !== null && $components['goods_unit_price'] <= 0) {
                    throw ValidationException::withMessages(['items' => "Komponen barang {$catalogItem->name} tidak valid untuk HJ4. Periksa hj4 dan service_price pada master barang."]);
                }

                $sourcePrice = $components !== null
                    ? $components['goods_unit_price']
                    : $resolver->resolve($line['type'], $catalogItem, $priceList, $lineSource);
                if (array_key_exists('is_manual_price', $line)) {
                    $isManual = (bool) $line['is_manual_price'];
                } else {
                    $isManual = array_key_exists($key, $manualPrices);
                }
                if ($isManual) {
                    if (array_key_exists('is_manual_price', $line)) {
                        if (! array_key_exists('unit_price', $line) || $line['unit_price'] === null || $line['unit_price'] === '') {
                            throw ValidationException::withMessages(['items' => 'Harga manual wajib diisi untuk setiap baris yang ditandai manual.']);
                        }
                        $price = (float) $line['unit_price'];
                    } else {
                        $price = $manualPrices[$key];
                    }
                } else {
                    $price = $sourcePrice;
                }
                $unitPriceCents = (int) round($price * 100);
                $grossCents = $unitPriceCents * $line['quantity'];
                $discountPercent = (float) $line['discount_percent'];
                $discountCents = (int) round($grossCents * $discountPercent / 100);
                $subtotalCents = $grossCents - $discountCents;
                $totalCents += $subtotalCents;
                $parentIndex = count($preparedItems);
                $preparedItems[] = [
                    'type' => $line['type'],
                    'id' => $catalogItem->id,
                    'code' => $code,
                    'name' => $catalogItem->name,
                    'quantity' => $line['quantity'],
                    'stock' => $line['type'] === 'part' ? $catalogItem->stock : null,
                    'unit' => $line['type'] === 'part' ? $catalogItem->unit : 'jasa',
                    'unit_price' => $this->money($unitPriceCents),
                    'source_price' => $this->money((int) round($sourcePrice * 100)),
                    'price_source' => $lineSource,
                    'is_manual_price' => $isManual,
                    'discount_percent' => number_format($discountPercent, 2, '.', ''),
                    'discount_amount' => $this->money($discountCents),
                    'subtotal' => $this->money($subtotalCents),
                    'installation_quantity' => null,
                ];

                if ($components === null || $components['installation_unit_price'] <= 0) {
                    continue;
                }

                $installationQuantity = $installationInput !== null
                    ? (int) $installationInput['quantity']
                    : (int) $line['quantity'];
                $preparedItems[$parentIndex]['installation_quantity'] = $installationQuantity;
                if ($installationQuantity < 1) {
                    continue;
                }

                $installationSourcePrice = $components['installation_unit_price'];
                if (array_key_exists('is_manual_price', $installationInput ?? [])) {
                    $installIsManual = (bool) $installationInput['is_manual_price'];
                } else {
                    $installIsManual = array_key_exists($key, $manualInstallations);
                }
                if ($installIsManual) {
                    if ($installationInput !== null && array_key_exists('is_manual_price', $installationInput)) {
                        if (! array_key_exists('unit_price', $installationInput) || $installationInput['unit_price'] === null || $installationInput['unit_price'] === '') {
                            throw ValidationException::withMessages(['items' => 'Harga pemasangan manual wajib diisi.']);
                        }
                        $installPrice = (float) $installationInput['unit_price'];
                    } else {
                        $installPrice = $manualInstallations[$key];
                    }
                } else {
                    $installPrice = $installationSourcePrice;
                }
                $installUnitPriceCents = (int) round($installPrice * 100);
                if ($installUnitPriceCents <= 0) {
                    continue;
                }
                $installGrossCents = $installUnitPriceCents * $installationQuantity;
                $installDiscountPercent = (float) ($installationInput['discount_percent'] ?? 0);
                $installDiscountCents = (int) round($installGrossCents * $installDiscountPercent / 100);
                $installSubtotalCents = $installGrossCents - $installDiscountCents;
                $totalCents += $installSubtotalCents;
                $preparedItems[] = [
                    'type' => 'service',
                    'id' => null,
                    'parent_index' => $parentIndex,
                    'code' => $code,
                    'name' => 'Pemasangan '.$catalogItem->name,
                    'quantity' => $installationQuantity,
                    'stock' => null,
                    'unit' => 'jasa',
                    'unit_price' => $this->money($installUnitPriceCents),
                    'source_price' => $this->money((int) round($installationSourcePrice * 100)),
                    'price_source' => null,
                    'is_manual_price' => $installIsManual,
                    'discount_percent' => number_format($installDiscountPercent, 2, '.', ''),
                    'discount_amount' => $this->money($installDiscountCents),
                    'subtotal' => $this->money($installSubtotalCents),
                    'installation_quantity' => null,
                ];
            }

            $draft ??= new Sale([
                'number' => $this->nextSalesNumber(),
                'status' => 'draft',
                'user_id' => $request->user()->id,
            ]);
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
                'price_source' => $priceSource,
            ]);
            $draft->save();
            $draft->items()->delete();

            $createdItemIds = [];
            foreach ($preparedItems as $index => $line) {
                $created = $draft->items()->create([
                    'item_type' => $line['type'],
                    'service_id' => $line['type'] === 'service' && $line['id'] !== null ? $line['id'] : null,
                    'spare_part_id' => $line['type'] === 'part' ? $line['id'] : null,
                    'parent_sale_item_id' => isset($line['parent_index']) ? ($createdItemIds[$line['parent_index']] ?? null) : null,
                    'installation_quantity' => $line['installation_quantity'],
                    'price_source' => $line['price_source'],
                    'code' => $line['code'],
                    'name' => $line['name'],
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'is_manual_price' => $line['is_manual_price'],
                    'discount_percent' => $line['discount_percent'],
                    'discount_amount' => $line['discount_amount'],
                    'subtotal' => $line['subtotal'],
                ]);
                $createdItemIds[$index] = $created->id;
            }

            return $draft->load('items');
        });
    }

    private function draftPayload(Sale $sale): array
    {
        return [
            'id' => $sale->id,
            'number' => $sale->number,
            'status' => $sale->status,
            'total' => (float) $sale->total,
            'price_source' => $sale->price_source,
            'items' => $this->cartItemsFor($sale),
        ];
    }

    private function money(int $cents): string
    {
        return intdiv($cents, 100).'.'.str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }

    private function nextSalesNumber(): string
    {
        $year = (int) now()->format('Y');
        DB::table('sales_number_sequences')->insertOrIgnore([
            'year' => $year,
            'last_number' => 0,
        ]);
        $sequence = DB::table('sales_number_sequences')->where('year', $year)->lockForUpdate()->first();
        if ($sequence->last_number >= 9999999) {
            throw ValidationException::withMessages(['number' => 'Nomor penjualan tahun ini sudah mencapai batas.']);
        }
        $nextNumber = $sequence->last_number + 1;
        DB::table('sales_number_sequences')->where('year', $year)->update(['last_number' => $nextNumber]);

        return 'JL'.now()->format('y').str_pad((string) $nextNumber, 7, '0', STR_PAD_LEFT);
    }

    public function indexService(): View
    {
        $services = Service::query()->orderBy('code')->paginate(20);

        return view('services.index', compact('services'));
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

        return redirect()->route('services.index')->with('success', 'Jasa berhasil ditambahkan ke katalog.');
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

        return redirect()->route('services.index')->with('success', 'Data jasa berhasil diperbarui.');
    }

    public function destroyService(Service $service): RedirectResponse
    {
        if ($service->saleItems()->exists()) {
            $service->update(['is_active' => false]);

            return redirect()->route('services.index')->with('success', 'Jasa memiliki riwayat transaksi dan telah dinonaktifkan.');
        }

        $service->delete();

        return redirect()->route('services.index')->with('success', 'Jasa berhasil dihapus.');
    }
}
