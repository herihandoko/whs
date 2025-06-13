<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        $permissions = [
            'view_biaya_tambahan',
            'create_biaya_tambahan',
            'edit_biaya_tambahan',
            'delete_biaya_tambahan'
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

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        $permissions = [
            'view_biaya_tambahan',
            'create_biaya_tambahan',
            'edit_biaya_tambahan',
            'delete_biaya_tambahan'
        ];

        DB::table('permissions')->whereIn('name', $permissions)->delete();
    }
};
