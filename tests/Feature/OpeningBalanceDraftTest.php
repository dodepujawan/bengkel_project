<?php

namespace Tests\Feature;

use App\Models\AccountingSetting;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\OpeningBalanceDraft;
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
            ->assertSee('id="opening-save-draft"', false);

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

    public function test_setup_is_locked_once_accounting_is_active(): void
    {
        AccountingSetting::query()->create([
            'id' => 1,
            'start_date' => now()->toDateString(),
            'initialized_at' => now(),
            'user_id' => $this->user->id,
        ]);

        $this->get(route('accounting.setup'))->assertRedirect(route('accounting.index'));
        $this->post(route('accounting.opening-draft.store'), [
            'start_date' => now()->toDateString(),
            'cash' => 10,
            'bank' => 20,
            'receivables' => 30,
            'payables' => 40,
        ])->assertSessionHasErrors('accounting');

        $this->assertSame(0, OpeningBalanceDraft::count());
    }
}
