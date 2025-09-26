<?php

namespace App\Services;

use App\Models\SyncLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Exception;

class SyncMonitoringService
{
    protected $alertEmail;
    protected $slackWebhook;
    protected $healthCheckInterval;
    protected $performanceThreshold;
    protected $errorThreshold;

    public function __construct()
    {
        $this->alertEmail = config('sync.monitoring.alert_email');
        $this->slackWebhook = config('sync.monitoring.alert_slack_webhook');
        $this->healthCheckInterval = config('sync.monitoring.health_check_interval', 300);
        $this->performanceThreshold = config('sync.monitoring.performance_threshold', 5000);
        $this->errorThreshold = config('sync.monitoring.error_threshold', 10);
    }

    /**
     * Get comprehensive sync health status
     */
    public function getSyncHealthStatus()
    {
        $status = [
            'overall_health' => 'healthy',
            'timestamp' => now(),
            'checks' => []
        ];

        // Check API connectivity
        $apiHealth = $this->checkApiConnectivity();
        $status['checks']['api_connectivity'] = $apiHealth;

        // Check recent sync activity
        $syncActivity = $this->checkRecentSyncActivity();
        $status['checks']['sync_activity'] = $syncActivity;

        // Check error rates
        $errorRates = $this->checkErrorRates();
        $status['checks']['error_rates'] = $errorRates;

        // Check performance
        $performance = $this->checkPerformance();
        $status['checks']['performance'] = $performance;

        // Check data consistency
        $dataConsistency = $this->checkDataConsistency();
        $status['checks']['data_consistency'] = $dataConsistency;

        // Determine overall health
        $status['overall_health'] = $this->determineOverallHealth($status['checks']);

        return $status;
    }

    /**
     * Check API connectivity
     */
    protected function checkApiConnectivity()
    {
        try {
            $apiSyncService = app(ApiSyncService::class);
            $health = $apiSyncService->checkHOServerHealth();

            return [
                'status' => $health['success'] ? 'healthy' : 'unhealthy',
                'response_time' => $health['data']['response_time'] ?? null,
                'last_check' => now(),
                'details' => $health
            ];
        } catch (Exception $e) {
            return [
                'status' => 'unhealthy',
                'error' => $e->getMessage(),
                'last_check' => now()
            ];
        }
    }

    /**
     * Check recent sync activity
     */
    protected function checkRecentSyncActivity()
    {
        $lastHour = now()->subHour();
        $last24Hours = now()->subDay();

        $recentSyncs = SyncLog::where('sync_timestamp', '>=', $lastHour)->count();
        $recentSuccessful = SyncLog::where('sync_timestamp', '>=', $lastHour)
            ->where('status', SyncLog::STATUS_SUCCESS)
            ->count();
        $recentFailed = SyncLog::where('sync_timestamp', '>=', $lastHour)
            ->where('status', SyncLog::STATUS_FAILED)
            ->count();

        $successRate = $recentSyncs > 0 ? ($recentSuccessful / $recentSyncs) * 100 : 100;

        return [
            'status' => $successRate >= 90 ? 'healthy' : ($successRate >= 70 ? 'warning' : 'unhealthy'),
            'recent_syncs' => $recentSyncs,
            'successful_syncs' => $recentSuccessful,
            'failed_syncs' => $recentFailed,
            'success_rate' => round($successRate, 2),
            'last_sync' => SyncLog::latest('sync_timestamp')->first()?->sync_timestamp
        ];
    }

    /**
     * Check error rates
     */
    protected function checkErrorRates()
    {
        $lastHour = now()->subHour();
        $last24Hours = now()->subDay();

        $errorsLastHour = SyncLog::where('sync_timestamp', '>=', $lastHour)
            ->where('status', SyncLog::STATUS_FAILED)
            ->count();

        $errorsLast24Hours = SyncLog::where('sync_timestamp', '>=', $last24Hours)
            ->where('status', SyncLog::STATUS_FAILED)
            ->count();

        $errorRate = $errorsLastHour;
        $status = 'healthy';

        if ($errorRate >= $this->errorThreshold) {
            $status = 'unhealthy';
        } elseif ($errorRate >= $this->errorThreshold / 2) {
            $status = 'warning';
        }

        return [
            'status' => $status,
            'errors_last_hour' => $errorsLastHour,
            'errors_last_24h' => $errorsLast24Hours,
            'threshold' => $this->errorThreshold
        ];
    }

