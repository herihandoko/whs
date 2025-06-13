<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // Hapus permission lama jika ada
        DB::table('permissions')->where('name', 'like', '%kelompok%')->delete();

        // Buat permission baru
        $permissions = [
            'view_kelompok',
            'create_kelompok',
            'edit_kelompok',
            'delete_kelompok'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // Berikan permission ke role super-admin
        $role = Role::where('name', 'super-admin')->first();
        if ($role) {
            $role->givePermissionTo($permissions);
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
            'view_kelompok',
            'create_kelompok',
            'edit_kelompok',
            'delete_kelompok'
        ];

        DB::table('permissions')->whereIn('name', $permissions)->delete();
    }
};
