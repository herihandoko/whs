<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Exception;

class SyncErrorHandler
{
    protected $maxRetries;
    protected $retryDelay;
    protected $exponentialBackoff;
    protected $maxBackoffDelay;
    protected $circuitBreakerThreshold;
    protected $circuitBreakerTimeout;

    public function __construct()
    {
        $this->maxRetries = config('sync.error_handling.max_retries', 3);
        $this->retryDelay = config('sync.error_handling.retry_delay', 5);
        $this->exponentialBackoff = config('sync.error_handling.exponential_backoff', true);
        $this->maxBackoffDelay = config('sync.error_handling.max_backoff_delay', 300);
        $this->circuitBreakerThreshold = config('sync.error_handling.circuit_breaker_threshold', 5);
        $this->circuitBreakerTimeout = config('sync.error_handling.circuit_breaker_timeout', 600);
    }

    /**
     * Handle sync error with retry logic
     */
    public function handleError($error, $context = [], $retryCount = 0)
    {
        $errorType = $this->classifyError($error);
        $shouldRetry = $this->shouldRetry($errorType, $retryCount);

        // Log error
        $this->logError($error, $context, $errorType);

        if ($shouldRetry) {
            $delay = $this->calculateRetryDelay($retryCount);

            return [
                'should_retry' => true,
                'delay_seconds' => $delay,
                'error_type' => $errorType,
                'retry_count' => $retryCount + 1
            ];
        }

        return [
            'should_retry' => false,
            'error_type' => $errorType,
            'retry_count' => $retryCount,
            'final_error' => $error
        ];
    }

    /**
     * Check if circuit breaker is open
     */
    public function isCircuitBreakerOpen($service)
    {
        $key = "circuit_breaker:{$service}";
        $status = Cache::get($key);

        if (!$status) {
            return false;
        }

        if ($status['state'] === 'open') {
            $now = now();
            $openedAt = Carbon::parse($status['opened_at']);

            // Check if timeout has passed
            if ($now->diffInSeconds($openedAt) >= $this->circuitBreakerTimeout) {
                // Move to half-open state
                $this->setCircuitBreakerState($service, 'half-open');
                return false;
            }

            return true;
        }

        return false;
    }

    /**
     * Record failure for circuit breaker
     */
    public function recordFailure($service, $error)
    {
        $key = "circuit_breaker:{$service}";
        $status = Cache::get($key, [
            'state' => 'closed',
            'failure_count' => 0,
            'last_failure' => null
        ]);

        $status['failure_count']++;
        $status['last_failure'] = now();

        // Check if threshold is reached
        if ($status['failure_count'] >= $this->circuitBreakerThreshold) {
            $this->setCircuitBreakerState($service, 'open');
        } else {
            Cache::put($key, $status, 3600); // 1 hour
        }
    }

    /**
     * Record success for circuit breaker
     */
    public function recordSuccess($service)
    {
        $key = "circuit_breaker:{$service}";
        $status = Cache::get($key);

        if ($status && $status['state'] === 'half-open') {
            // Reset circuit breaker
            Cache::forget($key);
        }
    }

    /**
     * Classify error type
     */
    protected function classifyError($error)
    {
        $errorMessage = $error instanceof Exception ? $error->getMessage() : $error;

        // Network errors
        if (strpos($errorMessage, 'Connection') !== false ||
            strpos($errorMessage, 'timeout') !== false ||
            strpos($errorMessage, 'DNS') !== false) {
            return 'network';
        }

        // Authentication errors
        if (strpos($errorMessage, '401') !== false ||
            strpos($errorMessage, 'Unauthorized') !== false ||
            strpos($errorMessage, 'Authentication') !== false) {
            return 'authentication';
        }

        // Rate limiting errors
        if (strpos($errorMessage, '429') !== false ||
            strpos($errorMessage, 'Rate limit') !== false) {
            return 'rate_limit';
        }

        // Server errors
        if (strpos($errorMessage, '500') !== false ||
            strpos($errorMessage, '502') !== false ||
            strpos($errorMessage, '503') !== false ||
            strpos($errorMessage, '504') !== false) {
            return 'server';
        }

        // Data validation errors
        if (strpos($errorMessage, '422') !== false ||
            strpos($errorMessage, 'validation') !== false) {
            return 'validation';
        }

        // Default to unknown
        return 'unknown';
    }

