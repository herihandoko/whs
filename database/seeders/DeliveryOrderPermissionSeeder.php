<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DeliveryOrderPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'delivery-order-list',
            'delivery-order-create',
            'delivery-order-edit',
            'delivery-order-delete',
            'delivery-order-submit',
            'delivery-order-acknowledge',
            'delivery-order-approve',
            'delivery-order-process',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to roles
        $roles = Role::all();

        foreach ($roles as $role) {
            if ($role->name === 'super-admin') {
                $role->givePermissionTo($permissions);
            } elseif ($role->name === 'admin') {
                $role->givePermissionTo([
                    'delivery-order-list',
                    'delivery-order-create',
                    'delivery-order-edit',
                    'delivery-order-delete',
                    'delivery-order-submit',
                    'delivery-order-acknowledge',
                    'delivery-order-approve',
                    'delivery-order-process',
                ]);
            } elseif ($role->name === 'manager') {
                $role->givePermissionTo([
                    'delivery-order-list',
                    'delivery-order-create',
                    'delivery-order-edit',
                    'delivery-order-submit',
                    'delivery-order-acknowledge',
                    'delivery-order-approve',
                    'delivery-order-process',
                ]);
            } elseif ($role->name === 'supervisor') {
                $role->givePermissionTo([
                    'delivery-order-list',
                    'delivery-order-create',
                    'delivery-order-edit',
                    'delivery-order-submit',
                    'delivery-order-acknowledge',
                    'delivery-order-process',
                ]);
            } elseif ($role->name === 'staff-request') {
                $role->givePermissionTo([
                    'delivery-order-list',
                    'delivery-order-create',
                    'delivery-order-edit',
                    'delivery-order-submit',
                    'delivery-order-process',
                ]);
            }
        }

        $this->command->info('Delivery Order permissions seeded successfully!');
    }
}