    /**
     * Check performance metrics
     */
    protected function checkPerformance()
    {
        $lastHour = now()->subHour();

        $avgDuration = SyncLog::where('sync_timestamp', '>=', $lastHour)
            ->where('status', SyncLog::STATUS_SUCCESS)
            ->avg('sync_duration');

        $maxDuration = SyncLog::where('sync_timestamp', '>=', $lastHour)
            ->where('status', SyncLog::STATUS_SUCCESS)
            ->max('sync_duration');

        $status = 'healthy';
        if ($avgDuration > $this->performanceThreshold) {
            $status = 'unhealthy';
        } elseif ($avgDuration > $this->performanceThreshold / 2) {
            $status = 'warning';
        }

        return [
            'status' => $status,
            'average_duration_ms' => round($avgDuration ?? 0, 2),
            'max_duration_ms' => round($maxDuration ?? 0, 2),
            'threshold_ms' => $this->performanceThreshold
        ];
    }

    /**
     * Check data consistency
     */
    protected function checkDataConsistency()
    {
        // Check for pending syncs that are too old
        $oldPendingSyncs = SyncLog::where('status', SyncLog::STATUS_PENDING)
            ->where('sync_timestamp', '<', now()->subHours(2))
            ->count();

        // Check for conflicts
        $conflicts = SyncLog::where('status', SyncLog::STATUS_CONFLICT)
            ->where('sync_timestamp', '>=', now()->subDay())
            ->count();

        $status = 'healthy';
        if ($oldPendingSyncs > 10 || $conflicts > 5) {
            $status = 'unhealthy';
        } elseif ($oldPendingSyncs > 5 || $conflicts > 2) {
            $status = 'warning';
        }

        return [
            'status' => $status,
            'old_pending_syncs' => $oldPendingSyncs,
            'recent_conflicts' => $conflicts
        ];
    }

    /**
     * Determine overall health status
     */
    protected function determineOverallHealth($checks)
    {
        $unhealthyCount = 0;
        $warningCount = 0;

        foreach ($checks as $check) {
            if ($check['status'] === 'unhealthy') {
                $unhealthyCount++;
            } elseif ($check['status'] === 'warning') {
                $warningCount++;
            }
        }

        if ($unhealthyCount > 0) {
            return 'unhealthy';
        } elseif ($warningCount > 1) {
            return 'warning';
        }

        return 'healthy';
    }

    /**
     * Send health alerts
     */
    public function sendHealthAlerts()
    {
        $healthStatus = $this->getSyncHealthStatus();

        if ($healthStatus['overall_health'] !== 'healthy') {
            $this->sendAlert($healthStatus);
        }
    }

    /**
     * Send alert notification
     */
    protected function sendAlert($healthStatus)
    {
        $alertData = [
            'title' => 'Sync Health Alert',
            'status' => $healthStatus['overall_health'],
            'timestamp' => $healthStatus['timestamp'],
            'checks' => $healthStatus['checks']
        ];

        // Send email alert
        if ($this->alertEmail) {
            $this->sendEmailAlert($alertData);
        }

        // Send Slack alert
        if ($this->slackWebhook) {
            $this->sendSlackAlert($alertData);
        }

        // Log alert
        Log::warning('Sync health alert sent', $alertData);
    }

