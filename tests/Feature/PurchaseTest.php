<?php

namespace Tests\Feature;

use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\PayableReceipt;
use App\Models\JournalEntry;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function initializeAccounting(array $stockCosts = []): void
    {
        $this->post(route('accounting.opening.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 0,
            'bank' => 0,
            'receivables' => 0,
            'payables' => 0,
            'stock_costs' => $stockCosts,
        ])->assertRedirect(route('accounting.index'));
    }

    public function test_purchase_draft_can_be_posted_with_supplier_credit_and_stock_is_received(): void
    {
        $supplier = Supplier::create(['name' => 'Sumber Rejeki', 'phone' => '08123456789']);
        $part = SparePart::create([
            'sku' => 'OIL-001',
            'name' => 'Oli mesin',
            'unit' => 'botol',
            'stock' => 4,
            'minimum_stock' => 1,
            'purchase_price' => 40000,
            'selling_price' => 55000,
            'supplier_id' => $supplier->id,
        ]);
        $this->initializeAccounting([$part->id => 40000]);

        $createPage = $this->get(route('purchases.create'))
            ->assertOk()
            ->assertSee('Supplier & faktur pembelian')
            ->assertSee('Cari / pilih barang')
            ->assertSee('partSearchDialog')
            ->assertSee('DISKON')
            ->assertSee('Exclude PPN')
            ->assertSee('Include PPN')
            ->assertSee('Non PPN exclude')
            ->assertSee('PPN 11%')
            ->assertSee('id="paymentMethod"', false)
            ->assertSee("const paymentForm = document.getElementById('paymentForm');", false)
            ->assertSee('subtotalCell.textContent = `Rp ${money(lineTotalCents(line) / 100)}`;', false)
            ->assertDontSee('subtotal.textContent', false)
            ->assertSee('value="cash"', false)
            ->assertSee('value="transfer"', false)
            ->assertSee('value="credit"', false)
            ->assertSee("icon.className = 'nav-icon'", false)
            ->assertSee('id="saveDraft"', false)
            ->assertDontSee('value="qris"', false);
        $createPage->assertSee('"spare_part_id":""', false);

        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'supplier_invoice_number' => 'INV-SUP-101',
            'items' => [
                ['spare_part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 40000, 'discount_percent' => 10],
            ],
        ])->assertOk()->assertJsonStructure(['id', 'number']);

        $purchase = Purchase::with('items')->firstOrFail();
        $this->assertSame('PB'.now()->format('y').'0000001', $purchase->number);
        $this->assertSame('draft', $purchase->status);
        $this->assertSame('72000.00', $purchase->subtotal);
        $this->assertSame('7920.00', $purchase->tax_amount);
        $this->assertSame('79920.00', $purchase->total);
        $this->assertSame('10.00', $purchase->items[0]->discount_percent);
        $this->assertSame('8000.00', $purchase->items[0]->discount_amount);
        $this->assertSame(4, $part->fresh()->stock);
        $this->assertSame(0, StockMovement::count());
        $purchaseList = $this->get(route('purchases.index'))
            ->assertOk()
            ->assertSee($purchase->number)
            ->assertSee('Edit')
            ->assertSee('Posting')
            ->assertSee('Delete');
        $this->assertSame(1, substr_count($purchaseList->getContent(), 'href="'.route('purchases.create').'"'));

        $this->postJson(route('purchases.post', $purchase), [
            'payment_method' => 'credit',
            'paid' => 20000,
        ])->assertOk()->assertJsonPath('redirect', route('purchases.show', $purchase));

        $purchase->refresh();
        $this->assertSame('posted', $purchase->status);
        $this->assertSame('20000.00', $purchase->paid);
        $this->assertSame('59920.00', $purchase->remaining);
        $this->assertSame(6, $part->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'spare_part_id' => $part->id,
            'type' => 'masuk',
            'quantity' => 2,
            'stock_before' => 4,
            'stock_after' => 6,
            'reference' => $purchase->number,
        ]);
        $this->get(route('purchases.index'))
            ->assertOk()
            ->assertDontSee('Buku Utang Supplier')
            ->assertSee($purchase->number)
            ->assertSee('Sumber Rejeki');
        $this->get(route('debts.index'))
            ->assertOk()
            ->assertSee('Data Hutang')
            ->assertSee('Sumber Rejeki')
            ->assertSee('59.920');
        $this->get(route('debts.receipts.index'))
            ->assertOk()
            ->assertSee('Pembayaran Hutang')
            ->assertSee('Tambah transaksi pembayaran');
        $this->get(route('debts.create', ['supplier_id' => $supplier->id]))
            ->assertOk()
            ->assertSee('Faktur bersaldo')
            ->assertSee($purchase->number)
            ->assertSee('name="allocations['.$purchase->id.']"', false);
        $this->get(route('purchases.show', $purchase))
            ->assertOk()
            ->assertSee('INV-SUP-101')
            ->assertSee('Sisa utang supplier')
            ->assertSee('Diskon item')
            ->assertSee('8.000')
            ->assertSee('PPN (11%)')
            ->assertSee('7.920');
        $this->from(route('suppliers.index'))
            ->delete(route('suppliers.destroy', $supplier))
            ->assertRedirect(route('suppliers.index'))
            ->assertSessionHasErrors('supplier');
        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id]);

        $this->post(route('debts.payments.store', $purchase), [
            'method' => 'transfer',
            'amount' => 59920,
            'notes' => 'Pelunasan',
        ])->assertRedirect(route('debts.index', ['supplier_id' => $supplier->id]));
        $this->assertSame('79920.00', $purchase->fresh()->paid);
        $this->assertSame('0.00', $purchase->fresh()->remaining);
        $this->assertCount(2, $purchase->payments);
        $this->get(route('debts.index'))
            ->assertOk()
            ->assertSee('Sumber Rejeki')
            ->assertSee('0');
    }

    public function test_payable_receipt_draft_post_edit_delete_and_period_card(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier Kartu Hutang', 'phone' => '0811112222']);
        $part = SparePart::create([
            'sku' => 'PAYABLE-001',
            'name' => 'Barang hutang',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);

        try {
            Carbon::setTestNow('2026-10-01 09:00:00');
            $this->initializeAccounting();
            $createPostedPurchase = function (int $quantity, string $date) use ($supplier, $part): Purchase {
                Carbon::setTestNow($date);
                $this->postJson(route('purchases.drafts.store'), [
                    'supplier_id' => $supplier->id,
                    'items' => [[
                        'spare_part_id' => $part->id,
                        'quantity' => $quantity,
                        'unit_cost' => 10000,
                        'discount_percent' => 0,
                    ]],
                ])->assertOk();
                $purchase = Purchase::query()->latest('id')->firstOrFail();
                $this->postJson(route('purchases.post', $purchase), [
                    'payment_method' => 'credit',
                    'paid' => 0,
                ])->assertOk();

                return $purchase->fresh();
            };

            $openingPurchase = $createPostedPurchase(1, '2026-10-25 10:00:00');
            $periodPurchase = $createPostedPurchase(2, '2026-11-05 10:00:00');
            PurchaseReturn::create([
                'number' => 'RT-HUT-001',
                'purchase_id' => $periodPurchase->id,
                'return_date' => '2026-11-08',
                'settlement_method' => 'supplier_credit',
                'subtotal' => 1801.80,
                'tax_amount' => 198.20,
                'total' => 2000,
                'user_id' => auth()->id(),
            ]);

            Carbon::setTestNow('2026-11-10 10:00:00');
            $this->post(route('debts.receipts.store'), [
                'supplier_id' => $supplier->id,
                'allocations' => [$openingPurchase->id => 3000, $periodPurchase->id => 5000],
                'method' => 'transfer',
                'bank_account_code' => '11100000',
                'paid_at' => '2026-11-10',
                'notes' => 'Pembayaran supplier',
                'intent' => 'draft',
            ])->assertRedirect();
            $receipt = PayableReceipt::query()->firstOrFail();
            $this->assertSame('BH260000001', $receipt->number);
            $this->assertSame('draft', $receipt->status);
            $this->assertSame(2, $receipt->items()->count());
            $this->assertSame('0.00', $openingPurchase->fresh()->paid);
            $this->assertSame('0.00', $periodPurchase->fresh()->paid);
            $this->assertDatabaseMissing('journal_entries', [
                'source_type' => 'payable_receipt',
                'source_id' => $receipt->id,
            ]);
            $this->get(route('debts.receipts.index'))
                ->assertOk()
                ->assertSee($receipt->number)
                ->assertSee($supplier->name)
                ->assertSee(route('debts.edit', $receipt));
            $this->get(route('debts.edit', $receipt))
                ->assertOk()
                ->assertSee('Posting Bukti Hutang')
                ->assertSee('value="3.000"', false)
                ->assertSee('value="5.000"', false);

            $this->put(route('debts.receipts.update', $receipt), [
                'number' => $receipt->number,
                'allocations' => [$openingPurchase->id => 3000, $periodPurchase->id => 5000],
                'method' => 'transfer',
                'bank_account_code' => '11100000',
                'paid_at' => '2026-11-10',
                'intent' => 'post',
            ])->assertRedirect(route('debts.edit', $receipt));

            $receipt->refresh();
            $this->assertSame('posted', $receipt->status);
            $this->assertSame('8000.00', $receipt->total);
            $this->assertSame('3000.00', $openingPurchase->fresh()->paid);
            $this->assertSame('5000.00', $periodPurchase->fresh()->paid);
            $this->assertDatabaseHas('journal_entries', [
                'source_type' => 'payable_receipt',
                'source_id' => $receipt->id,
                'reference' => $receipt->number,
            ]);

            Carbon::setTestNow('2026-11-11 10:00:00');
            $this->put(route('debts.receipts.update', $receipt), [
                'number' => $receipt->number,
                'allocations' => [$openingPurchase->id => 2000, $periodPurchase->id => 5000],
                'method' => 'cash',
                'paid_at' => '2026-11-11',
                'intent' => 'post',
            ])->assertRedirect(route('debts.edit', $receipt));
            $this->assertSame('7000.00', $receipt->fresh()->total);
            $this->assertSame('2000.00', $openingPurchase->fresh()->paid);
            $this->assertSame(1, JournalEntry::query()
                ->where('source_type', 'payable_receipt')
                ->where('source_id', $receipt->id)
                ->count());

            $period = ['start_date' => '2026-11-01', 'end_date' => '2026-11-30'];
            $this->get(route('debts.index', $period))
                ->assertOk()
                ->assertSee('Supplier Kartu Hutang')
                ->assertSee('11.100')
                ->assertSee('22.200')
                ->assertSee('7.000')
                ->assertSee('2.000')
                ->assertSee('24.300');
            $this->get(route('debts.suppliers.show', ['supplier' => $supplier->id, ...$period]))
                ->assertOk()
                ->assertSee('Cetak Kartu Hutang')
                ->assertSee('SALDO AWAL')
                ->assertSee($periodPurchase->number)
                ->assertSee($receipt->number)
                ->assertSee('RT-HUT-001')
                ->assertSee('24.300');

            $this->delete(route('debts.receipts.destroy', $receipt))
                ->assertRedirect(route('debts.receipts.index'));
            $this->assertSame('0.00', $openingPurchase->fresh()->paid);
            $this->assertSame('0.00', $periodPurchase->fresh()->paid);
            $this->assertDatabaseMissing('journal_entries', [
                'source_type' => 'payable_receipt',
                'source_id' => $receipt->id,
            ]);
            $this->assertDatabaseMissing('payable_receipts', ['id' => $receipt->id]);
            $this->assertSame(0, $receipt->payments()->count());

            Carbon::setTestNow('2026-11-12 10:00:00');
            $this->post(route('debts.receipts.store'), [
                'supplier_id' => $supplier->id,
                'allocations' => [$periodPurchase->id => 1000],
                'method' => 'cash',
                'paid_at' => '2026-11-12',
                'intent' => 'draft',
            ])->assertRedirect();
            $draftReceipt = PayableReceipt::query()->latest('id')->firstOrFail();
            $this->assertSame('draft', $draftReceipt->status);
            $this->delete(route('debts.receipts.destroy', $draftReceipt))
                ->assertRedirect(route('debts.receipts.index'));
            $this->assertDatabaseMissing('payable_receipts', ['id' => $draftReceipt->id]);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_purchase_tax_modes_calculate_exclusive_inclusive_and_non_vat_totals(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier Pajak']);
        $part = SparePart::create([
            'sku' => 'TAX-001',
            'name' => 'Barang pajak',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 1,
            'purchase_price' => 100,
            'selling_price' => 150,
        ]);

        foreach ([
            ['mode' => 'exclude', 'unit_cost' => 100, 'subtotal' => '100.00', 'tax' => '11.00', 'total' => '111.00'],
            ['mode' => 'include', 'unit_cost' => 111, 'subtotal' => '100.00', 'tax' => '11.00', 'total' => '111.00'],
            ['mode' => 'non_ppn', 'unit_cost' => 100, 'subtotal' => '100.00', 'tax' => '0.00', 'total' => '100.00'],
        ] as $scenario) {
            $this->postJson(route('purchases.drafts.store'), [
                'supplier_id' => $supplier->id,
                'tax_mode' => $scenario['mode'],
                'items' => [[
                    'spare_part_id' => $part->id,
                    'quantity' => 1,
                    'unit_cost' => $scenario['unit_cost'],
                    'discount_percent' => 0,
                ]],
            ])->assertOk();

            $purchase = Purchase::query()->latest('id')->firstOrFail();
            $this->assertSame($scenario['mode'], $purchase->tax_mode);
            $this->assertSame('11.00', $purchase->tax_rate);
            $this->assertSame($scenario['subtotal'], $purchase->subtotal);
            $this->assertSame($scenario['tax'], $purchase->tax_amount);
            $this->assertSame($scenario['total'], $purchase->total);
        }
    }

    public function test_purchase_cannot_be_posted_with_insufficient_cash_and_does_not_change_stock(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier A']);
        $part = SparePart::create([
            'sku' => 'FLT-001',
            'name' => 'Filter oli',
            'unit' => 'pcs',
            'stock' => 3,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);
        $this->initializeAccounting([$part->id => 10000]);
        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'items' => [['spare_part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 10000, 'discount_percent' => 0]],
        ])->assertOk();
        $purchase = Purchase::firstOrFail();

        $this->postJson(route('purchases.post', $purchase), [
            'payment_method' => 'cash',
            'paid' => 1000,
        ])->assertUnprocessable()->assertJsonValidationErrors('paid');

        $this->assertSame('draft', $purchase->fresh()->status);
        $this->assertSame(3, $part->fresh()->stock);
        $this->assertSame(0, StockMovement::count());
    }

    public function test_cash_and_transfer_purchases_post_with_their_expected_payment_amounts(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier Pembayaran']);
        $part = SparePart::create([
            'sku' => 'BRK-001',
            'name' => 'Kampas rem',
            'unit' => 'set',
            'stock' => 0,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);
        $this->initializeAccounting();

        foreach ([
            ['method' => 'cash', 'paid' => 12000, 'change' => '900.00'],
            ['method' => 'transfer', 'paid' => 11100, 'change' => '0.00'],
        ] as $payment) {
            $this->postJson(route('purchases.drafts.store'), [
                'supplier_id' => $supplier->id,
                'items' => [['spare_part_id' => $part->id, 'quantity' => 1, 'unit_cost' => 10000, 'discount_percent' => 0]],
            ])->assertOk();

            $purchase = Purchase::query()->latest('id')->firstOrFail();
            $this->postJson(route('purchases.post', $purchase), [
                'payment_method' => $payment['method'],
                'paid' => $payment['paid'],
            ])->assertOk();

            $this->assertSame('posted', $purchase->fresh()->status);
            $this->assertSame($payment['change'], $purchase->fresh()->change);
        }

        $this->assertSame(2, $part->fresh()->stock);
        $this->assertDatabaseCount('purchase_payments', 2);
        $this->get(route('debts.index'))
            ->assertSee('Data Hutang')
            ->assertSee('Rekap hutang supplier')
            ->assertSee('Supplier Pembayaran')
            ->assertSee('22.200');
    }

    public function test_purchase_draft_rejects_line_totals_above_decimal_capacity(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier B']);
        $part = SparePart::create([
            'sku' => 'BAT-001',
            'name' => 'Aki',
            'unit' => 'pcs',
            'stock' => 1,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);

        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'items' => [['spare_part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 999999999999.99, 'discount_percent' => 0]],
        ])->assertUnprocessable()->assertJsonValidationErrors('items');

        $this->assertDatabaseCount('purchases', 0);

        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'items' => [['spare_part_id' => $part->id, 'quantity' => 1, 'unit_cost' => 10000, 'discount_percent' => 100.01]],
        ])->assertUnprocessable()->assertJsonValidationErrors('items.0.discount_percent');
        $this->assertDatabaseCount('purchases', 0);
    }

    public function test_purchase_numbers_increment_and_reset_each_year(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier Nomor']);
        $part = SparePart::create([
            'sku' => 'NUM-001',
            'name' => 'Barang nomor',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);

        try {
            foreach ([
                ['date' => '2026-12-31 23:59:59', 'number' => 'PB260000001'],
                ['date' => '2027-01-01 00:00:00', 'number' => 'PB270000001'],
                ['date' => '2027-01-01 00:01:00', 'number' => 'PB270000002'],
            ] as $sequence) {
                Carbon::setTestNow($sequence['date']);
                $this->postJson(route('purchases.drafts.store'), [
                    'supplier_id' => $supplier->id,
                    'items' => [['spare_part_id' => $part->id, 'quantity' => 1, 'unit_cost' => 10000, 'discount_percent' => 0]],
                ])->assertOk();
                $this->assertSame($sequence['number'], Purchase::query()->latest('id')->value('number'));
            }
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_purchase_page_does_not_embed_all_parts_and_edit_draft_keeps_selected_parts(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier Katalog']);
        $selectedPart = SparePart::create([
            'sku' => 'PURCHASE-SELECTED',
            'name' => 'Barang pilihan draft',
            'unit' => 'pcs',
            'stock' => 2,
            'purchase_price' => 12000,
            'selling_price' => 18000,
        ]);
        SparePart::create([
            'sku' => 'PURCHASE-NOT-LOADED',
            'name' => 'Barang lain tidak dimuat',
            'unit' => 'pcs',
            'stock' => 1,
            'purchase_price' => 15000,
            'selling_price' => 20000,
        ]);

        $this->get(route('purchases.create'))
            ->assertOk()
            ->assertSee('partSearchMore')
            ->assertDontSee('PURCHASE-SELECTED')
            ->assertDontSee('PURCHASE-NOT-LOADED');

        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'items' => [['spare_part_id' => $selectedPart->id, 'quantity' => 1, 'unit_cost' => 12000, 'discount_percent' => 0]],
        ])->assertOk();

        $purchase = Purchase::query()->firstOrFail();
        $this->get(route('purchases.edit', $purchase))
            ->assertOk()
            ->assertSee('PURCHASE-SELECTED')
            ->assertDontSee('PURCHASE-NOT-LOADED');
    }

    public function test_purchase_catalog_returns_twenty_items_per_cursor_page_and_supports_exact_sku(): void
    {
        foreach (range(1, 25) as $number) {
            SparePart::create([
                'sku' => 'PURCHASE-CATALOG-'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
                'name' => 'Barang katalog pembelian '.$number,
                'unit' => 'pcs',
                'stock' => $number,
                'purchase_price' => 1000 + $number,
                'selling_price' => 2000 + $number,
            ]);
        }

        $this->getJson(route('purchases.catalog.search', ['q' => 'x']))
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $firstPage = $this->getJson(route('purchases.catalog.search', ['q' => 'PURCHASE-CATALOG']))
            ->assertOk()
            ->assertJsonCount(20, 'data')
            ->assertJsonPath('has_more', true);

        $this->getJson(route('purchases.catalog.search', [
            'q' => 'PURCHASE-CATALOG',
            'cursor' => $firstPage->json('next_cursor'),
        ]))
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('has_more', false);

        $this->getJson(route('purchases.catalog.search', ['q' => 'PURCHASE-CATALOG-25']))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.sku', 'PURCHASE-CATALOG-25');
    }
}
