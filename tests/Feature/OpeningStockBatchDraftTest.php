<?php

namespace Tests\Feature;

use App\Models\AccountingSetting;
use App\Models\Category;
use App\Models\InventoryCostLayer;
use App\Models\JournalEntry;
use App\Models\OpeningStockBatch;
use App\Models\SparePart;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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
        ])->assertRedirect(route('accounting.opening-stock'));

        $this->assertSame(1, OpeningStockBatch::count());
        $draft = OpeningStockBatch::firstOrFail();
        $this->assertSame('draft', $draft->status);
        $this->assertNull($draft->transaction_number);
        $this->assertCount(20, $draft->lines);

        $this->get(route('accounting.opening-stock', ['batch' => $draft->id]))
            ->assertOk()
            ->assertSee('id="opening-stock-batch-form"', false)
            ->assertSee('id="stock-add-line"', false)
            ->assertSee('id="stock-catalog-dialog"', false)
            ->assertSee('id="stock-batch-save-draft"', false);

        $lines[0]['quantity'] = 2;
        $lines[0]['unit_cost'] = 6000;
        $this->post(route('accounting.opening-stock-batches.store'), [
            'batch_id' => $draft->id,
            'notes' => 'Draft diperbarui',
            'lines' => $lines,
        ])->assertRedirect(route('accounting.opening-stock'));

        $this->assertSame(1, OpeningStockBatch::count());
        $this->assertSame('Draft diperbarui', $draft->fresh()->notes);
    }

    public function test_ajax_autosaves_keep_added_lines_in_the_same_draft_batch(): void
    {
        $firstPart = SparePart::create([
            'sku' => 'AUTOSAVE-1',
            'name' => 'Barang autosave satu',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 5000,
            'selling_price' => 8000,
        ]);
        $secondPart = SparePart::create([
            'sku' => 'AUTOSAVE-2',
            'name' => 'Barang autosave dua',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 7000,
            'selling_price' => 10000,
        ]);

        $firstSave = $this->postJson(route('accounting.opening-stock-batches.store'), [
            'notes' => 'Autosave',
            'lines_payload' => json_encode([
                ['part_id' => $firstPart->id, 'quantity' => 2, 'unit_cost' => 5000],
            ]),
        ])->assertOk()->assertJsonPath('saved_lines', 1);
        $batchId = $firstSave->json('batch_id');

        $this->postJson(route('accounting.opening-stock-batches.store'), [
            'batch_id' => $batchId,
            'notes' => 'Autosave',
            'lines_payload' => json_encode([
                ['part_id' => $firstPart->id, 'quantity' => 2, 'unit_cost' => 5000],
                ['part_id' => $secondPart->id, 'quantity' => 3, 'unit_cost' => 7000],
            ]),
        ])->assertOk()->assertJsonPath('batch_id', $batchId)->assertJsonPath('saved_lines', 2);

        $this->assertSame(1, OpeningStockBatch::count());
        $this->assertCount(2, OpeningStockBatch::findOrFail($batchId)->lines);

        $this->postJson(route('accounting.opening-stock-batches.store'), [
            'batch_id' => $batchId,
            'lines_payload' => '[]',
        ])->assertOk()->assertJsonPath('saved_lines', 0);

        $this->assertSame(1, OpeningStockBatch::count());
        $this->assertCount(0, OpeningStockBatch::findOrFail($batchId)->lines);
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
            ->assertRedirect(route('accounting.opening-stock'));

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
        $this->get(route('accounting.opening-stock', ['batch' => $draft->id]))
            ->assertOk()
            ->assertSee('NEW-DRAFT-SKU')
            ->assertSee('Barang baru draft')
            ->assertSee('data-line-field="sku"', false)
            ->assertSee('pattern="[0-9]*[1-9][0-9]*"', false)
            ->assertSee('name="lines_payload"', false);
    }

    public function test_new_sku_with_zero_opening_quantity_is_rejected(): void
    {
        $this->post(route('accounting.opening-stock-batches.store'), [
            'lines' => [[
                'sku' => 'ZERO-NEW-SKU',
                'name' => 'Barang tanpa stok awal',
                'unit' => 'pcs',
                'quantity' => 0,
                'unit_cost' => 0,
            ]],
        ])->assertSessionHasErrors('lines');

        $this->assertSame(0, OpeningStockBatch::count());
        $this->assertDatabaseMissing('spare_parts', ['sku' => 'ZERO-NEW-SKU']);
    }

    public function test_legacy_new_sku_draft_with_zero_quantity_cannot_be_posted(): void
    {
        AccountingSetting::query()->create([
            'id' => 1,
            'start_date' => now()->subDay()->toDateString(),
            'initialized_at' => now(),
            'user_id' => $this->user->id,
        ]);
        $draft = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [[
                'part_id' => null,
                'sku' => 'LEGACY-ZERO-SKU',
                'name' => 'Barang draft lama',
                'unit' => 'pcs',
                'quantity' => 0,
                'unit_cost' => null,
            ]],
        ]);

        $this->from(route('accounting.opening-stock'))->post(route('accounting.opening-stock-batches.process', $draft))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasErrors('lines');

        $this->assertSame('draft', $draft->fresh()->status);
        $this->assertDatabaseMissing('spare_parts', ['sku' => 'LEGACY-ZERO-SKU']);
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

        $this->get(route('accounting.opening-stock', ['batch' => $draft->id]))
            ->assertOk()
            ->assertSee('value="5"', false)
            ->assertSee('value="5500"', false)
            ->assertSee('id="stock-quantity-'.$part->id.'"', false)
            ->assertSee('id="stock-cost-'.$part->id.'"', false)
            ->assertSee('Harga beli master: Rp 5.000,00')
            ->assertSee('data-part-id="'.$part->id.'"', false);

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

        $this->get(route('accounting.opening-stock', ['batch' => $draft->id]))
            ->assertOk()
            ->assertSee('Kandidat 01')
            ->assertDontSee('Kandidat 25')
            ->assertSee('stock-catalog-query', false)
            ->assertSee('name="lines_payload"', false)
            ->assertDontSee('name="lines[0][part_id]"', false);

        $firstPage = $this->getJson(route('accounting.opening-stock-batches.catalog', ['q' => 'SEARCH-PART']))
            ->assertOk()
            ->assertJsonCount(20, 'data')
            ->assertJsonPath('has_more', true)
            ->assertJsonPath('data.0.purchase_price', '5000.00');

        $this->getJson(route('accounting.opening-stock-batches.catalog', [
            'q' => 'SEARCH-PART',
            'cursor' => $firstPage->json('next_cursor'),
        ]))
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('has_more', false);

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

        $this->get(route('accounting.opening-stock'))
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

        $this->get(route('accounting.opening-stock', ['batch' => $draft->id]))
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

        $this->from(route('accounting.opening-stock', ['batch' => $draft->id]))
            ->post(route('accounting.opening-stock-batches.store'), [
                'batch_id' => $draft->id,
                'lines_payload' => '{malformed',
            ])
            ->assertRedirect(route('accounting.opening-stock', ['batch' => $draft->id]))
            ->assertSessionHasErrors('lines');

        $this->assertSame('KEEP-ME', $draft->fresh()->lines[0]['sku']);
    }

    public function test_existing_stock_batch_posts_one_aggregate_journal_and_archive(): void
    {
        AccountingSetting::query()->create([
            'id' => 1,
            'start_date' => now()->subDay()->toDateString(),
            'initialized_at' => now(),
            'user_id' => $this->user->id,
        ]);

        $part = SparePart::create([
            'sku' => 'POST-BATCH-1',
            'name' => 'Barang batch posting',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 0,
            'selling_price' => 0,
        ]);

        $draft = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [[
                'part_id' => $part->id,
                'sku' => $part->sku,
                'name' => $part->name,
                'unit' => $part->unit,
                'quantity' => 3,
                'unit_cost' => 10000,
                'system_stock_snapshot' => 0,
                'fifo_opening_confirmed' => false,
            ]],
        ]);

        $this->post(route('accounting.opening-stock-batches.process', $draft))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasNoErrors();

        $draft->refresh();
        $this->assertSame('posted', $draft->status);
        $this->assertNotNull($draft->transaction_number);
        $this->assertNotNull($draft->posted_at);
        $this->assertSame($this->user->id, $draft->posted_by);
        $this->assertSame(3, $part->fresh()->stock);
        $this->assertTrue($part->fresh()->fifo_opening_confirmed);
        $this->assertSame(1, StockMovement::where('spare_part_id', $part->id)->count());
        $this->assertSame(1, InventoryCostLayer::where('spare_part_id', $part->id)->count());
        $this->assertDatabaseHas('inventory_cost_layers', [
            'spare_part_id' => $part->id,
            'source_type' => 'staged_opening_batch',
            'quantity_received' => 3,
            'value_remaining' => '30000.00',
        ]);

        $entry = JournalEntry::query()
            ->where('source_type', 'opening_stock_batch')
            ->with('lines.account')
            ->firstOrFail();
        $this->assertSame($draft->transaction_number, $entry->reference);
        $this->assertSame((int) $draft->id, $entry->source_id);
        $this->assertSame('30000.00', $entry->lines->firstWhere('account.code', '12000000')->debit);
        $this->assertSame('30000.00', $entry->lines->firstWhere('account.code', '39000000')->credit);
        $this->assertCount(2, $entry->lines);

        $this->get(route('accounting.opening-stock', ['batch' => $draft->id]))
            ->assertOk()
            ->assertSee('Melihat arsip batch #'.$draft->id)
            ->assertSee('POST-BATCH-1')
            ->assertSee('Sudah diproses')
            ->assertSee('Rp 30.000,00')
            ->assertSee('id="stock-batch-back"', false)
            ->assertSee('Kembali ke daftar batch')
            ->assertDontSee('id="stock-batch-save-draft"', false)
            ->assertDontSee('data-remove-line', false)
            ->assertSee('>Lihat</a>', false);

        $this->post(route('accounting.opening-stock-batches.process', $draft))
            ->assertNotFound();
        $this->assertSame(3, $part->fresh()->stock);
        $this->assertSame(1, JournalEntry::where('source_type', 'opening_stock_batch')->count());
    }

    public function test_new_sku_batch_creates_master_stock_layer_and_movement_only_at_process(): void
    {
        AccountingSetting::query()->create([
            'id' => 1,
            'start_date' => now()->subDay()->toDateString(),
            'initialized_at' => now(),
            'user_id' => $this->user->id,
        ]);

        $draft = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [[
                'part_id' => null,
                'sku' => 'NEW-POST-BATCH',
                'name' => 'Barang baru diproses',
                'unit' => 'pcs',
                'quantity' => 4,
                'unit_cost' => 12500,
                'system_stock_snapshot' => 0,
                'fifo_opening_confirmed' => false,
            ]],
        ]);

        $this->assertDatabaseMissing('spare_parts', ['sku' => 'NEW-POST-BATCH']);
        $this->post(route('accounting.opening-stock-batches.process', $draft))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasNoErrors();

        $part = SparePart::where('sku', 'NEW-POST-BATCH')->firstOrFail();
        $this->assertSame(4, $part->stock);
        $this->assertTrue($part->fifo_opening_confirmed);
        $this->assertSame(1, StockMovement::where('spare_part_id', $part->id)->count());
        $this->assertDatabaseHas('inventory_cost_layers', [
            'spare_part_id' => $part->id,
            'quantity_received' => 4,
            'value_remaining' => '50000.00',
        ]);
        $this->assertDatabaseHas('opening_stock_batches', [
            'id' => $draft->id,
            'status' => 'posted',
        ]);

        $this->get(route('accounting.opening-stock', ['batch' => $draft->id]))
            ->assertOk()
            ->assertSee('NEW-POST-BATCH')
            ->assertSee('Barang baru diproses')
            ->assertSee('>Lihat</a>', false)
            ->assertDontSee('id="stock-sku-new-', false);
    }

    public function test_multiple_stock_batches_receive_distinct_numbers_and_journals(): void
    {
        AccountingSetting::query()->create([
            'id' => 1,
            'start_date' => now()->subDay()->toDateString(),
            'initialized_at' => now(),
            'user_id' => $this->user->id,
        ]);

        $parts = collect([
            ['sku' => 'SEQUENCE-1', 'name' => 'Barang sequence satu', 'quantity' => 2, 'unit_cost' => 10000],
            ['sku' => 'SEQUENCE-2', 'name' => 'Barang sequence dua', 'quantity' => 3, 'unit_cost' => 15000],
        ])->map(function (array $item): OpeningStockBatch {
            $part = SparePart::create([
                'sku' => $item['sku'],
                'name' => $item['name'],
                'unit' => 'pcs',
                'stock' => 0,
                'minimum_stock' => 0,
                'purchase_price' => 0,
                'selling_price' => 0,
            ]);

            return OpeningStockBatch::create([
                'user_id' => $this->user->id,
                'status' => 'draft',
                'lines' => [[
                    'part_id' => $part->id,
                    'sku' => $part->sku,
                    'name' => $part->name,
                    'unit' => $part->unit,
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'system_stock_snapshot' => 0,
                    'fifo_opening_confirmed' => false,
                ]],
            ]);
        });

        foreach ($parts as $batch) {
            $this->post(route('accounting.opening-stock-batches.process', $batch))
                ->assertRedirect(route('accounting.opening-stock'))
                ->assertSessionHasNoErrors();
        }

        $postedBatches = OpeningStockBatch::query()->where('status', 'posted')->orderBy('id')->get();
        $this->assertCount(2, $postedBatches);
        $this->assertNotSame($postedBatches[0]->transaction_number, $postedBatches[1]->transaction_number);
        $this->assertSame(2, JournalEntry::query()->where('source_type', 'opening_stock_batch')->count());
        $this->assertSame(2, (int) DB::table('opening_stock_batch_sequences')->where('year', (int) now()->format('Y'))->value('last_number'));
    }

    public function test_process_adds_old_stock_on_top_of_changed_system_stock_without_rejecting(): void
    {
        AccountingSetting::query()->create([
            'id' => 1,
            'start_date' => now()->toDateString(),
            'initialized_at' => now(),
            'user_id' => $this->user->id,
        ]);

        $part = SparePart::create([
            'sku' => 'SNAPSHOT-GUARD',
            'name' => 'Stok lama setelah pembelian',
            'unit' => 'pcs',
            'stock' => 2,
            'minimum_stock' => 0,
            'purchase_price' => 0,
            'selling_price' => 0,
        ]);
        $draft = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [['part_id' => $part->id, 'sku' => $part->sku, 'name' => $part->name, 'unit' => $part->unit, 'quantity' => 3, 'unit_cost' => 5000, 'system_stock_snapshot' => 2, 'fifo_opening_confirmed' => false]],
        ]);

        $part->update(['stock' => 4]);
        $this->post(route('accounting.opening-stock-batches.process', $draft))
            ->assertRedirect(route('accounting.opening-stock'))
            ->assertSessionHasNoErrors();
        $this->assertSame(7, $part->fresh()->stock);
        $this->assertTrue($part->fresh()->fifo_opening_confirmed);
        $this->assertDatabaseHas('inventory_cost_layers', [
            'spare_part_id' => $part->id,
            'source_type' => 'staged_opening_batch',
            'quantity_remaining' => 3,
            'value_remaining' => '15000.00',
        ]);
        $this->assertDatabaseCount('journal_entries', 1);
    }

    public function test_batch_history_is_paginated_separately_from_the_item_catalog(): void
    {
        foreach (range(1, 21) as $number) {
            OpeningStockBatch::create([
                'user_id' => $this->user->id,
                'status' => 'draft',
                'transaction_number' => 'BATCH-HISTORY-'.$number,
                'lines' => [],
            ]);
        }

        $this->get(route('accounting.opening-stock'))
            ->assertOk()
            ->assertSee('BATCH-HISTORY-21')
            ->assertDontSee('BATCH-HISTORY-1</td>')
            ->assertSee('page=2', false);

        $this->get(route('accounting.opening-stock', ['page' => 2]))
            ->assertOk()
            ->assertSee('BATCH-HISTORY-1');
    }

    public function test_batch_history_can_be_filtered_by_status_and_relevant_date(): void
    {
        $draft = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'transaction_number' => 'FILTER-DRAFT',
            'lines' => [],
        ]);
        $draft->forceFill(['created_at' => '2027-01-01 09:00:00'])->save();

        OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'posted',
            'transaction_number' => 'FILTER-POSTED',
            'posted_at' => '2026-12-31 18:00:00',
            'posted_by' => $this->user->id,
            'lines' => [],
        ]);

        $this->get(route('accounting.opening-stock', [
            'batch_status' => 'draft',
            'batch_date_from' => '2026-12-31',
            'batch_date_to' => '2027-01-01',
        ]))
            ->assertOk()
            ->assertSee('FILTER-DRAFT')
            ->assertDontSee('FILTER-POSTED</td>')
            ->assertSee('value="draft" selected', false);

        $this->get(route('accounting.opening-stock', [
            'batch_status' => 'posted',
            'batch_date_from' => '2026-12-31',
            'batch_date_to' => '2027-01-01',
        ]))
            ->assertOk()
            ->assertSee('FILTER-POSTED')
            ->assertDontSee('FILTER-DRAFT</td>')
            ->assertSee('name="batch_date_from" type="date" value="2026-12-31"', false)
            ->assertSee('name="batch_date_to" type="date" value="2027-01-01"', false);
    }

    public function test_purchase_price_hint_is_hidden_when_master_price_is_zero(): void
    {
        $part = SparePart::create([
            'sku' => 'NO-MASTER-PRICE',
            'name' => 'Barang tanpa harga beli master',
            'unit' => 'pcs',
            'stock' => 0,
            'minimum_stock' => 0,
            'purchase_price' => 0,
            'selling_price' => 0,
        ]);
        $batch = OpeningStockBatch::create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [[
                'part_id' => $part->id,
                'sku' => $part->sku,
                'name' => $part->name,
                'unit' => $part->unit,
                'quantity' => 1,
                'unit_cost' => null,
                'system_stock_snapshot' => 0,
                'fifo_opening_confirmed' => false,
            ]],
        ]);

        $this->get(route('accounting.opening-stock', ['batch' => $batch->id]))
            ->assertOk()
            ->assertDontSee('Harga beli master: Rp 0,00');
    }
}
