<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_sign_in_and_sign_out(): void
    {
        User::factory()->create([
            'email' => 'mechanic@example.test',
            'password' => 'secret-password',
        ]);

        $this->get('/login')
            ->assertOk()
            ->assertSee('FinLedger Workshop logo')
            ->assertSee('FinLedger Workshop')
            ->assertDontSee('HOME')
            ->assertDontSee('KARSA');
        $this->post('/login', [
            'email' => 'mechanic@example.test',
            'password' => 'secret-password',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_invalid_credentials_do_not_authenticate_user(): void
    {
        User::factory()->create([
            'email' => 'mechanic@example.test',
            'password' => 'secret-password',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'mechanic@example.test',
            'password' => 'wrong-password',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
