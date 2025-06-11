<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'view_roles',
            'create_roles',
            'edit_roles',
            'delete_roles',
            'view_permissions',
            'create_permissions',
            'edit_permissions',
            'delete_permissions',
            'view_products',
            'create_products',
            'edit_products',
            'delete_products',
            'view_categories',
            'create_categories',
            'edit_categories',
            'delete_categories',
            'manage_configs',
            'view_lokasi',
            'create_lokasi',
            'edit_lokasi',
            'delete_lokasi',
            'view_satuan',
            'create_satuan',
            'edit_satuan',
            'delete_satuan',
            'view_unit',
            'create_unit',
            'edit_unit',
            'delete_unit',
        ];

        // Create permissions if they don't exist
        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // Update super-admin role with all permissions
        $superAdminRole = Role::where('name', 'super-admin')->first();
        if ($superAdminRole) {
            $superAdminRole->syncPermissions(Permission::all());
        } else {
            $superAdminRole = Role::create(['name' => 'super-admin']);
            $superAdminRole->givePermissionTo(Permission::all());
        }

        // Update admin role with specific permissions
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->syncPermissions([
                'view_users',
                'view_roles',
                'view_permissions',
                'view_products',
                'create_products',
                'edit_products',
                'delete_products',
                'view_categories',
                'create_categories',
                'edit_categories',
                'delete_categories',
                'manage_configs',
                'view_lokasi',
                'create_lokasi',
                'edit_lokasi',
                'delete_lokasi',
            ]);
        } else {
            $adminRole = Role::create(['name' => 'admin']);
            $adminRole->givePermissionTo([
                'view_users',
                'view_roles',
                'view_permissions',
                'view_products',
                'create_products',
                'edit_products',
                'delete_products',
                'view_categories',
                'create_categories',
                'edit_categories',
                'delete_categories',
                'manage_configs',
                'view_lokasi',
                'create_lokasi',
                'edit_lokasi',
                'delete_lokasi',
            ]);
        }

        // Update staff role with specific permissions
        $staffRole = Role::where('name', 'staff')->first();
        if ($staffRole) {
            $staffRole->syncPermissions([
                'view_products',
                'view_categories',
            ]);
        } else {
            $staffRole = Role::create(['name' => 'staff']);
            $staffRole->givePermissionTo([
                'view_products',
                'view_categories',
            ]);
        }
    }
}
