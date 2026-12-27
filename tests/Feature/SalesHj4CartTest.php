<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\SparePart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesHj4CartTest extends TestCase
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
            'sku' => 'HJ4-'.uniqid(),
            'name' => 'Barang HJ4',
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

    public function test_hj4_catalog_returns_component_prices_with_hj1_as_indicator(): void
    {
        $part = $this->part();

        $this->getJson('/sales/catalog/search?q='.$part->sku.'&exact=1&price_source=hj4')
            ->assertOk()
            ->assertJsonPath('0.price', 50000)
            ->assertJsonPath('0.goods_unit_price', 50000)
            ->assertJsonPath('0.installation_unit_price', 10000)
            ->assertJsonPath('0.service_price', 10000)
            ->assertJsonPath('0.hj1', 50000)
            ->assertJsonPath('0.hj4', 60000)
            ->assertJsonPath('0.indicator_mismatch', false);
    }

    public function test_hj1_catalog_keeps_full_hj_price_without_splitting(): void
    {
        $part = $this->part(['hj4' => 90000, 'service_price' => 10000]);

        $this->getJson('/sales/catalog/search?q='.$part->sku.'&exact=1&price_source=hj1')
            ->assertOk()
            ->assertJsonPath('0.price', 50000)
            ->assertJsonPath('0.goods_unit_price', 80000)
            ->assertJsonPath('0.hj4', 90000);
    }

    public function test_mismatched_hj1_is_only_an_indicator_and_does_not_block_hj4(): void
    {
        $part = $this->part(['hj1' => 0, 'selling_price' => 0, 'hj4' => 59000, 'service_price' => 25000]);

        $this->getJson('/sales/catalog/search?q='.$part->sku.'&exact=1&price_source=hj4')
            ->assertOk()
            ->assertJsonPath('0.price', 34000)
            ->assertJsonPath('0.goods_unit_price', 34000)
            ->assertJsonPath('0.installation_unit_price', 25000)
            ->assertJsonPath('0.hj1', 0)
            ->assertJsonPath('0.indicator_mismatch', true);
    }

    public function test_empty_hj4_uses_hj1_fallback_without_installation_charge(): void
    {
        $part = $this->part(['hj4' => 0, 'service_price' => 0]);

        $this->getJson('/sales/catalog/search?q='.$part->sku.'&exact=1&price_source=hj4')
            ->assertOk()
            ->assertJsonPath('0.price', 50000)
            ->assertJsonPath('0.goods_unit_price', 50000)
            ->assertJsonPath('0.installation_unit_price', 0)
            ->assertJsonPath('0.indicator_mismatch', false);
    }

    public function test_zero_hj4_component_is_returned_as_zero_for_ui_to_block(): void
    {
        $part = $this->part(['hj1' => 0, 'selling_price' => 0, 'hj4' => 0, 'service_price' => 0]);

        $this->getJson('/sales/catalog/search?q='.$part->sku.'&exact=1&price_source=hj4')
            ->assertOk()
            ->assertJsonPath('0.price', 0)
            ->assertJsonPath('0.installation_unit_price', 0);
    }

    public function test_draft_payload_and_edit_view_carry_hj4_components(): void
    {
        $part = $this->part();
        $this->postJson('/sales/drafts', [
            'price_source' => 'hj4',
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 2, 'discount_percent' => 0]],
        ])->assertOk();

        $sale = Sale::query()->latest('id')->firstOrFail();
        $payload = [
            'price_source' => 'hj4',
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 2, 'discount_percent' => 0]],
        ];

        $this->putJson('/sales/drafts/'.$sale->id, $payload)
            ->assertOk()
            ->assertJsonPath('items.0.price', 50000)
            ->assertJsonPath('items.0.goods_unit_price', 50000)
            ->assertJsonPath('items.0.installation_unit_price', 10000)
            ->assertJsonPath('items.0.installation.unit_price', 10000)
            ->assertJsonPath('items.0.indicator_mismatch', false);

        $this->get('/sales/'.$sale->id.'/edit')
            ->assertOk()
            ->assertSee('"service_price":10000', false)
            ->assertSee('"installation_unit_price":10000', false)
            ->assertSee('"indicator_mismatch":false', false);
    }

    public function test_sales_create_exposes_installation_controls_and_indicator_notice(): void
    {
        $this->get('/sales/create')
            ->assertOk()
            ->assertSee('id="hj4Notice"', false)
            ->assertSee('sale-install-price-', false)
            ->assertSee('sale-line-remove-', false);
    }
}
