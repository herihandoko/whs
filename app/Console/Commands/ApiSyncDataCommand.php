<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ApiSyncService;
use App\Services\SyncService;
use App\Models\SyncLog;
use Carbon\Carbon;
use Exception;

class ApiSyncDataCommand extends Command
{
    protected $signature = 'sync:api-data
                            {--direction= : Sync direction (ho_to_site, site_to_ho, bidirectional)}
                            {--type= : Sync type (master_data, transaction, inventory, all)}
                            {--site= : Site ID to sync}
                            {--force : Force sync even if offline}
                            {--dry-run : Show what would be synced without executing}
                            {--batch-size= : Batch size for processing}
                            {--timeout= : Request timeout in seconds}';

    protected $description = 'Synchronize data between HO and Site via API with comprehensive error handling';

    protected $apiSyncService;
    protected $syncService;

    public function __construct(ApiSyncService $apiSyncService, SyncService $syncService)
    {
        parent::__construct();
        $this->apiSyncService = $apiSyncService;
        $this->syncService = $syncService;
    }

    public function handle()
    {
        $direction = $this->option('direction');
        $type = $this->option('type') ?: 'all';
        $siteId = $this->option('site');
        $force = $this->option('force');
        $dryRun = $this->option('dry-run');
        $batchSize = $this->option('batch-size') ?: config('sync.batch_size', 100);
        $timeout = $this->option('timeout') ?: config('sync.timeout', 30);

        $this->info('🔄 Starting API-based data synchronization...');
        $this->info('⚙️ Sync Configuration:');
        $this->info("   Direction: " . ($direction ?: 'auto'));
        $this->info("   Type: {$type}");
        $this->info("   Site: " . ($siteId ?: 'all'));
        $this->info("   Force: " . ($force ? 'Yes' : 'No'));
        $this->info("   Dry Run: " . ($dryRun ? 'Yes' : 'No'));
        $this->info("   Batch Size: {$batchSize}");
        $this->info("   Timeout: {$timeout}s");

        if ($dryRun) {
            return $this->showDryRunResults($direction, $type, $siteId);
        }

        try {
            // Check connectivity first
            $this->info('🌐 Checking connectivity...');
            $connectivity = $this->apiSyncService->checkConnectivity();

            if (!$connectivity['success'] && !$force) {
                $this->error("❌ No connectivity detected. Use --force to override.");
                return 1;
            }

            if ($connectivity['success']) {
                $this->info('✅ Connectivity confirmed');
            } else {
                $this->warn('⚠️ No connectivity, but proceeding with --force');
            }

            // Perform sync based on type
            $results = $this->performApiSync($direction, $type, $siteId, $batchSize, $timeout);

            // Display results
            $this->displayResults($results);

            return $results['overall_success'] ? 0 : 1;

        } catch (Exception $e) {
            $this->error("❌ Sync failed: {$e->getMessage()}");
            $this->logError($e);
            return 1;
        }
    }

    protected function performApiSync($direction, $type, $siteId, $batchSize, $timeout)
    {
        $results = [
            'overall_success' => true,
            'total_processed' => 0,
            'total_errors' => 0,
            'duration_ms' => 0,
            'details' => []
        ];

        $startTime = microtime(true);

        // Master data sync (HO → Site)
        if ($direction === 'ho_to_site' || $direction === 'bidirectional' || $type === 'master_data' || $type === 'all') {
            $this->info('📥 Syncing master data from HO...');
            $result = $this->syncMasterData($siteId, $batchSize, $timeout);
            $results['details']['master_data'] = $result;
            $results['total_processed'] += $result['records_processed'] ?? 0;
            $results['total_errors'] += $result['errors_count'] ?? 0;
            if (!$result['success']) {
                $results['overall_success'] = false;
            }
        }

        // Transaction sync (Site → HO)
        if ($direction === 'site_to_ho' || $direction === 'bidirectional' || $type === 'transaction' || $type === 'all') {
            $this->info('📤 Syncing transactions to HO...');
            $result = $this->syncTransactions($siteId, $batchSize, $timeout);
            $results['details']['transactions'] = $result;
            $results['total_processed'] += $result['records_processed'] ?? 0;
            $results['total_errors'] += $result['errors_count'] ?? 0;
            if (!$result['success']) {
                $results['overall_success'] = false;
            }
        }

        // Transaction sync (HO → Site)
        if ($direction === 'ho_to_site' || $direction === 'bidirectional' || $type === 'transaction' || $type === 'all') {
            $this->info('📥 Syncing transactions from HO...');
            $result = $this->syncTransactionsFromHO($siteId, $batchSize, $timeout);
            $results['details']['transactions_from_ho'] = $result;
            $results['total_processed'] += $result['records_processed'] ?? 0;
            $results['total_errors'] += $result['errors_count'] ?? 0;
            if (!$result['success']) {
                $results['overall_success'] = false;
            }
        }

        // Inventory sync (Bidirectional)
        if ($direction === 'bidirectional' || $type === 'inventory' || $type === 'all') {
            $this->info('🔄 Syncing inventory changes...');
            $result = $this->syncInventory($siteId, $batchSize, $timeout);
            $results['details']['inventory'] = $result;
            $results['total_processed'] += $result['records_processed'] ?? 0;
            $results['total_errors'] += $result['errors_count'] ?? 0;
            if (!$result['success']) {
                $results['overall_success'] = false;
            }
        }

        $results['duration_ms'] = round((microtime(true) - $startTime) * 1000);

        return $results;
    }

