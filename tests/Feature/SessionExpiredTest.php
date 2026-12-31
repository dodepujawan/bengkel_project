<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SessionExpiredTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::get('/__session-expired', fn () => abort(419));
    }

    public function test_expired_session_renders_custom_page_for_html_requests(): void
    {
        $this->get('/__session-expired')
            ->assertStatus(419)
            ->assertSee('Sesi sudah berakhir')
            ->assertSee('Muat ulang halaman')
            ->assertSee('Kembali ke beranda');
    }

    public function test_expired_session_returns_json_message_for_ajax_requests(): void
    {
        $this->getJson('/__session-expired', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(419)
            ->assertJsonPath('error', 'session_expired')
            ->assertJsonStructure(['message', 'error']);
    }

    public function test_expired_session_returns_json_for_api_accepting_clients(): void
    {
        $this->get('/__session-expired', ['Accept' => 'application/json'])
            ->assertStatus(419)
            ->assertJsonPath('error', 'session_expired');
    }
}
