<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;
use App\Models\MasterDataLokasi;
use App\Models\Sparepart;

class AddStockToHOSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Adding stock to HO for testing...');
        
        // Get HO location
        $hoLokasi = MasterDataLokasi::where('lokasi_initial', 'HO')->first();
        
        if (!$hoLokasi) {
            $this->command->error('HO location not found!');
            return;
        }
        
        // Get HO spareparts
        $hoSpareparts = Sparepart::where('lokasi_id', $hoLokasi->id)->get();
        
        $updatedCount = 0;
        
        foreach ($hoSpareparts as $sparepart) {
            $inventory = Inventory::where('sparepart_id', $sparepart->id)
                ->where('lokasi_id', $hoLokasi->id)
                ->first();
            
            if ($inventory) {
                // Add some stock for testing
                $stockToAdd = rand(10, 50); // Random stock between 10-50
                $inventory->quantity = $stockToAdd;
                $inventory->save();
                
                $this->command->info("Added {$stockToAdd} stock for {$sparepart->nama_part}");
                $updatedCount++;
            }
        }
        
        $this->command->info("Stock added successfully! Updated {$updatedCount} inventory records.");
        
        // Show summary
        $totalStock = Inventory::where('lokasi_id', $hoLokasi->id)->sum('quantity');
        $this->command->info("Total stock in HO: {$totalStock}");
    }
} 