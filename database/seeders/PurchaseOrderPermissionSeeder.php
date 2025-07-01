<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PurchaseOrderPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'purchase-order-list',
            'purchase-order-create',
            'purchase-order-edit',
            'purchase-order-delete',
            'purchase-order-approve',
            'purchase-order-submit',
            'purchase-order-process',
            'purchase-order-close',
            'purchase-order-cancel',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to roles
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->givePermissionTo($permissions);
        }

        $managerRole = Role::where('name', 'manager')->first();
        if ($managerRole) {
            $managerRole->givePermissionTo([
                'purchase-order-list',
                'purchase-order-create',
                'purchase-order-edit',
                'purchase-order-approve',
                'purchase-order-submit',
                'purchase-order-process',
                'purchase-order-close',
                'purchase-order-cancel',
            ]);
        }

        $userRole = Role::where('name', 'user')->first();
        if ($userRole) {
            $userRole->givePermissionTo([
                'purchase-order-list',
                'purchase-order-create',
                'purchase-order-submit',
            ]);
        }
    }
} 