<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanOperationalData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data:clean-operational {--force : Force clean without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean all operational data (WO, OL, PO, Inquiry) for testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force')) {
            if (!$this->confirm('⚠️  PERINGATAN: Ini akan menghapus SEMUA data operasional (WO, OL, PO, Inquiry, Stock Opname, GR, GI) dan mereset stock management. Lanjutkan?')) {
                $this->info('❌ Operasi dibatalkan.');
                return;
            }

            if (!$this->confirm('🔒 Anda yakin ingin menghapus data ini? Tindakan ini TIDAK DAPAT DIBATALKAN!')) {
                $this->info('❌ Operasi dibatalkan.');
                return;
            }
        }

        $this->info('🧹 Membersihkan data operasional...');

        try {
            // Disable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            // Clean Purchase Order related data
            $this->info('🗑️ Membersihkan data Purchase Order...');
            DB::table('purchase_order_details')->truncate();
            DB::table('purchase_order_biaya_tambahan')->truncate();
            DB::table('purchase_order_order_list')->truncate();
            DB::table('purchase_orders')->truncate();

            // Clean Order List related data
            $this->info('🗑️ Membersihkan data Order List...');
            DB::table('order_list_detail')->truncate();
            DB::table('order_list_po')->truncate();
            DB::table('order_list_work_order')->truncate();
            DB::table('order_list')->truncate();

            // Clean Work Order (Permohonan Barang) related data
            $this->info('🗑️ Membersihkan data Work Order...');
            DB::table('permohonan_barang_detail')->truncate();
            DB::table('permohonan_barang')->truncate();

            // Clean Inquiry related data
            $this->info('🗑️ Membersihkan data Inquiry...');
            DB::table('inquiry_details')->truncate();
            DB::table('inquiry_supplier_feedbacks')->truncate();
            DB::table('inquiry_suppliers')->truncate();
            DB::table('inquiries')->truncate();

            // Clean Stock Opname related data
            $this->info('🗑️ Membersihkan data Stock Opname...');
            DB::table('stock_opname_details')->truncate();
            DB::table('stock_opnames')->truncate();

            // Clean Goods Receipt (GR) related data
            $this->info('🗑️ Membersihkan data Goods Receipt (GR)...');
            DB::table('goods_receipt_details')->truncate();
            DB::table('goods_receipts')->truncate();

            // Clean Stock Out (Goods Issue) related data
            $this->info('🗑️ Membersihkan data Stock Out (Goods Issue)...');
            DB::table('stock_out_items')->truncate();
            DB::table('stock_outs')->truncate();

            // Clean Delivery Order related data
            $this->info('🗑️ Membersihkan data Delivery Order...');
            DB::table('delivery_order_details')->truncate();
            DB::table('delivery_orders')->truncate();

            // Clean Purchase Invoice related data
            $this->info('🗑️ Membersihkan data Purchase Invoice...');
            DB::table('purchase_invoice_details')->truncate();
            DB::table('purchase_invoices')->truncate();

            // Reset Stock Management quantities
            $this->info('🔄 Mereset quantity di Stock Management...');
            DB::table('inventory')->update([
                'quantity' => 0,
                'min_stock' => 5,
                'max_stock' => 20,
                'updated_at' => now()
            ]);

            // Clean Notifications related to operational data
            $this->info('🗑️ Membersihkan Notifications...');
            DB::table('notifications')->truncate();

            // Clean Activity Log related to operational data
            $this->info('🗑️ Membersihkan Activity Log...');
            DB::table('activity_log')->where('subject_type', 'App\Models\PurchaseOrder')->delete();
            DB::table('activity_log')->where('subject_type', 'App\Models\PurchaseOrderBiayaTambahan')->delete();
            DB::table('activity_log')->where('subject_type', 'App\Models\OrderList')->delete();
            DB::table('activity_log')->where('subject_type', 'App\Models\PermohonanBarang')->delete();
            DB::table('activity_log')->where('subject_type', 'App\Models\Inquiry')->delete();
            DB::table('activity_log')->where('subject_type', 'App\Models\StockOpname')->delete();
            DB::table('activity_log')->where('subject_type', 'App\Models\GoodsReceipt')->delete();
            DB::table('activity_log')->where('subject_type', 'App\Models\StockOut')->delete();
            DB::table('activity_log')->where('subject_type', 'App\Models\DeliveryOrder')->delete();
            DB::table('activity_log')->where('subject_type', 'App\Models\PurchaseInvoice')->delete();

            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            $this->info('✅ Data operasional berhasil dibersihkan!');
            $this->info('');
            $this->info('📋 Data yang dibersihkan:');
            $this->info('   • Purchase Orders dan detailnya');
            $this->info('   • Purchase Order Biaya Tambahan');
            $this->info('   • Order Lists dan detailnya');
            $this->info('   • Work Orders (Permohonan Barang) dan detailnya');
            $this->info('   • Inquiries dan detailnya');
            $this->info('   • Stock Opname dan detailnya');
            $this->info('   • Goods Receipt (GR) dan detailnya');
            $this->info('   • Stock Out (Goods Issue) dan detailnya');
            $this->info('   • Delivery Order dan detailnya');
            $this->info('   • Purchase Invoice dan detailnya');
            $this->info('   • Stock Management quantities (direset ke 0, min_stock=5, max_stock=20)');
            $this->info('   • Notifications (semua notifikasi dihapus)');
            $this->info('   • Activity Log terkait');
            $this->info('');
            $this->info('🚀 Siap untuk testing end-to-end!');

        } catch (\Exception $e) {
            $this->error('❌ Terjadi kesalahan: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
} 