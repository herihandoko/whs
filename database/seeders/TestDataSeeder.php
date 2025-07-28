<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterSupplier;
use App\Models\Sparepart;
use App\Models\User;
use App\Models\MasterDataLokasi;
use App\Models\MasterSatuan;
use App\Models\MasterMerek;
use App\Models\MasterKelompok;
use App\Models\MasterJenisBarang;
use App\Models\MasterPosisiBarang;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating test data...');

        // Get locations
        $lokasiHO = MasterDataLokasi::where('lokasi_initial', 'HO')->first();
        $lokasiSite = MasterDataLokasi::where('lokasi_initial', 'CAB')->first();

        if (!$lokasiHO || !$lokasiSite) {
            $this->command->error('Lokasi HO atau Site tidak ditemukan! Jalankan MasterDataLokasiSeeder terlebih dahulu.');
            return;
        }

        // 1. Create Suppliers (4 data)
        $this->createSuppliers();

        // 2. Create Spareparts (10 data)
        $this->createSpareparts($lokasiHO, $lokasiSite);

        // 3. Create Users (6 users: 3 HO + 3 Site)
        $this->createUsers($lokasiHO, $lokasiSite);

        $this->command->info('Test data created successfully!');
    }

    private function createSuppliers()
    {
        $suppliers = [
            [
                'nama_supplier' => 'PT. SUPPLIER UTAMA',
                'alamat' => 'Jl. Industri Raya No. 123, Jakarta Utara',
                'telepon' => '021-555-0101',
                'email' => 'info@supplierutama.com',
                'kontak_person' => 'Budi Santoso',
                'kota' => 'Jakarta Utara',
                'propinsi' => 'DKI Jakarta',
                'negara' => 'Indonesia',
                'kode_pos' => '14120',
            ],
            [
                'nama_supplier' => 'CV. MITRA SEJAHTERA',
                'alamat' => 'Jl. Gatot Subroto No. 456, Jakarta Selatan',
                'telepon' => '021-555-0202',
                'email' => 'contact@mitrasejahtera.co.id',
                'kontak_person' => 'Sari Dewi',
                'kota' => 'Jakarta Selatan',
                'propinsi' => 'DKI Jakarta',
                'negara' => 'Indonesia',
                'kode_pos' => '12190',
            ],
            [
                'nama_supplier' => 'PT. SINAR ABADI',
                'alamat' => 'Jl. Sudirman No. 789, Jakarta Pusat',
                'telepon' => '021-555-0303',
                'email' => 'sales@sinarabadi.com',
                'kontak_person' => 'Ahmad Wijaya',
                'kota' => 'Jakarta Pusat',
                'propinsi' => 'DKI Jakarta',
                'negara' => 'Indonesia',
                'kode_pos' => '12190',
            ],
            [
                'nama_supplier' => 'UD. BERKAH MAKMUR',
                'alamat' => 'Jl. Mangga Dua No. 321, Jakarta Barat',
                'telepon' => '021-555-0404',
                'email' => 'info@berkahmakmur.com',
                'kontak_person' => 'Linda Sari',
                'kota' => 'Jakarta Barat',
                'propinsi' => 'DKI Jakarta',
                'negara' => 'Indonesia',
                'kode_pos' => '11230',
            ],
        ];

        foreach ($suppliers as $supplierData) {
            MasterSupplier::firstOrCreate(
                ['nama_supplier' => $supplierData['nama_supplier']],
                $supplierData
            );
        }

        $this->command->info('4 suppliers created successfully!');
    }

    private function createSpareparts($lokasiHO, $lokasiSite)
    {
        // Get master data
        $satuan = MasterSatuan::first();
        $merek = MasterMerek::first();
        $kelompok = MasterKelompok::first();
        $jenisBarang = MasterJenisBarang::first();
        $posisiBarang = MasterPosisiBarang::first();
        $supplier = MasterSupplier::first();

        if (!$satuan || !$merek || !$kelompok || !$jenisBarang || !$posisiBarang || !$supplier) {
            $this->command->error('Master data tidak lengkap! Jalankan MasterDataSampleSeeder terlebih dahulu.');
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
                        'kelompok_id' => $kelompok->id,
                        'supplier_id' => $supplier->id,
                        'peringatan_stock' => $sparepartData['peringatan_stock'],
                        'lokasi_id' => $lokasi->id,
                        'created_by' => 1
                    ]
                );
            }
        }

        $this->command->info('10 spareparts created for each location (HO & Site)!');
    }

    private function createUsers($lokasiHO, $lokasiSite)
    {
        // Get roles
        $hoRole = Role::where('name', 'ho')->first();
        $siteRole = Role::where('name', 'site')->first();

        if (!$hoRole || !$siteRole) {
            $this->command->error('Role HO atau Site tidak ditemukan! Jalankan HOSiteRoleSeeder terlebih dahulu.');
            return;
        }

        // HO Users (3 users)
        $hoUsers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@company.com',
                'password' => 'password123',
                'jabatan' => 'Manager HO',
                'id_lokasi' => $lokasiHO->id,
                'is_attn' => true,
                'role' => $hoRole,
                'description' => 'Manager HO - Full access semua modul'
            ],
            [
                'name' => 'Ahmad Wijaya',
                'email' => 'ahmad.wijaya@company.com',
                'password' => 'password123',
                'jabatan' => 'Staff PO',
                'id_lokasi' => $lokasiHO->id,
                'is_attn' => false,
                'role' => $hoRole,
                'description' => 'Staff PO - Fokus ke Purchase Order'
            ],
            [
                'name' => 'Dewi Kartika',
                'email' => 'dewi.kartika@company.com',
                'password' => 'password123',
                'jabatan' => 'Staff Inquiry',
                'id_lokasi' => $lokasiHO->id,
                'is_attn' => false,
                'role' => $hoRole,
                'description' => 'Staff Inquiry - Fokus ke Inquiry'
            ],
        ];

        // Site Users (3 users)
        $siteUsers = [
            [
                'name' => 'Sari Dewi',
                'email' => 'sari.dewi@company.com',
                'password' => 'password123',
                'jabatan' => 'Supervisor Site',
                'id_lokasi' => $lokasiSite->id,
                'is_attn' => true,
                'role' => $siteRole,
                'description' => 'Supervisor Site - Full access semua modul'
            ],
            [
                'name' => 'Rudi Hermawan',
                'email' => 'rudi.hermawan@company.com',
                'password' => 'password123',
                'jabatan' => 'Staff WO',
                'id_lokasi' => $lokasiSite->id,
                'is_attn' => false,
                'role' => $siteRole,
                'description' => 'Staff WO - Fokus ke Work Order'
            ],
            [
                'name' => 'Linda Sari',
                'email' => 'linda.sari@company.com',
                'password' => 'password123',
                'jabatan' => 'Staff OL',
                'id_lokasi' => $lokasiSite->id,
                'is_attn' => false,
                'role' => $siteRole,
                'description' => 'Staff OL - Fokus ke Order List'
            ],
        ];

        // Create HO Users
        foreach ($hoUsers as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => Hash::make($userData['password']),
                    'jabatan' => $userData['jabatan'],
                    'id_lokasi' => $userData['id_lokasi'],
                    'is_attn' => $userData['is_attn'],
                    'signature' => null,
                ]
            );
            $user->assignRole($userData['role']);
        }

        // Create Site Users
        foreach ($siteUsers as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => Hash::make($userData['password']),
                    'jabatan' => $userData['jabatan'],
                    'id_lokasi' => $userData['id_lokasi'],
                    'is_attn' => $userData['is_attn'],
                    'signature' => null,
                ]
            );
            $user->assignRole($userData['role']);
        }

        $this->command->info('6 users created successfully!');
        $this->command->info('');
        $this->command->info('=== HO USERS ===');
        foreach ($hoUsers as $userData) {
            $this->command->info($userData['description']);
            $this->command->info('Email: ' . $userData['email'] . ' | Password: ' . $userData['password']);
        }
        $this->command->info('');
        $this->command->info('=== SITE USERS ===');
        foreach ($siteUsers as $userData) {
            $this->command->info($userData['description']);
            $this->command->info('Email: ' . $userData['email'] . ' | Password: ' . $userData['password']);
        }
    }
} 