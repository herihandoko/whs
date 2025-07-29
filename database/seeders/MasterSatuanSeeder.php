<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterSatuan;

class MasterSatuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $satuanData = [
            [
                'kode_satuan' => 'PCS',
                'nama_satuan' => 'PIECES',
                'keterangan' => 'Satuan untuk barang per unit',
                'created_by' => 1
            ],
            [
                'kode_satuan' => 'BOX',
                'nama_satuan' => 'BOX',
                'keterangan' => 'Satuan untuk barang dalam box',
                'created_by' => 1
            ],
            [
                'kode_satuan' => 'KG',
                'nama_satuan' => 'KILOGRAM',
                'keterangan' => 'Satuan untuk barang berdasarkan berat',
                'created_by' => 1
            ],
            [
                'kode_satuan' => 'M',
                'nama_satuan' => 'METER',
                'keterangan' => 'Satuan untuk barang berdasarkan panjang',
                'created_by' => 1
            ],
            [
                'kode_satuan' => 'LTR',
                'nama_satuan' => 'LITER',
                'keterangan' => 'Satuan untuk cairan dan oli',
                'created_by' => 1
            ],
        ];

        foreach ($satuanData as $satuan) {
            MasterSatuan::firstOrCreate(
                ['kode_satuan' => $satuan['kode_satuan']],
                $satuan
            );
        }

        $this->command->info('Master Satuan seeded successfully!');
    }
} 