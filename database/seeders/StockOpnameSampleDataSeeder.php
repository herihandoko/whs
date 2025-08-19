<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\Inventory;
use App\Models\MasterDataLokasi;
use App\Models\User;
use Carbon\Carbon;

class StockOpnameSampleDataSeeder extends Seeder
{
    public function run()
    {
        // Get available locations
        $lokasi = MasterDataLokasi::first();
        if (!$lokasi) {
            $this->command->info('No locations found. Please run location seeder first.');
            return;
        }

        // Get available users
        $users = User::take(3)->get();
        if ($users->isEmpty()) {
            $this->command->info('No users found. Please run user seeder first.');
            return;
        }

        // Get available inventory items
        $inventories = Inventory::with('sparepart')->take(10)->get();
        if ($inventories->isEmpty()) {
            $this->command->info('No inventory items found. Please run inventory seeder first.');
            return;
        }

        // Create sample Stock Opnames
        $stockOpnames = [
            [
                'nomor_opname' => 'SO-2025-001',
                'title' => 'Stock Opname Bulanan Januari 2025',
                'description' => 'Stock opname rutin bulanan untuk memastikan akurasi inventory',
                'tanggal_opname' => Carbon::now()->subMonths(2),
                'type' => StockOpname::TYPE_MONTHLY,
                'status' => StockOpname::STATUS_COMPLETED,
                'created_by' => $users->first()->id,
                'approved_by' => $users->last()->id,
                'approved_at' => Carbon::now()->subMonths(2)->addDays(2),
                'notes' => 'Stock opname selesai dengan selisih minimal'
            ],
            [
                'nomor_opname' => 'SO-2025-002',
                'title' => 'Stock Opname Triwulan Q1 2025',
                'description' => 'Stock opname triwulan untuk evaluasi inventory',
                'tanggal_opname' => Carbon::now()->subMonth(),
                'type' => StockOpname::TYPE_QUARTERLY,
                'status' => StockOpname::STATUS_IN_PROGRESS,
                'created_by' => $users->first()->id,
                'notes' => 'Stock opname sedang dalam proses'
            ],
            [
                'nomor_opname' => 'SO-2025-003',
                'title' => 'Stock Opname Khusus Audit',
                'description' => 'Stock opname khusus untuk audit internal',
                'tanggal_opname' => Carbon::now(),
                'type' => StockOpname::TYPE_SPECIAL,
                'status' => StockOpname::STATUS_DRAFT,
                'created_by' => $users->first()->id,
                'notes' => 'Stock opname untuk audit internal'
            ]
        ];

        foreach ($stockOpnames as $opnameData) {
            $stockOpname = StockOpname::create(array_merge($opnameData, [
                'lokasi_id' => $lokasi->id
            ]));

            // Create sample details for each stock opname
            foreach ($inventories as $index => $inventory) {
                $systemQuantity = $inventory->quantity ?? 0;
                $physicalQuantity = $systemQuantity + rand(-2, 2); // Random variance
                
                $detail = StockOpnameDetail::create([
                    'stock_opname_id' => $stockOpname->id,
                    'sparepart_id' => $inventory->sparepart_id,
                    'inventory_id' => $inventory->id,
                    'system_quantity' => $systemQuantity,
                    'physical_quantity' => $physicalQuantity,
                    'variance' => $physicalQuantity - $systemQuantity,
                    'adjusted_quantity' => $opnameData['status'] === StockOpname::STATUS_COMPLETED ? $physicalQuantity : null,
                    'unit' => $inventory->sparepart->satuan->nama_satuan ?? 'PCS',
                    'notes' => $index % 3 == 0 ? 'Item dalam kondisi baik' : null,
                    'status' => $opnameData['status'] === StockOpname::STATUS_COMPLETED ? StockOpnameDetail::STATUS_VERIFIED : 
                               ($opnameData['status'] === StockOpname::STATUS_IN_PROGRESS ? StockOpnameDetail::STATUS_COUNTED : StockOpnameDetail::STATUS_PENDING),
                    'counted_by' => $users->random()->id,
                    'counted_at' => Carbon::now()->subDays(rand(1, 30)),
                    'verified_by' => $opnameData['status'] === StockOpname::STATUS_COMPLETED ? $users->random()->id : null,
                    'verified_at' => $opnameData['status'] === StockOpname::STATUS_COMPLETED ? Carbon::now()->subDays(rand(1, 10)) : null
                ]);
            }
        }

        $this->command->info('Sample Stock Opname data created successfully!');
        $this->command->info('Created ' . count($stockOpnames) . ' stock opnames with details.');
    }
}
