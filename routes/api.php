<?php
/**
 * HO SERVER API ROUTES
 *
 * Copy isi file ini ke HO server di: routes/api.php
 */

use Illuminate\Http\Request;
use App\Http\Controllers\SyncController;

Route::prefix('sync')->group(function () {
    Route::get('/health', [SyncController::class, 'health']);
    Route::post('/transactions', [SyncController::class, 'receiveTransactions']);
    Route::get('/transactions', [SyncController::class, 'fetchTransactions']);
});
