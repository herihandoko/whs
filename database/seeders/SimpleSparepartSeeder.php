<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sparepart;
use App\Models\MasterDataLokasi;
use App\Models\MasterSatuan;
use App\Models\MasterMerek;
use App\Models\MasterKelompok;
use App\Models\MasterJenisBarang;
use App\Models\MasterPosisiBarang;
use App\Models\MasterSupplier;

class SimpleSparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating simple sparepart data...');

        // Get locations
        $lokasiHO = MasterDataLokasi::where('lokasi_initial', 'HO')->first();
        $lokasiSite = MasterDataLokasi::where('lokasi_initial', 'CAB')->first();

        if (!$lokasiHO || !$lokasiSite) {
            $this->command->error('Lokasi HO atau Site tidak ditemukan!');
            return;
        }

        // Create basic master data if not exists
        $satuan = MasterSatuan::firstOrCreate(
            ['nama_satuan' => 'PCS'],
            [
                'nama_satuan' => 'PCS',
                'keterangan' => 'Piece'
            ]
        );

        $merek = MasterMerek::firstOrCreate(
            ['nama_merek' => 'CATERPILLAR'],
            [
                'nama_merek' => 'CATERPILLAR',
                'kode_merek' => 'CAT'
            ]
        );

        $kelompok = MasterKelompok::firstOrCreate(
            ['nama_kelompok' => 'SPAREPART MESIN'],
            [
                'kode_kelompok' => 'SPM',
                'nama_kelompok' => 'SPAREPART MESIN',
                'deskripsi' => 'Sparepart untuk mesin'
            ]
        );

        $jenisBarang = MasterJenisBarang::firstOrCreate(
            ['nama_jenis_barang' => 'FILTER'],
            [
                'nama_jenis_barang' => 'FILTER',
                'keterangan' => 'Filter untuk mesin'
            ]
        );

        $posisiBarang = MasterPosisiBarang::firstOrCreate(
            ['nama_posisi_barang' => 'GUDANG A'],
            [
                'nama_posisi_barang' => 'GUDANG A',
                'keterangan' => 'Posisi di gudang A'
            ]
        );

        $supplier = MasterSupplier::first();

        if (!$supplier) {
            $this->command->error('Supplier tidak ditemukan! Jalankan TestDataSeeder terlebih dahulu.');
            return;
        }

        $spareparts = [
            [
                'nomor_part' => 'SPR-001',
                'nama_part' => 'OIL FILTER',
                'ukuran_sparepart' => '10x15cm',
                'description_sparepart' => 'Filter oli untuk mesin diesel',
                'peringatan_stock' => 5,
            ],
            [
                'nomor_part' => 'SPR-002',
                'nama_part' => 'AIR FILTER',
                'ukuran_sparepart' => '20x25cm',
                'description_sparepart' => 'Filter udara untuk kompresor',
                'peringatan_stock' => 3,
            ],
            [
                'nomor_part' => 'SPR-003',
                'nama_part' => 'BELT V',
                'ukuran_sparepart' => 'A-50',
                'description_sparepart' => 'V-belt untuk transmisi',
                'peringatan_stock' => 10,
            ],
            [
                'nomor_part' => 'SPR-004',
                'nama_part' => 'BEARING',
                'ukuran_sparepart' => '6205-2RS',
                'description_sparepart' => 'Bearing untuk pompa',
                'peringatan_stock' => 8,
            ],
            [
                'nomor_part' => 'SPR-005',
                'nama_part' => 'SEAL OIL',
                'ukuran_sparepart' => '25x35x7mm',
                'description_sparepart' => 'Oil seal untuk gearbox',
                'peringatan_stock' => 15,
            ],
            [
                'nomor_part' => 'SPR-006',
                'nama_part' => 'HOSE HYDRAULIC',
                'ukuran_sparepart' => '1/2 inch x 3m',
                'description_sparepart' => 'Selang hydraulic tekanan tinggi',
                'peringatan_stock' => 2,
            ],
            [
                'nomor_part' => 'SPR-007',
                'nama_part' => 'SWITCH PRESSURE',
                'ukuran_sparepart' => 'Standard',
                'description_sparepart' => 'Pressure switch untuk sistem hidrolik',
                'peringatan_stock' => 4,
            ],
            [
                'nomor_part' => 'SPR-008',
                'nama_part' => 'MOTOR ELECTRIC',
                'ukuran_sparepart' => '2HP 220V',
                'description_sparepart' => 'Motor listrik untuk conveyor',
                'peringatan_stock' => 1,
            ],
            [
                'nomor_part' => 'SPR-009',
                'nama_part' => 'PUMP HYDRAULIC',
                'ukuran_sparepart' => '10 GPM',
                'description_sparepart' => 'Pompa hydraulic untuk sistem tekanan',
                'peringatan_stock' => 1,
            ],
            [
                'nomor_part' => 'SPR-010',
                'nama_part' => 'VALVE SOLENOID',
                'ukuran_sparepart' => '24V DC',
                'description_sparepart' => 'Valve solenoid untuk kontrol aliran',
                'peringatan_stock' => 6,
            ],
        ];

        // Create spareparts for both locations
        foreach ([$lokasiHO, $lokasiSite] as $lokasi) {
            foreach ($spareparts as $sparepartData) {
                $partNumber = $sparepartData['nomor_part'] . '-' . $lokasi->lokasi_initial;
                
                Sparepart::firstOrCreate(
                    ['nomor_part' => $partNumber],
                    [
                        'nomor_part' => $partNumber,
                        'nama_part' => $sparepartData['nama_part'] . ' - ' . $lokasi->lokasi_nama,
                        'ukuran_sparepart' => $sparepartData['ukuran_sparepart'],
                        'description_sparepart' => $sparepartData['description_sparepart'] . ' untuk lokasi ' . $lokasi->lokasi_nama,
                        'jenis_barang_id' => $jenisBarang->id,
                        'peringatan_stock' => $sparepartData['peringatan_stock'],
                        'lokasi_id' => $lokasi->id,
                        'created_by' => 1
                    ]
                );
            }
        }

        $this->command->info('10 spareparts created for each location (HO & Site)!');
    }
} 