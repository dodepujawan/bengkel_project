<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceMasterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_service_master_page_lists_services_and_sidebar_link(): void
    {
        Service::create(['code' => 'JSA-1', 'name' => 'Ganti Oli', 'duration_minutes' => 30, 'price' => 15000, 'is_active' => true]);

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('Master Jasa')
            ->assertSee('JSA-1')
            ->assertSee('Ganti Oli')
            ->assertSee(route('services.index'), false)
            ->assertSee('data-edit-service', false);
    }

    public function test_service_can_be_added_and_appears_in_sales_catalog(): void
    {
        $this->post(route('services.store'), [
            'code' => 'JSA-BARU',
            'name' => 'Cuci Motor',
            'description' => 'Cuci bersih',
            'duration_minutes' => 25,
            'price' => 20000,
        ])->assertRedirect(route('services.index'));

        $this->assertDatabaseHas('services', ['code' => 'JSA-BARU', 'name' => 'Cuci Motor', 'price' => 20000.00, 'is_active' => true]);

        $this->getJson(route('sales.catalog.search', ['q' => 'JSA-BARU', 'type' => 'service']))
            ->assertOk()
            ->assertJsonPath('0.name', 'Cuci Motor')
            ->assertJsonPath('0.price', 20000);
    }

    public function test_service_can_be_edited(): void
    {
        $service = Service::create(['code' => 'JSA-EDIT', 'name' => 'Lama', 'duration_minutes' => 10, 'price' => 10000, 'is_active' => true]);

        $this->put(route('services.update', $service), [
            'code' => 'JSA-EDIT-2',
            'name' => 'Baru',
            'duration_minutes' => 40,
            'price' => 35000,
        ])->assertRedirect(route('services.index'));

        $service->refresh();
        $this->assertSame('JSA-EDIT-2', $service->code);
        $this->assertSame('Baru', $service->name);
        $this->assertSame(40, $service->duration_minutes);
        $this->assertSame('35000.00', $service->price);
    }

    public function test_duplicate_service_code_is_rejected(): void
    {
        Service::create(['code' => 'JSA-UNIK', 'name' => 'Pertama', 'duration_minutes' => 10, 'price' => 10000, 'is_active' => true]);

        $this->post(route('services.store'), [
            'code' => 'JSA-UNIK',
            'name' => 'Duplikat',
            'duration_minutes' => 10,
            'price' => 10000,
        ])->assertSessionHasErrors(['code']);

        $this->assertSame(1, Service::count());
    }

    public function test_service_without_transactions_is_deleted(): void
    {
        $service = Service::create(['code' => 'JSA-HAPUS', 'name' => 'Sementara', 'duration_minutes' => 10, 'price' => 10000, 'is_active' => true]);

        $this->delete(route('services.destroy', $service))->assertRedirect(route('services.index'));

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_service_with_transaction_history_is_deactivated_not_deleted(): void
    {
        $service = Service::create(['code' => 'JSA-RIWAYAT', 'name' => 'Dipakai', 'duration_minutes' => 10, 'price' => 10000, 'is_active' => true]);
        $sale = \App\Models\Sale::create([
            'number' => 'JL26-0000001',
            'user_id' => User::first()->id,
            'status' => 'finished',
            'payment_method' => 'cash',
            'total' => 10000,
            'paid' => 10000,
        ]);
        $sale->items()->create([
            'item_type' => 'service',
            'service_id' => $service->id,
            'code' => $service->code,
            'name' => $service->name,
            'quantity' => 1,
            'unit_price' => 10000,
            'subtotal' => 10000,
        ]);

        $this->delete(route('services.destroy', $service))->assertRedirect(route('services.index'));

        $service->refresh();
        $this->assertFalse($service->is_active);
        $this->assertDatabaseHas('services', ['id' => $service->id]);
    }

    public function test_seeder_creates_services_idempotently(): void
    {
        $this->seed(\Database\Seeders\ServiceSeeder::class);
        $firstCount = Service::count();
        $this->assertGreaterThanOrEqual(7, $firstCount);

        $this->seed(\Database\Seeders\ServiceSeeder::class);
        $this->assertSame($firstCount, Service::count());
    }
}
