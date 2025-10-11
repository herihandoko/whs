<?php
/**
 * HO SERVER SETUP SCRIPT
 *
 * Script ini untuk setup API sync endpoints di HO server
 * Copy file ini ke HO server dan jalankan
 */

echo "🏢 HO SERVER SETUP SCRIPT\n";
echo "========================\n\n";

echo "📋 STEP 1: Install Laravel Sanctum\n";
echo "composer require laravel/sanctum\n";
echo "php artisan vendor:publish --provider=\"Laravel\\Sanctum\\SanctumServiceProvider\"\n";
echo "php artisan migrate\n\n";

echo "📋 STEP 2: Create SyncController\n";
echo "Copy app/Http/Controllers/SyncController.php to HO server\n\n";

echo "📋 STEP 3: Create API Routes\n";
echo "Add to routes/api.php:\n";
echo "Route::prefix('sync')->group(function () {\n";
echo "    Route::get('/health', [SyncController::class, 'health']);\n";
echo "    Route::post('/transactions', [SyncController::class, 'receiveTransactions']);\n";
echo "});\n\n";

echo "📋 STEP 4: Setup Environment\n";
echo "Add to .env:\n";
echo "SYNC_API_TOKEN=your_secure_token_here\n";
echo "SYNC_SITE_ID=19\n\n";

echo "📋 STEP 5: Test API\n";
echo "curl -X GET \"https://wms.test/api/sync/health\"\n";
echo "curl -X POST \"https://wms.test/api/sync/transactions\" \\\n";
echo "  -H \"Content-Type: application/json\" \\\n";
echo "  -H \"Authorization: Bearer your_secure_token_here\" \\\n";
echo "  -d '{\"site_id\": 19, \"transactions\": []}'\n\n";

echo "🎯 RESULT: HO server akan bisa menerima data dari SITE!\n";
