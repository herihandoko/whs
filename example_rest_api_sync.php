<?php

/**
 * Contoh Penggunaan REST API Sync
 *
 * File ini menunjukkan cara menggunakan REST API untuk sinkronisasi
 * antara SITE dan HO menggunakan HTTP requests
 */

require_once 'app/helpers/api_sync_helper.php';

// Konfigurasi
$hoBaseUrl = 'https://wms.test';
$apiToken = 'YOUR_API_TOKEN_HERE';
$siteId = 1;

echo "🔄 REST API Sync Example\n";
echo "========================\n\n";

// 1. Test koneksi ke HO
echo "1. Testing connection to HO server...\n";
$connectionTest = testHOServerConnection($hoBaseUrl, $apiToken);

if ($connectionTest['success']) {
    echo "✅ Connection successful!\n";
    echo "Status: " . $connectionTest['status'] . "\n";
    echo "Data: " . json_encode($connectionTest['data']) . "\n\n";
} else {
    echo "❌ Connection failed: " . $connectionTest['error'] . "\n\n";
    exit(1);
}

// 2. Get master data dari HO
echo "2. Getting master data from HO...\n";
$masterData = getMasterDataFromHO($hoBaseUrl, $apiToken, $siteId);

if ($masterData['success']) {
    echo "✅ Master data retrieved successfully!\n";
    echo "Records count: " . ($masterData['data']['records_count'] ?? 0) . "\n\n";
} else {
    echo "❌ Master data retrieval failed: " . $masterData['error'] . "\n\n";
}

// 3. Send transactions ke HO
echo "3. Sending transactions to HO...\n";
$transactions = [
    [
        'type' => 'order_list',
        'id' => 123,
        'data' => [
            'kode_ol' => 'OL001',
            'tanggal_ol' => '2024-01-01',
            'lokasi_id' => $siteId,
            'is_offline_created' => true
        ]
    ]
];

$transactionResult = sendTransactionsToHO($hoBaseUrl, $apiToken, $transactions, $siteId);

if ($transactionResult['success']) {
    echo "✅ Transactions sent successfully!\n";
    echo "Processed: " . ($transactionResult['data']['processed'] ?? 0) . "\n\n";
} else {
    echo "❌ Transaction send failed: " . $transactionResult['error'] . "\n\n";
}

// 4. Send inventory ke HO
echo "4. Sending inventory to HO...\n";
$inventory = [
    [
        'id' => 1,
        'lokasi_id' => $siteId,
        'sparepart_id' => 1,
        'qty' => 100,
        'updated_at' => now()->toISOString()
    ]
];

$inventoryResult = sendInventoryToHO($hoBaseUrl, $apiToken, $inventory, $siteId);

if ($inventoryResult['success']) {
    echo "✅ Inventory sent successfully!\n";
    echo "Processed: " . ($inventoryResult['data']['processed'] ?? 0) . "\n\n";
} else {
    echo "❌ Inventory send failed: " . $inventoryResult['error'] . "\n\n";
}

// 5. Complete bidirectional sync
echo "5. Performing complete bidirectional sync...\n";
$completeSync = completeSyncWithHO(
    $hoBaseUrl,
    $apiToken,
    $siteId,
    null,
    $transactions,
    $inventory
);

if ($completeSync['success']) {
    echo "✅ Complete sync successful!\n";
    echo "Results: " . json_encode($completeSync['data']) . "\n\n";
} else {
    echo "❌ Complete sync failed: " . $completeSync['error'] . "\n\n";
}

// 6. Get sync status
echo "6. Getting sync status...\n";
$syncStatus = getSyncStatus($hoBaseUrl, $apiToken);

if ($syncStatus['success']) {
    echo "✅ Sync status retrieved!\n";
    echo "Status: " . json_encode($syncStatus['data']) . "\n\n";
} else {
    echo "❌ Sync status retrieval failed: " . $syncStatus['error'] . "\n\n";
}

echo "🎉 REST API Sync Example completed!\n";
