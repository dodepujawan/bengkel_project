<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'sarimurni@gmail.com'],
            ['name' => 'Admin Bengkel', 'password' => 'password']
        );

        $supplier = Supplier::firstOrCreate(
            ['name' => 'Sumber Rejeki Motor'],
            ['phone' => '0812-3456-7890', 'email' => 'sales@sumberrejeki.test']
        );

        $this->call(ServiceSeeder::class);
    }
}
