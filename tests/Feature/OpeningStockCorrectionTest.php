<?php

namespace Tests\Feature;

use App\Models\AccountingSetting;
use App\Models\InventoryCostLayer;
use App\Models\JournalEntry;
use App\Models\OpeningStockBatch;
use App\Models\OpeningStockCorrection;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SparePart;
use App\Models\StockMovement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpeningStockCorrectionTest extends TestCase
{
    use RefreshDatabase;

    private \App\Models\User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = \App\Models\User::factory()->create();
        $this->actingAs($this->user);
    }

    private function enableAccounting(): void
    {
        AccountingSetting::query()->create([
            'id' => 1,
            'start_date' => now()->subDay()->toDateString(),
            'initialized_at' => now(),
            'user_id' => $this->user->id,
        ]);
    }

    private function part(string $sku = 'CORR-PART', int $stock = 0): SparePart
    {
        return SparePart::create([
            'sku' => $sku,
            'name' => 'Barang '.$sku,
            'unit' => 'pcs',
            'stock' => $stock,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
        ]);
    }

    private function postBatch(SparePart $part, int $quantity, float $unitCost): OpeningStockBatch
    {
        $batch = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [[
                'part_id' => $part->id,
                'sku' => $part->sku,
                'name' => $part->name,
                'unit' => $part->unit,
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
                'system_stock_snapshot' => $part->stock,
                'fifo_opening_confirmed' => false,
            ]],
        ]);
        $this->post(route('accounting.opening-stock-batches.process', $batch))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasNoErrors();

        return $batch->fresh();
    }

    private function consumeBySale(SparePart $part, int $quantity): void
    {
        $sale = Sale::create([
            'user_id' => $this->user->id,
            'number' => 'INV-CORR-'.str_pad((string) (Sale::count() + 1), 5, '0', STR_PAD_LEFT),
            'customer_id' => null,
            'customer_name' => 'Pelanggan uji',
            'sale_date' => now(),
            'finished_at' => now(),
            'status' => 'finished',
            'stock_status' => 'POSTED',
            'payment_method' => 'cash',
            'subtotal' => $quantity * 8000,
            'discount' => 0,
            'total' => $quantity * 8000,
            'paid' => $quantity * 8000,
            'change' => 0,
        ]);
        SaleItem::create([
            'sale_id' => $sale->id,
            'item_type' => 'part',
            'spare_part_id' => $part->id,
            'name' => $part->name,
            'code' => $part->sku,
            'quantity' => $quantity,
            'unit_price' => 8000,
            'discount_amount' => 0,
            'subtotal' => $quantity * 8000,
            'cost_total' => $quantity * 5000,
        ]);
        app(\App\Services\FifoInventoryService::class)->consume($part->id, $quantity, SaleItem::latest('id')->first()->id, now());
        $part->refresh();
        $part->update(['stock' => $part->stock - $quantity]);
    }

    public function test_unpost_reverses_batch_when_no_transaction_touched_parts(): void
    {
        $this->enableAccounting();
        $part = $this->part('UNPOST-1');
        $batch = $this->postBatch($part, 6, 5000);

        $this->get(route('accounting.opening-stock'))->assertSee('Batalkan posting');
        $this->assertSame(6, $part->fresh()->stock);
        $this->assertTrue($part->fresh()->fifo_opening_confirmed);

        $this->post(route('accounting.opening-stock-batches.unpost', $batch))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasNoErrors();

        $this->assertSame('draft', $batch->fresh()->status);
        $this->assertNull($batch->fresh()->transaction_number);
        $this->assertSame(0, $part->fresh()->stock);
        $this->assertFalse($part->fresh()->fifo_opening_confirmed);
        $this->assertSame(0, JournalEntry::where('source_type', 'opening_stock_batch')->count());
        $this->assertSame(0, InventoryCostLayer::where('source_type', 'staged_opening_batch')->count());
        $this->assertSame(0, StockMovement::where('reference', 'Saldo awal batch')->count());
    }

    public function test_unpost_deletes_new_sku_part_created_by_batch(): void
    {
        $this->enableAccounting();
        $batch = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [[
                'part_id' => null,
                'sku' => 'UNPOST-NEW',
                'name' => 'Barang baru',
                'unit' => 'pcs',
                'quantity' => 3,
                'unit_cost' => 4000,
                'system_stock_snapshot' => 0,
                'fifo_opening_confirmed' => false,
            ]],
        ]);
        $this->post(route('accounting.opening-stock-batches.process', $batch))->assertRedirect(route('accounting.opening-stock'));
        $part = SparePart::where('sku', 'UNPOST-NEW')->firstOrFail();
        $this->assertSame(3, $part->stock);

        $this->post(route('accounting.opening-stock-batches.unpost', $batch))->assertRedirect(route('accounting.opening-stock'));

        $this->assertDatabaseMissing('spare_parts', ['sku' => 'UNPOST-NEW']);
        $this->assertSame('draft', $batch->fresh()->status);
        $this->assertSame(0, InventoryCostLayer::count());
        $this->assertSame(0, JournalEntry::count());
    }

    public function test_unpost_is_rejected_after_sale_consumed_layer(): void
    {
        $this->enableAccounting();
        $part = $this->part('UNPOST-USED');
        $batch = $this->postBatch($part, 6, 5000);
        $this->consumeBySale($part, 2);

        $this->post(route('accounting.opening-stock-batches.unpost', $batch))
            ->assertSessionHasErrors('batch');

        $this->assertSame('posted', $batch->fresh()->status);
        $this->assertSame(4, $part->fresh()->stock);
        $this->assertSame(1, JournalEntry::where('source_type', 'opening_stock_batch')->count());
    }

    public function test_qty_increase_after_sale_creates_new_layer_movement_and_journal(): void
    {
        $this->enableAccounting();
        $part = $this->part('QTY-UP');
        $batch = $this->postBatch($part, 5, 5000);
        $this->consumeBySale($part, 2);

        $oldLayer = InventoryCostLayer::where('source_type', 'staged_opening_batch')->firstOrFail();
        $this->assertSame(3, $oldLayer->quantity_remaining);

        $this->post(route('accounting.opening-corrections.store'), [
            'batch_id' => $batch->id,
            'part_id' => $part->id,
            'type' => 'qty_naik',
            'quantity' => 4,
            'reason' => 'Salah input qty awal, kurang 4 unit',
            'correction_date' => now()->toDateString(),
        ])->assertRedirect(route('accounting.opening-corrections.index'))->assertSessionHasNoErrors();

        $correction = OpeningStockCorrection::firstOrFail();
        $this->assertStringStartsWith('KOS', $correction->number);
        $this->assertSame('qty_naik', $correction->type);
        $this->assertSame('20000.00', $correction->delta_amount);
        $this->assertSame('posted', $batch->fresh()->status);
        $this->assertSame(7, $part->fresh()->stock);
        $this->assertSame(3, $oldLayer->fresh()->quantity_remaining);
        $this->assertDatabaseHas('inventory_cost_layers', [
            'source_type' => 'opening_stock_correction',
            'source_id' => $correction->id,
            'quantity_received' => 4,
            'quantity_remaining' => 4,
            'value_remaining' => '20000.00',
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'spare_part_id' => $part->id,
            'type' => 'masuk',
            'quantity' => 4,
            'reference' => $correction->number,
        ]);
        $entry = JournalEntry::where('source_type', 'opening_stock_correction')->firstOrFail();
        $this->assertSame($correction->id, $entry->source_id);
        $this->assertSame('20000.00', $entry->lines->firstWhere('account.code', '12000000')->debit);
        $this->assertSame('20000.00', $entry->lines->firstWhere('account.code', '39000000')->credit);

        $this->get(route('accounting.opening-corrections.index'))
            ->assertOk()
            ->assertSee('accounting-content')
            ->assertSee('batch-picker-dialog')
            ->assertSee('batch-filter-from')
            ->assertSee('koreksi-current-info')
            ->assertSee('id="koreksi-quantity-context"', false)
            ->assertSee('id="koreksi-unit-cost-context"', false)
            ->assertSee('quantityInput.placeholder = `Stok awal ${line.quantity} unit`;', false)
            ->assertSee('unitCostInput.placeholder = money(line.unit_cost);', false)
            ->assertSee('Stok awal tercatat di batch')
            ->assertSee('data-pick-batch="'.$batch->id.'"', false)
            ->assertSee($correction->number);
    }

    public function test_qty_decrease_after_sale_reduces_remaining_layer_without_touching_allocation(): void
    {
        $this->enableAccounting();
        $part = $this->part('QTY-DOWN');
        $batch = $this->postBatch($part, 5, 5000);
        $this->consumeBySale($part, 2);

        $oldLayer = InventoryCostLayer::where('source_type', 'staged_opening_batch')->firstOrFail();
        $allocationCount = \App\Models\SaleItemFifoAllocation::count();

        $this->post(route('accounting.opening-corrections.store'), [
            'batch_id' => $batch->id,
            'part_id' => $part->id,
            'type' => 'qty_turun',
            'quantity' => 2,
            'reason' => 'Salah input qty awal, lebih 2 unit',
            'correction_date' => now()->toDateString(),
        ])->assertRedirect(route('accounting.opening-corrections.index'))->assertSessionHasNoErrors();

        $correction = OpeningStockCorrection::firstOrFail();
        $this->assertSame('-10000.00', $correction->delta_amount);
        $this->assertSame(1, $part->fresh()->stock);
        $this->assertSame(1, $oldLayer->fresh()->quantity_remaining);
        $this->assertSame('5000.00', $oldLayer->fresh()->value_remaining);
        $this->assertSame($allocationCount, \App\Models\SaleItemFifoAllocation::count());
        $this->assertDatabaseHas('stock_movements', [
            'spare_part_id' => $part->id,
            'type' => 'opname',
            'quantity' => 2,
        ]);
        $entry = JournalEntry::where('source_type', 'opening_stock_correction')->firstOrFail();
        $this->assertSame('10000.00', $entry->lines->firstWhere('account.code', '39000000')->debit);
        $this->assertSame('10000.00', $entry->lines->firstWhere('account.code', '12000000')->credit);

        $this->post(route('accounting.opening-corrections.store'), [
            'batch_id' => $batch->id,
            'part_id' => $part->id,
            'type' => 'qty_turun',
            'quantity' => 5,
            'reason' => 'Melebihi sisa layer',
            'correction_date' => now()->toDateString(),
        ])->assertSessionHasErrors('quantity');
        $this->assertSame(1, OpeningStockCorrection::count());
    }

    public function test_unit_cost_correction_closes_old_remaining_layer_and_creates_new_layer(): void
    {
        $this->enableAccounting();
        $part = $this->part('COST-FIX');
        $batch = $this->postBatch($part, 5, 5000);
        $this->consumeBySale($part, 2);

        $oldLayer = InventoryCostLayer::where('source_type', 'staged_opening_batch')->firstOrFail();
        $allocationCount = \App\Models\SaleItemFifoAllocation::count();

        $this->post(route('accounting.opening-corrections.store'), [
            'batch_id' => $batch->id,
            'part_id' => $part->id,
            'type' => 'harga_pokok',
            'unit_cost' => 4000,
            'reason' => 'Salah harga pokok, seharusnya 4000',
            'correction_date' => now()->toDateString(),
        ])->assertRedirect(route('accounting.opening-corrections.index'))->assertSessionHasNoErrors();

        $correction = OpeningStockCorrection::firstOrFail();
        $this->assertSame('harga_pokok', $correction->type);
        $this->assertSame('-3000.00', $correction->delta_amount);
        $this->assertSame(3, $part->fresh()->stock);
        $this->assertSame(0, $oldLayer->fresh()->quantity_remaining);
        $this->assertSame('0.00', $oldLayer->fresh()->value_remaining);
        $this->assertSame($allocationCount, \App\Models\SaleItemFifoAllocation::count());
        $this->assertDatabaseHas('inventory_cost_layers', [
            'source_type' => 'opening_stock_correction',
            'source_id' => $correction->id,
            'quantity_received' => 3,
            'quantity_remaining' => 3,
            'value_remaining' => '12000.00',
        ]);
        $entry = JournalEntry::where('source_type', 'opening_stock_correction')->firstOrFail();
        $this->assertSame('3000.00', $entry->lines->firstWhere('account.code', '39000000')->debit);
        $this->assertSame('3000.00', $entry->lines->firstWhere('account.code', '12000000')->credit);
    }

    public function test_correction_form_uses_text_numeric_inputs_without_number_spinners(): void
    {
        $this->enableAccounting();

        $this->get(route('accounting.opening-corrections.index'))
            ->assertOk()
            ->assertSee('id="koreksi-quantity" name="quantity" type="text" inputmode="numeric" pattern="[0-9]*"', false)
            ->assertSee('id="koreksi-unit-cost" name="unit_cost" type="text" inputmode="decimal"', false)
            ->assertSee("bindNumericInput(quantityInput, (value) => value.replace(/\\D/g, '')", false)
            ->assertSee("value.replace(/[^\\d.,]/g, '')", false);
    }

    public function test_unit_cost_correction_rejects_more_than_two_decimal_places(): void
    {
        $this->enableAccounting();
        $part = $this->part('COST-DECIMALS');
        $batch = $this->postBatch($part, 5, 5000);

        $this->post(route('accounting.opening-corrections.store'), [
            'batch_id' => $batch->id,
            'part_id' => $part->id,
            'type' => 'harga_pokok',
            'unit_cost' => '4000.001',
            'reason' => 'Koreksi harga pokok',
            'correction_date' => now()->toDateString(),
        ])->assertSessionHasErrors('unit_cost');

        $this->assertSame(0, OpeningStockCorrection::count());
    }

    public function test_correction_rejects_part_not_in_selected_batch(): void
    {
        $this->enableAccounting();
        $partA = $this->part('CORR-A');
        $partB = $this->part('CORR-B');
        $batch = $this->postBatch($partA, 5, 5000);

        $this->post(route('accounting.opening-corrections.store'), [
            'batch_id' => $batch->id,
            'part_id' => $partB->id,
            'type' => 'qty_naik',
            'quantity' => 1,
            'reason' => 'Salah pilih barang',
            'correction_date' => now()->toDateString(),
        ])->assertSessionHasErrors('part_id');
        $this->assertSame(0, OpeningStockCorrection::count());
    }
}
