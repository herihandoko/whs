<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterBiayaTambahan;

class MasterBiayaTambahanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $biayaTambahanData = [
            [
                'nama_biaya' => 'ONGKOS KIRIM',
                'deskripsi' => 'Biaya pengiriman barang dari supplier',
                'created_by' => 1
            ],
            [
                'nama_biaya' => 'BIAYA PACKING',
                'deskripsi' => 'Biaya packing dan pengemasan barang',
                'created_by' => 1
            ],
            [
                'nama_biaya' => 'ASURANSI',
                'deskripsi' => 'Biaya asuransi pengiriman barang',
                'created_by' => 1
            ],
            [
                'nama_biaya' => 'BEA CUKAI',
                'deskripsi' => 'Biaya bea cukai untuk barang import',
                'created_by' => 1
            ],
            [
                'nama_biaya' => 'BIAYA LAINNYA',
                'deskripsi' => 'Biaya tambahan lainnya yang tidak terduga',
                'created_by' => 1
            ],
        ];

        foreach ($biayaTambahanData as $biaya) {
            MasterBiayaTambahan::firstOrCreate(
                ['nama_biaya' => $biaya['nama_biaya']],
                $biaya
            );
        }

        $this->command->info('Master Biaya Tambahan seeded successfully!');
    }
} 