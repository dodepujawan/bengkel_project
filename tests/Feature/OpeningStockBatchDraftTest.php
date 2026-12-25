<?php

namespace Tests\Feature;

use App\Models\OpeningStockBatch;
use App\Models\Category;
use App\Models\SparePart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpeningStockBatchDraftTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_batch_draft_20_lines_can_be_saved_reloaded_and_updated(): void
    {
        $lines = [];
        for ($i = 1; $i <= 20; $i++) {
            $part = SparePart::create([
                'sku' => 'BATCH-'.$i,
                'name' => 'Barang '.$i,
                'unit' => 'pcs',
                'stock' => 0,
                'minimum_stock' => 0,
                'purchase_price' => 5000,
                'selling_price' => 8000,
            ]);
            $lines[] = ['part_id' => $part->id, 'quantity' => $i, 'unit_cost' => 5000];
        }

        $this->post(route('accounting.opening-stock-batches.store'), [
            'notes' => 'Draft awal',
            'lines' => $lines,
        ])->assertRedirect(route('accounting.setup'));

        $this->assertSame(1, OpeningStockBatch::count());
        $draft = OpeningStockBatch::firstOrFail();
        $this->assertSame('draft', $draft->status);
        $this->assertNull($draft->transaction_number);
        $this->assertCount(20, $draft->lines);

        $this->get(route('accounting.setup', ['batch' => $draft->id]))
            ->assertOk()
            ->assertSee('id="opening-stock-batch-form"', false)
            ->assertSee('id="stock-batch-save-draft"', false);

        $lines[0]['quantity'] = 2;
        $lines[0]['unit_cost'] = 6000;
        $this->post(route('accounting.opening-stock-batches.store'), [
            'batch_id' => $draft->id,
            'notes' => 'Draft diperbarui',
            'lines' => $lines,
        ])->assertRedirect(route('accounting.setup'));

        $this->assertSame(1, OpeningStockBatch::count());
        $this->assertSame('Draft diperbarui', $draft->fresh()->notes);
    }

    public function test_saving_or_deleting_draft_does_not_change_stock_fifo_or_journals(): void
    {
        $part = SparePart::create([
            'sku' => 'NOCHANGE-1',
            'name' => 'Tidak berubah',
            'unit' => 'pcs',
            'stock' => 3,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
        ]);

        $this->post(route('accounting.opening-stock-batches.store'), [
            'lines' => [['part_id' => $part->id, 'quantity' => 5, 'unit_cost' => 5000]],
        ])->assertSessionHasNoErrors();

        $draft = OpeningStockBatch::firstOrFail();
        $this->assertSame(3, $part->fresh()->stock);
        $this->assertFalse($part->fresh()->fifo_opening_confirmed);
        $this->assertDatabaseCount('inventory_cost_layers', 0);
        $this->assertDatabaseCount('stock_movements', 0);
        $this->assertDatabaseCount('journal_entries', 0);

        $this->delete(route('accounting.opening-stock-batches.destroy', $draft))
            ->assertRedirect(route('accounting.setup'));

        $this->assertDatabaseMissing('opening_stock_batches', ['id' => $draft->id]);
        $this->assertSame(3, $part->fresh()->stock);
    }

    public function test_positive_quantity_requires_positive_cost_and_invalid_draft_is_not_replaced(): void
    {
        $part = SparePart::create([
            'sku' => 'COST-1',
            'name' => 'Validasi biaya',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
        ]);

        $this->post(route('accounting.opening-stock-batches.store'), [
            'lines' => [['part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 0]],
        ])->assertSessionHasErrors('lines');

        $this->assertSame(0, OpeningStockBatch::count());
    }

    public function test_duplicate_sku_in_one_draft_and_other_active_draft_is_rejected(): void
    {
        $part = SparePart::create([
            'sku' => 'DUP-BATCH',
            'name' => 'Duplikat',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
        ]);

        $this->post(route('accounting.opening-stock-batches.store'), [
            'lines' => [['part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 5000]],
        ])->assertSessionHasNoErrors();

        $this->post(route('accounting.opening-stock-batches.store'), [
            'lines' => [['part_id' => $part->id, 'quantity' => 3, 'unit_cost' => 6000]],
        ])->assertSessionHasErrors('lines');

        $this->assertSame(1, OpeningStockBatch::count());
    }

    public function test_another_user_cannot_edit_or_delete_draft(): void
    {
        $part = SparePart::create([
            'sku' => 'OWNER-1',
            'name' => 'Milik user lain',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
        ]);

        $draft = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [['part_id' => $part->id, 'sku' => $part->sku, 'name' => $part->name, 'unit' => $part->unit, 'quantity' => 2, 'unit_cost' => 5000, 'system_stock_snapshot' => 0, 'fifo_opening_confirmed' => false]],
        ]);

        $other = User::factory()->create();
        $this->actingAs($other);

        $this->post(route('accounting.opening-stock-batches.store'), [
            'batch_id' => $draft->id,
            'lines' => [['part_id' => $part->id, 'quantity' => 4, 'unit_cost' => 7000]],
        ])->assertNotFound();

        $this->delete(route('accounting.opening-stock-batches.destroy', $draft))->assertNotFound();
    }

    public function test_new_sku_can_be_saved_in_draft_without_creating_master(): void
    {
        $this->post(route('accounting.opening-stock-batches.store'), [
            'lines_payload' => json_encode([[
                'sku' => 'NEW-DRAFT-SKU',
                'name' => 'Barang baru draft',
                'unit' => 'pcs',
                'quantity' => 7,
                'unit_cost' => 12000,
            ]]),
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('spare_parts', ['sku' => 'NEW-DRAFT-SKU']);
        $this->assertSame(1, OpeningStockBatch::count());

        $draft = OpeningStockBatch::firstOrFail();
        $this->get(route('accounting.setup', ['batch' => $draft->id]))
            ->assertOk()
            ->assertSee('NEW-DRAFT-SKU')
            ->assertSee('Barang baru draft')
            ->assertSee('data-line-field="sku"', false)
            ->assertSee('name="lines_payload"', false);
    }

    public function test_existing_part_line_prefills_and_can_be_edited_without_sku_field(): void
    {
        $part = SparePart::create([
            'sku' => 'EDIT-1',
            'name' => 'Barang edit',
            'unit' => 'pcs',
            'stock' => 3,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
        ]);

        $this->post(route('accounting.opening-stock-batches.store'), [
            'lines' => [['part_id' => $part->id, 'quantity' => 5, 'unit_cost' => 5500]],
        ])->assertSessionHasNoErrors();

        $draft = OpeningStockBatch::firstOrFail();

        $this->get(route('accounting.setup', ['batch' => $draft->id]))
            ->assertOk()
            ->assertSee('value="5"', false)
            ->assertSee('value="5500"', false);

        $this->post(route('accounting.opening-stock-batches.store'), [
            'batch_id' => $draft->id,
            'lines' => [['part_id' => $part->id, 'quantity' => 7, 'unit_cost' => 6500]],
        ])->assertSessionHasNoErrors();

        $this->assertSame(7, $draft->fresh()->lines[0]['quantity']);
        $this->assertSame('6500', (string) $draft->fresh()->lines[0]['unit_cost']);
    }

    public function test_catalog_search_is_paginated_and_does_not_replace_selected_draft_lines(): void
    {
        $parts = [];
        for ($i = 1; $i <= 25; $i++) {
            $parts[] = SparePart::create([
                'sku' => sprintf('SEARCH-PART-%02d', $i),
                'name' => sprintf('Kandidat %02d', $i),
                'unit' => 'pcs',
                'stock' => 0,
                'minimum_stock' => 0,
                'purchase_price' => 5000,
                'selling_price' => 8000,
            ]);
        }

        $draft = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [[
                'part_id' => $parts[0]->id,
                'sku' => $parts[0]->sku,
                'name' => $parts[0]->name,
                'unit' => $parts[0]->unit,
                'quantity' => 3,
                'unit_cost' => 5000,
                'system_stock_snapshot' => 0,
                'fifo_opening_confirmed' => false,
            ]],
        ]);

        $this->get(route('accounting.setup', ['batch' => $draft->id]))
            ->assertOk()
            ->assertSee('Kandidat 01')
            ->assertDontSee('Kandidat 25')
            ->assertSee('stock-catalog-query', false)
            ->assertSee('name="lines_payload"', false)
            ->assertDontSee('name="lines[0][part_id]"', false);

        $this->getJson(route('accounting.opening-stock-batches.catalog', ['q' => 'SEARCH-PART']))
            ->assertOk()
            ->assertJsonCount(20, 'data')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->getJson(route('accounting.opening-stock-batches.catalog', ['q' => 'SEARCH-PART', 'page' => 2]))
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('current_page', 2);

        $this->assertSame($parts[0]->sku, $draft->fresh()->lines[0]['sku']);
        $this->assertSame(3, $draft->fresh()->lines[0]['quantity']);
    }

    public function test_catalog_search_filters_categories_and_uncategorized_parts(): void
    {
        $engine = Category::create(['name' => 'Mesin']);
        $body = Category::create(['name' => 'Bodi']);
        SparePart::create([
            'sku' => 'CAT-ENGINE',
            'name' => 'Filter kategori mesin',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
            'category_id' => $engine->id,
        ]);
        SparePart::create([
            'sku' => 'CAT-BODY',
            'name' => 'Filter kategori bodi',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
            'category_id' => $body->id,
        ]);
        SparePart::create([
            'sku' => 'CAT-UNCAT',
            'name' => 'Filter tanpa kategori',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
            'category_id' => null,
        ]);

        $this->get(route('accounting.setup'))
            ->assertOk()
            ->assertSee('value="uncategorized">Belum dikategorikan / non kategori', false)
            ->assertSee('value="'.$engine->id.'">Mesin', false)
            ->assertSee('value="'.$body->id.'">Bodi', false);

        $this->getJson(route('accounting.opening-stock-batches.catalog', ['category' => $engine->id]))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.sku', 'CAT-ENGINE')
            ->assertJsonPath('data.0.category', 'Mesin');

        $this->getJson(route('accounting.opening-stock-batches.catalog', ['category' => 'uncategorized']))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.sku', 'CAT-UNCAT')
            ->assertJsonPath('data.0.category', null);

        $this->getJson(route('accounting.opening-stock-batches.catalog', ['q' => 'CAT-', 'category' => $body->id]))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.sku', 'CAT-BODY');
    }

    public function test_resuming_new_sku_and_adding_master_part_keeps_both_in_same_batch(): void
    {
        $draft = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [[
                'part_id' => null,
                'sku' => 'RESUME-NEW-SKU',
                'name' => 'Barang draft lama',
                'unit' => 'pcs',
                'quantity' => 4,
                'unit_cost' => 12000,
                'system_stock_snapshot' => 0,
                'fifo_opening_confirmed' => false,
            ]],
        ]);
        $part = SparePart::create([
            'sku' => 'RESUME-MASTER-PART',
            'name' => 'Barang master tambahan',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
        ]);

        $this->get(route('accounting.setup', ['batch' => $draft->id]))
            ->assertOk()
            ->assertSee('RESUME-NEW-SKU')
            ->assertSee('value="4"', false)
            ->assertSee('value="12000"', false);

        $this->post(route('accounting.opening-stock-batches.store'), [
            'batch_id' => $draft->id,
            'lines' => [
                [
                    'sku' => 'RESUME-NEW-SKU',
                    'name' => 'Barang draft lama',
                    'unit' => 'pcs',
                    'quantity' => 4,
                    'unit_cost' => 12000,
                ],
                ['part_id' => $part->id, 'quantity' => 2, 'unit_cost' => 6000],
            ],
        ])->assertSessionHasNoErrors();

        $lines = $draft->fresh()->lines;
        $this->assertSame(1, OpeningStockBatch::count());
        $this->assertCount(2, $lines);
        $newLine = collect($lines)->firstWhere('sku', 'RESUME-NEW-SKU');
        $masterLine = collect($lines)->firstWhere('part_id', $part->id);
        $this->assertNotNull($newLine);
        $this->assertNotNull($masterLine);
        $this->assertDatabaseMissing('spare_parts', ['sku' => 'RESUME-NEW-SKU']);
    }

    public function test_malformed_lines_payload_does_not_replace_existing_batch(): void
    {
        $draft = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [['part_id' => null, 'sku' => 'KEEP-ME', 'name' => 'Tetap ada', 'unit' => 'pcs', 'quantity' => 1, 'unit_cost' => 5000]],
        ]);

        $this->from(route('accounting.setup', ['batch' => $draft->id]))
            ->post(route('accounting.opening-stock-batches.store'), [
                'batch_id' => $draft->id,
                'lines_payload' => '{malformed',
            ])
            ->assertRedirect(route('accounting.setup', ['batch' => $draft->id]))
            ->assertSessionHasErrors('lines');

        $this->assertSame('KEEP-ME', $draft->fresh()->lines[0]['sku']);
    }
}
