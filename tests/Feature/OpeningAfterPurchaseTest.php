<?php

namespace Tests\Feature;

use App\Models\InventoryCostLayer;
use App\Models\JournalEntry;
use App\Models\OpeningStockBatch;
use App\Models\Purchase;
use App\Models\SparePart;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpeningAfterPurchaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
        $this->post(route('accounting.opening.store'), [
            'start_date' => now()->toDateString(),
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

    public function test_opening_batch_can_be_posted_after_purchase_without_duplicating_layers(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier T5a']);
        $part = SparePart::create([
            'sku' => 'T5A-001',
            'name' => 'Barang beli lalu saldo awal',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 10000,
            'selling_price' => 20000,
        ]);
        $this->purchase($supplier, $part, 10, 10000);

        $this->post(route('accounting.opening-stock-batches.store'), [
            'lines' => [['part_id' => $part->id, 'quantity' => 5, 'unit_cost' => 20000]],
        ])->assertRedirect(route('accounting.opening-stock'));
        $batch = OpeningStockBatch::firstOrFail();
        $this->post(route('accounting.opening-stock-batches.process', $batch))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasNoErrors();

        $this->assertSame(15, $part->fresh()->stock);
        $this->assertTrue($part->fresh()->fifo_opening_confirmed);
        $this->assertSame(15, (int) InventoryCostLayer::where('spare_part_id', $part->id)->sum('quantity_remaining'));
        $this->assertDatabaseHas('inventory_cost_layers', [
            'spare_part_id' => $part->id,
            'source_type' => 'purchase',
            'quantity_remaining' => 10,
        ]);
        $this->assertDatabaseHas('inventory_cost_layers', [
            'spare_part_id' => $part->id,
            'source_type' => 'staged_opening_batch',
            'quantity_remaining' => 5,
            'value_remaining' => '100000.00',
        ]);
        $this->assertSame(1, JournalEntry::query()->where('source_type', 'purchase')->count());
        $this->assertSame(1, JournalEntry::query()->where('source_type', 'opening_stock_batch')->count());
    }

    public function test_zero_quantity_line_only_confirms_opening_without_layer_movement_or_journal(): void
    {
        $part = SparePart::create([
            'sku' => 'T5B-001',
            'name' => 'Konfirmasi stok nol',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 0,
            'selling_price' => 0,
        ]);
        $this->post(route('accounting.opening-stock-batches.store'), [
            'lines' => [['part_id' => $part->id, 'quantity' => 0, 'unit_cost' => 0]],
        ])->assertRedirect(route('accounting.opening-stock'));
        $batch = OpeningStockBatch::firstOrFail();

        $this->post(route('accounting.opening-stock-batches.process', $batch))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasNoErrors();

        $this->assertTrue($part->fresh()->fifo_opening_confirmed);
        $this->assertSame(0, $part->fresh()->stock);
        $this->assertDatabaseCount('inventory_cost_layers', 0);
        $this->assertDatabaseCount('stock_movements', 0);
        $this->assertDatabaseCount('journal_entries', 0);
    }

    public function test_catalog_marks_confirmed_sku_as_posted_and_disable_add_button(): void
    {
        $part = SparePart::create([
            'sku' => 'T5C-001',
            'name' => 'Sudah diposting saldo awal',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 0,
            'selling_price' => 0,
            'fifo_opening_confirmed' => true,
        ]);

        $this->getJson(route('accounting.opening-stock-batches.catalog', ['q' => $part->sku]))
            ->assertOk()
            ->assertJsonPath('data.0.fifo_opening_confirmed', true);

        $this->get(route('accounting.opening-stock'))
            ->assertOk()
            ->assertSee('Isi stok lama yang belum tercatat. Barang yang datang lewat Pembelian jangan dimasukkan di sini.')
            ->assertSee('STOK LAMA (SEBELUM '.now()->format('d/m/Y').')');
    }
}
