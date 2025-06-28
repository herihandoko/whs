<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\MasterJabatan;

class UpdateUserJabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Mapping old jabatan text to jabatan_id
        $jabatanMapping = [
            'Staff Request' => 'STF',
            'Supervisor' => 'SPV',
            'Manager' => 'MGR',
            'Admin' => 'ADM',
            'Direktur' => 'DIR',
            'Operator' => 'OPR',
            'Teknisi' => 'TKN',
            'Warehouse' => 'WHR',
            'Purchasing' => 'PUR',
            'Accounting' => 'ACC'
        ];

        $updatedCount = 0;
        $notFoundCount = 0;

        foreach ($jabatanMapping as $oldJabatan => $kodeJabatan) {
            // Find jabatan by kode
            $jabatan = MasterJabatan::where('kode_jabatan', $kodeJabatan)->first();
            
            if ($jabatan) {
                // Update users with this jabatan
                $count = User::where('jabatan', $oldJabatan)
                            ->whereNull('jabatan_id')
                            ->update(['jabatan_id' => $jabatan->id]);
                
                $updatedCount += $count;
                $this->command->info("Updated {$count} users with jabatan '{$oldJabatan}' to jabatan_id {$jabatan->id}");
            } else {
                $notFoundCount++;
                $this->command->warn("Jabatan with kode '{$kodeJabatan}' not found for old jabatan '{$oldJabatan}'");
            }
        }

        // Handle any remaining users with jabatan but no jabatan_id
        $remainingUsers = User::whereNotNull('jabatan')
                             ->whereNull('jabatan_id')
                             ->get();

        foreach ($remainingUsers as $user) {
            $this->command->warn("User {$user->name} ({$user->email}) has jabatan '{$user->jabatan}' but no matching jabatan_id found");
        }

        $this->command->info("Update completed! Total updated: {$updatedCount}, Not found: {$notFoundCount}");
    }
} 