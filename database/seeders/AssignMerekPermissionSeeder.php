<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AssignMerekPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Get superadmin role
        $superadmin = Role::where('name', 'super-admin')->first();
        
        if (!$superadmin) {
            $this->command->error('Role super-admin not found!');
            return;
        }

        // Get all merek permissions
        $permissions = [
            'view_merek',
            'create_merek',
            'edit_merek',
            'delete_merek'
        ];

        // Assign permissions to superadmin
        foreach ($permissions as $permission) {
            $perm = Permission::where('name', $permission)->first();
            if ($perm) {
                $superadmin->givePermissionTo($perm);
            }
        }

        $this->command->info('Merek permissions assigned to super-admin role successfully!');
    }
}
