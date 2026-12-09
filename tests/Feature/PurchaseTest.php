<?php

namespace Tests\Feature;

use App\Models\Purchase;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_purchase_draft_can_be_posted_with_supplier_credit_and_stock_is_received(): void
    {
        $supplier = Supplier::create(['name' => 'Sumber Rejeki', 'phone' => '08123456789']);
        $part = SparePart::create([
            'sku' => 'OIL-001',
            'name' => 'Oli mesin',
            'unit' => 'botol',
            'stock' => 4,
            'minimum_stock' => 1,
            'purchase_price' => 40000,
            'selling_price' => 55000,
            'supplier_id' => $supplier->id,
        ]);

        $createPage = $this->get(route('purchases.create'))
            ->assertOk()
            ->assertSee('Supplier & faktur pembelian')
            ->assertSee('Cari / pilih barang')
            ->assertSee('partSearchDialog')
            ->assertSee('DISKON')
            ->assertSee('id="paymentMethod"', false)
            ->assertSee('value="cash"', false)
            ->assertSee('value="transfer"', false)
            ->assertSee('value="credit"', false)
            ->assertDontSee('id="saveDraft"', false)
            ->assertDontSee('value="qris"', false);
        $createPage->assertSee('"spare_part_id":""', false);

        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'supplier_invoice_number' => 'INV-SUP-101',
            'items' => [
                ['spare_part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 40000, 'discount_percent' => 10],
            ],
        ])->assertOk()->assertJsonStructure(['id', 'number']);

        $purchase = Purchase::with('items')->firstOrFail();
        $this->assertSame('PB-'.now()->format('Y').'-000001', $purchase->number);
        $this->assertSame('draft', $purchase->status);
        $this->assertSame('72000.00', $purchase->total);
        $this->assertSame('10.00', $purchase->items[0]->discount_percent);
        $this->assertSame('8000.00', $purchase->items[0]->discount_amount);
        $this->assertSame(4, $part->fresh()->stock);
        $this->assertSame(0, StockMovement::count());
        $purchaseList = $this->get(route('purchases.index'))
            ->assertOk()
            ->assertSee($purchase->number)
            ->assertSee('Edit')
            ->assertSee('Posting')
            ->assertSee('Delete');
        $this->assertSame(1, substr_count($purchaseList->getContent(), 'href="'.route('purchases.create').'"'));

        $this->postJson(route('purchases.post', $purchase), [
            'payment_method' => 'credit',
            'paid' => 20000,
        ])->assertOk()->assertJsonPath('redirect', route('purchases.show', $purchase));

        $purchase->refresh();
        $this->assertSame('posted', $purchase->status);
        $this->assertSame('20000.00', $purchase->paid);
        $this->assertSame('52000.00', $purchase->remaining);
        $this->assertSame(6, $part->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'spare_part_id' => $part->id,
            'type' => 'masuk',
            'quantity' => 2,
            'stock_before' => 4,
            'stock_after' => 6,
            'reference' => $purchase->number,
        ]);
        $this->get(route('purchases.index'))
            ->assertOk()
            ->assertDontSee('Buku Utang Supplier')
            ->assertSee($purchase->number)
            ->assertSee('Sumber Rejeki');
        $this->get(route('debts.index'))
            ->assertOk()
            ->assertSee('Hutang belum lunas')
            ->assertSee('Sumber Rejeki')
            ->assertSee('52.000')
            ->assertSee('Laporan hutang supplier')
            ->assertSee('name="amount"', false);
        $this->get(route('purchases.show', $purchase))
            ->assertOk()
            ->assertSee('INV-SUP-101')
            ->assertSee('Sisa utang supplier')
            ->assertSee('Diskon item')
            ->assertSee('8.000');
        $this->from(route('purchases.index'))
            ->delete(route('suppliers.destroy', $supplier))
            ->assertRedirect(route('purchases.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id]);

        $this->post(route('debts.payments.store', $purchase), [
            'method' => 'transfer',
            'amount' => 52000,
            'notes' => 'Pelunasan',
        ])->assertRedirect(route('debts.index'));
        $this->assertSame('72000.00', $purchase->fresh()->paid);
        $this->assertSame('0.00', $purchase->fresh()->remaining);
        $this->assertCount(2, $purchase->payments);
        $this->get(route('debts.index'))
            ->assertOk()
            ->assertSee('Tidak ada hutang supplier yang belum lunas.')
            ->assertSee('Lunas');
    }

    public function test_purchase_cannot_be_posted_with_insufficient_cash_and_does_not_change_stock(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier A']);
        $part = SparePart::create([
            'sku' => 'FLT-001',
            'name' => 'Filter oli',
            'unit' => 'pcs',
            'stock' => 3,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);
        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'items' => [['spare_part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 10000, 'discount_percent' => 0]],
        ])->assertOk();
        $purchase = Purchase::firstOrFail();

        $this->postJson(route('purchases.post', $purchase), [
            'payment_method' => 'cash',
            'paid' => 1000,
        ])->assertUnprocessable()->assertJsonValidationErrors('paid');

        $this->assertSame('draft', $purchase->fresh()->status);
        $this->assertSame(3, $part->fresh()->stock);
        $this->assertSame(0, StockMovement::count());
    }

    public function test_cash_and_transfer_purchases_post_with_their_expected_payment_amounts(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier Pembayaran']);
        $part = SparePart::create([
            'sku' => 'BRK-001',
            'name' => 'Kampas rem',
            'unit' => 'set',
            'stock' => 0,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);

        foreach ([
            ['method' => 'cash', 'paid' => 12000, 'change' => '2000.00'],
            ['method' => 'transfer', 'paid' => 10000, 'change' => '0.00'],
        ] as $payment) {
            $this->postJson(route('purchases.drafts.store'), [
                'supplier_id' => $supplier->id,
                'items' => [['spare_part_id' => $part->id, 'quantity' => 1, 'unit_cost' => 10000, 'discount_percent' => 0]],
            ])->assertOk();

            $purchase = Purchase::query()->latest('id')->firstOrFail();
            $this->postJson(route('purchases.post', $purchase), [
                'payment_method' => $payment['method'],
                'paid' => $payment['paid'],
            ])->assertOk();

            $this->assertSame('posted', $purchase->fresh()->status);
            $this->assertSame($payment['change'], $purchase->fresh()->change);
        }

        $this->assertSame(2, $part->fresh()->stock);
        $this->assertDatabaseCount('purchase_payments', 2);
        $this->get(route('debts.index'))
            ->assertSee('Tidak ada hutang supplier yang belum lunas.')
            ->assertSee('Laporan hutang supplier');
    }

    public function test_purchase_draft_rejects_line_totals_above_decimal_capacity(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier B']);
        $part = SparePart::create([
            'sku' => 'BAT-001',
            'name' => 'Aki',
            'unit' => 'pcs',
            'stock' => 1,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);

        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'items' => [['spare_part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 999999999999.99, 'discount_percent' => 0]],
        ])->assertUnprocessable()->assertJsonValidationErrors('items');

        $this->assertDatabaseCount('purchases', 0);

        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'items' => [['spare_part_id' => $part->id, 'quantity' => 1, 'unit_cost' => 10000, 'discount_percent' => 100.01]],
        ])->assertUnprocessable()->assertJsonValidationErrors('items.0.discount_percent');
        $this->assertDatabaseCount('purchases', 0);
    }

    public function test_purchase_numbers_increment_and_reset_each_year(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier Nomor']);
        $part = SparePart::create([
            'sku' => 'NUM-001',
            'name' => 'Barang nomor',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 1,
            'purchase_price' => 10000,
            'selling_price' => 15000,
        ]);

        try {
            foreach ([
                ['date' => '2026-12-31 23:59:59', 'number' => 'PB-2026-000001'],
                ['date' => '2027-01-01 00:00:00', 'number' => 'PB-2027-000001'],
                ['date' => '2027-01-01 00:01:00', 'number' => 'PB-2027-000002'],
            ] as $sequence) {
                Carbon::setTestNow($sequence['date']);
                $this->postJson(route('purchases.drafts.store'), [
                    'supplier_id' => $supplier->id,
                    'items' => [['spare_part_id' => $part->id, 'quantity' => 1, 'unit_cost' => 10000, 'discount_percent' => 0]],
                ])->assertOk();
                $this->assertSame($sequence['number'], Purchase::query()->latest('id')->value('number'));
            }
        } finally {
            Carbon::setTestNow();
        }
    }
}
