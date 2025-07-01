<?php

namespace App\Console\Commands;

use App\Models\OrderList;
use Illuminate\Console\Command;

class CloseExpiredOrderLists extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'order-list:close-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Close expired order lists automatically';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to close expired order lists...');
        
        $closedCount = OrderList::closeExpiredOLs();
        
        if ($closedCount > 0) {
            $this->info("Successfully closed {$closedCount} expired order list(s).");
        } else {
            $this->info('No expired order lists found.');
        }
        
        return 0;
    }
} 