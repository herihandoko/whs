<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ConnectivityService
{
    /**
     * Check internet connectivity
     */
    public function checkInternetConnectivity(): bool
    {
        try {
            $response = Http::timeout(10)->get('https://www.google.com');
            return $response->successful();
        } catch (\Exception $e) {
            Log::warning('Internet connectivity check failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check HO server connectivity
     */
    public function checkHOServerConnectivity(): bool
    {
        try {
            $hoUrl = config('sync.ho_api_url');
            if (!$hoUrl) {
                return false;
            }

            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . config('sync.api_token'),
                    'Accept' => 'application/json'
                ])
                ->get($hoUrl . '/api/sync/health');

            return $response->successful();
        } catch (\Exception $e) {
            Log::warning('HO server connectivity check failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check overall connectivity
     */
    public function checkOverallConnectivity(): array
    {
        $internet = $this->checkInternetConnectivity();
        $hoServer = $this->checkHOServerConnectivity();

        return [
            'internet' => $internet,
            'ho_server' => $hoServer,
            'overall' => $internet && $hoServer
        ];
    }

    /**
     * Get connectivity status with details
     */
    public function getConnectivityStatus(): array
    {
        $status = $this->checkOverallConnectivity();

        return [
            'status' => $status,
            'timestamp' => now()->toISOString(),
            'ho_url' => config('sync.ho_api_url'),
            'timeout' => config('sync.timeout', 30)
        ];
    }
}
