<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SyncLog;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\TimeoutException;

class ApiSyncService
{
    protected $hoBaseUrl;
    protected $apiToken;
    protected $timeout;
    protected $retryAttempts;
    protected $retryDelay;
    protected $rateLimit;

    public function __construct()
    {
        $this->hoBaseUrl = config('sync.ho_api_url');
        $this->apiToken = config('sync.api_token');
        $this->timeout = config('sync.timeout', 30);
        $this->retryAttempts = config('sync.retry_attempts', 3);
        $this->retryDelay = config('sync.retry_delay', 5);
        $this->rateLimit = config('sync.rate_limit', 60);
    }

    /**
     * Sync master data from HO via API with comprehensive error handling
     */
    public function syncMasterDataFromHO($siteId = null, $lastSyncTime = null)
    {
        $startTime = microtime(true);
        $syncLogId = null;

        try {
            // Create initial sync log
            $syncLogId = $this->createSyncLog(
                SyncLog::TYPE_MASTER_DATA,
                'master_data',
                0,
                SyncLog::ACTION_SYNC,
                SyncLog::DIRECTION_HO_TO_SITE,
                ['site_id' => $siteId, 'last_sync_time' => $lastSyncTime],
                $siteId
            );

            // Check connectivity first
            $connectivity = $this->checkConnectivity();
            if (!$connectivity['success']) {
                throw new Exception("Connectivity check failed: " . $connectivity['error']);
            }

            // Prepare request parameters
            $params = [];
            if ($lastSyncTime) {
                $params['last_sync_time'] = $lastSyncTime;
            }

            // Make API request with retry mechanism
            $response = $this->makeApiRequest(
                'GET',
                '/api/sync/master-data/' . ($siteId ?? 'all'),
                $params
            );

            if ($response['success']) {
                $data = $response['data'];
                $recordsProcessed = $this->processMasterData($data['data'], $siteId);

                $duration = round((microtime(true) - $startTime) * 1000);

                // Update sync log with success
                $this->updateSyncLog($syncLogId, SyncLog::STATUS_SUCCESS, [
                    'records_processed' => $recordsProcessed,
                    'duration_ms' => $duration,
                    'api_response' => $data
                ]);

                return [
                    'success' => true,
                    'data' => $data,
                    'records_processed' => $recordsProcessed,
                    'duration_ms' => $duration
                ];
            } else {
                throw new Exception($response['error']);
            }

        } catch (Exception $e) {
            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log with failure
            if ($syncLogId) {
                $this->updateSyncLog($syncLogId, SyncLog::STATUS_FAILED, [
                    'error' => $e->getMessage(),
                    'duration_ms' => $duration
                ]);
            }

            Log::error('Master data sync failed', [
                'site_id' => $siteId,
                'error' => $e->getMessage(),
                'duration_ms' => $duration,
                'sync_log_id' => $syncLogId
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ];
        }
    }

    /**
     * Send transactions to HO via API with comprehensive error handling
     */
    public function sendTransactionsToHO($transactions, $siteId)
    {
        $startTime = microtime(true);
        $syncLogId = null;

        try {
            // Create initial sync log
            $syncLogId = $this->createSyncLog(
                SyncLog::TYPE_TRANSACTION,
                'transactions',
                0,
                SyncLog::ACTION_SYNC,
                SyncLog::DIRECTION_SITE_TO_HO,
                ['site_id' => $siteId, 'transaction_count' => count($transactions)],
                $siteId
            );

            // Check connectivity first
            $connectivity = $this->checkConnectivity();
            if (!$connectivity['success']) {
                throw new Exception("Connectivity check failed: " . $connectivity['error']);
            }

            // Validate transactions
            $this->validateTransactions($transactions);

            // Make API request with retry mechanism
            $response = $this->makeApiRequest(
                'POST',
                '/api/sync/transactions',
                [
                    'site_id' => $siteId,
                    'transactions' => $transactions,
                    'sync_timestamp' => now()
                ]
            );

            if ($response['success']) {
                $data = $response['data'];

                $duration = round((microtime(true) - $startTime) * 1000);

                // Update sync log with success
                $this->updateSyncLog($syncLogId, SyncLog::STATUS_SUCCESS, [
                    'records_processed' => $data['processed'],
                    'errors_count' => count($data['errors'] ?? []),
                    'duration_ms' => $duration,
                    'api_response' => $data
                ]);

                return [
                    'success' => true,
                    'data' => $data,
                    'records_processed' => $data['processed'],
                    'errors' => $data['errors'] ?? [],
                    'duration_ms' => $duration
                ];
            } else {
                throw new Exception($response['error']);
            }

        } catch (Exception $e) {
            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log with failure
            if ($syncLogId) {
                $this->updateSyncLog($syncLogId, SyncLog::STATUS_FAILED, [
                    'error' => $e->getMessage(),
                    'duration_ms' => $duration
                ]);
            }

            Log::error('Transaction sync failed', [
                'site_id' => $siteId,
                'transaction_count' => count($transactions),
                'error' => $e->getMessage(),
                'duration_ms' => $duration,
                'sync_log_id' => $syncLogId
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ];
        }
    }

    /**
     * Sync inventory with HO via API with comprehensive error handling
     */
    public function syncInventoryWithHO($inventory, $siteId)
    {
        $startTime = microtime(true);
        $syncLogId = null;

        try {
            // Create initial sync log
            $syncLogId = $this->createSyncLog(
                SyncLog::TYPE_INVENTORY,
                'inventory',
                0,
                SyncLog::ACTION_SYNC,
                SyncLog::DIRECTION_BIDIRECTIONAL,
                ['site_id' => $siteId, 'inventory_count' => count($inventory)],
                $siteId
            );

            // Check connectivity first
            $connectivity = $this->checkConnectivity();
            if (!$connectivity['success']) {
                throw new Exception("Connectivity check failed: " . $connectivity['error']);
            }

            // Validate inventory data
            $this->validateInventoryData($inventory);

            // Make API request with retry mechanism
            $response = $this->makeApiRequest(
                'POST',
                '/api/sync/inventory',
                [
                    'site_id' => $siteId,
                    'inventory' => $inventory,
                    'sync_timestamp' => now()
                ]
            );

            if ($response['success']) {
                $data = $response['data'];

                $duration = round((microtime(true) - $startTime) * 1000);

                // Update sync log with success
                $this->updateSyncLog($syncLogId, SyncLog::STATUS_SUCCESS, [
                    'records_processed' => $data['processed'],
                    'errors_count' => count($data['errors'] ?? []),
                    'duration_ms' => $duration,
                    'api_response' => $data
                ]);

                return [
                    'success' => true,
                    'data' => $data,
                    'records_processed' => $data['processed'],
                    'errors' => $data['errors'] ?? [],
                    'duration_ms' => $duration
                ];
            } else {
                throw new Exception($response['error']);
            }

        } catch (Exception $e) {
            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log with failure
            if ($syncLogId) {
                $this->updateSyncLog($syncLogId, SyncLog::STATUS_FAILED, [
                    'error' => $e->getMessage(),
                    'duration_ms' => $duration
                ]);
            }

            Log::error('Inventory sync failed', [
                'site_id' => $siteId,
                'inventory_count' => count($inventory),
                'error' => $e->getMessage(),
                'duration_ms' => $duration,
                'sync_log_id' => $syncLogId
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ];
        }
    }

    /**
     * Check HO server health with comprehensive error handling
     */
    public function checkHOServerHealth()
    {
        try {
            $response = $this->makeApiRequest('GET', '/api/sync/health');

            return [
                'success' => $response['success'],
                'status' => $response['status'] ?? null,
                'data' => $response['data'] ?? null,
                'error' => $response['error'] ?? null
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Check connectivity with multiple endpoints
     */
    public function checkConnectivity()
    {
        $endpoints = [
            'ho_server' => $this->hoBaseUrl . '/api/sync/health',
            'google' => 'https://www.google.com',
            'cloudflare' => 'https://www.cloudflare.com'
        ];

        $results = [];
        $isConnected = false;

        foreach ($endpoints as $name => $url) {
            try {
                $response = Http::timeout(10)->get($url);
                $results[$name] = [
                    'success' => $response->successful(),
                    'status' => $response->status(),
                    'duration_ms' => $response->transferStats?->getHandlerStat('total_time') * 1000 ?? 0
                ];

                if ($response->successful()) {
                    $isConnected = true;
                }
            } catch (Exception $e) {
                $results[$name] = [
                    'success' => false,
                    'error' => $e->getMessage()
                ];
            }
        }

        return [
            'success' => $isConnected,
            'results' => $results,
            'timestamp' => now()
        ];
    }

    /**
     * Make API request with retry mechanism and comprehensive error handling
     */
    protected function makeApiRequest($method, $endpoint, $data = [])
    {
        $attempt = 0;
        $lastError = null;

        while ($attempt < $this->retryAttempts) {
            try {
                $attempt++;

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'User-Agent' => 'WMS-Sync-Client/1.0'
                ])
                ->timeout($this->timeout)
                ->retry($this->retryAttempts, $this->retryDelay * 1000)
                ->$method($this->hoBaseUrl . $endpoint, $data);

                if ($response->successful()) {
                    return [
                        'success' => true,
                        'data' => $response->json(),
                        'status' => $response->status(),
                        'attempt' => $attempt
                    ];
                } else {
                    $lastError = "HTTP {$response->status()}: " . $response->body();

                    // Handle specific HTTP status codes
                    switch ($response->status()) {
                        case 401:
                            throw new Exception("Authentication failed. Check API token.");
                        case 403:
                            throw new Exception("Access forbidden. Check API permissions.");
                        case 404:
                            throw new Exception("API endpoint not found: {$endpoint}");
                        case 429:
                            throw new Exception("Rate limit exceeded. Please wait before retrying.");
                        case 500:
                            throw new Exception("Internal server error on HO server.");
                        case 502:
                        case 503:
                        case 504:
                            throw new Exception("HO server is temporarily unavailable.");
                        default:
                            throw new Exception("API request failed: {$lastError}");
                    }
                }

            } catch (ConnectionException $e) {
                $lastError = "Connection failed: " . $e->getMessage();
                Log::warning("API connection attempt {$attempt} failed", [
                    'endpoint' => $endpoint,
                    'error' => $e->getMessage()
                ]);

                if ($attempt >= $this->retryAttempts) {
                    throw new Exception("Connection failed after {$this->retryAttempts} attempts: {$lastError}");
                }

                // Wait before retry
                sleep($this->retryDelay);

            } catch (TimeoutException $e) {
                $lastError = "Request timeout: " . $e->getMessage();
                Log::warning("API timeout attempt {$attempt}", [
                    'endpoint' => $endpoint,
                    'timeout' => $this->timeout
                ]);

                if ($attempt >= $this->retryAttempts) {
                    throw new Exception("Request timeout after {$this->retryAttempts} attempts: {$lastError}");
                }

                // Wait before retry
                sleep($this->retryDelay);

            } catch (RequestException $e) {
                $lastError = "Request failed: " . $e->getMessage();
                Log::warning("API request attempt {$attempt} failed", [
                    'endpoint' => $endpoint,
                    'error' => $e->getMessage()
                ]);

                if ($attempt >= $this->retryAttempts) {
                    throw new Exception("Request failed after {$this->retryAttempts} attempts: {$lastError}");
                }

                // Wait before retry
                sleep($this->retryDelay);

            } catch (Exception $e) {
                $lastError = $e->getMessage();
                throw $e; // Re-throw non-retryable exceptions
            }
        }

        throw new Exception("API request failed after {$this->retryAttempts} attempts: {$lastError}");
    }

    /**
     * Process master data from HO
     */
    protected function processMasterData($data, $siteId)
    {
        $processed = 0;
        $errors = [];

        foreach ($data as $type => $items) {
            foreach ($items as $item) {
                try {
                    $this->updateLocalMasterData($type, $item, $siteId);
                    $processed++;
                } catch (Exception $e) {
                    $errors[] = [
                        'type' => $type,
                        'id' => $item['id'] ?? 'unknown',
                        'error' => $e->getMessage()
                    ];
                    Log::error("Failed to process master data item", [
                        'type' => $type,
                        'id' => $item['id'] ?? 'unknown',
                        'error' => $e->getMessage()
                    ]);
                }
            }
        }

        if (!empty($errors)) {
            Log::warning("Master data processing had errors", [
                'processed' => $processed,
                'errors' => $errors
            ]);
        }

        return $processed;
    }

    /**
     * Update local master data with error handling
     */
    protected function updateLocalMasterData($type, $item, $siteId)
    {
        $modelClass = $this->getModelClass($type);

        if (!$modelClass) {
            throw new Exception("Unknown model class for type: {$type}");
        }

        try {
            $entity = $modelClass::updateOrCreate(
                ['id' => $item['id']],
                $item
            );

            // Create sync log for individual item
            $this->createSyncLog(
                SyncLog::TYPE_MASTER_DATA,
                $type,
                $entity->id,
                SyncLog::ACTION_SYNC,
                SyncLog::DIRECTION_HO_TO_SITE,
                $item,
                $siteId
            );

        } catch (Exception $e) {
            Log::error("Failed to update local master data", [
                'type' => $type,
                'id' => $item['id'] ?? 'unknown',
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Validate transactions before sending
     */
    protected function validateTransactions($transactions)
    {
        if (empty($transactions)) {
            throw new Exception("No transactions to sync");
        }

        foreach ($transactions as $transaction) {
            if (!isset($transaction['type']) || !isset($transaction['id']) || !isset($transaction['data'])) {
                throw new Exception("Invalid transaction format: missing required fields");
            }

            if (!in_array($transaction['type'], ['order_lists', 'purchase_orders', 'delivery_orders', 'stock_opnames'])) {
                throw new Exception("Invalid transaction type: {$transaction['type']}");
            }
        }
    }

    /**
     * Validate inventory data before sending
     */
    protected function validateInventoryData($inventory)
    {
        if (empty($inventory)) {
            throw new Exception("No inventory data to sync");
        }

        foreach ($inventory as $item) {
            if (!isset($item['id'])) {
                throw new Exception("Invalid inventory item: missing ID");
            }
        }
    }

    /**
     * Get model class for sync type
     */
    protected function getModelClass($type)
    {
        $modelMap = [
            'lokasi' => \App\Models\MasterDataLokasi::class,
            'spareparts' => \App\Models\Sparepart::class,
            'suppliers' => \App\Models\MasterSupplier::class,
            'users' => \App\Models\User::class,
        ];

        return $modelMap[$type] ?? null;
    }

    /**
     * Create sync log entry
     */
    protected function createSyncLog($syncType, $entityType, $entityId, $action, $direction, $data, $siteId = null)
    {
        return SyncLog::create([
            'sync_type' => $syncType,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'action' => $action,
            'status' => SyncLog::STATUS_PENDING,
            'sync_direction' => $direction,
            'data_payload' => $data,
            'site_id' => $siteId,
            'ho_id' => 1,
            'sync_timestamp' => now()
        ]);
    }

    /**
     * Update sync log entry
     */
    protected function updateSyncLog($syncLogId, $status, $additionalData = [])
    {
        $syncLog = SyncLog::find($syncLogId);
        if ($syncLog) {
            $syncLog->update(array_merge([
                'status' => $status,
                'sync_timestamp' => now()
            ], $additionalData));
        }
    }

    /**
     * Get sync statistics
     */
    public function getSyncStatistics($siteId = null, $days = 7)
    {
        $query = SyncLog::where('sync_timestamp', '>=', now()->subDays($days));

        if ($siteId) {
            $query->where('site_id', $siteId);
        }

        $stats = $query->selectRaw('
            sync_type,
            status,
            COUNT(*) as count,
            AVG(sync_duration) as avg_duration,
            MAX(sync_timestamp) as last_sync
        ')
        ->groupBy('sync_type', 'status')
        ->get();

        return [
            'total_syncs' => $stats->sum('count'),
            'successful_syncs' => $stats->where('status', SyncLog::STATUS_SUCCESS)->sum('count'),
            'failed_syncs' => $stats->where('status', SyncLog::STATUS_FAILED)->sum('count'),
            'pending_syncs' => $stats->where('status', SyncLog::STATUS_PENDING)->sum('count'),
            'average_duration' => $stats->avg('avg_duration'),
            'last_sync' => $stats->max('last_sync'),
            'breakdown' => $stats->toArray()
        ];
    }
}
