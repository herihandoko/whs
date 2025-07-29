<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterKelompok;

class MasterKelompokSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelompokData = [
            [
                'kode_kelompok' => 'ENGINE',
                'nama_kelompok' => 'ENGINE PARTS',
                'deskripsi' => 'Kelompok sparepart untuk engine/mesin',
                'created_by' => 1
            ],
            [
                'kode_kelompok' => 'UNDER',
                'nama_kelompok' => 'UNDERCARRIAGE',
                'deskripsi' => 'Kelompok sparepart untuk undercarriage',
                'created_by' => 1
            ],
            [
                'kode_kelompok' => 'HYDRA',
                'nama_kelompok' => 'HYDRAULIC',
                'deskripsi' => 'Kelompok sparepart untuk sistem hydraulic',
                'created_by' => 1
            ],
            [
                'kode_kelompok' => 'ELECT',
                'nama_kelompok' => 'ELECTRICAL',
                'deskripsi' => 'Kelompok sparepart untuk sistem electrical',
                'created_by' => 1
            ],
            [
                'kode_kelompok' => 'BODY',
                'nama_kelompok' => 'BODY PARTS',
                'deskripsi' => 'Kelompok sparepart untuk body dan komponen eksterior',
                'created_by' => 1
            ],
        ];

        foreach ($kelompokData as $kelompok) {
            MasterKelompok::firstOrCreate(
                ['kode_kelompok' => $kelompok['kode_kelompok']],
                $kelompok
            );
        }

        $this->command->info('Master Kelompok seeded successfully!');
    }
} 