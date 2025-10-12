<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class InventoryPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create inventory permissions
        $permissions = [
            'view_inventory',
            'create_inventory',
            'edit_inventory',
            'delete_inventory'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        // All roles can have create_inventory permission, but button only shows for HO location users
        $allRoles = ['super-admin', 'admin', 'manager', 'supervisor', 'ho', 'site'];

        // Give all permissions to all roles (location check is done in view)
        foreach ($allRoles as $roleName) {
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                $role->givePermissionTo($permissions);
            }
        }

        $this->command->info('Inventory permissions created and assigned to roles successfully!');
    }
}
