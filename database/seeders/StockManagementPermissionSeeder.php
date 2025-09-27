<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use Spatie\Permission\Models\Role;

class StockManagementPermissionSeeder extends Seeder
{
    public function run()
    {
        // Stock Management Permissions
        Permission::firstOrCreate(['name' => 'view_stock_management']);
        Permission::firstOrCreate(['name' => 'create_stock_management']);
        Permission::firstOrCreate(['name' => 'edit_stock_management']);
        Permission::firstOrCreate(['name' => 'delete_stock_management']);

        // Add Stock Management permissions to super-admin role
        $superAdminRole = Role::where('name', 'super-admin')->first();
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo([
                'view_stock_management',
                'create_stock_management',
                'edit_stock_management',
                'delete_stock_management'
            ]);
        }

        // Add Stock Management permissions to admin role
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo([
                'view_stock_management',
                'create_stock_management',
                'edit_stock_management',
                'delete_stock_management'
            ]);
        }

        // Add Stock Management permissions to manager role
        $managerRole = Role::where('name', 'manager')->first();
        if ($managerRole) {
            $managerRole->givePermissionTo([
                'view_stock_management',
                'create_stock_management',
                'edit_stock_management',
                'delete_stock_management'
            ]);
        }

        // Add Stock Management permissions to supervisor role
        $supervisorRole = Role::where('name', 'supervisor')->first();
        if ($supervisorRole) {
            $supervisorRole->givePermissionTo([
                'view_stock_management',
                'create_stock_management',
                'edit_stock_management'
            ]);
        }

        // Add Stock Management permissions to site role
        $siteRole = Role::where('name', 'site')->first();
        if ($siteRole) {
            $siteRole->givePermissionTo([
                'view_stock_management',
                'create_stock_management',
                'edit_stock_management'
            ]);
        }

        // Add Stock Management permissions to staff-request role
        $staffRequestRole = Role::where('name', 'staff-request')->first();
        if ($staffRequestRole) {
            $staffRequestRole->givePermissionTo([
                'view_stock_management',
                'create_stock_management',
                'edit_stock_management'
            ]);
        }
    }
}
