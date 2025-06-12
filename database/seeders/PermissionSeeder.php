<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // Jenis Unit
        Permission::create(['name' => 'view_jenis_unit']);
        Permission::create(['name' => 'create_jenis_unit']);
        Permission::create(['name' => 'edit_jenis_unit']);
        Permission::create(['name' => 'delete_jenis_unit']);
    }
} 