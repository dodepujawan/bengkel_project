<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use App\Models\SparePart;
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
            ['email' => env('BENGKEL_ADMIN_EMAIL', 'admin@bengkel.test')],
            ['name' => 'Admin Bengkel', 'password' => env('BENGKEL_ADMIN_PASSWORD', 'password')]
        );

        $categories = collect(['Oli & Pelumas', 'Sistem Pengereman', 'Kelistrikan', 'Transmisi'])
            ->mapWithKeys(fn (string $name) => [$name => Category::firstOrCreate(['name' => $name])]);

        $supplier = Supplier::firstOrCreate(
            ['name' => 'Sumber Rejeki Motor'],
            ['phone' => '0812-3456-7890', 'email' => 'sales@sumberrejeki.test']
        );

        $parts = [
            ['sku' => 'OIL-10W40-1L', 'name' => 'Oli mesin 10W-40', 'brand' => 'Motul', 'vehicle_model' => 'Universal', 'category_id' => $categories['Oli & Pelumas']->id, 'stock' => 18, 'minimum_stock' => 5, 'purchase_price' => 68000, 'selling_price' => 85000, 'location' => 'Rak A-01'],
            ['sku' => 'BRK-PAD-VAR', 'name' => 'Kampas rem depan', 'brand' => 'Honda Genuine', 'vehicle_model' => 'Vario 125/150', 'category_id' => $categories['Sistem Pengereman']->id, 'stock' => 3, 'minimum_stock' => 5, 'purchase_price' => 42000, 'selling_price' => 60000, 'location' => 'Rak B-02'],
            ['sku' => 'SPK-NGK-CR7', 'name' => 'Busi CR7HSA', 'brand' => 'NGK', 'vehicle_model' => 'Beat / Scoopy', 'category_id' => $categories['Kelistrikan']->id, 'stock' => 24, 'minimum_stock' => 8, 'purchase_price' => 13500, 'selling_price' => 20000, 'location' => 'Rak C-01'],
            ['sku' => 'CVT-ROLL-12G', 'name' => 'Roller CVT 12 gram', 'brand' => 'Daytona', 'vehicle_model' => 'Vario 150', 'category_id' => $categories['Transmisi']->id, 'stock' => 0, 'minimum_stock' => 4, 'purchase_price' => 35000, 'selling_price' => 50000, 'location' => 'Rak D-03'],
            ['sku' => 'OIL-GEAR-120', 'name' => 'Oli gardan 120 ml', 'brand' => 'AHM', 'vehicle_model' => 'Matic', 'category_id' => $categories['Oli & Pelumas']->id, 'stock' => 11, 'minimum_stock' => 4, 'purchase_price' => 11500, 'selling_price' => 17000, 'location' => 'Rak A-02'],
        ];

        foreach ($parts as $data) {
            SparePart::firstOrCreate(
                ['sku' => $data['sku']],
                [...$data, 'supplier_id' => $supplier->id, 'unit' => 'pcs']
            );
        }

        $services = [
            ['code' => 'JSA-TUNEUP', 'name' => 'Servis ringan / tune up', 'description' => 'Pemeriksaan dan penyetelan rutin kendaraan.', 'duration_minutes' => 60, 'price' => 85000],
            ['code' => 'JSA-GANTI-OLI', 'name' => 'Jasa ganti oli', 'description' => 'Penggantian oli mesin.', 'duration_minutes' => 15, 'price' => 15000],
            ['code' => 'JSA-SERVICE-CVT', 'name' => 'Servis CVT', 'description' => 'Pembersihan dan pemeriksaan sistem CVT.', 'duration_minutes' => 45, 'price' => 65000],
        ];

        foreach ($services as $data) {
            Service::firstOrCreate(['code' => $data['code']], $data);
        }
    }
}
