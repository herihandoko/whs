<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // Jenis Unit
        Permission::firstOrCreate(['name' => 'view_jenis_unit']);
        Permission::firstOrCreate(['name' => 'create_jenis_unit']);
        Permission::firstOrCreate(['name' => 'edit_jenis_unit']);
        Permission::firstOrCreate(['name' => 'delete_jenis_unit']);

        // Permission untuk menu Activities
        $permission = Permission::firstOrCreate(['name' => 'view_activities']);
        $role = Role::where('name', 'super-admin')->first();
        if ($role) {
            $role->givePermissionTo($permission);
        }
    }
} 