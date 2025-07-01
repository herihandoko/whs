<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class WorkflowPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Work Order workflow permissions
        $permissions = [
            'view_work_order',
            'create_work_order',
            'edit_work_order',
            'delete_work_order',
            'submit_work_order',
            'acknowledge_work_order',
            'approve_work_order',
            'close_work_order',
            'cancel_work_order'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles if they don't exist
        $roles = [
            'supervisor' => [
                'view_work_order',
                'create_work_order',
                'edit_work_order',
                'submit_work_order',
                'acknowledge_work_order'
            ],
            'manager' => [
                'view_work_order',
                'create_work_order',
                'edit_work_order',
                'submit_work_order',
                'acknowledge_work_order',
                'approve_work_order',
                'close_work_order',
                'cancel_work_order'
            ],
            'admin' => [
                'view_work_order',
                'create_work_order',
                'edit_work_order',
                'delete_work_order',
                'submit_work_order',
                'acknowledge_work_order',
                'approve_work_order',
                'close_work_order',
                'cancel_work_order'
            ]
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->givePermissionTo($rolePermissions);
        }

        $this->command->info('Work Order workflow permissions and roles created successfully!');
    }
}
