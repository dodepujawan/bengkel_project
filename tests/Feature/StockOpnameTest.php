<?php

namespace Tests\Feature;

use App\Models\InventoryCostLayer;
use App\Models\JournalEntry;
use App\Models\MasterUnit;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\StockOpnameDraft;
use App\Models\User;
use App\Services\FifoInventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockOpnameTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
        MasterUnit::firstOrCreate(['name' => 'pcs']);
        MasterUnit::firstOrCreate(['name' => 'botol']);
        MasterUnit::firstOrCreate(['name' => 'box']);
    }

    private function initializeAccounting(): void
    {
        $this->post(route('accounting.opening.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 0,
            'bank' => 0,
            'receivables' => 0,
            'payables' => 0,
            'stock_costs' => [],
        ])->assertRedirect(route('accounting.index'));
    }

    public function test_opname_page_lists_master_parts(): void
    {
        $part = SparePart::create([
            'sku' => 'FILTER-001',
            'name' => 'Filter oli',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 2,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);

        $this->get(route('inventory.opname'))
            ->assertOk()
            ->assertSee('Stok Opname')
            ->assertSee('Akuntansi belum dimulai')
            ->assertSee('type="text" id="existingQty" inputmode="numeric" pattern="[0-9]*"', false)
            ->assertDontSee($part->sku);

        $this->getJson(route('inventory.opname.catalog.search', ['search' => $part->sku]))
            ->assertOk()
            ->assertJsonPath('parts.0.sku', $part->sku)
            ->assertJsonPath('parts.0.stock', 0);
    }

    public function test_opname_surplus_adds_only_the_difference_as_a_new_fifo_layer(): void
    {
        $this->initializeAccounting();
        $part = SparePart::create([
            'sku' => 'FILTER-SURPLUS',
            'name' => 'Filter surplus',
            'unit' => 'pcs',
            'stock' => 2,
            'minimum_stock' => 0,
            'purchase_price' => 8000,
            'selling_price' => 15000,
        ]);
        $oldLayer = app(FifoInventoryService::class)->receive($part->id, 'test', $part->id, 2, 1600000, now()->subDay());
        $purchase = Purchase::create([
            'number' => 'PB-OPNAME-001',
            'status' => 'posted',
            'total' => 30000,
            'subtotal' => 30000,
            'posted_at' => now(),
            'user_id' => auth()->id(),
        ]);
        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'spare_part_id' => $part->id,
            'sku' => $part->sku,
            'name' => $part->name,
            'quantity' => 2,
            'unit_cost' => 20000,
            'discount_percent' => 25,
            'discount_amount' => 10000,
            'subtotal' => 30000,
        ]);

        $this->getJson(route('inventory.opname.catalog.search', ['search' => $part->sku]))
            ->assertOk()
            ->assertJsonPath('parts.0.latest_purchase_unit_cost', '15000.00');

        $this->post(route('inventory.opname.store'), [
            'lines' => [[
                'part_id' => $part->id,
                'system_stock' => 2,
                'quantity' => 5,
                'fallback_unit_cost' => 50000,
            ]],
        ])->assertSessionHasNoErrors();

        $this->assertSame(5, $part->fresh()->stock);
        $this->assertSame('8000.00', $part->fresh()->purchase_price);
        $this->assertSame(2, (int) $oldLayer->fresh()->quantity_remaining);
        $this->assertSame(2, InventoryCostLayer::where('spare_part_id', $part->id)->where('source_type', 'test')->sum('quantity_received'));
        $this->assertDatabaseHas('inventory_cost_layers', [
            'spare_part_id' => $part->id,
            'source_type' => 'stock_opname',
            'quantity_received' => 3,
            'quantity_remaining' => 3,
            'value_remaining' => '45000.00',
        ]);
        $entry = JournalEntry::where('source_type', 'stock_opname')->with('lines.account')->firstOrFail();
        $this->assertSame('45000.00', $entry->lines->firstWhere('account.code', '12000000')->debit);
        $this->assertSame('45000.00', $entry->lines->firstWhere('account.code', '42000000')->credit);
    }

    public function test_zero_stock_master_can_be_filled_through_opname_with_fallback_cost(): void
    {
        $this->initializeAccounting();
        $part = SparePart::create([
            'sku' => 'OIL-002',
            'name' => 'Oli gardan',
            'unit' => 'botol',
            'stock' => 0,
            'minimum_stock' => 2,
            'purchase_price' => 20000,
            'selling_price' => 30000,
        ]);
        $this->post(route('inventory.opname.store'), [
            'lines' => [
                ['part_id' => $part->id, 'system_stock' => 0, 'quantity' => 3, 'fallback_unit_cost' => 20000],
            ],
        ])->assertSessionHasNoErrors();

        $part->refresh();
        $this->assertSame(3, $part->stock);
        $this->assertTrue($part->fifo_opening_confirmed);
        $this->assertSame(1, StockMovement::where('spare_part_id', $part->id)->count());
        $this->assertDatabaseHas('inventory_cost_layers', ['spare_part_id' => $part->id, 'source_type' => 'stock_opname', 'quantity_received' => 3]);
        $this->assertDatabaseHas('journal_entries', ['source_type' => 'stock_opname']);
    }

    public function test_opname_surplus_without_purchase_history_uses_fallback_cost(): void
    {
        $this->initializeAccounting();
        $part = SparePart::create([
            'sku' => 'OIL-004',
            'name' => 'Oli transmisi',
            'unit' => 'botol',
            'stock' => 2,
            'minimum_stock' => 1,
            'purchase_price' => 20000,
            'selling_price' => 30000,
        ]);
        app(FifoInventoryService::class)->receive($part->id, 'test', $part->id, 2, 4000000, now()->subDay());

        $this->post(route('inventory.opname.store'), [
            'lines' => [
                ['part_id' => $part->id, 'system_stock' => 2, 'quantity' => 5, 'fallback_unit_cost' => 100000],
            ],
        ])->assertSessionHasNoErrors();

        $this->assertSame(5, $part->fresh()->stock);
        $this->assertDatabaseHas('inventory_cost_layers', [
            'spare_part_id' => $part->id,
            'source_type' => 'stock_opname',
            'quantity_received' => 3,
            'value_remaining' => '300000.00',
        ]);
        $this->assertSame(1, StockMovement::where('spare_part_id', $part->id)->where('type', 'opname')->count());
    }

    public function test_opname_shortage_consumes_oldest_fifo_layer_and_posts_inventory_loss(): void
    {
        $this->initializeAccounting();
        $part = SparePart::create([
            'sku' => 'OIL-005',
            'name' => 'Oli rem',
            'unit' => 'botol',
            'stock' => 5,
            'minimum_stock' => 1,
            'purchase_price' => 20000,
            'selling_price' => 30000,
        ]);
        $oldest = app(FifoInventoryService::class)->receive($part->id, 'old_purchase', 1, 3, 3000000, now()->subDays(2));
        $newer = app(FifoInventoryService::class)->receive($part->id, 'new_purchase', 2, 2, 2400000, now()->subDay());

        $this->from(route('inventory.opname'))->post(route('inventory.opname.store'), [
            'lines' => [
                ['part_id' => $part->id, 'system_stock' => 5, 'quantity' => 3],
            ],
        ])->assertSessionHasNoErrors();

        $this->assertSame(3, $part->fresh()->stock);
        $this->assertSame(1, (int) $oldest->fresh()->quantity_remaining);
        $this->assertSame('10000.00', $oldest->fresh()->value_remaining);
        $this->assertSame(2, (int) $newer->fresh()->quantity_remaining);
        $entry = JournalEntry::where('source_type', 'stock_opname')->with('lines.account')->firstOrFail();
        $this->assertSame('20000.00', $entry->lines->firstWhere('account.code', '62000000')->debit);
        $this->assertSame('20000.00', $entry->lines->firstWhere('account.code', '12000000')->credit);
    }

    public function test_opname_requires_accounting_to_be_started(): void
    {
        $part = SparePart::create([
            'sku' => 'OIL-003',
            'name' => 'Oli mesin',
            'unit' => 'botol',
            'stock' => 0,
            'minimum_stock' => 1,
            'purchase_price' => 20000,
            'selling_price' => 30000,
        ]);

        $this->post(route('inventory.opname.store'), [
            'lines' => [
                ['part_id' => $part->id, 'system_stock' => 0, 'quantity' => 2, 'fallback_unit_cost' => 20000],
            ],
        ])->assertSessionHasErrors('accounting');

        $this->assertSame(0, $part->fresh()->stock);
        $this->assertFalse($part->fresh()->fifo_opening_confirmed);
    }

    public function test_opname_can_be_saved_as_draft_and_processed_later(): void
    {
        $this->initializeAccounting();
        $part = SparePart::create([
            'sku' => 'DRAFT-001',
            'name' => 'Barang draft',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);

        $this->post(route('inventory.opname.store'), [
            'intent' => 'draft',
            'lines' => [
                ['part_id' => $part->id, 'system_stock' => 0, 'quantity' => 4, 'fallback_unit_cost' => 10000],
            ],
        ])->assertRedirect(route('inventory.opname'));

        $this->assertSame(0, $part->fresh()->stock);
        $this->assertSame(1, StockOpnameDraft::where('status', 'draft')->count());

        $this->get(route('inventory.opname'))->assertOk()->assertSee('Draft tersimpan');

        $draft = StockOpnameDraft::firstOrFail();
        $this->post(route('inventory.opname-drafts.process', $draft))
            ->assertRedirect(route('inventory.opname'));

        $this->assertSame(4, $part->fresh()->stock);
        $this->assertSame(0, StockOpnameDraft::count());
    }

    public function test_stock_opname_rejects_new_master_lines(): void
    {
        $this->initializeAccounting();
        SparePart::create([
            'sku' => 'DUP-001',
            'name' => 'Barang lama',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
        ]);

        $this->post(route('inventory.opname.store'), [
            'lines' => [
                ['part_id' => null, 'sku' => 'NEW-OPNAME', 'name' => 'Barang baru', 'unit' => 'pcs', 'quantity' => 2],
            ],
        ])->assertSessionHasErrors('lines.0.part_id');

        $this->assertSame(0, SparePart::where('sku', 'NEW-OPNAME')->count());
    }

    public function test_opname_catalog_search_is_limited_to_thirty_results(): void
    {
        for ($index = 1; $index <= 35; $index++) {
            SparePart::create([
                'sku' => sprintf('SEARCH-%02d', $index),
                'name' => sprintf('Searchable part %02d', $index),
                'unit' => 'pcs',
                'stock' => 0,
                'minimum_stock' => 0,
                'purchase_price' => 0,
                'selling_price' => 0,
            ]);
        }

        $this->getJson(route('inventory.opname.catalog.search', ['search' => 'Searchable']))
            ->assertOk()
            ->assertJsonCount(30, 'parts');
    }

    public function test_opname_rejects_stale_stock_snapshot_without_mutating_fifo(): void
    {
        $this->initializeAccounting();
        $part = SparePart::create([
            'sku' => 'STALE-001',
            'name' => 'Barang snapshot lama',
            'unit' => 'pcs',
            'stock' => 5,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
        ]);
        $layer = app(FifoInventoryService::class)->receive($part->id, 'test', $part->id, 5, 2500000, now()->subDay());

        $this->from(route('inventory.opname'))->post(route('inventory.opname.store'), [
            'lines' => [['part_id' => $part->id, 'system_stock' => 4, 'quantity' => 3]],
        ])->assertSessionHasErrors('lines');

        $this->assertSame(5, $part->fresh()->stock);
        $this->assertSame(5, (int) $layer->fresh()->quantity_remaining);
        $this->assertSame(0, StockMovement::count());
        $this->assertSame(0, JournalEntry::count());
    }

    public function test_surplus_without_purchase_history_requires_fallback_cost(): void
    {
        $this->initializeAccounting();
        $part = SparePart::create([
            'sku' => 'NO-COST-001',
            'name' => 'Barang tanpa riwayat beli',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 0,
            'selling_price' => 8000,
        ]);

        $this->from(route('inventory.opname'))->post(route('inventory.opname.store'), [
            'lines' => [['part_id' => $part->id, 'system_stock' => 0, 'quantity' => 2]],
        ])->assertSessionHasErrors('lines');

        $this->assertSame(0, $part->fresh()->stock);
        $this->assertSame(0, InventoryCostLayer::count());
        $this->assertSame(0, JournalEntry::count());
    }

    public function test_opname_rejects_stock_without_matching_fifo_layers(): void
    {
        $this->initializeAccounting();
        $part = SparePart::create([
            'sku' => 'NO-LAYER-001',
            'name' => 'Barang tanpa layer',
            'unit' => 'pcs',
            'stock' => 5,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
        ]);

        $this->from(route('inventory.opname'))->post(route('inventory.opname.store'), [
            'lines' => [['part_id' => $part->id, 'system_stock' => 5, 'quantity' => 5]],
        ])->assertSessionHasErrors('lines');

        $this->assertSame(5, $part->fresh()->stock);
        $this->assertSame(0, StockMovement::count());
        $this->assertSame(0, JournalEntry::count());
    }

    public function test_equal_count_confirms_matching_fifo_without_journal_or_movement(): void
    {
        $this->initializeAccounting();
        $part = SparePart::create([
            'sku' => 'COUNT-OK',
            'name' => 'Barang hitung cocok',
            'unit' => 'pcs',
            'stock' => 4,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
            'fifo_opening_confirmed' => false,
        ]);
        app(FifoInventoryService::class)->receive($part->id, 'test', $part->id, 4, 2000000, now()->subDay());

        $this->post(route('inventory.opname.store'), [
            'lines' => [['part_id' => $part->id, 'system_stock' => 4, 'quantity' => 4]],
        ])->assertSessionHasNoErrors();

        $this->assertTrue($part->fresh()->fifo_opening_confirmed);
        $this->assertSame(0, StockMovement::count());
        $this->assertSame(0, JournalEntry::count());
    }
}
