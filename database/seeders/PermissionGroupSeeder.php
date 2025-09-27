<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PermissionGroup;
use App\Models\Permission;

class PermissionGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permission groups
        $groups = [
            [
                'name' => 'dashboard',
                'display_name' => 'Dashboard',
                'description' => 'Dashboard dan laporan utama sistem',
                'icon' => 'home',
                'sort_order' => 1
            ],
            [
                'name' => 'user_management',
                'display_name' => 'Manajemen User',
                'description' => 'Pengelolaan user, role, dan permission',
                'icon' => 'users',
                'sort_order' => 2
            ],
            [
                'name' => 'operations',
                'display_name' => 'Operasi',
                'description' => 'Work Order, Order List, dan Purchase Order',
                'icon' => 'clipboard',
                'sort_order' => 3
            ],
            [
                'name' => 'inventory',
                'display_name' => 'Inventory',
                'description' => 'Pengelolaan inventory dan sparepart',
                'icon' => 'package',
                'sort_order' => 4
            ],
            [
                'name' => 'master_data',
                'display_name' => 'Master Data',
                'description' => 'Data master sistem (lokasi, unit, supplier, dll)',
                'icon' => 'database',
                'sort_order' => 5
            ],
            [
                'name' => 'system',
                'display_name' => 'Sistem',
                'description' => 'Pengaturan sistem dan aktivitas',
                'icon' => 'settings',
                'sort_order' => 6
            ]
        ];

        foreach ($groups as $group) {
            PermissionGroup::firstOrCreate(
                ['name' => $group['name']],
                $group
            );
        }

        // Get all groups
        $dashboardGroup = PermissionGroup::where('name', 'dashboard')->first();
        $userManagementGroup = PermissionGroup::where('name', 'user_management')->first();
        $operationsGroup = PermissionGroup::where('name', 'operations')->first();
        $inventoryGroup = PermissionGroup::where('name', 'inventory')->first();
        $masterDataGroup = PermissionGroup::where('name', 'master_data')->first();
        $systemGroup = PermissionGroup::where('name', 'system')->first();

        // Assign permissions to groups
        $permissionGroups = [
            // Dashboard
            'dashboard' => [
                'view_dashboard'
            ],

            // User Management
            'user_management' => [
                'view_users', 'create_users', 'edit_users', 'delete_users',
                'view_roles', 'create_roles', 'edit_roles', 'delete_roles',
                'view_permissions', 'create_permissions', 'edit_permissions', 'delete_permissions',
                'view_karyawan', 'create_karyawan', 'edit_karyawan', 'delete_karyawan'
            ],

            // Operations
            'operations' => [
                'view_work_order', 'create_work_order', 'edit_work_order', 'delete_work_order',
                'acknowledge_work_order', 'approve_work_order',
                'view_order_list', 'create_order_list', 'edit_order_list', 'delete_order_list',
                'submit_order_list', 'cancel_order_list', 'close_order_list', 'add_po_info_order_list',
                'acknowledge_order_list', 'approve_order_list',
                'view_purchase_order', 'create_purchase_order', 'edit_purchase_order',
                'acknowledge_purchase_order', 'approve_purchase_order',
                'purchase-order-list', 'purchase-order-create', 'purchase-order-edit', 'purchase-order-delete',
                'purchase-order-approve', 'purchase-order-submit', 'purchase-order-process', 'purchase-order-close', 'purchase-order-cancel'
            ],

            // Inventory
            'inventory' => [
                'view_inventory', 'create_inventory', 'edit_inventory', 'delete_inventory',
                'view_sparepart', 'create_sparepart', 'edit_sparepart', 'delete_sparepart',
                'view_stock_outs', 'create_stock_outs', 'edit_stock_outs', 'delete_stock_outs',
                'view_stock_management', 'create_stock_management', 'edit_stock_management', 'delete_stock_management'
            ],

            // Master Data
            'master_data' => [
                'view_lokasi', 'create_lokasi', 'edit_lokasi', 'delete_lokasi',
                'view_satuan', 'create_satuan', 'edit_satuan', 'delete_satuan',
                'view_unit', 'create_unit', 'edit_unit', 'delete_unit',
                'view_merek', 'create_merek', 'edit_merek', 'delete_merek',
                'view_jenis_barang', 'create_jenis_barang', 'edit_jenis_barang', 'delete_jenis_barang',
                'view_posisi_barang', 'create_posisi_barang', 'edit_posisi_barang', 'delete_posisi_barang',
                'view_supplier', 'create_supplier', 'edit_supplier', 'delete_supplier',
                'view_status_order', 'create_status_order', 'edit_status_order', 'delete_status_order',
                'view_jenis_unit', 'create_jenis_unit', 'edit_jenis_unit', 'delete_jenis_unit',
                'view_biaya_tambahan', 'create_biaya_tambahan', 'edit_biaya_tambahan', 'delete_biaya_tambahan',
                'view_kelompok', 'create_kelompok', 'edit_kelompok', 'delete_kelompok'
            ],

            // System
            'system' => [
                'view_settings', 'edit_settings', 'manage_configs',
                'view_activities'
            ]
        ];

        // Update permissions with group_id
        foreach ($permissionGroups as $groupName => $permissions) {
            $group = PermissionGroup::where('name', $groupName)->first();
            if ($group) {
                Permission::whereIn('name', $permissions)->update(['group_id' => $group->id]);
            }
        }

        // Handle legacy permissions that don't fit into groups
        $legacyPermissions = [
            'view_products', 'create_products', 'edit_products', 'delete_products',
            'view_categories', 'create_categories', 'edit_categories', 'delete_categories'
        ];

        // Create a legacy group for old permissions
        $legacyGroup = PermissionGroup::firstOrCreate(
            ['name' => 'legacy'],
            [
                'display_name' => 'Legacy',
                'description' => 'Permission lama yang belum dikelompokkan',
                'icon' => 'archive',
                'sort_order' => 99
            ]
        );

        Permission::whereIn('name', $legacyPermissions)->update(['group_id' => $legacyGroup->id]);

        $this->command->info('Permission groups created and permissions assigned successfully!');
    }
}
