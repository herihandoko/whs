<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ItemGroup;

class ItemGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $itemGroupData = [
            [
                'name' => 'SPAREPART MESIN',
                'description' => 'Kelompok barang untuk sparepart mesin dan engine',
                'created_by' => 1
            ],
            [
                'name' => 'OLI & PELUMAS',
                'description' => 'Kelompok barang untuk oli dan pelumas',
                'created_by' => 1
            ],
            [
                'name' => 'BAN & RODA',
                'description' => 'Kelompok barang untuk ban dan komponen roda',
                'created_by' => 1
            ],
            [
                'name' => 'TOOLS & EQUIPMENT',
                'description' => 'Kelompok barang untuk tools dan peralatan',
                'created_by' => 1
            ],
            [
                'name' => 'CONSUMABLE',
                'description' => 'Kelompok barang untuk barang habis pakai',
                'created_by' => 1
            ],
        ];

        foreach ($itemGroupData as $itemGroup) {
            ItemGroup::firstOrCreate(
                ['name' => $itemGroup['name']],
                $itemGroup
            );
        }

        $this->command->info('Item Group seeded successfully!');
    }
} 