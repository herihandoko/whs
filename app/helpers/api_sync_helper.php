<?php

/**
 * REST API Sync Helper Functions
 */

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Test koneksi ke HO server
 */
function testHOServerConnection($hoBaseUrl, $apiToken)
{
    try {
        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])
            ->get($hoBaseUrl . '/api/sync/health');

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
function getMasterDataFromHO($hoBaseUrl, $apiToken, $siteId = null)
{
    $url = $hoBaseUrl . '/api/sync/master-data';
    if ($siteId) {
        $url .= '/' . $siteId;
    }

    try {
        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])
            ->get($url);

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
 * Send transactions ke HO
 */
function sendTransactionsToHO($hoBaseUrl, $apiToken, $transactions, $siteId)
{
    $url = $hoBaseUrl . '/api/sync/transactions';

    $data = [
        'site_id' => $siteId,
        'transactions' => $transactions,
        'sync_timestamp' => now()->toISOString()
    ];

    try {
        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])
            ->post($url, $data);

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
 * Send inventory ke HO
 */
function sendInventoryToHO($hoBaseUrl, $apiToken, $inventory, $siteId)
{
    $url = $hoBaseUrl . '/api/sync/inventory';

    $data = [
        'site_id' => $siteId,
        'inventory' => $inventory,
        'sync_timestamp' => now()->toISOString()
    ];

    try {
        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])
            ->post($url, $data);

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
 * Complete bidirectional sync
 */
function completeSyncWithHO($hoBaseUrl, $apiToken, $siteId, $lastSyncTime = null, $sendTransactions = [], $sendInventory = [])
{
    $url = $hoBaseUrl . '/api/sync/sync-all';

    $data = [
        'site_id' => $siteId,
        'last_sync_time' => $lastSyncTime,
        'send_transactions' => $sendTransactions,
        'send_inventory' => $sendInventory,
        'sync_timestamp' => now()->toISOString()
    ];

    try {
        $response = Http::timeout(60)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])
            ->post($url, $data);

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
 * Get sync status
 */
function getSyncStatus($hoBaseUrl, $apiToken)
{
    $url = $hoBaseUrl . '/api/sync/monitor/status';

    try {
        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])
            ->get($url);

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
