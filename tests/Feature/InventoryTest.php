<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_dashboard_displays_inventory_and_low_stock_count(): void
    {
        SparePart::create([
            'sku' => 'FILTER-001',
            'name' => 'Filter oli',
            'unit' => 'pcs',
            'stock' => 2,
            'minimum_stock' => 3,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Filter oli')
            ->assertSee('Perlu restok')
            ->assertSee('Master')
            ->assertSee('Transaksi')
            ->assertSee('Laporan')
            ->assertSee('Utility');
    }

    public function test_new_part_records_initial_stock_as_a_movement(): void
    {
        $category = Category::create(['name' => 'Filter']);

        $this->post('/parts', [
            'sku' => 'FILTER-001',
            'name' => 'Filter oli',
            'unit' => 'pcs',
            'initial_stock' => 7,
            'minimum_stock' => 2,
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'category_id' => $category->id,
        ])->assertRedirect('/');

        $part = SparePart::where('sku', 'FILTER-001')->firstOrFail();
        $this->assertSame(7, $part->stock);
        $this->assertDatabaseHas('stock_movements', [
            'spare_part_id' => $part->id,
            'type' => 'masuk',
            'quantity' => 7,
            'stock_before' => 0,
            'stock_after' => 7,
            'reference' => 'Saldo awal',
        ]);
    }

    public function test_stock_out_cannot_reduce_stock_below_zero(): void
    {
        $part = SparePart::create([
            'sku' => 'PAD-001',
            'name' => 'Kampas rem',
            'unit' => 'pcs',
            'stock' => 2,
            'minimum_stock' => 1,
            'purchase_price' => 20000,
            'selling_price' => 30000,
        ]);

        $this->from('/')->post("/parts/{$part->id}/movements", [
            'type' => 'keluar',
            'quantity' => 3,
            'reference' => 'WO-001',
        ])->assertRedirect('/')
            ->assertSessionHasErrors('quantity');

        $this->assertSame(2, $part->fresh()->stock);
        $this->assertSame(0, StockMovement::count());
    }

    public function test_stock_in_and_stock_take_update_the_ledger(): void
    {
        $part = SparePart::create([
            'sku' => 'OIL-001',
            'name' => 'Oli mesin',
            'unit' => 'botol',
            'stock' => 4,
            'minimum_stock' => 1,
            'purchase_price' => 50000,
            'selling_price' => 65000,
        ]);

        $this->post("/parts/{$part->id}/movements", ['type' => 'masuk', 'quantity' => 6]);
        $this->assertSame(10, $part->fresh()->stock);

        $this->post("/parts/{$part->id}/movements", ['type' => 'opname', 'quantity' => 8]);
        $this->assertSame(8, $part->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'spare_part_id' => $part->id,
            'type' => 'opname',
            'quantity' => 2,
            'stock_before' => 10,
            'stock_after' => 8,
        ]);
    }

    public function test_category_can_be_created_edited_and_deleted(): void
    {
        $this->post('/categories', ['name' => 'Mesin'])->assertRedirect('/');
        $category = Category::where('name', 'Mesin')->firstOrFail();
        $part = SparePart::create([
            'sku' => 'ENG-001',
            'name' => 'Busi',
            'unit' => 'pcs',
            'stock' => 4,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'category_id' => $category->id,
        ]);

        $this->put("/categories/{$category->id}", ['name' => 'Komponen mesin'])->assertRedirect('/');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Komponen mesin']);
        $this->assertSame($category->id, $part->fresh()->category_id);

        $this->delete("/categories/{$category->id}")->assertRedirect('/');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertNull($part->fresh()->category_id);
    }

    public function test_category_name_must_be_unique_when_editing(): void
    {
        $category = Category::create(['name' => 'Mesin']);
        Category::create(['name' => 'Kelistrikan']);

        $this->from('/')->put("/categories/{$category->id}", ['name' => 'Kelistrikan'])
            ->assertRedirect('/')
            ->assertSessionHasErrors('name');

        $this->assertSame('Mesin', $category->fresh()->name);
    }
}
