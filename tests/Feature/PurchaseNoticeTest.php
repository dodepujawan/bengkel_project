<?php

namespace Tests\Feature;

use App\Models\Purchase;
use App\Models\SparePart;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseNoticeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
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

    private function postPurchase(Supplier $supplier, SparePart $part): Purchase
    {
        $this->postJson(route('purchases.drafts.store'), [
            'supplier_id' => $supplier->id,
            'items' => [['spare_part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 10000, 'discount_percent' => 0]],
        ])->assertOk();

        return Purchase::query()->latest('id')->firstOrFail();
    }

    public function test_first_purchase_without_opening_balance_shows_warning_once_per_sku(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier Peringatan']);
        $part = SparePart::create([
            'sku' => 'NOTICE-001',
            'name' => 'Oli peringatan',
            'unit' => 'botol',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'fifo_opening_confirmed' => false,
        ]);
        $this->initializeAccounting();

        $first = $this->postPurchase($supplier, $part);
        $this->post(route('purchases.post', $first), [
            'payment_method' => 'credit',
            'paid' => 0,
        ])->assertRedirect(route('purchases.show', $first))
            ->assertSessionHas('warning', 'Perhatian: Oli peringatan belum diinput saldo awal. Pembelian ini dianggap sebagai stok FIFO pertama.');
        $this->assertNotNull($part->fresh()->opening_notice_sent_at);
        $this->assertFalse((bool) $part->fresh()->fifo_opening_confirmed);

        $second = $this->postPurchase($supplier, $part);
        $this->post(route('purchases.post', $second), [
            'payment_method' => 'credit',
            'paid' => 0,
        ])->assertRedirect(route('purchases.show', $second))
            ->assertSessionMissing('warning');
    }

    public function test_confirmed_opening_balance_never_triggers_purchase_warning(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier Terkonfirmasi']);
        $part = SparePart::create([
            'sku' => 'NOTICE-002',
            'name' => 'Barang sudah saldo awal',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 10000,
            'selling_price' => 15000,
            'fifo_opening_confirmed' => true,
        ]);
        $this->initializeAccounting();

        $purchase = $this->postPurchase($supplier, $part);
        $this->post(route('purchases.post', $purchase), [
            'payment_method' => 'credit',
            'paid' => 0,
        ])->assertRedirect(route('purchases.show', $purchase))
            ->assertSessionMissing('warning');
        $this->assertNull($part->fresh()->opening_notice_sent_at);
    }
}
