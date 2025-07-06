<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // Jenis Unit
        Permission::firstOrCreate(['name' => 'view_jenis_unit']);
        Permission::firstOrCreate(['name' => 'create_jenis_unit']);
        Permission::firstOrCreate(['name' => 'edit_jenis_unit']);
        Permission::firstOrCreate(['name' => 'delete_jenis_unit']);

        // Item Groups
        Permission::firstOrCreate(['name' => 'view_item_groups']);
        Permission::firstOrCreate(['name' => 'create_item_groups']);
        Permission::firstOrCreate(['name' => 'edit_item_groups']);
        Permission::firstOrCreate(['name' => 'delete_item_groups']);

        // Permission untuk menu Activities
        $permission = Permission::firstOrCreate(['name' => 'view_activities']);
        $role = Role::where('name', 'super-admin')->first();
        if ($role) {
            $role->givePermissionTo($permission);
        }

        // Add Item Groups permissions to super-admin role
        $role = Role::where('name', 'super-admin')->first();
        if ($role) {
            $role->givePermissionTo([
                'view_item_groups',
                'create_item_groups', 
                'edit_item_groups',
                'delete_item_groups'
            ]);
        }

        // Add Item Groups permissions to staff-request role
        $staffRequestRole = Role::where('name', 'staff-request')->first();
        if ($staffRequestRole) {
            $staffRequestRole->givePermissionTo([
                'view_item_groups',
                'create_item_groups', 
                'edit_item_groups',
                'delete_item_groups'
            ]);
        }

        // Stock Outs
        Permission::firstOrCreate(['name' => 'view_stock_outs']);
        Permission::firstOrCreate(['name' => 'create_stock_outs']);
        Permission::firstOrCreate(['name' => 'edit_stock_outs']);
        Permission::firstOrCreate(['name' => 'delete_stock_outs']);

        // Add Stock Outs permissions to super-admin role
        $role = Role::where('name', 'super-admin')->first();
        if ($role) {
            $role->givePermissionTo([
                'view_stock_outs',
                'create_stock_outs',
                'edit_stock_outs',
                'delete_stock_outs'
            ]);
        }

        // Add Stock Outs permissions to staff-request role
        $staffRequestRole = Role::where('name', 'staff-request')->first();
        if ($staffRequestRole) {
            $staffRequestRole->givePermissionTo([
                'view_stock_outs',
                'create_stock_outs',
                'edit_stock_outs',
                'delete_stock_outs'
            ]);
        }
    }
} 