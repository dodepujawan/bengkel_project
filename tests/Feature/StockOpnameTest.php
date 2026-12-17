<?php

namespace Tests\Feature;

use App\Models\InventoryCostLayer;
use App\Models\JournalEntry;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\StockOpnameDraft;
use App\Models\MasterUnit;
use App\Models\User;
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
            ->assertSee($part->sku);
    }

    public function test_new_master_and_components_are_recorded_as_opening_balance(): void
    {
        $this->initializeAccounting();

        $this->post(route('inventory.opname.store'), [
            'lines' => [
                [
                    'sku' => 'FILTER-002',
                    'name' => 'Filter udara',
                    'unit' => 'pcs',
                    'new_category' => 'Filter',
                    'new_brand' => 'AHM',
                    'purchase_price' => 10000,
                    'selling_price' => 15000,
                    'minimum_stock' => 3,
                    'location' => 'Rak B-01',
                    'extra_unit_name' => 'box',
                    'extra_unit_conversion' => 12,
                    'quantity' => 5,
                    'unit_cost' => 10000,
                ],
            ],
        ])->assertSessionHasNoErrors();

        $part = SparePart::where('sku', 'FILTER-002')->firstOrFail();
        $this->assertSame(5, $part->stock);
        $this->assertTrue($part->fifo_opening_confirmed);
        $this->assertSame('Filter', $part->category->name);
        $this->assertSame('AHM', $part->brandRelation->name);
        $this->assertDatabaseHas('spare_part_units', [
            'spare_part_id' => $part->id,
            'name' => 'box',
            'conversion_quantity' => 12,
        ]);

        $layer = InventoryCostLayer::where('spare_part_id', $part->id)->firstOrFail();
        $this->assertSame(5, (int) $layer->quantity_received);
        $this->assertSame('50000.00', $layer->value_remaining);

        $this->assertDatabaseHas('stock_movements', [
            'spare_part_id' => $part->id,
            'type' => 'masuk',
            'quantity' => 5,
            'reference' => 'Saldo awal bertahap',
        ]);

        $entry = JournalEntry::where('source_type', 'opening_stock')->with('lines.account')->firstOrFail();
        $debit = $entry->lines->firstWhere('account.code', '12000000');
        $credit = $entry->lines->firstWhere('account.code', '39000000');
        $this->assertNotNull($debit);
        $this->assertNotNull($credit);
        $this->assertSame('50000.00', $debit->debit);
        $this->assertSame('50000.00', $credit->credit);
    }

    public function test_existing_part_is_recorded_as_opening_balance(): void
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
                ['part_id' => $part->id, 'quantity' => 3, 'unit_cost' => 20000],
            ],
        ])->assertSessionHasNoErrors();

        $part->refresh();
        $this->assertSame(3, $part->stock);
        $this->assertTrue($part->fifo_opening_confirmed);
        $this->assertSame(1, StockMovement::where('spare_part_id', $part->id)->count());
        $this->assertDatabaseHas('inventory_cost_layers', [
            'spare_part_id' => $part->id,
            'source_type' => 'staged_opening',
        ]);
    }

    public function test_physical_count_does_not_get_added_to_existing_stock(): void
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

        $this->post(route('inventory.opname.store'), [
            'lines' => [
                ['part_id' => $part->id, 'quantity' => 5, 'unit_cost' => 20000],
            ],
        ])->assertSessionHasNoErrors();

        $this->assertSame(5, $part->fresh()->stock);
        $this->assertDatabaseHas('inventory_cost_layers', [
            'spare_part_id' => $part->id,
            'quantity_received' => 5,
        ]);
        $this->assertSame(1, StockMovement::where('spare_part_id', $part->id)->count());
    }

    public function test_opname_rejects_physical_count_below_system_stock_without_changes(): void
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

        $this->from(route('inventory.opname'))->post(route('inventory.opname.store'), [
            'lines' => [
                ['part_id' => $part->id, 'quantity' => 3, 'unit_cost' => 20000],
            ],
        ])->assertSessionHasErrors('lines');

        $this->assertSame(5, $part->fresh()->stock);
        $this->assertSame(0, StockMovement::where('spare_part_id', $part->id)->count());
        $this->assertSame(0, InventoryCostLayer::where('spare_part_id', $part->id)->count());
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
                ['part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 20000],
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
                ['part_id' => $part->id, 'quantity' => 4, 'unit_cost' => 10000],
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

    public function test_duplicate_sku_for_new_master_is_rejected(): void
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
                ['sku' => 'DUP-001', 'name' => 'Barang duplikat', 'unit' => 'pcs', 'purchase_price' => 5000, 'quantity' => 2, 'unit_cost' => 5000],
            ],
        ])->assertSessionHasErrors('lines');

        $this->assertSame(1, SparePart::where('sku', 'DUP-001')->count());
    }
}
