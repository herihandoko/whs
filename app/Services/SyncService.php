<?php

namespace App\Services;

use App\Models\SyncLog;
use App\Models\MasterDataLokasi;
use App\Models\Inventory;
use App\Models\OrderList;
use App\Models\OrderListDetail;
use App\Models\PurchaseOrder;
use App\Models\DeliveryOrder;
use App\Models\StockOpname;
use App\Models\PermohonanBarang;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SyncService
{
    protected $syncLog;
    protected $isOfflineMode;
    protected $apiSyncService;

    public function __construct(ApiSyncService $apiSyncService)
    {
        $this->syncLog = new SyncLog();
        $this->isOfflineMode = config('app.offline_mode', false);
        $this->apiSyncService = $apiSyncService;
    }

    /**
     * Sync master data from HO to Site via API
     */
    public function syncMasterDataToSite($siteId, $lastSyncTime = null)
    {
        // Use API instead of direct database queries
        return $this->apiSyncService->syncMasterDataFromHO($siteId, $lastSyncTime);
    }

    /**
     * Sync transactions from Site to HO via API
     */
    public function syncTransactionsToHO($siteId, $lastSyncTime = null)
    {
        $lastSyncTime = $lastSyncTime ?: Carbon::now()->subDays(7);

        // Get local transactions
        $transactions = [
            'order_lists' => OrderList::where('lokasi_id', $siteId)
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->get(),
            'order_list_details' => OrderListDetail::whereHas('orderList', function($query) use ($siteId) {
                $query->where('lokasi_id', $siteId);
            })
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->where('sync_status', '!=', 'synced')
                ->get(),
            'purchase_orders' => PurchaseOrder::where('lokasi_id', $siteId)
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->get(),
            'purchase_order_details' => \App\Models\PurchaseOrderDetail::whereHas('purchaseOrder', function($query) use ($siteId) {
                $query->where('lokasi_id', $siteId);
            })
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->where('sync_status', '!=', 'synced')
                ->get(),
            'purchase_order_biaya_tambahan' => \App\Models\PurchaseOrderBiayaTambahan::whereHas('purchaseOrder', function($query) use ($siteId) {
                $query->where('lokasi_id', $siteId);
            })
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->where('sync_status', '!=', 'synced')
                ->get(),
               'purchase_order_order_list' => \App\Models\PurchaseOrderOrderList::whereHas('purchaseOrder', function($query) use ($siteId) {
                   $query->where('lokasi_id', $siteId);
               })
                   ->where('updated_at', '>', $lastSyncTime)
                   ->where('is_offline_created', true)
                   ->where('sync_status', '!=', 'synced')
                   ->get(),
               'order_list_po' => \App\Models\OrderListPo::whereHas('orderList', function($query) use ($siteId) {
                   $query->where('lokasi_id', $siteId);
               })
                   ->where('updated_at', '>', $lastSyncTime)
                   ->where('is_offline_created', true)
                   ->where('sync_status', '!=', 'synced')
                   ->get(),
            'delivery_orders' => DeliveryOrder::where('lokasi_id', $siteId)
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->get(),
            'stock_opnames' => StockOpname::where('lokasi_id', $siteId)
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->get(),
            'goods_receipts' => \App\Models\GoodsReceipt::where('lokasi_id', $siteId)
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->where('sync_status', '!=', 'synced')
                ->get(),
            'goods_receipt_details' => \App\Models\GoodsReceiptDetail::whereHas('goodsReceipt', function($query) use ($siteId) {
                    $query->where('lokasi_id', $siteId);
                })
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->where('sync_status', '!=', 'synced')
                ->get(),
            'stock_outs' => \App\Models\StockOut::where('lokasi_id', $siteId)
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->where('sync_status', '!=', 'synced')
                ->get(),
            'stock_out_items' => \App\Models\StockOutItem::whereHas('stockOut', function($query) use ($siteId) {
                    $query->where('lokasi_id', $siteId);
                })
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->where('sync_status', '!=', 'synced')
                ->get(),
            'work_orders' => PermohonanBarang::where('lokasi_id', $siteId)
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->get(),
            'work_order_details' => \App\Models\PermohonanBarangDetail::whereHas('permohonan', function($query) use ($siteId) {
                $query->where('lokasi_id', $siteId);
            })
                ->where('updated_at', '>', $lastSyncTime)
                ->where('is_offline_created', true)
                ->where('sync_status', '!=', 'synced')
                ->get(),
        ];

        // Convert to API format
        $apiTransactions = [];
        foreach ($transactions as $entityType => $entities) {
            foreach ($entities as $entity) {
                $apiTransactions[] = [
                    'type' => $entityType,
                    'id' => $entity->id,
                    'data' => $entity->toArray()
                ];
            }
        }

        // Send via API
        return $this->apiSyncService->sendTransactionsToHO($apiTransactions, $siteId);
    }

    /**
     * Sync inventory changes via API
     */
    public function syncInventoryChanges($siteId, $lastSyncTime = null)
    {
        $lastSyncTime = $lastSyncTime ?: Carbon::now()->subDays(1);

        $inventoryChanges = Inventory::where('lokasi_id', $siteId)
            ->where('updated_at', '>', $lastSyncTime)
            ->get()
            ->toArray();

        // Send via API
        return $this->apiSyncService->syncInventoryWithHO($inventoryChanges, $siteId);
    }

    /**
     * Process pending sync logs
     */
    public function processPendingSyncs($direction = null)
    {
        $query = SyncLog::pending();

        if ($direction) {
            $query->where('sync_direction', $direction);
        }

        $pendingSyncs = $query->get();
        $processed = 0;
        $failed = 0;

        foreach ($pendingSyncs as $syncLog) {
            try {
                $this->processSyncLog($syncLog);
                $processed++;
            } catch (\Exception $e) {
                $syncLog->markAsFailed($e->getMessage());
                $failed++;
                Log::error("Sync failed for {$syncLog->entity_type}:{$syncLog->entity_id}", [
                    'error' => $e->getMessage(),
                    'sync_log_id' => $syncLog->id
                ]);
            }
        }

        return [
            'processed' => $processed,
            'failed' => $failed,
            'total' => $pendingSyncs->count()
        ];
    }

    /**
     * Process individual sync log
     */
    protected function processSyncLog(SyncLog $syncLog)
    {
        $modelClass = $this->getModelClass($syncLog->entity_type);

        if (!$modelClass) {
            throw new \Exception("Unknown entity type: {$syncLog->entity_type}");
        }

        $data = $syncLog->data_payload;

        switch ($syncLog->action) {
            case SyncLog::ACTION_CREATE:
                $this->createEntity($modelClass, $data, $syncLog);
                break;
            case SyncLog::ACTION_UPDATE:
                $this->updateEntity($modelClass, $data, $syncLog);
                break;
            case SyncLog::ACTION_DELETE:
                $this->deleteEntity($modelClass, $data, $syncLog);
                break;
            case SyncLog::ACTION_SYNC:
                $this->syncEntity($modelClass, $data, $syncLog);
                break;
        }

        $syncLog->markAsSuccess();
    }

    /**
     * Create entity from sync data
     */
    protected function createEntity($modelClass, $data, SyncLog $syncLog)
    {
        // Remove sync-specific fields
        unset($data['created_at_sync'], $data['updated_at_sync'], $data['sync_status']);

        $entity = $modelClass::create($data);

        // Mark as synced
        $entity->update([
            'sync_status' => 'synced',
            'updated_at_sync' => now()
        ]);
    }

    /**
     * Update entity from sync data
     */
    protected function updateEntity($modelClass, $data, SyncLog $syncLog)
    {
        $entity = $modelClass::find($data['id']);

        if (!$entity) {
            throw new \Exception("Entity not found: {$syncLog->entity_type}:{$data['id']}");
        }

        // Check for conflicts
        if ($this->hasConflict($entity, $data)) {
            $syncLog->markAsConflict([
                'local_data' => $entity->toArray(),
                'remote_data' => $data,
                'conflict_fields' => $this->getConflictFields($entity, $data)
            ]);
            return;
        }

        // Remove sync-specific fields
        unset($data['created_at_sync'], $data['updated_at_sync'], $data['sync_status']);

        $entity->update($data);
        $entity->update([
            'sync_status' => 'synced',
            'updated_at_sync' => now()
        ]);
    }

    /**
     * Delete entity
     */
    protected function deleteEntity($modelClass, $data, SyncLog $syncLog)
    {
        $entity = $modelClass::find($data['id']);

        if ($entity) {
            $entity->delete();
        }
    }

    /**
     * Sync entity (create or update)
     */
    protected function syncEntity($modelClass, $data, SyncLog $syncLog)
    {
        $entity = $modelClass::find($data['id']);

        if ($entity) {
            $this->updateEntity($modelClass, $data, $syncLog);
        } else {
            $this->createEntity($modelClass, $data, $syncLog);
        }
    }

    /**
     * Check for data conflicts
     */
    protected function hasConflict($localEntity, $remoteData)
    {
        if (!$localEntity->updated_at_sync) {
            return false;
        }

        $localUpdated = Carbon::parse($localEntity->updated_at_sync);
        $remoteUpdated = Carbon::parse($remoteData['updated_at_sync'] ?? $remoteData['updated_at']);

        return $localUpdated->gt($remoteUpdated);
    }

    /**
     * Get conflicting fields
     */
    protected function getConflictFields($localEntity, $remoteData)
    {
        $conflicts = [];

        foreach ($remoteData as $field => $value) {
            if (in_array($field, ['id', 'created_at', 'updated_at', 'created_at_sync', 'updated_at_sync'])) {
                continue;
            }

            if ($localEntity->$field != $value) {
                $conflicts[$field] = [
                    'local' => $localEntity->$field,
                    'remote' => $value
                ];
            }
        }

        return $conflicts;
    }

    /**
     * Get model class from entity type
     */
    protected function getModelClass($entityType)
    {
        $modelMap = [
            'lokasi' => MasterDataLokasi::class,
            'spareparts' => \App\Models\Sparepart::class,
            'suppliers' => \App\Models\MasterSupplier::class,
            'users' => \App\Models\User::class,
            'order_lists' => OrderList::class,
            'purchase_orders' => PurchaseOrder::class,
            'delivery_orders' => DeliveryOrder::class,
            'stock_opnames' => StockOpname::class,
            'inventory' => Inventory::class,
        ];

        return $modelMap[$entityType] ?? null;
    }

    /**
     * Create sync log entry
     */
    protected function createSyncLog($syncType, $entityType, $entityId, $action, $direction, $data, $siteId = null)
    {
        return SyncLog::create([
            'sync_type' => $syncType,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'action' => $action,
            'status' => SyncLog::STATUS_PENDING,
            'sync_direction' => $direction,
            'data_payload' => $data,
            'site_id' => $siteId,
            'ho_id' => $this->isOfflineMode ? null : 1
        ]);
    }

    /**
     * Check HO server connectivity via API
     */
    public function checkHOServerConnectivity()
    {
        return $this->apiSyncService->checkHOServerHealth();
    }

    /**
     * Get sync status for dashboard
     */
    public function getSyncStatus()
    {
        return [
            'pending_syncs' => SyncLog::pending()->count(),
            'failed_syncs' => SyncLog::failed()->count(),
            'last_sync' => SyncLog::latest('sync_timestamp')->first()?->sync_timestamp,
            'conflict_count' => SyncLog::where('status', SyncLog::STATUS_CONFLICT)->count()
        ];
    }

    /**
     * Get comprehensive sync status with API health
     */
    public function getComprehensiveSyncStatus()
    {
        $basicStatus = $this->getSyncStatus();
        $apiHealth = $this->checkHOServerConnectivity();
        $apiStats = $this->apiSyncService->getSyncStatistics();

        return array_merge($basicStatus, [
            'api_health' => $apiHealth,
            'api_statistics' => $apiStats
        ]);
    }

    /**
     * Resolve conflicts manually
     */
    public function resolveConflict($syncLogId, $resolutionData)
    {
        $syncLog = SyncLog::find($syncLogId);

        if (!$syncLog || $syncLog->status !== SyncLog::STATUS_CONFLICT) {
            throw new \Exception("Sync log not found or not in conflict status");
        }

        $modelClass = $this->getModelClass($syncLog->entity_type);
        $entity = $modelClass::find($syncLog->entity_id);

        if ($entity) {
            $entity->update($resolutionData);
            $entity->update([
                'sync_status' => 'synced',
                'updated_at_sync' => now()
            ]);
        }

        $syncLog->markAsSuccess($resolutionData);
    }

    /**
     * Sync transactions from HO to Site
     */
    public function syncTransactionsFromHO($siteId, $lastSyncTime = null)
    {
        return $this->apiSyncService->syncTransactionsFromHO($siteId, $lastSyncTime);
    }
}
