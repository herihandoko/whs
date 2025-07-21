<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CleanOperationalDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🧹 Membersihkan data operasional...');

        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Clean Purchase Order related data
        $this->command->info('🗑️ Membersihkan data Purchase Order...');
        DB::table('purchase_order_details')->truncate();
        DB::table('purchase_order_order_list')->truncate();
        DB::table('purchase_orders')->truncate();

        // Clean Order List related data
        $this->command->info('🗑️ Membersihkan data Order List...');
        DB::table('order_list_detail')->truncate();
        DB::table('order_list_po')->truncate();
        DB::table('order_list_work_order')->truncate();
        DB::table('order_list')->truncate();

        // Clean Work Order (Permohonan Barang) related data
        $this->command->info('🗑️ Membersihkan data Work Order...');
        DB::table('permohonan_barang_detail')->truncate();
        DB::table('permohonan_barang')->truncate();

        // Clean Inquiry related data
        $this->command->info('🗑️ Membersihkan data Inquiry...');
        DB::table('inquiry_details')->truncate();
        DB::table('inquiry_supplier_feedbacks')->truncate();
        DB::table('inquiry_suppliers')->truncate();
        DB::table('inquiries')->truncate();

        // Clean Activity Log related to operational data
        $this->command->info('🗑️ Membersihkan Activity Log...');
        DB::table('activity_log')->where('subject_type', 'App\Models\PurchaseOrder')->delete();
        DB::table('activity_log')->where('subject_type', 'App\Models\OrderList')->delete();
        DB::table('activity_log')->where('subject_type', 'App\Models\PermohonanBarang')->delete();
        DB::table('activity_log')->where('subject_type', 'App\Models\Inquiry')->delete();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('✅ Data operasional berhasil dibersihkan!');
        $this->command->info('');
        $this->command->info('📋 Data yang dibersihkan:');
        $this->command->info('   • Purchase Orders dan detailnya');
        $this->command->info('   • Order Lists dan detailnya');
        $this->command->info('   • Work Orders (Permohonan Barang) dan detailnya');
        $this->command->info('   • Inquiries dan detailnya');
        $this->command->info('   • Activity Log terkait');
        $this->command->info('');
        $this->command->info('🚀 Siap untuk testing end-to-end!');
    }
} 