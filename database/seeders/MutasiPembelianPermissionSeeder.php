<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class MutasiPembelianPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'view_mutasi_pembelian',
            'export_mutasi_pembelian',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        $roles = [
            'super-admin' => ['view_mutasi_pembelian', 'export_mutasi_pembelian'],
            'admin' => ['view_mutasi_pembelian', 'export_mutasi_pembelian'],
            'manager' => ['view_mutasi_pembelian', 'export_mutasi_pembelian'],
            'supervisor' => ['view_mutasi_pembelian'],
            'site' => ['view_mutasi_pembelian'],
            'staff-request' => ['view_mutasi_pembelian'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                foreach ($rolePermissions as $permission) {
                    $role->givePermissionTo($permission);
                }
            }
        }

        $this->command->info('Mutasi Pembelian permissions seeded successfully!');
    }
}
