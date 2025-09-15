<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PurchaseInvoice;
use App\Models\PurchaseOrder;

class UpdateExistingPurchaseInvoicesFinancialData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pi:update-financial-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update existing Purchase Invoices with financial data from their Purchase Orders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to update existing Purchase Invoices financial data...');
        
        $purchaseInvoices = PurchaseInvoice::with('purchaseOrder')->get();
        $updatedCount = 0;
        
        foreach ($purchaseInvoices as $pi) {
            if ($pi->purchaseOrder) {
                $po = $pi->purchaseOrder;
                
                // Update financial data from PO
                $pi->update([
                    'ppn_percentage' => $po->ppn_percentage ?? 0,
                    'pph23_percentage' => $po->pph23_percentage ?? 0,
                    'biaya_tambahan_total' => $po->biayaTambahan()->sum('nominal') ?? 0,
                ]);
                
                // Recalculate financial amounts
                $pi->calculateTotalAmount();
                
                $updatedCount++;
                $this->line("Updated PI #{$pi->id} - {$pi->nomor_invoice}");
            }
        }
        
        $this->info("Successfully updated {$updatedCount} Purchase Invoices.");
        return 0;
    }
}