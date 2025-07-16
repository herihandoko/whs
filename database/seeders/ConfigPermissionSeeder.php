<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ConfigPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create config management permission
        $permission = Permission::firstOrCreate(['name' => 'manage_configs']);

        // Assign permission to admin roles
        $roles = ['super-admin', 'admin'];
        
        foreach ($roles as $roleName) {
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                $role->givePermissionTo($permission);
            }
        }

        $this->command->info('Config permissions created and assigned to roles successfully!');
    }
} 