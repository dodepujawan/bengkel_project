<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\JournalEntry;
use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesPerLinePriceSourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function part(array $attributes = []): \App\Models\SparePart
    {
        return \App\Models\SparePart::create(array_merge([
            'sku' => 'PLS-'.uniqid(),
            'name' => 'Barang',
            'unit' => 'pcs',
            'stock' => 10,
            'minimum_stock' => 0,
            'purchase_price' => 30000,
            'selling_price' => 50000,
            'hj1' => 50000,
            'hj2' => 48000,
            'hj3' => 45000,
            'hj4' => 60000,
            'service_price' => 10000,
        ], $attributes));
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

    public function test_catalog_returns_prices_map_for_every_source(): void
    {
        $part = $this->part(['hj5' => 41000]);
        $list = PriceList::create(['code' => 'BENGKEL', 'name' => 'Bengkel', 'is_active' => true, 'is_default' => false]);
        PriceListItem::create(['price_list_id' => $list->id, 'item_type' => 'part', 'spare_part_id' => $part->id, 'price' => 42000]);
        $customer = Customer::create(['name' => 'Pelanggan', 'price_list_id' => $list->id]);

        $this->getJson(route('sales.catalog.search', ['q' => $part->sku, 'type' => 'part', 'customer_id' => $customer->id, 'price_source' => 'customer']))
            ->assertOk()
            ->assertJsonPath('0.price_source', 'customer')
            ->assertJsonPath('0.prices.customer', 42000)
            ->assertJsonPath('0.prices.hj1', 50000)
            ->assertJsonPath('0.prices.hj2', 48000)
            ->assertJsonPath('0.prices.hj3', 45000)
            ->assertJsonPath('0.prices.hj4', 50000)
            ->assertJsonPath('0.prices.hj5', 41000)
            ->assertJsonPath('0.installation_unit_price', 10000);
    }

    public function test_hj5_can_be_selected_and_saved_as_the_sale_price_source(): void
    {
        $part = $this->part(['hj5' => 41000]);

        $this->getJson(route('sales.catalog.search', [
            'q' => $part->sku,
            'type' => 'part',
            'price_source' => 'hj5',
        ]))->assertOk()
            ->assertJsonPath('0.price_source', 'hj5')
            ->assertJsonPath('0.price', 41000);

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj1',
            'items' => [[
                'type' => 'part',
                'id' => $part->id,
                'quantity' => 1,
                'discount_percent' => 0,
                'price_source' => 'hj5',
            ]],
        ])->assertOk()->assertJsonPath('total', 41000);

        $this->assertSame('hj5', Sale::firstOrFail()->items()->firstOrFail()->price_source);
    }

    public function test_unset_hj5_falls_back_to_selling_price_and_is_marked_unconfigured(): void
    {
        $part = $this->part(['hj5' => 0, 'selling_price' => 13000]);

        $this->getJson(route('sales.catalog.search', [
            'q' => $part->sku,
            'type' => 'part',
            'price_source' => 'hj5',
        ]))->assertOk()
            ->assertJsonPath('0.price', 13000)
            ->assertJsonPath('0.prices.hj5', 13000)
            ->assertJsonPath('0.configured_prices.hj5', false);
    }

    public function test_oil_hj4_and_tire_hj1_coexist_in_one_invoice(): void
    {
        $oil = $this->part(['sku' => 'OIL-1', 'name' => 'Oli', 'hj1' => 50000, 'hj4' => 60000, 'service_price' => 10000]);
        $tire = $this->part(['sku' => 'TIRE-1', 'name' => 'Ban', 'hj1' => 37000, 'hj4' => 0, 'service_price' => 0]);
        $this->initializeAccounting([$oil->id => 30000, $tire->id => 25000]);

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj1',
            'items' => [
                [
                    'type' => 'part', 'id' => $oil->id, 'quantity' => 1, 'discount_percent' => 0,
                    'price_source' => 'hj4',
                    'installation' => ['quantity' => 1, 'discount_percent' => 0, 'is_manual_price' => false],
                ],
                [
                    'type' => 'part', 'id' => $tire->id, 'quantity' => 1, 'discount_percent' => 0,
                    'price_source' => 'hj1',
                ],
            ],
        ])->assertOk()->assertJsonPath('total', 97000)->assertJsonCount(2, 'items');

        $sale = Sale::firstOrFail();
        $this->assertCount(3, $sale->items);
        $oilParent = $sale->items()->where('spare_part_id', $oil->id)->whereNull('parent_sale_item_id')->firstOrFail();
        $oilInstall = $sale->items()->whereNotNull('parent_sale_item_id')->firstOrFail();
        $tireParent = $sale->items()->where('spare_part_id', $tire->id)->firstOrFail();

        $this->assertSame('hj4', $oilParent->price_source);
        $this->assertSame('50000.00', $oilParent->unit_price);
        $this->assertSame(1, $oilParent->installation_quantity);
        $this->assertSame($oilParent->id, $oilInstall->parent_sale_item_id);
        $this->assertNull($oilInstall->service_id);
        $this->assertSame('10000.00', $oilInstall->unit_price);
        $this->assertSame('hj1', $tireParent->price_source);
        $this->assertSame('37000.00', $tireParent->unit_price);
        $this->assertNull($tireParent->installation_quantity);

        $this->postJson(route('sales.finish', $sale), ['payment_method' => 'cash', 'paid' => 97000])->assertOk();
        $entry = JournalEntry::query()->where('source_type', 'sale')->where('source_id', $sale->id)->firstOrFail();
        $credits = $entry->lines->keyBy(fn ($line) => $line->account->code)->map(fn ($line) => (int) round((float) $line->credit * 100));
        $this->assertSame(8700000, $credits->get('41000000'));
        $this->assertSame(1000000, $credits->get('41100000'));
    }

    public function test_each_line_source_and_installation_survive_draft_reload(): void
    {
        $oil = $this->part(['sku' => 'OIL-2', 'name' => 'Oli', 'hj1' => 50000, 'hj4' => 60000, 'service_price' => 10000]);
        $tire = $this->part(['sku' => 'TIRE-2', 'name' => 'Ban', 'hj1' => 37000, 'hj4' => 0, 'service_price' => 0]);

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj1',
            'items' => [
                [
                    'type' => 'part', 'id' => $oil->id, 'quantity' => 2, 'discount_percent' => 0,
                    'price_source' => 'hj4',
                    'installation' => ['quantity' => 1, 'discount_percent' => 0, 'is_manual_price' => false],
                ],
                ['type' => 'part', 'id' => $tire->id, 'quantity' => 1, 'discount_percent' => 0, 'price_source' => 'hj1'],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $this->putJson('/sales/drafts/'.$sale->id, [
            'price_source' => 'hj1',
            'items' => [
                [
                    'type' => 'part', 'id' => $oil->id, 'quantity' => 2, 'discount_percent' => 0,
                    'price_source' => 'hj4',
                    'installation' => ['quantity' => 1, 'discount_percent' => 0, 'is_manual_price' => false],
                ],
                ['type' => 'part', 'id' => $tire->id, 'quantity' => 1, 'discount_percent' => 0, 'price_source' => 'hj1'],
            ],
        ])->assertOk()
            ->assertJsonPath('items.0.price_source', 'hj4')
            ->assertJsonPath('items.0.installation.quantity', 1)
            ->assertJsonPath('items.1.price_source', 'hj1')
            ->assertJsonPath('items.1.installation', null);

        $this->get('/sales/'.$sale->id.'/edit')
            ->assertOk()
            ->assertSee('sale-line-price-source-', false)
            ->assertSee('"price_source":"hj4"', false)
            ->assertSee('"price_source":"hj1"', false);
    }

    public function test_changing_one_line_source_does_not_rewrite_other_lines(): void
    {
        $oil = $this->part(['sku' => 'OIL-3', 'name' => 'Oli', 'hj1' => 50000, 'hj4' => 60000, 'service_price' => 10000]);
        $tire = $this->part(['sku' => 'TIRE-3', 'name' => 'Ban', 'hj1' => 37000, 'hj4' => 0, 'service_price' => 0]);

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj1',
            'items' => [
                [
                    'type' => 'part', 'id' => $oil->id, 'quantity' => 1, 'discount_percent' => 0,
                    'price_source' => 'hj4',
                    'installation' => ['quantity' => 1, 'discount_percent' => 0, 'is_manual_price' => false],
                ],
                ['type' => 'part', 'id' => $tire->id, 'quantity' => 1, 'discount_percent' => 0, 'price_source' => 'hj1'],
            ],
        ])->assertOk();
        $sale = Sale::firstOrFail();

        $this->putJson('/sales/drafts/'.$sale->id, [
            'price_source' => 'hj4',
            'items' => [
                ['type' => 'part', 'id' => $oil->id, 'quantity' => 1, 'discount_percent' => 0, 'price_source' => 'hj1'],
                ['type' => 'part', 'id' => $tire->id, 'quantity' => 1, 'discount_percent' => 0, 'price_source' => 'hj1'],
            ],
        ])->assertOk()->assertJsonPath('total', 87000);

        $this->assertSame(2, $sale->items()->count());
        $this->assertSame('hj1', $sale->items()->where('spare_part_id', $oil->id)->firstOrFail()->price_source);
        $this->assertNull($sale->items()->where('spare_part_id', $oil->id)->firstOrFail()->installation_quantity);
    }

    public function test_customer_default_hj_price_is_used_and_each_line_can_override_it(): void
    {
        $part = $this->part(['hj1' => 50000, 'hj4' => 60000, 'service_price' => 10000]);
        $list = PriceList::create(['code' => 'SPESIAL', 'name' => 'Spesial', 'is_active' => true, 'is_default' => false]);
        PriceListItem::create(['price_list_id' => $list->id, 'item_type' => 'part', 'spare_part_id' => $part->id, 'price' => 42000]);
        $customer = Customer::create([
            'name' => 'Bambang',
            'price_list_id' => $list->id,
            'default_price_source' => 'hj3',
        ]);

        $this->get('/sales/create')->assertOk()
            ->assertSee('Harga default barang baru', false)
            ->assertSee('data-default-price-source="hj3"', false)
            ->assertSee((string) $customer->id, false);

        $this->postJson('/sales/drafts', [
            'customer_id' => $customer->id,
            'price_source' => 'hj3',
            'items' => [
                ['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0],
                [
                    'type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0,
                    'price_source' => 'hj4',
                    'installation' => ['quantity' => 1, 'discount_percent' => 0, 'is_manual_price' => false],
                ],
            ],
        ])->assertOk()->assertJsonPath('total', 105000);

        $sale = Sale::firstOrFail();
        $sources = $sale->items()->whereNull('parent_sale_item_id')->pluck('price_source')->all();
        $this->assertContains('hj3', $sources);
        $this->assertContains('hj4', $sources);
    }

    public function test_form_uses_text_inputs_for_money_and_discount_and_no_number_inputs(): void
    {
        $this->get('/sales/create')
            ->assertOk()
            ->assertSee('id="amountPaid" name="paid" type="text" inputmode="decimal"', false)
            ->assertSee('parseDecimal', false)
            ->assertSee('sale-line-price-source-', false)
            ->assertSee('priceFallbackNote', false)
            ->assertSee('harga jual umum', false)
            ->assertSee('value="hj5"', false)
            ->assertSee('formatMoneyInput', false)
            ->assertSee('parseMoneyInput', false)
            ->assertSee('Subtotal pemasangan', false)
            ->assertSee('Draft tersimpan otomatis', false)
            ->assertSee('id="autosaveToast"', false)
            ->assertDontSee('id="saveDraftButton"', false)
            ->assertDontSee('type="number"', false);
    }
}
