<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class GoodsReceiptPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'goods-receipt-list',
            'goods-receipt-create',
            'goods-receipt-edit',
            'goods-receipt-delete',
            'goods-receipt-submit',
            'goods-receipt-acknowledge',
            'goods-receipt-approve',
            'goods-receipt-process',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to roles
        $roles = [
            'admin' => [
                'goods-receipt-list',
                'goods-receipt-create',
                'goods-receipt-edit',
                'goods-receipt-delete',
                'goods-receipt-submit',
                'goods-receipt-acknowledge',
                'goods-receipt-approve',
                'goods-receipt-process',
            ],
            'manager' => [
                'goods-receipt-list',
                'goods-receipt-create',
                'goods-receipt-edit',
                'goods-receipt-submit',
                'goods-receipt-acknowledge',
                'goods-receipt-approve',
                'goods-receipt-process',
            ],
            'supervisor' => [
                'goods-receipt-list',
                'goods-receipt-create',
                'goods-receipt-edit',
                'goods-receipt-submit',
                'goods-receipt-acknowledge',
                'goods-receipt-process',
            ],
            'operator' => [
                'goods-receipt-list',
                'goods-receipt-create',
                'goods-receipt-submit',
                'goods-receipt-process',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                foreach ($rolePermissions as $permission) {
                    $role->givePermissionTo($permission);
                }
            }
        }

        $this->command->info('Goods Receipt permissions seeded successfully!');
    }
} 