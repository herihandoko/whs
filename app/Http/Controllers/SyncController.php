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
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptDetail;
use App\Models\StockOut;
use App\Models\StockOutItem;
use App\Models\MasterDataLokasi;
use App\Models\MasterSupplier;
use App\Models\Sparepart;
use App\Models\User;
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
            case 'goods_receipts':
                $this->syncGoodsReceipt($data);
                break;
            case 'goods_receipt_details':
                $this->syncGoodsReceiptDetail($data);
                break;
            case 'stock_outs':
                $this->syncStockOut($data);
                break;
            case 'stock_out_items':
                $this->syncStockOutItem($data);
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
     * Sync Goods Receipt
     */
    private function syncGoodsReceipt($data)
    {
        GoodsReceipt::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Goods Receipt Detail
     */
    private function syncGoodsReceiptDetail($data)
    {
        GoodsReceiptDetail::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Stock Out
     */
    private function syncStockOut($data)
    {
        StockOut::updateOrCreate(
            ['id' => $data['id']],
            $data
        );
    }

    /**
     * Sync Stock Out Item
     */
    private function syncStockOutItem($data)
    {
        StockOutItem::updateOrCreate(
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
     * Fetch master data for site sync
     */
    public function fetchMasterData(Request $request, $siteId = null): JsonResponse
    {
        try {
            $siteId = $siteId ?: $request->get('site_id');
            $lastSyncTime = $request->get('last_sync_time');

            if (!$siteId) {
                return response()->json([
                    'success' => false,
                    'error' => 'Site ID is required'
                ], 400);
            }

            $lastSyncTime = $lastSyncTime ? Carbon::parse($lastSyncTime) : Carbon::now()->subDays(7);

            // Get master data for the site
            $masterData = [];

            // Get locations (always return all for initial sync)
            $locations = MasterDataLokasi::all();
            foreach ($locations as $location) {
                $locationData = [
                    'id' => $location->id,
                    'lokasi_nama' => $location->lokasi_nama,
                    'lokasi_alamat' => $location->lokasi_alamat,
                    'lokasi_kota' => $location->lokasi_kota,
                    'lokasi_provinsi' => $location->lokasi_provinsi,
                    'lokasi_negara' => $location->lokasi_negara,
                    'lokasi_kode_pos' => $location->lokasi_kode_pos,
                    'lokasi_telepon' => $location->lokasi_telepon,
                    'lokasi_email' => $location->lokasi_email,
                    'created_at' => $location->created_at,
                    'updated_at' => $location->updated_at,
                ];

                $masterData[] = [
                    'type' => 'lokasi',
                    'id' => $location->id,
                    'data' => $locationData
                ];
            }

            // Get suppliers (always return all for initial sync)
            $suppliers = MasterSupplier::all();
            foreach ($suppliers as $supplier) {
                $supplierData = [
                    'id' => $supplier->id,
                    'nama_supplier' => $supplier->nama_supplier,
                    'alamat' => $supplier->alamat,
                    'kota' => $supplier->kota,
                    'propinsi' => $supplier->propinsi,
                    'negara' => $supplier->negara,
                    'kode_pos' => $supplier->kode_pos,
                    'telepon' => $supplier->telepon,
                    'email' => $supplier->email,
                    'kontak_person' => $supplier->kontak_person,
                    'created_at' => $supplier->created_at,
                    'updated_at' => $supplier->updated_at,
                ];

                $masterData[] = [
                    'type' => 'suppliers',
                    'id' => $supplier->id,
                    'data' => $supplierData
                ];
            }

            // Get spareparts (always return all for initial sync)
            $spareparts = Sparepart::all();
            foreach ($spareparts as $sparepart) {
                $sparepartData = [
                    'id' => $sparepart->id,
                    'nama_part' => $sparepart->nama_part,
                    'part_number' => $sparepart->part_number,
                    'merek_id' => $sparepart->merek_id,
                    'satuan_id' => $sparepart->satuan_id,
                    'kelompok_id' => $sparepart->kelompok_id,
                    'posisi_barang_id' => $sparepart->posisi_barang_id,
                    'supplier_id' => $sparepart->supplier_id,
                    'unit_price' => $sparepart->unit_price,
                    'jenis_barang_id' => $sparepart->jenis_barang_id,
                    'peringatan_stock' => $sparepart->peringatan_stock,
                    'is_non_inventory' => $sparepart->is_non_inventory,
                    'created_at' => $sparepart->created_at,
                    'updated_at' => $sparepart->updated_at,
                ];

                $masterData[] = [
                    'type' => 'spareparts',
                    'id' => $sparepart->id,
                    'data' => $sparepartData
                ];
            }

            // Get users (always return all for initial sync)
            $users = User::all();
            foreach ($users as $user) {
                $userData = [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'email_verified_at' => $user->email_verified_at,
                    'jabatan_id' => $user->jabatan_id,
                    'lokasi_id' => $user->lokasi_id,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ];

                $masterData[] = [
                    'type' => 'users',
                    'id' => $user->id,
                    'data' => $userData
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $masterData,
                'count' => count($masterData)
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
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

            // Get goods receipts for the site
            $goodsReceipts = GoodsReceipt::where('lokasi_id', $siteId)
                ->where('updated_at', '>', $lastSyncTime)
                ->get();

            foreach ($goodsReceipts as $gr) {
                $transactions[] = [
                    'type' => 'goods_receipts',
                    'id' => $gr->id,
                    'data' => $gr->toArray()
                ];
            }

            // Get goods receipt details for the site
            $goodsReceiptDetails = GoodsReceiptDetail::whereHas('goodsReceipt', function($query) use ($siteId) {
                $query->where('lokasi_id', $siteId);
            })
                ->where('updated_at', '>', $lastSyncTime)
                ->get();

            foreach ($goodsReceiptDetails as $detail) {
                $transactions[] = [
                    'type' => 'goods_receipt_details',
                    'id' => $detail->id,
                    'data' => $detail->toArray()
                ];
            }

            // Get stock outs for the site
            $stockOuts = StockOut::where('lokasi_id', $siteId)
                ->where('updated_at', '>', $lastSyncTime)
                ->get();

            foreach ($stockOuts as $so) {
                $transactions[] = [
                    'type' => 'stock_outs',
                    'id' => $so->id,
                    'data' => $so->toArray()
                ];
            }

            // Get stock out items for the site
            $stockOutItems = StockOutItem::whereHas('stockOut', function($query) use ($siteId) {
                $query->where('lokasi_id', $siteId);
            })
                ->where('updated_at', '>', $lastSyncTime)
                ->get();

            foreach ($stockOutItems as $item) {
                $transactions[] = [
                    'type' => 'stock_out_items',
                    'id' => $item->id,
                    'data' => $item->toArray()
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
