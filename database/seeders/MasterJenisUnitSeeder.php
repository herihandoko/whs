<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterJenisUnit;

class MasterJenisUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisUnitData = [
            [
                'nama' => 'EXCAVATOR',
                'keterangan' => 'Jenis unit excavator untuk penggalian'
            ],
            [
                'nama' => 'BULLDOZER',
                'keterangan' => 'Jenis unit bulldozer untuk perataan tanah'
            ],
            [
                'nama' => 'WHEEL LOADER',
                'keterangan' => 'Jenis unit wheel loader untuk pemuatan'
            ],
            [
                'nama' => 'DUMP TRUCK',
                'keterangan' => 'Jenis unit dump truck untuk pengangkutan'
            ],
            [
                'nama' => 'CRANE',
                'keterangan' => 'Jenis unit crane untuk pengangkatan'
            ],
        ];

        foreach ($jenisUnitData as $jenisUnit) {
            MasterJenisUnit::firstOrCreate(
                ['nama' => $jenisUnit['nama']],
                $jenisUnit
            );
        }

        $this->command->info('Master Jenis Unit seeded successfully!');
    }
} 