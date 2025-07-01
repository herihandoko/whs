<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterJabatan;

class MasterJabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jabatanData = [
            [
                'kode_jabatan' => 'DIR',
                'nama_jabatan' => 'Direktur',
                'deskripsi' => 'Direktur perusahaan, bertanggung jawab atas seluruh operasional perusahaan',
                'level' => 5,
                'is_active' => true
            ],
            [
                'kode_jabatan' => 'MGR',
                'nama_jabatan' => 'Manager',
                'deskripsi' => 'Manager departemen, bertanggung jawab atas pengelolaan departemen tertentu',
                'level' => 4,
                'is_active' => true
            ],
            [
                'kode_jabatan' => 'SPV',
                'nama_jabatan' => 'Supervisor',
                'deskripsi' => 'Supervisor, bertanggung jawab atas pengawasan tim dan operasional harian',
                'level' => 3,
                'is_active' => true
            ],
            [
                'kode_jabatan' => 'ADM',
                'nama_jabatan' => 'Admin',
                'deskripsi' => 'Administrator, bertanggung jawab atas administrasi dan data entry',
                'level' => 2,
                'is_active' => true
            ],
            [
                'kode_jabatan' => 'STF',
                'nama_jabatan' => 'Staff',
                'deskripsi' => 'Staff, bertanggung jawab atas tugas operasional sesuai bidangnya',
                'level' => 1,
                'is_active' => true
            ],
            [
                'kode_jabatan' => 'OPR',
                'nama_jabatan' => 'Operator',
                'deskripsi' => 'Operator, bertanggung jawab atas operasi mesin dan peralatan',
                'level' => 1,
                'is_active' => true
            ],
            [
                'kode_jabatan' => 'TKN',
                'nama_jabatan' => 'Teknisi',
                'deskripsi' => 'Teknisi, bertanggung jawab atas perbaikan dan maintenance peralatan',
                'level' => 2,
                'is_active' => true
            ],
            [
                'kode_jabatan' => 'WHR',
                'nama_jabatan' => 'Warehouse',
                'deskripsi' => 'Staff warehouse, bertanggung jawab atas pengelolaan gudang dan inventory',
                'level' => 1,
                'is_active' => true
            ],
            [
                'kode_jabatan' => 'PUR',
                'nama_jabatan' => 'Purchasing',
                'deskripsi' => 'Staff purchasing, bertanggung jawab atas pembelian dan procurement',
                'level' => 2,
                'is_active' => true
            ],
            [
                'kode_jabatan' => 'ACC',
                'nama_jabatan' => 'Accounting',
                'deskripsi' => 'Staff accounting, bertanggung jawab atas keuangan dan laporan keuangan',
                'level' => 2,
                'is_active' => true
            ]
        ];

        foreach ($jabatanData as $jabatan) {
            MasterJabatan::firstOrCreate(
                ['kode_jabatan' => $jabatan['kode_jabatan']],
                [
                    'kode_jabatan' => $jabatan['kode_jabatan'],
                    'nama_jabatan' => $jabatan['nama_jabatan'],
                    'deskripsi' => $jabatan['deskripsi'],
                    'level' => $jabatan['level'],
                    'is_active' => $jabatan['is_active'],
                    'created_by' => 1 // Assuming user ID 1 exists
                ]
            );
        }

        $this->command->info('Master Jabatan seeded successfully!');
    }
} 