<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SyncLog;
use App\Models\OfflineQueue;
use App\Models\SyncStatistic;
use App\Services\ConnectivityService;

class SyncStatusCheckCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:status
                            {--detailed : Show detailed status information}
                            {--json : Output in JSON format}
                            {--days=7 : Number of days to look back}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check synchronization system status and statistics';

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
        $detailed = $this->option('detailed');
        $json = $this->option('json');
        $days = $this->option('days');

        $this->info('📊 Checking synchronization status...');

        $status = $this->getSyncStatus($days, $detailed);

        if ($json) {
            $this->line(json_encode($status, JSON_PRETTY_PRINT));
            return 0;
        }

        $this->displaySyncStatus($status, $detailed);

        return 0;
    }

    /**
     * Get comprehensive sync status
     */
    protected function getSyncStatus($days, $detailed = false)
    {
        $startDate = now()->subDays($days);

        // Get sync logs
        $syncLogs = SyncLog::where('created_at', '>=', $startDate)->get();
        $totalSyncs = $syncLogs->count();
        $successfulSyncs = $syncLogs->where('status', 'success')->count();
        $failedSyncs = $syncLogs->where('status', 'failed')->count();
        $conflictSyncs = $syncLogs->where('status', 'conflict')->count();
        $pendingSyncs = $syncLogs->where('status', 'pending')->count();

        // Get offline queue status
        $offlineQueue = OfflineQueue::where('created_at', '>=', $startDate)->get();
        $pendingQueue = $offlineQueue->where('status', 'pending')->count();
        $failedQueue = $offlineQueue->where('status', 'failed')->count();
        $completedQueue = $offlineQueue->where('status', 'completed')->count();

        // Get connectivity status
        $connectivity = $this->connectivityService->getConnectivityStatus();

        // Calculate success rate
        $successRate = $totalSyncs > 0 ? round(($successfulSyncs / $totalSyncs) * 100, 2) : 0;

        $status = [
            'timestamp' => now()->toISOString(),
            'period' => "{$days} days",
            'connectivity' => $connectivity,
            'sync_statistics' => [
                'total_syncs' => $totalSyncs,
                'successful_syncs' => $successfulSyncs,
                'failed_syncs' => $failedSyncs,
                'conflict_syncs' => $conflictSyncs,
                'pending_syncs' => $pendingSyncs,
                'success_rate' => $successRate
            ],
            'offline_queue' => [
                'pending' => $pendingQueue,
                'failed' => $failedQueue,
                'completed' => $completedQueue,
                'total' => $offlineQueue->count()
            ],
            'overall_status' => $this->determineOverallStatus($connectivity, $successRate, $pendingQueue, $failedQueue)
        ];

        if ($detailed) {
            $status['detailed_stats'] = $this->getDetailedStats($startDate);
        }

        return $status;
    }

    /**
     * Determine overall system status
     */
    protected function determineOverallStatus($connectivity, $successRate, $pendingQueue, $failedQueue)
    {
        if (!$connectivity['overall']) {
            return 'critical';
        }

        if ($successRate < 80 || $failedQueue > 50) {
            return 'warning';
        }

        if ($pendingQueue > 100) {
            return 'warning';
        }

        return 'healthy';
    }

    /**
     * Get detailed statistics
     */
    protected function getDetailedStats($startDate)
    {
        return [
            'sync_by_type' => SyncLog::where('created_at', '>=', $startDate)
                ->selectRaw('sync_type, COUNT(*) as count, AVG(CASE WHEN status = "success" THEN 1 ELSE 0 END) as success_rate')
                ->groupBy('sync_type')
                ->get(),
            'sync_by_direction' => SyncLog::where('created_at', '>=', $startDate)
                ->selectRaw('sync_direction, COUNT(*) as count, AVG(CASE WHEN status = "success" THEN 1 ELSE 0 END) as success_rate')
                ->groupBy('sync_direction')
                ->get(),
            'recent_errors' => SyncLog::where('created_at', '>=', $startDate)
                ->where('status', 'failed')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($log) {
                    return [
                        'id' => $log->id,
                        'type' => $log->sync_type,
                        'entity' => $log->entity_type,
                        'action' => $log->action,
                        'error' => $log->error_message,
                        'created_at' => $log->created_at->toISOString()
                    ];
                })
        ];
    }

    /**
     * Display sync status
     */
    protected function displaySyncStatus($status, $detailed = false)
    {
        $overallStatus = $status['overall_status'];
        $statusIcon = $overallStatus === 'healthy' ? '✅' : ($overallStatus === 'warning' ? '⚠️' : '❌');

        $this->info("{$statusIcon} Overall Status: " . strtoupper($overallStatus));
        $this->newLine();

        // Connectivity
        $this->info('🌐 Connectivity:');
        $this->info("   Internet: " . ($status['connectivity']['internet'] ? '✅ Connected' : '❌ Disconnected'));
        $this->info("   HO Server: " . ($status['connectivity']['ho_server'] ? '✅ Connected' : '❌ Disconnected'));
        $this->newLine();

        // Sync Statistics
        $this->info('📊 Sync Statistics:');
        $this->info("   Total Syncs: {$status['sync_statistics']['total_syncs']}");
        $this->info("   Successful: {$status['sync_statistics']['successful_syncs']}");
        $this->info("   Failed: {$status['sync_statistics']['failed_syncs']}");
        $this->info("   Conflicts: {$status['sync_statistics']['conflict_syncs']}");
        $this->info("   Pending: {$status['sync_statistics']['pending_syncs']}");
        $this->info("   Success Rate: {$status['sync_statistics']['success_rate']}%");
        $this->newLine();

        // Offline Queue
        $this->info('📋 Offline Queue:');
        $this->info("   Pending: {$status['offline_queue']['pending']}");
        $this->info("   Failed: {$status['offline_queue']['failed']}");
        $this->info("   Completed: {$status['offline_queue']['completed']}");
        $this->info("   Total: {$status['offline_queue']['total']}");
        $this->newLine();

        if ($detailed && isset($status['detailed_stats'])) {
            $this->info('📈 Detailed Statistics:');
            $this->info("   Recent Errors: " . count($status['detailed_stats']['recent_errors']));
            $this->newLine();
        }
    }
}
