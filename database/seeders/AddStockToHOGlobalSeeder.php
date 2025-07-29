<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;
use App\Models\Sparepart;
use App\Models\MasterDataLokasi;

class AddStockToHOGlobalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Adding stock to HO for global spareparts...');

        // Get HO location
        $hoLokasi = MasterDataLokasi::where('lokasi_initial', 'HO')->first();
        
        if (!$hoLokasi) {
            $this->command->error('HO location not found!');
            return;
        }

        // Get all spareparts
        $spareparts = Sparepart::all();

        if ($spareparts->isEmpty()) {
            $this->command->error('No spareparts found!');
            return;
        }

        $updatedCount = 0;
        foreach ($spareparts as $sparepart) {
            $inventory = Inventory::where('sparepart_id', $sparepart->id)
                ->where('lokasi_id', $hoLokasi->id)
                ->first();

            if ($inventory) {
                $stockToAdd = rand(10, 50);
                $inventory->quantity = $stockToAdd;
                $inventory->save();
                $updatedCount++;

                $this->command->info("Added {$stockToAdd} stock for {$sparepart->nama_part} in HO");
            }
        }

        $this->command->info("Updated {$updatedCount} inventory records in HO!");
    }
} 