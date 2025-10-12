<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SyncController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| Sync API Routes
|--------------------------------------------------------------------------
|
| API endpoints for data synchronization between HO and Sites
| All routes are protected with authentication and rate limiting
|
*/

Route::prefix('api/sync')->middleware([
    'auth:sanctum',
    'throttle:60,1', // 60 requests per minute
    'sync.api' // Custom middleware for sync API
])->group(function () {

    // Master data endpoints
    Route::get('/master-data', [SyncController::class, 'getMasterData']);
    Route::get('/master-data/{site_id}', [SyncController::class, 'getMasterData']);

    // Transaction endpoints
    Route::post('/transactions', [SyncController::class, 'receiveTransactions']);
    Route::get('/transactions/{site_id}', [SyncController::class, 'getTransactionsForSite']);

    // Inventory endpoints
    Route::post('/inventory', [SyncController::class, 'receiveInventory']);
    Route::get('/inventory/{site_id}', [SyncController::class, 'getInventoryForSite']);

    // Health check endpoint
    Route::get('/health', [SyncController::class, 'healthCheck']);

    // Single bidirectional sync endpoint
    Route::post('/sync-all', [SyncController::class, 'syncAllData']);
});

/*
|--------------------------------------------------------------------------
| Sync API Routes with Higher Rate Limits
|--------------------------------------------------------------------------
|
| For bulk operations that might need higher rate limits
|
*/

Route::prefix('api/sync/bulk')->middleware([
    'auth:sanctum',
    'throttle:10,1', // 10 requests per minute for bulk operations
    'sync.api'
])->group(function () {

    // Bulk master data sync
    Route::post('/master-data', [SyncController::class, 'bulkMasterDataSync']);

    // Bulk transaction sync
    Route::post('/transactions', [SyncController::class, 'bulkTransactionSync']);

    // Bulk inventory sync
    Route::post('/inventory', [SyncController::class, 'bulkInventorySync']);
});

/*
|--------------------------------------------------------------------------
| Sync API Routes for Monitoring
|--------------------------------------------------------------------------
|
| For monitoring and status checking
|
*/

Route::prefix('api/sync/monitor')->middleware([
    'auth:sanctum',
    'throttle:120,1', // 120 requests per minute for monitoring
    'sync.api'
])->group(function () {

    // Sync status
    Route::get('/status', [SyncController::class, 'getSyncStatus']);

    // Sync statistics
    Route::get('/statistics', [SyncController::class, 'getSyncStatistics']);

    // Sync logs
    Route::get('/logs', [SyncController::class, 'getSyncLogs']);

    // Sync conflicts
    Route::get('/conflicts', [SyncController::class, 'getSyncConflicts']);
});
