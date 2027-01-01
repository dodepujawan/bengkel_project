<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\Sale;
use App\Models\Service;
use App\Models\SparePart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesPriceSourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function part(array $attributes = []): SparePart
    {
        return SparePart::create(array_merge([
            'sku' => 'PS-'.uniqid(),
            'name' => 'Barang harga',
            'unit' => 'pcs',
            'stock' => 10,
            'minimum_stock' => 0,
            'purchase_price' => 10000,
            'selling_price' => 50000,
            'hj1' => 50000,
            'hj2' => 45000,
            'hj3' => 40000,
            'hj4' => 60000,
            'service_price' => 10000,
        ], $attributes));
    }

    private function specialList(array $items = []): PriceList
    {
        $list = PriceList::create(['code' => 'spesial-'.uniqid(), 'name' => 'Harga Bengkel A', 'is_active' => true]);
        foreach ($items as $type => $price) {
            PriceListItem::create([
                'price_list_id' => $list->id,
                'item_type' => str_starts_with($type, 'part') ? 'part' : 'service',
                'spare_part_id' => str_starts_with($type, 'part') ? (int) substr($type, 4) : null,
                'service_id' => str_starts_with($type, 'service') ? (int) substr($type, 7) : null,
                'price' => $price,
            ]);
        }

        return $list;
    }

    private function draft(array $payload): Sale
    {
        $this->postJson('/sales/drafts', $payload)->assertOk();

        return Sale::query()->latest('id')->firstOrFail();
    }

    public function test_customer_default_hj_source_wins_over_legacy_special_list(): void
    {
        $part = $this->part();
        $list = $this->specialList(['part'.$part->id => 42000]);
        $customer = Customer::create([
            'name' => 'Bengkel A',
            'price_list_id' => $list->id,
            'default_price_source' => 'hj3',
        ]);

        $this->get('/sales/create')
            ->assertOk()
            ->assertSee('data-default-price-source="hj3"', false)
            ->assertDontSee('Harga Khusus - Harga Bengkel A');

        $sale = $this->draft([
            'customer_id' => $customer->id,
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);

        $this->assertSame('hj3', $sale->price_source);
        $this->assertSame('40000.00', $sale->items()->firstOrFail()->unit_price);
    }

    public function test_customer_without_special_list_defaults_to_hj1(): void
    {
        $part = $this->part();

        $this->get('/sales/create')
            ->assertOk()
            ->assertDontSee('<option value="customer"', false)
            ->assertSee('<option value="hj5"', false);

        $sale = $this->draft([
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);

        $this->assertSame('hj1', $sale->price_source);
        $this->assertSame('50000.00', $sale->items()->firstOrFail()->unit_price);
    }

    public function test_customer_linked_only_to_default_list_is_not_special(): void
    {
        $part = $this->part();
        $default = PriceList::query()->where('is_default', true)->firstOrFail();
        $customer = Customer::create(['name' => 'Umum', 'price_list_id' => $default->id]);

        $this->get('/sales/create')->assertDontSee('<option value="customer"', false);
        $sale = $this->draft([
            'customer_id' => $customer->id,
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);

        $this->assertSame('hj1', $sale->price_source);
    }

    public function test_customer_mode_uses_special_price_and_fallback(): void
    {
        $partA = $this->part(['sku' => 'PS-A']);
        $partB = $this->part(['sku' => 'PS-B', 'hj1' => 33000]);
        $list = $this->specialList(['part'.$partA->id => 42000]);
        $customer = Customer::create(['name' => 'Bengkel A', 'price_list_id' => $list->id]);

        $sale = $this->draft([
            'customer_id' => $customer->id,
            'price_source' => 'customer',
            'items' => [
                ['type' => 'part', 'id' => $partA->id, 'quantity' => 1, 'discount_percent' => 0],
                ['type' => 'part', 'id' => $partB->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ]);

        $prices = $sale->items()->orderBy('id')->pluck('unit_price')->all();
        $this->assertSame(['42000.00', '33000.00'], $prices);
    }

    public function test_hj_source_overrides_customer_special_list(): void
    {
        $part = $this->part();
        $list = $this->specialList(['part'.$part->id => 42000]);
        $customer = Customer::create(['name' => 'Bengkel A', 'price_list_id' => $list->id]);

        $sale = $this->draft([
            'customer_id' => $customer->id,
            'price_source' => 'hj2',
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);

        $this->assertSame('hj2', $sale->price_source);
        $this->assertSame('45000.00', $sale->items()->firstOrFail()->unit_price);
    }

    public function test_service_price_unchanged_when_hj_source_changes(): void
    {
        $service = Service::create(['code' => 'JS-'.uniqid(), 'name' => 'Jasa', 'price' => 15000]);

        $first = $this->draft([
            'price_source' => 'hj1',
            'items' => [['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);
        $second = $this->draft([
            'price_source' => 'hj4',
            'items' => [['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);

        $this->assertSame('15000.00', $first->items()->firstOrFail()->unit_price);
        $this->assertSame('15000.00', $second->items()->firstOrFail()->unit_price);
    }

    public function test_catalog_search_and_draft_save_use_same_resolver(): void
    {
        $part = $this->part();
        $list = $this->specialList(['part'.$part->id => 42000]);
        $customer = Customer::create(['name' => 'Bengkel A', 'price_list_id' => $list->id]);

        $this->getJson('/sales/catalog/search?'.http_build_query([
            'q' => $part->sku,
            'type' => 'part',
            'exact' => 1,
            'customer_id' => $customer->id,
            'price_source' => 'customer',
        ]))->assertOk()->assertJsonFragment(['price' => 42000.0]);

        $sale = $this->draft([
            'customer_id' => $customer->id,
            'price_source' => 'customer',
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);
        $this->assertSame('42000.00', $sale->items()->firstOrFail()->unit_price);
    }

    public function test_draft_reload_retains_price_source(): void
    {
        $part = $this->part();
        $sale = $this->draft([
            'price_source' => 'hj3',
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);

        $this->get('/sales/'.$sale->id.'/edit')
            ->assertOk()
            ->assertSee('value="hj3" selected', false);
    }

    public function test_hj4_splits_total_into_parent_part_and_installation_child(): void
    {
        $part = $this->part(['hj4' => 60000, 'service_price' => 10000]);

        $sale = $this->draft([
            'price_source' => 'hj4',
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);

        $this->assertCount(2, $sale->items);
        $parent = $sale->items()->whereNull('parent_sale_item_id')->firstOrFail();
        $child = $sale->items()->whereNotNull('parent_sale_item_id')->firstOrFail();
        $this->assertSame('50000.00', $parent->unit_price);
        $this->assertSame('10000.00', $child->unit_price);
        $this->assertSame('60000.00', $sale->total);
    }

    public function test_hj4_empty_uses_hj1_plus_service_price_split_into_two_rows(): void
    {
        $part = $this->part(['hj4' => 0, 'hj1' => 50000, 'service_price' => 10000]);

        $sale = $this->draft([
            'price_source' => 'hj4',
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);

        $this->assertCount(2, $sale->items);
        $this->assertSame('50000.00', $sale->items()->whereNull('parent_sale_item_id')->firstOrFail()->unit_price);
        $this->assertSame('10000.00', $sale->items()->whereNotNull('parent_sale_item_id')->firstOrFail()->unit_price);
        $this->assertSame('60000.00', $sale->total);
    }

    public function test_old_draft_manual_price_is_preserved_on_autosave(): void
    {
        $part = $this->part();
        $sale = $this->draft([
            'price_source' => 'hj1',
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);
        $sale->items()->first()->update(['is_manual_price' => true, 'unit_price' => 77777]);

        $this->putJson('/sales/drafts/'.$sale->id, [
            'price_source' => 'hj2',
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0]],
        ])->assertOk();

        $item = $sale->items()->firstOrFail();
        $this->assertSame('77777.00', $item->unit_price);
        $this->assertTrue((bool) $item->is_manual_price);
    }
}
