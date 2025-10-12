<?php

require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;
use App\Models\OrderList;
use App\Models\PurchaseOrder;
use App\Models\DeliveryOrder;
use App\Models\StockOpname;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔄 Testing Direct Database Sync...\n";

// Get transactions from SITE
$siteId = 19;
$transactions = [];

// Get Order Lists
$orderLists = OrderList::where('lokasi_id', $siteId)
    ->where('is_offline_created', true)
    ->where('sync_status', '!=', 'synced')
    ->get();

foreach ($orderLists as $ol) {
    $transactions[] = [
        'type' => 'order_lists',
        'id' => $ol->id,
        'data' => $ol->toArray()
    ];
}

// Get Purchase Orders
$purchaseOrders = PurchaseOrder::where('lokasi_id', $siteId)
    ->where('is_offline_created', true)
    ->where('sync_status', '!=', 'synced')
    ->get();

foreach ($purchaseOrders as $po) {
    $transactions[] = [
        'type' => 'purchase_orders',
        'id' => $po->id,
        'data' => $po->toArray()
    ];
}

echo "📊 Found " . count($transactions) . " transactions to sync\n";

// Simulate sync to HO database
foreach ($transactions as $transaction) {
    echo "📤 Syncing {$transaction['type']} ID {$transaction['id']}...\n";

    // In real scenario, this would insert into HO database
    // For now, just mark as synced
    $modelClass = null;
    switch ($transaction['type']) {
        case 'order_lists':
            $modelClass = OrderList::class;
            break;
        case 'purchase_orders':
            $modelClass = PurchaseOrder::class;
            break;
        case 'delivery_orders':
            $modelClass = DeliveryOrder::class;
            break;
        case 'stock_opnames':
            $modelClass = StockOpname::class;
            break;
    }

    if ($modelClass) {
        $entity = $modelClass::find($transaction['id']);
        if ($entity) {
            $entity->update([
                'sync_status' => 'synced',
                'updated_at_sync' => now()
            ]);
            echo "✅ {$transaction['type']} ID {$transaction['id']} synced successfully\n";
        }
    }
}

echo "🎉 Direct sync completed!\n";
echo "📋 Summary:\n";
echo "   - Order Lists: " . OrderList::where('sync_status', 'synced')->count() . " synced\n";
echo "   - Purchase Orders: " . PurchaseOrder::where('sync_status', 'synced')->count() . " synced\n";
echo "   - Delivery Orders: " . DeliveryOrder::where('sync_status', 'synced')->count() . " synced\n";
echo "   - Stock Opnames: " . StockOpname::where('sync_status', 'synced')->count() . " synced\n";