    /**
     * Determine if error should be retried
     */
    protected function shouldRetry($errorType, $retryCount)
    {
        // Don't retry if max retries reached
        if ($retryCount >= $this->maxRetries) {
            return false;
        }

        // Don't retry authentication errors
        if ($errorType === 'authentication') {
            return false;
        }

        // Don't retry validation errors
        if ($errorType === 'validation') {
            return false;
        }

        // Retry network, server, and rate limit errors
        return in_array($errorType, ['network', 'server', 'rate_limit', 'unknown']);
    }

    /**
     * Calculate retry delay
     */
    protected function calculateRetryDelay($retryCount)
    {
        if (!$this->exponentialBackoff) {
            return $this->retryDelay;
        }

        $delay = $this->retryDelay * pow(2, $retryCount);

        return min($delay, $this->maxBackoffDelay);
    }

    /**
     * Set circuit breaker state
     */
    protected function setCircuitBreakerState($service, $state)
    {
        $key = "circuit_breaker:{$service}";

        $status = [
            'state' => $state,
            'opened_at' => now(),
            'failure_count' => 0
        ];

        Cache::put($key, $status, 3600); // 1 hour
    }

    /**
     * Log error with context
     */
    protected function logError($error, $context, $errorType)
    {
        $logData = [
            'error_type' => $errorType,
            'error_message' => $error instanceof Exception ? $error->getMessage() : $error,
            'context' => $context,
            'timestamp' => now()
        ];

        if ($error instanceof Exception) {
            $logData['trace'] = $error->getTraceAsString();
        }

        Log::error('Sync error occurred', $logData);
    }

    /**
     * Get error statistics
     */
    public function getErrorStatistics($hours = 24)
    {
        $since = now()->subHours($hours);

        // This would typically query from a logs table or monitoring system
        // For now, return mock data
        return [
            'total_errors' => 0,
            'error_types' => [],
            'most_common_error' => null,
            'error_rate' => 0.0
        ];
    }

    /**
     * Get circuit breaker status
     */
    public function getCircuitBreakerStatus()
    {
        $services = ['ho_api', 'database', 'cache'];
        $status = [];

        foreach ($services as $service) {
            $key = "circuit_breaker:{$service}";
            $circuitStatus = Cache::get($key);

            $status[$service] = [
                'state' => $circuitStatus['state'] ?? 'closed',
                'failure_count' => $circuitStatus['failure_count'] ?? 0,
                'last_failure' => $circuitStatus['last_failure'] ?? null
            ];
        }

        return $status;
    }

    /**
     * Reset circuit breaker for service
     */
    public function resetCircuitBreaker($service)
    {
        $key = "circuit_breaker:{$service}";
        Cache::forget($key);

        Log::info("Circuit breaker reset for service: {$service}");
    }

    /**
     * Get retry recommendations
     */
    public function getRetryRecommendations($errorType, $retryCount)
    {
        $recommendations = [];

        switch ($errorType) {
            case 'network':
                $recommendations[] = 'Check network connectivity';
                $recommendations[] = 'Verify HO server is accessible';
                $recommendations[] = 'Check firewall settings';
                break;

            case 'rate_limit':
                $recommendations[] = 'Reduce sync frequency';
                $recommendations[] = 'Implement exponential backoff';
                $recommendations[] = 'Contact HO admin to increase rate limits';
                break;

            case 'server':
                $recommendations[] = 'Check HO server status';
                $recommendations[] = 'Verify server resources';
                $recommendations[] = 'Contact HO admin';
                break;

            case 'authentication':
                $recommendations[] = 'Check API token validity';
                $recommendations[] = 'Verify token permissions';
                $recommendations[] = 'Contact HO admin for new token';
                break;

            default:
                $recommendations[] = 'Check logs for more details';
                $recommendations[] = 'Contact system administrator';
        }

        return $recommendations;
    }
}
