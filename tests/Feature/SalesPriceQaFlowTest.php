<?php

namespace Tests\Feature;

use App\Services\FifoInventoryService;
use App\Models\Customer;
use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\Sale;
use App\Models\Service;
use App\Models\SparePart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesPriceQaFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
        $this->post(route('accounting.opening.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 0, 'bank' => 0, 'receivables' => 0, 'payables' => 0, 'stock_costs' => [],
        ])->assertRedirect(route('accounting.index'));
    }

    private function part(array $attributes): SparePart
    {
        return SparePart::create(array_merge([
            'unit' => 'pcs', 'stock' => 20, 'minimum_stock' => 0, 'purchase_price' => 10000,
            'selling_price' => 50000, 'hj1' => 50000, 'hj2' => 45000, 'hj3' => 40000,
            'hj4' => 60000, 'service_price' => 10000,
        ], $attributes));
    }

    private function draft(array $payload): Sale
    {
        $this->postJson('/sales/drafts', $payload)->assertOk();

        return Sale::query()->latest('id')->firstOrFail();
    }

    private function putDraft(Sale $sale, array $payload): Sale
    {
        $this->putJson('/sales/drafts/'.$sale->id, $payload)->assertOk();

        return $sale->fresh();
    }

    public function test_full_price_qa_flow(): void
    {
        $partA = $this->part(['sku' => 'QA-A', 'name' => 'Barang A']);
        $partB = $this->part(['sku' => 'QA-B', 'name' => 'Barang B', 'hj1' => 30000, 'hj2' => 27000, 'selling_price' => 30000]);
        foreach ([$partA, $partB] as $part) {
            app(FifoInventoryService::class)->receive($part->id, 'purchase', $part->id, $part->stock, $part->stock * 10000);
        }
        $service = Service::create(['code' => 'QA-JASA', 'name' => 'Jasa', 'price' => 15000]);

        $emptyList = PriceList::create(['code' => 'kosong', 'name' => 'List Kosong', 'is_active' => true]);
        $list = PriceList::create(['code' => 'bambang', 'name' => 'Harga Bambang', 'is_active' => true]);
        PriceListItem::create([
            'price_list_id' => $list->id, 'item_type' => 'part',
            'spare_part_id' => $partA->id, 'price' => 42000,
        ]);

        $noList = Customer::create(['name' => 'Tanpa List']);
        $withEmpty = Customer::create(['name' => 'List Kosong', 'price_list_id' => $emptyList->id]);
        $bambang = Customer::create(['name' => 'Bambang', 'price_list_id' => $list->id]);

        $this->get('/sales/create')
            ->assertOk()
            ->assertSee('id="sale-price-source"', false)
            ->assertSee('id="sale-customer-select"', false)
            ->assertSee('Sumber harga default:', false)
            ->assertDontSee('<option value="5"', false);

        $sale = $this->draft([
            'customer_id' => $bambang->id,
            'price_source' => 'customer',
            'items' => [
                ['type' => 'part', 'id' => $partA->id, 'quantity' => 1, 'discount_percent' => 0],
                ['type' => 'part', 'id' => $partB->id, 'quantity' => 1, 'discount_percent' => 0],
                ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ]);
        $this->assertSame('customer', $sale->price_source);
        $this->assertSame(['42000.00', '30000.00', '15000.00'], $sale->items()->orderBy('id')->pluck('unit_price')->all());

        $sale = $this->putDraft($sale, [
            'customer_id' => $bambang->id,
            'price_source' => 'hj2',
            'items' => [
                ['type' => 'part', 'id' => $partA->id, 'quantity' => 1, 'discount_percent' => 0],
                ['type' => 'part', 'id' => $partB->id, 'quantity' => 1, 'discount_percent' => 0],
                ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ]);
        $this->assertSame('hj2', $sale->price_source);
        $this->assertSame(['45000.00', '27000.00', '15000.00'], $sale->items()->orderBy('id')->pluck('unit_price')->all());

        $sale = $this->putDraft($sale, [
            'customer_id' => $bambang->id,
            'price_source' => 'hj2',
            'items' => [
                ['type' => 'part', 'id' => $partA->id, 'quantity' => 1, 'discount_percent' => 0,
                    'is_manual_price' => true, 'unit_price' => 40000],
                ['type' => 'part', 'id' => $partB->id, 'quantity' => 1, 'discount_percent' => 0],
                ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ]);
        $this->assertSame('40000.00', $sale->items()->orderBy('id')->first()->unit_price);
        $this->assertTrue((bool) $sale->items()->orderBy('id')->first()->is_manual_price);

        $sale = $this->putDraft($sale, [
            'customer_id' => $bambang->id,
            'price_source' => 'hj2',
            'items' => [
                ['type' => 'part', 'id' => $partA->id, 'quantity' => 1, 'discount_percent' => 0, 'is_manual_price' => false],
                ['type' => 'part', 'id' => $partB->id, 'quantity' => 1, 'discount_percent' => 0],
                ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ]);
        $this->assertSame('45000.00', $sale->items()->orderBy('id')->first()->unit_price);
        $this->assertFalse((bool) $sale->items()->orderBy('id')->first()->is_manual_price);

        $sale = $this->putDraft($sale, [
            'customer_id' => $bambang->id,
            'price_source' => 'hj2',
            'items' => [
                ['type' => 'part', 'id' => $partA->id, 'quantity' => 1, 'discount_percent' => 0],
                ['type' => 'part', 'id' => $partB->id, 'quantity' => 1, 'discount_percent' => 0,
                    'is_manual_price' => true, 'unit_price' => 26000],
                ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0],
            ],
        ]);
        $this->get('/sales/'.$sale->id.'/edit')
            ->assertOk()
            ->assertSee('"is_manual_price":true', false)
            ->assertSee('"source_price":27000', false);

        $this->postJson(route('sales.finish', $sale), ['payment_method' => 'cash', 'paid' => $sale->total])
            ->assertOk();
        $this->assertSame('finished', $sale->fresh()->status);

        $partA->update(['hj2' => 99999]);
        $list->items()->first()->update(['price' => 88888]);
        $this->assertSame('45000.00', $sale->items()->orderBy('id')->first()->unit_price);
        $this->assertSame('86000.00', $sale->fresh()->total);

        $other = $this->draft([
            'customer_id' => $noList->id,
            'items' => [['type' => 'part', 'id' => $partA->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);
        $this->assertSame('hj1', $other->price_source);
        $this->assertSame('50000.00', $other->items()->first()->unit_price);

        $third = $this->draft([
            'customer_id' => $withEmpty->id,
            'items' => [['type' => 'part', 'id' => $partA->id, 'quantity' => 1, 'discount_percent' => 0]],
        ]);
        $this->assertSame('hj1', $third->price_source);
    }
}
