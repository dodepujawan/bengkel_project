<?php

namespace Tests\Feature;

use App\Models\JournalEntry;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SaleItemFifoAllocation;
use App\Models\SalesReturnFifoAllocation;
use App\Models\Service;
use App\Models\SparePart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class SalesHj4PersistenceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private function part(array $attributes = []): SparePart
    {
        return SparePart::create(array_merge([
            'sku' => 'HJ4P-'.uniqid(),
            'name' => 'Barang HJ4',
            'unit' => 'pcs',
            'stock' => 10,
            'minimum_stock' => 0,
            'purchase_price' => 30000,
            'selling_price' => 50000,
            'hj1' => 50000,
            'hj2' => 48000,
            'hj3' => 45000,
            'hj4' => 60000,
            'service_price' => 10000,
        ], $attributes));
    }

    private function initializeAccounting(array $stockCosts = []): void
    {
        $this->post(route('accounting.opening.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 0,
            'bank' => 0,
            'receivables' => 0,
            'payables' => 0,
            'stock_costs' => $stockCosts,
        ])->assertRedirect(route('accounting.index'));
    }

    private function draftLine(SparePart $part, ?array $installation = null, array $overrides = []): array
    {
        $line = array_merge([
            'type' => 'part',
            'id' => $part->id,
            'quantity' => 2,
            'discount_percent' => 0,
            'is_manual_price' => false,
        ], $overrides);
        if ($installation !== null) {
            $line['installation'] = $installation;
        }

        return $line;
    }

    public function test_hj4_creates_one_parent_part_and_one_linked_installation_child(): void
    {
        $part = $this->part();

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj4',
            'items' => [$this->draftLine($part, [
                'quantity' => 1,
                'discount_percent' => 0,
                'is_manual_price' => false,
            ])],
        ])->assertOk()->assertJsonPath('total', 110000);

        $sale = Sale::firstOrFail();
        $this->assertCount(2, $sale->items);
        $parent = $sale->items()->whereNull('parent_sale_item_id')->firstOrFail();
        $child = $sale->items()->whereNotNull('parent_sale_item_id')->firstOrFail();
        $this->assertSame('part', $parent->item_type);
        $this->assertSame($part->id, $parent->spare_part_id);
        $this->assertSame(1, $parent->installation_quantity);
        $this->assertSame('50000.00', $parent->unit_price);
        $this->assertSame('100000.00', $parent->subtotal);
        $this->assertSame('service', $child->item_type);
        $this->assertNull($child->service_id);
        $this->assertSame($parent->id, $child->parent_sale_item_id);
        $this->assertSame('Pemasangan Barang HJ4', $child->name);
        $this->assertSame(1, $child->quantity);
        $this->assertSame('10000.00', $child->unit_price);
        $this->assertSame('10000.00', $child->subtotal);
        $this->assertSame('110000.00', $sale->total);
    }

    public function test_edited_installation_quantity_manual_price_and_discount_survive_reload(): void
    {
        $part = $this->part();
        $payload = [
            'price_source' => 'hj4',
            'items' => [$this->draftLine($part, [
                'quantity' => 1,
                'discount_percent' => 10,
                'is_manual_price' => true,
                'unit_price' => 15000,
            ], [
                'is_manual_price' => true,
                'unit_price' => 52000,
            ])],
        ];

        $this->postJson('/sales/drafts', $payload)
            ->assertOk()
            ->assertJsonPath('total', 117500)
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.installation.quantity', 1)
            ->assertJsonPath('items.0.installation.unit_price', 15000)
            ->assertJsonPath('items.0.installation.source_price', 10000)
            ->assertJsonPath('items.0.installation.is_manual_price', true)
            ->assertJsonPath('items.0.installation.discount_percent', 10);

        $sale = Sale::firstOrFail();
        $child = $sale->items()->whereNotNull('parent_sale_item_id')->firstOrFail();
        $this->assertSame('15000.00', $child->unit_price);
        $this->assertSame('1500.00', $child->discount_amount);
        $this->assertSame('13500.00', $child->subtotal);

        $this->get('/sales/'.$sale->id.'/edit')
            ->assertOk()
            ->assertSee('"unit_price":15000', false)
            ->assertSee('"source_price":10000', false)
            ->assertSee('"is_manual_price":true', false)
            ->assertDontSee('"name":"Pemasangan Barang HJ4"', false);

        $this->putJson('/sales/drafts/'.$sale->id, $payload)
            ->assertOk()
            ->assertJsonPath('total', 117500)
            ->assertJsonCount(1, 'items')
            ->assertJsonPath('items.0.installation.quantity', 1)
            ->assertJsonPath('items.0.installation.unit_price', 15000);
        $this->assertSame(1, $sale->items()->whereNotNull('parent_sale_item_id')->count());
    }

    public function test_zero_installation_quantity_saves_zero_on_parent_without_child(): void
    {
        $part = $this->part();

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj4',
            'items' => [$this->draftLine($part, [
                'quantity' => 0,
                'discount_percent' => 0,
                'is_manual_price' => false,
            ])],
        ])->assertOk()->assertJsonPath('total', 100000);

        $sale = Sale::firstOrFail();
        $this->assertCount(1, $sale->items);
        $parent = $sale->items()->firstOrFail();
        $this->assertSame(0, $parent->installation_quantity);
        $this->assertSame(0, $sale->items()->whereNotNull('parent_sale_item_id')->count());

        $this->get('/sales/'.$sale->id.'/edit')
            ->assertOk()
            ->assertSee('"quantity":0', false);
    }

    public function test_non_hj4_sources_never_create_installation_and_reject_installation_payload(): void
    {
        $part = $this->part();
        foreach (['hj1', 'hj2', 'hj3', 'customer'] as $source) {
            $this->postJson('/sales/drafts', [
                'price_source' => $source,
                'items' => [$this->draftLine($part)],
            ])->assertOk();

            $sale = Sale::query()->latest('id')->firstOrFail();
            $this->assertSame(1, $sale->items()->count());
            $this->assertNull($sale->items()->firstOrFail()->installation_quantity);
        }

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj1',
            'items' => [$this->draftLine($part, [
                'quantity' => 1,
                'discount_percent' => 0,
                'is_manual_price' => false,
            ])],
        ])->assertUnprocessable()->assertJsonValidationErrors(['items']);
    }

    public function test_failed_child_write_rolls_back_entire_draft_update(): void
    {
        $part = $this->part();
        $this->postJson('/sales/drafts', [
            'price_source' => 'hj4',
            'items' => [$this->draftLine($part, [
                'quantity' => 1,
                'discount_percent' => 0,
                'is_manual_price' => false,
            ])],
        ])->assertOk();
        $sale = Sale::firstOrFail();

        SaleItem::creating(function (SaleItem $item): void {
            if ($item->parent_sale_item_id !== null) {
                throw new RuntimeException('Simulasi gagal menulis child.');
            }
        });

        try {
            $this->withoutExceptionHandling()->putJson('/sales/drafts/'.$sale->id, [
                'price_source' => 'hj4',
                'items' => [$this->draftLine($part, [
                    'quantity' => 2,
                    'discount_percent' => 0,
                    'is_manual_price' => false,
                ], ['quantity' => 3])],
            ]);
            $this->fail('Penulisan child seharusnya gagal.');
        } catch (RuntimeException) {
            // rollback harus memulihkan seluruh draft
        }

        $sale->refresh();
        $this->assertSame('110000.00', $sale->total);
        $this->assertCount(2, $sale->items);
        $this->assertSame(1, $sale->items()->whereNull('parent_sale_item_id')->firstOrFail()->installation_quantity);
        $this->assertSame(1, $sale->items()->whereNotNull('parent_sale_item_id')->firstOrFail()->quantity);
    }

    public function test_finished_sale_posts_separate_revenue_accounts_and_fifo_only_for_parent(): void
    {
        $part = $this->part();
        $this->initializeAccounting([$part->id => 30000]);
        $service = Service::create(['code' => 'JSA-UMUM', 'name' => 'Jasa Umum', 'price' => 20000]);

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj4',
            'items' => [
                $this->draftLine($part, [
                    'quantity' => 1,
                    'discount_percent' => 0,
                    'is_manual_price' => false,
                ]),
                ['type' => 'service', 'id' => $service->id, 'quantity' => 1, 'discount_percent' => 0, 'is_manual_price' => false],
            ],
        ])->assertOk()->assertJsonPath('total', 130000);

        $sale = Sale::firstOrFail();
        $this->postJson(route('sales.finish', $sale), ['payment_method' => 'cash', 'paid' => 130000])
            ->assertOk();
        $sale->refresh();
        $this->assertSame('POSTED', $sale->stock_status);
        $this->assertSame(8, $part->fresh()->stock);

        $saleEntry = JournalEntry::query()->where('source_type', 'sale')->where('source_id', $sale->id)->firstOrFail();
        $credits = $saleEntry->lines->keyBy(fn ($line) => $line->account->code)->map(fn ($line) => (int) round((float) $line->credit * 100));
        $this->assertSame(10000000, $credits->get('41000000'));
        $this->assertSame(3000000, $credits->get('41100000'));

        $cogsEntry = JournalEntry::query()->where('source_type', 'sale_cogs')->where('source_id', $sale->id)->firstOrFail();
        $cogsCredits = $cogsEntry->lines->keyBy(fn ($line) => $line->account->code)->map(fn ($line) => (int) round((float) $line->credit * 100));
        $this->assertSame(6000000, $cogsCredits->get('12000000'));

        $parent = $sale->items()->whereNull('parent_sale_item_id')->where('item_type', 'part')->firstOrFail();
        $child = $sale->items()->whereNotNull('parent_sale_item_id')->firstOrFail();
        $this->assertSame(1, SaleItemFifoAllocation::query()->where('sale_item_id', $parent->id)->count());
        $this->assertSame(2, (int) SaleItemFifoAllocation::query()->where('sale_item_id', $parent->id)->sum('quantity'));
        $this->assertSame(0, SaleItemFifoAllocation::query()->where('sale_item_id', $child->id)->count());
        $this->assertSame(0, DB::table('inventory_cost_layers')->where('source_type', 'sale_item')->where('source_id', $child->id)->count());
    }

    public function test_nota_and_raw_print_display_two_components_separately(): void
    {
        $part = $this->part();
        $this->initializeAccounting([$part->id => 30000]);

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj4',
            'items' => [$this->draftLine($part, [
                'quantity' => 1,
                'discount_percent' => 0,
                'is_manual_price' => false,
            ])],
        ])->assertOk();
        $sale = Sale::firstOrFail();
        $this->postJson(route('sales.finish', $sale), ['payment_method' => 'cash', 'paid' => 110000])->assertOk();

        $this->get(route('sales.show', $sale))
            ->assertOk()
            ->assertSee('Barang HJ4')
            ->assertSee('Pemasangan Barang HJ4')
            ->assertSee('Pemasangan')
            ->assertSee('Spare part');

        $this->getJson(route('sales.print-data', $sale))
            ->assertOk()
            ->assertJsonPath('items.0.name', 'Barang HJ4')
            ->assertJsonPath('items.0.quantity', 2)
            ->assertJsonPath('items.0.subtotal', 100000)
            ->assertJsonPath('items.0.is_installation', false)
            ->assertJsonPath('items.1.name', 'Pemasangan Barang HJ4')
            ->assertJsonPath('items.1.quantity', 1)
            ->assertJsonPath('items.1.unit_price', 10000)
            ->assertJsonPath('items.1.subtotal', 10000)
            ->assertJsonPath('items.1.is_installation', true)
            ->assertJsonPath('total', 110000);
    }

    public function test_return_of_installation_refunds_without_stock_and_part_return_uses_fifo(): void
    {
        $part = $this->part();
        $this->initializeAccounting([$part->id => 30000]);

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj4',
            'items' => [$this->draftLine($part, [
                'quantity' => 1,
                'discount_percent' => 0,
                'is_manual_price' => false,
            ])],
        ])->assertOk();
        $sale = Sale::firstOrFail();
        $this->postJson(route('sales.finish', $sale), ['payment_method' => 'cash', 'paid' => 110000])->assertOk();

        $parent = $sale->items()->whereNull('parent_sale_item_id')->firstOrFail();
        $child = $sale->items()->whereNotNull('parent_sale_item_id')->firstOrFail();

        $this->get(route('sales.returns.create', $sale))
            ->assertOk()
            ->assertSee('PEMASANGAN');

        $this->post(route('sales.returns.store', $sale), [
            'return_date' => now()->toDateString(),
            'settlement_method' => 'cash',
            'items' => [['sale_item_id' => $child->id, 'quantity' => 1]],
        ])->assertRedirect(route('sales.show', $sale));

        $this->assertSame(8, $part->fresh()->stock);
        $this->assertSame(0, (int) DB::table('sales_return_items')->where('sale_item_id', $child->id)->sum('cost_total'));
        $installReturn = DB::table('sales_return_items')->where('sale_item_id', $child->id)->firstOrFail();
        $this->assertSame(10000.0, (float) $installReturn->amount);
        $this->assertSame(0, SalesReturnFifoAllocation::count());

        $this->post(route('sales.returns.store', $sale), [
            'return_date' => now()->toDateString(),
            'settlement_method' => 'cash',
            'items' => [['sale_item_id' => $parent->id, 'quantity' => 1]],
        ])->assertRedirect(route('sales.show', $sale));

        $this->assertSame(9, $part->fresh()->stock);
        $this->assertSame(1, SalesReturnFifoAllocation::count());
    }

    public function test_hj4_with_non_positive_goods_component_is_rejected(): void
    {
        $part = $this->part(['hj1' => 0, 'selling_price' => 0, 'hj4' => 0, 'service_price' => 25000]);

        $this->postJson('/sales/drafts', [
            'price_source' => 'hj4',
            'items' => [$this->draftLine($part)],
        ])->assertUnprocessable()->assertJsonValidationErrors(['items']);

        $this->assertSame(0, Sale::count());
    }

    public function test_deleting_parent_cascades_installation_child(): void
    {
        $part = $this->part();
        $this->postJson('/sales/drafts', [
            'price_source' => 'hj4',
            'items' => [$this->draftLine($part, [
                'quantity' => 1,
                'discount_percent' => 0,
                'is_manual_price' => false,
            ])],
        ])->assertOk();

        $parent = SaleItem::query()->whereNull('parent_sale_item_id')->firstOrFail();
        $child = SaleItem::query()->whereNotNull('parent_sale_item_id')->firstOrFail();
        $parent->delete();

        $this->assertDatabaseMissing('sale_items', ['id' => $child->id]);
    }
}
