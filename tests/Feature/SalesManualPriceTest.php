<?php

namespace Tests\Feature;

use App\Models\AccountingSetting;
use App\Models\Customer;
use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\Sale;
use App\Models\Service;
use App\Models\SparePart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesManualPriceTest extends TestCase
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

    private function part(array $attributes = []): SparePart
    {
        return SparePart::create(array_merge([
            'sku' => 'MAN-'.uniqid(),
            'name' => 'Barang manual',
            'unit' => 'pcs',
            'stock' => 20,
            'minimum_stock' => 0,
            'purchase_price' => 10000,
            'selling_price' => 50000,
            'hj1' => 50000,
            'hj2' => 45000,
        ], $attributes));
    }

    private function line(SparePart $part, array $extra = []): array
    {
        return array_merge([
            'type' => 'part',
            'id' => $part->id,
            'quantity' => 1,
            'discount_percent' => 0,
        ], $extra);
    }

    public function test_manual_price_can_be_saved_and_reloaded(): void
    {
        $part = $this->part();
        $this->postJson('/sales/drafts', [
            'price_source' => 'hj1',
            'items' => [$this->line($part, ['is_manual_price' => true, 'unit_price' => 42000])],
        ])->assertOk()->assertJsonPath('items.0.price', 42000)
            ->assertJsonPath('items.0.source_price', 50000)
            ->assertJsonPath('items.0.is_manual_price', true);

        $sale = Sale::firstOrFail();
        $item = $sale->items()->firstOrFail();
        $this->assertSame('42000.00', $item->unit_price);
        $this->assertTrue((bool) $item->is_manual_price);

        $this->get('/sales/'.$sale->id.'/edit')
            ->assertOk()
            ->assertSee('"is_manual_price":true', false)
            ->assertSee('"source_price":50000', false);
    }

    public function test_manual_price_changes_subtotal_and_total(): void
    {
        $part = $this->part();
        $this->postJson('/sales/drafts', [
            'price_source' => 'hj1',
            'items' => [$this->line($part, [
                'quantity' => 2,
                'discount_percent' => 10,
                'is_manual_price' => true,
                'unit_price' => 40000,
            ])],
        ])->assertOk()->assertJsonPath('total', 72000);

        $item = Sale::firstOrFail()->items()->firstOrFail();
        $this->assertSame('40000.00', $item->unit_price);
        $this->assertSame('72000.00', $item->subtotal);
        $this->assertSame('8000.00', $item->discount_amount);
    }

    public function test_negative_too_large_and_invalid_manual_price_are_rejected(): void
    {
        $part = $this->part();
        foreach ([-1, 1000000000000, 'abc'] as $badPrice) {
            $this->postJson('/sales/drafts', [
                'price_source' => 'hj1',
                'items' => [$this->line($part, ['is_manual_price' => true, 'unit_price' => $badPrice])],
            ])->assertStatus(422);
        }
        $this->assertSame(0, Sale::count());
        $this->assertSame(0, AccountingSetting::count());
    }

    public function test_client_price_for_non_manual_line_is_ignored(): void
    {
        $part = $this->part();
        $this->postJson('/sales/drafts', [
            'price_source' => 'hj1',
            'items' => [$this->line($part, ['unit_price' => 1])],
        ])->assertOk();

        $this->assertSame('50000.00', Sale::firstOrFail()->items()->firstOrFail()->unit_price);
    }

    public function test_reset_manual_returns_to_source_price(): void
    {
        $part = $this->part();
        $this->postJson('/sales/drafts', [
            'price_source' => 'hj2',
            'items' => [$this->line($part, ['is_manual_price' => true, 'unit_price' => 42000])],
        ])->assertOk();
        $sale = Sale::firstOrFail();

        $this->putJson('/sales/drafts/'.$sale->id, [
            'price_source' => 'hj2',
            'items' => [$this->line($part, ['is_manual_price' => false])],
        ])->assertOk()->assertJsonPath('items.0.price', 45000)
            ->assertJsonPath('items.0.is_manual_price', false);

        $this->assertSame('45000.00', $sale->items()->firstOrFail()->unit_price);
    }

    public function test_changing_source_does_not_overwrite_manual_but_recalculates_other_lines(): void
    {
        $partA = $this->part(['sku' => 'MAN-A']);
        $partB = $this->part(['sku' => 'MAN-B']);

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj1',
            'items' => [
                $this->line($partA, ['is_manual_price' => true, 'unit_price' => 42000]),
                $this->line($partB),
            ],
        ])->assertOk();
        $sale = Sale::firstOrFail();

        $this->putJson('/sales/drafts/'.$sale->id, [
            'price_source' => 'hj2',
            'items' => [
                $this->line($partA, ['is_manual_price' => true, 'unit_price' => 42000]),
                $this->line($partB),
            ],
        ])->assertOk();

        $prices = $sale->items()->orderBy('id')->pluck('unit_price')->all();
        $this->assertSame(['42000.00', '45000.00'], $prices);
    }

    public function test_manual_price_edit_does_not_change_master_price_list_or_sparepart(): void
    {
        $part = $this->part();
        $list = PriceList::create(['code' => 'spesial', 'name' => 'Harga Spesial', 'is_active' => true]);
        PriceListItem::create([
            'price_list_id' => $list->id,
            'item_type' => 'part',
            'spare_part_id' => $part->id,
            'price' => 44000,
        ]);
        $customer = Customer::create(['name' => 'Bengkel', 'price_list_id' => $list->id]);

        $this->postJson('/sales/drafts', [
            'customer_id' => $customer->id,
            'price_source' => 'customer',
            'items' => [$this->line($part, ['is_manual_price' => true, 'unit_price' => 42000])],
        ])->assertOk();

        $this->assertSame(44000.0, (float) $list->items()->firstOrFail()->price);
        $this->assertSame(50000, (int) $part->fresh()->hj1);
    }

    public function test_old_invoice_keeps_snapshot_after_master_price_changes(): void
    {
        $part = $this->part();
        $this->initializeAccounting([$part->id => 10000]);
        $this->postJson('/sales/drafts', [
            'payment_method' => 'cash',
            'paid' => 42000,
            'price_source' => 'hj1',
            'items' => [$this->line($part, ['is_manual_price' => true, 'unit_price' => 42000])],
        ])->assertOk();
        $sale = Sale::firstOrFail();
        $this->postJson(route('sales.finish', $sale), [
            'payment_method' => 'cash',
            'paid' => 42000,
        ])->assertOk();

        $part->update(['hj1' => 99999]);
        $this->assertSame('42000.00', $sale->items()->firstOrFail()->unit_price);
        $this->assertSame('42000.00', $sale->fresh()->total);
    }
}
