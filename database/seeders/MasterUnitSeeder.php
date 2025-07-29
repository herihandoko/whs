<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterUnit;
use App\Models\Brand;
use App\Models\MasterJenisUnit;

class MasterUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get master data
        $brand = Brand::where('nama_brand', 'KOMATSU')->first();
        $jenisUnit = MasterJenisUnit::where('nama', 'EXCAVATOR')->first();

        if (!$brand || !$jenisUnit) {
            $this->command->error('Brand atau Jenis Unit tidak ditemukan! Jalankan seeder master data terlebih dahulu.');
            return;
        }

        $unitData = [
            [
                'kode_unit' => 'EXCA-001',
                'nama_unit' => 'EXCAVATOR KOMATSU PC200',
                'brand_id' => $brand->id,
                'id_jenis_unit' => $jenisUnit->id,
                'serial_number' => 'SN001-KOM-PC200',
                'created_by' => 1
            ],
            [
                'kode_unit' => 'EXCA-002',
                'nama_unit' => 'EXCAVATOR KOMATSU PC300',
                'brand_id' => $brand->id,
                'id_jenis_unit' => $jenisUnit->id,
                'serial_number' => 'SN002-KOM-PC300',
                'created_by' => 1
            ],
            [
                'kode_unit' => 'DOZER-001',
                'nama_unit' => 'BULLDOZER KOMATSU D85',
                'brand_id' => $brand->id,
                'id_jenis_unit' => $jenisUnit->id,
                'serial_number' => 'SN003-KOM-D85',
                'created_by' => 1
            ],
            [
                'kode_unit' => 'LOADER-001',
                'nama_unit' => 'WHEEL LOADER KOMATSU WA500',
                'brand_id' => $brand->id,
                'id_jenis_unit' => $jenisUnit->id,
                'serial_number' => 'SN004-KOM-WA500',
                'created_by' => 1
            ],
            [
                'kode_unit' => 'TRUCK-001',
                'nama_unit' => 'DUMP TRUCK KOMATSU HD785',
                'brand_id' => $brand->id,
                'id_jenis_unit' => $jenisUnit->id,
                'serial_number' => 'SN005-KOM-HD785',
                'created_by' => 1
            ],
        ];

        foreach ($unitData as $unit) {
            MasterUnit::firstOrCreate(
                ['kode_unit' => $unit['kode_unit']],
                $unit
            );
        }

        $this->command->info('Master Unit seeded successfully!');
    }
} 