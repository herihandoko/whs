<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view_dashboard',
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
            'view_settings',
            'edit_settings',
            'view_satuan',
            'create_satuan',
            'edit_satuan',
            'delete_satuan',
            'view_supplier',
            'create_supplier',
            'edit_supplier',
            'delete_supplier',
            'view_posisi_barang',
            'create_posisi_barang',
            'edit_posisi_barang',
            'delete_posisi_barang',
            'view_status_order',
            'create_status_order',
            'edit_status_order',
            'delete_status_order',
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
                'view_dashboard',
                'view_users',
                'create_users',
                'edit_users',
                'delete_users',
                'view_roles',
                'create_roles',
                'edit_roles',
                'delete_roles',
                'view_permissions',
                'view_settings',
                'edit_settings',
                'view_satuan',
                'create_satuan',
                'edit_satuan',
                'delete_satuan',
                'view_supplier',
                'create_supplier',
                'edit_supplier',
                'delete_supplier',
                'view_posisi_barang',
                'create_posisi_barang',
                'edit_posisi_barang',
                'delete_posisi_barang',
                'view_status_order',
                'create_status_order',
                'edit_status_order',
                'delete_status_order',
            ]);
        } else {
            $adminRole = Role::create(['name' => 'admin']);
            $adminRole->givePermissionTo([
                'view_dashboard',
                'view_users',
                'create_users',
                'edit_users',
                'delete_users',
                'view_roles',
                'create_roles',
                'edit_roles',
                'delete_roles',
                'view_permissions',
                'view_settings',
                'edit_settings',
                'view_satuan',
                'create_satuan',
                'edit_satuan',
                'delete_satuan',
                'view_supplier',
                'create_supplier',
                'edit_supplier',
                'delete_supplier',
                'view_posisi_barang',
                'create_posisi_barang',
                'edit_posisi_barang',
                'delete_posisi_barang',
                'view_status_order',
                'create_status_order',
                'edit_status_order',
                'delete_status_order',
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

        // Create user role with specific permissions
        $userRole = Role::where('name', 'user')->first();
        if ($userRole) {
            $userRole->syncPermissions([
                'view_dashboard',
                'view_satuan',
                'view_supplier',
                'view_posisi_barang',
                'view_status_order',
            ]);
        } else {
            $userRole = Role::create(['name' => 'user']);
            $userRole->givePermissionTo([
                'view_dashboard',
                'view_satuan',
                'view_supplier',
                'view_posisi_barang',
                'view_status_order',
            ]);
        }
    }
}
