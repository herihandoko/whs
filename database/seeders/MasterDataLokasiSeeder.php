<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterDataLokasi;
use App\Models\User;

class MasterDataLokasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first user as created_by (assuming there's at least one user)
        $user = User::first();
        $userId = $user ? $user->id : 1;

        $lokasiData = [
            [
                'lokasi_nama' => 'Gudang Utama Jakarta',
                'lokasi_initial' => 'GUJ',
                'lokasi_kota' => 'Jakarta',
                'lokasi_provinsi' => 'DKI Jakarta',
                'lokasi_negara' => 'Indonesia',
                'kode_pos' => '12190',
                'lokasi_alamat' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'created_by' => $userId,
                'updated_by' => $userId,
            ],
            [
                'lokasi_nama' => 'Gudang Surabaya',
                'lokasi_initial' => 'GSB',
                'lokasi_kota' => 'Surabaya',
                'lokasi_provinsi' => 'Jawa Timur',
                'lokasi_negara' => 'Indonesia',
                'kode_pos' => '60111',
                'lokasi_alamat' => 'Jl. Ahmad Yani No. 45, Surabaya',
                'created_by' => $userId,
                'updated_by' => $userId,
            ],
            [
                'lokasi_nama' => 'Gudang Bandung',
                'lokasi_initial' => 'GBD',
                'lokasi_kota' => 'Bandung',
                'lokasi_provinsi' => 'Jawa Barat',
                'lokasi_negara' => 'Indonesia',
                'kode_pos' => '40111',
                'lokasi_alamat' => 'Jl. Asia Afrika No. 67, Bandung',
                'created_by' => $userId,
                'updated_by' => $userId,
            ],
            [
                'lokasi_nama' => 'Gudang Medan',
                'lokasi_initial' => 'GMD',
                'lokasi_kota' => 'Medan',
                'lokasi_provinsi' => 'Sumatera Utara',
                'lokasi_negara' => 'Indonesia',
                'kode_pos' => '20111',
                'lokasi_alamat' => 'Jl. Gatot Subroto No. 89, Medan',
                'created_by' => $userId,
                'updated_by' => $userId,
            ],
            [
                'lokasi_nama' => 'Gudang Makassar',
                'lokasi_initial' => 'GMK',
                'lokasi_kota' => 'Makassar',
                'lokasi_provinsi' => 'Sulawesi Selatan',
                'lokasi_negara' => 'Indonesia',
                'kode_pos' => '90111',
                'lokasi_alamat' => 'Jl. Pengayoman No. 12, Makassar',
                'created_by' => $userId,
                'updated_by' => $userId,
            ],
        ];

        foreach ($lokasiData as $data) {
            MasterDataLokasi::create($data);
        }
    }
} 