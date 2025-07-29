<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sparepart;
use App\Models\MasterJenisBarang;

class GlobalSparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating global sparepart data...');

        // Get master data
        $jenisBarang = MasterJenisBarang::where('nama_jenis', 'SPAREPART')->first();

        if (!$jenisBarang) {
            $this->command->error('Master data tidak lengkap! Jalankan seeder master data terlebih dahulu.');
            return;
        }

        $sparepartData = [
            [
                'nomor_part' => 'SPR-001',
                'nama_part' => 'OIL FILTER',
                'ukuran_sparepart' => '10-15W',
                'description_sparepart' => 'Oil filter untuk mesin diesel',
                'peringatan_stock' => 5
            ],
            [
                'nomor_part' => 'SPR-002',
                'nama_part' => 'AIR FILTER',
                'ukuran_sparepart' => 'Standard',
                'description_sparepart' => 'Air filter untuk sistem udara',
                'peringatan_stock' => 3
            ],
            [
                'nomor_part' => 'SPR-003',
                'nama_part' => 'FUEL FILTER',
                'ukuran_sparepart' => '10 Micron',
                'description_sparepart' => 'Fuel filter untuk sistem bahan bakar',
                'peringatan_stock' => 4
            ],
            [
                'nomor_part' => 'SPR-004',
                'nama_part' => 'HYDRAULIC OIL',
                'ukuran_sparepart' => 'ISO VG 46',
                'description_sparepart' => 'Hydraulic oil untuk sistem hidrolik',
                'peringatan_stock' => 10
            ],
            [
                'nomor_part' => 'SPR-005',
                'nama_part' => 'ENGINE OIL',
                'ukuran_sparepart' => '15W-40',
                'description_sparepart' => 'Engine oil untuk mesin diesel',
                'peringatan_stock' => 8
            ],
            [
                'nomor_part' => 'SPR-006',
                'nama_part' => 'BRAKE PAD',
                'ukuran_sparepart' => 'Standard',
                'description_sparepart' => 'Brake pad untuk sistem rem',
                'peringatan_stock' => 6
            ],
            [
                'nomor_part' => 'SPR-007',
                'nama_part' => 'SPARK PLUG',
                'ukuran_sparepart' => 'NGK BPR6ES',
                'description_sparepart' => 'Spark plug untuk mesin bensin',
                'peringatan_stock' => 12
            ],
            [
                'nomor_part' => 'SPR-008',
                'nama_part' => 'BELT TIMING',
                'ukuran_sparepart' => '6PK-2000',
                'description_sparepart' => 'Timing belt untuk mesin',
                'peringatan_stock' => 2
            ],
            [
                'nomor_part' => 'SPR-009',
                'nama_part' => 'WATER PUMP',
                'ukuran_sparepart' => 'Standard',
                'description_sparepart' => 'Water pump untuk sistem pendingin',
                'peringatan_stock' => 1
            ],
            [
                'nomor_part' => 'SPR-010',
                'nama_part' => 'RADIATOR HOSE',
                'ukuran_sparepart' => '32mm',
                'description_sparepart' => 'Radiator hose untuk sistem pendingin',
                'peringatan_stock' => 4
            ]
        ];

        foreach ($sparepartData as $data) {
            Sparepart::firstOrCreate(
                ['nomor_part' => $data['nomor_part']],
                [
                    'nama_part' => $data['nama_part'],
                    'ukuran_sparepart' => $data['ukuran_sparepart'],
                    'description_sparepart' => $data['description_sparepart'],
                    'jenis_barang_id' => $jenisBarang->id,
                    'peringatan_stock' => $data['peringatan_stock'],
                    'created_by' => 1
                ]
            );
        }

        $this->command->info('Global sparepart data created successfully!');
    }
} 