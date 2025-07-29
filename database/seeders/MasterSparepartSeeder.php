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

class MasterSparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating master sparepart data...');

        // Get master data
        $lokasiHO = MasterDataLokasi::where('lokasi_initial', 'HO')->first();
        $lokasiSite = MasterDataLokasi::where('lokasi_initial', 'CAB')->first();
        $jenisBarang = MasterJenisBarang::where('nama_jenis', 'SPAREPART')->first();

        if (!$lokasiHO || !$lokasiSite || !$jenisBarang) {
            $this->command->error('Master data tidak lengkap! Jalankan seeder master data terlebih dahulu.');
            return;
        }

        $sparepartData = [
            // HO Spareparts
            [
                'nomor_part' => 'SPR-001-HO',
                'nama_part' => 'OIL FILTER - HEAD OFFICE',
                'ukuran_sparepart' => 'Standard',
                'description_sparepart' => 'Filter oli untuk mesin excavator',
                'jenis_barang_id' => $jenisBarang->id,
                'peringatan_stock' => 5,
                'lokasi_id' => $lokasiHO->id,
                'created_by' => 1
            ],
            [
                'nomor_part' => 'SPR-002-HO',
                'nama_part' => 'AIR FILTER - HEAD OFFICE',
                'ukuran_sparepart' => 'Large',
                'description_sparepart' => 'Filter udara untuk mesin excavator',
                'jenis_barang_id' => $jenisBarang->id,
                'peringatan_stock' => 3,
                'lokasi_id' => $lokasiHO->id,
                'created_by' => 1
            ],
            [
                'nomor_part' => 'SPR-003-HO',
                'nama_part' => 'FUEL FILTER - HEAD OFFICE',
                'ukuran_sparepart' => 'Standard',
                'description_sparepart' => 'Filter bahan bakar untuk mesin excavator',
                'jenis_barang_id' => $jenisBarang->id,
                'peringatan_stock' => 4,
                'lokasi_id' => $lokasiHO->id,
                'created_by' => 1
            ],
            [
                'nomor_part' => 'SPR-004-HO',
                'nama_part' => 'HYDRAULIC OIL - HEAD OFFICE',
                'ukuran_sparepart' => '20L',
                'description_sparepart' => 'Oli hydraulic untuk sistem hydraulic',
                'jenis_barang_id' => $jenisBarang->id,
                'peringatan_stock' => 10,
                'lokasi_id' => $lokasiHO->id,
                'created_by' => 1
            ],
            [
                'nomor_part' => 'SPR-005-HO',
                'nama_part' => 'ENGINE OIL - HEAD OFFICE',
                'ukuran_sparepart' => '5L',
                'description_sparepart' => 'Oli mesin untuk engine excavator',
                'jenis_barang_id' => $jenisBarang->id,
                'peringatan_stock' => 15,
                'lokasi_id' => $lokasiHO->id,
                'created_by' => 1
            ],
            // Site Spareparts
            [
                'nomor_part' => 'SPR-001-SITE',
                'nama_part' => 'OIL FILTER - SITE',
                'ukuran_sparepart' => 'Standard',
                'description_sparepart' => 'Filter oli untuk mesin excavator site',
                'jenis_barang_id' => $jenisBarang->id,
                'peringatan_stock' => 5,
                'lokasi_id' => $lokasiSite->id,
                'created_by' => 1
            ],
            [
                'nomor_part' => 'SPR-002-SITE',
                'nama_part' => 'AIR FILTER - SITE',
                'ukuran_sparepart' => 'Large',
                'description_sparepart' => 'Filter udara untuk mesin excavator site',
                'jenis_barang_id' => $jenisBarang->id,
                'peringatan_stock' => 3,
                'lokasi_id' => $lokasiSite->id,
                'created_by' => 1
            ],
            [
                'nomor_part' => 'SPR-003-SITE',
                'nama_part' => 'FUEL FILTER - SITE',
                'ukuran_sparepart' => 'Standard',
                'description_sparepart' => 'Filter bahan bakar untuk mesin excavator site',
                'jenis_barang_id' => $jenisBarang->id,
                'peringatan_stock' => 4,
                'lokasi_id' => $lokasiSite->id,
                'created_by' => 1
            ],
            [
                'nomor_part' => 'SPR-004-SITE',
                'nama_part' => 'HYDRAULIC OIL - SITE',
                'ukuran_sparepart' => '20L',
                'description_sparepart' => 'Oli hydraulic untuk sistem hydraulic site',
                'jenis_barang_id' => $jenisBarang->id,
                'peringatan_stock' => 10,
                'lokasi_id' => $lokasiSite->id,
                'created_by' => 1
            ],
            [
                'nomor_part' => 'SPR-005-SITE',
                'nama_part' => 'ENGINE OIL - SITE',
                'ukuran_sparepart' => '5L',
                'description_sparepart' => 'Oli mesin untuk engine excavator site',
                'jenis_barang_id' => $jenisBarang->id,
                'peringatan_stock' => 15,
                'lokasi_id' => $lokasiSite->id,
                'created_by' => 1
            ],
        ];

        foreach ($sparepartData as $sparepart) {
            Sparepart::firstOrCreate(
                ['nomor_part' => $sparepart['nomor_part']],
                $sparepart
            );
        }

        $this->command->info('Master Sparepart seeded successfully!');
        $this->command->info('Total spareparts created: ' . count($sparepartData));
    }
} 