<?php
/**
 * HO SERVER SYNC CONTROLLER
 *
 * Copy file ini ke HO server di: app/Http/Controllers/SyncController.php
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;
use App\Models\OrderList;
use App\Models\OrderListDetail;
use App\Models\PurchaseOrder;
use App\Models\DeliveryOrder;
use App\Models\StockOpname;
use App\Models\PermohonanBarang;
use App\Models\PermohonanBarangDetail;
use App\Models\PurchaseOrderDetail;
use App\Models\PurchaseOrderBiayaTambahan;
use App\Models\PurchaseOrderOrderList;
use App\Models\OrderListPo;
use Carbon\Carbon;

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
            case 'order_list_details':
                $this->syncOrderListDetail($data);
                break;
            case 'purchase_orders':
                $this->syncPurchaseOrder($data);
                break;
            case 'purchase_order_details':
                $this->syncPurchaseOrderDetail($data);
                break;
            case 'purchase_order_biaya_tambahan':
                $this->syncPurchaseOrderBiayaTambahan($data);
                break;
            case 'purchase_order_order_list':
                $this->syncPurchaseOrderOrderList($data);
                break;
            case 'order_list_po':
                $this->syncOrderListPo($data);
                break;
            case 'delivery_orders':
                $this->syncDeliveryOrder($data);
                break;
            case 'stock_opnames':
                $this->syncStockOpname($data);
                break;
            case 'work_orders':
                $this->syncWorkOrder($data);
                break;
            case 'work_order_details':
                $this->syncWorkOrderDetail($data);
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
        // Extract details from data
        $details = $data['details'] ?? [];
        unset($data['details']); // Remove details from main data

        // Sync OrderList
        OrderList::updateOrCreate(
            ['id' => $data['id']],
            $data
        );

        // Sync OrderListDetails
        if (!empty($details)) {
            foreach ($details as $detail) {
                OrderListDetail::updateOrCreate(
                    ['id' => $detail['id']],
                    $detail
                );
            }
        }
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

    /**
     * Sync Work Order (Permohonan Barang)
     */
    private function syncWorkOrder(array $data): void
    {
        PermohonanBarang::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Work Order Detail
     */
    private function syncWorkOrderDetail(array $data): void
    {
        PermohonanBarangDetail::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Order List Detail
     */
    private function syncOrderListDetail(array $data): void
    {
        OrderListDetail::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Purchase Order Detail
     */
    private function syncPurchaseOrderDetail(array $data): void
    {
        PurchaseOrderDetail::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Purchase Order Biaya Tambahan
     */
    private function syncPurchaseOrderBiayaTambahan(array $data): void
    {
        PurchaseOrderBiayaTambahan::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Purchase Order Order List Relationship
     */
    private function syncPurchaseOrderOrderList(array $data): void
    {
        PurchaseOrderOrderList::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Order List PO Relationship
     */
    private function syncOrderListPo(array $data): void
    {
        OrderListPo::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Fetch transactions for site sync
     */
    public function fetchTransactions(Request $request): JsonResponse
    {
        try {
            $siteId = $request->get('site_id');
            $lastSyncTime = $request->get('last_sync_time');

            if (!$siteId) {
                return response()->json([
                    'success' => false,
                    'error' => 'Site ID is required'
                ], 400);
            }

            $lastSyncTime = $lastSyncTime ? Carbon::parse($lastSyncTime) : Carbon::now()->subDays(7);

            // Get transactions for the site
            $transactions = [];

            // Get purchase orders for the site
            // FIXED: Include POs that might have been synced with different lokasi_id
            // Also include POs from HO that should be synced to all sites
            $purchaseOrders = PurchaseOrder::where(function($query) use ($siteId) {
                    $query->where('lokasi_id', $siteId)
                          ->orWhere('nomor_po', 'LIKE', '%/PO-' . $siteId . '/%')
                          ->orWhere('nomor_po', 'LIKE', '%/PO-HO/%'); // Include HO POs
                })
                ->where('updated_at', '>', $lastSyncTime)
                ->get();

            foreach ($purchaseOrders as $po) {
                $transactions[] = [
                    'type' => 'purchase_orders',
                    'id' => $po->id,
                    'data' => $po->toArray()
                ];
            }

            // Get purchase order details for the site
            $poDetails = PurchaseOrderDetail::whereHas('purchaseOrder', function($query) use ($siteId) {
                $query->where(function($q) use ($siteId) {
                    $q->where('lokasi_id', $siteId)
                      ->orWhere('nomor_po', 'LIKE', '%/PO-' . $siteId . '/%')
                      ->orWhere('nomor_po', 'LIKE', '%/PO-HO/%');
                });
            })
                ->where('updated_at', '>', $lastSyncTime)
                ->get();

            foreach ($poDetails as $detail) {
                $transactions[] = [
                    'type' => 'purchase_order_details',
                    'id' => $detail->id,
                    'data' => $detail->toArray()
                ];
            }

            // Get purchase order biaya tambahan for the site
            $poBiaya = PurchaseOrderBiayaTambahan::whereHas('purchaseOrder', function($query) use ($siteId) {
                $query->where(function($q) use ($siteId) {
                    $q->where('lokasi_id', $siteId)
                      ->orWhere('nomor_po', 'LIKE', '%/PO-' . $siteId . '/%')
                      ->orWhere('nomor_po', 'LIKE', '%/PO-HO/%');
                });
            })
                ->where('updated_at', '>', $lastSyncTime)
                ->get();

            foreach ($poBiaya as $biaya) {
                $transactions[] = [
                    'type' => 'purchase_order_biaya_tambahan',
                    'id' => $biaya->id,
                    'data' => $biaya->toArray()
                ];
            }

            // Get purchase order order list relationships for the site
            $poOlRelations = PurchaseOrderOrderList::whereHas('purchaseOrder', function($query) use ($siteId) {
                $query->where(function($q) use ($siteId) {
                    $q->where('lokasi_id', $siteId)
                      ->orWhere('nomor_po', 'LIKE', '%/PO-' . $siteId . '/%')
                      ->orWhere('nomor_po', 'LIKE', '%/PO-HO/%');
                });
            })
                ->where(function($query) use ($lastSyncTime) {
                    // Include records that either:
                    // 1. Have updated_at > lastSyncTime (normal case)
                    // 2. Have NULL updated_at but have created_at > lastSyncTime (legacy data)
                    // 3. Have NULL timestamps but sync_status is NULL or 'pending' (unsynced data)
                    $query->where('updated_at', '>', $lastSyncTime)
                          ->orWhere(function($q) use ($lastSyncTime) {
                              $q->whereNull('updated_at')
                                ->where('created_at', '>', $lastSyncTime);
                          })
                          ->orWhere(function($q) {
                              $q->whereNull('updated_at')
                                ->whereNull('created_at')
                                ->where(function($subQ) {
                                    $subQ->whereNull('sync_status')
                                         ->orWhere('sync_status', 'pending');
                                });
                          });
                })
                ->get();

            foreach ($poOlRelations as $relation) {
                $transactions[] = [
                    'type' => 'purchase_order_order_list',
                    'id' => $relation->id,
                    'data' => $relation->toArray()
                ];
            }

            // Get order list po relationships for the site
            $orderListPoRelations = OrderListPo::whereHas('orderList', function($query) use ($siteId) {
                $query->where('lokasi_id', $siteId);
            })
                ->where(function($query) use ($lastSyncTime) {
                    // Include records that either:
                    // 1. Have updated_at > lastSyncTime (normal case)
                    // 2. Have NULL updated_at but have created_at > lastSyncTime (legacy data)
                    // 3. Have NULL timestamps but sync_status is NULL or 'pending' (unsynced data)
                    $query->where('updated_at', '>', $lastSyncTime)
                          ->orWhere(function($q) use ($lastSyncTime) {
                              $q->whereNull('updated_at')
                                ->where('created_at', '>', $lastSyncTime);
                          })
                          ->orWhere(function($q) {
                              $q->whereNull('updated_at')
                                ->whereNull('created_at')
                                ->where(function($subQ) {
                                    $subQ->whereNull('sync_status')
                                         ->orWhere('sync_status', 'pending');
                                });
                          });
                })
                ->get();

            foreach ($orderListPoRelations as $relation) {
                $transactions[] = [
                    'type' => 'order_list_po',
                    'id' => $relation->id,
                    'data' => $relation->toArray()
                ];
            }

            // Get delivery orders for the site
            $deliveryOrders = DeliveryOrder::where('lokasi_id', $siteId)
                ->where('updated_at', '>', $lastSyncTime)
                ->get();

            foreach ($deliveryOrders as $do) {
                $transactions[] = [
                    'type' => 'delivery_orders',
                    'id' => $do->id,
                    'data' => $do->toArray()
                ];
            }

            // Get stock opnames for the site
            $stockOpnames = StockOpname::where('lokasi_id', $siteId)
                ->where('updated_at', '>', $lastSyncTime)
                ->get();

            foreach ($stockOpnames as $so) {
                $transactions[] = [
                    'type' => 'stock_opnames',
                    'id' => $so->id,
                    'data' => $so->toArray()
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $transactions,
                'count' => count($transactions)
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
