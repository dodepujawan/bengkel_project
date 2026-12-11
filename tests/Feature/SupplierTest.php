<?php

namespace Tests\Feature;

use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_supplier_master_can_create_edit_and_delete_suppliers_without_purchase_history(): void
    {
        $this->get(route('suppliers.index'))
            ->assertOk()
            ->assertSee('Master Pemasok')
            ->assertSee('Tambah pemasok baru');

        $this->post(route('suppliers.store'), [
            'name' => 'Toko Lama',
            'phone' => '0811111111',
            'email' => 'lama@example.test',
            'address' => 'Jalan Lama',
        ])->assertRedirect(route('suppliers.index'));

        $supplier = Supplier::where('name', 'Toko Lama')->firstOrFail();
        $this->put(route('suppliers.update', $supplier), [
            'name' => 'Toko Baru',
            'phone' => '0822222222',
            'email' => 'baru@example.test',
            'address' => 'Jalan Baru',
        ])->assertRedirect(route('suppliers.index'));

        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'name' => 'Toko Baru',
            'phone' => '0822222222',
            'email' => 'baru@example.test',
            'address' => 'Jalan Baru',
        ]);
        $this->delete(route('suppliers.destroy', $supplier))->assertRedirect(route('suppliers.index'));
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }

    public function test_supplier_with_purchase_history_cannot_be_deleted_but_can_be_edited(): void
    {
        $supplier = Supplier::create(['name' => 'Supplier Terpakai']);
        Purchase::create([
            'number' => 'PB-2026-099999',
            'status' => 'posted',
            'supplier_id' => $supplier->id,
            'total' => 10000,
            'paid' => 0,
            'change' => 0,
        ]);

        $this->put(route('suppliers.update', $supplier), [
            'name' => 'Supplier Diperbarui',
            'phone' => '0833333333',
        ])->assertRedirect(route('suppliers.index'));
        $this->from(route('suppliers.index'))
            ->delete(route('suppliers.destroy', $supplier))
            ->assertRedirect(route('suppliers.index'))
            ->assertSessionHasErrors('supplier');

        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id, 'name' => 'Supplier Diperbarui']);
    }
}
