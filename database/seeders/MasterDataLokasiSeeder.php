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
                'lokasi_nama' => 'PUSAT (HO) - JAKARTA',
                'lokasi_initial' => 'HO',
                'lokasi_kota' => 'Jakarta',
                'lokasi_provinsi' => 'DKI Jakarta',
                'lokasi_negara' => 'Indonesia',
                'kode_pos' => '12190',
                'lokasi_alamat' => 'Jl. Sudirman No. 123, Jakarta Pusat',
                'created_by' => $userId,
                'updated_by' => $userId,
            ],
            [
                'lokasi_nama' => 'SITE (CABANG) - CIKARANG',
                'lokasi_initial' => 'CAB',
                'lokasi_kota' => 'Cikarang',
                'lokasi_provinsi' => 'Jawa Barat',
                'lokasi_negara' => 'Indonesia',
                'kode_pos' => '17530',
                'lokasi_alamat' => 'Jl. Industri Raya No. 45, Cikarang, Bekasi',
                'created_by' => $userId,
                'updated_by' => $userId,
            ],
        ];

        foreach ($lokasiData as $data) {
            MasterDataLokasi::create($data);
        }
    }
} 