    protected function syncMasterData($siteId, $batchSize, $timeout)
    {
        try {
            $result = $this->apiSyncService->syncMasterDataFromHO($siteId);

            if ($result['success']) {
                $this->info("✅ Master data: {$result['records_processed']} records processed");
                return [
                    'success' => true,
                    'records_processed' => $result['records_processed'],
                    'duration_ms' => $result['duration_ms'] ?? 0
                ];
            } else {
                $this->error("❌ Master data: {$result['error']}");
                return [
                    'success' => false,
                    'error' => $result['error'],
                    'records_processed' => 0,
                    'errors_count' => 1
                ];
            }
        } catch (Exception $e) {
            $this->error("❌ Master data sync failed: {$e->getMessage()}");
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'records_processed' => 0,
                'errors_count' => 1
            ];
        }
    }

    protected function syncTransactions($siteId, $batchSize, $timeout)
    {
        try {
            // Get local transactions
            $transactions = $this->getLocalTransactions($siteId);

            if (empty($transactions)) {
                $this->info("ℹ️ No transactions to sync");
                return [
                    'success' => true,
                    'records_processed' => 0,
                    'duration_ms' => 0
                ];
            }

            // Process in batches
            $batches = array_chunk($transactions, $batchSize);
            $totalProcessed = 0;
            $totalErrors = 0;

            foreach ($batches as $batchIndex => $batch) {
                $this->info("📦 Processing batch " . ($batchIndex + 1) . " of " . count($batches));

                $result = $this->apiSyncService->sendTransactionsToHO($batch, $siteId);

                if ($result['success']) {
                    $totalProcessed += $result['records_processed'];
                    $totalErrors += count($result['errors'] ?? []);
                    $this->info("✅ Batch " . ($batchIndex + 1) . ": {$result['records_processed']} records processed");
                } else {
                    $totalErrors++;
                    $this->error("❌ Batch " . ($batchIndex + 1) . ": {$result['error']}");
                }
            }

            return [
                'success' => $totalErrors === 0,
                'records_processed' => $totalProcessed,
                'errors_count' => $totalErrors,
                'batches_processed' => count($batches)
            ];

        } catch (Exception $e) {
            $this->error("❌ Transaction sync failed: {$e->getMessage()}");
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'records_processed' => 0,
                'errors_count' => 1
            ];
        }
    }

    protected function syncInventory($siteId, $batchSize, $timeout)
    {
        try {
            // Get local inventory changes
            $inventory = $this->getLocalInventory($siteId);

            if (empty($inventory)) {
                $this->info("ℹ️ No inventory changes to sync");
                return [
                    'success' => true,
                    'records_processed' => 0,
                    'duration_ms' => 0
                ];
            }

            // Process in batches
            $batches = array_chunk($inventory, $batchSize);
            $totalProcessed = 0;
            $totalErrors = 0;

            foreach ($batches as $batchIndex => $batch) {
                $this->info("📦 Processing inventory batch " . ($batchIndex + 1) . " of " . count($batches));

                $result = $this->apiSyncService->syncInventoryWithHO($batch, $siteId);

                if ($result['success']) {
                    $totalProcessed += $result['records_processed'];
                    $totalErrors += count($result['errors'] ?? []);
                    $this->info("✅ Inventory batch " . ($batchIndex + 1) . ": {$result['records_processed']} records processed");
                } else {
                    $totalErrors++;
                    $this->error("❌ Inventory batch " . ($batchIndex + 1) . ": {$result['error']}");
                }
            }

            return [
                'success' => $totalErrors === 0,
                'records_processed' => $totalProcessed,
                'errors_count' => $totalErrors,
                'batches_processed' => count($batches)
            ];

        } catch (Exception $e) {
            $this->error("❌ Inventory sync failed: {$e->getMessage()}");
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'records_processed' => 0,
                'errors_count' => 1
            ];
        }
    }

    protected function getLocalTransactions($siteId)
    {
        $transactions = [];

        // Get order lists
        $orderLists = \App\Models\OrderList::where('lokasi_id', $siteId)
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

        // Get purchase orders
        $purchaseOrders = \App\Models\PurchaseOrder::where('lokasi_id', $siteId)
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

        // Get work orders (permohonan_barang)
        $workOrders = \App\Models\PermohonanBarang::where('lokasi_id', $siteId)
            ->where('is_offline_created', true)
            ->where('sync_status', '!=', 'synced')
            ->get();

        foreach ($workOrders as $wo) {
            $transactions[] = [
                'type' => 'work_orders',
                'id' => $wo->id,
                'data' => $wo->toArray()
            ];
        }

        // Get order list details
        $orderListDetails = \App\Models\OrderListDetail::whereHas('orderList', function($query) use ($siteId) {
            $query->where('lokasi_id', $siteId);
        })
            ->where('is_offline_created', true)
            ->where('sync_status', '!=', 'synced')
            ->get();

        foreach ($orderListDetails as $detail) {
            $transactions[] = [
                'type' => 'order_list_details',
                'id' => $detail->id,
                'data' => $detail->toArray()
            ];
        }

        // Get work order details
        $workOrderDetails = \App\Models\PermohonanBarangDetail::whereHas('permohonan', function($query) use ($siteId) {
            $query->where('lokasi_id', $siteId);
        })
            ->where('is_offline_created', true)
            ->where('sync_status', '!=', 'synced')
            ->get();

        foreach ($workOrderDetails as $detail) {
            $transactions[] = [
                'type' => 'work_order_details',
                'id' => $detail->id,
                'data' => $detail->toArray()
            ];
        }

        // Get purchase order details
        $poDetails = \App\Models\PurchaseOrderDetail::whereHas('purchaseOrder', function($query) use ($siteId) {
            $query->where('lokasi_id', $siteId);
        })
            ->where('is_offline_created', true)
            ->where('sync_status', '!=', 'synced')
            ->get();

        foreach ($poDetails as $detail) {
            $transactions[] = [
                'type' => 'purchase_order_details',
                'id' => $detail->id,
                'data' => $detail->toArray()
            ];
        }

        // Get purchase order biaya tambahan
        $poBiaya = \App\Models\PurchaseOrderBiayaTambahan::whereHas('purchaseOrder', function($query) use ($siteId) {
            $query->where('lokasi_id', $siteId);
        })
            ->where('is_offline_created', true)
            ->where('sync_status', '!=', 'synced')
            ->get();

        foreach ($poBiaya as $biaya) {
            $transactions[] = [
                'type' => 'purchase_order_biaya_tambahan',
                'id' => $biaya->id,
                'data' => $biaya->toArray()
            ];
        }

           // Get purchase order order list relationships
           $poOlRelations = \App\Models\PurchaseOrderOrderList::whereHas('purchaseOrder', function($query) use ($siteId) {
               $query->where('lokasi_id', $siteId);
           })
               ->where('is_offline_created', true)
               ->where('sync_status', '!=', 'synced')
               ->get();

           foreach ($poOlRelations as $relation) {
               $transactions[] = [
                   'type' => 'purchase_order_order_list',
                   'id' => $relation->id,
                   'data' => $relation->toArray()
               ];
           }

           // Get order list po relationships
           $orderListPoRelations = \App\Models\OrderListPo::whereHas('orderList', function($query) use ($siteId) {
               $query->where('lokasi_id', $siteId);
           })
               ->where('is_offline_created', true)
               ->where('sync_status', '!=', 'synced')
               ->get();

           foreach ($orderListPoRelations as $relation) {
               $transactions[] = [
                   'type' => 'order_list_po',
                   'id' => $relation->id,
                   'data' => $relation->toArray()
               ];
           }

        // Get goods receipts
        $goodsReceipts = \App\Models\GoodsReceipt::where('lokasi_id', $siteId)
            ->where('is_offline_created', true)
            ->where('sync_status', '!=', 'synced')
            ->get();

        foreach ($goodsReceipts as $gr) {
            $transactions[] = [
                'type' => 'goods_receipts',
                'id' => $gr->id,
                'data' => $gr->toArray()
            ];
        }

        // Get goods receipt details
        $goodsReceiptDetails = \App\Models\GoodsReceiptDetail::whereHas('goodsReceipt', function($query) use ($siteId) {
            $query->where('lokasi_id', $siteId);
        })
            ->where('is_offline_created', true)
            ->where('sync_status', '!=', 'synced')
            ->get();

        foreach ($goodsReceiptDetails as $detail) {
            $transactions[] = [
                'type' => 'goods_receipt_details',
                'id' => $detail->id,
                'data' => $detail->toArray()
            ];
        }

        // Get stock outs
        $stockOuts = \App\Models\StockOut::where('lokasi_id', $siteId)
            ->where('is_offline_created', true)
            ->where('sync_status', '!=', 'synced')
            ->get();

        foreach ($stockOuts as $so) {
            $transactions[] = [
                'type' => 'stock_outs',
                'id' => $so->id,
                'data' => $so->toArray()
            ];
        }

        // Get stock out items
        $stockOutItems = \App\Models\StockOutItem::whereHas('stockOut', function($query) use ($siteId) {
            $query->where('lokasi_id', $siteId);
        })
            ->where('is_offline_created', true)
            ->where('sync_status', '!=', 'synced')
            ->get();

        foreach ($stockOutItems as $item) {
            $transactions[] = [
                'type' => 'stock_out_items',
                'id' => $item->id,
                'data' => $item->toArray()
            ];
        }

        return $transactions;
    }

    protected function syncTransactionsFromHO($siteId, $batchSize, $timeout)
    {
        try {
            $result = $this->apiSyncService->syncTransactionsFromHO($siteId);

            if ($result['success']) {
                $this->info("✅ Transactions from HO: {$result['records_processed']} records processed");
                return [
                    'success' => true,
                    'records_processed' => $result['records_processed'],
                    'errors_count' => count($result['errors'] ?? []),
                    'duration_ms' => $result['duration_ms']
                ];
            } else {
                $this->error("❌ Transactions from HO failed: {$result['error']}");
                return [
                    'success' => false,
                    'error' => $result['error'],
                    'records_processed' => 0,
                    'errors_count' => 1
                ];
            }

        } catch (Exception $e) {
            $this->error("❌ Transactions from HO failed: {$e->getMessage()}");
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'records_processed' => 0,
                'errors_count' => 1
            ];
        }
    }

    protected function getLocalInventory($siteId)
    {
        return \App\Models\Inventory::where('lokasi_id', $siteId)
            ->where('updated_at', '>', now()->subDay())
            ->where('sync_status', '!=', 'synced')
            ->get()
            ->toArray();
    }

    protected function showDryRunResults($direction, $type, $siteId)
    {
        $this->info('🔍 DRY RUN - No actual sync will be performed');
        $this->newLine();

        // Check connectivity
        $this->info('🌐 Checking connectivity...');
        $connectivity = $this->apiSyncService->checkConnectivity();

        if ($connectivity['success']) {
            $this->info('✅ Connectivity confirmed');
        } else {
            $this->warn('⚠️ No connectivity detected');
        }

        // Show what would be synced
        $this->info('📊 What would be synced:');

        if ($type === 'master_data' || $type === 'all') {
            $this->info('   📥 Master data from HO to Site');
        }

        if ($type === 'transaction' || $type === 'all') {
            $transactions = $this->getLocalTransactions($siteId);
            $transactionCount = count($transactions);
            $this->info("   📤 {$transactionCount} transactions from Site to HO");
        }

        if ($type === 'inventory' || $type === 'all') {
            $inventoryCount = count($this->getLocalInventory($siteId));
            $this->info("   🔄 {$inventoryCount} inventory changes");
        }

        return 0;
    }

    protected function displayResults($results)
    {
        $this->newLine();
        $this->info('📊 Sync Results Summary:');
        $this->info("   Overall Success: " . ($results['overall_success'] ? '✅ Yes' : '❌ No'));
        $this->info("   Total Processed: {$results['total_processed']} records");
        $this->info("   Total Errors: {$results['total_errors']}");
        $this->info("   Duration: {$results['duration_ms']}ms");
        $this->newLine();

        foreach ($results['details'] as $type => $result) {
            $status = $result['success'] ? '✅' : '❌';
            $this->info("   {$status} {$type}: {$result['records_processed']} records");

            if (!$result['success'] && isset($result['error'])) {
                $this->error("      Error: {$result['error']}");
            }
        }
    }

    protected function logError(Exception $e)
    {
        \Illuminate\Support\Facades\Log::error('API sync command failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'command' => $this->signature
        ]);
    }
}
