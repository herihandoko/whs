<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\OrderList;
use App\Models\OrderListDetail;
use App\Models\MasterUnit;
use App\Models\MasterSatuan;
use App\Models\Sparepart;
use App\Models\User;

class SeedOrderListsDemo extends Command
{
    protected $signature = 'demo:seed-order-lists {--count=50}';

    protected $description = 'Seed demo Order List data with details for testing UI';

    public function handle(): int
    {
        $count = (int) $this->option('count');

        $user = User::whereNotNull('id_lokasi')->first();
        if (!$user) {
            $this->error('No user with lokasi found. Cannot proceed.');
            return self::FAILURE;
        }

        // Authenticate as a user so nomor_ol generation and scopes work
        Auth::login($user);

        $units = MasterUnit::inRandomOrder()->get();
        $satuanList = MasterSatuan::inRandomOrder()->get();
        $spareparts = Sparepart::whereNull('deleted_at')->where('is_non_inventory', false)->inRandomOrder()->get();

        if ($units->isEmpty() || $spareparts->isEmpty() || $satuanList->isEmpty()) {
            $this->error('Required master data is missing (units, spareparts, or satuan).');
            return self::FAILURE;
        }

        DB::beginTransaction();
        try {
            for ($i = 0; $i < $count; $i++) {
                $unit = $units->random();
                $tanggalOl = now()->subDays(rand(0, 30));
                $masaAktif = (clone $tanggalOl)->addDays(rand(10, 60));
                $statusPool = [
                    OrderList::STATUS_DRAFT,
                    OrderList::STATUS_SUBMITTED,
                    OrderList::STATUS_OUTSTANDING_PO,
                    OrderList::STATUS_PROCESSED_TO_PO,
                ];

                $ol = OrderList::create([
                    'nomor_ol' => OrderList::generateOLNumber(),
                    'unit_code' => $unit->kode_unit,
                    'unit_name' => $unit->nama_unit,
                    'serial_number' => $unit->serial_number ?? null,
                    'category' => [OrderList::CATEGORY_NORMAL, OrderList::CATEGORY_URGENT][rand(0,1)],
                    'status' => $statusPool[array_rand($statusPool)],
                    'tanggal_ol' => $tanggalOl,
                    'masa_aktif' => $masaAktif,
                    'keterangan' => 'Demo OL seeded for UI testing',
                    'lokasi_id' => $user->id_lokasi,
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);

                $detailCount = rand(1, 3);
                for ($d = 0; $d < $detailCount; $d++) {
                    $sp = $spareparts->random();
                    $satuan = $satuanList->random();

                    OrderListDetail::create([
                        'order_list_id' => $ol->id,
                        'sparepart_id' => $sp->id,
                        'satuan_id' => $satuan->id,
                        'jumlah_permintaan' => rand(1, 10),
                        'qty_po' => 0,
                        'keterangan' => 'Demo item',
                        'is_non_inventory' => false,
                        'created_by' => $user->id,
                        'updated_by' => $user->id,
                    ]);
                }
            }

            DB::commit();
            $this->info("Successfully seeded {$count} Order Lists with details.");
            return self::SUCCESS;
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Seeding failed: ' . $e->getMessage());
            return self::FAILURE;
        } finally {
            Auth::logout();
        }
    }
}
