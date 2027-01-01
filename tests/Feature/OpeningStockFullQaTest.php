<?php

namespace Tests\Feature;

use App\Models\AccountingSetting;
use App\Models\Customer;
use App\Models\InventoryCostLayer;
use App\Models\JournalEntry;
use App\Models\OpeningBalanceDraft;
use App\Models\OpeningStockBatch;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpeningStockFullQaTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_full_opening_flow_two_batches_pending_sale_reconciliation_and_daily_transactions(): void
    {
        $startDate = now()->subDay()->toDateString();

        $partA = SparePart::create([
            'sku' => 'QA-PART-A',
            'name' => 'Barang QA A',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 0,
            'selling_price' => 0,
        ]);
        $partB = SparePart::create([
            'sku' => 'QA-PART-B',
            'name' => 'Barang QA B',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 0,
            'selling_price' => 60000,
        ]);
        $partC = SparePart::create([
            'sku' => 'QA-PART-C',
            'name' => 'Barang QA C',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 0,
            'selling_price' => 0,
        ]);

        // 1. Simpan draft saldo umum dan muat ulang halaman setup.
        $this->post(route('accounting.opening-draft.store'), [
            'start_date' => $startDate,
            'cash' => 500000,
            'bank' => 1000000,
            'receivables' => 250000,
            'payables' => 150000,
        ])->assertSessionHasNoErrors();

        $this->get(route('accounting.setup'))
            ->assertOk()
            ->assertSee('id="opening-balances-form"', false)
            ->assertSee('Rp 500.000,00');

        // 2. Simpan dua draft batch stok, lalu muat ulang dan edit batch pertama.
        $this->post(route('accounting.opening-stock-batches.store'), [
            'notes' => 'Batch satu',
            'lines' => [
                ['part_id' => $partA->id, 'quantity' => 4, 'unit_cost' => 10000],
                ['part_id' => $partB->id, 'quantity' => 2, 'unit_cost' => 5000],
            ],
        ])->assertSessionHasNoErrors();

        // Barang yang sama di draft aktif lain harus ditolak (guard duplikat).
        $this->post(route('accounting.opening-stock-batches.store'), [
            'notes' => 'Batch dua',
            'lines' => [['part_id' => $partA->id, 'quantity' => 1, 'unit_cost' => 11000]],
        ])->assertSessionHasErrors('lines');

        $this->assertSame(1, OpeningStockBatch::count());

        $this->post(route('accounting.opening-stock-batches.store'), [
            'notes' => 'Batch dua',
            'lines' => [
                ['part_id' => $partC->id, 'quantity' => 3, 'unit_cost' => 6000],
            ],
        ])->assertSessionHasNoErrors();

        $batchOne = OpeningStockBatch::query()->orderBy('id')->firstOrFail();
        $batchTwo = OpeningStockBatch::query()->orderBy('id')->skip(1)->firstOrFail();

        $this->get(route('accounting.opening-stock', ['batch' => $batchOne->id]))
            ->assertOk()
            ->assertSee('QA-PART-A')
            ->assertSee('value="4"', false);

        // 3. Mulai pembukuan: setting dan jurnal saldo umum sekali saja.
        $this->post(route('accounting.opening.start'))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasNoErrors();

        $this->post(route('accounting.opening.start'))->assertSessionHasErrors('accounting');
        $this->assertSame(1, AccountingSetting::count());
        $this->assertSame('posted', OpeningBalanceDraft::firstOrFail()->status);
        $this->assertSame(1, JournalEntry::where('source_type', 'opening')->count());

        $openingEntry = JournalEntry::where('source_type', 'opening')->with('lines.account')->firstOrFail();
        $this->assertSame('SALDO-AWAL', $openingEntry->reference);
        $this->assertSame(0.0, round($openingEntry->lines->sum(fn ($l) => (float) $l->debit) - $openingEntry->lines->sum(fn ($l) => (float) $l->credit), 2));
        $this->assertFalse($openingEntry->lines->contains(fn ($l) => $l->account->code === '12000000'));

        // 4. Draft penjualan dibuat sebelum layer ada; diselesaikan setelah layer terbentuk.
        $customer = Customer::create(['name' => 'Pelanggan QA', 'phone' => '08123456789']);
        $this->postJson('/sales/drafts', [
            'customer_id' => $customer->id,
            'payment_method' => 'cash',
            'paid' => 0,
            'price_level' => 1,
            'items' => [
                ['type' => 'part', 'id' => $partA->id, 'quantity' => 2, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $sale = Sale::firstOrFail();
        $partA->refresh();
        $this->assertSame(0, $partA->stock);
        $this->assertSame(0, InventoryCostLayer::count());

        // 5. Proses kedua batch: nomor berbeda, satu jurnal per batch, layer per barang.
        $this->post(route('accounting.opening-stock-batches.process', $batchOne))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasNoErrors();
        $this->post(route('accounting.opening-stock-batches.process', $batchTwo))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasNoErrors();

        $batchOne->refresh();
        $batchTwo->refresh();
        $this->assertSame('posted', $batchOne->status);
        $this->assertSame('posted', $batchTwo->status);
        $this->assertNotNull($batchOne->transaction_number);
        $this->assertNotNull($batchTwo->transaction_number);
        $this->assertNotSame($batchOne->transaction_number, $batchTwo->transaction_number);
        $this->assertSame(2, JournalEntry::where('source_type', 'opening_stock_batch')->count());

        $entryOne = JournalEntry::where('source_type', 'opening_stock_batch')
            ->where('reference', $batchOne->transaction_number)
            ->with('lines.account')
            ->firstOrFail();
        $this->assertSame((int) $batchOne->id, $entryOne->source_id);
        $this->assertSame('50000.00', $entryOne->lines->firstWhere('account.code', '12000000')->debit);
        $this->assertSame('50000.00', $entryOne->lines->firstWhere('account.code', '39000000')->credit);

        $entryTwo = JournalEntry::where('source_type', 'opening_stock_batch')
            ->where('reference', $batchTwo->transaction_number)
            ->with('lines.account')
            ->firstOrFail();
        $this->assertSame('18000.00', $entryTwo->lines->firstWhere('account.code', '12000000')->debit);

        $this->assertSame(3, InventoryCostLayer::count());
        $this->assertDatabaseHas('inventory_cost_layers', [
            'spare_part_id' => $partA->id,
            'source_type' => 'staged_opening_batch',
            'quantity_received' => 4,
            'value_remaining' => '40000.00',
        ]);
        $this->assertDatabaseHas('inventory_cost_layers', [
            'spare_part_id' => $partC->id,
            'source_type' => 'staged_opening_batch',
            'quantity_received' => 3,
            'value_remaining' => '18000.00',
        ]);
        $this->assertSame(3, StockMovement::count());

        $startSetting = AccountingSetting::firstOrFail();
        $this->assertSame($startDate, $entryOne->entry_date->toDateString());
        $this->assertSame($startDate, $startSetting->start_date->toDateString());

        // 6. Arsip posted hanya-baca dan tidak dapat diproses ulang.
        $this->get(route('accounting.opening-stock', ['batch' => $batchOne->id]))
            ->assertOk()
            ->assertSee('Sudah diproses')
            ->assertSee($batchOne->transaction_number)
            ->assertDontSee('id="stock-batch-save-draft"', false);

        $this->post(route('accounting.opening-stock-batches.process', $batchOne))->assertNotFound();
        $this->delete(route('accounting.opening-stock-batches.destroy', $batchOne))->assertNotFound();
        $this->assertSame(4, $partA->fresh()->stock + 1 - 1);

        // 7. Rekonsiliasi pending: penjualan yang menunggu layer kini dapat diproses.
        $this->post(route('sales.finish', $sale), [
            'payment_method' => 'cash',
            'paid' => 120000,
        ])->assertRedirect(route('sales.show', $sale));

        $sale->refresh();
        $this->assertNotSame('draft', $sale->status);
        $remainingA = InventoryCostLayer::where('spare_part_id', $partA->id)->firstOrFail();
        $this->assertSame('20000.00', (string) $remainingA->value_remaining);

        // 8. Transaksi pembelian existing tetap normal setelah saldo awal.
        $supplier = Supplier::create(['name' => 'Supplier QA', 'phone' => '08987654321']);
        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'items' => [
                ['spare_part_id' => $partB->id, 'quantity' => 2, 'unit_cost' => 7000, 'discount_percent' => 0],
            ],
        ])->assertOk();

        $purchase = Purchase::firstOrFail();
        $this->postJson(route('purchases.post', $purchase), [
            'payment_method' => 'credit',
            'paid' => 0,
        ])->assertOk();

        $purchase->refresh();
        $this->assertSame('posted', $purchase->status);
        $this->assertSame(4, $partB->fresh()->stock);
        $this->assertSame(5, StockMovement::count());
    }
}
