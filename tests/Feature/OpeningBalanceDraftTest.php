<?php

namespace Tests\Feature;

use App\Models\AccountingSetting;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\OpeningBalanceDraft;
use App\Models\OpeningStockBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OpeningBalanceDraftTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_opening_balance_draft_can_be_saved_reloaded_and_updated(): void
    {
        $this->post(route('accounting.opening-draft.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 100000,
            'bank' => 200000,
            'receivables' => 300000,
            'payables' => 400000,
        ])->assertRedirect(route('accounting.setup'));

        $this->assertDatabaseHas('opening_balance_drafts', [
            'id' => 1,
            'status' => 'draft',
            'cash' => '100000.00',
            'bank' => '200000.00',
            'receivables' => '300000.00',
            'payables' => '400000.00',
        ]);

        $this->get(route('accounting.setup'))
            ->assertOk()
            ->assertSee('>Saldo awal</a>', false)
            ->assertSee('id="opening-balances-form"', false)
            ->assertSee('id="opening-save-draft"', false)
            ->assertSee('id="opening-start-accounting"', false)
            ->assertSee('Rp 100.000,00');

        $this->post(route('accounting.opening-draft.store'), [
            'start_date' => now()->subDay()->toDateString(),
            'cash' => 150000,
            'bank' => 250000,
            'receivables' => 350000,
            'payables' => 450000,
        ])->assertRedirect(route('accounting.setup'));

        $this->assertSame(1, OpeningBalanceDraft::count());
        $this->assertDatabaseHas('opening_balance_drafts', [
            'id' => 1,
            'cash' => '150000.00',
            'bank' => '250000.00',
            'receivables' => '350000.00',
            'payables' => '450000.00',
        ]);
    }

    public function test_saving_draft_does_not_create_setting_or_journal(): void
    {
        $this->post(route('accounting.opening-draft.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 10,
            'bank' => 20,
            'receivables' => 30,
            'payables' => 40,
        ])->assertSessionHasNoErrors();

        $this->assertFalse(AccountingSetting::query()->exists());
        $this->assertFalse(JournalEntry::query()->exists());
        $this->assertFalse(JournalLine::query()->exists());
    }

    public function test_invalid_draft_does_not_replace_existing_draft(): void
    {
        $this->post(route('accounting.opening-draft.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 10,
            'bank' => 20,
            'receivables' => 30,
            'payables' => 40,
        ])->assertSessionHasNoErrors();

        $this->from(route('accounting.setup'))->post(route('accounting.opening-draft.store'), [
            'start_date' => 'invalid',
            'cash' => -1,
            'bank' => 20,
            'receivables' => 30,
            'payables' => 40,
        ])->assertSessionHasErrors(['start_date', 'cash']);

        $this->assertDatabaseHas('opening_balance_drafts', [
            'id' => 1,
            'cash' => '10.00',
            'bank' => '20.00',
            'receivables' => '30.00',
            'payables' => '40.00',
        ]);
    }

    public function test_setup_remains_available_for_stock_batches_once_accounting_is_active(): void
    {
        AccountingSetting::query()->create([
            'id' => 1,
            'start_date' => now()->toDateString(),
            'initialized_at' => now(),
            'user_id' => $this->user->id,
        ]);

        $batch = OpeningStockBatch::query()->create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [],
        ]);

        $this->get(route('accounting.setup'))
            ->assertOk()
            ->assertDontSee('id="opening-balances-form"', false)
            ->assertSee('id="opening-stock-batch-form"', false)
            ->assertSee('Pembukuan sudah aktif.')
            ->assertSee('id="stock-batch-process-'.$batch->id.'"', false);
        $this->post(route('accounting.opening-draft.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 10,
            'bank' => 20,
            'receivables' => 30,
            'payables' => 40,
        ])->assertSessionHasErrors('accounting');

        $this->assertSame(0, OpeningBalanceDraft::count());
    }

    public function test_start_accounting_posts_general_opening_and_archives_draft_once(): void
    {
        $this->post(route('accounting.opening-draft.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 100000,
            'bank' => 200000,
            'receivables' => 300000,
            'payables' => 400000,
        ])->assertSessionHasNoErrors();

        $batch = OpeningStockBatch::query()->create([
            'user_id' => $this->user->id,
            'status' => 'draft',
            'lines' => [],
        ]);

        $this->post(route('accounting.opening.start'))
            ->assertRedirect(route('accounting.setup'))
            ->assertSessionHasNoErrors();

        $this->get(route('accounting.setup'))
            ->assertOk()
            ->assertSee('Pembukuan sudah aktif.')
            ->assertSee('id="stock-batch-process-'.$batch->id.'"', false)
            ->assertSee('Pembukuan berhasil dimulai. Draft batch stok siap diproses.');

        $this->assertTrue(AccountingSetting::query()->exists());
        $draft = OpeningBalanceDraft::firstOrFail();
        $this->assertSame('posted', $draft->status);
        $this->assertNotNull($draft->posted_at);
        $this->assertSame($this->user->id, $draft->posted_by);

        $entry = JournalEntry::query()
            ->where('source_type', 'opening')
            ->with('lines.account')
            ->firstOrFail();
        $this->assertSame('SALDO-AWAL', $entry->reference);
        $this->assertSame(0.0, $entry->lines->sum(fn ($line) => (float) $line->debit) - $entry->lines->sum(fn ($line) => (float) $line->credit));
        $this->assertFalse($entry->lines->contains(fn ($line) => $line->account->code === '12000000'));

        $this->post(route('accounting.opening.start'))
            ->assertSessionHasErrors('accounting');
        $this->assertSame(1, AccountingSetting::count());
        $this->assertSame(1, JournalEntry::where('source_type', 'opening')->count());
    }

    public function test_zero_balances_start_accounting_without_empty_journal(): void
    {
        $this->post(route('accounting.opening-draft.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 0,
            'bank' => 0,
            'receivables' => 0,
            'payables' => 0,
        ])->assertSessionHasNoErrors();

        $this->post(route('accounting.opening.start'))
            ->assertRedirect(route('accounting.setup'))
            ->assertSessionHasNoErrors();

        $this->assertTrue(AccountingSetting::query()->exists());
        $this->assertSame('posted', OpeningBalanceDraft::firstOrFail()->status);
        $this->assertSame(0, JournalEntry::count());
        $this->assertSame(0, JournalLine::count());
    }

    public function test_existing_journal_blocks_start_without_creating_setting_or_changing_draft(): void
    {
        $this->post(route('accounting.opening-draft.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 100,
            'bank' => 0,
            'receivables' => 0,
            'payables' => 0,
        ])->assertSessionHasNoErrors();

        JournalEntry::query()->create([
            'entry_date' => now()->toDateString(),
            'reference' => 'GUARD',
            'description' => 'Jurnal pertama sebelum setup',
            'source_type' => 'manual_guard',
            'source_id' => 1,
            'user_id' => $this->user->id,
        ]);

        $this->post(route('accounting.opening.start'))
            ->assertSessionHasErrors('accounting');

        $this->assertFalse(AccountingSetting::query()->exists());
        $this->assertSame('draft', OpeningBalanceDraft::firstOrFail()->status);
    }
}
