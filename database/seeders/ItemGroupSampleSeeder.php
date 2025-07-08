<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ItemGroup;
use App\Models\ItemGroupItem;
use App\Models\Sparepart;
use App\Models\User;

class ItemGroupSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first user as creator
        $user = User::first();
        if (!$user) {
            $this->command->error('No users found. Please run UserSeeder first.');
            return;
        }

        // Get some spareparts for sample data
        $spareparts = Sparepart::take(10)->get();
        if ($spareparts->isEmpty()) {
            $this->command->error('No spareparts found. Please run SparepartSeeder first.');
            return;
        }

        // Sample item groups
        $itemGroups = [
            [
                'name' => 'KELOMPOK TONER PRINTER',
                'description' => 'Berbagai jenis toner printer yang dapat saling menggantikan',
                'spareparts' => $spareparts->take(3)
            ],
            [
                'name' => 'KELOMPOK OLI MESIN',
                'description' => 'Oli mesin dengan spesifikasi yang sama',
                'spareparts' => $spareparts->slice(3, 2)
            ],
            [
                'name' => 'KELOMPOK FILTER UDARA',
                'description' => 'Filter udara untuk berbagai jenis mesin',
                'spareparts' => $spareparts->slice(5, 2)
            ]
        ];

        foreach ($itemGroups as $itemGroupData) {
            // Create item group
            $itemGroup = ItemGroup::create([
                'name' => $itemGroupData['name'],
                'description' => $itemGroupData['description'],
                'created_by' => $user->id
            ]);

            // Add spareparts to the group
            $sparepartsInGroup = $itemGroupData['spareparts'];
            foreach ($sparepartsInGroup as $index => $sparepart) {
                ItemGroupItem::create([
                    'item_group_id' => $itemGroup->id,
                    'sparepart_id' => $sparepart->id,
                    'is_default' => $index === 0, // First item is default
                    'created_by' => $user->id
                ]);
            }

            $this->command->info("Created item group: {$itemGroup->name} with " . $sparepartsInGroup->count() . " items");
        }

        $this->command->info('Item Group sample data created successfully!');
    }
}
