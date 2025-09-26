<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ConnectivityService;
use App\Models\OfflineQueue;

class MidnightSyncCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:midnight-sync
                            {--force : Force sync even if connectivity is poor}
                            {--skip-backup : Skip database backup}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Perform full midnight synchronization with backup and error handling';

    protected $connectivityService;

    public function __construct(ConnectivityService $connectivityService)
    {
        parent::__construct();
        $this->connectivityService = $connectivityService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $force = $this->option('force');
        $skipBackup = $this->option('skip-backup');

        $this->info('🌙 Starting midnight synchronization...');
        $this->info('⏰ Time: ' . now()->format('Y-m-d H:i:s'));

        // Check connectivity
        if (!$force && !$this->connectivityService->checkHOServerConnectivity()) {
            $this->warn('⚠️ HO server is not reachable. Adding to offline queue.');
            $this->addToOfflineQueue();
            return 1;
        }

        $startTime = now();
        $results = [];

        try {
            // Step 1: Backup database
            if (!$skipBackup) {
                $this->info('💾 Step 1: Creating database backup...');
                $backupResult = $this->call('sync:backup-before-sync', [
                    '--compress' => true,
                    '--keep-days' => 7
                ]);
                $results['backup'] = $backupResult === 0 ? 'success' : 'failed';
            }

            // Step 2: Master data sync
            $this->info('📋 Step 2: Syncing master data...');
            $masterResult = $this->call('sync:api-data', [
                '--type' => 'master',
                '--direction' => 'ho-to-site'
            ]);
            $results['master_data'] = $masterResult === 0 ? 'success' : 'failed';

            // Step 3: Transaction sync
            $this->info('💼 Step 3: Syncing transactions...');
            $transactionResult = $this->call('sync:api-data', [
                '--type' => 'transaction',
                '--direction' => 'bidirectional'
            ]);
            $results['transaction'] = $transactionResult === 0 ? 'success' : 'failed';

            // Step 4: Inventory sync
            $this->info('📦 Step 4: Syncing inventory...');
            $inventoryResult = $this->call('sync:api-data', [
                '--type' => 'inventory',
                '--direction' => 'bidirectional'
            ]);
            $results['inventory'] = $inventoryResult === 0 ? 'success' : 'failed';

            // Step 5: Process offline queue
            $this->info('🔄 Step 5: Processing offline queue...');
            $queueResult = $this->call('sync:process-queue', [
                '--limit' => 100,
                '--force' => true
            ]);
            $results['offline_queue'] = $queueResult === 0 ? 'success' : 'failed';

            // Step 6: Resolve conflicts
            $this->info('🔧 Step 6: Resolving conflicts...');
            $conflictResult = $this->call('sync:resolve-conflicts');
            $results['conflict_resolution'] = $conflictResult === 0 ? 'success' : 'failed';

            $endTime = now();
            $duration = $endTime->diffInMinutes($startTime);

            $this->displayResults($results, $duration);

            return $this->determineExitCode($results);

        } catch (\Exception $e) {
            $this->error("❌ Midnight sync failed: {$e->getMessage()}");
            return 1;
        }
    }

    /**
     * Add current sync to offline queue
     */
    protected function addToOfflineQueue()
    {
        OfflineQueue::create([
            'entity_type' => 'midnight_sync',
            'entity_id' => 0,
            'action' => 'sync',
            'payload' => [
                'sync_type' => 'full',
                'scheduled_at' => now()->toISOString(),
                'reason' => 'connectivity_issue'
            ],
            'priority' => 'high',
            'status' => 'pending'
        ]);

        $this->info('📋 Added midnight sync to offline queue for later processing');
    }

    /**
     * Display sync results
     */
    protected function displayResults($results, $duration)
    {
        $this->info("\n📊 Midnight Sync Results:");
        $this->info("   Duration: {$duration} minutes");
        $this->newLine();

        foreach ($results as $step => $status) {
            $icon = $status === 'success' ? '✅' : '❌';
            $this->info("   {$icon} " . ucwords(str_replace('_', ' ', $step)) . ": {$status}");
        }

        $successCount = count(array_filter($results, fn($status) => $status === 'success'));
        $totalCount = count($results);
        $successRate = round(($successCount / $totalCount) * 100, 2);

        $this->newLine();
        $this->info("📈 Success Rate: {$successRate}% ({$successCount}/{$totalCount})");
    }

    /**
     * Determine exit code based on results
     */
    protected function determineExitCode($results)
    {
        $failedSteps = array_filter($results, fn($status) => $status === 'failed');

        if (empty($failedSteps)) {
            $this->info('🎉 Midnight sync completed successfully!');
            return 0;
        } else {
            $this->warn('⚠️ Midnight sync completed with some failures');
            return 1;
        }
    }
}
