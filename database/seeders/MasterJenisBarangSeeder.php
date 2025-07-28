<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterJenisBarang;

class MasterJenisBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisBarangData = [
            [
                'nama_jenis' => 'SPAREPART',
                'created_by' => 1
            ],
            [
                'nama_jenis' => 'OLI & PELUMAS',
                'created_by' => 1
            ],
            [
                'nama_jenis' => 'BAN',
                'created_by' => 1
            ],
            [
                'nama_jenis' => 'TOOLS',
                'created_by' => 1
            ],
            [
                'nama_jenis' => 'CONSUMABLE',
                'created_by' => 1
            ],
        ];

        foreach ($jenisBarangData as $jenisBarang) {
            MasterJenisBarang::firstOrCreate(
                ['nama_jenis' => $jenisBarang['nama_jenis']],
                $jenisBarang
            );
        }

        $this->command->info('Master Jenis Barang seeded successfully!');
    }
} 