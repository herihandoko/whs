<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class RestApiSyncService
{
    protected $hoBaseUrl;
    protected $apiToken;
    protected $timeout;
    protected $retryAttempts;

    public function __construct()
    {
        $this->hoBaseUrl = config('sync.ho_api_url', 'https://wms.test');
        $this->apiToken = config('sync.api_token');
        $this->timeout = config('sync.timeout', 30);
        $this->retryAttempts = config('sync.retry_attempts', 3);
    }

    /**
     * Test koneksi ke HO server
     */
    public function testConnection()
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ])
                ->get($this->hoBaseUrl . '/api/sync/health');

            return [
                'success' => $response->successful(),
                'status' => $response->status(),
                'data' => $response->json(),
                'error' => $response->successful() ? null : $response->body()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get master data dari HO
     */
    public function getMasterData($siteId = null, $lastSyncTime = null)
    {
        $url = $this->hoBaseUrl . '/api/sync/master-data';
        if ($siteId) {
            $url .= '/' . $siteId;
        }

        $params = [];
        if ($lastSyncTime) {
            $params['last_sync_time'] = $lastSyncTime;
        }

        return $this->makeRequest('GET', $url, $params);
    }

    /**
     * Send transactions ke HO
     */
    public function sendTransactions($transactions, $siteId)
    {
        $url = $this->hoBaseUrl . '/api/sync/transactions';

        $data = [
            'site_id' => $siteId,
            'transactions' => $transactions,
            'sync_timestamp' => now()->toISOString()
        ];

        return $this->makeRequest('POST', $url, $data);
    }

    /**
     * Send inventory ke HO
     */
    public function sendInventory($inventory, $siteId)
    {
        $url = $this->hoBaseUrl . '/api/sync/inventory';

        $data = [
            'site_id' => $siteId,
            'inventory' => $inventory,
            'sync_timestamp' => now()->toISOString()
        ];

        return $this->makeRequest('POST', $url, $data);
    }

    /**
     * Complete bidirectional sync
     */
    public function syncAllData($siteId, $lastSyncTime = null, $sendTransactions = [], $sendInventory = [])
    {
        $url = $this->hoBaseUrl . '/api/sync/sync-all';

        $data = [
            'site_id' => $siteId,
            'last_sync_time' => $lastSyncTime,
            'send_transactions' => $sendTransactions,
            'send_inventory' => $sendInventory,
            'sync_timestamp' => now()->toISOString()
        ];

        return $this->makeRequest('POST', $url, $data);
    }

    /**
     * Get sync status
     */
    public function getSyncStatus()
    {
        $url = $this->hoBaseUrl . '/api/sync/monitor/status';
        return $this->makeRequest('GET', $url);
    }

    /**
     * Get sync statistics
     */
    public function getSyncStatistics()
    {
        $url = $this->hoBaseUrl . '/api/sync/monitor/statistics';
        return $this->makeRequest('GET', $url);
    }

    /**
     * Make HTTP request dengan retry mechanism
     */
    protected function makeRequest($method, $url, $data = null, $attempt = 1)
    {
        try {
            $request = Http::timeout($this->timeout)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiToken,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ]);

            if ($method === 'GET') {
                $response = $request->get($url, $data);
            } else {
                $response = $request->$method($url, $data);
            }

            $result = [
                'success' => $response->successful(),
                'status' => $response->status(),
                'data' => $response->json(),
                'duration_ms' => $response->transferStats?->getHandlerStat('total_time') * 1000
            ];

            if (!$response->successful()) {
                $result['error'] = $response->body();

                // Retry jika gagal dan belum mencapai max attempts
                if ($attempt < $this->retryAttempts) {
                    Log::warning("API request failed, retrying...", [
                        'url' => $url,
                        'attempt' => $attempt,
                        'error' => $result['error']
                    ]);

                    sleep(pow(2, $attempt)); // Exponential backoff
                    return $this->makeRequest($method, $url, $data, $attempt + 1);
                }
            }

            return $result;

        } catch (\Exception $e) {
            Log::error("API request exception", [
                'url' => $url,
                'method' => $method,
                'error' => $e->getMessage(),
                'attempt' => $attempt
            ]);

            if ($attempt < $this->retryAttempts) {
                sleep(pow(2, $attempt));
                return $this->makeRequest($method, $url, $data, $attempt + 1);
            }

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}
