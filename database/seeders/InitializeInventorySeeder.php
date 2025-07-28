<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;
use App\Models\Sparepart;
use App\Models\MasterDataLokasi;

class InitializeInventorySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Initializing inventory for all spareparts...');
        
        // Get all locations
        $locations = MasterDataLokasi::all();
        
        // Get all spareparts
        $spareparts = Sparepart::all();
        
        $createdCount = 0;
        
        foreach ($locations as $location) {
            foreach ($spareparts as $sparepart) {
                // Only create inventory for spareparts that belong to this location
                if ($sparepart->lokasi_id == $location->id) {
                    $inventory = Inventory::firstOrCreate([
                        'sparepart_id' => $sparepart->id,
                        'lokasi_id' => $location->id
                    ], [
                        'quantity' => 0,
                        'min_stock' => $sparepart->peringatan_stock ?? 5,
                        'max_stock' => null,
                        'unit' => 'PCS',
                        'keterangan' => 'Initial inventory record',
                        'created_by' => 1
                    ]);
                    
                    if ($inventory->wasRecentlyCreated) {
                        $createdCount++;
                    }
                }
            }
        }
        
        $this->command->info("Inventory initialized successfully! Created {$createdCount} new inventory records.");
        
        // Show summary
        $totalInventory = Inventory::count();
        $this->command->info("Total inventory records: {$totalInventory}");
    }
} 