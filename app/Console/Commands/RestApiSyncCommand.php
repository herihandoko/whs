<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RestApiSyncService;
use App\Models\OrderList;
use App\Models\PurchaseOrder;
use App\Models\DeliveryOrder;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;

class RestApiSyncCommand extends Command
{
    protected $signature = 'sync:rest-api
                            {--direction=bidirectional : Sync direction (ho_to_site, site_to_ho, bidirectional)}
                            {--type=all : Sync type (master_data, transaction, inventory, all)}
                            {--site=1 : Site ID}
                            {--dry-run : Show what would be synced without executing}
                            {--force : Force sync even if offline mode}';

    protected $description = 'Sync data using REST API';

    protected $restApiService;

    public function __construct(RestApiSyncService $restApiService)
    {
        parent::__construct();
        $this->restApiService = $restApiService;
    }

    public function handle()
    {
        $direction = $this->option('direction');
        $type = $this->option('type');
        $siteId = $this->option('site');
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');

        $this->info("🔄 Starting REST API Sync...");
        $this->info("Direction: {$direction}");
        $this->info("Type: {$type}");
        $this->info("Site ID: {$siteId}");

        // Test connection first
        $this->info("🔍 Testing connection to HO server...");
        $connectionTest = $this->restApiService->testConnection();

        if (!$connectionTest['success']) {
            $this->error("❌ Connection failed: " . $connectionTest['error']);
            return 1;
        }

        $this->info("✅ Connection successful!");

        if ($dryRun) {
            return $this->performDryRun($direction, $type, $siteId);
        }

        return $this->performSync($direction, $type, $siteId);
    }

    protected function performDryRun($direction, $type, $siteId)
    {
        $this->info("🔍 DRY RUN - Analyzing what would be synced...");

        $results = [];

        // Master data sync
        if ($direction === 'ho_to_site' || $direction === 'bidirectional' || $type === 'master_data' || $type === 'all') {
            $this->info("📥 Would sync master data from HO...");
            $masterData = $this->restApiService->getMasterData($siteId);
            $results['master_data'] = $masterData;
        }

        // Transaction sync
        if ($direction === 'site_to_ho' || $direction === 'bidirectional' || $type === 'transaction' || $type === 'all') {
            $this->info("📤 Would sync transactions to HO...");
            $transactions = $this->getLocalTransactions($siteId);
            $results['transactions'] = [
                'count' => count($transactions),
                'data' => $transactions
            ];
        }

        // Inventory sync
        if ($direction === 'bidirectional' || $type === 'inventory' || $type === 'all') {
            $this->info("📦 Would sync inventory...");
            $inventory = $this->getLocalInventory($siteId);
            $results['inventory'] = [
                'count' => count($inventory),
                'data' => $inventory
            ];
        }

        $this->table(
            ['Type', 'Action', 'Records'],
            [
                ['Master Data', 'Download from HO', $results['master_data']['data']['records_count'] ?? 0],
                ['Transactions', 'Upload to HO', $results['transactions']['count'] ?? 0],
                ['Inventory', 'Bidirectional', $results['inventory']['count'] ?? 0]
            ]
        );

        $this->info("✅ Dry run completed. No changes made.");
        return 0;
    }

    protected function performSync($direction, $type, $siteId)
    {
        $results = [];

        // Master data sync (HO → Site)
        if ($direction === 'ho_to_site' || $direction === 'bidirectional' || $type === 'master_data' || $type === 'all') {
            $this->info("📥 Syncing master data from HO...");
            $result = $this->restApiService->getMasterData($siteId);
            $results['master_data'] = $result;

            if ($result['success']) {
                $this->info("✅ Master data synced successfully");
            } else {
                $this->error("❌ Master data sync failed: " . $result['error']);
            }
        }

        // Transaction sync (Site → HO)
        if ($direction === 'site_to_ho' || $direction === 'bidirectional' || $type === 'transaction' || $type === 'all') {
            $this->info("📤 Syncing transactions to HO...");
            $transactions = $this->getLocalTransactions($siteId);
            $result = $this->restApiService->sendTransactions($transactions, $siteId);
            $results['transactions'] = $result;

            if ($result['success']) {
                $this->info("✅ Transactions synced successfully");
            } else {
                $this->error("❌ Transaction sync failed: " . $result['error']);
            }
        }

        // Inventory sync (Bidirectional)
        if ($direction === 'bidirectional' || $type === 'inventory' || $type === 'all') {
            $this->info("📦 Syncing inventory...");
            $inventory = $this->getLocalInventory($siteId);
            $result = $this->restApiService->sendInventory($inventory, $siteId);
            $results['inventory'] = $result;

            if ($result['success']) {
                $this->info("✅ Inventory synced successfully");
            } else {
                $this->error("❌ Inventory sync failed: " . $result['error']);
            }
        }

        // Complete sync
        if ($type === 'all') {
            $this->info("🔄 Performing complete bidirectional sync...");
            $transactions = $this->getLocalTransactions($siteId);
            $inventory = $this->getLocalInventory($siteId);

            $result = $this->restApiService->syncAllData($siteId, null, $transactions, $inventory);
            $results['complete_sync'] = $result;

            if ($result['success']) {
                $this->info("✅ Complete sync successful");
            } else {
                $this->error("❌ Complete sync failed: " . $result['error']);
            }
        }

        return 0;
    }

    protected function getLocalTransactions($siteId)
    {
        $transactions = [];

        // Get order lists
        $orderLists = OrderList::where('lokasi_id', $siteId)
            ->where('is_offline_created', true)
            ->get();

        foreach ($orderLists as $ol) {
            $transactions[] = [
                'type' => 'order_list',
                'id' => $ol->id,
                'data' => $ol->toArray()
            ];
        }

        // Get purchase orders
        $purchaseOrders = PurchaseOrder::where('lokasi_id', $siteId)
            ->where('is_offline_created', true)
            ->get();

        foreach ($purchaseOrders as $po) {
            $transactions[] = [
                'type' => 'purchase_order',
                'id' => $po->id,
                'data' => $po->toArray()
            ];
        }

        // Get delivery orders
        $deliveryOrders = DeliveryOrder::where('lokasi_id', $siteId)
            ->where('is_offline_created', true)
            ->get();

        foreach ($deliveryOrders as $do) {
            $transactions[] = [
                'type' => 'delivery_order',
                'id' => $do->id,
                'data' => $do->toArray()
            ];
        }

        return $transactions;
    }

    protected function getLocalInventory($siteId)
    {
        return Inventory::where('lokasi_id', $siteId)
            ->where('updated_at', '>', now()->subDays(1))
            ->get()
            ->toArray();
    }
}
