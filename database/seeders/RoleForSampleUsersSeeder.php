<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleForSampleUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles for sample users
        $roles = [
            'staff-request' => [
                'display_name' => 'Staff Request',
                'description' => 'User yang dapat membuat request/order',
                'permissions' => [
                    'create_work_order',
                    'view_work_order',
                    'edit_work_order',
                    'create_order_list',
                    'view_order_list',
                    'edit_order_list',
                    'create_purchase_order',
                    'view_purchase_order',
                    'edit_purchase_order',
                    'view_sparepart',
                    'view_lokasi',
                    'view_satuan',
                    'view_unit',
                    'view_merek',
                    'view_jenis_barang',
                    'view_posisi_barang',
                    'view_supplier',
                    'view_kelompok',
                    'view_jenis_unit',
                    'view_biaya_tambahan',
                    'view_status_order',
                ]
            ],
            'supervisor' => [
                'display_name' => 'Supervisor',
                'description' => 'User yang dapat mengakui/mengetahui request',
                'permissions' => [
                    'view_work_order',
                    'acknowledge_work_order',
                    'view_order_list',
                    'acknowledge_order_list',
                    'view_purchase_order',
                    'acknowledge_purchase_order',
                    'view_sparepart',
                    'view_lokasi',
                    'view_satuan',
                    'view_unit',
                    'view_merek',
                    'view_jenis_barang',
                    'view_posisi_barang',
                    'view_supplier',
                    'view_kelompok',
                    'view_jenis_unit',
                    'view_biaya_tambahan',
                    'view_status_order',
                    'view_activities',
                ]
            ],
            'manager' => [
                'display_name' => 'Manager',
                'description' => 'User yang dapat menyetujui request',
                'permissions' => [
                    'view_work_order',
                    'approve_work_order',
                    'view_order_list',
                    'approve_order_list',
                    'view_purchase_order',
                    'approve_purchase_order',
                    'view_sparepart',
                    'view_lokasi',
                    'view_satuan',
                    'view_unit',
                    'view_merek',
                    'view_jenis_barang',
                    'view_posisi_barang',
                    'view_supplier',
                    'view_kelompok',
                    'view_jenis_unit',
                    'view_biaya_tambahan',
                    'view_status_order',
                    'view_activities',
                ]
            ]
        ];

        // Create roles and assign permissions
        foreach ($roles as $roleName => $roleData) {
            $role = Role::firstOrCreate(['name' => $roleName]);

            // Assign permissions to role
            foreach ($roleData['permissions'] as $permissionName) {
                $permission = Permission::firstOrCreate(['name' => $permissionName]);
                $role->givePermissionTo($permission);
            }

            $this->command->info("Created role: {$roleData['display_name']} ({$roleName}) with " . count($roleData['permissions']) . " permissions");
        }

        // Assign roles to sample users
        $sampleUsers = User::where('email', 'like', '%@company.com')->get();

        foreach ($sampleUsers as $user) {
            $email = $user->email;
            $role = null;

            if (str_contains($email, 'request.')) {
                $role = Role::where('name', 'staff-request')->first();
            } elseif (str_contains($email, 'acknowledge.')) {
                $role = Role::where('name', 'supervisor')->first();
            } elseif (str_contains($email, 'approve.')) {
                $role = Role::where('name', 'manager')->first();
            }

            if ($role) {
                $user->assignRole($role);
                $this->command->info("Assigned role '{$role->name}' to {$user->name} ({$user->email})");
            }
        }

        $this->command->info('Role assignment completed successfully!');
    }
} 