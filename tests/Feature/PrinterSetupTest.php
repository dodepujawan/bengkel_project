<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrinterSetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_printer_setup_page_is_available_for_authenticated_users(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('printer.setup'))
            ->assertOk()
            ->assertSee('Setup &amp; Panduan Printer', false)
            ->assertSee('https://qz.io/download/', false)
            ->assertSee(route('printer.private-key'), false)
            ->assertSee(route('printer.certificate'), false)
            ->assertSee('Site Manager')
            ->assertSee('Browse...')
            ->assertSee('Simpan &amp; Cetak Invoice', false)
            ->assertSee('Cetak Dot Matrix (QZ)')
            ->assertSee(route('printer.setup'), false);
    }

    public function test_guest_cannot_access_printer_setup_or_downloads(): void
    {
        $this->get(route('printer.setup'))->assertRedirect(route('login'));
        $this->get(route('printer.private-key'))->assertRedirect(route('login'));
        $this->get(route('printer.certificate'))->assertRedirect(route('login'));
    }

    public function test_private_key_and_certificate_can_be_downloaded(): void
    {
        $this->actingAs(User::factory()->create());
        $privateKeyPath = tempnam(sys_get_temp_dir(), 'qz-test-key-');
        $certificatePath = tempnam(sys_get_temp_dir(), 'qz-test-cert-');
        file_put_contents($privateKeyPath, '-----BEGIN PRIVATE KEY-----'.PHP_EOL);
        file_put_contents($certificatePath, '-----BEGIN CERTIFICATE-----'.PHP_EOL);

        try {
            config([
                'services.qz.private_key_path' => $privateKeyPath,
                'services.qz.certificate_path' => $certificatePath,
            ]);

            $keyResponse = $this->get(route('printer.private-key'))
                ->assertOk()
                ->assertHeader('content-disposition', 'attachment; filename=private-key.pem');
            $this->assertStringContainsString('-----BEGIN PRIVATE KEY-----', file_get_contents($keyResponse->getFile()->getPathname()));

            $certificateResponse = $this->get(route('printer.certificate'))
                ->assertOk()
                ->assertHeader('content-disposition', 'attachment; filename=digital-certificate.txt');
            $this->assertStringContainsString('-----BEGIN CERTIFICATE-----', file_get_contents($certificateResponse->getFile()->getPathname()));
        } finally {
            @unlink($privateKeyPath);
            @unlink($certificatePath);
        }
    }

    public function test_missing_files_return_not_found(): void
    {
        $this->actingAs(User::factory()->create());
        config([
            'services.qz.private_key_path' => '/tmp/kilo/non-existent-private-key.pem',
            'services.qz.certificate_path' => '/tmp/kilo/non-existent-certificate.txt',
        ]);

        $this->get(route('printer.private-key'))->assertNotFound();
        $this->get(route('printer.certificate'))->assertNotFound();
    }
}
