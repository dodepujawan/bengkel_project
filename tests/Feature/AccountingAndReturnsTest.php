<?php

namespace Tests\Feature;

use App\Models\Purchase;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\Sale;
use App\Models\SparePart;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AccountingAndReturnsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_accounting_navigation_keeps_the_same_links_on_the_main_and_coa_pages(): void
    {
        $this->get(route('inventory.index'))
            ->assertOk()
            ->assertSee('Master COA')
            ->assertSee('Saldo awal kas')
            ->assertSee('Saldo awal barang')
            ->assertSee('Koreksi saldo awal barang')
            ->assertSee('Laporan keuangan')
            ->assertSee(route('accounting.reports'));

        $this->get(route('accounting.index'))
            ->assertOk()
            ->assertSee('Master COA')
            ->assertSee('Saldo awal kas')
            ->assertSee('Saldo awal barang')
            ->assertSee('Koreksi saldo awal barang')
            ->assertSee('Laporan keuangan')
            ->assertSee(route('accounting.reports'));
    }

    public function test_opening_stock_and_correction_navigation_is_grouped_under_transactions(): void
    {
        $mainSidebar = $this->get(route('inventory.index'))->assertOk()->getContent();
        $this->assertMatchesRegularExpression(
            '/id="menu-transaksi"[^>]*>.*Saldo awal barang.*Koreksi saldo awal barang.*id="menu-akuntansi"/s',
            $mainSidebar,
        );

        $accountingSidebar = $this->get(route('accounting.opening-stock'))->assertOk()->getContent();
        $this->assertMatchesRegularExpression(
            '/id="accounting-menu-transaksi"[^>]*>.*Saldo awal barang.*Koreksi saldo awal barang.*id="accounting-menu-akuntansi"/s',
            $accountingSidebar,
        );
        $this->assertStringContainsString('aria-expanded="true" aria-controls="accounting-menu-transaksi"', $accountingSidebar);
        $this->assertStringContainsString('aria-expanded="false" aria-controls="accounting-menu-akuntansi"', $accountingSidebar);
    }

    public function test_system_detail_account_can_change_parent_when_it_has_no_journal_lines(): void
    {
        $account = ChartOfAccount::query()
            ->where('is_system', true)
            ->where('is_group', false)
            ->firstOrFail();
        $newParent = ChartOfAccount::query()->create([
            'code' => '99990000',
            'name' => 'Induk percobaan',
            'type' => $account->type,
            'normal_balance' => $account->normal_balance,
            'is_system' => false,
            'is_active' => true,
            'is_group' => true,
            'parent_id' => null,
        ]);

        $this->put(route('accounting.accounts.update', $account), [
            'name' => $account->name,
            'normal_balance' => $account->normal_balance,
            'parent_id' => $newParent->id,
        ])->assertRedirect(route('accounting.index'));

        $this->assertSame($newParent->id, $account->fresh()->parent_id);
    }

    public function test_opening_balances_fifo_costing_and_financial_reports_balance(): void
    {
        $part = $this->makePart(stock: 2, price: 30000);
        $this->get(route('accounting.setup'))->assertOk()->assertSee('Saldo awal kas dan saldo umum');
        $this->initializeAccounting([$part->id => 10000], cash: 100000);

        $supplier = Supplier::create(['name' => 'Supplier FIFO']);
        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'tax_mode' => 'non_ppn',
            'items' => [[
                'spare_part_id' => $part->id,
                'quantity' => 2,
                'unit_cost' => 15000,
                'discount_percent' => 0,
            ]],
        ])->assertOk();
        $purchase = Purchase::query()->firstOrFail();
        $this->postJson(route('purchases.post', $purchase), [
            'payment_method' => 'credit',
            'paid' => 0,
        ])->assertOk();

        $this->postJson(route('sales.drafts.store'), [
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 3, 'discount_percent' => 0]],
        ])->assertOk();
        $sale = Sale::query()->firstOrFail();
        $this->postJson(route('sales.finish', $sale), [
            'payment_method' => 'cash',
            'paid' => 90000,
        ])->assertOk();

        $this->assertSame('35000.00', $sale->items()->firstOrFail()->cost_total);
        $this->assertSame(1, $part->fresh()->stock);

        $this->get(route('accounting.profit-loss', ['from' => now()->toDateString(), 'to' => now()->toDateString()]))
            ->assertOk()
            ->assertSee('Laporan Laba Rugi')
            ->assertSee('Rp 55.000')
            ->assertDontSee('Total aset')
            ->assertViewHas('profitAndLoss', fn (array $report) => $report['gross'] === 5500000);

        $this->get(route('accounting.balance-sheet', ['as_of' => now()->toDateString()]))
            ->assertOk()
            ->assertSee('Posisi keuangan')
            ->assertSee('Total aset')
            ->assertViewHas('balanceSheet', fn (array $balance) => $balance['asset_total'] === $balance['liability_total'] + $balance['equity_total']);

        $this->get(route('accounting.ledger', [
            'account_id' => ChartOfAccount::query()->where('code', '51000000')->value('id'),
            'from' => now()->toDateString(),
            'to' => now()->toDateString(),
        ]))
            ->assertOk()
            ->assertSee('Buku besar')
            ->assertSee('id="coa-dialog"', false)
            ->assertSee('id="coa-search"', false)
            ->assertSee('id="account-id" type="hidden" name="account_id"', false)
            ->assertSee('HPP Penjualan Barang (FIFO)')
            ->assertSee('HPP penjualan')
            ->assertViewHas('closingBalance', fn (int $balance) => $balance === 3500000);

        $this->get(route('accounting.trial-balance', [
            'from' => now()->toDateString(),
            'to' => now()->toDateString(),
        ]))
            ->assertOk()
            ->assertSee('Neraca saldo')
            ->assertViewHas('totals', fn (array $totals) => $totals['opening_debit'] === $totals['opening_credit']
                && $totals['period_debit'] === $totals['period_credit']
                && $totals['closing_debit'] === $totals['closing_credit']);

        $imbalanced = DB::table('journal_entries')
            ->join('journal_lines', 'journal_lines.journal_entry_id', '=', 'journal_entries.id')
            ->select('journal_entries.id')
            ->groupBy('journal_entries.id')
            ->havingRaw('SUM(journal_lines.debit) <> SUM(journal_lines.credit)')
            ->exists();
        $this->assertFalse($imbalanced);
    }

    public function test_accounting_reports_open_before_initial_balances_are_configured(): void
    {
        $this->get(route('accounting.reports'))
            ->assertRedirect(route('accounting.profit-loss'));

        $this->get(route('accounting.profit-loss'))
            ->assertOk()
            ->assertSee('Laporan Laba Rugi')
            ->assertSee('Akuntansi belum diinisialisasi');

        $this->get(route('accounting.balance-sheet'))
            ->assertOk()
            ->assertSee('Posisi keuangan')
            ->assertSee('Akuntansi belum diinisialisasi');

        $this->get(route('accounting.ledger'))
            ->assertOk()
            ->assertSee('Akuntansi belum diinisialisasi')
            ->assertSee('Buku besar');

        $this->get(route('accounting.trial-balance'))
            ->assertOk()
            ->assertSee('Akuntansi belum diinisialisasi')
            ->assertSee('Neraca saldo');
    }

    public function test_sales_and_purchase_returns_reverse_stock_receivable_payable_and_cogs(): void
    {
        $part = $this->makePart(stock: 2, price: 30000);
        $this->initializeAccounting([$part->id => 10000], cash: 100000);
        $supplier = Supplier::create(['name' => 'Supplier Retur']);

        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'tax_mode' => 'exclude',
            'items' => [['spare_part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 15000, 'discount_percent' => 0]],
        ])->assertOk();
        $purchase = Purchase::query()->firstOrFail();
        $this->postJson(route('purchases.post', $purchase), ['payment_method' => 'credit', 'paid' => 0])->assertOk();

        $this->postJson(route('sales.drafts.store'), [
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 3, 'discount_percent' => 0]],
        ])->assertOk();
        $sale = Sale::query()->firstOrFail();
        $this->postJson(route('sales.finish', $sale), ['payment_method' => 'cash', 'paid' => 90000])->assertOk();

        $saleItem = $sale->items()->firstOrFail();
        $this->get(route('sales.returns.create', $sale))->assertOk()->assertSee('Retur penjualan');
        $this->post(route('sales.returns.store', $sale), [
            'return_date' => now()->toDateString(),
            'settlement_method' => 'cash',
            'items' => [['sale_item_id' => $saleItem->id, 'quantity' => 1]],
        ])->assertRedirect(route('sales.show', $sale));
        $this->assertSame(2, $part->fresh()->stock);
        $this->assertDatabaseHas('sales_return_items', ['sale_item_id' => $saleItem->id, 'cost_total' => '10000.00']);

        $purchaseItem = $purchase->items()->firstOrFail();
        $this->get(route('purchases.returns.create', $purchase))->assertOk()->assertSee('Retur pembelian');
        $this->post(route('purchases.returns.store', $purchase), [
            'return_date' => now()->toDateString(),
            'settlement_method' => 'supplier_credit',
            'items' => [['purchase_item_id' => $purchaseItem->id, 'quantity' => 1]],
        ])->assertRedirect(route('purchases.show', $purchase));
        $this->assertSame(1, $part->fresh()->stock);
        $this->assertSame('16650.00', $purchase->fresh()->remaining);
        $this->assertDatabaseHas('purchase_returns', [
            'purchase_id' => $purchase->id,
            'subtotal' => '15000.00',
            'tax_amount' => '1650.00',
            'total' => '16650.00',
        ]);
        $this->get(route('debts.index'))
            ->assertOk()
            ->assertSee('Supplier Retur')
            ->assertSee('16.650');
        $this->get(route('debts.suppliers.show', ['supplier' => $supplier->id]))
            ->assertOk()
            ->assertSee($purchase->number)
            ->assertSee('16.650');
        $this->get(route('accounting.profit-loss', ['from' => now()->toDateString(), 'to' => now()->toDateString()]))
            ->assertOk()
            ->assertSee('Rp 35.000');

        $this->post(route('sales.returns.store', $sale), [
            'return_date' => now()->toDateString(),
            'settlement_method' => 'cash',
            'items' => [['sale_item_id' => $saleItem->id, 'quantity' => 3]],
        ])->assertSessionHasErrors('items');
    }

    public function test_operating_expense_is_recorded_in_the_chart_and_income_statement(): void
    {
        $this->initializeAccounting([], cash: 100000);
        $account = ChartOfAccount::query()->where('code', '61000000')->firstOrFail();

        $this->post(route('accounting.expenses.store'), [
            'expense_date' => now()->toDateString(),
            'account_id' => $account->id,
            'description' => 'Biaya listrik bengkel',
            'amount' => 25000,
            'payment_account' => '11000000',
        ])->assertRedirect(route('accounting.expenses'));

        $this->get(route('accounting.profit-loss', ['from' => now()->toDateString(), 'to' => now()->toDateString()]))
            ->assertOk()
            ->assertSee('Laporan Laba Rugi')
            ->assertSee('61000000 · Biaya operasional')
            ->assertSee('Rp -25.000')
            ->assertViewHas('profitAndLoss', fn (array $report) => $report['expense_total'] === 2500000);
    }

    public function test_adjusting_journal_entry_can_be_recorded(): void
    {
        $this->initializeAccounting([], cash: 100000);

        $expenseAccount = ChartOfAccount::query()->where('code', '61000000')->firstOrFail();
        $cashAccount = ChartOfAccount::query()->where('code', '11000000')->firstOrFail();

        $this->get(route('accounting.adjustments'))
            ->assertOk()
            ->assertSee('Jurnal penyesuaian');

        $this->post(route('accounting.adjustments.store'), [
            'entry_date' => now()->toDateString(),
            'description' => 'Penyesuaian biaya dibayar dimuka',
            'lines' => [
                ['account_id' => $expenseAccount->id, 'debit' => 50000, 'credit' => 0],
                ['account_id' => $cashAccount->id, 'debit' => 0, 'credit' => 50000],
            ],
        ])->assertRedirect(route('accounting.adjustments'));

        $entry = JournalEntry::where('source_type', 'adjustment')->firstOrFail();
        $this->assertSame('Penyesuaian biaya dibayar dimuka', $entry->description);
        $this->assertStringStartsWith('ADJ-', $entry->reference);
        $this->assertSame(2, $entry->lines()->count());

        $this->post(route('accounting.adjustments.store'), [
            'entry_date' => now()->toDateString(),
            'description' => 'Jurnal tidak seimbang',
            'lines' => [
                ['account_id' => $expenseAccount->id, 'debit' => 50000, 'credit' => 0],
                ['account_id' => $cashAccount->id, 'debit' => 0, 'credit' => 30000],
            ],
        ])->assertSessionHasErrors('accounting');

        $this->assertSame(1, JournalEntry::where('source_type', 'adjustment')->count());
    }

    public function test_chart_of_accounts_supports_parent_groups_and_account_edits(): void
    {
        $this->post(route('accounting.accounts.store'), [
            'kind' => 'group',
            'code' => '1600',
            'name' => 'Kode tidak valid',
            'type' => 'asset',
        ])->assertSessionHasErrors('code');

        $this->post(route('accounting.accounts.store'), [
            'kind' => 'group',
            'code' => '15000000',
            'name' => 'Aset lainnya',
            'type' => 'asset',
        ])->assertSessionHasErrors('normal_balance');

        $this->get(route('accounting.index'))
            ->assertOk()
            ->assertSee('Bagan akun (COA)')
            ->assertSee('data-expand-all', false)
            ->assertSee('data-collapse-all', false)
            ->assertSee('class="tree-toggle"', false)
            ->assertSee('aria-expanded="true"', false)
            ->assertSee('id="account-children-', false)
            ->assertSee('Tambah COA')
            ->assertSee('id="coaDialog"', false)
            ->assertSee('id="editCoaDialog"', false)
            ->assertSee('id="coa-normal-balance"', false)
            ->assertSee('id="edit-coa-normal-balance"', false)
            ->assertSee('Persediaan')
            ->assertSee('Customer')
            ->assertSee('Pembelian')
            ->assertSee('Hutang')
            ->assertSee('Piutang')
            ->assertSee('Laporan hutang')
            ->assertSee('Laba rugi')
            ->assertSee('Neraca')
            ->assertSee('Buku besar')
            ->assertSee('Neraca saldo')
            ->assertSee('Laporan keuangan')
            ->assertSee('aria-expanded="true" aria-controls="accounting-menu-akuntansi"', false)
            ->assertSee('aria-expanded="false" aria-controls="accounting-menu-laporan"', false)
            ->assertSee('data-edit-account-id=', false)
            ->assertSee('name="parent_id"', false)
            ->assertSee('name="normal_balance"', false)
            ->assertDontSee('<details class="edit"', false)
            ->assertDontSee('Tambah akun induk</h2>')
            ->assertSee('PPN Keluaran')
            ->assertSee('Utang Komisi / Jasa Mekanik')
            ->assertSee('HPP Penjualan Barang (FIFO)')
            ->assertSee('Beban Jasa / Komisi Mekanik')
            ->assertSee('Laba Ditahan')
            ->assertSee('Ekuitas Saldo Awal')
            ->assertSee('Akun induk')
            ->assertSee('Kas');

        $this->assertSame(
            ChartOfAccount::query()->where('code', '20000000')->value('id'),
            ChartOfAccount::query()->where('code', '22000000')->value('parent_id'),
        );
        $this->assertSame(
            ChartOfAccount::query()->where('code', '50000000')->value('id'),
            ChartOfAccount::query()->where('code', '51100000')->value('parent_id'),
        );
        $this->assertSame(
            0,
            ChartOfAccount::query()->get()->filter(fn (ChartOfAccount $account) => ! preg_match('/^[0-9]{8}$/', $account->code))->count(),
        );
        $systemAccount = ChartOfAccount::query()->where('is_system', true)->where('is_group', false)->firstOrFail();
        $changedNormalBalance = $systemAccount->normal_balance === 'debit' ? 'credit' : 'debit';
        $this->put(route('accounting.accounts.update', $systemAccount), [
            'name' => $systemAccount->name,
            'normal_balance' => $changedNormalBalance,
        ])->assertRedirect(route('accounting.index'));
        $this->assertSame($changedNormalBalance, $systemAccount->fresh()->normal_balance);

        $this->post(route('accounting.accounts.store'), [
            'kind' => 'group',
            'code' => '15000000',
            'name' => 'Aset lainnya',
            'type' => 'asset',
            'normal_balance' => 'debit',
        ])->assertRedirect(route('accounting.index'));

        $group = ChartOfAccount::query()->where('code', '15000000')->firstOrFail();
        $this->post(route('accounting.accounts.store'), [
            'kind' => 'group',
            'code' => '16000000',
            'name' => 'Aset investasi',
            'type' => 'asset',
            'normal_balance' => 'debit',
        ])->assertRedirect(route('accounting.index'));
        $parentGroup = ChartOfAccount::query()->where('code', '16000000')->firstOrFail();
        $this->post(route('accounting.accounts.store'), [
            'kind' => 'account',
            'code' => '15100000',
            'name' => 'Deposito',
            'parent_id' => $group->id,
            'normal_balance' => 'credit',
        ])->assertRedirect(route('accounting.index'));

        $account = ChartOfAccount::query()->where('code', '15100000')->firstOrFail();
        $this->assertSame('credit', $account->normal_balance);
        $this->put(route('accounting.accounts.update', $account), [
            'code' => '15110000',
            'name' => 'Deposito berjangka',
            'parent_id' => $parentGroup->id,
            'normal_balance' => 'debit',
        ])->assertRedirect(route('accounting.index'))
            ->assertSessionHas('updatedAccountId', $account->id);

        $this->assertDatabaseHas('chart_of_accounts', [
            'id' => $account->id,
            'code' => '15110000',
            'name' => 'Deposito berjangka',
            'parent_id' => $parentGroup->id,
            'normal_balance' => 'debit',
            'is_group' => false,
        ]);
        $this->get(route('accounting.index'))
            ->assertOk()
            ->assertSee('Aset lainnya')
            ->assertSee('Deposito berjangka')
            ->assertSee('class="account-row child-row updated-account" id="account-row-'.$account->id.'"', false);
    }

    public function test_include_vat_purchase_and_full_return_reverse_the_same_dpp_and_tax(): void
    {
        $this->initializeAccounting([], cash: 0);
        $supplier = Supplier::create(['name' => 'Supplier Include']);
        $part = $this->makePart(stock: 0);

        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'tax_mode' => 'include',
            'items' => [['spare_part_id' => $part->id, 'quantity' => 1, 'unit_cost' => 111, 'discount_percent' => 0]],
        ])->assertOk();
        $purchase = Purchase::query()->firstOrFail();
        $this->assertSame('100.00', $purchase->subtotal);
        $this->assertSame('11.00', $purchase->tax_amount);

        $this->postJson(route('purchases.post', $purchase), ['payment_method' => 'credit', 'paid' => 0])->assertOk();
        $this->post(route('purchases.returns.store', $purchase), [
            'return_date' => now()->toDateString(),
            'settlement_method' => 'supplier_credit',
            'items' => [['purchase_item_id' => $purchase->items()->firstOrFail()->id, 'quantity' => 1]],
        ])->assertRedirect(route('purchases.show', $purchase));

        $this->assertSame('0.00', $purchase->fresh()->remaining);
        $this->assertDatabaseHas('purchase_returns', [
            'purchase_id' => $purchase->id,
            'subtotal' => '100.00',
            'tax_amount' => '11.00',
            'total' => '111.00',
        ]);
    }

    private function initializeAccounting(array $stockCosts, int $cash): void
    {
        $this->post(route('accounting.opening.store'), [
            'start_date' => now()->toDateString(),
            'cash' => $cash,
            'bank' => 0,
            'receivables' => 0,
            'payables' => 0,
            'stock_costs' => $stockCosts,
        ])->assertRedirect(route('accounting.index'));
    }

    public function test_return_menu_pages_are_listed_in_sidebar(): void
    {
        $this->get(route('inventory.index'))
            ->assertOk()
            ->assertSee('Retur jual')
            ->assertSee('Retur beli')
            ->assertSee(route('returns.sales.index'))
            ->assertSee(route('returns.purchases.index'));

        $this->get(route('returns.sales.index'))
            ->assertOk()
            ->assertSee('Pilih nota penjualan');

        $this->get(route('returns.purchases.index'))
            ->assertOk()
            ->assertSee('Pilih invoice pembelian');
    }

    private function makePart(int $stock, int $price = 50000): SparePart
    {
        return SparePart::create([
            'sku' => 'TEST-'.uniqid(),
            'name' => 'Barang FIFO',
            'unit' => 'pcs',
            'stock' => $stock,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => $price,
        ]);
    }
}
