<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddSubmitOrderListPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create submit_order_list permission
        $permission = Permission::firstOrCreate(['name' => 'submit_order_list']);

        // Assign permission to roles that have order_list permissions
        $roles = Role::whereHas('permissions', function($query) {
            $query->where('name', 'like', '%order_list%');
        })->get();

        foreach ($roles as $role) {
            $role->givePermissionTo($permission);
        }

        $this->command->info('Submit Order List permission added successfully!');
    }
} 