<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class HOSiteRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Purchase Invoice permissions (if not exists)
        $piPermissions = [
            'view_purchase_invoice',
            'create_purchase_invoice', 
            'edit_purchase_invoice',
            'delete_purchase_invoice',
            'approve_purchase_invoice',
            'submit_purchase_invoice',
            'process_purchase_invoice',
        ];

        foreach ($piPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create HO (Head Office) Role
        $hoRole = Role::firstOrCreate(['name' => 'ho']);
        
        // HO Permissions - All Master Data + PO, DO, GR, Inquiry, PI
        $hoPermissions = [
            // Master Data - All
            'view_lokasi', 'create_lokasi', 'edit_lokasi', 'delete_lokasi',
            'view_satuan', 'create_satuan', 'edit_satuan', 'delete_satuan',
            'view_supplier', 'create_supplier', 'edit_supplier', 'delete_supplier',
            'view_merek', 'create_merek', 'edit_merek', 'delete_merek',
            'view_jenis_barang', 'create_jenis_barang', 'edit_jenis_barang', 'delete_jenis_barang',
            'view_posisi_barang', 'create_posisi_barang', 'edit_posisi_barang', 'delete_posisi_barang',
            'view_unit', 'create_unit', 'edit_unit', 'delete_unit',
            'view_jabatan', 'create_jabatan', 'edit_jabatan', 'delete_jabatan',
            'view_karyawan', 'create_karyawan', 'edit_karyawan', 'delete_karyawan',
            'view_biaya_tambahan', 'create_biaya_tambahan', 'edit_biaya_tambahan', 'delete_biaya_tambahan',
            'view_kelompok', 'create_kelompok', 'edit_kelompok', 'delete_kelompok',
            'view_jenis_unit', 'create_jenis_unit', 'edit_jenis_unit', 'delete_jenis_unit',
            'view_sparepart', 'create_sparepart', 'edit_sparepart', 'delete_sparepart',
            
            // Purchase Order - All
            'purchase-order-list', 'purchase-order-create', 'purchase-order-edit', 'purchase-order-delete',
            'purchase-order-approve', 'purchase-order-submit', 'purchase-order-process', 
            'purchase-order-close', 'purchase-order-cancel',
            
            // Delivery Order - All
            'delivery-order-list', 'delivery-order-create', 'delivery-order-edit', 'delivery-order-delete',
            'delivery-order-submit', 'delivery-order-acknowledge', 'delivery-order-approve', 'delivery-order-process',
            
            // Goods Receipt - All (using existing permissions)
            'goods-receipt-list', 'goods-receipt-create', 'goods-receipt-edit', 'goods-receipt-delete',
            'goods-receipt-submit', 'goods-receipt-acknowledge', 'goods-receipt-approve', 'goods-receipt-process',
            
            // Inquiry - All
            'view_inquiry', 'create_inquiry', 'edit_inquiry', 'delete_inquiry',
            
            // Purchase Invoice - All
            'view_purchase_invoice', 'create_purchase_invoice', 'edit_purchase_invoice', 'delete_purchase_invoice',
            'approve_purchase_invoice', 'submit_purchase_invoice', 'process_purchase_invoice',
            
            // System
            'view_dashboard', 'manage_configs', 'view_activities',
        ];

        $hoRole->syncPermissions($hoPermissions);

        // Create Site (Cabang) Role
        $siteRole = Role::firstOrCreate(['name' => 'site']);
        
        // Site Permissions - WO, OL, DO, GR, Stock Out
        $sitePermissions = [
            // Work Order - All
            'view_work_order', 'create_work_order', 'edit_work_order', 'delete_work_order',
            'submit_work_order', 'acknowledge_work_order', 'approve_work_order', 'close_work_order', 'cancel_work_order',
            
            // Order List - All
            'view_order_list', 'create_order_list', 'edit_order_list', 'delete_order_list',
            'cancel_order_list', 'close_order_list', 'add_po_info_order_list',
            
            // Delivery Order - All
            'delivery-order-list', 'delivery-order-create', 'delivery-order-edit', 'delivery-order-delete',
            'delivery-order-submit', 'delivery-order-acknowledge', 'delivery-order-approve', 'delivery-order-process',
            
            // Goods Receipt - All (using existing permissions)
            'goods-receipt-list', 'goods-receipt-create', 'goods-receipt-edit', 'goods-receipt-delete',
            'goods-receipt-submit', 'goods-receipt-acknowledge', 'goods-receipt-approve', 'goods-receipt-process',
            
            // Stock Out - All
            'view_stock_outs', 'create_stock_outs', 'edit_stock_outs', 'delete_stock_outs',
            
            // Inventory - All
            'view_inventory', 'create_inventory', 'edit_inventory', 'delete_inventory',
            
            // View permissions for reference data
            'view_lokasi', 'view_satuan', 'view_supplier', 'view_merek', 'view_jenis_barang', 
            'view_posisi_barang', 'view_unit', 'view_sparepart', 'view_kelompok', 'view_jenis_unit',
            
            // System
            'view_dashboard', 'view_activities',
        ];

        $siteRole->syncPermissions($sitePermissions);

        $this->command->info('HO and Site roles created successfully!');
        $this->command->info('HO Role: ' . count($hoPermissions) . ' permissions');
        $this->command->info('Site Role: ' . count($sitePermissions) . ' permissions');
    }
} 