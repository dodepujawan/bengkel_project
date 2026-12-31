<?php

namespace Tests\Feature;

use App\Models\AccountingSetting;
use App\Models\Brand;
use App\Models\Category;
use App\Models\InventoryCostLayer;
use App\Models\JournalEntry;
use App\Models\MasterUnit;
use App\Models\SparePart;
use App\Models\SparePartUnit;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\FifoInventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
        MasterUnit::firstOrCreate(['name' => 'pcs']);
        MasterUnit::firstOrCreate(['name' => 'botol']);
        MasterUnit::firstOrCreate(['name' => 'dus']);
        MasterUnit::firstOrCreate(['name' => 'box']);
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
            ->assertSee('Akuntansi')
            ->assertSee('Master COA')
            ->assertSee('Laporan keuangan')
            ->assertSee('Laporan')
            ->assertSee('Utility')
            ->assertSee('FinLedger Workshop logo')
            ->assertDontSee('Home')
            ->assertSee('Kelola kategori')
            ->assertDontSee('Mutasi terbaru')
            ->assertDontSee('Katalog bengkel');
    }

    public function test_dashboard_pagination_uses_plain_buttons_and_price_inputs_avoid_number_scroll(): void
    {
        for ($i = 1; $i <= 18; $i++) {
            SparePart::create([
                'sku' => 'PAG-'.$i,
                'name' => 'Barang pagination '.$i,
                'unit' => 'pcs',
                'stock' => 5,
                'minimum_stock' => 1,
                'purchase_price' => 25000,
                'selling_price' => 30000,
            ]);
        }

        $response = $this->get('/')->assertOk();
        $response->assertSee('Berikutnya')
            ->assertSee('rel="next"', false)
            ->assertDontSee('w-5 h-5', false)
            ->assertSee('id="purchasePrice" name="purchase_price" class="money-input" type="text" inputmode="decimal"', false)
            ->assertSee('id="servicePrice" name="service_price" class="money-input" type="text" inputmode="decimal"', false)
            ->assertSee('const formatMoneyInput', false)
            ->assertSee('const parseMoneyInput', false);
    }

    public function test_inventory_catalog_search_returns_at_most_fifty_matching_parts(): void
    {
        for ($i = 1; $i <= 55; $i++) {
            SparePart::create([
                'sku' => sprintf('CATALOG-%02d', $i),
                'name' => sprintf('Catalog part %02d', $i),
                'unit' => 'pcs',
                'stock' => $i,
            ]);
        }
        SparePart::create([
            'sku' => 'OTHER-001',
            'name' => 'Tidak cocok',
            'unit' => 'pcs',
        ]);

        $this->getJson(route('inventory.parts.search', ['search' => 'Catalog']))
            ->assertOk()
            ->assertJsonCount(50, 'parts')
            ->assertJsonPath('parts.0.sku', 'CATALOG-01');
    }

    public function test_inventory_page_loads_part_units_only_when_requested(): void
    {
        $part = SparePart::create([
            'sku' => 'UNIT-001',
            'name' => 'Barang satuan',
            'unit' => 'pcs',
        ]);
        $unit = $part->units()->create([
            'name' => 'dus',
            'conversion_quantity' => 12,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="unitPartSelect"><option value="">Pilih spare part</option></select>', false)
            ->assertDontSee('partsUnitsMap', false);

        $this->getJson(route('inventory.parts.units', $part))
            ->assertOk()
            ->assertJsonPath('units.0.id', $unit->id)
            ->assertJsonPath('units.0.conversion_quantity', 12);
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
            'hj1' => 15000,
            'hj1_description' => '',
            'hj2_description' => '',
            'hj3_description' => '',
            'hj4_description' => '',
            'hj5_description' => '',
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

    public function test_manual_stock_out_mutation_is_rejected(): void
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
            ->assertSessionHasErrors('type');

        $this->assertSame(2, $part->fresh()->stock);
        $this->assertSame(0, StockMovement::count());
    }

    public function test_stock_opname_movement_reconciles_fifo_layers_and_journals(): void
    {
        AccountingSetting::query()->create([
            'id' => 1,
            'start_date' => now()->subDay()->toDateString(),
            'initialized_at' => now(),
            'user_id' => auth()->id(),
        ]);
        $part = SparePart::create([
            'sku' => 'OIL-001',
            'name' => 'Oli mesin',
            'unit' => 'botol',
            'stock' => 4,
            'minimum_stock' => 1,
            'purchase_price' => 50000,
            'selling_price' => 65000,
        ]);
        $initialLayer = app(FifoInventoryService::class)->receive($part->id, 'test', $part->id, 4, 20000000, now()->subDay());

        $this->post("/parts/{$part->id}/movements", ['type' => 'opname', 'quantity' => 8, 'unit_cost' => 60000])
            ->assertRedirect('/');
        $this->assertSame(8, $part->fresh()->stock);
        $this->assertSame(4, (int) $initialLayer->fresh()->quantity_remaining);
        $this->assertDatabaseHas('stock_movements', [
            'spare_part_id' => $part->id,
            'type' => 'opname',
            'quantity' => 4,
            'stock_before' => 4,
            'stock_after' => 8,
        ]);

        $this->post("/parts/{$part->id}/movements", ['type' => 'opname', 'quantity' => 5])
            ->assertRedirect('/');
        $this->assertSame(5, $part->fresh()->stock);
        $this->assertSame(1, (int) $initialLayer->fresh()->quantity_remaining);
        $this->assertSame(2, JournalEntry::where('source_type', 'stock_opname')->count());
        $this->assertSame(5, (int) InventoryCostLayer::where('spare_part_id', $part->id)->sum('quantity_remaining'));
    }

    public function test_category_can_be_created_edited_and_deleted(): void
    {
        $this->get('/categories')->assertOk()->assertSee('Master Kategori')->assertSee('Piutang');
        $this->post('/categories', ['name' => 'Mesin'])->assertRedirect('/categories');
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

        $this->put("/categories/{$category->id}", ['name' => 'Komponen mesin'])->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Komponen mesin']);
        $this->assertSame($category->id, $part->fresh()->category_id);

        $this->delete("/categories/{$category->id}")->assertRedirect('/categories');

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

    public function test_brand_can_be_created_edited_and_deleted(): void
    {
        $this->from('/')->post('/brands', ['name' => 'AHM'])->assertRedirect('/');
        $brand = Brand::where('name', 'AHM')->firstOrFail();

        $this->post('/parts', [
            'sku' => 'ENG-001',
            'name' => 'Busi',
            'unit' => 'pcs',
            'initial_stock' => 4,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'hj1' => 15000,
            'hj1_description' => '',
            'hj2_description' => '',
            'hj3_description' => '',
            'hj4_description' => '',
            'hj5_description' => '',
            'brand_id' => $brand->id,
        ])->assertRedirect('/');
        $part = SparePart::where('sku', 'ENG-001')->firstOrFail();
        $this->assertSame($brand->id, $part->brand_id);

        $this->from('/')->put("/brands/{$brand->id}", ['name' => 'Astra Honda'])->assertRedirect('/');
        $this->assertDatabaseHas('brands', ['id' => $brand->id, 'name' => 'Astra Honda']);

        $this->from('/')->delete("/brands/{$brand->id}")->assertRedirect('/');
        $this->assertDatabaseMissing('brands', ['id' => $brand->id]);
        $this->assertNull($part->fresh()->brand_id);
    }

    public function test_part_units_can_be_added_and_removed(): void
    {
        $part = SparePart::create([
            'sku' => 'OIL-001',
            'name' => 'Oli mesin',
            'unit' => 'pcs',
            'stock' => 4,
            'minimum_stock' => 1,
            'purchase_price' => 50000,
            'selling_price' => 65000,
        ]);

        $this->from('/')->post("/parts/{$part->id}/units", ['name' => 'box', 'conversion_quantity' => 12])
            ->assertRedirect('/');

        $unit = SparePartUnit::where('spare_part_id', $part->id)->firstOrFail();
        $this->assertSame('box', $unit->name);
        $this->assertSame(12, $unit->conversion_quantity);

        $this->from('/')->delete("/parts/{$part->id}/units/{$unit->id}")->assertRedirect('/');
        $this->assertDatabaseMissing('spare_part_units', ['id' => $unit->id]);
    }

    public function test_dashboard_exposes_brand_and_unit_management(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Kelola merek')
            ->assertSee('Kelola satuan')
            ->assertSee('id="brandDialog"', false)
            ->assertSee('id="unitDialog"', false);
    }

    public function test_formatted_indonesian_price_inputs_are_accepted_on_update(): void
    {
        $category = Category::create(['name' => 'Komponen']);
        $brand = Brand::create(['name' => 'Merek Baru']);
        $part = SparePart::create([
            'sku' => 'FMT-001',
            'name' => 'Barang format rupiah',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 25000,
            'selling_price' => 60000,
            'hj1' => 60000,
            'hj2' => 60000,
            'hj3' => 60000,
            'hj4' => 60000,
            'hj5' => 60000,
        ]);

        $response = $this->putJson("/parts/{$part->id}", [
            'sku' => 'FMT-001',
            'name' => 'Barang format rupiah diperbarui',
            'unit' => 'pcs',
            'minimum_stock' => 0,
            'purchase_price' => '25.000',
            'service_price' => '12.500,50',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'hj1' => '60.000',
            'hj2' => '60.000',
            'hj3' => '60.000',
            'hj4' => '60.000',
            'hj5' => '60.000',
        ])->assertOk();

        $response->assertJsonPath('part.name', 'Barang format rupiah diperbarui')
            ->assertJsonPath('part.category.name', 'Komponen')
            ->assertJsonPath('part.brand_relation.name', 'Merek Baru');
        $this->assertSame('Barang format rupiah diperbarui', $part->fresh()->name);
        $this->assertSame($category->id, $part->fresh()->category_id);
        $this->assertSame($brand->id, $part->fresh()->brand_id);
        $this->assertSame('25000.00', $part->fresh()->purchase_price);
        $this->assertSame('12500.50', $part->fresh()->service_price);
        $this->assertSame('60000', $part->fresh()->hj1);
    }

    public function test_part_can_store_hj_price_tiers(): void
    {
        $this->post('/parts', [
            'sku' => 'HJ-001',
            'name' => 'Oli mesin HJ',
            'unit' => 'botol',
            'initial_stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 50000,
            'selling_price' => 100000,
            'hj1' => 100000,
            'hj1_description' => '',
            'hj2' => 90000,
            'hj2_description' => '',
            'hj3' => 85000,
            'hj3_description' => '',
            'hj4' => 80000,
            'hj4_description' => '',
            'hj5' => 75000,
            'hj5_description' => '',
        ])->assertRedirect('/');

        $part = SparePart::where('sku', 'HJ-001')->firstOrFail();
        $this->assertSame('100000', $part->hj1);
        $this->assertSame('90000', $part->hj2);
        $this->assertSame('75000', $part->hj5);
    }

    public function test_part_form_can_save_additional_units_with_hj_prices(): void
    {
        $this->post('/parts', [
            'sku' => 'UNIT-HJ-001',
            'name' => 'Oli botol',
            'unit' => 'pcs',
            'initial_stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 10000,
            'hj1' => 15000,
            'hj1_description' => '',
            'hj2_description' => '',
            'hj3_description' => '',
            'hj4_description' => '',
            'hj5_description' => '',
            'units' => [
                ['name' => 'dus', 'conversion_quantity' => 12, 'hj1' => 170000, 'hj2' => 165000, 'hj3' => 0, 'hj4' => 0, 'hj5' => 0],
            ],
        ])->assertRedirect('/');

        $part = SparePart::where('sku', 'UNIT-HJ-001')->firstOrFail();
        $unit = $part->units()->where('name', 'dus')->firstOrFail();
        $this->assertSame(12, $unit->conversion_quantity);
        $this->assertSame('170000', $unit->hj1);
        $this->assertSame('165000', $unit->hj2);
    }

    public function test_hj_price_names_can_be_updated_and_used_as_labels(): void
    {
        $this->get('/')->assertOk()->assertSee('HJ1')->assertSee('HJ5');

        $this->from('/')->put('/settings/hj-names', [
            'hj1_name' => 'Harga Ecer',
            'hj2_name' => 'Harga Grosir',
            'hj3_name' => '',
            'hj4_name' => '',
            'hj5_name' => 'Harga Bengkel',
        ])->assertRedirect('/');

        $this->get('/')
            ->assertOk()
            ->assertSee('Harga Ecer')
            ->assertSee('Harga Grosir')
            ->assertSee('Harga Bengkel')
            ->assertSee('HJ3')
            ->assertSee('HJ4');
    }
}
