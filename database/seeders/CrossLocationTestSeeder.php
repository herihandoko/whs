<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterDataLokasi;
use App\Models\PurchaseOrder;
use App\Models\DeliveryOrder;
use App\Models\GoodsReceipt;
use App\Models\MasterSupplier;
use App\Models\Sparepart;
use App\Models\MasterSatuan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CrossLocationTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing locations
        $lokasiPusat = MasterDataLokasi::where('lokasi_nama', 'like', '%JAKARTA%')->first();
        $lokasiCabang = MasterDataLokasi::where('lokasi_nama', 'like', '%SURABAYA%')->first();
        
        if (!$lokasiPusat || !$lokasiCabang) {
            $this->command->error('Lokasi Pusat atau Cabang tidak ditemukan. Pastikan data lokasi sudah ada.');
            return;
        }

        // Get existing supplier
        $supplier = MasterSupplier::first();
        if (!$supplier) {
            $this->command->error('Supplier tidak ditemukan. Pastikan data supplier sudah ada.');
            return;
        }

        // Get existing sparepart
        $sparepart = Sparepart::first();
        if (!$sparepart) {
            $this->command->error('Sparepart tidak ditemukan. Pastikan data sparepart sudah ada.');
            return;
        }

        // Get existing satuan
        $satuan = MasterSatuan::first();
        if (!$satuan) {
            $this->command->error('Satuan tidak ditemukan. Pastikan data satuan sudah ada.');
            return;
        }

        // Get existing user
        $user = User::first();
        if (!$user) {
            $this->command->error('User tidak ditemukan. Pastikan data user sudah ada.');
            return;
        }

        $this->command->info('Membuat data testing untuk Cross-Location Flow...');

        // Create PO at Site Pusat
        $po = PurchaseOrder::create([
            'nomor_po' => 'PO-CROSS-' . date('YmdHis'),
            'supplier_id' => $supplier->id,
            'supplier_name' => $supplier->nama_supplier,
            'supplier_address' => $supplier->alamat,
            'supplier_phone' => $supplier->telepon,
            'supplier_email' => $supplier->email,
            'tanggal_po' => now(),
            'tanggal_dibutuhkan' => now()->addDays(7),
            'status' => 'approved',
            'priority' => 'normal',
            'keterangan' => 'PO untuk testing cross-location',
            'remarks' => 'PO dibuat di Site Pusat, akan diterima di Site Cabang',
            'total_amount' => 1000000,
            'currency' => 'IDR',
            'lokasi_id' => $lokasiPusat->id,
            'created_by' => $user->id,
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        // Create PO Detail
        DB::table('purchase_order_details')->insert([
            'purchase_order_id' => $po->id,
            'sparepart_id' => $sparepart->id,
            'nomor_part' => $sparepart->nomor_part,
            'nama_part' => $sparepart->nama_part,
            'nama_merek' => $sparepart->brand ? $sparepart->brand->nama_brand : 'Unknown',
            'nama_satuan' => $satuan->nama_satuan,
            'qty_requested' => 10,
            'qty_ordered' => 10,
            'unit_price' => 100000,
            'total_price' => 1000000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("✅ PO {$po->nomor_po} berhasil dibuat di {$lokasiPusat->lokasi_nama}");

        // Create DO from Site Pusat to Site Cabang
        $do = DeliveryOrder::create([
            'nomor_do' => 'DO-CROSS-' . date('YmdHis'),
            'purchase_order_id' => $po->id,
            'supplier_id' => $supplier->id,
            'supplier_name' => $supplier->nama_supplier,
            'supplier_address' => $supplier->alamat,
            'supplier_phone' => $supplier->telepon,
            'supplier_email' => $supplier->email,
            'tanggal_do' => now(),
            'tanggal_estimasi_tiba' => now()->addDays(3),
            'status' => 'delivered',
            'priority' => 'normal',
            'keterangan' => 'DO untuk testing cross-location',
            'remarks' => 'DO dari Site Pusat ke Site Cabang',
            'total_amount' => 1000000,
            'currency' => 'IDR',
            'lokasi_id' => $lokasiCabang->id, // Created by user at Cabang
            'sending_lokasi_id' => $lokasiPusat->id, // PO location
            'receiving_lokasi_id' => $lokasiCabang->id, // DO receiving location
            'created_by' => $user->id,
            'delivered_by' => $user->id,
            'delivered_at' => now(),
        ]);

        // Get PO Detail ID
        $poDetailId = DB::table('purchase_order_details')->where('purchase_order_id', $po->id)->first()->id;
        
        // Create DO Detail
        DB::table('delivery_order_details')->insert([
            'delivery_order_id' => $do->id,
            'purchase_order_detail_id' => $poDetailId,
            'sparepart_id' => $sparepart->id,
            'satuan_id' => $satuan->id,
            'nomor_part' => $sparepart->nomor_part,
            'nama_part' => $sparepart->nama_part,
            'nama_merek' => $sparepart->brand ? $sparepart->brand->nama_brand : 'Unknown',
            'qty_ordered' => 10,
            'qty_delivered' => 10,
            'qty_received' => 10,
            'unit_price' => 100000,
            'total_price' => 1000000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("✅ DO {$do->nomor_do} berhasil dibuat dari {$lokasiPusat->lokasi_nama} ke {$lokasiCabang->lokasi_nama}");

        // Create GR at Site Cabang
        $gr = GoodsReceipt::create([
            'nomor_gr' => 'GR-CROSS-' . date('YmdHis'),
            'delivery_order_id' => $do->id,
            'purchase_order_id' => $po->id,
            'supplier_id' => $supplier->id,
            'supplier_name' => $supplier->nama_supplier,
            'supplier_address' => $supplier->alamat,
            'supplier_phone' => $supplier->telepon,
            'supplier_email' => $supplier->email,
            'tanggal_gr' => now(),
            'tanggal_penerimaan' => now(),
            'status' => 'received',
            'priority' => 'normal',
            'keterangan' => 'GR untuk testing cross-location',
            'remarks' => 'GR diterima di Site Cabang',
            'total_amount' => 1000000,
            'currency' => 'IDR',
            'lokasi_id' => $lokasiCabang->id,
            'sending_lokasi_id' => $lokasiPusat->id,
            'receiving_lokasi_id' => $lokasiCabang->id,
            'created_by' => $user->id,
            'received_by' => $user->id,
            'received_at' => now(),
        ]);

        // Get DO Detail ID
        $doDetailId = DB::table('delivery_order_details')->where('delivery_order_id', $do->id)->first()->id;
        
        // Create GR Detail
        DB::table('goods_receipt_details')->insert([
            'goods_receipt_id' => $gr->id,
            'delivery_order_detail_id' => $doDetailId,
            'purchase_order_detail_id' => $poDetailId,
            'sparepart_id' => $sparepart->id,
            'satuan_id' => $satuan->id,
            'nomor_part' => $sparepart->nomor_part,
            'nama_part' => $sparepart->nama_part,
            'nama_merek' => $sparepart->brand ? $sparepart->brand->nama_brand : 'Unknown',
            'qty_ordered' => 10,
            'qty_delivered' => 10,
            'qty_received' => 10,
            'qty_inspected' => 10,
            'qty_accepted' => 10,
            'qty_rejected' => 0,
            'unit_price' => 100000,
            'total_price' => 1000000,
            'inspection_status' => 'passed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("✅ GR {$gr->nomor_gr} berhasil dibuat di {$lokasiCabang->lokasi_nama}");

        $this->command->info('🎉 Cross-Location Flow testing data berhasil dibuat!');
        $this->command->info("Flow: PO ({$lokasiPusat->lokasi_nama}) → DO → GR ({$lokasiCabang->lokasi_nama})");
    }
}
