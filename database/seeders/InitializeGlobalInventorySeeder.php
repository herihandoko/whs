<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;
use App\Models\Sparepart;
use App\Models\MasterDataLokasi;

class InitializeGlobalInventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Initializing global inventory data...');

        // Get all locations and spareparts
        $locations = MasterDataLokasi::all();
        $spareparts = Sparepart::all();

        if ($locations->isEmpty() || $spareparts->isEmpty()) {
            $this->command->error('Master data tidak lengkap! Jalankan seeder master data terlebih dahulu.');
            return;
        }

        $createdCount = 0;
        foreach ($locations as $location) {
            foreach ($spareparts as $sparepart) {
                $inventory = Inventory::firstOrCreate([
                    'sparepart_id' => $sparepart->id,
                    'lokasi_id' => $location->id
                ], [
                    'quantity' => 0,
                    'min_stock' => $sparepart->peringatan_stock ?? 5,
                    'max_stock' => null,
                    'unit' => 'PCS',
                    'keterangan' => 'Initial inventory record for global sparepart',
                    'created_by' => 1
                ]);

                if ($inventory->wasRecentlyCreated) {
                    $createdCount++;
                }
            }
        }

        $this->command->info("Created {$createdCount} inventory records for global spareparts!");
    }
} 