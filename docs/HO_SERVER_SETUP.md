# 🏢 HO SERVER SETUP GUIDE

## 📋 OVERVIEW

HO (Head Office) server perlu dikonfigurasi dengan API sync endpoints untuk menerima data dari SITE.

## 🔧 SETUP HO SERVER

### **1. Install API Sync Package di HO Server**

```bash
# Di HO server (https://wms.test)
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

### **2. Buat API Sync Controller**

**File: `app/Http/Controllers/SyncController.php`**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\OrderList;
use App\Models\PurchaseOrder;
use App\Models\DeliveryOrder;
use App\Models\StockOpname;

class SyncController extends Controller
{
    /**
     * Health check endpoint
     */
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'message' => 'HO Sync API is running',
            'timestamp' => now()
        ]);
    }

    /**
     * Receive transactions from SITE
     */
    public function receiveTransactions(Request $request): JsonResponse
    {
        try {
            $data = $request->validate([
                'site_id' => 'required|integer',
                'transactions' => 'required|array',
                'transactions.*.type' => 'required|string',
                'transactions.*.id' => 'required|integer',
                'transactions.*.data' => 'required|array'
            ]);

            $syncedCount = 0;
            $errors = [];

            foreach ($data['transactions'] as $transaction) {
                try {
                    $this->processTransaction($transaction);
                    $syncedCount++;
                } catch (\Exception $e) {
                    $errors[] = [
                        'type' => $transaction['type'],
                        'id' => $transaction['id'],
                        'error' => $e->getMessage()
                    ];
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => "Synced {$syncedCount} transactions",
                'synced_count' => $syncedCount,
                'errors' => $errors
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Process individual transaction
     */
    private function processTransaction(array $transaction): void
    {
        $type = $transaction['type'];
        $data = $transaction['data'];

        switch ($type) {
            case 'order_lists':
                $this->syncOrderList($data);
                break;
            case 'purchase_orders':
                $this->syncPurchaseOrder($data);
                break;
            case 'delivery_orders':
                $this->syncDeliveryOrder($data);
                break;
            case 'stock_opnames':
                $this->syncStockOpname($data);
                break;
            default:
                throw new \Exception("Unknown transaction type: {$type}");
        }
    }

    /**
     * Sync Order List
     */
    private function syncOrderList(array $data): void
    {
        OrderList::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Purchase Order
     */
    private function syncPurchaseOrder(array $data): void
    {
        PurchaseOrder::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Delivery Order
     */
    private function syncDeliveryOrder(array $data): void
    {
        DeliveryOrder::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Stock Opname
     */
    private function syncStockOpname(array $data): void
    {
        StockOpname::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }
}
```

### **3. Buat API Routes**

**File: `routes/api.php`**

```php
<?php

use Illuminate\Http\Request;
use App\Http\Controllers\SyncController;

Route::prefix('sync')->group(function () {
    Route::get('/health', [SyncController::class, 'health']);
    Route::post('/transactions', [SyncController::class, 'receiveTransactions']);
});
```

### **4. Setup Authentication**

**File: `app/Http/Middleware/ApiAuth.php`**

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();
        $expectedToken = config('sync.api_token');

        if (!$token || $token !== $expectedToken) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
```

**File: `app/Http/Kernel.php`**

```php
protected $routeMiddleware = [
    // ... existing middleware
    'api.auth' => \App\Http\Middleware\ApiAuth::class,
];
```

**Update routes:**

```php
Route::prefix('sync')->middleware('api.auth')->group(function () {
    Route::get('/health', [SyncController::class, 'health']);
    Route::post('/transactions', [SyncController::class, 'receiveTransactions']);
});
```

### **5. Setup Environment Variables**

**File: `.env` di HO server**

```env
# Sync Configuration
SYNC_API_TOKEN=your_secure_token_here
SYNC_SITE_ID=1
```

### **6. Test API Endpoints**

```bash
# Test health endpoint
curl -X GET "https://wms.test/api/sync/health"

# Test transactions endpoint
curl -X POST "https://wms.test/api/sync/transactions" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer your_secure_token_here" \
  -d '{
    "site_id": 1,
    "transactions": [
      {
        "type": "order_lists",
        "id": 1,
        "data": {"test": "data"}
      }
    ]
  }'
```

## 🎯 SETUP COMPLETE

Setelah setup ini, HO server akan bisa menerima data dari SITE via API sync!

## 📋 NEXT STEPS

1. **Setup HO server** dengan API endpoints di atas
2. **Test API** dengan curl commands
3. **Run sync** dari SITE: `php artisan sync:api-data --direction=bidirectional --type=all --site=1`
4. **Verify data** muncul di HO database

## 🚀 RESULT

Data dari SITE akan benar-benar masuk ke HO database via API sync! 🎉
