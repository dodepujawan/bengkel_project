<?php

namespace App\Http\Controllers;

use App\Models\AccountingSetting;
use App\Models\Category;
use App\Models\ChartOfAccount;
use App\Models\InventoryCostLayer;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\OperatingExpense;
use App\Models\OpeningBalanceDraft;
use App\Models\OpeningStockBatch;
use App\Models\OpeningStockCorrection;
use App\Models\SparePart;
use App\Services\AccountingService;
use App\Services\FifoInventoryService;
use App\Services\OpeningStockCorrectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountingController extends Controller
{
    public function index(): View
    {
        return view('accounting.index', [
            'accountGroups' => ChartOfAccount::query()
                ->where('is_group', true)
                ->whereNull('parent_id')
                ->with(['children' => fn ($query) => $query->withCount('lines')->orderBy('code')])
                ->orderBy('code')
                ->get(),
            'accountTypes' => [
                'asset' => 'Aset',
                'liability' => 'Liabilitas',
                'equity' => 'Ekuitas',
                'revenue' => 'Pendapatan',
                'contra_revenue' => 'Kontra pendapatan',
                'expense' => 'Beban',
            ],
            'initialized' => AccountingSetting::query()->exists(),
        ]);
    }

    public function expenses(): View
    {
        return view('accounting.expenses', [
            'expenseAccounts' => ChartOfAccount::query()
                ->where('type', 'expense')
                ->where('is_group', false)
                ->where('is_active', true)
                ->whereNotIn('code', ['51000000', '51100000', '62000000'])
                ->orderBy('code')
                ->get(),
            'expenses' => OperatingExpense::query()->with('account')->latest('expense_date')->paginate(15),
            'initialized' => AccountingSetting::query()->exists(),
        ]);
    }

    public function adjustments(): View
    {
        return view('accounting.adjustments_index', [
            'detailAccounts' => ChartOfAccount::query()
                ->where('is_group', false)
                ->where('is_active', true)
                ->orderBy('code')
                ->get(),
            'adjustments' => JournalEntry::query()
                ->where('source_type', 'adjustment')
                ->with('lines.account')
                ->latest('entry_date')
                ->latest('id')
                ->paginate(15),
            'initialized' => AccountingSetting::query()->exists(),
        ]);
    }

    public function createAdjustment(): View
    {
        return view('accounting.adjustments', [
            'detailAccounts' => ChartOfAccount::query()->where('is_group', false)->where('is_active', true)->orderBy('code')->get(),
            'initialized' => AccountingSetting::query()->exists(),
            'editAdjustment' => null,
        ]);
    }

    public function storeAdjustment(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $startDate = AccountingSetting::query()->value('start_date');
        if (! $startDate) {
            throw ValidationException::withMessages(['accounting' => 'Atur saldo awal akuntansi terlebih dahulu.']);
        }

        $data = $request->validate([
            'entry_date' => ['required', 'date', 'after_or_equal:'.$startDate, 'before_or_equal:today'],
            'description' => ['required', 'string', 'max:255'],
            'lines' => ['required', 'array', 'min:2'],
            'lines.*.account_id' => ['required', 'integer', Rule::exists('chart_of_accounts', 'id')->where(fn ($query) => $query->where('is_group', false)->where('is_active', true))],
            'lines.*.debit' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'lines.*.credit' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'adjustment_id' => ['nullable', 'integer', 'exists:journal_entries,id'],
        ]);

        $accounting = app(AccountingService::class);
        $accounts = ChartOfAccount::query()
            ->whereIn('id', collect($data['lines'])->pluck('account_id'))
            ->get()
            ->keyBy('id');

        $lines = collect($data['lines'])
            ->map(function (array $line) use ($accounts, $accounting) {
                $account = $accounts->get((int) $line['account_id']);
                $debitCents = $accounting->cents($line['debit'] ?? 0);
                $creditCents = $accounting->cents($line['credit'] ?? 0);
                if ($debitCents > 0 && $creditCents > 0) {
                    throw ValidationException::withMessages(['lines' => 'Setiap baris hanya boleh diisi debit atau kredit, tidak keduanya.']);
                }

                return [
                    'account' => $account->code,
                    'debit' => $debitCents,
                    'credit' => $creditCents,
                ];
            })
            ->filter(fn (array $line) => $line['debit'] > 0 || $line['credit'] > 0)
            ->values();

        if ($lines->count() < 2) {
            throw ValidationException::withMessages(['lines' => 'Jurnal penyesuaian membutuhkan minimal dua baris berisi.']);
        }

        $status = $request->input('intent') === 'draft' ? 'draft' : 'posted';
        $savedEntryId = null;
        DB::transaction(function () use ($data, $lines, $accounting, $request, $status, &$savedEntryId): void {
            $entry = ! empty($data['adjustment_id'])
                ? JournalEntry::query()->lockForUpdate()->findOrFail((int) $data['adjustment_id'])
                : null;
            if ($entry && $entry->source_type !== 'adjustment') {
                throw ValidationException::withMessages(['adjustment_id' => 'Hanya jurnal penyesuaian yang dapat diedit.']);
            }
            if (! $entry) {
                $entry = $accounting->post(
                    $data['entry_date'],
                    null,
                    $data['description'],
                    'adjustment',
                    null,
                    $request->user()->id,
                    $lines->all(),
                );
            } else {
                $entry->update(['entry_date' => $data['entry_date'], 'description' => $data['description'], 'status' => $status]);
                $entry->lines()->delete();
                foreach ($lines as $line) {
                    $account = ChartOfAccount::query()->where('code', $line['account'])->firstOrFail();
                    $entry->lines()->create(['account_id' => $account->id, 'debit' => $accounting->money($line['debit']), 'credit' => $accounting->money($line['credit']), 'description' => $data['description']]);
                }
            }
            $entry->update([
                'reference' => $entry->reference ?: 'ADJ-'.str_pad((string) $entry->id, 5, '0', STR_PAD_LEFT),
                'status' => $status,
            ]);
            $savedEntryId = $entry->id;
        });

        if ($request->expectsJson() && $status === 'draft') {
            return response()->json(['id' => $savedEntryId, 'message' => 'Draft jurnal tersimpan. Anda masih dapat menambah COA.']);
        }

        return redirect()->route('accounting.adjustments')->with('success', $status === 'draft' ? 'Draft jurnal penyesuaian tersimpan.' : 'Jurnal penyesuaian berhasil diposting.');
    }

    public function editAdjustment(JournalEntry $adjustment): View
    {
        abort_unless($adjustment->source_type === 'adjustment', 404);
        return view('accounting.adjustments', [
            'detailAccounts' => ChartOfAccount::query()->where('is_group', false)->where('is_active', true)->orderBy('code')->get(),
            'adjustments' => JournalEntry::query()->where('source_type', 'adjustment')->with('lines.account')->latest('entry_date')->latest('id')->paginate(15),
            'initialized' => true,
            'editAdjustment' => $adjustment->load('lines.account'),
        ]);
    }

    public function postAdjustment(JournalEntry $adjustment): RedirectResponse
    {
        abort_unless($adjustment->source_type === 'adjustment' && $adjustment->status === 'draft', 404);
        $adjustment->update(['status' => 'posted']);
        return back()->with('success', 'Jurnal penyesuaian berhasil diposting.');
    }

    public function destroyAdjustment(JournalEntry $adjustment): RedirectResponse
    {
        abort_unless($adjustment->source_type === 'adjustment' && $adjustment->status === 'draft', 404);
        $adjustment->delete();
        return back()->with('success', 'Draft jurnal penyesuaian dihapus.');
    }

    public function setup(Request $request): View|RedirectResponse
    {
        if ($request->filled('batch')) {
            return $this->openingSetupPage($request, true);
        }

        return $this->openingSetupPage($request, false);
    }

    public function openingStock(Request $request): View
    {
        return $this->openingSetupPage($request, true);
    }

    private function openingSetupPage(Request $request, bool $showStockPage): View
    {
        $openingDraft = OpeningBalanceDraft::query()->find(1);
        $accountingSetting = AccountingSetting::query()->first();
        $openingEntry = null;
        $openingSummary = null;

        if ($accountingSetting) {
            if ($openingDraft?->status === 'posted') {
                $openingSummary = [
                    'cash' => (float) $openingDraft->cash,
                    'bank' => (float) $openingDraft->bank,
                    'receivables' => (float) $openingDraft->receivables,
                    'payables' => (float) $openingDraft->payables,
                ];
            } else {
                $openingEntry = JournalEntry::query()
                    ->where('source_type', 'opening')
                    ->where('source_id', 1)
                    ->with('lines.account')
                    ->first();

                if ($openingEntry) {
                    $openingSummary = ['cash' => 0.0, 'bank' => 0.0, 'receivables' => 0.0, 'payables' => 0.0];
                    $accountFields = [
                        '11000000' => ['cash', 'debit'],
                        '11100000' => ['bank', 'debit'],
                        '11200000' => ['receivables', 'debit'],
                        '21000000' => ['payables', 'credit'],
                    ];

                    foreach ($openingEntry->lines as $line) {
                        $account = $accountFields[$line->account?->code ?? ''] ?? null;
                        if (! $account) {
                            continue;
                        }

                        [$field, $normalSide] = $account;
                        $openingSummary[$field] += $normalSide === 'debit'
                            ? (float) $line->debit - (float) $line->credit
                            : (float) $line->credit - (float) $line->debit;
                    }
                }
            }
        }

        $stockBatches = collect();
        $batchStatusFilter = in_array($request->query('batch_status'), ['draft', 'posted'], true)
            ? $request->query('batch_status')
            : '';
        $batchDateFrom = null;
        $batchDateTo = null;
        if ($showStockPage) {
            $dateRules = [
                'batch_date_from' => ['nullable', 'date_format:Y-m-d'],
                'batch_date_to' => ['nullable', 'date_format:Y-m-d'],
            ];
            if ($request->filled('batch_date_from')) {
                $dateRules['batch_date_to'][] = 'after_or_equal:batch_date_from';
            }
            $dateFilters = $request->validate($dateRules);
            $batchDateFrom = $dateFilters['batch_date_from'] ?? null;
            $batchDateTo = $dateFilters['batch_date_to'] ?? null;

            $batchQuery = OpeningStockBatch::query()
                ->with('poster')
                ->where('user_id', $request->user()->id);

            if ($batchStatusFilter !== '') {
                $batchQuery->where('status', $batchStatusFilter);
            }
            if ($batchDateFrom !== null || $batchDateTo !== null) {
                $dateStart = $batchDateFrom === null
                    ? null
                    : \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $batchDateFrom)->startOfDay();
                $dateEnd = $batchDateTo === null
                    ? null
                    : \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $batchDateTo)->addDay()->startOfDay();
                $batchQuery->where(function ($query) use ($dateStart, $dateEnd): void {
                    $query->where(function ($query) use ($dateStart, $dateEnd): void {
                        $query->where('status', 'draft');
                        if ($dateStart) $query->where('created_at', '>=', $dateStart);
                        if ($dateEnd) $query->where('created_at', '<', $dateEnd);
                    })->orWhere(function ($query) use ($dateStart, $dateEnd): void {
                        $query->where('status', 'posted');
                        if ($dateStart) $query->where('posted_at', '>=', $dateStart);
                        if ($dateEnd) $query->where('posted_at', '<', $dateEnd);
                    });
                });
            }

            $stockBatches = $batchQuery
                ->latest('id')
                ->simplePaginate(20)
                ->withQueryString();
        }
        $batchRows = $showStockPage ? $stockBatches->getCollection() : collect();
        $batchRows->each(function (OpeningStockBatch $batch): void {
            $totalCents = 0;
            $hasValue = false;
            foreach ((array) $batch->lines as $line) {
                $quantity = (int) ($line['quantity'] ?? 0);
                if ($quantity <= 0) {
                    continue;
                }
                $unitCost = $line['unit_cost'] ?? null;
                if (! is_numeric($unitCost) || (float) $unitCost <= 0) {
                    $totalCents = null;
                    break;
                }

                $unitCostCents = (int) round((float) $unitCost * 100);
                if ($unitCostCents > intdiv(PHP_INT_MAX, $quantity)) {
                    $totalCents = null;
                    break;
                }
                $lineCents = $quantity * $unitCostCents;
                if ($lineCents > PHP_INT_MAX - $totalCents) {
                    $totalCents = null;
                    break;
                }
                $totalCents += $lineCents;
                $hasValue = true;
            }

            $display = null;
            if ($totalCents !== null && $hasValue) {
                $display = 'Rp '.number_format(intdiv($totalCents, 100), 0, ',', '.')
                    .','.str_pad((string) ($totalCents % 100), 2, '0', STR_PAD_LEFT);
            }
            $batch->setAttribute('opening_value_display', $display);

            $summaryLines = [];
            foreach ((array) $batch->lines as $line) {
                $quantity = (int) ($line['quantity'] ?? 0);
                $unitCost = $line['unit_cost'] ?? null;
                if ($quantity <= 0 || ! is_numeric($unitCost) || (float) $unitCost <= 0) {
                    continue;
                }
                $label = trim((string) ($line['sku'] ?? '')) ?: ('Barang #'.$line['part_id']);
                $lineCents = (int) round($quantity * (float) $unitCost * 100);
                $lineDisplay = 'Rp '.number_format(intdiv($lineCents, 100), 0, ',', '.')
                    .','.str_pad((string) ($lineCents % 100), 2, '0', STR_PAD_LEFT);
                $summaryLines[] = $label.' · '.$quantity.' × Rp '.number_format((float) $unitCost, 2, ',', '.').' = '.$lineDisplay;
            }
            $confirm = 'Proses batch ini sebagai saldo awal stok?';
            if ($summaryLines !== []) {
                $confirm .= "\n\n".implode("\n", $summaryLines);
                $confirm .= "\n\nTotal nilai batch: ".($display ?? '—');
            }
            $confirm .= "\n\nPastikan jumlah fisik, harga pokok, dan barang sudah benar. Setelah diproses, batch menjadi arsip.";
            $batch->setAttribute('process_confirm', $confirm);
        });
        $selectedStockBatch = null;
        if ($request->filled('batch')) {
            $selectedStockBatch = OpeningStockBatch::query()
                ->where('user_id', $request->user()->id)
                ->findOrFail((int) $request->query('batch'));
            abort_unless(in_array($selectedStockBatch->status, ['draft', 'posted'], true), 404);
        }

        $readOnlyStockBatch = $selectedStockBatch?->status === 'posted';
        $draftLines = $readOnlyStockBatch
            ? ($selectedStockBatch->lines ?? [])
            : old('lines', $selectedStockBatch?->lines ?? []);
        $draftPartIds = collect($draftLines)
            ->pluck('part_id')
            ->filter()
            ->unique()
            ->values();
        $draftParts = $draftPartIds->isEmpty()
            ? collect()
            : SparePart::query()
                ->whereIn('id', $draftPartIds)
                ->get(['id', 'sku', 'name', 'unit', 'stock', 'purchase_price', 'fifo_opening_confirmed'])
                ->keyBy('id');

        $accountingEnabled = (bool) $accountingSetting;
        $startDate = $openingDraft?->start_date ?? $accountingSetting?->start_date;
        if (is_string($startDate)) {
            $startDate = \Illuminate\Support\Carbon::parse($startDate);
        }

        return view('accounting.setup', [
            'openingDraft' => $openingDraft,
            'openingSummary' => $openingSummary,
            'openingSummaryAvailable' => $openingSummary !== null,
            'stockBatches' => $stockBatches,
            'batchStatusFilter' => $batchStatusFilter,
            'batchDateFrom' => $batchDateFrom,
            'batchDateTo' => $batchDateTo,
            'selectedStockBatch' => $selectedStockBatch,
            'readOnlyStockBatch' => $readOnlyStockBatch,
            'draftLines' => $draftLines,
            'draftParts' => $draftParts,
            'stockCategories' => $showStockPage ? Category::query()->orderBy('name')->get(['id', 'name']) : collect(),
            'accountingEnabled' => $accountingEnabled,
            'startDate' => $startDate,
            'showStockPage' => $showStockPage,
        ]);
    }

    public function searchOpeningStockParts(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q'));
        $category = (string) $request->query('category', 'all');
        if ($category !== 'all' && $category !== 'uncategorized') {
            if (! ctype_digit($category) || ! Category::query()->whereKey((int) $category)->exists()) {
                return response()->json(['message' => 'Kategori tidak valid.'], 422);
            }
        }

        if (mb_strlen($term) < 2 && $category === 'all') {
            return response()->json(['data' => [], 'current_page' => 1, 'last_page' => 1]);
        }

        $parts = SparePart::query()
            ->with('category:id,name')
            ->when($category === 'uncategorized', fn ($query) => $query->whereNull('category_id'))
            ->when(ctype_digit($category), fn ($query) => $query->where('category_id', (int) $category))
            ->when($term !== '', fn ($query) => $query->where(fn ($query) => $query
                ->where('sku', 'like', "%{$term}%")
                ->orWhere('name', 'like', "%{$term}%")))
            ->orderBy('name')
            ->orderBy('id')
            ->cursorPaginate(20);

        return response()->json([
            'data' => $parts->getCollection()->map(fn (SparePart $part) => [
                'id' => $part->id,
                'sku' => $part->sku,
                'name' => $part->name,
                'unit' => $part->unit,
                'stock' => $part->stock,
                'purchase_price' => $part->purchase_price,
                'fifo_opening_confirmed' => (bool) $part->fifo_opening_confirmed,
                'category' => $part->category?->name,
            ])->values(),
            'has_more' => $parts->hasMorePages(),
            'next_cursor' => $parts->nextCursor()?->encode(),
        ]);
    }

    public function storeOpeningBalanceDraft(Request $request): RedirectResponse
    {
        if (AccountingSetting::query()->exists() || JournalEntry::query()->exists()) {
            throw ValidationException::withMessages([
                'accounting' => 'Saldo awal hanya dapat disimpan sebelum pembukuan dimulai.',
            ]);
        }

        $data = $request->validate([
            'start_date' => ['required', 'date', 'before_or_equal:today'],
            'cash' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'bank' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'receivables' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'payables' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);

        DB::transaction(function () use ($request, $data): void {
            if (AccountingSetting::query()->lockForUpdate()->exists() || JournalEntry::query()->exists()) {
                throw ValidationException::withMessages([
                    'accounting' => 'Saldo awal hanya dapat disimpan sebelum pembukuan dimulai.',
                ]);
            }

            OpeningBalanceDraft::query()->updateOrCreate(
                ['id' => 1],
                [
                    'id' => 1,
                    'user_id' => $request->user()->id,
                    'status' => 'draft',
                    'start_date' => $data['start_date'],
                    'cash' => $data['cash'],
                    'bank' => $data['bank'],
                    'receivables' => $data['receivables'],
                    'payables' => $data['payables'],
                    'posted_at' => null,
                    'posted_by' => null,
                ],
            );
        });

        return redirect()->route('accounting.setup')->with('success', 'Draft saldo awal berhasil disimpan.');
    }

    public function storeOpeningBalances(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'start_date' => ['required', 'date', 'before_or_equal:today'],
            'cash' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'bank' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'receivables' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'payables' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'stock_costs' => ['sometimes', 'array'],
            'stock_costs.*' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);
        $data['stock_costs'] = array_filter(
            $data['stock_costs'] ?? [],
            fn ($value) => $value !== null && $value !== '',
        );

        DB::transaction(function () use ($request, $data) {
            if (AccountingSetting::query()->lockForUpdate()->exists() || JournalEntry::query()->exists()) {
                throw ValidationException::withMessages([
                    'accounting' => 'Saldo awal hanya dapat dibuat sekali sebelum jurnal transaksi pertama.',
                ]);
            }

            $parts = SparePart::query()->where('stock', '>', 0)->orderBy('id')->lockForUpdate()->get();
            $stockCosts = $data['stock_costs'];
            $unknownPartIds = array_diff(array_keys($stockCosts), $parts->pluck('id')->all());
            if ($unknownPartIds !== []) {
                throw ValidationException::withMessages(['stock_costs' => 'Ada saldo stok yang tidak sesuai dengan daftar barang. Muat ulang halaman.']);
            }

            $fifo = app(FifoInventoryService::class);
            $inventoryCents = 0;
            foreach ($parts as $part) {
                if (! array_key_exists($part->id, $stockCosts)) {
                    continue;
                }
                $unitCostCents = $fifo->cents($stockCosts[$part->id]);
                if ($unitCostCents > intdiv(99999999999999, $part->stock)) {
                    throw ValidationException::withMessages(['stock_costs' => "Nilai stok {$part->name} melebihi batas transaksi."]);
                }
                $valueCents = $unitCostCents * $part->stock;
                if ($inventoryCents > 99999999999999 - $valueCents) {
                    throw ValidationException::withMessages(['stock_costs' => 'Nilai total persediaan awal melebihi batas transaksi.']);
                }
                $inventoryCents += $valueCents;
                $fifo->receive(
                    $part->id,
                    'opening',
                    $part->id,
                    $part->stock,
                    $valueCents,
                    \Illuminate\Support\Carbon::parse($data['start_date'])->startOfDay(),
                );
                $part->update(['fifo_opening_confirmed' => true]);
            }

            $accounting = app(AccountingService::class);
            $cashCents = $accounting->cents($data['cash']);
            $bankCents = $accounting->cents($data['bank']);
            $receivableCents = $accounting->cents($data['receivables']);
            $payableCents = $accounting->cents($data['payables']);
            $totalDebits = $inventoryCents + $cashCents + $bankCents + $receivableCents;
            $equityCents = $totalDebits - $payableCents;
            if ($totalDebits > 99999999999999 || abs($equityCents) > 99999999999999) {
                throw ValidationException::withMessages(['accounting' => 'Total saldo awal melebihi kapasitas nilai transaksi.']);
            }
            $lines = [
                ['account' => '11000000', 'debit' => $cashCents],
                ['account' => '11100000', 'debit' => $bankCents],
                ['account' => '11200000', 'debit' => $receivableCents],
                ['account' => '12000000', 'debit' => $inventoryCents],
                ['account' => '21000000', 'credit' => $payableCents],
                ['account' => '31000000', 'credit' => max(0, $equityCents), 'debit' => max(0, -$equityCents)],
            ];
            if ($totalDebits + max(0, -$equityCents) > 0) {
                app(AccountingService::class)->post(
                    $data['start_date'],
                    'SALDO-AWAL',
                    'Saldo awal pembukuan',
                    'opening',
                    1,
                    $request->user()->id,
                    $lines,
                );
            }

            AccountingSetting::query()->create([
                'id' => 1,
                'start_date' => $data['start_date'],
                'initialized_at' => now(),
                'user_id' => $request->user()->id,
            ]);
        });

        return redirect()->route('accounting.index')->with('success', 'Saldo awal dan biaya FIFO persediaan berhasil disimpan.');
    }

    public function storeAccount(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kind' => ['required', Rule::in(['group', 'account'])],
            'code' => ['required', 'string', 'regex:/^[0-9]{8}$/', 'unique:chart_of_accounts,code'],
            'name' => ['required', 'string', 'max:120'],
            'normal_balance' => ['required', Rule::in(['debit', 'credit'])],
        ]);

        if ($data['kind'] === 'group') {
            $details = $request->validate([
                'type' => ['required', Rule::in(['asset', 'liability', 'equity', 'revenue', 'contra_revenue', 'expense'])],
            ]);
            $parentId = null;
            $type = $details['type'];
            $isGroup = true;
        } else {
            $details = $request->validate([
                'parent_id' => ['required', 'integer', Rule::exists('chart_of_accounts', 'id')->where(fn ($query) => $query->where('is_group', true)->where('is_active', true))],
            ]);
            $parentId = (int) $details['parent_id'];
            $type = ChartOfAccount::query()->findOrFail($parentId)->type;
            $isGroup = false;
        }

        ChartOfAccount::query()->create([
            'code' => $data['code'],
            'name' => $data['name'],
            'type' => $type,
            'normal_balance' => $data['normal_balance'],
            'is_system' => false,
            'is_active' => true,
            'is_group' => $isGroup,
            'parent_id' => $parentId,
        ]);

        return redirect()->route('accounting.index')->with('success', $isGroup ? 'Akun induk berhasil ditambahkan.' : 'Akun COA berhasil ditambahkan.');
    }

    public function updateAccount(Request $request, ChartOfAccount $account): RedirectResponse
    {
        if ($account->is_system) {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:120'],
                'normal_balance' => ['required', Rule::in(['debit', 'credit'])],
            ]);
            $parentId = $account->parent_id;
            if (! $account->is_group && $request->has('parent_id')) {
                $details = $request->validate([
                    'parent_id' => ['required', 'integer', Rule::exists('chart_of_accounts', 'id')->where(fn ($query) => $query->where('is_group', true)->where('is_active', true))],
                ]);
                $parent = ChartOfAccount::query()->findOrFail($details['parent_id']);
                if ($parent->type !== $account->type) {
                    throw ValidationException::withMessages(['parent_id' => 'Akun induk harus memiliki jenis yang sama dengan akun sistem.']);
                }
                if ($account->lines()->exists() && (int) $details['parent_id'] !== $account->parent_id) {
                    throw ValidationException::withMessages(['parent_id' => 'Akun yang sudah dipakai pada jurnal tidak dapat dipindah.']);
                }
                $parentId = (int) $details['parent_id'];
            }
            $account->update([
                'name' => $data['name'],
                'normal_balance' => $data['normal_balance'],
                'parent_id' => $parentId,
            ]);

            return redirect()->route('accounting.index')
                ->with('success', 'Akun sistem berhasil diperbarui.')
                ->with('updatedAccountId', $account->id);
        }

        $data = $request->validate([
            'code' => ['required', 'string', 'regex:/^[0-9]{8}$/', Rule::unique('chart_of_accounts', 'code')->ignore($account->id)],
            'name' => ['required', 'string', 'max:120'],
            'normal_balance' => ['required', Rule::in(['debit', 'credit'])],
        ]);

        if ($account->is_group) {
            $details = $request->validate([
                'type' => ['required', Rule::in(['asset', 'liability', 'equity', 'revenue', 'contra_revenue', 'expense'])],
            ]);
            if ($account->children()->exists() && $details['type'] !== $account->type) {
                throw ValidationException::withMessages(['type' => 'Jenis akun induk tidak dapat diubah selama masih memiliki akun anak.']);
            }
            $type = $details['type'];
            $parentId = null;
        } else {
            $details = $request->validate([
                'parent_id' => ['required', 'integer', Rule::exists('chart_of_accounts', 'id')->where(fn ($query) => $query->where('is_group', true)->where('is_active', true))],
            ]);
            $parentId = (int) $details['parent_id'];
            $type = ChartOfAccount::query()->findOrFail($parentId)->type;

            if ($account->lines()->exists() && ($type !== $account->type || $parentId !== $account->parent_id)) {
                throw ValidationException::withMessages(['parent_id' => 'Akun yang sudah dipakai pada jurnal tidak dapat dipindah atau diubah jenisnya.']);
            }
        }

        $account->update([
            ...$data,
            'type' => $type,
            'parent_id' => $parentId,
        ]);

        return redirect()->route('accounting.index')
            ->with('success', 'Akun COA berhasil diperbarui.')
            ->with('updatedAccountId', $account->id);
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $startDate = AccountingSetting::query()->value('start_date');
        $data = $request->validate([
            'expense_date' => ['required', 'date', 'after_or_equal:'.$startDate, 'before_or_equal:today'],
            'account_id' => ['required', 'integer', Rule::exists('chart_of_accounts', 'id')->where(fn ($query) => $query->where('type', 'expense')->where('is_group', false)->where('is_active', true)->whereNotIn('code', ['51000000', '51100000', '62000000']))],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999.99'],
            'payment_account' => ['required', Rule::in(['11000000', '11100000'])],
        ]);

        DB::transaction(function () use ($request, $data) {
            $amountCents = app(AccountingService::class)->cents($data['amount']);
            $expense = OperatingExpense::query()->create([
                ...$data,
                'user_id' => $request->user()->id,
            ]);
            $expenseAccount = ChartOfAccount::query()->findOrFail($data['account_id']);

            app(AccountingService::class)->post(
                $data['expense_date'],
                'BOP-'.$expense->id,
                $data['description'],
                'expense',
                $expense->id,
                $request->user()->id,
                [
                    ['account' => $expenseAccount->code, 'debit' => $amountCents],
                    ['account' => $data['payment_account'], 'credit' => $amountCents],
                ],
            );
        });

        return redirect()->route('accounting.expenses')->with('success', 'Biaya operasional berhasil dicatat.');
    }

    public function reports(Request $request): RedirectResponse
    {
        return redirect()->route('accounting.profit-loss', $request->query());
    }

    public function profitLoss(Request $request): View
    {
        $initialized = AccountingSetting::query()->exists();
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = $data['from'] ?? now()->startOfMonth()->toDateString();
        $to = $data['to'] ?? now()->toDateString();
        $profitAndLoss = $this->profitAndLoss($this->balances($from, $to, true));

        return view('accounting.profit_loss', [
            'from' => $from,
            'to' => $to,
            'profitAndLoss' => $profitAndLoss,
            'initialized' => $initialized,
        ]);
    }

    public function balanceSheetReport(Request $request): View
    {
        $data = $request->validate(['as_of' => ['nullable', 'date']]);
        $asOf = $data['as_of'] ?? now()->toDateString();
        $setting = AccountingSetting::query()->first();
        $yearStart = $setting?->start_date?->toDateString()
            ?? \Illuminate\Support\Carbon::parse($asOf)->startOfYear()->toDateString();
        $balanceSheet = $this->balanceSheet(
            $this->balances(null, $asOf, false),
            $this->profitAndLoss($this->balances($yearStart, $asOf, true))['net'],
        );

        return view('accounting.balance_sheet', [
            'asOf' => $asOf,
            'balanceSheet' => $balanceSheet,
            'difference' => $balanceSheet['asset_total'] - $balanceSheet['liability_total'] - $balanceSheet['equity_total'],
            'initialized' => $setting !== null,
        ]);
    }

    public function ledger(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'account_id' => ['nullable', 'integer', Rule::exists('chart_of_accounts', 'id')->where(fn ($query) => $query->where('is_group', false))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = $data['from'] ?? now()->startOfMonth()->toDateString();
        $to = $data['to'] ?? now()->toDateString();
        $accountId = $data['account_id'] ?? ChartOfAccount::query()->where('is_group', false)->orderBy('code')->value('id');
        $account = ChartOfAccount::query()->findOrFail($accountId);

        $opening = JournalLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->where('journal_entries.status', 'posted')
            ->where('journal_lines.account_id', $account->id)
            ->whereDate('journal_entries.entry_date', '<', $from)
            ->selectRaw('COALESCE(SUM(journal_lines.debit), 0) AS debit, COALESCE(SUM(journal_lines.credit), 0) AS credit')
            ->first();
        $normalFactor = $account->normal_balance === 'debit' ? 1 : -1;
        $openingBalance = (int) round(((float) $opening->debit - (float) $opening->credit) * 100) * $normalFactor;
        $runningBalance = $openingBalance;

        $transactions = JournalLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->where('journal_entries.status', 'posted')
            ->where('journal_lines.account_id', $account->id)
            ->whereDate('journal_entries.entry_date', '>=', $from)
            ->whereDate('journal_entries.entry_date', '<=', $to)
            ->select([
                'journal_lines.id',
                'journal_lines.debit',
                'journal_lines.credit',
                'journal_lines.description as line_description',
                'journal_entries.entry_date',
                'journal_entries.reference',
                'journal_entries.description as entry_description',
            ])
            ->orderBy('journal_entries.entry_date')
            ->orderBy('journal_entries.id')
            ->orderBy('journal_lines.id')
            ->get()
            ->map(function ($line) use (&$runningBalance, $normalFactor) {
                $debitCents = (int) round((float) $line->debit * 100);
                $creditCents = (int) round((float) $line->credit * 100);
                $runningBalance += ($debitCents - $creditCents) * $normalFactor;

                return [
                    'date' => $line->entry_date,
                    'reference' => $line->reference,
                    'description' => $line->line_description ?: $line->entry_description,
                    'debit' => $debitCents,
                    'credit' => $creditCents,
                    'balance' => $runningBalance,
                ];
            });

        return view('accounting.ledger', [
            'account' => $account,
            'accounts' => ChartOfAccount::query()->where('is_group', false)->orderBy('code')->get(),
            'from' => $from,
            'to' => $to,
            'openingBalance' => $openingBalance,
            'closingBalance' => $runningBalance,
            'transactions' => $transactions,
            'debitTotal' => $transactions->sum('debit'),
            'creditTotal' => $transactions->sum('credit'),
            'initialized' => AccountingSetting::query()->exists(),
        ]);
    }

    public function trialBalance(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $from = $data['from'] ?? now()->startOfMonth()->toDateString();
        $to = $data['to'] ?? now()->toDateString();

        $totalsByAccount = JournalLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->where('journal_entries.status', 'posted')
            ->whereDate('journal_entries.entry_date', '<=', $to)
            ->select('journal_lines.account_id')
            ->selectRaw('SUM(CASE WHEN journal_entries.entry_date < ? THEN journal_lines.debit ELSE 0 END) AS opening_debit', [$from])
            ->selectRaw('SUM(CASE WHEN journal_entries.entry_date < ? THEN journal_lines.credit ELSE 0 END) AS opening_credit', [$from])
            ->selectRaw('SUM(CASE WHEN journal_entries.entry_date >= ? AND journal_entries.entry_date <= ? THEN journal_lines.debit ELSE 0 END) AS period_debit', [$from, $to])
            ->selectRaw('SUM(CASE WHEN journal_entries.entry_date >= ? AND journal_entries.entry_date <= ? THEN journal_lines.credit ELSE 0 END) AS period_credit', [$from, $to])
            ->groupBy('journal_lines.account_id')
            ->get()
            ->keyBy('account_id');

        $accounts = ChartOfAccount::query()
            ->where('is_group', false)
            ->where('is_active', true)
            ->orderBy('code')
            ->get()
            ->map(function (ChartOfAccount $account) use ($totalsByAccount) {
                $totals = $totalsByAccount->get($account->id);
                $openingDebit = (int) round((float) ($totals->opening_debit ?? 0) * 100);
                $openingCredit = (int) round((float) ($totals->opening_credit ?? 0) * 100);
                $periodDebit = (int) round((float) ($totals->period_debit ?? 0) * 100);
                $periodCredit = (int) round((float) ($totals->period_credit ?? 0) * 100);
                $normalFactor = $account->normal_balance === 'debit' ? 1 : -1;
                $openingBalance = ($openingDebit - $openingCredit) * $normalFactor;
                $closingBalance = $openingBalance + ($periodDebit - $periodCredit) * $normalFactor;

                return [
                    'code' => $account->code,
                    'name' => $account->name,
                    'opening_debit' => $openingBalance > 0 && $account->normal_balance === 'debit' || $openingBalance < 0 && $account->normal_balance === 'credit' ? abs($openingBalance) : 0,
                    'opening_credit' => $openingBalance > 0 && $account->normal_balance === 'credit' || $openingBalance < 0 && $account->normal_balance === 'debit' ? abs($openingBalance) : 0,
                    'period_debit' => $periodDebit,
                    'period_credit' => $periodCredit,
                    'closing_debit' => $closingBalance > 0 && $account->normal_balance === 'debit' || $closingBalance < 0 && $account->normal_balance === 'credit' ? abs($closingBalance) : 0,
                    'closing_credit' => $closingBalance > 0 && $account->normal_balance === 'credit' || $closingBalance < 0 && $account->normal_balance === 'debit' ? abs($closingBalance) : 0,
                ];
            });

        return view('accounting.trial_balance', [
            'accounts' => $accounts,
            'from' => $from,
            'to' => $to,
            'totals' => [
                'opening_debit' => $accounts->sum('opening_debit'),
                'opening_credit' => $accounts->sum('opening_credit'),
                'period_debit' => $accounts->sum('period_debit'),
                'period_credit' => $accounts->sum('period_credit'),
                'closing_debit' => $accounts->sum('closing_debit'),
                'closing_credit' => $accounts->sum('closing_credit'),
            ],
            'initialized' => AccountingSetting::query()->exists(),
        ]);
    }

    public function storeOpeningStockBatch(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->exists('lines_payload')) {
            $lines = json_decode((string) $request->input('lines_payload'), true);
            if (! is_array($lines) || ! array_is_list($lines)) {
                throw ValidationException::withMessages(['lines' => 'Data baris batch tidak terbaca. Muat ulang draft lalu coba simpan kembali.']);
            }
            $request->merge(['lines' => $lines]);
        }

        $data = $request->validate([
            'batch_id' => ['nullable', 'integer'],
            'notes' => ['nullable', 'string', 'max:255'],
            'lines' => ['present', 'array'],
            'lines.*.part_id' => ['nullable', 'integer', 'exists:spare_parts,id'],
            'lines.*.sku' => ['nullable', 'string', 'max:80'],
            'lines.*.name' => ['nullable', 'string', 'max:160'],
            'lines.*.unit' => ['nullable', 'string', 'max:24'],
            'lines.*.quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'lines.*.unit_cost' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);

        $normalized = [];
        $seenPartIds = [];
        $seenSkus = [];

        foreach (array_values($data['lines']) as $line) {
            $quantity = (int) $line['quantity'];
            $unitCost = $line['unit_cost'] ?? null;

            if (! empty($line['part_id']) && $quantity === 0 && ($unitCost === null || $unitCost === '')) {
                continue;
            }

            if (! empty($line['part_id'])) {
                $partId = (int) $line['part_id'];
                if (isset($seenPartIds[$partId])) {
                    throw ValidationException::withMessages(['lines' => 'Satu barang tidak boleh muncul lebih dari satu kali dalam satu draft batch.']);
                }
                $seenPartIds[$partId] = true;

                $part = SparePart::query()->findOrFail($partId);
                $skuKey = mb_strtolower(trim($part->sku));
                if (isset($seenSkus[$skuKey])) {
                    throw ValidationException::withMessages(['lines' => 'SKU yang sama tidak boleh muncul lebih dari satu kali dalam satu draft batch.']);
                }
                $seenSkus[$skuKey] = true;

                if ($quantity > 0 && (! is_numeric($unitCost) || (float) $unitCost <= 0)) {
                    throw ValidationException::withMessages(['lines' => "Harga pokok {$part->name} wajib lebih dari nol untuk jumlah stok positif."]);
                }

                $normalized[] = [
                    'part_id' => $partId,
                    'sku' => $part->sku,
                    'name' => $part->name,
                    'unit' => $part->unit,
                    'quantity' => $quantity,
                    'unit_cost' => $quantity > 0 ? $unitCost : null,
                    'system_stock_snapshot' => (int) $part->stock,
                    'fifo_opening_confirmed' => (bool) $part->fifo_opening_confirmed,
                ];
            } else {
                $sku = trim((string) ($line['sku'] ?? ''));
                $name = trim((string) ($line['name'] ?? ''));
                $unit = trim((string) ($line['unit'] ?? ''));
                if ($sku === '' || $name === '' || $unit === '') {
                    throw ValidationException::withMessages(['lines' => 'SKU, nama, dan satuan wajib diisi untuk barang baru.']);
                }
                if ($quantity < 1) {
                    throw ValidationException::withMessages(['lines' => "Stok awal SKU baru {$sku} harus lebih dari nol."]);
                }

                $skuKey = mb_strtolower($sku);
                if (isset($seenSkus[$skuKey])) {
                    throw ValidationException::withMessages(['lines' => 'SKU yang sama tidak boleh muncul lebih dari satu kali dalam satu draft batch.']);
                }
                if (SparePart::query()->whereRaw('LOWER(sku) = ?', [$skuKey])->exists()) {
                    throw ValidationException::withMessages(['lines' => 'SKU ini sudah ada di master barang. Cari dan pilih barang master tersebut.']);
                }
                $seenSkus[$skuKey] = true;

                if ($quantity > 0 && (! is_numeric($unitCost) || (float) $unitCost <= 0)) {
                    throw ValidationException::withMessages(['lines' => "Harga pokok SKU {$sku} wajib lebih dari nol untuk jumlah stok positif."]);
                }

                $normalized[] = [
                    'part_id' => null,
                    'sku' => $sku,
                    'name' => $name,
                    'unit' => $unit,
                    'quantity' => $quantity,
                    'unit_cost' => $quantity > 0 ? $unitCost : null,
                    'system_stock_snapshot' => 0,
                    'fifo_opening_confirmed' => false,
                ];
            }
        }

        $batchId = DB::transaction(function () use ($request, $data, $normalized): int {
            $batch = null;
            if (! empty($data['batch_id'])) {
                $batch = OpeningStockBatch::query()
                    ->where('user_id', $request->user()->id)
                    ->where('status', 'draft')
                    ->lockForUpdate()
                    ->findOrFail((int) $data['batch_id']);
            }

            $currentPartIds = [];
            $currentSkus = [];
            foreach ($normalized as $line) {
                if (! empty($line['part_id'])) {
                    $currentPartIds[] = (int) $line['part_id'];
                }
                $currentSkus[] = mb_strtolower((string) $line['sku']);
            }

            $activeBatches = OpeningStockBatch::query()
                ->where('status', 'draft')
                ->where('id', '!=', $batch?->id ?? 0)
                ->lockForUpdate()
                ->get(['id', 'lines']);

            foreach ($activeBatches as $activeBatch) {
                foreach ((array) $activeBatch->lines as $activeLine) {
                    if (! empty($activeLine['part_id']) && in_array((int) $activeLine['part_id'], $currentPartIds, true)) {
                        throw ValidationException::withMessages(['lines' => 'Barang yang sama sudah ada pada draft batch aktif lain.']);
                    }
                    if (isset($activeLine['sku']) && in_array(mb_strtolower((string) $activeLine['sku']), $currentSkus, true)) {
                        throw ValidationException::withMessages(['lines' => 'SKU yang sama sudah ada pada draft batch aktif lain.']);
                    }
                }
            }

            $payload = [
                'status' => 'draft',
                'lines' => $normalized,
                'notes' => $data['notes'] ?? null,
            ];

            if ($batch) {
                $batch->update($payload);
            } else {
                $batch = OpeningStockBatch::query()->create([
                    ...$payload,
                    'user_id' => $request->user()->id,
                ]);
            }

            return (int) $batch->id;
        });

        if ($request->expectsJson()) {
            return response()->json([
                'batch_id' => $batchId,
                'saved_lines' => count($normalized),
            ]);
        }

        return redirect()->route('accounting.opening-stock')->with('success', 'Draft batch stok berhasil disimpan.');
    }

    public function destroyOpeningStockBatch(Request $request, OpeningStockBatch $batch): RedirectResponse
    {
        DB::transaction(function () use ($request, $batch): void {
            OpeningStockBatch::query()
                ->where('user_id', $request->user()->id)
                ->where('status', 'draft')
                ->lockForUpdate()
                ->findOrFail($batch->id)
                ->delete();
        });

        return redirect()->route('accounting.opening-stock')->with('success', 'Draft batch stok berhasil dihapus.');
    }

    public function startOpeningAccounting(Request $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $draft = OpeningBalanceDraft::query()
                ->whereKey(1)
                ->lockForUpdate()
                ->first();

            if (! $draft) {
                throw ValidationException::withMessages([
                    'accounting' => 'Simpan draft saldo awal terlebih dahulu.',
                ]);
            }

            if ($draft->status !== 'draft') {
                throw ValidationException::withMessages([
                    'accounting' => 'Pembukuan sudah dimulai dari draft ini.',
                ]);
            }

            if (! $draft->start_date) {
                throw ValidationException::withMessages([
                    'start_date' => 'Tanggal mulai pembukuan wajib diisi pada draft.',
                ]);
            }

            if ($draft->start_date->isAfter(today())) {
                throw ValidationException::withMessages([
                    'start_date' => 'Tanggal mulai pembukuan tidak boleh setelah hari ini.',
                ]);
            }

            foreach ([
                'cash' => $draft->cash,
                'bank' => $draft->bank,
                'receivables' => $draft->receivables,
                'payables' => $draft->payables,
            ] as $field => $value) {
                if ($value === null || (float) $value < 0 || (float) $value > 999999999999.99) {
                    throw ValidationException::withMessages([
                        $field => 'Saldo draft tidak valid.',
                    ]);
                }
            }

            if (AccountingSetting::query()->lockForUpdate()->exists() || JournalEntry::query()->exists()) {
                throw ValidationException::withMessages([
                    'accounting' => 'Saldo awal hanya dapat diproses sekali sebelum jurnal transaksi pertama.',
                ]);
            }

            $accounting = app(AccountingService::class);
            $cashCents = $accounting->cents((string) $draft->cash);
            $bankCents = $accounting->cents((string) $draft->bank);
            $receivableCents = $accounting->cents((string) $draft->receivables);
            $payableCents = $accounting->cents((string) $draft->payables);

            $totalDebitCents = $cashCents + $bankCents + $receivableCents;
            $equityCents = $totalDebitCents - $payableCents;
            if ($totalDebitCents > 99999999999999 || abs($equityCents) > 99999999999999) {
                throw ValidationException::withMessages([
                    'accounting' => 'Total saldo awal melebihi kapasitas nilai transaksi.',
                ]);
            }

            if ($totalDebitCents + max(0, -$equityCents) > 0) {
                $accounting->post(
                    $draft->start_date->toDateString(),
                    'SALDO-AWAL',
                    'Saldo awal pembukuan',
                    'opening',
                    1,
                    $request->user()->id,
                    [
                        ['account' => '11000000', 'debit' => $cashCents],
                        ['account' => '11100000', 'debit' => $bankCents],
                        ['account' => '11200000', 'debit' => $receivableCents],
                        ['account' => '21000000', 'credit' => $payableCents],
                        ['account' => '31000000', 'credit' => max(0, $equityCents), 'debit' => max(0, -$equityCents)],
                    ],
                );
            }

            AccountingSetting::query()->create([
                'id' => 1,
                'start_date' => $draft->start_date->toDateString(),
                'initialized_at' => now(),
                'user_id' => $request->user()->id,
            ]);

            $draft->update([
                'status' => 'posted',
                'posted_at' => now(),
                'posted_by' => $request->user()->id,
            ]);
        });

        return redirect()->route('accounting.opening-stock')->with('success', 'Pembukuan berhasil dimulai. Draft batch stok siap diproses.');
    }

    public function processOpeningStockBatch(Request $request, OpeningStockBatch $batch): RedirectResponse
    {
        DB::transaction(function () use ($request, $batch): void {
            $lockedBatch = OpeningStockBatch::query()
                ->where('user_id', $request->user()->id)
                ->where('status', 'draft')
                ->lockForUpdate()
                ->findOrFail($batch->id);

            $setting = AccountingSetting::query()->lockForUpdate()->first();
            if (! $setting) {
                throw ValidationException::withMessages([
                    'accounting' => 'Mulai pembukuan terlebih dahulu sebelum memproses batch stok.',
                ]);
            }

            $lines = array_values((array) $lockedBatch->lines);
            if ($lines === []) {
                throw ValidationException::withMessages([
                    'lines' => 'Batch stok tidak memiliki baris yang dapat diproses.',
                ]);
            }

            $seenPartIds = [];
            $seenSkus = [];
            $existingPartIds = [];
            foreach ($lines as $line) {
                $quantity = (int) ($line['quantity'] ?? 0);
                $partId = ! empty($line['part_id']) ? (int) $line['part_id'] : null;
                $sku = mb_strtolower(trim((string) ($line['sku'] ?? '')));

                if ($partId !== null) {
                    if (isset($seenPartIds[$partId])) {
                        throw ValidationException::withMessages(['lines' => 'Satu barang muncul lebih dari satu kali dalam batch.']);
                    }
                    $seenPartIds[$partId] = true;
                    $existingPartIds[] = $partId;
                } elseif ($sku !== '') {
                    if (isset($seenSkus[$sku])) {
                        throw ValidationException::withMessages(['lines' => 'SKU yang sama muncul lebih dari satu kali dalam batch.']);
                    }
                    $seenSkus[$sku] = true;
                }

                if ($quantity < 0 || $quantity > 4294967295) {
                    throw ValidationException::withMessages(['lines' => 'Jumlah stok lama berada di luar batas stok yang didukung.']);
                }
                if ($quantity > 0) {
                    $unitCost = $line['unit_cost'] ?? null;
                    if (! is_numeric($unitCost) || (float) $unitCost <= 0) {
                        throw ValidationException::withMessages(['lines' => 'Jumlah stok positif membutuhkan harga pokok yang lebih dari nol.']);
                    }
                }
            }

            $parts = SparePart::query()
                ->whereIn('id', array_values(array_unique($existingPartIds)))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $fifo = app(FifoInventoryService::class);
            $accounting = app(AccountingService::class);
            $inventoryCents = 0;

            $year = (int) now()->format('Y');
            DB::table('opening_stock_batch_sequences')->insertOrIgnore([
                'year' => $year,
                'last_number' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $sequence = DB::table('opening_stock_batch_sequences')->where('year', $year)->lockForUpdate()->first();
            if (! $sequence || (int) $sequence->last_number >= 9999999) {
                throw ValidationException::withMessages(['batch' => 'Nomor batch stok untuk tahun ini sudah mencapai batas.']);
            }
            $nextNumber = (int) $sequence->last_number + 1;
            DB::table('opening_stock_batch_sequences')->where('year', $year)->update([
                'last_number' => $nextNumber,
                'updated_at' => now(),
            ]);
            $transactionNumber = 'OSB'.substr((string) $year, -2).str_pad((string) $nextNumber, 7, '0', STR_PAD_LEFT);

            foreach ($lines as $line) {
                $quantity = (int) ($line['quantity'] ?? 0);
                $unitCostCents = $quantity > 0 ? $accounting->cents($line['unit_cost']) : 0;

                if (! empty($line['part_id'])) {
                    $partId = (int) $line['part_id'];
                    $part = $parts->get($partId);
                    if (! $part) {
                        throw ValidationException::withMessages(['lines' => 'Barang master pada batch sudah tidak tersedia. Muat ulang dan simpan ulang batch.']);
                    }
                    if ($part->fifo_opening_confirmed) {
                        throw ValidationException::withMessages(['lines' => "Saldo FIFO {$part->name} sudah dikonfirmasi dan tidak dapat diproses lagi sebagai saldo pembuka."]);
                    }
                    if ($quantity === 0) {
                        $part->update(['fifo_opening_confirmed' => true]);
                        continue;
                    }

                    if ($quantity > 4294967295 - (int) $part->stock) {
                        throw ValidationException::withMessages(['lines' => "Stok {$part->name} melebihi kapasitas."]);
                    }
                    if ($unitCostCents > intdiv(99999999999999, $quantity)) {
                        throw ValidationException::withMessages(['lines' => "Nilai saldo awal {$part->name} melebihi batas transaksi."]);
                    }
                    $valueCents = $unitCostCents * $quantity;
                    if ($inventoryCents > 99999999999999 - $valueCents) {
                        throw ValidationException::withMessages(['lines' => 'Nilai total persediaan batch melebihi batas transaksi.']);
                    }
                    $inventoryCents += $valueCents;

                    $before = (int) $part->stock;
                    $part->update(['stock' => $before + $quantity]);
                    $movement = $part->movements()->create([
                        'type' => 'masuk',
                        'quantity' => $quantity,
                        'stock_before' => $before,
                        'stock_after' => $before + $quantity,
                        'reference' => $transactionNumber,
                        'notes' => 'Saldo awal batch untuk '.$part->sku,
                    ]);
                    $fifo->receive(
                        $part->id,
                        'staged_opening_batch',
                        $movement->id,
                        $quantity,
                        $valueCents,
                        $setting->start_date,
                    );
                    $part->update(['fifo_opening_confirmed' => true]);
                } else {
                    $sku = trim((string) ($line['sku'] ?? ''));
                    $name = trim((string) ($line['name'] ?? ''));
                    $unit = trim((string) ($line['unit'] ?? ''));
                    if ($sku === '' || $name === '' || $unit === '') {
                        throw ValidationException::withMessages(['lines' => 'SKU, nama, dan satuan wajib ada untuk barang baru pada batch.']);
                    }
                    if ($quantity < 1) {
                        throw ValidationException::withMessages(['lines' => "Stok awal SKU baru {$sku} harus lebih dari nol."]);
                    }
                    if (SparePart::query()->whereRaw('LOWER(sku) = ?', [mb_strtolower($sku)])->exists()) {
                        throw ValidationException::withMessages(['lines' => "SKU {$sku} sudah menjadi barang master. Muat ulang batch dan pilih barang master."]);
                    }
                    if ($quantity > 4294967295) {
                        throw ValidationException::withMessages(['lines' => 'Stok barang baru melebihi kapasitas.']);
                    }
                    $valueCents = 0;
                    if ($quantity > 0) {
                        if ($unitCostCents > intdiv(99999999999999, $quantity)) {
                            throw ValidationException::withMessages(['lines' => "Nilai saldo awal {$name} melebihi batas transaksi."]);
                        }
                        $valueCents = $unitCostCents * $quantity;
                        if ($inventoryCents > 99999999999999 - $valueCents) {
                            throw ValidationException::withMessages(['lines' => 'Nilai total persediaan batch melebihi batas transaksi.']);
                        }
                        $inventoryCents += $valueCents;
                    }

                    $part = SparePart::query()->create([
                        'sku' => $sku,
                        'name' => $name,
                        'unit' => $unit,
                        'stock' => 0,
                        'minimum_stock' => 0,
                        'purchase_price' => $quantity > 0 ? $accounting->money($unitCostCents) : 0,
                        'selling_price' => 0,
                        'hj1' => 0,
                        'hj2' => 0,
                        'hj3' => 0,
                        'hj4' => 0,
                        'hj5' => 0,
                        'fifo_opening_confirmed' => true,
                    ]);
                    if ($quantity > 0) {
                        $part->update(['stock' => $quantity]);
                        $movement = $part->movements()->create([
                            'type' => 'masuk',
                            'quantity' => $quantity,
                            'stock_before' => 0,
                            'stock_after' => $quantity,
                            'reference' => $transactionNumber,
                            'notes' => 'Saldo awal batch untuk '.$part->sku,
                        ]);
                        $fifo->receive(
                            $part->id,
                            'staged_opening_batch',
                            $movement->id,
                            $quantity,
                            $valueCents,
                            $setting->start_date,
                        );
                    }
                }
            }

            if ($inventoryCents > 0) {
                $accounting->post(
                    $setting->start_date->toDateString(),
                    $transactionNumber,
                    'Saldo awal persediaan batch '.$transactionNumber,
                    'opening_stock_batch',
                    $lockedBatch->id,
                    $request->user()->id,
                    [
                        ['account' => '12000000', 'debit' => $inventoryCents],
                        ['account' => '39000000', 'credit' => $inventoryCents],
                    ],
                );
            }

            $lockedBatch->update([
                'status' => 'posted',
                'transaction_number' => $transactionNumber,
                'posted_at' => now(),
                'posted_by' => $request->user()->id,
            ]);
        });

        return redirect()->route('accounting.opening-stock')->with('success', 'Batch stok berhasil diproses dan menjadi arsip.');
    }

    public function unpostOpeningStockBatch(Request $request, OpeningStockBatch $batch): RedirectResponse
    {
        app(OpeningStockCorrectionService::class)->unpostBatch($batch, (int) $request->user()->id);

        return redirect()->route('accounting.opening-stock')->with('success', 'Posting batch dibatalkan. Batch kembali menjadi draft dan dapat diperbaiki atau dihapus.');
    }

    public function openingCorrections(Request $request): View
    {
        $startDate = AccountingSetting::query()->value('start_date');
        $postedBatches = OpeningStockBatch::query()
            ->with('poster')
            ->where('user_id', $request->user()->id)
            ->where('status', 'posted')
            ->latest('posted_at')
            ->get();
        $batchParts = [];
        $batchLines = [];
        foreach ($postedBatches as $batch) {
            $batch->setAttribute('item_count', collect((array) $batch->lines)
                ->filter(fn ($line) => (int) ($line['quantity'] ?? 0) > 0)
                ->count());
            $totalCents = 0;
            foreach ((array) $batch->lines as $line) {
                $quantity = (int) ($line['quantity'] ?? 0);
                $unitCost = $line['unit_cost'] ?? null;
                if ($quantity > 0 && is_numeric($unitCost) && (float) $unitCost > 0) {
                    $totalCents += (int) round($quantity * (float) $unitCost * 100);
                }
            }
            $batch->setAttribute('opening_value_display', 'Rp '.number_format(intdiv($totalCents, 100), 0, ',', '.')
                .','.str_pad((string) ($totalCents % 100), 2, '0', STR_PAD_LEFT));
            $batchLines[$batch->id] = [];
            foreach ((array) $batch->lines as $line) {
                $partId = ! empty($line['part_id']) ? (int) $line['part_id'] : null;
                if ($partId === null || (int) ($line['quantity'] ?? 0) <= 0) {
                    continue;
                }
                $batchLines[$batch->id][$partId] = [
                    'quantity' => (int) ($line['quantity'] ?? 0),
                    'unit_cost' => (string) ($line['unit_cost'] ?? ''),
                ];
            }
            $batchParts[$batch->id] = array_keys($batchLines[$batch->id]);
        }
        $corrections = OpeningStockCorrection::query()
            ->with(['batch', 'part', 'journalEntry', 'user'])
            ->latest('correction_date')
            ->latest('id')
            ->paginate(15);
        $postedParts = SparePart::query()
            ->where('fifo_opening_confirmed', true)
            ->orderBy('name')
            ->get(['id', 'sku', 'name', 'stock', 'purchase_price', 'fifo_opening_confirmed']);
        $remainingByPart = InventoryCostLayer::query()
            ->where('source_type', 'staged_opening_batch')
            ->whereIn('spare_part_id', $postedParts->pluck('id'))
            ->selectRaw('spare_part_id, SUM(quantity_remaining) AS remaining, SUM(value_remaining) AS value_remaining')
            ->groupBy('spare_part_id')
            ->get()
            ->keyBy('spare_part_id');

        return view('accounting.opening_corrections', [
            'startDate' => $startDate,
            'postedBatches' => $postedBatches,
            'batchParts' => $batchParts,
            'batchLines' => $batchLines,
            'remainingByPart' => $remainingByPart,
            'corrections' => $corrections,
            'postedParts' => $postedParts,
            'correctionTypes' => OpeningStockCorrectionService::TYPES,
        ]);
    }

    public function storeOpeningCorrection(Request $request): RedirectResponse
    {
        $startDate = AccountingSetting::query()->value('start_date');
        if (! $startDate) {
            throw ValidationException::withMessages(['accounting' => 'Pembukuan belum aktif.']);
        }

        $data = $request->validate([
            'batch_id' => ['required', 'integer', Rule::exists('opening_stock_batches', 'id')->where(fn ($query) => $query->where('user_id', $request->user()->id)->where('status', 'posted'))],
            'part_id' => ['required', 'integer', 'exists:spare_parts,id'],
            'type' => ['required', Rule::in(OpeningStockCorrectionService::TYPES)],
            'quantity' => ['required_if:type,qty_naik,qty_turun', 'nullable', 'integer', 'min:1', 'max:4294967295'],
            'unit_cost' => ['required_if:type,harga_pokok', 'nullable', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999999999.99'],
            'reason' => ['required', 'string', 'max:500'],
            'correction_date' => ['required', 'date', 'after_or_equal:'.$startDate, 'before_or_equal:today'],
        ]);

        $correction = app(OpeningStockCorrectionService::class)->correct(
            OpeningStockBatch::query()->findOrFail((int) $data['batch_id']),
            SparePart::query()->findOrFail((int) $data['part_id']),
            $data['type'],
            (int) ($data['quantity'] ?? 0),
            $data['unit_cost'] ?? null,
            $data['reason'],
            $data['correction_date'],
            (int) $request->user()->id,
        );

        return redirect()->route('accounting.opening-corrections.index')
            ->with('success', 'Koreksi saldo awal '.$correction->number.' berhasil dicatat. Stok, layer FIFO, dan jurnal penyesuaian baru sudah dibuat.');
    }

    private function balances(?string $from, string $to, bool $range): array
    {
        $query = JournalLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_lines.account_id')
            ->selectRaw('chart_of_accounts.id, chart_of_accounts.code, chart_of_accounts.name, chart_of_accounts.type, chart_of_accounts.normal_balance, SUM(journal_lines.debit) AS debit, SUM(journal_lines.credit) AS credit')
            ->where('journal_entries.status', 'posted')
            ->whereDate('journal_entries.entry_date', '<=', $to)
            ->groupBy('chart_of_accounts.id', 'chart_of_accounts.code', 'chart_of_accounts.name', 'chart_of_accounts.type', 'chart_of_accounts.normal_balance');
        if ($range && $from) {
            $query->whereDate('journal_entries.entry_date', '>=', $from);
        }

        return $query->orderBy('chart_of_accounts.code')->get()->map(fn ($row) => [
            'code' => $row->code,
            'name' => $row->name,
            'type' => $row->type,
            'balance' => (int) round(((float) $row->credit - (float) $row->debit) * 100)
                * ($row->normal_balance === 'credit' ? 1 : -1),
        ])->all();
    }

    private function profitAndLoss(array $balances): array
    {
        $revenue = [];
        $returns = [];
        $expenses = [];
        foreach ($balances as $account) {
            if ($account['type'] === 'revenue') {
                $revenue[] = $account;
            } elseif ($account['type'] === 'contra_revenue') {
                $returns[] = $account;
            } elseif ($account['type'] === 'expense') {
                $expenses[] = $account;
            }
        }

        $revenueCents = array_sum(array_column($revenue, 'balance'));
        $returnsCents = array_sum(array_column($returns, 'balance'));
        $cogsCodes = ['51000000', '51100000'];
        $cogsAccounts = array_values(array_filter($expenses, fn ($account) => in_array($account['code'], $cogsCodes, true)));
        $cogsCents = array_sum(array_map(
            fn ($account) => in_array($account['code'], $cogsCodes, true) ? $account['balance'] : 0,
            $expenses,
        ));
        $operatingExpenses = array_values(array_filter($expenses, fn ($account) => ! in_array($account['code'], $cogsCodes, true)));
        $operatingExpenseCents = array_sum(array_column($operatingExpenses, 'balance'));
        $netRevenueCents = $revenueCents - $returnsCents;
        $grossProfitCents = $netRevenueCents - $cogsCents;

        return [
            'revenue' => $revenue,
            'returns' => $returns,
            'cogs_accounts' => $cogsAccounts,
            'cogs' => $cogsCents,
            'operating_expenses' => $operatingExpenses,
            'net_revenue' => $netRevenueCents,
            'gross' => $grossProfitCents,
            'expense_total' => $operatingExpenseCents,
            'net' => $grossProfitCents - $operatingExpenseCents,
        ];
    }

    private function balanceSheet(array $balances, int $currentProfitCents): array
    {
        $assets = array_values(array_filter($balances, fn ($account) => $account['type'] === 'asset'));
        $liabilities = array_values(array_filter($balances, fn ($account) => $account['type'] === 'liability'));
        $equity = array_values(array_filter($balances, fn ($account) => $account['type'] === 'equity'));

        return [
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equity' => $equity,
            'asset_total' => array_sum(array_column($assets, 'balance')),
            'liability_total' => array_sum(array_column($liabilities, 'balance')),
            'equity_total' => array_sum(array_column($equity, 'balance')) + $currentProfitCents,
            'current_profit' => $currentProfitCents,
        ];
    }
}
