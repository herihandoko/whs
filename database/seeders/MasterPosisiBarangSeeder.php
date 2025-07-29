<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterPosisiBarang;

class MasterPosisiBarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posisiBarangData = [
            [
                'nama' => 'GUDANG UTAMA',
                'description' => 'Posisi di gudang utama untuk barang umum',
                'created_by' => 1
            ],
            [
                'nama' => 'GUDANG SPAREPART',
                'description' => 'Posisi di gudang sparepart untuk komponen mesin',
                'created_by' => 1
            ],
            [
                'nama' => 'GUDANG OLI',
                'description' => 'Posisi di gudang oli untuk pelumas dan oli',
                'created_by' => 1
            ],
            [
                'nama' => 'GUDANG TOOLS',
                'description' => 'Posisi di gudang tools untuk peralatan dan perkakas',
                'created_by' => 1
            ],
            [
                'nama' => 'GUDANG BAN',
                'description' => 'Posisi di gudang ban untuk ban kendaraan dan alat berat',
                'created_by' => 1
            ],
        ];

        foreach ($posisiBarangData as $posisiBarang) {
            MasterPosisiBarang::firstOrCreate(
                ['nama' => $posisiBarang['nama']],
                $posisiBarang
            );
        }

        $this->command->info('Master Posisi Barang seeded successfully!');
    }
} 