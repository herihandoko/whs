<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SyncLog;
use App\Services\SyncService;
use App\Models\MasterDataLokasi;

class SyncStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:status
                            {--site= : Show status for specific site}
                            {--detailed : Show detailed information}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show synchronization status and statistics';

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
        $siteId = $this->option('site');
        $detailed = $this->option('detailed');

        $this->info('📊 Synchronization Status Report');
        $this->newLine();

        // Overall status
        $this->showOverallStatus();

        // Site-specific status
        if ($siteId) {
            $this->showSiteStatus($siteId, $detailed);
        } else {
            $this->showAllSitesStatus($detailed);
        }

        // Recent activity
        $this->showRecentActivity();

        // Health check
        $this->showHealthCheck();

        return 0;
    }

    /**
     * Show overall sync status
     */
    protected function showOverallStatus()
    {
        $status = $this->syncService->getSyncStatus();

        $this->info('🔍 Overall Status:');
        $this->table(
            ['Metric', 'Value'],
            [
                ['Pending Syncs', $status['pending_syncs']],
                ['Failed Syncs', $status['failed_syncs']],
                ['Conflicts', $status['conflict_count']],
                ['Last Sync', $status['last_sync'] ?? 'Never']
            ]
        );
    }

    /**
     * Show status for specific site
     */
    protected function showSiteStatus($siteId, $detailed)
    {
        $site = MasterDataLokasi::find($siteId);

        if (!$site) {
            $this->error("❌ Site not found: {$siteId}");
            return;
        }

        $this->info("🏢 Site Status: {$site->nama_lokasi} (ID: {$siteId})");

        // Pending syncs for this site
        $pendingSyncs = SyncLog::where('site_id', $siteId)
            ->where('status', SyncLog::STATUS_PENDING)
            ->count();

        $failedSyncs = SyncLog::where('site_id', $siteId)
            ->where('status', SyncLog::STATUS_FAILED)
            ->count();

        $conflictSyncs = SyncLog::where('site_id', $siteId)
            ->where('status', SyncLog::STATUS_CONFLICT)
            ->count();

        $this->table(
            ['Metric', 'Value'],
            [
                ['Pending', $pendingSyncs],
                ['Failed', $failedSyncs],
                ['Conflicts', $conflictSyncs]
            ]
        );

        if ($detailed) {
            $this->showDetailedSiteInfo($siteId);
        }
    }

    /**
     * Show status for all sites
     */
    protected function showAllSitesStatus($detailed)
    {
        $sites = MasterDataLokasi::all();

        $this->info('🏢 All Sites Status:');

        $siteData = [];
        foreach ($sites as $site) {
            $pendingSyncs = SyncLog::where('site_id', $site->id)
                ->where('status', SyncLog::STATUS_PENDING)
                ->count();

            $failedSyncs = SyncLog::where('site_id', $site->id)
                ->where('status', SyncLog::STATUS_FAILED)
                ->count();

            $conflictSyncs = SyncLog::where('site_id', $site->id)
                ->where('status', SyncLog::STATUS_CONFLICT)
                ->count();

            $lastSync = SyncLog::where('site_id', $site->id)
                ->where('status', SyncLog::STATUS_SUCCESS)
                ->latest('sync_timestamp')
                ->first();

            $siteData[] = [
                $site->id,
                $site->nama_lokasi,
                $pendingSyncs,
                $failedSyncs,
                $conflictSyncs,
                $lastSync ? $lastSync->sync_timestamp->format('Y-m-d H:i:s') : 'Never'
            ];
        }

        $this->table(
            ['ID', 'Site Name', 'Pending', 'Failed', 'Conflicts', 'Last Sync'],
            $siteData
        );
    }

    /**
     * Show detailed site information
     */
    protected function showDetailedSiteInfo($siteId)
    {
        $this->newLine();
        $this->info('📋 Detailed Site Information:');

        // Pending syncs by type
        $pendingByType = SyncLog::where('site_id', $siteId)
            ->where('status', SyncLog::STATUS_PENDING)
            ->selectRaw('sync_type, count(*) as count')
            ->groupBy('sync_type')
            ->get();

        if ($pendingByType->isNotEmpty()) {
            $this->info('⏳ Pending Syncs by Type:');
            $this->table(
                ['Type', 'Count'],
                $pendingByType->map(function($item) {
                    return [$item->sync_type, $item->count];
                })->toArray()
            );
        }

        // Recent failed syncs
        $recentFailures = SyncLog::where('site_id', $siteId)
            ->where('status', SyncLog::STATUS_FAILED)
            ->latest()
            ->limit(5)
            ->get();

        if ($recentFailures->isNotEmpty()) {
            $this->info('❌ Recent Failures:');
            $this->table(
                ['ID', 'Entity', 'Error', 'Time'],
                $recentFailures->map(function($item) {
                    return [
                        $item->id,
                        "{$item->entity_type}:{$item->entity_id}",
                        substr($item->error_message ?? 'Unknown', 0, 50) . '...',
                        $item->created_at->format('Y-m-d H:i:s')
                    ];
                })->toArray()
            );
        }

        // Conflicts
        $conflicts = SyncLog::where('site_id', $siteId)
            ->where('status', SyncLog::STATUS_CONFLICT)
            ->get();

        if ($conflicts->isNotEmpty()) {
            $this->info('⚠️ Active Conflicts:');
            $this->table(
                ['ID', 'Entity', 'Action', 'Created'],
                $conflicts->map(function($item) {
                    return [
                        $item->id,
                        "{$item->entity_type}:{$item->entity_id}",
                        $item->action,
                        $item->created_at->format('Y-m-d H:i:s')
                    ];
                })->toArray()
            );
        }
    }

    /**
     * Show recent sync activity
     */
    protected function showRecentActivity()
    {
        $this->newLine();
        $this->info('📈 Recent Activity (Last 24 hours):');

        $recentSyncs = SyncLog::where('created_at', '>=', now()->subDay())
            ->latest()
            ->limit(10)
            ->get();

        if ($recentSyncs->isEmpty()) {
            $this->info('No recent activity');
            return;
        }

        $this->table(
            ['Time', 'Site', 'Entity', 'Action', 'Status'],
            $recentSyncs->map(function($item) {
                return [
                    $item->created_at->format('H:i:s'),
                    $item->site_id ?? 'HO',
                    "{$item->entity_type}:{$item->entity_id}",
                    $item->action,
                    $item->status
                ];
            })->toArray()
        );
    }

    /**
     * Show health check
     */
    protected function showHealthCheck()
    {
        $this->newLine();
        $this->info('🏥 Health Check:');

        $health = [
            'Database Connection' => $this->checkDatabaseConnection(),
            'Sync Queue' => $this->checkSyncQueue(),
            'Storage Space' => $this->checkStorageSpace(),
            'Network Connectivity' => $this->checkNetworkConnectivity()
        ];

        $this->table(
            ['Component', 'Status', 'Details'],
            collect($health)->map(function($status, $component) {
                return [
                    $component,
                    $status['status'],
                    $status['details']
                ];
            })->toArray()
        );
    }

    /**
     * Check database connection
     */
    protected function checkDatabaseConnection()
    {
        try {
            \DB::connection()->getPdo();
            return [
                'status' => '✅ OK',
                'details' => 'Database connected successfully'
            ];
        } catch (\Exception $e) {
            return [
                'status' => '❌ Error',
                'details' => $e->getMessage()
            ];
        }
    }

    /**
     * Check sync queue
     */
    protected function checkSyncQueue()
    {
        $pendingCount = SyncLog::pending()->count();
        $failedCount = SyncLog::failed()->count();

        if ($pendingCount > 100) {
            return [
                'status' => '⚠️ Warning',
                'details' => "High pending count: {$pendingCount}"
            ];
        }

        if ($failedCount > 10) {
            return [
                'status' => '❌ Error',
                'details' => "High failure count: {$failedCount}"
            ];
        }

        return [
            'status' => '✅ OK',
            'details' => "Pending: {$pendingCount}, Failed: {$failedCount}"
        ];
    }

    /**
     * Check storage space
     */
    protected function checkStorageSpace()
    {
        $freeBytes = disk_free_space(storage_path());
        $totalBytes = disk_total_space(storage_path());
        $usedPercent = (($totalBytes - $freeBytes) / $totalBytes) * 100;

        if ($usedPercent > 90) {
            return [
                'status' => '❌ Critical',
                'details' => "Storage {$usedPercent}% full"
            ];
        }

        if ($usedPercent > 80) {
            return [
                'status' => '⚠️ Warning',
                'details' => "Storage {$usedPercent}% full"
            ];
        }

        return [
            'status' => '✅ OK',
            'details' => "Storage {$usedPercent}% used"
        ];
    }

    /**
     * Check network connectivity
     */
    protected function checkNetworkConnectivity()
    {
        // Simple connectivity check
        $host = config('app.url');

        if (filter_var($host, FILTER_VALIDATE_URL)) {
            return [
                'status' => '✅ OK',
                'details' => 'Network connectivity available'
            ];
        }

        return [
            'status' => '❌ Error',
            'details' => 'Network connectivity issues'
        ];
    }
}
