<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class SparepartPermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'view_sparepart',
            'create_sparepart',
            'update_sparepart',
            'delete_sparepart'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
    }
} 