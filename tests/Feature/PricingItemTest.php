<?php

namespace Tests\Feature;

use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\Service;
use App\Models\SparePart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingItemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_saved_price_can_be_edited_without_duplicate_row(): void
    {
        $list = PriceList::create(['code' => 'bambang', 'name' => 'Harga Bambang', 'is_active' => true]);
        $part = SparePart::create([
            'sku' => 'PRC-1', 'name' => 'Barang', 'unit' => 'pcs', 'stock' => 1,
            'purchase_price' => 1000, 'selling_price' => 20000, 'hj1' => 20000,
        ]);
        PriceListItem::create([
            'price_list_id' => $list->id,
            'item_type' => 'part',
            'spare_part_id' => $part->id,
            'price' => 15000,
        ]);

        $this->post(route('pricing.items.update', $list), [
            'item_type' => 'part',
            'item_id' => $part->id,
            'price' => 17000,
        ])->assertRedirect();

        $this->assertSame(1, $list->items()->count());
        $this->assertSame(17000.0, (float) $list->items()->firstOrFail()->price);
        $this->get(route('pricing.index'))
            ->assertOk()
            ->assertSee('17000', false)
            ->assertSee('data-edit-price', false);
    }

    public function test_saved_price_can_be_deleted(): void
    {
        $list = PriceList::create(['code' => 'bambang', 'name' => 'Harga Bambang', 'is_active' => true]);
        $service = Service::create(['code' => 'JS-1', 'name' => 'Jasa', 'price' => 30000]);
        $item = PriceListItem::create([
            'price_list_id' => $list->id,
            'item_type' => 'service',
            'service_id' => $service->id,
            'price' => 25000,
        ]);

        $this->delete(route('pricing.items.destroy', [$list, $item]))->assertRedirect();

        $this->assertSame(0, $list->items()->count());
    }

    public function test_item_from_other_list_cannot_be_deleted(): void
    {
        $list = PriceList::create(['code' => 'a', 'name' => 'A', 'is_active' => true]);
        $other = PriceList::create(['code' => 'b', 'name' => 'B', 'is_active' => true]);
        $service = Service::create(['code' => 'JS-1', 'name' => 'Jasa', 'price' => 30000]);
        $item = PriceListItem::create([
            'price_list_id' => $other->id,
            'item_type' => 'service',
            'service_id' => $service->id,
            'price' => 25000,
        ]);

        $this->delete(route('pricing.items.destroy', [$list, $item]))->assertNotFound();
        $this->assertSame(1, $other->items()->count());
    }
}
