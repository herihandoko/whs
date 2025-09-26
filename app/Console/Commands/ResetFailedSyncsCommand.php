<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OfflineQueue;
use App\Models\SyncLog;

class ResetFailedSyncsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:reset-failed
                            {--type=all : Type of sync to reset (all, master_data, transaction, inventory)}
                            {--days=7 : Number of days to look back}
                            {--force : Force reset without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset failed synchronization items for retry';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->option('type');
        $days = $this->option('days');
        $force = $this->option('force');

        $this->info('🔄 Resetting failed synchronization items...');

        // Get failed items
        $query = OfflineQueue::failed()
            ->where('created_at', '>=', now()->subDays($days));

        if ($type !== 'all') {
            $query->where('entity_type', $type);
        }

        $failedItems = $query->get();

        if ($failedItems->isEmpty()) {
            $this->info('✅ No failed items found to reset.');
            return 0;
        }

        $this->info("📋 Found {$failedItems->count()} failed items");

        if (!$force) {
            if (!$this->confirm('Do you want to reset these failed items?')) {
                $this->info('❌ Operation cancelled.');
                return 0;
            }
        }

        $resetCount = 0;

        foreach ($failedItems as $item) {
            $item->resetForRetry();
            $resetCount++;
            $this->info("✅ Reset item {$item->id}: {$item->entity_type} #{$item->entity_id}");
        }

        $this->info("📊 Reset complete:");
        $this->info("   ✅ Reset: {$resetCount} items");

        return 0;
    }
}
