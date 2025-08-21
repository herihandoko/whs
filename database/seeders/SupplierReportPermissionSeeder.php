<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SupplierReportPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'view_rekap_supplier',
            'view_detail_supplier',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to roles
        $roles = Role::whereIn('name', ['super-admin', 'admin', 'manager'])->get();

        foreach ($roles as $role) {
            $role->givePermissionTo($permissions);
        }

        $this->command->info('Supplier report permissions created and assigned successfully!');
    }
}
