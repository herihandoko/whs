<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SyncService;
use App\Models\SyncLog;
use Carbon\Carbon;

class SyncDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:data
                            {--direction= : Sync direction (ho_to_site, site_to_ho, bidirectional)}
                            {--type= : Sync type (master_data, transaction, inventory)}
                            {--site= : Site ID to sync}
                            {--force : Force sync even if offline}
                            {--dry-run : Show what would be synced without executing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize data between HO and Site';

    protected $syncService;

    public function __construct(SyncService $syncService)
    {
        parent::__construct();
        $this->syncService = $syncService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $direction = $this->option('direction');
        $type = $this->option('type');
        $siteId = $this->option('site');
        $force = $this->option('force');
        $dryRun = $this->option('dry-run');

        $this->info('🔄 Starting data synchronization...');
        $this->info('📊 Sync Configuration:');
        $this->info("   Direction: " . ($direction ?: 'auto'));
        $this->info("   Type: " . ($type ?: 'all'));
        $this->info("   Site: " . ($siteId ?: 'all'));
        $this->info("   Force: " . ($force ? 'Yes' : 'No'));
        $this->info("   Dry Run: " . ($dryRun ? 'Yes' : 'No'));

        if ($dryRun) {
            $this->showDryRunResults($direction, $type, $siteId);
            return 0;
        }

        try {
            $results = $this->performSync($direction, $type, $siteId, $force);
            $this->displayResults($results);
            return 0;
        } catch (\Exception $e) {
            $this->error("❌ Sync failed: {$e->getMessage()}");
            return 1;
        }
    }

    /**
     * Perform the actual sync
     */
    protected function performSync($direction, $type, $siteId, $force)
    {
        $results = [];

        // Check if we're in offline mode
        if (config('app.offline_mode') && !$force) {
            $this->warn('⚠️ System is in offline mode. Use --force to override.');
            return ['error' => 'Offline mode active'];
        }

        // Master data sync (HO to Site)
        if (!$direction || $direction === 'ho_to_site' || $direction === 'bidirectional') {
            if (!$type || $type === 'master_data') {
                $this->info('📥 Syncing master data to sites...');
                $results['master_data'] = $this->syncService->syncMasterDataToSite($siteId);
            }
        }

        // Transaction sync (Site to HO)
        if (!$direction || $direction === 'site_to_ho' || $direction === 'bidirectional') {
            if (!$type || $type === 'transaction') {
                $this->info('📤 Syncing transactions to HO...');
                $results['transactions'] = $this->syncService->syncTransactionsToHO($siteId);
            }
        }

        // Inventory sync (Bidirectional)
        if (!$direction || $direction === 'bidirectional') {
            if (!$type || $type === 'inventory') {
                $this->info('📦 Syncing inventory changes...');
                $results['inventory'] = $this->syncService->syncInventoryChanges($siteId);
            }
        }

        // Process pending syncs
        $this->info('⚙️ Processing pending syncs...');
        $results['pending_syncs'] = $this->syncService->processPendingSyncs($direction);

        return $results;
    }

    /**
     * Show dry run results
     */
    protected function showDryRunResults($direction, $type, $siteId)
    {
        $this->info('🔍 DRY RUN - Analyzing what would be synced...');

        // Count pending syncs
        $pendingCount = SyncLog::pending()->count();
        $failedCount = SyncLog::failed()->count();
        $conflictCount = SyncLog::where('status', SyncLog::STATUS_CONFLICT)->count();

        $this->table(
            ['Status', 'Count'],
            [
                ['Pending', $pendingCount],
                ['Failed', $failedCount],
                ['Conflicts', $conflictCount]
            ]
        );

        if ($pendingCount > 0) {
            $this->info('📋 Pending syncs by type:');
            $pendingByType = SyncLog::pending()
                ->selectRaw('sync_type, count(*) as count')
                ->groupBy('sync_type')
                ->get();

            $this->table(
                ['Sync Type', 'Count'],
                $pendingByType->map(function($item) {
                    return [$item->sync_type, $item->count];
                })->toArray()
            );
        }

        $this->info('✅ Dry run completed. No changes made.');
    }

    /**
     * Display sync results
     */
    protected function displayResults($results)
    {
        if (isset($results['error'])) {
            $this->error($results['error']);
            return;
        }

        $this->info('✅ Sync completed successfully!');
        $this->newLine();

        // Display results summary
        if (isset($results['pending_syncs'])) {
            $pending = $results['pending_syncs'];
            $this->info("📊 Sync Results:");
            $this->info("   Processed: {$pending['processed']}");
            $this->info("   Failed: {$pending['failed']}");
            $this->info("   Total: {$pending['total']}");
        }

        // Display sync status
        $status = $this->syncService->getSyncStatus();
        $this->newLine();
        $this->info('📈 Current Sync Status:');
        $this->info("   Pending: {$status['pending_syncs']}");
        $this->info("   Failed: {$status['failed_syncs']}");
        $this->info("   Conflicts: {$status['conflict_count']}");
        $this->info("   Last Sync: {$status['last_sync']}");
    }
}
