<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\MasterDataLokasi;
use App\Models\MasterSatuan;
use App\Models\MasterUnit;
use App\Models\MasterMerek;
use App\Models\MasterJenisBarang;
use App\Models\MasterPosisiBarang;
use App\Models\MasterSupplier;
use App\Models\MasterStatusOrderList;
use App\Models\MasterJenisUnit;
use App\Models\MasterBiayaTambahan;
use App\Models\MasterKelompok;
use App\Models\Sparepart;

class MasterDataSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating sample master data...');

        // Get all locations
        $lokasi = MasterDataLokasi::all();
        
        if ($lokasi->isEmpty()) {
            $this->command->error('No locations found! Please run MasterDataLokasiSeeder first.');
            return;
        }

        // 1. Master Satuan (Global - tidak perlu lokasi)
        $this->seedMasterSatuan();

        // 2. Master Unit (Global - tidak perlu lokasi)
        $this->seedMasterUnit();

        // 3. Master Merek (Global - tidak perlu lokasi)
        $this->seedMasterMerek();

        // 4. Master Jenis Barang (Global - tidak perlu lokasi)
        $this->seedMasterJenisBarang();

        // 5. Master Posisi Barang (Global - tidak perlu lokasi)
        $this->seedMasterPosisiBarang();

        // 6. Master Supplier (Global - tidak perlu lokasi)
        $this->seedMasterSupplier();

        // 7. Master Status Order List (Global - tidak perlu lokasi)
        $this->seedMasterStatusOrderList();

        // 8. Master Jenis Unit (Global - tidak perlu lokasi)
        $this->seedMasterJenisUnit();

        // 9. Master Biaya Tambahan (Global - tidak perlu lokasi)
        $this->seedMasterBiayaTambahan();

        // 10. Master Kelompok (Global - tidak perlu lokasi)
        $this->seedMasterKelompok();

        // 11. Master Sparepart (Per lokasi - 5 data per lokasi)
        $this->seedMasterSparepart($lokasi);

        $this->command->info('Sample master data created successfully!');
    }

    private function seedMasterSatuan()
    {
        $data = [
            ['kode_satuan' => 'PCS', 'nama_satuan' => 'Pieces'],
            ['kode_satuan' => 'BOX', 'nama_satuan' => 'Box'],
            ['kode_satuan' => 'KG', 'nama_satuan' => 'Kilogram'],
            ['kode_satuan' => 'M', 'nama_satuan' => 'Meter'],
            ['kode_satuan' => 'LTR', 'nama_satuan' => 'Liter'],
        ];

        foreach ($data as $item) {
            MasterSatuan::firstOrCreate(
                ['kode_satuan' => $item['kode_satuan']],
                $item
            );
        }
        $this->command->info('Master Satuan seeded!');
    }

    private function seedMasterUnit()
    {
        $data = [
            ['kode_unit' => 'EXCA-001', 'nama_unit' => 'Excavator Komatsu PC200', 'kode_merek' => 'KOM', 'id_jenis_unit' => 1, 'serial_number' => 'SN001'],
            ['kode_unit' => 'EXCA-002', 'nama_unit' => 'Excavator Komatsu PC300', 'kode_merek' => 'KOM', 'id_jenis_unit' => 1, 'serial_number' => 'SN002'],
            ['kode_unit' => 'DOZER-001', 'nama_unit' => 'Bulldozer D85', 'kode_merek' => 'CAT', 'id_jenis_unit' => 2, 'serial_number' => 'SN003'],
            ['kode_unit' => 'LOADER-001', 'nama_unit' => 'Wheel Loader WA500', 'kode_merek' => 'KOM', 'id_jenis_unit' => 3, 'serial_number' => 'SN004'],
            ['kode_unit' => 'TRUCK-001', 'nama_unit' => 'Dump Truck HD785', 'kode_merek' => 'KOM', 'id_jenis_unit' => 4, 'serial_number' => 'SN005'],
        ];

        foreach ($data as $item) {
            MasterUnit::firstOrCreate(
                ['kode_unit' => $item['kode_unit']],
                $item
            );
        }
        $this->command->info('Master Unit seeded!');
    }

    private function seedMasterMerek()
    {
        $data = [
            ['kode_merek' => 'KOM', 'nama_merek' => 'Komatsu'],
            ['kode_merek' => 'CAT', 'nama_merek' => 'Caterpillar'],
            ['kode_merek' => 'HIT', 'nama_merek' => 'Hitachi'],
            ['kode_merek' => 'VOL', 'nama_merek' => 'Volvo'],
            ['kode_merek' => 'LIE', 'nama_merek' => 'Liebherr'],
        ];

        foreach ($data as $item) {
            MasterMerek::firstOrCreate(
                ['kode_merek' => $item['kode_merek']],
                $item
            );
        }
        $this->command->info('Master Merek seeded!');
    }

    private function seedMasterJenisBarang()
    {
        $data = [
            ['nama_jenis' => 'Sparepart'],
            ['nama_jenis' => 'Oli & Pelumas'],
            ['nama_jenis' => 'Ban'],
            ['nama_jenis' => 'Tools'],
            ['nama_jenis' => 'Consumable'],
        ];
        foreach ($data as $item) {
            MasterJenisBarang::firstOrCreate(
                ['nama_jenis' => $item['nama_jenis']],
                $item
            );
        }
        $this->command->info('Master Jenis Barang seeded!');
    }

    private function seedMasterPosisiBarang()
    {
        $data = [
            ['nama' => 'Gudang Utama', 'description' => 'Posisi di gudang utama'],
            ['nama' => 'Gudang Sparepart', 'description' => 'Posisi di gudang sparepart'],
            ['nama' => 'Gudang Oli', 'description' => 'Posisi di gudang oli'],
            ['nama' => 'Gudang Tools', 'description' => 'Posisi di gudang tools'],
            ['nama' => 'Gudang Ban', 'description' => 'Posisi di gudang ban'],
        ];
        foreach ($data as $item) {
            MasterPosisiBarang::firstOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
        $this->command->info('Master Posisi Barang seeded!');
    }

    private function seedMasterSupplier()
    {
        $data = [
            [
                'nama_supplier' => 'PT Komatsu Indonesia',
                'alamat' => 'Jl. Raya Bekasi Km. 25, Bekasi',
                'telepon' => '021-1234567',
                'email' => 'info@komatsu.co.id',
                'kontak_person' => 'Budi Santoso'
            ],
            [
                'nama_supplier' => 'PT Caterpillar Indonesia',
                'alamat' => 'Jl. Gatot Subroto Kav. 18, Jakarta',
                'telepon' => '021-2345678',
                'email' => 'info@cat.com',
                'kontak_person' => 'Siti Rahma'
            ],
            [
                'nama_supplier' => 'PT Hitachi Construction Machinery',
                'alamat' => 'Jl. Sudirman Kav. 52, Jakarta',
                'telepon' => '021-3456789',
                'email' => 'info@hitachi.com',
                'kontak_person' => 'Ahmad Rizki'
            ],
            [
                'nama_supplier' => 'PT Volvo Indonesia',
                'alamat' => 'Jl. Thamrin No. 10, Jakarta',
                'telepon' => '021-4567890',
                'email' => 'info@volvo.com',
                'kontak_person' => 'Dewi Sartika'
            ],
            [
                'nama_supplier' => 'PT Liebherr Indonesia',
                'alamat' => 'Jl. Asia Afrika No. 100, Bandung',
                'telepon' => '022-5678901',
                'email' => 'info@liebherr.com',
                'kontak_person' => 'Rudi Hermawan'
            ],
        ];
        foreach ($data as $item) {
            MasterSupplier::firstOrCreate(
                ['nama_supplier' => $item['nama_supplier']],
                $item
            );
        }
        $this->command->info('Master Supplier seeded!');
    }

    private function seedMasterStatusOrderList()
    {
        $data = [
            ['status_name' => 'Draft', 'description' => 'Status draft'],
            ['status_name' => 'Submitted', 'description' => 'Status submitted'],
            ['status_name' => 'Processed to PO', 'description' => 'Status processed to PO'],
            ['status_name' => 'Outstanding PO', 'description' => 'Status outstanding PO'],
            ['status_name' => 'Closed', 'description' => 'Status closed'],
        ];
        foreach ($data as $item) {
            MasterStatusOrderList::firstOrCreate(
                ['status_name' => $item['status_name']],
                $item
            );
        }
        $this->command->info('Master Status Order List seeded!');
    }

    private function seedMasterJenisUnit()
    {
        $data = [
            ['nama' => 'Excavator', 'keterangan' => 'Jenis unit excavator'],
            ['nama' => 'Bulldozer', 'keterangan' => 'Jenis unit bulldozer'],
            ['nama' => 'Wheel Loader', 'keterangan' => 'Jenis unit wheel loader'],
            ['nama' => 'Dump Truck', 'keterangan' => 'Jenis unit dump truck'],
            ['nama' => 'Crane', 'keterangan' => 'Jenis unit crane'],
        ];
        foreach ($data as $item) {
            MasterJenisUnit::firstOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
        $this->command->info('Master Jenis Unit seeded!');
    }

    private function seedMasterBiayaTambahan()
    {
        $data = [
            ['nama_biaya' => 'Ongkos Kirim', 'deskripsi' => 'Biaya pengiriman'],
            ['nama_biaya' => 'Biaya Packing', 'deskripsi' => 'Biaya packing'],
            ['nama_biaya' => 'Asuransi', 'deskripsi' => 'Biaya asuransi'],
            ['nama_biaya' => 'Bea Cukai', 'deskripsi' => 'Biaya bea cukai'],
            ['nama_biaya' => 'Biaya Lainnya', 'deskripsi' => 'Biaya lainnya'],
        ];
        foreach ($data as $item) {
            MasterBiayaTambahan::firstOrCreate(
                ['nama_biaya' => $item['nama_biaya']],
                $item
            );
        }
        $this->command->info('Master Biaya Tambahan seeded!');
    }

    private function seedMasterKelompok()
    {
        $data = [
            ['kode_kelompok' => 'ENGINE', 'nama_kelompok' => 'Engine Parts', 'deskripsi' => 'Kelompok engine parts'],
            ['kode_kelompok' => 'UNDER', 'nama_kelompok' => 'Undercarriage', 'deskripsi' => 'Kelompok undercarriage'],
            ['kode_kelompok' => 'HYDRA', 'nama_kelompok' => 'Hydraulic', 'deskripsi' => 'Kelompok hydraulic'],
            ['kode_kelompok' => 'ELECT', 'nama_kelompok' => 'Electrical', 'deskripsi' => 'Kelompok electrical'],
            ['kode_kelompok' => 'BODY', 'nama_kelompok' => 'Body Parts', 'deskripsi' => 'Kelompok body parts'],
        ];
        foreach ($data as $item) {
            MasterKelompok::firstOrCreate(
                ['kode_kelompok' => $item['kode_kelompok']],
                $item
            );
        }
        $this->command->info('Master Kelompok seeded!');
    }

    private function seedMasterSparepart($lokasi)
    {
        // Get master data for foreign keys
        $merek = MasterMerek::first();
        $jenis = MasterJenisBarang::first();
        $kelompok = MasterKelompok::first();
        $supplier = MasterSupplier::first();
        $satuan = MasterSatuan::first();

        if (!$merek || !$jenis || !$kelompok || !$supplier || !$satuan) {
            $this->command->error('Required master data not found! Please run other seeders first.');
            return;
        }

        $sparepartData = [
            [
                'nomor_part' => 'SPR-001',
                'nama_part' => 'Oil Filter',
                'ukuran_sparepart' => 'Standard',
                'description_sparepart' => 'Oil filter untuk engine',
                'peringatan_stock' => 10
            ],
            [
                'nomor_part' => 'SPR-002',
                'nama_part' => 'Air Filter',
                'ukuran_sparepart' => 'Standard',
                'description_sparepart' => 'Air filter untuk engine',
                'peringatan_stock' => 15
            ],
            [
                'nomor_part' => 'SPR-003',
                'nama_part' => 'Hydraulic Hose',
                'ukuran_sparepart' => '3/8 inch',
                'description_sparepart' => 'Hydraulic hose untuk sistem hidrolik',
                'peringatan_stock' => 20
            ],
            [
                'nomor_part' => 'SPR-004',
                'nama_part' => 'Track Pad',
                'ukuran_sparepart' => 'Standard',
                'description_sparepart' => 'Track pad untuk undercarriage',
                'peringatan_stock' => 8
            ],
            [
                'nomor_part' => 'SPR-005',
                'nama_part' => 'Battery',
                'ukuran_sparepart' => '12V 100Ah',
                'description_sparepart' => 'Battery untuk sistem elektrikal',
                'peringatan_stock' => 5
            ],
        ];

        foreach ($lokasi as $location) {
            foreach ($sparepartData as $index => $item) {
                $partNumber = $item['nomor_part'] . '-' . $location->lokasi_initial;
                
                Sparepart::firstOrCreate(
                    ['nomor_part' => $partNumber],
                    [
                        'nomor_part' => $partNumber,
                        'nama_part' => $item['nama_part'] . ' - ' . $location->lokasi_nama,
                        'ukuran_sparepart' => $item['ukuran_sparepart'],
                        'description_sparepart' => $item['description_sparepart'] . ' untuk lokasi ' . $location->lokasi_nama,
                        'merek_id' => $merek->id,
                        'jenis_id' => $jenis->id,
                        'kelompok_id' => $kelompok->id,
                        'supplier_id' => $supplier->id,
                        'satuan_id' => $satuan->id,
                        'peringatan_stock' => $item['peringatan_stock'],
                        'lokasi_id' => $location->id,
                        'created_by' => 1 // Assuming user ID 1 exists
                    ]
                );
            }
        }
        $this->command->info('Master Sparepart seeded for all locations!');
    }
} 