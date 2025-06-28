<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sparepart;
use App\Models\MasterDataLokasi;

class UpdateSparepartLokasiIdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all locations
        $locations = MasterDataLokasi::all();
        
        // Create mapping for special cases
        $locationMapping = [
            'HO' => $locations->first()->id, // Map HO to first location (GUJ)
        ];
        
        // Update sparepart lokasi_id based on nomor_part suffix
        foreach ($locations as $location) {
            $suffix = '-' . $location->lokasi_initial;
            
            $updated = Sparepart::where('nomor_part', 'like', '%' . $suffix)
                ->whereNull('lokasi_id')
                ->update(['lokasi_id' => $location->id]);
                
            $this->command->info("Updated {$updated} spareparts for location {$location->lokasi_nama} ({$location->lokasi_initial})");
        }
        
        // Handle special cases (HO)
        foreach ($locationMapping as $suffix => $locationId) {
            $updated = Sparepart::where('nomor_part', 'like', '%' . $suffix)
                ->whereNull('lokasi_id')
                ->update(['lokasi_id' => $locationId]);
                
            if ($updated > 0) {
                $location = MasterDataLokasi::find($locationId);
                $this->command->info("Updated {$updated} spareparts with suffix '{$suffix}' to location {$location->lokasi_nama}");
            }
        }
        
        // Check if there are still spareparts with null lokasi_id
        $nullCount = Sparepart::whereNull('lokasi_id')->count();
        if ($nullCount > 0) {
            $this->command->warn("Warning: {$nullCount} spareparts still have null lokasi_id");
            
            // Show which spareparts still have null lokasi_id
            $nullSpareparts = Sparepart::whereNull('lokasi_id')->select('id', 'nomor_part')->get();
            foreach ($nullSpareparts as $sp) {
                $this->command->warn("  - ID {$sp->id}: {$sp->nomor_part}");
            }
        } else {
            $this->command->info("All spareparts have been updated with lokasi_id!");
        }
    }
} 