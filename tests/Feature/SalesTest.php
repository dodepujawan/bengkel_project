<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\Customer;
use App\Models\Service;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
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

        $this->getJson('/sales/catalog/search?type=part')
            ->assertOk()
            ->assertJsonFragment(['type' => 'part', 'code' => 'OIL-001', 'name' => 'Oli mesin', 'stock' => 4])
            ->assertJsonMissing(['code' => 'OIL-EMPTY']);

        $salesPage = $this->get('/sales')
            ->assertOk()
            ->assertSee('Riwayat transaksi')
            ->assertSee('Penjualan')
            ->assertDontSee('Katalog jasa')
            ->assertDontSee('Tambah jasa');
        $this->assertSame(1, substr_count($salesPage->getContent(), 'href="'.route('sales.create').'"'));
        $this->get('/sales/create')
            ->assertOk()
            ->assertSee('Tambah spare part')
            ->assertSee('Pilih dari master customer')
            ->assertSee('Proses & Buat Invoice')
            ->assertSee('Master')
            ->assertSee('Transaksi')
            ->assertSee('Laporan')
            ->assertSee('Utility');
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

    public function test_sale_with_insufficient_stock_is_not_saved(): void
    {
        $part = SparePart::create([
            'sku' => 'PAD-001',
            'name' => 'Kampas rem',
            'unit' => 'set',
            'stock' => 2,
            'minimum_stock' => 1,
            'purchase_price' => 20000,
            'selling_price' => 30000,
        ]);

        $this->postJson('/sales/drafts', [
            'payment_method' => 'cash',
            'paid' => 90000,
            'items' => [
                ['type' => 'part', 'id' => $part->id, 'quantity' => 3, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->assertSame(2, $part->fresh()->stock);
        $this->assertSame(0, StockMovement::count());

        $this->from(route('sales.edit', $sale))->post(route('sales.finish', $sale), [
            'payment_method' => 'cash',
            'paid' => 90000,
        ])
            ->assertRedirect(route('sales.edit', $sale))
            ->assertSessionHasErrors('items');

        $this->assertSame(2, $part->fresh()->stock);
        $this->assertSame('draft', $sale->fresh()->status);
        $this->assertSame(0, StockMovement::count());
    }

    public function test_sale_rejects_payment_below_server_calculated_total(): void
    {
        $service = Service::create([
            'code' => 'JSA-TUNEUP',
            'name' => 'Tune up',
            'price' => 85000,
        ]);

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

    public function test_duplicate_part_lines_are_checked_as_a_combined_quantity(): void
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

        $this->postJson('/sales/drafts', [
            'payment_method' => 'cash',
            'paid' => 60000,
            'items' => [
                ['type' => 'part', 'id' => $part->id, 'quantity' => 2, 'discount_percent' => 0],
                ['type' => 'part', 'id' => $part->id, 'quantity' => 2, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->from(route('sales.edit', $sale))->post(route('sales.finish', $sale), [
            'payment_method' => 'cash',
            'paid' => 60000,
        ])
            ->assertRedirect(route('sales.edit', $sale))
            ->assertSessionHasErrors('items');

        $this->assertSame(3, $part->fresh()->stock);
        $this->assertSame('draft', $sale->fresh()->status);
        $this->assertSame(0, StockMovement::count());
    }

    public function test_credit_payment_can_finish_with_a_remaining_balance(): void
    {
        $service = Service::create([
            'code' => 'JSA-TUNEUP',
            'name' => 'Tune up',
            'price' => 85000,
        ]);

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
        $this->get(route('customers.index'))->assertOk()->assertSee('Tambah customer');

        $this->post(route('customers.store'), ['name' => 'Siti', 'phone' => '081234'])
            ->assertRedirect(route('customers.index'));
        $customer = Customer::where('name', 'Siti')->firstOrFail();
        $this->put(route('customers.update', $customer), ['name' => 'Siti Aminah', 'phone' => '085678'])
            ->assertRedirect(route('customers.index'));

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
}
