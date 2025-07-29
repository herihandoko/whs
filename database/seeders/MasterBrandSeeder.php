<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brand;

class MasterBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brandData = [
            [
                'nama_brand' => 'KOMATSU',
                'keterangan' => 'Brand alat berat terkemuka dari Jepang'
            ],
            [
                'nama_brand' => 'CATERPILLAR',
                'keterangan' => 'Brand alat berat terkemuka dari Amerika'
            ],
            [
                'nama_brand' => 'HITACHI',
                'keterangan' => 'Brand alat berat dari Jepang'
            ],
            [
                'nama_brand' => 'VOLVO',
                'keterangan' => 'Brand alat berat dari Swedia'
            ],
            [
                'nama_brand' => 'LIEBHERR',
                'keterangan' => 'Brand alat berat dari Jerman'
            ],
        ];

        foreach ($brandData as $brand) {
            Brand::firstOrCreate(
                ['nama_brand' => $brand['nama_brand']],
                $brand
            );
        }

        $this->command->info('Master Brand seeded successfully!');
    }
} 