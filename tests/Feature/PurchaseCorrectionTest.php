<?php

namespace Tests\Feature;

use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SparePart;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PurchaseCorrectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
        $this->initializeAccounting();
    }

    public function test_posted_purchase_qty_and_price_correction_updates_stock_fifo_and_supplier_balance(): void
    {
        [$purchase, $part] = $this->postedPurchase();

        $this->get(route('purchases.show', $purchase))
            ->assertOk()
            ->assertSee('Koreksi pembelian');
        $this->get(route('purchases.corrections.create', $purchase))
            ->assertOk()
            ->assertSee('bukan untuk retur fisik barang');

        $this->post(route('purchases.corrections.store', $purchase), $this->correctionInput($purchase, 4, 12000))
            ->assertRedirect(route('purchases.show', $purchase));

        $this->assertSame('48000.00', $purchase->fresh()->subtotal);
        $this->assertSame('5280.00', $purchase->fresh()->tax_amount);
        $this->assertSame('53280.00', $purchase->fresh()->total);
        $this->assertSame('53280.00', $purchase->fresh()->remaining);
        $this->assertSame(4, $part->fresh()->stock);

        $purchaseItem = $purchase->items()->firstOrFail();
        $this->assertSame(4, $purchaseItem->fresh()->quantity);
        $this->assertSame('12000.00', $purchaseItem->fresh()->unit_cost);
        $this->assertDatabaseHas('inventory_cost_layers', [
            'source_type' => 'purchase',
            'source_id' => $purchaseItem->id,
            'quantity_received' => 4,
            'quantity_remaining' => 4,
            'value_remaining' => '48000.00',
        ]);
        $this->assertDatabaseHas('purchase_corrections', [
            'purchase_id' => $purchase->id,
            'total_before' => '55500.00',
            'total_after' => '53280.00',
            'reason' => 'Qty dan harga faktur salah input',
        ]);
        $this->assertDatabaseHas('purchase_correction_items', [
            'quantity_before' => 5,
            'quantity_after' => 4,
            'unit_cost_before' => '10000.00',
            'unit_cost_after' => '12000.00',
        ]);
        $this->assertDatabaseHas('journal_entries', ['source_type' => 'purchase_correction']);
        $this->assertDatabaseHas('stock_movements', [
            'spare_part_id' => $part->id,
            'type' => 'opname',
            'quantity' => 1,
            'stock_before' => 5,
            'stock_after' => 4,
        ]);

        $accountLines = DB::table('journal_lines')
            ->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_lines.account_id')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->where('journal_entries.source_type', 'purchase_correction')
            ->pluck('journal_lines.debit', 'chart_of_accounts.code');
        $this->assertSame(2220, (int) $accountLines->get('21000000'));
    }

    public function test_correction_below_amount_already_paid_records_supplier_refund_due(): void
    {
        [$purchase] = $this->postedPurchase(paymentMethod: 'cash', paid: 55500);

        $this->post(route('purchases.corrections.store', $purchase), $this->correctionInput($purchase, 5, 9600))
            ->assertRedirect(route('purchases.show', $purchase));

        $this->assertSame('53280.00', $purchase->fresh()->total);
        $this->get(route('purchases.show', $purchase))
            ->assertOk()
            ->assertSee('Piutang pengembalian supplier akibat koreksi: Rp 2.220');
        $this->assertDatabaseHas('journal_lines', [
            'journal_entry_id' => DB::table('journal_entries')->where('source_type', 'purchase_correction')->value('id'),
            'account_id' => DB::table('chart_of_accounts')->where('code', '11300000')->value('id'),
            'debit' => '2220.00',
            'credit' => '0.00',
        ]);
    }

    public function test_later_correction_reduces_existing_supplier_refund_due_before_creating_new_payable(): void
    {
        [$purchase] = $this->postedPurchase(paymentMethod: 'cash', paid: 55500);
        $this->post(route('purchases.corrections.store', $purchase), $this->correctionInput($purchase, 5, 9600))
            ->assertRedirect(route('purchases.show', $purchase));

        $this->post(route('purchases.corrections.store', $purchase), $this->correctionInput($purchase, 5, 11000))
            ->assertRedirect(route('purchases.show', $purchase));

        $this->assertSame('61050.00', $purchase->fresh()->total);
        $this->assertSame('5550.00', $purchase->fresh()->remaining);
        $this->get(route('purchases.show', $purchase))
            ->assertOk()
            ->assertDontSee('Piutang pengembalian supplier akibat koreksi:');
        $refundAccount = DB::table('chart_of_accounts')->where('code', '11300000')->value('id');
        $netRefundBalance = (float) DB::table('journal_lines')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')
            ->where('journal_entries.source_type', 'purchase_correction')
            ->where('journal_lines.account_id', $refundAccount)
            ->sum(DB::raw('journal_lines.debit - journal_lines.credit'));
        $this->assertSame(0.0, $netRefundBalance);
    }

    public function test_purchase_correction_is_rejected_after_its_fifo_layer_was_used_by_a_sale(): void
    {
        [$purchase, $part] = $this->postedPurchase();
        $this->postJson(route('sales.drafts.store'), [
            'items' => [['type' => 'part', 'id' => $part->id, 'quantity' => 1, 'discount_percent' => 0]],
        ])->assertOk();
        $sale = Sale::query()->firstOrFail();
        $this->postJson(route('sales.finish', $sale), [
            'payment_method' => 'cash',
            'paid' => $sale->total,
        ])->assertOk();

        $this->get(route('purchases.corrections.create', $purchase))
            ->assertRedirect(route('purchases.show', $purchase))
            ->assertSessionHasErrors('purchase');
        $this->post(route('purchases.corrections.store', $purchase), $this->correctionInput($purchase, 4, 12000))
            ->assertSessionHasErrors('purchase');

        $this->assertSame(5, $purchase->items()->firstOrFail()->fresh()->quantity);
        $this->assertSame(4, $part->fresh()->stock);
        $this->assertDatabaseCount('purchase_corrections', 0);
    }

    public function test_purchase_correction_is_rejected_after_a_return_was_posted(): void
    {
        [$purchase] = $this->postedPurchase();
        $item = $purchase->items()->firstOrFail();
        $this->post(route('purchases.returns.store', $purchase), [
            'return_date' => now()->toDateString(),
            'settlement_method' => 'supplier_credit',
            'items' => [['purchase_item_id' => $item->id, 'quantity' => 1]],
        ])->assertRedirect(route('purchases.show', $purchase));

        $this->get(route('purchases.corrections.create', $purchase))
            ->assertRedirect(route('purchases.show', $purchase))
            ->assertSessionHasErrors('purchase');
        $this->assertDatabaseCount('purchase_corrections', 0);
    }

    public function test_correction_recalculates_inclusive_vat_and_fifo_value(): void
    {
        [$purchase, $part] = $this->postedPurchase(taxMode: 'include', discountPercent: 10);

        $this->post(route('purchases.corrections.store', $purchase), $this->correctionInput($purchase, 4, 12000))
            ->assertRedirect(route('purchases.show', $purchase));

        $item = $purchase->items()->firstOrFail();
        $this->assertSame('38918.92', $purchase->fresh()->subtotal);
        $this->assertSame('4281.08', $purchase->fresh()->tax_amount);
        $this->assertSame('43200.00', $purchase->fresh()->total);
        $this->assertDatabaseHas('inventory_cost_layers', [
            'source_id' => $item->id,
            'quantity_remaining' => 4,
            'value_remaining' => '38918.92',
        ]);
        $this->assertSame(4, $part->fresh()->stock);
    }

    public function test_return_after_correction_uses_corrected_fifo_cost(): void
    {
        [$purchase, $part] = $this->postedPurchase();
        $this->post(route('purchases.corrections.store', $purchase), $this->correctionInput($purchase, 4, 12000))
            ->assertRedirect(route('purchases.show', $purchase));
        $item = $purchase->items()->firstOrFail();

        $this->post(route('purchases.returns.store', $purchase), [
            'return_date' => now()->toDateString(),
            'settlement_method' => 'supplier_credit',
            'items' => [['purchase_item_id' => $item->id, 'quantity' => 1]],
        ])->assertRedirect(route('purchases.show', $purchase));

        $this->assertDatabaseHas('purchase_return_items', [
            'purchase_item_id' => $item->id,
            'quantity' => 1,
            'amount' => '12000.00',
        ]);
        $this->assertSame(3, $part->fresh()->stock);
        $this->assertSame('39960.00', $purchase->fresh()->remaining);
    }

    private function correctionInput(Purchase $purchase, int $quantity, int $unitCost): array
    {
        $item = $purchase->items()->firstOrFail();

        return [
            'correction_date' => now()->toDateString(),
            'reason' => 'Qty dan harga faktur salah input',
            'items' => [[
                'purchase_item_id' => $item->id,
                'quantity' => $quantity,
                'unit_cost' => $unitCost,
            ]],
        ];
    }

    private function postedPurchase(
        string $paymentMethod = 'credit',
        int $paid = 0,
        string $taxMode = 'exclude',
        int $discountPercent = 0,
    ): array
    {
        $supplier = Supplier::create(['name' => 'Supplier Koreksi']);
        $part = SparePart::create([
            'sku' => 'COR-'.uniqid(),
            'name' => 'Barang koreksi',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 10000,
            'selling_price' => 20000,
        ]);

        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'tax_mode' => $taxMode,
            'items' => [[
                'spare_part_id' => $part->id,
                'quantity' => 5,
                'unit_cost' => 10000,
                'discount_percent' => $discountPercent,
            ]],
        ])->assertOk();
        $purchase = Purchase::query()->firstOrFail();
        $this->postJson(route('purchases.post', $purchase), [
            'payment_method' => $paymentMethod,
            'paid' => $paid,
        ])->assertOk();

        return [$purchase->fresh(), $part->fresh()];
    }

    private function initializeAccounting(): void
    {
        $this->post(route('accounting.opening.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 100000,
            'bank' => 0,
            'receivables' => 0,
            'payables' => 0,
            'stock_costs' => [],
        ])->assertRedirect(route('accounting.index'));
    }
}
