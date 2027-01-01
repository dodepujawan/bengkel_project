<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\JournalEntry;
use App\Models\ReceivableReceipt;
use App\Models\SalesReturn;
use App\Models\Service;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class SalesTest extends TestCase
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

    public function test_sale_uses_selected_hj_price_level(): void
    {
        $this->initializeAccounting();
        $part = SparePart::create([
            'sku' => 'HJ-001',
            'name' => 'Oli mesin',
            'unit' => 'botol',
            'stock' => 10,
            'minimum_stock' => 1,
            'purchase_price' => 50000,
            'selling_price' => 100000,
            'hj2' => 90000,
        ]);

        $this->postJson('/sales/drafts', [
            'payment_method' => 'cash',
            'paid' => 90000,
            'price_level' => 2,
            'items' => [
                ['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->assertSame('90000.00', $sale->items()->firstOrFail()->unit_price);
        $this->assertSame('90000.00', $sale->total);
    }

    public function test_catalog_search_finds_service_codes_and_spare_part_skus(): void
    {
        Service::create([
            'code' => 'JSA-OLI',
            'name' => 'Jasa ganti oli',
            'price' => 15000,
        ]);
        SparePart::create([
            'sku' => 'OIL-001',
            'name' => 'Oli mesin',
            'unit' => 'botol',
            'stock' => 4,
            'minimum_stock' => 1,
            'purchase_price' => 40000,
            'selling_price' => 55000,
        ]);
        SparePart::create([
            'sku' => 'OIL-EMPTY',
            'name' => 'Oli stok habis',
            'unit' => 'botol',
            'stock' => 0,
            'minimum_stock' => 1,
            'purchase_price' => 40000,
            'selling_price' => 55000,
        ]);

        $this->getJson('/sales/catalog/search?q=JSA-OLI')
            ->assertOk()
            ->assertJsonFragment(['type' => 'service', 'code' => 'JSA-OLI', 'name' => 'Jasa ganti oli']);

        $this->getJson('/sales/catalog/search?q=OIL-001')
            ->assertOk()
            ->assertJsonFragment(['type' => 'part', 'code' => 'OIL-001', 'name' => 'Oli mesin', 'stock' => 4]);
        $this->getJson('/sales/catalog/search?q=OIL-001&exact=1')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['type' => 'part', 'code' => 'OIL-001', 'name' => 'Oli mesin', 'price' => 55000]);
        $this->getJson('/sales/catalog/search?q=jsa-oli&exact=1')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['type' => 'service', 'code' => 'JSA-OLI', 'name' => 'Jasa ganti oli', 'price' => 15000]);
        $this->getJson('/sales/catalog/search?q=KODE-TIDAK-ADA&exact=1')
            ->assertOk()
            ->assertExactJson([]);

        $this->getJson('/sales/catalog/search?type=part')
            ->assertOk()
            ->assertJsonFragment(['type' => 'part', 'code' => 'OIL-001', 'name' => 'Oli mesin', 'stock' => 4])
            ->assertJsonFragment(['type' => 'part', 'code' => 'OIL-EMPTY', 'name' => 'Oli stok habis', 'stock' => 0]);
        $this->getJson('/sales/catalog/search?type=service')
            ->assertOk()
            ->assertJsonFragment(['type' => 'service', 'code' => 'JSA-OLI', 'name' => 'Jasa ganti oli'])
            ->assertJsonMissing(['code' => 'OIL-001']);

        $salesPage = $this->get('/sales')
            ->assertOk()
            ->assertSee('Riwayat transaksi')
            ->assertSee('Penjualan')
            ->assertDontSee('Katalog jasa')
            ->assertDontSee('Tambah jasa');
        $this->assertSame(1, substr_count($salesPage->getContent(), 'href="'.route('sales.create').'"'));
        $this->get('/sales/create')
            ->assertOk()
            ->assertSee('Cari nama jasa, sparepart, atau scan barcode...')
            ->assertSee('Cari master')
            ->assertSee('Cari / pilih barang atau jasa')
            ->assertSee('customer-lookup-field', false)
            ->assertSee('customer-price-source-field', false)
            ->assertSee('customer-notes-field', false)
            ->assertSee('rows="2"', false)
            ->assertSee('id="catalogNext"', false)
            ->assertSee('id="catalogPrevious"', false)
            ->assertSee('id="catalogPageStatus"', false)
            ->assertSee("icon.className = 'nav-icon'", false)
            ->assertSee('Pilih dari master customer')
            ->assertSee('DISKON')
            ->assertSee('Metode pembayaran')
            ->assertSee('Simpan & Cetak Invoice')
            ->assertSee('Master')
            ->assertSee('Transaksi')
            ->assertSee('Laporan')
            ->assertSee('Utility');
    }

    public function test_sales_catalog_modal_can_page_back_and_forth_through_more_than_twenty_parts(): void
    {
        for ($index = 1; $index <= 45; $index++) {
            SparePart::create([
                'sku' => sprintf('PAGE-%02d', $index),
                'name' => sprintf('Pagination Part %02d', $index),
                'unit' => 'pcs',
                'stock' => 10,
                'minimum_stock' => 0,
                'purchase_price' => 1000,
                'selling_price' => 2000,
            ]);
        }

        $firstPage = $this->getJson(route('sales.catalog.search', ['type' => 'part', 'q' => 'Pagination Part']))
            ->assertOk()
            ->assertJsonCount(20)
            ->assertJsonPath('0.name', 'Pagination Part 01');
        $this->assertSame('1', $firstPage->headers->get('X-Has-More'));
        $this->assertSame('1', $firstPage->headers->get('X-Page'));

        $secondPage = $this->getJson(route('sales.catalog.search', ['type' => 'part', 'q' => 'Pagination Part', 'page' => 2]))
            ->assertOk()
            ->assertJsonCount(20)
            ->assertJsonPath('0.name', 'Pagination Part 21');
        $this->assertSame('1', $secondPage->headers->get('X-Has-More'));

        $this->getJson(route('sales.catalog.search', ['type' => 'part', 'q' => 'Pagination Part', 'page' => 1]))
            ->assertOk()
            ->assertJsonPath('0.name', 'Pagination Part 01');

        $lastPage = $this->getJson(route('sales.catalog.search', ['type' => 'part', 'q' => 'Pagination Part', 'page' => 3]))
            ->assertOk()
            ->assertJsonCount(5)
            ->assertJsonPath('0.name', 'Pagination Part 41');
        $this->assertSame('0', $lastPage->headers->get('X-Has-More'));
    }

    public function test_sale_can_combine_service_and_part_and_updates_stock(): void
    {
        $customer = Customer::create(['name' => 'Budi', 'phone' => '08123456789']);
        $service = Service::create([
            'code' => 'JSA-OLI',
            'name' => 'Jasa ganti oli',
            'price' => 15000,
        ]);
        $part = SparePart::create([
            'sku' => 'OIL-001',
            'name' => 'Oli mesin',
            'unit' => 'botol',
            'stock' => 5,
            'minimum_stock' => 1,
            'purchase_price' => 40000,
            'selling_price' => 55000,
        ]);
        $this->initializeAccounting([$part->id => 40000]);

        $this->postJson('/sales/drafts', [
            'customer_id' => $customer->id,
            'customer_name' => 'Data nama dari master',
            'vehicle_plate' => 'B 1234 XYZ',
            'payment_method' => 'cash',
            'paid' => 100000,
            'items' => [
                ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
                ['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 10],
            ],
        ])->assertOk()->assertJsonPath('status', 'draft');

        $sale = Sale::with('items')->firstOrFail();
        $this->assertSame('JL'.now()->format('y').'0000001', $sale->number);
        $this->assertSame('draft', $sale->status);
        $this->assertSame('64500.00', $sale->total);
        $this->assertSame('0.00', $sale->paid);
        $this->assertSame($customer->id, $sale->customer_id);
        $this->assertSame('Budi', $sale->customer_name);
        $this->assertSame('08123456789', $sale->customer_phone);
        $this->assertCount(2, $sale->items);
        $this->assertSame('15000.00', $sale->items->firstWhere('item_type', 'service')->unit_price);
        $discountedPart = $sale->items->firstWhere('item_type', 'part');
        $this->assertSame('10.00', $discountedPart->discount_percent);
        $this->assertSame('5500.00', $discountedPart->discount_amount);
        $this->assertSame(5, $part->fresh()->stock);
        $this->assertSame(0, StockMovement::count());
        $this->get(route('sales.edit', $sale))->assertOk()->assertSee($sale->number);
        $this->get(route('sales.show', $sale))->assertRedirect(route('sales.edit', $sale));

        $this->postJson(route('sales.finish', $sale), [
            'payment_method' => 'cash',
            'paid' => 100000,
        ])->assertOk()->assertJsonPath('redirect', route('sales.show', $sale));
        $sale->refresh();
        $this->assertSame('finished', $sale->status);
        $this->assertSame('35500.00', $sale->change);
        $this->assertSame(4, $part->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'spare_part_id' => $part->id,
            'type' => 'keluar',
            'quantity' => 1,
            'stock_before' => 5,
            'stock_after' => 4,
            'reference' => $sale->number,
        ]);
        $this->get(route('sales.show', $sale))
            ->assertOk()
            ->assertSee($sale->number)
            ->assertSee('JSA-OLI')
            ->assertSee('OIL-001')
            ->assertSee('10,00%');
    }

    public function test_sale_finishes_as_posted_with_fifo_cost_from_purchase(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier Sales']);
        $part = SparePart::create([
            'sku' => 'PAD-001',
            'name' => 'Kampas rem',
            'unit' => 'set',
            'stock' => 0,
            'minimum_stock' => 1,
            'purchase_price' => 20000,
            'selling_price' => 30000,
        ]);
        $this->initializeAccounting();

        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'items' => [['spare_part_id' => $part->id, 'quantity' => 4, 'unit_cost' => 20000, 'discount_percent' => 0]],
        ])->assertOk();
        $purchase = Purchase::firstOrFail();
        $this->postJson(route('purchases.post', $purchase), [
            'payment_method' => 'credit',
            'paid' => 0,
        ])->assertOk();

        $this->postJson('/sales/drafts', [
            'payment_method' => 'cash',
            'paid' => 90000,
            'items' => [
                ['type' => 'part', 'id' => $part->id, 'quantity' => 3, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->getJson(route('sales.print-data', $sale))->assertNotFound();

        $this->postJson(route('sales.finish', $sale), [
            'payment_method' => 'cash',
            'paid' => 90000,
        ])
            ->assertOk()
            ->assertJsonPath('redirect', route('sales.show', $sale));

        $this->assertSame(1, $part->fresh()->stock);
        $this->assertSame('finished', $sale->fresh()->status);
        $this->assertSame('PAID', $sale->fresh()->payment_status);
        $this->assertSame('POSTED', $sale->fresh()->stock_status);
        $this->assertSame('60000.00', $sale->items()->firstOrFail()->cost_total);
        $this->assertDatabaseHas('journal_entries', ['source_type' => 'sale', 'source_id' => $sale->id]);
        $this->assertDatabaseHas('journal_entries', ['source_type' => 'sale_cogs', 'source_id' => $sale->id]);
        $this->getJson(route('sales.print-data', $sale))
            ->assertOk()
            ->assertJsonPath('number', $sale->number)
            ->assertJsonPath('items.0.name', 'Kampas rem')
            ->assertJsonPath('items.0.quantity', 3);
        $this->get(route('sales.show', $sale))
            ->assertOk()
            ->assertSee('Cetak Dot Matrix (QZ)')
            ->assertSee('qz-printer-select')
            ->assertDontSee('Stok menunggu rekonsiliasi')
            ->assertDontSee('window.prompt');
        $this->assertDatabaseHas('stock_movements', [
            'spare_part_id' => $part->id,
            'type' => 'keluar',
            'quantity' => 3,
            'stock_before' => 4,
            'stock_after' => 1,
            'reference' => $sale->number,
        ]);
    }

    public function test_sale_rejects_payment_below_server_calculated_total(): void
    {
        $service = Service::create([
            'code' => 'JSA-TUNEUP',
            'name' => 'Tune up',
            'price' => 85000,
        ]);
        $this->initializeAccounting();

        $this->postJson('/sales/drafts', [
            'payment_method' => 'cash',
            'paid' => 1000,
            'items' => [
                ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->from(route('sales.edit', $sale))->post(route('sales.finish', $sale), [
            'payment_method' => 'cash',
            'paid' => 1000,
        ])
            ->assertRedirect(route('sales.edit', $sale))
            ->assertSessionHasErrors('paid');

        $this->assertSame('draft', $sale->fresh()->status);
    }

    public function test_duplicate_part_lines_are_summed_and_rollback_when_combined_stock_is_short(): void
    {
        $part = SparePart::create([
            'sku' => 'FILTER-001',
            'name' => 'Filter oli',
            'unit' => 'pcs',
            'stock' => 3,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);
        $this->initializeAccounting([$part->id => 10000]);

        $this->postJson('/sales/drafts', [
            'payment_method' => 'cash',
            'paid' => 60000,
            'items' => [
                ['type' => 'part', 'id' => $part->id, 'quantity' => 2, 'discount_percent' => 0],
                ['type' => 'part', 'id' => $part->id, 'quantity' => 2, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->postJson(route('sales.finish', $sale), [
            'payment_method' => 'cash',
            'paid' => 120000,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('items');

        $this->assertSame(3, $part->fresh()->stock);
        $this->assertSame('draft', $sale->fresh()->status);
        $this->assertDatabaseCount('sale_payments', 0);
        $this->assertDatabaseMissing('journal_entries', ['source_type' => 'sale', 'source_id' => $sale->id]);
        $this->assertDatabaseMissing('journal_entries', ['source_type' => 'sale_cogs', 'source_id' => $sale->id]);
        $this->assertSame(0, StockMovement::count());
    }

    public function test_sale_with_sufficient_stock_but_insufficient_fifo_layers_is_rejected(): void
    {
        $part = SparePart::create([
            'sku' => 'BELT-001',
            'name' => 'V-belt',
            'unit' => 'pcs',
            'stock' => 3,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);
        $this->initializeAccounting();

        $this->postJson('/sales/drafts', [
            'payment_method' => 'cash',
            'paid' => 15000,
            'items' => [
                ['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->postJson(route('sales.finish', $sale), [
            'payment_method' => 'cash',
            'paid' => 15000,
        ])
            ->assertUnprocessable()
            ->assertJsonPath('errors.items.0', 'Layer FIFO tidak mencukupi untuk V-belt. Periksa saldo awal atau pembelian barang ini.');

        $this->assertSame('draft', $sale->fresh()->status);
        $this->assertSame(3, $part->fresh()->stock);
        $this->assertDatabaseCount('sale_payments', 0);
        $this->assertDatabaseCount('journal_entries', 0);
        $this->assertSame(0, StockMovement::count());
    }

    public function test_credit_payment_can_finish_with_a_remaining_balance(): void
    {
        $service = Service::create([
            'code' => 'JSA-TUNEUP',
            'name' => 'Tune up',
            'price' => 85000,
        ]);
        $this->initializeAccounting();

        $this->postJson('/sales/drafts', [
            'payment_method' => 'credit',
            'paid' => 25000,
            'items' => [
                ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->postJson(route('sales.finish', $sale), [
            'payment_method' => 'credit',
            'paid' => 25000,
        ])->assertOk()->assertJsonPath('redirect', route('sales.show', $sale));

        $this->assertSame('finished', $sale->fresh()->status);
        $this->assertSame('60000.00', $sale->fresh()->remaining);
        $this->assertSame('0.00', $sale->fresh()->change);
        $this->get(route('sales.show', $sale))->assertOk()->assertSee('Sisa piutang');
        $this->get('/sales')
            ->assertOk()
            ->assertSee($sale->number)
            ->assertSee('Kredit · Piutang')
            ->assertDontSee('Piutang belum lunas');
    }

    public function test_customer_receivables_can_be_paid_in_parts_and_fully_settled(): void
    {
        $customers = [
            Customer::create(['name' => 'Budi', 'phone' => '0811111111']),
            Customer::create(['name' => 'Sari', 'phone' => '0822222222']),
        ];
        $service = Service::create([
            'code' => 'JSA-PIUTANG',
            'name' => 'Servis berkala',
            'price' => 85000,
        ]);
        $this->initializeAccounting();

        foreach ($customers as $customer) {
            $this->postJson('/sales/drafts', [
                'customer_id' => $customer->id,
                'items' => [
                    ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
                ],
            ])->assertOk();

            $sale = Sale::query()->where('customer_id', $customer->id)->firstOrFail();
            $this->postJson(route('sales.finish', $sale), [
                'payment_method' => 'credit',
                'paid' => 25000,
            ])->assertOk();
        }

        $sale = Sale::query()->where('customer_id', $customers[0]->id)->firstOrFail();
        $otherSale = Sale::query()->where('customer_id', $customers[1]->id)->firstOrFail();
        $this->get(route('receivables.index'))
            ->assertOk()
            ->assertSee('Rekap piutang customer')
            ->assertSee('Data Piutang')
            ->assertSee('Piutang')
            ->assertDontSee($sale->number);
        $this->get(route('receivables.receipts.index'))
            ->assertOk()
            ->assertSee('Tambah transaksi pembayaran');

        $this->get(route('receivables.create', ['customer_id' => $customers[0]->id]))
            ->assertOk()
            ->assertSee('Nota bersaldo')
            ->assertSee('Budi')
            ->assertSee($sale->number)
            ->assertSee('60.000')
            ->assertSee('name="method"', false)
            ->assertSee('name="allocations['.$sale->id.']"', false)
            ->assertSee('Simpan Draft')
            ->assertDontSee($otherSale->number);

        $this->from(route('receivables.index', ['customer_id' => $customers[0]->id]))
            ->post(route('receivables.payments.store', $sale), [
                'method' => 'cash',
                'amount' => 60001,
            ])
            ->assertRedirect(route('receivables.index', ['customer_id' => $customers[0]->id]))
            ->assertSessionHasErrors('amount');
        $this->assertSame('25000.00', $sale->fresh()->paid);

        $this->post(route('receivables.payments.store', $sale), [
            'method' => 'cash',
            'amount' => 20000,
        ])->assertRedirect(route('receivables.index', ['customer_id' => $customers[0]->id]));
        $this->assertSame('45000.00', $sale->fresh()->paid);
        $this->assertSame('40000.00', $sale->fresh()->remaining);
        $this->assertDatabaseHas('journal_entries', [
            'source_type' => 'sale_payment',
            'description' => 'Pembayaran piutang penjualan '.$sale->number,
        ]);

        $this->post(route('receivables.payments.store', $sale), [
            'method' => 'transfer',
            'amount' => 40000,
        ])->assertRedirect(route('receivables.index', ['customer_id' => $customers[0]->id]));

        $this->assertSame('85000.00', $sale->fresh()->paid);
        $this->assertSame('0.00', $sale->fresh()->remaining);
        $this->assertSame('PAID', $sale->fresh()->payment_status);
        $this->assertSame(3, $sale->payments()->count());
        $this->get(route('receivables.create', ['customer_id' => $customers[0]->id]))
            ->assertOk()
            ->assertDontSee($sale->number);
    }

    public function test_receivables_summary_and_printable_customer_card_reconcile_by_period(): void
    {
        $customer = Customer::create(['name' => 'Customer Kartu Piutang', 'phone' => '08123456789']);
        $service = Service::create(['code' => 'AR-KARTU', 'name' => 'Servis kartu', 'price' => 85000]);

        try {
            Carbon::setTestNow('2026-10-01 09:00:00');
            $this->initializeAccounting();
            $createCreditSale = function (int $paid, string $date) use ($customer, $service): Sale {
                Carbon::setTestNow($date);
                $this->postJson(route('sales.drafts.store'), [
                    'customer_id' => $customer->id,
                    'items' => [['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0]],
                ])->assertOk();
                $sale = Sale::query()->latest('id')->firstOrFail();
                $this->postJson(route('sales.finish', $sale), [
                    'payment_method' => 'credit',
                    'paid' => $paid,
                ])->assertOk();

                return $sale->fresh();
            };

            $openingSale = $createCreditSale(10000, '2026-10-25 10:00:00');
            $periodSale = $createCreditSale(20000, '2026-11-05 10:00:00');
            Carbon::setTestNow('2026-11-10 10:00:00');
            $this->post(route('receivables.payments.store', $periodSale), [
                'method' => 'cash',
                'amount' => 15000,
            ])->assertRedirect();
            SalesReturn::create([
                'number' => 'RT-AR-KARTU',
                'sale_id' => $periodSale->id,
                'return_date' => '2026-11-12',
                'settlement_method' => 'receivable',
                'total' => 5000,
                'user_id' => auth()->id(),
            ]);

            $period = ['start_date' => '2026-11-01', 'end_date' => '2026-11-30'];
            $this->get(route('receivables.index', $period))
                ->assertOk()
                ->assertSee('Customer Kartu Piutang')
                ->assertSee('75.000')
                ->assertSee('85.000')
                ->assertSee('35.000')
                ->assertSee('5.000')
                ->assertSee('120.000');

            $this->get(route('receivables.customers.show', ['customer' => $customer->id, ...$period]))
                ->assertOk()
                ->assertSee('Cetak Kartu Piutang')
                ->assertSee('SALDO AWAL')
                ->assertDontSee($openingSale->number)
                ->assertSee($periodSale->number)
                ->assertSee('RT-AR-KARTU')
                ->assertSee('120.000');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_receivable_receipt_draft_can_be_posted_edited_and_deleted(): void
    {
        $customer = Customer::create(['name' => 'Budi AR']);
        $service = Service::create([
            'code' => 'JSA-AR-DRAFT',
            'name' => 'Servis AR',
            'price' => 85000,
        ]);
        $this->initializeAccounting();

        foreach (range(1, 2) as $index) {
            $this->postJson('/sales/drafts', [
                'customer_id' => $customer->id,
                'items' => [
                    ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
                ],
            ])->assertOk();
            $sale = Sale::query()->where('customer_id', $customer->id)->latest('id')->firstOrFail();
            $this->postJson(route('sales.finish', $sale), [
                'payment_method' => 'credit',
                'paid' => 0,
            ])->assertOk();
        }

        $sales = Sale::query()->where('customer_id', $customer->id)->orderBy('id')->get();
        $this->get(route('receivables.create', ['customer_id' => $customer->id]))
            ->assertOk()
            ->assertSee($sales[0]->number)
            ->assertSee($sales[1]->number);

        $this->post(route('receivables.receipts.store'), [
            'customer_id' => $customer->id,
            'allocations' => [$sales[0]->id => 10000, $sales[1]->id => 20000],
            'method' => 'cash',
            'paid_at' => now()->toDateString(),
            'notes' => 'Pembayaran bertahap',
            'intent' => 'draft',
        ])->assertRedirect();

        $receipt = ReceivableReceipt::query()->firstOrFail();
        $this->assertSame('AR'.now()->format('y').'0000001', $receipt->number);
        $this->assertSame('draft', $receipt->status);
        $this->assertSame('30000.00', $receipt->total);
        $this->assertSame('0.00', $sales[0]->fresh()->paid);
        $this->assertSame(2, $receipt->items()->count());
        $this->assertDatabaseMissing('journal_entries', [
            'source_type' => 'receivable_receipt',
            'source_id' => $receipt->id,
        ]);
        $this->get(route('receivables.receipts.index'))
            ->assertOk()
            ->assertSee($receipt->number)
            ->assertSee('Budi AR')
            ->assertSee('Draft')
            ->assertSee(route('receivables.edit', $receipt));
        $this->get(route('receivables.edit', $receipt))
            ->assertOk()
            ->assertSee('Posting Bukti AR')
            ->assertSee('value="10.000"', false)
            ->assertSee('value="20.000"', false);

        $this->put(route('receivables.receipts.update', $receipt), [
            'number' => $receipt->number,
            'allocations' => [$sales[0]->id => 20000, $sales[1]->id => 30000],
            'method' => 'transfer',
            'bank_account_code' => '11100000',
            'paid_at' => now()->toDateString(),
            'notes' => 'Transfer bank',
            'intent' => 'post',
        ])->assertRedirect(route('receivables.edit', $receipt));

        $receipt->refresh();
        $this->assertSame('posted', $receipt->status);
        $this->assertSame('50000.00', $receipt->total);
        $this->assertSame('20000.00', $sales[0]->fresh()->paid);
        $this->assertSame('30000.00', $sales[1]->fresh()->paid);
        $this->assertSame(2, $receipt->payments()->count());
        $this->assertDatabaseHas('journal_entries', [
            'source_type' => 'receivable_receipt',
            'source_id' => $receipt->id,
            'reference' => $receipt->number,
        ]);

        $this->put(route('receivables.receipts.update', $receipt), [
            'number' => $receipt->number,
            'allocations' => [$sales[0]->id => 10000, $sales[1]->id => 30000],
            'method' => 'cash',
            'paid_at' => now()->toDateString(),
            'intent' => 'post',
        ])->assertRedirect(route('receivables.edit', $receipt));
        $this->assertSame('40000.00', $receipt->fresh()->total);
        $this->assertSame('10000.00', $sales[0]->fresh()->paid);
        $this->assertSame(1, JournalEntry::query()
            ->where('source_type', 'receivable_receipt')
            ->where('source_id', $receipt->id)
            ->count());

        $this->delete(route('receivables.receipts.destroy', $receipt))
            ->assertRedirect(route('receivables.receipts.index'));
        $this->assertDatabaseMissing('receivable_receipts', ['id' => $receipt->id]);
        $this->assertSame('0.00', $sales[0]->fresh()->paid);
        $this->assertSame('0.00', $sales[1]->fresh()->paid);
        $this->assertSame(0, $receipt->payments()->count());
        $this->assertSame(0, JournalEntry::query()
            ->where('source_type', 'receivable_receipt')
            ->where('source_id', $receipt->id)
            ->count());

        $this->post(route('receivables.receipts.store'), [
            'customer_id' => $customer->id,
            'allocations' => [$sales[0]->id => 5000],
            'method' => 'cash',
            'paid_at' => now()->toDateString(),
            'intent' => 'draft',
        ])->assertRedirect();
        $draftReceipt = ReceivableReceipt::query()->latest('id')->firstOrFail();
        $this->delete(route('receivables.receipts.destroy', $draftReceipt))
            ->assertRedirect(route('receivables.receipts.index'));
        $this->assertDatabaseMissing('receivable_receipts', ['id' => $draftReceipt->id]);
        $this->assertSame('0.00', $sales[0]->fresh()->paid);
    }

    public function test_existing_draft_can_be_cleared_without_changing_stock(): void
    {
        $service = Service::create([
            'code' => 'JSA-OLI',
            'name' => 'Jasa ganti oli',
            'price' => 15000,
        ]);
        $this->postJson('/sales/drafts', [
            'payment_method' => 'cash',
            'paid' => 15000,
            'items' => [
                ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->putJson("/sales/drafts/{$sale->id}", [
            'payment_method' => 'cash',
            'paid' => 0,
            'items' => [],
        ])->assertOk()->assertJsonPath('total', 0);

        $this->assertSame('draft', $sale->fresh()->status);
        $this->assertSame(0, $sale->items()->count());
    }

    public function test_draft_can_be_deleted_from_sales_list(): void
    {
        $service = Service::create([
            'code' => 'JSA-OLI',
            'name' => 'Jasa ganti oli',
            'price' => 15000,
        ]);
        $this->postJson('/sales/drafts', [
            'items' => [
                ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->get('/sales')
            ->assertOk()
            ->assertSee($sale->number)
            ->assertSee('Edit')
            ->assertSee('Posting')
            ->assertSee('Delete')
            ->assertDontSee('Katalog jasa');
        $this->delete(route('sales.drafts.destroy', $sale))->assertRedirect(route('sales.index'));

        $this->assertDatabaseMissing('sales', ['id' => $sale->id]);
        $this->assertDatabaseMissing('sale_items', ['sale_id' => $sale->id]);
    }

    public function test_customer_master_can_be_managed_and_selected_for_a_sale(): void
    {
        $this->get(route('customers.index'))
            ->assertOk()
            ->assertSee('Tambah customer')
            ->assertSee('id="customerDialog"', false)
            ->assertSee('name="vehicle_plate"', false)
            ->assertSee('Plat motor (opsional)')
            ->assertSee('name="default_price_source"', false)
            ->assertDontSee('Daftar harga')
            ->assertDontSee('Multi harga');

        $this->post(route('customers.store'), [
            'name' => 'Siti',
            'address' => 'Jl. Merdeka 10',
            'phone' => '081234',
            'email' => 'siti@example.test',
            'vehicle_plate' => 'B 1234 XYZ',
            'vehicle_color' => 'Hitam',
            'vehicle_year' => 2022,
            'default_price_source' => 'hj3',
        ])
            ->assertRedirect(route('customers.index'));
        $customer = Customer::where('name', 'Siti')->firstOrFail();
        $this->assertSame('CUS-000001', $customer->code);
        $this->put(route('customers.update', $customer), [
            'code' => $customer->code,
            'name' => 'Siti Aminah',
            'address' => 'Jl. Merdeka 12',
            'phone' => '085678',
            'email' => 'siti.aminah@example.test',
            'vehicle_plate' => 'B 5678 XYZ',
            'vehicle_color' => 'Merah',
            'vehicle_year' => 2023,
            'default_price_source' => 'hj5',
        ])
            ->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Siti Aminah',
            'address' => 'Jl. Merdeka 12',
            'email' => 'siti.aminah@example.test',
            'vehicle_plate' => 'B 5678 XYZ',
            'vehicle_color' => 'Merah',
            'vehicle_year' => 2023,
            'default_price_source' => 'hj5',
        ]);
        $this->post(route('customers.store'), ['name' => 'Pelanggan spare part'])
            ->assertRedirect(route('customers.index'));
        $partsOnlyCustomer = Customer::where('name', 'Pelanggan spare part')->firstOrFail();
        $this->assertNull($partsOnlyCustomer->vehicle_plate);
        $this->assertNull($partsOnlyCustomer->vehicle_color);
        $this->assertNull($partsOnlyCustomer->vehicle_year);

        $service = Service::create(['code' => 'JSA-001', 'name' => 'Servis umum', 'price' => 10000]);
        $this->postJson(route('sales.drafts.store'), [
            'customer_id' => $customer->id,
            'items' => [['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0]],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->assertSame($customer->id, $sale->customer_id);
        $this->assertSame('Siti Aminah', $sale->customer_name);
        $this->delete(route('customers.destroy', $customer))->assertRedirect(route('customers.index'));
        $this->assertNull($sale->fresh()->customer_id);
        $this->assertSame('Siti Aminah', $sale->fresh()->customer_name);
    }

    public function test_sales_numbers_increment_and_reset_each_year(): void
    {
        $service = Service::create(['code' => 'NOM-001', 'name' => 'Servis nomor', 'price' => 10000]);

        try {
            foreach ([
                ['date' => '2026-12-31 23:59:59', 'number' => 'JL260000001'],
                ['date' => '2027-01-01 00:00:00', 'number' => 'JL270000001'],
                ['date' => '2027-01-01 00:01:00', 'number' => 'JL270000002'],
            ] as $sequence) {
                Carbon::setTestNow($sequence['date']);
                $this->postJson(route('sales.drafts.store'), [
                    'items' => [['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0]],
                ])->assertOk();
                $this->assertSame($sequence['number'], Sale::query()->latest('id')->value('number'));
            }
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_receivable_numbers_use_seven_digits_and_reset_each_year(): void
    {
        $customer = Customer::create(['name' => 'Customer AR tahunan']);
        $service = Service::create(['code' => 'AR-TAHUN', 'name' => 'Servis AR', 'price' => 10000]);

        try {
            Carbon::setTestNow('2026-01-01 10:00:00');
            $this->initializeAccounting();
            $this->postJson(route('sales.drafts.store'), [
                'customer_id' => $customer->id,
                'items' => [['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0]],
            ])->assertOk();
            $sale = Sale::query()->firstOrFail();
            $this->postJson(route('sales.finish', $sale), [
                'payment_method' => 'credit',
                'paid' => 0,
            ])->assertOk();

            foreach ([
                ['date' => '2026-01-01 11:00:00', 'number' => 'AR260000001'],
                ['date' => '2027-01-01 11:00:00', 'number' => 'AR270000001'],
                ['date' => '2027-01-01 12:00:00', 'number' => 'AR270000002'],
            ] as $sequence) {
                Carbon::setTestNow($sequence['date']);
                $this->post(route('receivables.receipts.store'), [
                    'customer_id' => $customer->id,
                    'allocations' => [$sale->id => 5000],
                    'method' => 'cash',
                    'paid_at' => now()->toDateString(),
                    'intent' => 'draft',
                ])->assertRedirect();
                $this->assertSame($sequence['number'], ReceivableReceipt::query()->latest('id')->value('number'));
            }
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_qz_signature_endpoint_signs_messages_without_exposing_the_private_key(): void
    {
        $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
        $this->assertNotFalse($key);
        $privateKeyPath = tempnam(sys_get_temp_dir(), 'qz-test-key-');
        $this->assertNotFalse($privateKeyPath);

        try {
            $this->assertTrue(openssl_pkey_export($key, $privateKeyPem));
            file_put_contents($privateKeyPath, $privateKeyPem);
            config(['services.qz.private_key_path' => $privateKeyPath]);
            $message = hash('sha256', 'qz signing test message');

            $response = $this->postJson(route('qz.signature'), [
                'request' => $message,
                'algorithm' => 'SHA512',
            ])->assertOk();

            $signature = base64_decode($response->getContent(), true);
            $publicKey = openssl_pkey_get_details($key)['key'];
            $this->assertNotFalse($signature);
            $this->assertSame(1, openssl_verify($message, $signature, $publicKey, OPENSSL_ALGO_SHA512));
        } finally {
            @unlink($privateKeyPath);
        }
    }

    public function test_default_printer_is_saved_and_updated_only_for_the_authenticated_user(): void
    {
        $currentUser = User::query()->orderBy('id')->firstOrFail();
        $otherUser = User::factory()->create();

        $this->putJson(route('qz.printer-preference.update'), [
            'printer_name' => 'EPSON LQ-310',
        ])->assertOk()->assertJsonPath('printer_name', 'EPSON LQ-310');

        $this->assertSame('EPSON LQ-310', $currentUser->fresh()->default_printer_name);
        $this->assertNull($otherUser->fresh()->default_printer_name);

        $this->putJson(route('qz.printer-preference.update'), [
            'printer_name' => 'EPSON LX-310',
        ])->assertOk()->assertJsonPath('printer_name', 'EPSON LX-310');

        $this->assertSame('EPSON LX-310', $currentUser->fresh()->default_printer_name);
        $this->assertNull($otherUser->fresh()->default_printer_name);
    }
}
