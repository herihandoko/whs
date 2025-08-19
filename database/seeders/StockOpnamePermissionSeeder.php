<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use Spatie\Permission\Models\Role;

class StockOpnamePermissionSeeder extends Seeder
{
    public function run()
    {
        // Stock Opname Permissions
        Permission::firstOrCreate(['name' => 'view_stock_opname']);
        Permission::firstOrCreate(['name' => 'create_stock_opname']);
        Permission::firstOrCreate(['name' => 'edit_stock_opname']);
        Permission::firstOrCreate(['name' => 'delete_stock_opname']);
        Permission::firstOrCreate(['name' => 'approve_stock_opname']);

        // Add Stock Opname permissions to super-admin role
        $superAdminRole = Role::where('name', 'super-admin')->first();
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo([
                'view_stock_opname',
                'create_stock_opname',
                'edit_stock_opname',
                'delete_stock_opname',
                'approve_stock_opname'
            ]);
        }

        // Add Stock Opname permissions to admin role
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo([
                'view_stock_opname',
                'create_stock_opname',
                'edit_stock_opname',
                'delete_stock_opname',
                'approve_stock_opname'
            ]);
        }

        // Add Stock Opname permissions to manager role
        $managerRole = Role::where('name', 'manager')->first();
        if ($managerRole) {
            $managerRole->givePermissionTo([
                'view_stock_opname',
                'create_stock_opname',
                'edit_stock_opname',
                'approve_stock_opname'
            ]);
        }

        // Add Stock Opname permissions to supervisor role
        $supervisorRole = Role::where('name', 'supervisor')->first();
        if ($supervisorRole) {
            $supervisorRole->givePermissionTo([
                'view_stock_opname',
                'create_stock_opname',
                'edit_stock_opname'
            ]);
        }

        // Add Stock Opname permissions to site role
        $siteRole = Role::where('name', 'site')->first();
        if ($siteRole) {
            $siteRole->givePermissionTo([
                'view_stock_opname',
                'create_stock_opname',
                'edit_stock_opname'
            ]);
        }

        $this->command->info('Stock Opname permissions seeded successfully!');
    }
}
