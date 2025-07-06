<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use Spatie\Permission\Models\Role;

class BrandPermissionSeeder extends Seeder
{
    public function run()
    {
        // Brand permissions
        Permission::firstOrCreate(['name' => 'view_brand']);
        Permission::firstOrCreate(['name' => 'create_brand']);
        Permission::firstOrCreate(['name' => 'edit_brand']);
        Permission::firstOrCreate(['name' => 'delete_brand']);

        // Assign permissions to super-admin role
        $role = Role::where('name', 'super-admin')->first();
        if ($role) {
            $role->givePermissionTo([
                'view_brand',
                'create_brand',
                'edit_brand',
                'delete_brand'
            ]);
        }
    }
} 