<?php

namespace Tests\Feature;

use App\Models\InventoryCostLayer;
use App\Models\OpeningStockBatch;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItemFifoAllocation;
use App\Models\SparePart;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FifoNoPendingRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function initializeAccounting(string $startDate): void
    {
        $this->post(route('accounting.opening.store'), [
            'start_date' => $startDate,
            'cash' => 0,
            'bank' => 0,
            'receivables' => 0,
            'payables' => 0,
            'stock_costs' => [],
        ])->assertRedirect(route('accounting.index'));
    }

    private function purchase(Supplier $supplier, SparePart $part, int $quantity, int $unitCost): Purchase
    {
        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'tax_mode' => 'non_ppn',
            'items' => [['spare_part_id' => $part->id, 'quantity' => $quantity, 'unit_cost' => $unitCost, 'discount_percent' => 0]],
        ])->assertOk();
        $purchase = Purchase::query()->latest('id')->firstOrFail();
        $this->postJson(route('purchases.post', $purchase), [
            'payment_method' => 'credit',
            'paid' => 0,
        ])->assertOk();

        return $purchase;
    }

    private function draftSale(SparePart $part, int $quantity, int $unitPrice): Sale
    {
        $this->postJson('/sales/drafts', [
            'payment_method' => 'cash',
            'paid' => $quantity * $unitPrice,
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => $quantity, 'discount_percent' => 0]],
        ])->assertOk();

        return Sale::query()->latest('id')->firstOrFail();
    }

    public function test_posted_sale_hpp_is_unchanged_by_later_opening_and_next_sale_uses_opening_layer(): void
    {
        $startDate = now()->subDay()->toDateString();
        $this->initializeAccounting($startDate);
        $supplier = Supplier::create(['name' => 'Supplier T6']);
        $part = SparePart::create([
            'sku' => 'T6-001',
            'name' => 'Barang T6',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 10000,
            'selling_price' => 20000,
        ]);
        $this->purchase($supplier, $part, 2, 10000);

        $first = $this->draftSale($part, 1, 20000);
        $this->postJson(route('sales.finish', $first), ['payment_method' => 'cash', 'paid' => 20000])->assertOk();
        $this->assertSame('10000.00', $first->items()->firstOrFail()->cost_total);

        $this->post(route('accounting.opening-stock-batches.store'), [
            'lines' => [['part_id' => $part->id, 'quantity' => 3, 'unit_cost' => 15000]],
        ])->assertRedirect(route('accounting.opening-stock'));
        $this->post(route('accounting.opening-stock-batches.process', OpeningStockBatch::firstOrFail()))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasNoErrors();

        $this->assertSame('10000.00', $first->fresh()->items()->firstOrFail()->cost_total);
        $this->assertSame(1, SaleItemFifoAllocation::where('sale_item_id', $first->items()->firstOrFail()->id)->count());
        $this->assertSame(4, $part->fresh()->stock);

        $second = $this->draftSale($part, 2, 20000);
        $this->postJson(route('sales.finish', $second), ['payment_method' => 'cash', 'paid' => 40000])->assertOk();
        $this->assertSame('30000.00', $second->fresh()->items()->firstOrFail()->cost_total);
        $this->assertSame(2, $part->fresh()->stock);
        $this->assertSame(1, (int) InventoryCostLayer::where('spare_part_id', $part->id)->where('source_type', 'purchase')->value('quantity_remaining'));
    }

    public function test_sales_return_requires_posted_sale_and_purchase_return_reduces_purchase_layer(): void
    {
        $this->initializeAccounting(now()->toDateString());
        $supplier = Supplier::create(['name' => 'Supplier T7']);
        $part = SparePart::create([
            'sku' => 'T7-001',
            'name' => 'Barang T7',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 10000,
            'selling_price' => 20000,
        ]);
        $purchase = $this->purchase($supplier, $part, 5, 10000);
        $legacyPending = Sale::create([
            'number' => 'JL-LEGACY-1',
            'status' => 'finished',
            'payment_status' => 'PAID',
            'stock_status' => 'PENDING',
            'payment_method' => 'cash',
            'total' => 40000,
            'paid' => 40000,
            'change' => 0,
            'finished_at' => now(),
            'user_id' => auth()->id(),
        ]);
        $legacyItem = $legacyPending->items()->create([
            'item_type' => 'part',
            'spare_part_id' => $part->id,
            'code' => $part->sku,
            'name' => $part->name,
            'quantity' => 2,
            'unit_price' => 20000,
            'discount_percent' => 0,
            'discount_amount' => 0,
            'subtotal' => 40000,
        ]);

        $this->post(route('sales.returns.store', $legacyPending), [
            'return_date' => now()->toDateString(),
            'settlement_method' => 'cash',
            'items' => [['sale_item_id' => $legacyItem->id, 'quantity' => 1]],
        ])->assertSessionHasErrors('sale');

        $draft = $this->draftSale($part, 2, 20000);

        $this->postJson(route('sales.finish', $draft), ['payment_method' => 'cash', 'paid' => 40000])->assertOk();
        $this->post(route('sales.returns.store', $draft), [
            'return_date' => now()->toDateString(),
            'settlement_method' => 'cash',
            'items' => [['sale_item_id' => $draft->items()->firstOrFail()->id, 'quantity' => 1]],
        ])->assertRedirect();
        $this->assertSame(4, $part->fresh()->stock);
        $this->assertSame(4, (int) InventoryCostLayer::where('spare_part_id', $part->id)->sum('quantity_remaining'));
        $this->assertSame(3, (int) InventoryCostLayer::where('spare_part_id', $part->id)->where('source_type', 'purchase')->sum('quantity_remaining'));

        $this->post(route('purchases.returns.store', $purchase), [
            'return_date' => now()->toDateString(),
            'settlement_method' => 'supplier_credit',
            'items' => [['purchase_item_id' => $purchase->items()->firstOrFail()->id, 'quantity' => 1]],
        ])->assertRedirect();
        $this->assertSame(3, $part->fresh()->stock);
        $this->assertSame(3, (int) InventoryCostLayer::where('spare_part_id', $part->id)->sum('quantity_remaining'));
        $this->assertSame(2, (int) InventoryCostLayer::where('spare_part_id', $part->id)->where('source_type', 'purchase')->sum('quantity_remaining'));
    }

    public function test_no_force_posted_path_exists(): void
    {
        $routes = collect(app('router')->getRoutes()->getRoutes())->map(fn ($route) => (string) $route->getName());
        $this->assertFalse($routes->contains(fn ($name) => str_contains((string) $name, 'force')));
        $this->assertSame(1, substr_count((string) file_get_contents(app_path('Http/Controllers/SalesController.php')), "'stock_status' => 'POSTED'"));
        $this->assertStringNotContainsString('paksa', (string) file_get_contents(resource_path('views/sales/show.blade.php')));
    }

    public function test_only_one_of_two_sales_on_last_stock_unit_succeeds(): void
    {
        $this->initializeAccounting(now()->toDateString());
        $supplier = Supplier::create(['name' => 'Supplier T9']);
        $part = SparePart::create([
            'sku' => 'T9-001',
            'name' => 'Barang T9',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 10000,
            'selling_price' => 20000,
        ]);
        $this->purchase($supplier, $part, 1, 10000);
        $first = $this->draftSale($part, 1, 20000);
        $second = $this->draftSale($part, 1, 20000);

        $this->postJson(route('sales.finish', $first), ['payment_method' => 'cash', 'paid' => 20000])->assertOk();
        $this->postJson(route('sales.finish', $second), ['payment_method' => 'cash', 'paid' => 20000])
            ->assertUnprocessable()
            ->assertJsonPath('errors.items.0', 'Stok tidak mencukupi untuk Barang T9. Tambah stok dulu melalui Pembelian atau Saldo Awal.');

        $this->assertSame('POSTED', $first->fresh()->stock_status);
        $this->assertSame('draft', $second->fresh()->status);
        $this->assertSame(0, $part->fresh()->stock);
        $this->assertSame(0, (int) InventoryCostLayer::where('spare_part_id', $part->id)->sum('quantity_remaining'));
    }
}
