<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $permissions = [
            'view_kelompok',
            'create_kelompok',
            'edit_kelompok',
            'delete_kelompok'
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->insert([
                'name' => $permission,
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Give permissions to super-admin role
        $role = DB::table('roles')->where('name', 'super-admin')->first();
        if ($role) {
            foreach ($permissions as $permission) {
                DB::table('role_has_permissions')->insert([
                    'permission_id' => DB::table('permissions')->where('name', $permission)->first()->id,
                    'role_id' => $role->id
                ]);
            }
        }
    }

    public function down(): void
    {
        $permissions = [
            'view_kelompok',
            'create_kelompok',
            'edit_kelompok',
            'delete_kelompok'
        ];

        DB::table('permissions')->whereIn('name', $permissions)->delete();
    }
}; 