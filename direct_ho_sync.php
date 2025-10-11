<?php
/**
 * DIRECT HO SYNC SCRIPT
 *
 * Script ini untuk sync data langsung ke HO database
 * Jalankan di SITE server untuk copy data ke HO database
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\OrderList;
use App\Models\PurchaseOrder;
use App\Models\DeliveryOrder;
use App\Models\StockOpname;
use Illuminate\Support\Facades\DB;

echo "🔄 DIRECT HO SYNC SCRIPT\n";
echo "======================\n\n";

// HO Database Configuration
$hoConfig = [
    'host' => '127.0.0.1',
    'port' => '3306',
    'database' => 'db_wms_ho',
    'username' => 'root',
    'password' => '',
];

echo "📊 Connecting to HO database...\n";

try {
    // Connect to HO database
    $hoConnection = new PDO(
        "mysql:host={$hoConfig['host']};port={$hoConfig['port']};dbname={$hoConfig['database']}",
        $hoConfig['username'],
        $hoConfig['password']
    );
    $hoConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connected to HO database\n\n";
} catch (PDOException $e) {
    echo "❌ Error connecting to HO database: " . $e->getMessage() . "\n";
    echo "💡 Make sure HO database 'db_wms_ho' exists\n";
    exit(1);
}

// Get transactions to sync
$transactions = [];

// Get Order Lists
$orderLists = OrderList::where('sync_status', 'pending')->where('is_offline_created', true)->get();
foreach ($orderLists as $ol) {
    $transactions[] = ['type' => 'order_lists', 'id' => $ol->id, 'data' => $ol->toArray()];
}

// Get Purchase Orders
$purchaseOrders = PurchaseOrder::where('sync_status', 'pending')->where('is_offline_created', true)->get();
foreach ($purchaseOrders as $po) {
    $transactions[] = ['type' => 'purchase_orders', 'id' => $po->id, 'data' => $po->toArray()];
}

// Get Delivery Orders
$deliveryOrders = DeliveryOrder::where('sync_status', 'pending')->where('is_offline_created', true)->get();
foreach ($deliveryOrders as $do) {
    $transactions[] = ['type' => 'delivery_orders', 'id' => $do->id, 'data' => $do->toArray()];
}

// Get Stock Opnames
$stockOpnames = StockOpname::where('sync_status', 'pending')->where('is_offline_created', true)->get();
foreach ($stockOpnames as $so) {
    $transactions[] = ['type' => 'stock_opnames', 'id' => $so->id, 'data' => $so->toArray()];
}

echo "📊 Found " . count($transactions) . " transactions to sync\n\n";

$syncedCounts = [
    'order_lists' => 0,
    'purchase_orders' => 0,
    'delivery_orders' => 0,
    'stock_opnames' => 0,
];

foreach ($transactions as $transaction) {
    $type = $transaction['type'];
    $id = $transaction['id'];
    $data = $transaction['data'];

    echo "📤 Syncing {$type} ID {$id} to HO...\n";

    try {
        // Insert into HO database
        $table = $type;
        $columns = implode(',', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders}) ON DUPLICATE KEY UPDATE ";
        $updateParts = [];
        foreach (array_keys($data) as $column) {
            if ($column !== 'id') {
                $updateParts[] = "{$column} = VALUES({$column})";
            }
        }
        $sql .= implode(', ', $updateParts);

        $stmt = $hoConnection->prepare($sql);
        $stmt->execute($data);

        echo "✅ {$type} ID {$id} synced to HO successfully\n";
        $syncedCounts[$type]++;

        // Mark as synced in SITE database
        $modelClass = null;
        switch ($type) {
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
            $entity = $modelClass::find($id);
            if ($entity) {
                $entity->update([
                    'sync_status' => 'synced',
                    'updated_at_sync' => now()
                ]);
            }
        }

    } catch (Exception $e) {
        echo "❌ Error syncing {$type} ID {$id}: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Direct HO sync completed!\n";
echo "📋 Summary:\n";
foreach ($syncedCounts as $type => $count) {
    echo "   - " . ucwords(str_replace('_', ' ', $type)) . ": {$count} synced\n";
}

echo "\n💡 Data sekarang sudah ada di HO database!\n";
