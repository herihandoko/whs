<?php

namespace App\Console\Commands;

use App\Models\PurchaseOrder;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CloseExpiredPurchaseOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'po:close-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Close expired purchase orders that are past their required date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to close expired purchase orders...');

        $expiredPOs = PurchaseOrder::where('status', PurchaseOrder::STATUS_APPROVED)
            ->where('tanggal_dibutuhkan', '<', Carbon::today())
            ->get();

        $closedCount = 0;

        foreach ($expiredPOs as $po) {
            try {
                $po->update([
                    'status' => PurchaseOrder::STATUS_CLOSED,
                    'updated_by' => 1, // System user
                ]);

                $this->info("Closed PO: {$po->nomor_po}");
                $closedCount++;

            } catch (\Exception $e) {
                $this->error("Failed to close PO {$po->nomor_po}: " . $e->getMessage());
            }
        }

        $this->info("Completed! Closed {$closedCount} expired purchase orders.");
        
        return 0;
    }
} 