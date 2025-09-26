<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ConnectivityService;
use App\Models\OfflineQueue;
use App\Models\SyncLog;
use App\Models\SyncStatistic;

class SyncHealthCheckCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:health-check
                            {--detailed : Show detailed health information}
                            {--json : Output in JSON format}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check synchronization system health status';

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

        $this->info('🏥 Checking synchronization system health...');

        $health = $this->getHealthStatus($detailed);

        if ($json) {
            $this->line(json_encode($health, JSON_PRETTY_PRINT));
            return 0;
        }

        $this->displayHealthStatus($health, $detailed);

        return $health['overall_status'] === 'healthy' ? 0 : 1;
    }

    /**
     * Get comprehensive health status
     */
    protected function getHealthStatus($detailed = false)
    {
        $connectivity = $this->connectivityService->getConnectivityStatus();

        $offlineQueueCount = OfflineQueue::pending()->count();
        $failedQueueCount = OfflineQueue::failed()->count();

        $recentSyncLogs = SyncLog::where('created_at', '>=', now()->subHours(24))->get();
        $successfulSyncs = $recentSyncLogs->where('status', 'success')->count();
        $failedSyncs = $recentSyncLogs->where('status', 'failed')->count();
        $totalSyncs = $recentSyncLogs->count();

        $successRate = $totalSyncs > 0 ? ($successfulSyncs / $totalSyncs) * 100 : 0;

        $health = [
            'timestamp' => now()->toISOString(),
            'connectivity' => $connectivity,
            'offline_queue' => [
                'pending' => $offlineQueueCount,
                'failed' => $failedQueueCount,
                'total' => $offlineQueueCount + $failedQueueCount
            ],
            'sync_performance' => [
                'total_syncs_24h' => $totalSyncs,
                'successful_syncs' => $successfulSyncs,
                'failed_syncs' => $failedSyncs,
                'success_rate' => round($successRate, 2)
            ],
            'overall_status' => $this->determineOverallStatus($connectivity, $offlineQueueCount, $failedQueueCount, $successRate)
        ];

        if ($detailed) {
            $health['detailed_stats'] = $this->getDetailedStats();
        }

        return $health;
    }

    /**
     * Determine overall system status
     */
    protected function determineOverallStatus($connectivity, $offlineQueueCount, $failedQueueCount, $successRate)
    {
        if (!$connectivity['overall']) {
            return 'critical';
        }

        if ($failedQueueCount > 100 || $successRate < 80) {
            return 'warning';
        }

        if ($offlineQueueCount > 50) {
            return 'warning';
        }

        return 'healthy';
    }

    /**
     * Get detailed statistics
     */
    protected function getDetailedStats()
    {
        return [
            'sync_statistics' => SyncStatistic::getDailyStats(),
            'recent_errors' => OfflineQueue::failed()
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'entity_type' => $item->entity_type,
                        'entity_id' => $item->entity_id,
                        'action' => $item->action,
                        'priority' => $item->priority,
                        'retry_count' => $item->retry_count,
                        'error_message' => $item->error_message,
                        'created_at' => $item->created_at->toISOString()
                    ];
                })
        ];
    }

    /**
     * Display health status
     */
    protected function displayHealthStatus($health, $detailed = false)
    {
        $status = $health['overall_status'];
        $statusIcon = $status === 'healthy' ? '✅' : ($status === 'warning' ? '⚠️' : '❌');

        $this->info("{$statusIcon} Overall Status: " . strtoupper($status));
        $this->newLine();

        // Connectivity
        $this->info('🌐 Connectivity:');
        $this->info("   Internet: " . ($health['connectivity']['internet'] ? '✅ Connected' : '❌ Disconnected'));
        $this->info("   HO Server: " . ($health['connectivity']['ho_server'] ? '✅ Connected' : '❌ Disconnected'));
        $this->newLine();

        // Offline Queue
        $this->info('📋 Offline Queue:');
        $this->info("   Pending: {$health['offline_queue']['pending']}");
        $this->info("   Failed: {$health['offline_queue']['failed']}");
        $this->info("   Total: {$health['offline_queue']['total']}");
        $this->newLine();

        // Sync Performance
        $this->info('📊 Sync Performance (24h):');
        $this->info("   Total Syncs: {$health['sync_performance']['total_syncs_24h']}");
        $this->info("   Successful: {$health['sync_performance']['successful_syncs']}");
        $this->info("   Failed: {$health['sync_performance']['failed_syncs']}");
        $this->info("   Success Rate: {$health['sync_performance']['success_rate']}%");
        $this->newLine();

        if ($detailed && isset($health['detailed_stats'])) {
            $this->info('📈 Detailed Statistics:');
            $this->info("   Recent Errors: " . count($health['detailed_stats']['recent_errors']));
            $this->newLine();
        }
    }
}
