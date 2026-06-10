<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lab;

class LabSeeder extends Seeder
{
    public function run(): void
    {
        $labs = [
            [
                'name' => 'Mobile',
                'code' => 'MOBILE',
                'description' => 'Laboratorium pengembangan aplikasi mobile',
                'location' => 'Gedung TI Lantai 2',
                'capacity' => 30,
                'status' => 'active',
            ],
            [
                'name' => 'Multimedia Cerdas (MMC)',
                'code' => 'MMC',
                'description' => 'Laboratorium multimedia dan kecerdasan buatan',
                'location' => 'Gedung TI Lantai 2',
                'capacity' => 30,
                'status' => 'active',
            ],
            [
                'name' => 'Komputasi dan Sistem Jaringan (KSI)',
                'code' => 'KSI',
                'description' => 'Laboratorium komputasi dan sistem jaringan',
                'location' => 'Gedung TI Lantai 3',
                'capacity' => 30,
                'status' => 'active',
            ],
            [
                'name' => 'Arsitektur dan Jaringan Komputer (AJK)',
                'code' => 'AJK',
                'description' => 'Laboratorium arsitektur dan jaringan komputer',
                'location' => 'Gedung TI Lantai 3',
                'capacity' => 30,
                'status' => 'active',
            ],
            [
                'name' => 'Rekayasa Perangkat Lunak (RPL)',
                'code' => 'RPL',
                'description' => 'Laboratorium rekayasa perangkat lunak',
                'location' => 'Gedung TI Lantai 1',
                'capacity' => 30,
                'status' => 'active',
            ],
        ];

        foreach ($labs as $lab) {
            Lab::updateOrCreate(['name' => $lab['name']], $lab);
        }

        $this->command->info('✅ Lab seeder completed! 5 labs created.');
    }
}
