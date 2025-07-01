<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\MasterDataLokasi;
use Illuminate\Support\Facades\Hash;

class SampleUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all locations
        $lokasi = MasterDataLokasi::all();

        foreach ($lokasi as $location) {
            $lokasiId = $location->id;
            $lokasiNama = $location->lokasi_nama;
            $lokasiInitial = $location->lokasi_initial;

            // 1. User untuk Request (requested_by)
            User::create([
                'name' => "Request {$lokasiInitial}",
                'email' => "request.{$lokasiInitial}@company.com",
                'password' => Hash::make('password123'),
                'jabatan' => 'Staff Request',
                'id_lokasi' => $lokasiId,
                'is_attn' => false,
                'signature' => null,
            ]);

            // 2. User untuk Acknowledge (acknowledged_by)
            User::create([
                'name' => "Acknowledge {$lokasiInitial}",
                'email' => "acknowledge.{$lokasiInitial}@company.com",
                'password' => Hash::make('password123'),
                'jabatan' => 'Supervisor',
                'id_lokasi' => $lokasiId,
                'is_attn' => false,
                'signature' => null,
            ]);

            // 3. User untuk Approve (approved_by)
            User::create([
                'name' => "Approve {$lokasiInitial}",
                'email' => "approve.{$lokasiInitial}@company.com",
                'password' => Hash::make('password123'),
                'jabatan' => 'Manager',
                'id_lokasi' => $lokasiId,
                'is_attn' => true,
                'signature' => null,
            ]);

            $this->command->info("Created users for {$lokasiNama} ({$lokasiInitial})");
        }

        $this->command->info('Sample users created successfully!');
        $this->command->info('Total users created: ' . ($lokasi->count() * 3));
    }
} 