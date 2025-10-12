<?php
/**
 * TEST HO SYNC SCRIPT
 *
 * Script untuk test manual sync ke HO server
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\OrderList;
use Illuminate\Support\Facades\Http;

echo "🔄 TEST HO SYNC SCRIPT\n";
echo "=====================\n\n";

// Get Work Order data
$wo = OrderList::find(1);
if (!$wo) {
    echo "❌ Work Order not found\n";
    exit(1);
}

echo "📊 Work Order Data:\n";
echo "ID: {$wo->id}\n";
echo "Nomor: {$wo->nomor_ol}\n";
echo "Status: {$wo->sync_status}\n";
echo "Offline: " . ($wo->is_offline_created ? 'true' : 'false') . "\n\n";

// Prepare transaction data
$transaction = [
    'type' => 'order_lists',
    'id' => $wo->id,
    'data' => $wo->toArray()
];

echo "📤 Sending to HO server...\n";

// Send to HO server
$response = Http::withOptions(['verify' => false])
    ->withHeaders([
        'Content-Type' => 'application/json',
        'Authorization' => 'Bearer test_token'
    ])
    ->post('https://wms.test/api/sync/transactions', [
        'site_id' => 19,
        'transactions' => [$transaction]
    ]);

echo "📋 Response Status: " . $response->status() . "\n";
echo "📋 Response Body: " . $response->body() . "\n\n";

if ($response->successful()) {
    $data = $response->json();
    echo "✅ Sync successful!\n";
    echo "Synced count: " . ($data['synced_count'] ?? 'unknown') . "\n";
    echo "Errors: " . count($data['errors'] ?? []) . "\n";

    if (!empty($data['errors'])) {
        echo "Error details:\n";
        foreach ($data['errors'] as $error) {
            echo "- {$error['type']} ID {$error['id']}: {$error['error']}\n";
        }
    }
} else {
    echo "❌ Sync failed!\n";
    echo "Status: " . $response->status() . "\n";
    echo "Body: " . $response->body() . "\n";
}

echo "\n🎯 Test completed!\n";
