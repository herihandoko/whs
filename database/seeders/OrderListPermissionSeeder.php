<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class OrderListPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Order List permissions
        $permissions = [
            'view_order_list',
            'create_order_list',
            'edit_order_list',
            'delete_order_list',
            'cancel_order_list',
            'close_order_list',
            'add_po_info_order_list'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to admin role (if exists)
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo($permissions);
        }

        // Assign permissions to super admin role (if exists)
        $superAdminRole = Role::where('name', 'super admin')->first();
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo($permissions);
        }

        // Assign specific permissions to supervisor role
        $supervisorRole = Role::where('name', 'supervisor')->first();
        if ($supervisorRole) {
            $supervisorRole->givePermissionTo([
                'view_order_list',
                'create_order_list',
                'edit_order_list',
                'cancel_order_list'
            ]);
        }

        // Assign specific permissions to manager role
        $managerRole = Role::where('name', 'manager')->first();
        if ($managerRole) {
            $managerRole->givePermissionTo([
                'view_order_list',
                'create_order_list',
                'edit_order_list',
                'cancel_order_list',
                'close_order_list'
            ]);
        }

        $this->command->info('Order List permissions created successfully!');
    }
} 