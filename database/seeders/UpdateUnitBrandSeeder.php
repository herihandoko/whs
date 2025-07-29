<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MasterUnit;
use App\Models\Brand;

class UpdateUnitBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get Brand KOMATSU
        $brand = Brand::where('nama_brand', 'KOMATSU')->first();
        
        if (!$brand) {
            $this->command->error('Brand KOMATSU tidak ditemukan!');
            return;
        }

        // Update all units to use correct brand_id
        $updatedCount = MasterUnit::where('brand_id', 7) // Old Merek ID
                                 ->update(['brand_id' => $brand->id]); // New Brand ID

        $this->command->info("Updated {$updatedCount} units with correct brand_id!");

        // Verify the update
        $units = MasterUnit::with('brand')->get();
        foreach ($units as $unit) {
            $this->command->info("Unit: {$unit->kode_unit} - {$unit->nama_unit} (Brand: {$unit->brand->nama_brand})");
        }
    }
} 