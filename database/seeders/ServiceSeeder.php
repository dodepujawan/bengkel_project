<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'code' => 'JSA-GANTI-OLI',
                'name' => 'Ganti Oli Mesin',
                'description' => 'Pembuangan oli lama, penggantian filter, dan isi oli baru.',
                'duration_minutes' => 30,
                'price' => 15000,
            ],
            [
                'code' => 'JSA-SERVICE-RINGAN',
                'name' => 'Service Ringan',
                'description' => 'Pemeriksaan menyeluruh, bersihkan karburator/filter udara, dan setel gas.',
                'duration_minutes' => 45,
                'price' => 25000,
            ],
            [
                'code' => 'JSA-TUNE-UP',
                'name' => 'Tune Up Berkala',
                'description' => 'Setel klep, busi, karburator, dan pemeriksaan mesin menyeluruh.',
                'duration_minutes' => 60,
                'price' => 40000,
            ],
            [
                'code' => 'JSA-PASANG-BAN',
                'name' => 'Pasang / Ganti Ban',
                'description' => 'Lepas ban lama, pasang ban baru, dan cek tekanan angin.',
                'duration_minutes' => 20,
                'price' => 10000,
            ],
            [
                'code' => 'JSA-CEK-REM',
                'name' => 'Pemeriksaan & Setel Rem',
                'description' => 'Cek kampas, setel jarak tuas rem, dan bersihkan cakram.',
                'duration_minutes' => 20,
                'price' => 15000,
            ],
            [
                'code' => 'JSA-GANTI-AKI',
                'name' => 'Pasang Aki',
                'description' => 'Lepas aki lama, pasang aki baru, dan cek kelistrikan.',
                'duration_minutes' => 15,
                'price' => 10000,
            ],
            [
                'code' => 'JSA-CUCI-MOTOR',
                'name' => 'Cuci Motor',
                'description' => 'Cuci bersih body, velg, dan mesin.',
                'duration_minutes' => 30,
                'price' => 20000,
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['code' => $service['code']],
                array_merge($service, ['is_active' => true])
            );
        }
    }
}
