<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\MasterDataLokasi;
use App\Models\Sparepart;
use App\Models\MasterSupplier;
use App\Models\User;
use App\Models\OrderList;
use App\Models\PurchaseOrder;
use App\Models\DeliveryOrder;
use App\Models\StockOpname;
use App\Models\Inventory;
use App\Models\SyncLog;
use Carbon\Carbon;
use Exception;

class SyncController extends Controller
{
    /**
     * Get master data for sync with comprehensive error handling
     */
    public function getMasterData(Request $request, $siteId = null)
    {
        $startTime = microtime(true);
        $syncLogId = null;

        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'last_sync_time' => 'nullable|date',
                'limit' => 'nullable|integer|min:1|max:1000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid request parameters',
                    'details' => $validator->errors()
                ], 400);
            }

            // Create sync log
            $syncLogId = $this->createSyncLog(
                SyncLog::TYPE_MASTER_DATA,
                'master_data_request',
                0,
                SyncLog::ACTION_SYNC,
                SyncLog::DIRECTION_HO_TO_SITE,
                ['site_id' => $siteId, 'request_data' => $request->all()],
                $siteId
            );

            $lastSyncTime = $request->get('last_sync_time');
            $limit = $request->get('limit', 500);
            $since = $lastSyncTime ? Carbon::parse($lastSyncTime) : Carbon::now()->subDays(30);

            // Get master data with error handling
            $masterData = [];
            $errors = [];
            $totalRecords = 0;

            try {
                $masterData['lokasi'] = MasterDataLokasi::where('updated_at', '>', $since)
                    ->limit($limit)
                    ->get()
                    ->toArray();
                $totalRecords += count($masterData['lokasi']);
            } catch (Exception $e) {
                $errors['lokasi'] = $e->getMessage();
                Log::error("Failed to fetch lokasi data", ['error' => $e->getMessage()]);
            }

            try {
                $masterData['spareparts'] = Sparepart::where('updated_at', '>', $since)
                    ->limit($limit)
                    ->get()
                    ->toArray();
                $totalRecords += count($masterData['spareparts']);
            } catch (Exception $e) {
                $errors['spareparts'] = $e->getMessage();
                Log::error("Failed to fetch spareparts data", ['error' => $e->getMessage()]);
            }

            try {
                $masterData['suppliers'] = MasterSupplier::where('updated_at', '>', $since)
                    ->limit($limit)
                    ->get()
                    ->toArray();
                $totalRecords += count($masterData['suppliers']);
            } catch (Exception $e) {
                $errors['suppliers'] = $e->getMessage();
                Log::error("Failed to fetch suppliers data", ['error' => $e->getMessage()]);
            }

            try {
                $masterData['users'] = User::where('updated_at', '>', $since)
                    ->limit($limit)
                    ->get()
                    ->toArray();
                $totalRecords += count($masterData['users']);
            } catch (Exception $e) {
                $errors['users'] = $e->getMessage();
                Log::error("Failed to fetch users data", ['error' => $e->getMessage()]);
            }

            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log
            $this->updateSyncLog($syncLogId, SyncLog::STATUS_SUCCESS, [
                'records_count' => $totalRecords,
                'duration_ms' => $duration,
                'errors' => $errors
            ]);

            return response()->json([
                'success' => true,
                'data' => $masterData,
                'sync_timestamp' => now(),
                'records_count' => $totalRecords,
                'errors' => $errors,
                'duration_ms' => $duration,
                'site_id' => $siteId
            ]);

        } catch (Exception $e) {
            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log with failure
            if ($syncLogId) {
                $this->updateSyncLog($syncLogId, SyncLog::STATUS_FAILED, [
                    'error' => $e->getMessage(),
                    'duration_ms' => $duration
                ]);
            }

            Log::error('Master data API failed', [
                'site_id' => $siteId,
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ], 500);
        }
    }

    /**
     * Receive transactions from site with comprehensive error handling
     */
    public function receiveTransactions(Request $request)
    {
        $startTime = microtime(true);
        $syncLogId = null;

        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'site_id' => 'required|integer',
                'transactions' => 'required|array',
                'transactions.*.type' => 'required|string|in:order_lists,purchase_orders,delivery_orders,stock_opnames',
                'transactions.*.id' => 'required|integer',
                'transactions.*.data' => 'required|array',
                'sync_timestamp' => 'required|date'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid request parameters',
                    'details' => $validator->errors()
                ], 400);
            }

            $siteId = $request->get('site_id');
            $transactions = $request->get('transactions', []);
            $syncTimestamp = $request->get('sync_timestamp');

            // Create sync log
            $syncLogId = $this->createSyncLog(
                SyncLog::TYPE_TRANSACTION,
                'transactions_received',
                0,
                SyncLog::ACTION_SYNC,
                SyncLog::DIRECTION_SITE_TO_HO,
                ['site_id' => $siteId, 'transaction_count' => count($transactions)],
                $siteId
            );

            $processed = 0;
            $errors = [];
            $conflicts = [];

            // Process transactions in transaction
            DB::beginTransaction();

            try {
                foreach ($transactions as $index => $transaction) {
                    try {
                        $result = $this->processTransaction($transaction, $siteId);

                        if ($result['success']) {
                            $processed++;
                        } else {
                            $errors[] = [
                                'index' => $index,
                                'transaction_id' => $transaction['id'] ?? 'unknown',
                                'error' => $result['error']
                            ];
                        }

                    } catch (Exception $e) {
                        $errors[] = [
                            'index' => $index,
                            'transaction_id' => $transaction['id'] ?? 'unknown',
                            'error' => $e->getMessage()
                        ];

                        Log::error("Failed to process transaction", [
                            'transaction' => $transaction,
                            'error' => $e->getMessage()
                        ]);
                    }
                }

                DB::commit();

            } catch (Exception $e) {
                DB::rollback();
                throw $e;
            }

            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log
            $this->updateSyncLog($syncLogId, SyncLog::STATUS_SUCCESS, [
                'processed' => $processed,
                'errors_count' => count($errors),
                'duration_ms' => $duration
            ]);

            return response()->json([
                'success' => true,
                'processed' => $processed,
                'errors' => $errors,
                'conflicts' => $conflicts,
                'sync_timestamp' => now(),
                'duration_ms' => $duration
            ]);

        } catch (Exception $e) {
            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log with failure
            if ($syncLogId) {
                $this->updateSyncLog($syncLogId, SyncLog::STATUS_FAILED, [
                    'error' => $e->getMessage(),
                    'duration_ms' => $duration
                ]);
            }

            Log::error('Transaction API failed', [
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ], 500);
        }
    }

    /**
     * Receive inventory changes from site with comprehensive error handling
     */
    public function receiveInventory(Request $request)
    {
        $startTime = microtime(true);
        $syncLogId = null;

        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'site_id' => 'required|integer',
                'inventory' => 'required|array',
                'inventory.*.id' => 'required|integer',
                'sync_timestamp' => 'required|date'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid request parameters',
                    'details' => $validator->errors()
                ], 400);
            }

            $siteId = $request->get('site_id');
            $inventory = $request->get('inventory', []);
            $syncTimestamp = $request->get('sync_timestamp');

            // Create sync log
            $syncLogId = $this->createSyncLog(
                SyncLog::TYPE_INVENTORY,
                'inventory_received',
                0,
                SyncLog::ACTION_SYNC,
                SyncLog::DIRECTION_BIDIRECTIONAL,
                ['site_id' => $siteId, 'inventory_count' => count($inventory)],
                $siteId
            );

            $processed = 0;
            $errors = [];

            // Process inventory in transaction
            DB::beginTransaction();

            try {
                foreach ($inventory as $index => $item) {
                    try {
                        $result = $this->processInventory($item, $siteId);

                        if ($result['success']) {
                            $processed++;
                        } else {
                            $errors[] = [
                                'index' => $index,
                                'inventory_id' => $item['id'] ?? 'unknown',
                                'error' => $result['error']
                            ];
                        }

                    } catch (Exception $e) {
                        $errors[] = [
                            'index' => $index,
                            'inventory_id' => $item['id'] ?? 'unknown',
                            'error' => $e->getMessage()
                        ];

                        Log::error("Failed to process inventory item", [
                            'item' => $item,
                            'error' => $e->getMessage()
                        ]);
                    }
                }

                DB::commit();

            } catch (Exception $e) {
                DB::rollback();
                throw $e;
            }

            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log
            $this->updateSyncLog($syncLogId, SyncLog::STATUS_SUCCESS, [
                'processed' => $processed,
                'errors_count' => count($errors),
                'duration_ms' => $duration
            ]);

            return response()->json([
                'success' => true,
                'processed' => $processed,
                'errors' => $errors,
                'sync_timestamp' => now(),
                'duration_ms' => $duration
            ]);

        } catch (Exception $e) {
            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log with failure
            if ($syncLogId) {
                $this->updateSyncLog($syncLogId, SyncLog::STATUS_FAILED, [
                    'error' => $e->getMessage(),
                    'duration_ms' => $duration
                ]);
            }

            Log::error('Inventory API failed', [
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ], 500);
        }
    }

    /**
     * Get transactions for site with comprehensive error handling
     */
    public function getTransactionsForSite(Request $request, $siteId)
    {
        $startTime = microtime(true);
        $syncLogId = null;

        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'last_sync_time' => 'nullable|date',
                'limit' => 'nullable|integer|min:1|max:1000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid request parameters',
                    'details' => $validator->errors()
                ], 400);
            }

            // Create sync log
            $syncLogId = $this->createSyncLog(
                SyncLog::TYPE_TRANSACTION,
                'transactions_request',
                0,
                SyncLog::ACTION_SYNC,
                SyncLog::DIRECTION_HO_TO_SITE,
                ['site_id' => $siteId, 'request_data' => $request->all()],
                $siteId
            );

            $lastSyncTime = $request->get('last_sync_time');
            $limit = $request->get('limit', 500);
            $since = $lastSyncTime ? Carbon::parse($lastSyncTime) : Carbon::now()->subDays(7);

            $transactions = [];
            $errors = [];
            $totalRecords = 0;

            try {
                $transactions['order_lists'] = OrderList::where('lokasi_id', $siteId)
                    ->where('updated_at', '>', $since)
                    ->limit($limit)
                    ->get()
                    ->toArray();
                $totalRecords += count($transactions['order_lists']);
            } catch (Exception $e) {
                $errors['order_lists'] = $e->getMessage();
                Log::error("Failed to fetch order lists", ['error' => $e->getMessage()]);
            }

            try {
                $transactions['purchase_orders'] = PurchaseOrder::with(['details'])
                    ->where('lokasi_id', $siteId)
                    ->where('updated_at', '>', $since)
                    ->limit($limit)
                    ->get()
                    ->map(function($po) {
                        return [
                            'id' => $po->id,
                            'nomor_po' => $po->nomor_po,
                            'supplier_id' => $po->supplier_id,
                            'supplier_name' => $po->supplier_name,
                            'tanggal_po' => $po->tanggal_po,
                            'status' => $po->status,
                            'priority' => $po->priority,
                            'total_amount' => $po->total_amount,
                            'ppn_percentage' => $po->ppn_percentage,
                            'pph23_percentage' => $po->pph23_percentage,
                            'ppn_amount' => $po->ppn_amount,
                            'pph23_amount' => $po->pph23_amount,
                            'discount_percentage' => $po->discount_percentage,
                            'discount_amount' => $po->discount_amount,
                            'subtotal' => $po->subtotal,
                            'subtotal_after_discount' => $po->subtotal_after_discount,
                            'grand_total' => $po->grand_total,
                            'keterangan' => $po->keterangan,
                            'remarks' => $po->remarks,
                            'lokasi_id' => $po->lokasi_id,
                            'created_by' => $po->created_by,
                            'updated_by' => $po->updated_by,
                            'created_at' => $po->created_at,
                            'updated_at' => $po->updated_at,
                            'details' => $po->details->map(function($detail) {
                                return [
                                    'id' => $detail->id,
                                    'sparepart_id' => $detail->sparepart_id,
                                    'nomor_part' => $detail->nomor_part,
                                    'nama_part' => $detail->nama_part,
                                    'nama_merek' => $detail->nama_merek,
                                    'kode_merek' => $detail->kode_merek,
                                    'nama_satuan' => $detail->nama_satuan,
                                    'kode_satuan' => $detail->kode_satuan,
                                    'qty_requested' => $detail->qty_requested,
                                    'qty_ordered' => $detail->qty_ordered,
                                    'unit_price' => $detail->unit_price,
                                    'ppn_percentage' => $detail->ppn_percentage,
                                    'pph23_percentage' => $detail->pph23_percentage,
                                    'ppn_amount' => $detail->ppn_amount,
                                    'pph23_amount' => $detail->pph23_amount,
                                    'total_price' => $detail->total_price,
                                    'keterangan' => $detail->keterangan,
                                    'is_non_inventory' => $detail->is_non_inventory,
                                    'manual_nomor_part' => $detail->manual_nomor_part,
                                    'manual_nama_part' => $detail->manual_nama_part,
                                    'manual_nama_merek' => $detail->manual_nama_merek,
                                    'created_at' => $detail->created_at,
                                    'updated_at' => $detail->updated_at
                                ];
                            })
                        ];
                    })
                    ->toArray();
                $totalRecords += count($transactions['purchase_orders']);
            } catch (Exception $e) {
                $errors['purchase_orders'] = $e->getMessage();
                Log::error("Failed to fetch purchase orders", ['error' => $e->getMessage()]);
            }

            try {
                $transactions['delivery_orders'] = DeliveryOrder::where('lokasi_id', $siteId)
                    ->where('updated_at', '>', $since)
                    ->limit($limit)
                    ->get()
                    ->toArray();
                $totalRecords += count($transactions['delivery_orders']);
            } catch (Exception $e) {
                $errors['delivery_orders'] = $e->getMessage();
                Log::error("Failed to fetch delivery orders", ['error' => $e->getMessage()]);
            }

            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log
            $this->updateSyncLog($syncLogId, SyncLog::STATUS_SUCCESS, [
                'records_count' => $totalRecords,
                'duration_ms' => $duration,
                'errors' => $errors
            ]);

            return response()->json([
                'success' => true,
                'data' => $transactions,
                'sync_timestamp' => now(),
                'records_count' => $totalRecords,
                'errors' => $errors,
                'duration_ms' => $duration,
                'site_id' => $siteId
            ]);

        } catch (Exception $e) {
            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log with failure
            if ($syncLogId) {
                $this->updateSyncLog($syncLogId, SyncLog::STATUS_FAILED, [
                    'error' => $e->getMessage(),
                    'duration_ms' => $duration
                ]);
            }

            Log::error('Transactions API failed', [
                'site_id' => $siteId,
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ], 500);
        }
    }

    /**
     * Health check endpoint with comprehensive status
     */
    public function healthCheck()
    {
        $startTime = microtime(true);

        try {
            // Check database connection
            $dbStatus = $this->checkDatabaseConnection();

            // Check system resources
            $systemStatus = $this->checkSystemResources();

            // Check recent sync activity
            $syncStatus = $this->checkRecentSyncActivity();

            $duration = round((microtime(true) - $startTime) * 1000);

            $overallStatus = 'healthy';
            if (!$dbStatus['connected'] || $systemStatus['memory_usage'] > 90) {
                $overallStatus = 'degraded';
            }

            return response()->json([
                'status' => $overallStatus,
                'timestamp' => now(),
                'version' => config('app.version', '1.0.0'),
                'database' => $dbStatus,
                'system' => $systemStatus,
                'sync' => $syncStatus,
                'duration_ms' => $duration
            ]);

        } catch (Exception $e) {
            $duration = round((microtime(true) - $startTime) * 1000);

            Log::error('Health check failed', [
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ]);

            return response()->json([
                'status' => 'unhealthy',
                'timestamp' => now(),
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ], 500);
        }
    }

    /**
     * Process transaction from site with conflict detection
     */
    protected function processTransaction($transaction, $siteId)
    {
        try {
            $modelClass = $this->getTransactionModelClass($transaction['type']);

            if (!$modelClass) {
                throw new Exception("Unknown transaction type: {$transaction['type']}");
            }

            $data = $transaction['data'];
            $data['lokasi_id'] = $siteId; // Ensure site ID is set

            // Check for conflicts
            $existingEntity = $modelClass::find($data['id']);
            if ($existingEntity) {
                $conflict = $this->detectConflict($existingEntity, $data);
                if ($conflict) {
                    // Log conflict but continue processing
                    Log::warning("Transaction conflict detected", [
                        'type' => $transaction['type'],
                        'id' => $data['id'],
                        'conflict' => $conflict
                    ]);
                }
            }

            // Update or create entity
            $entity = $modelClass::updateOrCreate(
                ['id' => $data['id']],
                $data
            );

            // Handle details for Purchase Order
            if ($transaction['type'] === 'purchase_orders' && isset($data['details'])) {
                // Delete existing details
                $entity->details()->delete();

                // Create new details
                foreach ($data['details'] as $detailData) {
                    $entity->details()->create($detailData);
                }
            }

            // Mark as synced
            $entity->update([
                'sync_status' => 'synced',
                'updated_at_sync' => now()
            ]);

            return [
                'success' => true,
                'entity_id' => $entity->id
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Single endpoint for bidirectional sync - Site hits this endpoint
     * Automatically syncs master data, transactions, and inventory both ways
     */
    public function syncAllData(Request $request)
    {
        $startTime = microtime(true);
        $syncLogId = null;

        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'site_id' => 'required|integer',
                'last_sync_time' => 'nullable|date',
                'send_transactions' => 'nullable|array',
                'send_inventory' => 'nullable|array',
                'sync_timestamp' => 'required|date'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Invalid request parameters',
                    'details' => $validator->errors()
                ], 400);
            }

            $siteId = $request->get('site_id');
            $lastSyncTime = $request->get('last_sync_time');
            $sendTransactions = $request->get('send_transactions', []);
            $sendInventory = $request->get('send_inventory', []);
            $syncTimestamp = $request->get('sync_timestamp');

            // Create sync log
            $syncLogId = $this->createSyncLog(
                SyncLog::TYPE_TRANSACTION,
                'sync_all_data',
                0,
                SyncLog::ACTION_SYNC,
                SyncLog::DIRECTION_BIDIRECTIONAL,
                [
                    'site_id' => $siteId,
                    'transaction_count' => count($sendTransactions),
                    'inventory_count' => count($sendInventory)
                ],
                $siteId
            );

            $results = [
                'master_data' => ['success' => false, 'records' => 0, 'errors' => []],
                'transactions_to_ho' => ['success' => false, 'processed' => 0, 'errors' => []],
                'transactions_from_ho' => ['success' => false, 'records' => 0, 'errors' => []],
                'inventory_to_ho' => ['success' => false, 'processed' => 0, 'errors' => []],
                'inventory_from_ho' => ['success' => false, 'records' => 0, 'errors' => []]
            ];

            DB::beginTransaction();

            try {
                // 1. Send master data from HO to Site
                $this->info('📥 Sending master data to site...');
                $masterDataResult = $this->getMasterDataForSync($siteId, $lastSyncTime);
                $results['master_data'] = $masterDataResult;

                // 2. Receive transactions from Site to HO
                if (!empty($sendTransactions)) {
                    $this->info('📤 Receiving transactions from site...');
                    $transactionResult = $this->processTransactionsFromSite($sendTransactions, $siteId);
                    $results['transactions_to_ho'] = $transactionResult;
                }

                // 3. Send transactions from HO to Site
                $this->info('📥 Sending transactions to site...');
                $transactionsFromHO = $this->getTransactionsForSiteSync($siteId, $lastSyncTime);
                $results['transactions_from_ho'] = $transactionsFromHO;

                // 4. Receive inventory from Site to HO
                if (!empty($sendInventory)) {
                    $this->info('📤 Receiving inventory from site...');
                    $inventoryResult = $this->processInventoryFromSite($sendInventory, $siteId);
                    $results['inventory_to_ho'] = $inventoryResult;
                }

                // 5. Send inventory from HO to Site
                $this->info('📥 Sending inventory to site...');
                $inventoryFromHO = $this->getInventoryForSiteSync($siteId, $lastSyncTime);
                $results['inventory_from_ho'] = $inventoryFromHO;

                DB::commit();

            } catch (Exception $e) {
                DB::rollback();
                throw $e;
            }

            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log
            $this->updateSyncLog($syncLogId, SyncLog::STATUS_SUCCESS, [
                'results' => $results,
                'duration_ms' => $duration
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bidirectional sync completed successfully',
                'results' => $results,
                'sync_timestamp' => now(),
                'duration_ms' => $duration,
                'site_id' => $siteId
            ]);

        } catch (Exception $e) {
            $duration = round((microtime(true) - $startTime) * 1000);

            // Update sync log with failure
            if ($syncLogId) {
                $this->updateSyncLog($syncLogId, SyncLog::STATUS_FAILED, [
                    'error' => $e->getMessage(),
                    'duration_ms' => $duration
                ]);
            }

            Log::error('Sync all data failed', [
                'site_id' => $request->get('site_id'),
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ]);

            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'duration_ms' => $duration
            ], 500);
        }
    }

    /**
     * Process inventory from site with conflict detection
     */
    protected function processInventory($item, $siteId)
    {
        try {
            $data = $item;
            $data['lokasi_id'] = $siteId; // Ensure site ID is set

            // Check for conflicts
            $existingItem = Inventory::find($data['id']);
            if ($existingItem) {
                $conflict = $this->detectConflict($existingItem, $data);
                if ($conflict) {
                    // Log conflict but continue processing
                    Log::warning("Inventory conflict detected", [
                        'id' => $data['id'],
                        'conflict' => $conflict
                    ]);
                }
            }

            // Update or create inventory item
            $inventory = Inventory::updateOrCreate(
                ['id' => $data['id']],
                $data
            );

            // Mark as synced
            $inventory->update([
                'sync_status' => 'synced',
                'updated_at_sync' => now()
            ]);

            return [
                'success' => true,
                'inventory_id' => $inventory->id
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get transaction model class
     */
    protected function getTransactionModelClass($type)
    {
        $modelMap = [
            'order_lists' => OrderList::class,
            'purchase_orders' => PurchaseOrder::class,
            'delivery_orders' => DeliveryOrder::class,
            'stock_opnames' => StockOpname::class,
        ];

        return $modelMap[$type] ?? null;
    }

    /**
     * Detect data conflicts
     */
    protected function detectConflict($existingEntity, $newData)
    {
        $conflicts = [];

        foreach ($newData as $field => $value) {
            if (in_array($field, ['id', 'created_at', 'updated_at', 'created_at_sync', 'updated_at_sync'])) {
                continue;
            }

            if (isset($existingEntity->$field) && $existingEntity->$field != $value) {
                $conflicts[$field] = [
                    'existing' => $existingEntity->$field,
                    'new' => $value
                ];
            }
        }

        return empty($conflicts) ? null : $conflicts;
    }

    /**
     * Check database connection
     */
    protected function checkDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            return [
                'connected' => true,
                'driver' => DB::connection()->getDriverName(),
                'database' => DB::connection()->getDatabaseName()
            ];
        } catch (Exception $e) {
            return [
                'connected' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Check system resources
     */
    protected function checkSystemResources()
    {
        $memoryUsage = memory_get_usage(true);
        $memoryLimit = ini_get('memory_limit');
        $memoryUsagePercent = ($memoryUsage / $this->parseMemoryLimit($memoryLimit)) * 100;

        return [
            'memory_usage' => round($memoryUsagePercent, 2),
            'memory_used' => $this->formatBytes($memoryUsage),
            'memory_limit' => $memoryLimit,
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version()
        ];
    }

    /**
     * Check recent sync activity
     */
    protected function checkRecentSyncActivity()
    {
        try {
            $recentSyncs = SyncLog::where('sync_timestamp', '>=', now()->subHour())
                ->count();

            $failedSyncs = SyncLog::where('sync_timestamp', '>=', now()->subHour())
                ->where('status', SyncLog::STATUS_FAILED)
                ->count();

            return [
                'recent_syncs' => $recentSyncs,
                'failed_syncs' => $failedSyncs,
                'success_rate' => $recentSyncs > 0 ? round((($recentSyncs - $failedSyncs) / $recentSyncs) * 100, 2) : 100
            ];
        } catch (Exception $e) {
            return [
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Parse memory limit
     */
    protected function parseMemoryLimit($limit)
    {
        $limit = trim($limit);
        $last = strtolower($limit[strlen($limit) - 1]);
        $limit = (int) $limit;

        switch ($last) {
            case 'g':
                $limit *= 1024;
            case 'm':
                $limit *= 1024;
            case 'k':
                $limit *= 1024;
        }

        return $limit;
    }

    /**
     * Format bytes
     */
    protected function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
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
            'ho_id' => 1,
            'sync_timestamp' => now()
        ]);
    }

    /**
     * Update sync log entry
     */
    protected function updateSyncLog($syncLogId, $status, $additionalData = [])
    {
        $syncLog = SyncLog::find($syncLogId);
        if ($syncLog) {
            $syncLog->update(array_merge([
                'status' => $status,
                'sync_timestamp' => now()
            ], $additionalData));
        }
    }
}
