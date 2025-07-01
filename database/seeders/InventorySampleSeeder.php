<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventory;
use App\Models\Sparepart;
use App\Models\MasterDataLokasi;

class InventorySampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Creating sample inventory data...');

        // Get all spareparts and locations
        $spareparts = Sparepart::all();
        $lokasi = MasterDataLokasi::all();

        if ($spareparts->isEmpty() || $lokasi->isEmpty()) {
            $this->command->error('No spareparts or locations found! Please run other seeders first.');
            return;
        }

        $createdCount = 0;

        foreach ($spareparts as $sparepart) {
            foreach ($lokasi as $location) {
                // Generate random stock quantity between 0 and 100
                $quantity = rand(0, 100);
                $minStock = rand(5, 20);
                $maxStock = rand(50, 200);

                // Create inventory record
                Inventory::updateOrCreate(
                    [
                        'sparepart_id' => $sparepart->id,
                        'lokasi_id' => $location->id
                    ],
                    [
                        'quantity' => $quantity,
                        'min_stock' => $minStock,
                        'max_stock' => $maxStock,
                        'unit' => 'PCS',
                        'keterangan' => "Sample inventory for {$sparepart->nama_part} at {$location->nama_lokasi}",
                        'created_by' => 1 // Assuming user ID 1 exists
                    ]
                );

                $createdCount++;
            }
        }

        $this->command->info("Sample inventory data created successfully! ({$createdCount} records)");
    }
}