    /**
     * Send email alert
     */
    protected function sendEmailAlert($alertData)
    {
        try {
            Mail::raw($this->formatAlertMessage($alertData), function ($message) use ($alertData) {
                $message->to($this->alertEmail)
                    ->subject("Sync Health Alert - {$alertData['status']}");
            });
        } catch (Exception $e) {
            Log::error('Failed to send email alert', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Send Slack alert
     */
    protected function sendSlackAlert($alertData)
    {
        try {
            $payload = [
                'text' => "Sync Health Alert: {$alertData['status']}",
                'attachments' => [
                    [
                        'color' => $alertData['status'] === 'unhealthy' ? 'danger' : 'warning',
                        'fields' => [
                            [
                                'title' => 'Status',
                                'value' => $alertData['status'],
                                'short' => true
                            ],
                            [
                                'title' => 'Timestamp',
                                'value' => $alertData['timestamp'],
                                'short' => true
                            ]
                        ]
                    ]
                ]
            ];

            $client = new \GuzzleHttp\Client();
            $client->post($this->slackWebhook, [
                'json' => $payload
            ]);
        } catch (Exception $e) {
            Log::error('Failed to send Slack alert', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Format alert message
     */
    protected function formatAlertMessage($alertData)
    {
        $message = "Sync Health Alert\n";
        $message .= "Status: {$alertData['status']}\n";
        $message .= "Timestamp: {$alertData['timestamp']}\n\n";
        $message .= "Health Checks:\n";

        foreach ($alertData['checks'] as $checkName => $check) {
            $message .= "- {$checkName}: {$check['status']}\n";
        }

        return $message;
    }

    /**
     * Get sync statistics
     */
    public function getSyncStatistics($days = 7)
    {
        $since = now()->subDays($days);

        $stats = SyncLog::where('sync_timestamp', '>=', $since)
            ->selectRaw('
                sync_type,
                status,
                COUNT(*) as count,
                AVG(sync_duration) as avg_duration,
                MAX(sync_duration) as max_duration,
                MIN(sync_duration) as min_duration
            ')
            ->groupBy('sync_type', 'status')
            ->get();

        $totalSyncs = $stats->sum('count');
        $successfulSyncs = $stats->where('status', SyncLog::STATUS_SUCCESS)->sum('count');
        $failedSyncs = $stats->where('status', SyncLog::STATUS_FAILED)->sum('count');

        return [
            'period_days' => $days,
            'total_syncs' => $totalSyncs,
            'successful_syncs' => $successfulSyncs,
            'failed_syncs' => $failedSyncs,
            'success_rate' => $totalSyncs > 0 ? round(($successfulSyncs / $totalSyncs) * 100, 2) : 0,
            'average_duration_ms' => round($stats->avg('avg_duration') ?? 0, 2),
            'max_duration_ms' => round($stats->max('max_duration') ?? 0, 2),
            'min_duration_ms' => round($stats->min('min_duration') ?? 0, 2),
            'breakdown' => $stats->toArray()
        ];
    }

    /**
     * Get performance metrics
     */
    public function getPerformanceMetrics($hours = 24)
    {
        $since = now()->subHours($hours);

        $metrics = SyncLog::where('sync_timestamp', '>=', $since)
            ->where('status', SyncLog::STATUS_SUCCESS)
            ->selectRaw('
                DATE(sync_timestamp) as date,
                HOUR(sync_timestamp) as hour,
                COUNT(*) as sync_count,
                AVG(sync_duration) as avg_duration,
                MAX(sync_duration) as max_duration
            ')
            ->groupBy('date', 'hour')
            ->orderBy('date', 'desc')
            ->orderBy('hour', 'desc')
            ->get();

        return [
            'period_hours' => $hours,
            'metrics' => $metrics->toArray(),
            'summary' => [
                'total_syncs' => $metrics->sum('sync_count'),
                'average_duration' => round($metrics->avg('avg_duration') ?? 0, 2),
                'peak_duration' => round($metrics->max('max_duration') ?? 0, 2)
            ]
        ];
    }

    /**
     * Clean up old logs
     */
    public function cleanupOldLogs($days = 30)
    {
        $cutoffDate = now()->subDays($days);

        $deletedCount = SyncLog::where('sync_timestamp', '<', $cutoffDate)
            ->delete();

        Log::info("Cleaned up {$deletedCount} old sync logs older than {$days} days");

        return $deletedCount;
    }

    /**
     * Get sync health dashboard data
     */
    public function getDashboardData()
    {
        return [
            'health_status' => $this->getSyncHealthStatus(),
            'statistics' => $this->getSyncStatistics(7),
            'performance' => $this->getPerformanceMetrics(24),
            'recent_errors' => $this->getRecentErrors(10),
            'circuit_breaker_status' => app(SyncErrorHandler::class)->getCircuitBreakerStatus()
        ];
    }

    /**
     * Get recent errors
     */
    protected function getRecentErrors($limit = 10)
    {
        return SyncLog::where('status', SyncLog::STATUS_FAILED)
            ->latest('sync_timestamp')
            ->limit($limit)
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'sync_type' => $log->sync_type,
                    'entity_type' => $log->entity_type,
                    'error' => $log->error_message,
                    'timestamp' => $log->sync_timestamp
                ];
            });
    }
}
