<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\PermissionGroup;

class BrandPermissionGroupSeeder extends Seeder
{
    public function run()
    {
        // Get the master_data group
        $masterDataGroup = PermissionGroup::where('name', 'master_data')->first();
        
        if (!$masterDataGroup) {
            $this->command->error('Master Data group not found!');
            return;
        }

        // Brand permissions to assign to master_data group
        $brandPermissions = [
            'view_brand',
            'create_brand',
            'edit_brand',
            'delete_brand'
        ];

        // Update each permission to belong to master_data group
        foreach ($brandPermissions as $permissionName) {
            $permission = Permission::where('name', $permissionName)->first();
            if ($permission) {
                $permission->update(['group_id' => $masterDataGroup->id]);
                $this->command->info("Updated permission: {$permissionName}");
            } else {
                $this->command->warn("Permission not found: {$permissionName}");
            }
        }

        $this->command->info('Brand permissions have been assigned to Master Data group.');
    }
} 