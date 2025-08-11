<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\MasterDataLokasi;

class UpdateExistingRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update existing roles with display names
        $rolesToUpdate = [
            'super-admin' => [
                'display_name' => 'Super Administrator',
                'description' => 'Full access to all features and locations',
                'locations' => ['HO', 'SITE'] // Will be matched by lokasi_initial
            ],
            'ho' => [
                'display_name' => 'Head Office',
                'description' => 'Access to Head Office location only',
                'locations' => ['HO']
            ],
            'site' => [
                'display_name' => 'Site',
                'description' => 'Access to Site location only',
                'locations' => ['SITE']
            ]
        ];

        foreach ($rolesToUpdate as $roleName => $data) {
            $role = Role::where('name', $roleName)->first();
            
            if ($role) {
                // Update display name and description
                $role->update([
                    'display_name' => $data['display_name'],
                    'description' => $data['description']
                ]);

                // Assign locations using the locations relationship
                $locationIds = [];
                foreach ($data['locations'] as $locationInitial) {
                    $location = MasterDataLokasi::where('lokasi_initial', $locationInitial)->first();
                    if ($location) {
                        $locationIds[] = $location->id;
                    }
                }

                if (!empty($locationIds)) {
                    // Use sync method directly on the relationship
                    $role->locations()->sync($locationIds);
                    $this->command->info("Updated role '{$roleName}' with locations: " . implode(', ', $data['locations']));
                }
            }
        }

        $this->command->info('Existing roles updated successfully!');
    }
}
