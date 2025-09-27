<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            PermissionSeeder::class,
            RoleAndPermissionSeeder::class,
            MerekPermissionSeeder::class,
            JenisBarangPermissionSeeder::class,
            PosisiBarangPermissionSeeder::class,
            SupplierPermissionSeeder::class,
            SparepartPermissionSeeder::class,
            KaryawanPermissionSeeder::class,
            MasterDataLokasiSeeder::class,
            PermissionGroupSeeder::class,
            SampleUsersSeeder::class,
            RoleForSampleUsersSeeder::class,
            InquiryPermissionSeeder::class,
            ConfigPermissionSeeder::class,
            StockManagementPermissionSeeder::class,
        ]);

        // Create default super admin user
        $user = \App\Models\User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
        ]);

        $user->assignRole('super-admin');
    }
}
