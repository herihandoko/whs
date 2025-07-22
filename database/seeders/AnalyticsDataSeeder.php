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
use Carbon\Carbon;

class AnalyticsDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing data
        $locations = MasterDataLokasi::all();
        $suppliers = MasterSupplier::all();
        $spareparts = Sparepart::all();
        $satuans = MasterSatuan::all();
        $users = User::all();

        if ($locations->count() < 2 || $suppliers->isEmpty() || $spareparts->isEmpty() || $satuans->isEmpty() || $users->isEmpty()) {
            $this->command->error('Data tidak lengkap. Pastikan ada minimal 2 lokasi, supplier, sparepart, satuan, dan user.');
            return;
        }

        $this->command->info('Membuat data analytics yang bervariasi...');

        // Create multiple cross-location transfers with different statuses
        $statuses = ['draft', 'submitted', 'approved', 'in_transit', 'delivered', 'received'];
        $priorities = ['low', 'normal', 'high', 'urgent'];
        
        for ($i = 1; $i <= 20; $i++) {
            $sendingLocation = $locations->random();
            $receivingLocation = $locations->where('id', '!=', $sendingLocation->id)->random();
            $supplier = $suppliers->random();
            $sparepart = $spareparts->random();
            $satuan = $satuans->random();
            $user = $users->random();
            $status = $statuses[array_rand($statuses)];
            $priority = $priorities[array_rand($priorities)];
            
            // Random date within last 6 months
            $randomDate = Carbon::now()->subDays(rand(1, 180));
            
            // Create PO
            $po = PurchaseOrder::create([
                'nomor_po' => 'PO-ANALYTICS-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'supplier_id' => $supplier->id,
                'supplier_name' => $supplier->nama_supplier,
                'supplier_address' => $supplier->alamat,
                'supplier_phone' => $supplier->telepon,
                'supplier_email' => $supplier->email,
                'tanggal_po' => $randomDate,
                'tanggal_dibutuhkan' => $randomDate->copy()->addDays(rand(7, 30)),
                'status' => 'approved',
                'priority' => $priority,
                'keterangan' => 'PO untuk analytics testing',
                'remarks' => 'PO dari ' . $sendingLocation->lokasi_nama . ' ke ' . $receivingLocation->lokasi_nama,
                'total_amount' => rand(500000, 5000000),
                'currency' => 'IDR',
                'lokasi_id' => $sendingLocation->id,
                'created_by' => $user->id,
                'approved_by' => $user->id,
                'approved_at' => $randomDate,
                'created_at' => $randomDate,
                'updated_at' => $randomDate,
            ]);

            // Create PO Detail
            $qty = rand(5, 50);
            $unitPrice = rand(50000, 500000);
            DB::table('purchase_order_details')->insert([
                'purchase_order_id' => $po->id,
                'sparepart_id' => $sparepart->id,
                'nomor_part' => $sparepart->nomor_part,
                'nama_part' => $sparepart->nama_part,
                'nama_merek' => $sparepart->brand ? $sparepart->brand->nama_brand : 'Unknown',
                'nama_satuan' => $satuan->nama_satuan,
                'qty_requested' => $qty,
                'qty_ordered' => $qty,
                'unit_price' => $unitPrice,
                'total_price' => $qty * $unitPrice,
                'created_at' => $randomDate,
                'updated_at' => $randomDate,
            ]);

            // Create DO
            $do = DeliveryOrder::create([
                'nomor_do' => 'DO-ANALYTICS-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'purchase_order_id' => $po->id,
                'supplier_id' => $supplier->id,
                'supplier_name' => $supplier->nama_supplier,
                'supplier_address' => $supplier->alamat,
                'supplier_phone' => $supplier->telepon,
                'supplier_email' => $supplier->email,
                'tanggal_do' => $randomDate->copy()->addDays(rand(1, 5)),
                'tanggal_estimasi_tiba' => $randomDate->copy()->addDays(rand(7, 15)),
                'status' => $status,
                'priority' => $priority,
                'keterangan' => 'DO untuk analytics testing',
                'remarks' => 'DO dari ' . $sendingLocation->lokasi_nama . ' ke ' . $receivingLocation->lokasi_nama,
                'total_amount' => $po->total_amount,
                'currency' => 'IDR',
                'lokasi_id' => $receivingLocation->id,
                'sending_lokasi_id' => $sendingLocation->id,
                'receiving_lokasi_id' => $receivingLocation->id,
                'created_by' => $user->id,
                'created_at' => $randomDate->copy()->addDays(rand(1, 5)),
                'updated_at' => $randomDate->copy()->addDays(rand(1, 5)),
            ]);

            // Set workflow dates based on status
            if (in_array($status, ['submitted', 'approved', 'in_transit', 'delivered', 'received'])) {
                $do->update([
                    'approved_by' => $user->id,
                    'approved_at' => $randomDate->copy()->addDays(rand(1, 3)),
                ]);
            }
            
            if (in_array($status, ['in_transit', 'delivered', 'received'])) {
                $do->update([
                    'acknowledged_by' => $user->id,
                    'acknowledged_at' => $randomDate->copy()->addDays(rand(3, 7)),
                ]);
            }
            
            if (in_array($status, ['delivered', 'received'])) {
                $do->update([
                    'delivered_by' => $user->id,
                    'delivered_at' => $randomDate->copy()->addDays(rand(7, 12)),
                ]);
            }
            
            if ($status === 'received') {
                $do->update([
                    'received_by' => $user->id,
                    'received_at' => $randomDate->copy()->addDays(rand(12, 15)),
                ]);
            }

            // Create DO Detail
            $poDetailId = DB::table('purchase_order_details')->where('purchase_order_id', $po->id)->first()->id;
            DB::table('delivery_order_details')->insert([
                'delivery_order_id' => $do->id,
                'purchase_order_detail_id' => $poDetailId,
                'sparepart_id' => $sparepart->id,
                'satuan_id' => $satuan->id,
                'nomor_part' => $sparepart->nomor_part,
                'nama_part' => $sparepart->nama_part,
                'nama_merek' => $sparepart->brand ? $sparepart->brand->nama_brand : 'Unknown',
                'qty_ordered' => $qty,
                'qty_delivered' => $qty,
                'qty_received' => $qty,
                'unit_price' => $unitPrice,
                'total_price' => $qty * $unitPrice,
                'created_at' => $randomDate->copy()->addDays(rand(1, 5)),
                'updated_at' => $randomDate->copy()->addDays(rand(1, 5)),
            ]);

            // Create GR if DO is delivered or received
            if (in_array($status, ['delivered', 'received'])) {
                $gr = GoodsReceipt::create([
                    'nomor_gr' => 'GR-ANALYTICS-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'delivery_order_id' => $do->id,
                    'purchase_order_id' => $po->id,
                    'supplier_id' => $supplier->id,
                    'supplier_name' => $supplier->nama_supplier,
                    'supplier_address' => $supplier->alamat,
                    'supplier_phone' => $supplier->telepon,
                    'supplier_email' => $supplier->email,
                    'tanggal_gr' => $randomDate->copy()->addDays(rand(12, 15)),
                    'tanggal_penerimaan' => $randomDate->copy()->addDays(rand(12, 15)),
                    'status' => $status === 'received' ? 'received' : 'draft',
                    'priority' => $priority,
                    'keterangan' => 'GR untuk analytics testing',
                    'remarks' => 'GR diterima di ' . $receivingLocation->lokasi_nama,
                    'total_amount' => $po->total_amount,
                    'currency' => 'IDR',
                    'lokasi_id' => $receivingLocation->id,
                    'sending_lokasi_id' => $sendingLocation->id,
                    'receiving_lokasi_id' => $receivingLocation->id,
                    'created_by' => $user->id,
                    'created_at' => $randomDate->copy()->addDays(rand(12, 15)),
                    'updated_at' => $randomDate->copy()->addDays(rand(12, 15)),
                ]);

                if ($status === 'received') {
                    $gr->update([
                        'received_by' => $user->id,
                        'received_at' => $randomDate->copy()->addDays(rand(12, 15)),
                    ]);
                }

                // Create GR Detail
                $doDetailId = DB::table('delivery_order_details')->where('delivery_order_id', $do->id)->first()->id;
                DB::table('goods_receipt_details')->insert([
                    'goods_receipt_id' => $gr->id,
                    'delivery_order_detail_id' => $doDetailId,
                    'purchase_order_detail_id' => $poDetailId,
                    'sparepart_id' => $sparepart->id,
                    'satuan_id' => $satuan->id,
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'nama_merek' => $sparepart->brand ? $sparepart->brand->nama_brand : 'Unknown',
                    'qty_ordered' => $qty,
                    'qty_delivered' => $qty,
                    'qty_received' => $qty,
                    'qty_inspected' => $qty,
                    'qty_accepted' => $qty,
                    'qty_rejected' => 0,
                    'unit_price' => $unitPrice,
                    'total_price' => $qty * $unitPrice,
                    'inspection_status' => 'passed',
                    'created_at' => $randomDate->copy()->addDays(rand(12, 15)),
                    'updated_at' => $randomDate->copy()->addDays(rand(12, 15)),
                ]);
            }

            $this->command->info("✅ Data analytics #{$i} berhasil dibuat: {$sendingLocation->lokasi_nama} → {$receivingLocation->lokasi_nama} (Status: {$status})");
        }

        $this->command->info('🎉 Data analytics berhasil dibuat!');
        $this->command->info('Total: 20 cross-location transfers dengan berbagai status dan lokasi');
    }
}
