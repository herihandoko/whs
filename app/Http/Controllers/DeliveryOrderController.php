<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use App\Models\DeliveryOrderDetail;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\MasterSupplier;
use App\Models\Sparepart;
use App\Models\Inventory;
use App\Services\LocationAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DeliveryOrderController extends Controller
{
    protected $locationService;

    public function __construct()
    {
        $this->middleware('permission:delivery-order-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:delivery-order-create', ['only' => ['create', 'store', 'getPODetails']]);
        $this->middleware('permission:delivery-order-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delivery-order-delete', ['only' => ['destroy']]);
        $this->middleware('permission:delivery-order-submit', ['only' => ['submit', 'cancel']]);
        $this->middleware('permission:delivery-order-acknowledge', ['only' => ['acknowledge']]);
        $this->middleware('permission:delivery-order-approve', ['only' => ['approve', 'reject']]);
        $this->middleware('permission:delivery-order-process', ['only' => ['inTransit', 'deliver', 'receive', 'close']]);
        $this->locationService = new LocationAccessService();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $currentUser = Auth::user();

        $query = DeliveryOrder::with(['purchaseOrder', 'supplier', 'creator', 'lokasi'])
            ->withCount('details');

        // If user is not HO or super-admin, filter by their location
        if (!$currentUser->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $query->where(function($q) use ($currentUser) {
                $q->where('sending_lokasi_id', $currentUser->id_lokasi)
                  ->orWhere('receiving_lokasi_id', $currentUser->id_lokasi);
            });
        }

        // Apply filters
        if ($request->filled('nomor_do')) {
            $query->where('nomor_do', 'like', '%' . $request->nomor_do . '%');
        }

        if ($request->filled('nomor_po')) {
            $query->whereHas('purchaseOrder', function($q) use ($request) {
                $q->where('nomor_po', 'like', '%' . $request->nomor_po . '%');
            });
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('tanggal_do')) {
            $query->whereDate('tanggal_do', $request->tanggal_do);
        }

        // Filter by part number
        if ($request->filled('nomor_part')) {
            $query->whereHas('details', function($q) use ($request) {
                $q->where('nomor_part', 'like', '%' . $request->nomor_part . '%');
            });
        }



        $deliveryOrders = $query->orderBy('created_at', 'desc')->paginate(10);

        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $statuses = DeliveryOrder::getStatusLabels();
        $priorities = DeliveryOrder::getPriorityLabels();
        // $spareparts = Sparepart::orderBy('nomor_part')->get();

        return view('delivery-order.index', compact('deliveryOrders', 'suppliers', 'statuses', 'priorities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $accessibleLocationIds = $this->locationService->getAccessibleLocationIds();

        // Get PO that can be used for DO creation (accessible locations)
        // Allow multiple DOs from the same PO as long as there are remaining quantities
        $purchaseOrders = PurchaseOrder::with(['lokasi', 'supplier', 'goodsReceipts', 'details'])
            ->where(function($query) {
                $query->where('status', PurchaseOrder::STATUS_APPROVED)
                      ->orWhere('status', PurchaseOrder::STATUS_PROCESSED)
                      ->orWhere('status', PurchaseOrder::STATUS_CLOSED);
            })
            // ->whereIn('lokasi_id', [18, 19]) // Temporary hardcoded for debugging
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function($po) {
                // Only include PO that can be used for DO creation
                $canBeUsed = $po->canBeUsedForDO();

                // Debug logging
                Log::info('DO Create: Checking PO eligibility', [
                    'po_id' => $po->id,
                    'nomor_po' => $po->nomor_po,
                    'status' => $po->status,
                    'has_gr' => $po->hasReceivedGoodsReceipt(),
                    'remaining_qty' => $po->getRemainingQuantity(),
                    'has_active_do' => $po->hasActiveDeliveryOrders(),
                    'can_be_used' => $canBeUsed
                ]);

                return $canBeUsed;
            });

        // Get Order Lists that can be used for DO creation (with stock availability check)
        // Note: OL that have relationship with PO will be filtered out by canBeUsedForDO() method
        // because they should be processed via PO workflow, not directly via DO

        // Load OrderLists dengan relasi yang diperlukan
        $orderLists = \App\Models\OrderList::with(['lokasi', 'details.sparepart'])
            ->whereIn('lokasi_id', $accessibleLocationIds)
            ->orderBy('created_at', 'desc')
            ->get();

        // Debug logging untuk melihat semua OL yang di-load
        Log::info('DO Create: All OrderLists loaded', [
            'total_ol' => $orderLists->count(),
            'ol_details' => $orderLists->map(function($ol) {
                return [
                    'id' => $ol->id,
                    'nomor_ol' => $ol->nomor_ol,
                    'status' => $ol->status,
                    'expired' => $ol->isExpired(),
                    'has_po_relationship' => $ol->hasPurchaseOrderRelationship(),
                    'po_count' => $ol->purchaseOrders->count(),
                    'can_be_used_for_do' => $ol->canBeUsedForDO()
                ];
            })
        ]);

        // Test query langsung untuk memastikan relasi berfungsi
        $testOL = \App\Models\OrderList::with('purchaseOrders')->first();
        if ($testOL) {
            Log::info('DO Create: Test OL relationship', [
                'test_ol_id' => $testOL->id,
                'test_ol_nomor' => $testOL->nomor_ol,
                'po_relationship_exists' => $testOL->purchaseOrders()->exists(),
                'po_count' => $testOL->purchaseOrders->count(),
                'po_ids' => $testOL->purchaseOrders->pluck('id')->toArray()
            ]);
        }

        // Test query manual untuk tabel pivot
        $pivotData = \Illuminate\Support\Facades\DB::table('purchase_order_order_list')->get();
        Log::info('DO Create: Pivot table data', [
            'pivot_records' => $pivotData->toArray()
        ]);

        // Filter OL yang bisa digunakan untuk DO menggunakan query manual untuk PO relationship
        $filteredOrderLists = $orderLists->filter(function($ol) {
            // Check basic conditions first
            if ($ol->status !== \App\Models\OrderList::STATUS_SUBMITTED) {
                Log::info('DO Create: OrderList filtered out - status not submitted', [
                    'ol_id' => $ol->id,
                    'nomor_ol' => $ol->nomor_ol,
                    'status' => $ol->status
                ]);
                return false;
            }

            if ($ol->isExpired()) {
                Log::info('DO Create: OrderList filtered out - expired', [
                    'ol_id' => $ol->id,
                    'nomor_ol' => $ol->nomor_ol,
                    'expired_date' => $ol->masa_aktif
                ]);
                return false;
            }

            if ($ol->status === \App\Models\OrderList::STATUS_CANCELLED) {
                Log::info('DO Create: OrderList filtered out - cancelled', [
                    'ol_id' => $ol->id,
                    'nomor_ol' => $ol->nomor_ol
                ]);
                return false;
            }

            if ($ol->status === \App\Models\OrderList::STATUS_PROCESSED_TO_DO) {
                Log::info('DO Create: OrderList filtered out - already processed to DO', [
                    'ol_id' => $ol->id,
                    'nomor_ol' => $ol->nomor_ol
                ]);
                return false;
            }

            // Check PO relationship using manual query to ensure accuracy
            $hasPORelationship = \Illuminate\Support\Facades\DB::table('purchase_order_order_list')
                ->where('order_list_id', $ol->id)
                ->exists();

            if ($hasPORelationship) {
                Log::info('DO Create: OrderList filtered out - has PO relationship', [
                    'ol_id' => $ol->id,
                    'nomor_ol' => $ol->nomor_ol,
                    'po_relationship_found' => true
                ]);
                return false;
            }

            // Check if all items in OL have stock in HO
            $inventoryService = app(\App\Services\InventoryService::class);
            $stockAvailable = $inventoryService->checkOrderListStockInHO($ol);

            if (!$stockAvailable) {
                Log::info('DO Create: OrderList filtered out due to stock', [
                    'ol_id' => $ol->id,
                    'nomor_ol' => $ol->nomor_ol,
                    'reason' => 'stock not available in HO'
                ]);
                return false;
            }

            Log::info('DO Create: OrderList passed all filters', [
                'ol_id' => $ol->id,
                'nomor_ol' => $ol->nomor_ol,
                'status' => $ol->status
            ]);

            return true;
        });

        Log::info('DO Create: OrderLists after filtering', [
            'total_filtered' => $filteredOrderLists->count(),
            'filtered_ol_details' => $filteredOrderLists->map(function($ol) {
                return [
                    'id' => $ol->id,
                    'nomor_ol' => $ol->nomor_ol,
                    'status' => $ol->status
                ];
            })
        ]);

        // Get accessible locations for form
        $locations = $this->locationService->getAccessibleLocations();

        // Generate DO number
        $doNumber = DeliveryOrder::generateDONumber();

        // Get suppliers for form
        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();

        // Get priorities for form
        $priorities = DeliveryOrder::getPriorityLabels();

        return view('delivery-order.create', compact('purchaseOrders', 'filteredOrderLists', 'locations', 'doNumber', 'suppliers', 'priorities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Log::info('DO Store: Request received', [
            'request_data' => $request->all(),
            'user_id' => Auth::id()
        ]);

        // Determine validation rules based on workflow
        $validationRules = [
            'nomor_do' => 'required|string|max:50|unique:delivery_orders,nomor_do',
            'tanggal_do' => 'required|date',
            'priority' => 'required|in:' . implode(',', array_keys(DeliveryOrder::getPriorityLabels())),
            'sending_lokasi_id' => 'required|exists:master_data_lokasi,id',
            'receiving_lokasi_id' => 'required|exists:master_data_lokasi,id',
            'jalur_pengiriman' => 'nullable|in:' . implode(',', array_keys(DeliveryOrder::getJalurPengirimanLabels())),
            'jasa_pengiriman' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'action_type' => 'nullable|in:save,submit',
        ];

        // Add workflow-specific validation rules
        if ($request->do_source === 'ol') {
            $validationRules['order_list_id'] = 'required|exists:order_list,id';
            $validationRules['ol_items'] = 'required|array|min:1';
            $validationRules['ol_items.*.qty_deliver'] = 'required|numeric|min:1';
            // supplier_id not required for OL workflow
        } else if ($request->do_source === 'po') {
            $validationRules['purchase_order_id'] = 'required|exists:purchase_orders,id';
            $validationRules['supplier_id'] = 'required|exists:master_supplier,id';
            $validationRules['po_items'] = 'required|array|min:1';
            $validationRules['po_items.*.qty_deliver'] = 'required|numeric|min:1';
        } else if ($request->do_source === 'manual') {
            // Manual input validation
            $validationRules['manual_items'] = 'required|array|min:1';
            $validationRules['manual_items.*.sparepart_id'] = 'required|exists:master_sparepart,id';
            $validationRules['manual_items.*.qty'] = 'required|numeric|min:1';
            $validationRules['manual_items.*.merek_id'] = 'required|exists:master_merek,id';
            $validationRules['manual_items.*.satuan_id'] = 'required|exists:master_satuan,id';
        }

        $validator = Validator::make($request->all(), $validationRules);

        // Add custom validation for location
        $validator->after(function ($validator) use ($request) {
            if ($request->sending_lokasi_id == $request->receiving_lokasi_id) {
                $validator->errors()->add('receiving_lokasi_id', 'Lokasi tujuan tidak boleh sama dengan lokasi pengirim');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            Log::info('DO Store: Starting transaction', [
                'do_source' => $request->do_source,
                'order_list_id' => $request->order_list_id,
                'purchase_order_id' => $request->purchase_order_id
            ]);

            // Initialize variables
            $purchaseOrder = null;
            $supplier = null;
            $orderList = null;

            // Handle different workflows
            if ($request->do_source === 'ol') {
                Log::info('DO Store: Processing OL workflow', ['order_list_id' => $request->order_list_id]);

                try {
                    // OL workflow: Get Order List info
                    $orderList = \App\Models\OrderList::with(['details.sparepart.satuan'])->findOrFail($request->order_list_id);
                    Log::info('DO Store: OrderList found', ['order_list_id' => $orderList->id, 'details_count' => $orderList->details->count()]);
                } catch (\Exception $e) {
                    Log::error('DO Store: Error finding OrderList', ['error' => $e->getMessage(), 'order_list_id' => $request->order_list_id]);
                    throw $e;
                }

                // Create DO for OL workflow
                try {
                    Log::info('DO Store: Creating DeliveryOrder for OL', [
                        'nomor_do' => $request->nomor_do,
                        'order_list_id' => $request->order_list_id,
                        'sending_lokasi_id' => $request->sending_lokasi_id,
                        'receiving_lokasi_id' => $request->receiving_lokasi_id
                    ]);

                    // Determine status based on action_type
                    $status = $request->input('action_type') === 'submit' ?
                             DeliveryOrder::STATUS_DELIVERED :
                             DeliveryOrder::STATUS_DRAFT;

                    $deliveryOrder = DeliveryOrder::create([
                        'nomor_do' => $request->nomor_do,
                        'order_list_id' => $request->order_list_id,
                        'purchase_order_id' => null,
                        'supplier_id' => null,
                        'supplier_name' => null,
                        'supplier_address' => null,
                        'supplier_phone' => null,
                        'supplier_email' => null,
                        'tanggal_do' => $request->tanggal_do,
                        'status' => $status,
                        'priority' => $request->priority,
                        'jalur_pengiriman' => $request->jalur_pengiriman,
                        'jasa_pengiriman' => $request->jasa_pengiriman,
                        'keterangan' => $request->keterangan,
                        'remarks' => $request->remarks,
                        'currency' => 'IDR',
                        'lokasi_id' => Auth::user()->id_lokasi,
                        'sending_lokasi_id' => $request->sending_lokasi_id,
                        'receiving_lokasi_id' => $request->receiving_lokasi_id,
                        'created_by' => Auth::id(),
                        'delivered_by' => $status === DeliveryOrder::STATUS_DELIVERED ? Auth::id() : null,
                        'delivered_at' => $status === DeliveryOrder::STATUS_DELIVERED ? now() : null,
                    ]);

                    Log::info('DO Store: DeliveryOrder created successfully', ['delivery_order_id' => $deliveryOrder->id]);
                } catch (\Exception $e) {
                    Log::error('DO Store: Error creating DeliveryOrder', ['error' => $e->getMessage()]);
                    throw $e;
                }

                // Validate quantities against remaining quantities in OL
                foreach ($request->ol_items as $index => $olItem) {
                    // Find the corresponding OL detail - prioritize detail_id over index
                    $olDetail = null;
                    if (isset($olItem['detail_id'])) {
                        $olDetail = $orderList->details->firstWhere('id', $olItem['detail_id']);
                    }
                    // Fallback to index if detail_id not found
                    if (!$olDetail) {
                        $olDetail = $orderList->details->get($index);
                    }

                    if (!$olDetail) {
                        throw new \Exception("Order List detail tidak ditemukan untuk index {$index}");
                    }

                    $qtyToDeliver = $olItem['qty_deliver'] ?? $olDetail->jumlah_permintaan;

                    // Get remaining quantity for this OL detail
                    $remainingQty = $olDetail->getRemainingQtyForDO();

                    if ($qtyToDeliver > $remainingQty) {
                        throw new \Exception("Quantity untuk item {$olDetail->nomor_part} melebihi quantity yang tersisa. Tersisa: {$remainingQty}, Diminta: {$qtyToDeliver}");
                    }
                }

                // Create DO details from OL details
                try {
                    Log::info('DO Store: Creating DO details from OL', ['details_count' => count($request->ol_items)]);

                    foreach ($request->ol_items as $index => $olItem) {
                        // Find the corresponding OL detail - prioritize detail_id over index
                        $olDetail = null;
                        if (isset($olItem['detail_id'])) {
                            $olDetail = $orderList->details->firstWhere('id', $olItem['detail_id']);
                        }
                        // Fallback to index if detail_id not found
                        if (!$olDetail) {
                            $olDetail = $orderList->details->get($index);
                        }

                        if (!$olDetail) {
                            Log::warning('DO Store: OL detail not found, skipping', [
                                'index' => $index,
                                'detail_id' => $olItem['detail_id'] ?? null
                            ]);
                            continue; // Skip if detail not found
                        }

                        // Get qty to deliver from request
                        $qtyToDeliver = $olItem['qty_deliver'] ?? $olDetail->jumlah_permintaan;

                        Log::info('DO Store: Creating DO detail', [
                            'ol_detail_id' => $olDetail->id,
                            'sparepart_id' => $olDetail->sparepart_id,
                            'jumlah_permintaan' => $olDetail->jumlah_permintaan,
                            'remaining_qty' => $olDetail->getRemainingQtyForDO(),
                            'qty_to_deliver' => $qtyToDeliver
                        ]);

                        // Get default satuan if sparepart doesn't have one
                        $satuanId = $olDetail->sparepart->satuan_id ?? \App\Models\MasterSatuan::first()->id ?? 11;

                        DeliveryOrderDetail::create([
                            'delivery_order_id' => $deliveryOrder->id,
                            'order_list_detail_id' => $olDetail->id,
                            'purchase_order_detail_id' => null,
                            'sparepart_id' => $olDetail->sparepart_id,
                            'nomor_part' => $olDetail->nomor_part,
                            'nama_part' => $olDetail->nama_part,
                            'nama_merek' => $olDetail->nama_merek,
                            'satuan_id' => $satuanId,
                            'qty_ordered' => $qtyToDeliver,
                            'qty_delivered' => $status === DeliveryOrder::STATUS_DELIVERED ? $qtyToDeliver : 0,
                            'qty_received' => 0,
                            'unit_price' => 0, // OL doesn't have pricing
                            'total_price' => 0, // OL doesn't have pricing
                            'keterangan' => $olDetail->keterangan,
                            'created_by' => Auth::id(),
                        ]);
                    }

                    Log::info('DO Store: DO details created successfully');
                } catch (\Exception $e) {
                    Log::error('DO Store: Error creating DO details', ['error' => $e->getMessage()]);
                    throw $e;
                }

                // Update Order List status only if all items are fully delivered
                // Check if all details have no remaining qty for DO
                try {
                    Log::info('DO Store: Checking if Order List should be marked as processed_to_do', ['order_list_id' => $orderList->id]);

                    $allFullyDelivered = $orderList->details->every(function($detail) {
                        return $detail->getRemainingQtyForDO() <= 0;
                    });

                    if ($allFullyDelivered) {
                        Log::info('DO Store: All items fully delivered, updating Order List status to processed_to_do', ['order_list_id' => $orderList->id]);
                        $orderList->update([
                            'status' => 'processed_to_do',
                            'updated_by' => Auth::id(),
                        ]);
                        Log::info('DO Store: Order List status updated successfully');
                    } else {
                        Log::info('DO Store: Order List still has remaining qty, keeping status as submitted', [
                            'order_list_id' => $orderList->id,
                            'remaining_details' => $orderList->details->filter(function($detail) {
                                return $detail->getRemainingQtyForDO() > 0;
                            })->map(function($detail) {
                                return [
                                    'id' => $detail->id,
                                    'nomor_part' => $detail->nomor_part,
                                    'remaining_qty' => $detail->getRemainingQtyForDO()
                                ];
                            })
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error('DO Store: Error updating Order List status', ['error' => $e->getMessage()]);
                    throw $e;
                }

            } else if ($request->do_source === 'po') {
                Log::info('DO Store: Processing PO workflow', ['purchase_order_id' => $request->purchase_order_id]);

                // PO workflow: Get PO and supplier info
                $purchaseOrder = PurchaseOrder::with(['details.sparepart.satuan', 'supplier', 'orderLists'])->findOrFail($request->purchase_order_id);
                $supplier = MasterSupplier::findOrFail($request->supplier_id);

                // Check if PO is related to any Order List
                $relatedOrderList = $purchaseOrder->orderLists->first();
                Log::info('DO Store: PO Order Lists check', [
                    'purchase_order_id' => $purchaseOrder->id,
                    'related_order_lists_count' => $purchaseOrder->orderLists->count(),
                    'first_order_list_id' => $relatedOrderList ? $relatedOrderList->id : null
                ]);

                // Validate quantities against remaining quantities in PO
                foreach ($request->po_items as $index => $poItem) {
                    // Find the corresponding PO detail - prioritize detail_id over index
                    $poDetail = null;
                    if (isset($poItem['detail_id'])) {
                        $poDetail = $purchaseOrder->details->firstWhere('id', $poItem['detail_id']);
                    }
                    // Fallback to index if detail_id not found
                    if (!$poDetail) {
                        $poDetail = $purchaseOrder->details->get($index);
                    }

                    if (!$poDetail) {
                        continue; // Skip if detail not found (item was removed)
                    }

                    $qtyToDeliver = $poItem['qty_deliver'] ?? $poDetail->qty_ordered;

                    // Get remaining quantity for this PO detail
                    $remainingQty = $poDetail->getRemainingQuantity();

                    if ($qtyToDeliver > $remainingQty) {
                        throw new \Exception("Quantity untuk item {$poDetail->nomor_part} melebihi quantity yang tersisa. Tersisa: {$remainingQty}, Diminta: {$qtyToDeliver}");
                    }
                }

                // Determine status based on action_type
                $status = $request->input('action_type') === 'submit' ?
                         DeliveryOrder::STATUS_DELIVERED :
                         DeliveryOrder::STATUS_DRAFT;

                // Create DO for PO workflow
                Log::info('DO Store: Creating DO for PO workflow', [
                    'order_list_id' => $relatedOrderList ? $relatedOrderList->id : null,
                    'purchase_order_id' => $request->purchase_order_id
                ]);

                $deliveryOrder = DeliveryOrder::create([
                    'nomor_do' => $request->nomor_do,
                    'order_list_id' => $relatedOrderList ? $relatedOrderList->id : null,
                    'purchase_order_id' => $request->purchase_order_id,
                    'supplier_id' => $request->supplier_id,
                    'supplier_name' => $supplier->nama_supplier,
                    'supplier_address' => $supplier->alamat,
                    'supplier_phone' => $supplier->telepon,
                    'supplier_email' => $supplier->email,
                    'tanggal_do' => $request->tanggal_do,
                    'status' => $status,
                    'priority' => $request->priority,
                    'jalur_pengiriman' => $request->jalur_pengiriman,
                    'jasa_pengiriman' => $request->jasa_pengiriman,
                    'keterangan' => $request->keterangan,
                    'remarks' => $request->remarks,
                    'currency' => 'IDR',
                    'lokasi_id' => Auth::user()->id_lokasi,
                    'sending_lokasi_id' => $request->sending_lokasi_id,
                    'receiving_lokasi_id' => $request->receiving_lokasi_id,
                    'created_by' => Auth::id(),
                    'delivered_by' => $status === DeliveryOrder::STATUS_DELIVERED ? Auth::id() : null,
                    'delivered_at' => $status === DeliveryOrder::STATUS_DELIVERED ? now() : null,
                ]);

                // Create DO details from PO details (only items that are in request)
                foreach ($request->po_items as $index => $poItem) {
                    // Find the corresponding PO detail - prioritize detail_id over index
                    $poDetail = null;
                    if (isset($poItem['detail_id'])) {
                        $poDetail = $purchaseOrder->details->firstWhere('id', $poItem['detail_id']);
                    }
                    // Fallback to index if detail_id not found
                    if (!$poDetail) {
                        $poDetail = $purchaseOrder->details->get($index);
                    }

                    if (!$poDetail) {
                        Log::warning('DO Store: PO detail not found, skipping', [
                            'index' => $index,
                            'detail_id' => $poItem['detail_id'] ?? null
                        ]);
                        continue; // Skip if detail not found (item was removed)
                    }

                    // Get qty to deliver from request
                    $qtyToDeliver = $poItem['qty_deliver'] ?? $poDetail->qty_ordered;

                    // Calculate adjusted total price based on qty to deliver
                    $adjustedTotalPrice = ($poDetail->unit_price * $qtyToDeliver);

                    // Get default satuan if sparepart doesn't have one
                    $satuanId = $poDetail->sparepart->satuan_id ?? \App\Models\MasterSatuan::first()->id ?? 11;

                    DeliveryOrderDetail::create([
                        'delivery_order_id' => $deliveryOrder->id,
                        'order_list_detail_id' => null,
                        'purchase_order_detail_id' => $poDetail->id,
                        'sparepart_id' => $poDetail->sparepart_id,
                        'nomor_part' => $poDetail->nomor_part,
                        'nama_part' => $poDetail->nama_part,
                        'nama_merek' => $poDetail->nama_merek,
                        'satuan_id' => $satuanId,
                        'qty_ordered' => $qtyToDeliver,
                        'qty_delivered' => $status === DeliveryOrder::STATUS_DELIVERED ? $qtyToDeliver : 0,
                        'qty_received' => 0,
                        'unit_price' => $poDetail->unit_price,
                        'total_price' => $adjustedTotalPrice,
                        'keterangan' => $poDetail->keterangan,
                        'created_by' => Auth::id(),
                    ]);
                }
            } else if ($request->do_source === 'manual') {
                Log::info('DO Store: Processing Manual workflow', ['manual_items_count' => count($request->manual_items ?? [])]);

                // Create DO for Manual workflow
                $deliveryOrder = DeliveryOrder::create([
                    'nomor_do' => $request->nomor_do,
                    'order_list_id' => null,
                    'purchase_order_id' => null,
                    'supplier_id' => null,
                    'supplier_name' => null,
                    'supplier_address' => null,
                    'supplier_phone' => null,
                    'supplier_email' => null,
                    'tanggal_do' => $request->tanggal_do,
                    'status' => DeliveryOrder::STATUS_DELIVERED,
                    'priority' => $request->priority,
                    'jalur_pengiriman' => $request->jalur_pengiriman,
                    'jasa_pengiriman' => $request->jasa_pengiriman,
                    'keterangan' => $request->keterangan,
                    'remarks' => $request->remarks,
                    'currency' => 'IDR',
                    'lokasi_id' => Auth::user()->id_lokasi,
                    'sending_lokasi_id' => $request->sending_lokasi_id,
                    'receiving_lokasi_id' => $request->receiving_lokasi_id,
                    'created_by' => Auth::id(),
                    'delivered_by' => Auth::id(),
                    'delivered_at' => now(),
                ]);

                // Create DO details from manual items
                foreach ($request->manual_items as $manualItem) {
                    $sparepart = Sparepart::findOrFail($manualItem['sparepart_id']);
                    $merek = \App\Models\MasterMerek::findOrFail($manualItem['merek_id']);
                    $satuan = \App\Models\MasterSatuan::findOrFail($manualItem['satuan_id']);

                    DeliveryOrderDetail::create([
                        'delivery_order_id' => $deliveryOrder->id,
                        'sparepart_id' => $manualItem['sparepart_id'],
                        'nomor_part' => $sparepart->nomor_part,
                        'nama_part' => $sparepart->nama_part,
                        'nama_merek' => $merek->nama_merek,
                        'satuan_id' => $manualItem['satuan_id'],
                        'qty_ordered' => $manualItem['qty'],
                        'qty_delivered' => $manualItem['qty'], // Manual workflow always delivered
                        'qty_received' => 0,
                        'unit_price' => 0,
                        'total_price' => 0,
                        'keterangan' => null,
                        'created_by' => Auth::id(),
                    ]);
                }
            }

            // Calculate total amount
            $deliveryOrder->calculateTotalAmount();

            DB::commit();

            Log::info('DO Store: Transaction committed successfully', [
                'delivery_order_id' => $deliveryOrder->id,
                'nomor_do' => $deliveryOrder->nomor_do
            ]);

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order created');

            $message = 'Delivery Order berhasil dibuat.';
            if ($request->input('action_type') === 'submit') {
                $message .= ' DO langsung berstatus Delivered.';
            } else {
                $message .= ' DO berstatus Draft.';
            }

            return redirect()->route('delivery-order.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('DO Store: Error occurred', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(DeliveryOrder $deliveryOrder)
    {
        $deliveryOrder->load([
            'details.sparepart',
            'details.satuan',
            'purchaseOrder.details',
            'supplier',
            'creator',
            'updater',
            'approver',
            'rejector',
            'deliverer',
            'receiver'
        ]);

        return view('delivery-order.show', compact('deliveryOrder'));
    }

    /**
     * Check if Delivery Order can be revised (AJAX endpoint)
     */
    public function checkRevisionEligibility(DeliveryOrder $deliveryOrder)
    {
        // Check basic revision eligibility
        if (!$deliveryOrder->canBeRevised()) {
            return response()->json([
                'can_revise' => false,
                'message' => 'Delivery Order tidak dapat direvisi karena status tidak sesuai!'
            ]);
        }

        // Check if DO has related GR
        $relatedData = $deliveryOrder->hasRelatedGoodsReceipt();

        if ($relatedData['has_gr']) {
            $message = 'Delivery Order tidak dapat direvisi karena sudah dibuatkan GR dengan nomor: ' . implode(', ', $relatedData['gr_numbers']) . '. Harap cancel GR tersebut terlebih dahulu.';

            return response()->json([
                'can_revise' => false,
                'message' => $message,
                'related_data' => $relatedData
            ]);
        }

        return response()->json([
            'can_revise' => true,
            'message' => 'Delivery Order dapat direvisi.'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DeliveryOrder $deliveryOrder)
    {
        // Check if DO can be edited
        if (!$deliveryOrder->canBeRevised()) {
            return redirect()->route('delivery-order.show', $deliveryOrder)
                ->with('error', 'Delivery Order tidak dapat diedit dalam status ini.');
        }

        // Check if DO has related GR
        $relatedData = $deliveryOrder->hasRelatedGoodsReceipt();
        if ($relatedData['has_gr']) {
            $message = 'Delivery Order tidak dapat direvisi karena sudah dibuatkan GR dengan nomor: ' . implode(', ', $relatedData['gr_numbers']) . '. Harap cancel GR tersebut terlebih dahulu.';

            return redirect()->route('delivery-order.show', $deliveryOrder)
                ->with('error', $message);
        }

        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $priorities = DeliveryOrder::getPriorityLabels();
        $locations = \App\Models\MasterDataLokasi::orderBy('lokasi_nama')->get();

        $deliveryOrder->load(['details.sparepart', 'purchaseOrder', 'orderList']);

        return view('delivery-order.edit', compact('deliveryOrder', 'suppliers', 'priorities', 'locations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DeliveryOrder $deliveryOrder)
    {
        // Check if DO can be edited
        if (!$deliveryOrder->canBeRevised()) {
            return redirect()->route('delivery-order.show', $deliveryOrder)
                ->with('error', 'Delivery Order tidak dapat diedit dalam status ini.');
        }

        // Determine validation rules based on DO source
        $validationRules = [
            'nomor_do' => [
                'required',
                'string',
                'max:50',
                Rule::unique('delivery_orders', 'nomor_do')->ignore($deliveryOrder->id),
            ],
            'tanggal_do' => 'required|date',
            'priority' => 'required|in:' . implode(',', array_keys(DeliveryOrder::getPriorityLabels())),
            'jalur_pengiriman' => 'nullable|in:' . implode(',', array_keys(DeliveryOrder::getJalurPengirimanLabels())),
            'jasa_pengiriman' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'sending_lokasi_id' => 'required|exists:master_data_lokasi,id',
            'receiving_lokasi_id' => 'required|exists:master_data_lokasi,id',
            'action_type' => 'nullable|in:update,submit',
        ];

        // Add workflow-specific validation rules
        if ($deliveryOrder->order_list_id) {
            // OL workflow: supplier_id not required
        } else if ($deliveryOrder->purchase_order_id) {
            $validationRules['supplier_id'] = 'required|exists:master_supplier,id';
        }

        $validator = Validator::make($request->all(), $validationRules);

        // Add custom validation for location
        $validator->after(function ($validator) use ($request) {
            if ($request->sending_lokasi_id == $request->receiving_lokasi_id) {
                $validator->errors()->add('receiving_lokasi_id', 'Lokasi tujuan tidak boleh sama dengan lokasi pengirim');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Prepare update data
            $updateData = [
                'nomor_do' => $request->nomor_do,
                'tanggal_do' => $request->tanggal_do,
                'priority' => $request->priority,
                'jalur_pengiriman' => $request->jalur_pengiriman,
                'jasa_pengiriman' => $request->jasa_pengiriman,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
                'sending_lokasi_id' => $request->sending_lokasi_id,
                'receiving_lokasi_id' => $request->receiving_lokasi_id,
                'updated_by' => Auth::id(),
            ];

            // Handle supplier info based on workflow
            if ($deliveryOrder->purchase_order_id) {
                // PO workflow: Update supplier info
                $supplier = MasterSupplier::findOrFail($request->supplier_id);
                $updateData['supplier_id'] = $request->supplier_id;
                $updateData['supplier_name'] = $supplier->nama_supplier;
                $updateData['supplier_address'] = $supplier->alamat;
                $updateData['supplier_phone'] = $supplier->telepon;
                $updateData['supplier_email'] = $supplier->email;
            } else {
                // OL workflow: Keep supplier fields null
                $updateData['supplier_id'] = null;
                $updateData['supplier_name'] = null;
                $updateData['supplier_address'] = null;
                $updateData['supplier_phone'] = null;
                $updateData['supplier_email'] = null;
            }

            // Handle action_type for status update
            if ($request->input('action_type') === 'submit') {
                $updateData['status'] = DeliveryOrder::STATUS_DELIVERED;
                $updateData['delivered_by'] = Auth::id();
                $updateData['delivered_at'] = now();

                // Update qty_delivered for all DO details when status changes to DELIVERED
                foreach ($deliveryOrder->details as $detail) {
                    $detail->update([
                        'qty_delivered' => $detail->qty_ordered,
                        'updated_by' => Auth::id()
                    ]);
                }
            }

            // Update DO
            $deliveryOrder->update($updateData);

            // Handle detail items update
            if ($request->has('details')) {
                $this->updateDeliveryOrderDetails($deliveryOrder, $request->details);
            }

            DB::commit();

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order updated');

            $message = 'Delivery Order berhasil diperbarui.';
            if ($request->input('action_type') === 'submit') {
                $message .= ' DO berstatus Delivered.';
            }

            return redirect()->route('delivery-order.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeliveryOrder $deliveryOrder)
    {
        // Check if DO can be deleted
        if (!in_array($deliveryOrder->status, [DeliveryOrder::STATUS_DRAFT, DeliveryOrder::STATUS_REJECTED])) {
            return redirect()->back()
                ->with('error', 'Delivery Order tidak dapat dihapus dalam status ini.');
        }

        try {
            $deliveryOrder->update(['deleted_by' => Auth::id()]);
            $deliveryOrder->delete();

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order deleted');

            return redirect()->route('delivery-order.index')
                ->with('success', 'Delivery Order berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Submit DO
     */
    public function submit(DeliveryOrder $deliveryOrder)
    {
        if (!$deliveryOrder->canBeSubmitted()) {
            return redirect()->back()
                ->with('error', 'Delivery Order tidak dapat disubmit dalam status ini.');
        }

        try {
            $deliveryOrder->update([
                'status' => DeliveryOrder::STATUS_SUBMITTED,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order submitted');

            return redirect()->back()
                ->with('success', 'Delivery Order berhasil disubmit.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Acknowledge DO
     */
    public function acknowledge(DeliveryOrder $deliveryOrder)
    {
        if (!$deliveryOrder->canBeAcknowledged()) {
            return redirect()->back()
                ->with('error', 'Delivery Order tidak dapat diakui dalam status ini.');
        }

        try {
            $deliveryOrder->update([
                'status' => DeliveryOrder::STATUS_ACKNOWLEDGED,
                'acknowledged_by' => Auth::id(),
                'acknowledged_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order acknowledged');

            return redirect()->back()
                ->with('success', 'Delivery Order berhasil diakui.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Approve DO
     */
    public function approve(DeliveryOrder $deliveryOrder)
    {
        if (!$deliveryOrder->canBeApproved()) {
            return redirect()->back()
                ->with('error', 'Delivery Order tidak dapat diapprove dalam status ini.');
        }

        try {
            $deliveryOrder->update([
                'status' => DeliveryOrder::STATUS_APPROVED,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order approved');

            return redirect()->back()
                ->with('success', 'Delivery Order berhasil diapprove.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reject DO
     */
    public function reject(Request $request, DeliveryOrder $deliveryOrder)
    {
        if (!$deliveryOrder->canBeRejected()) {
            return redirect()->back()
                ->with('error', 'Delivery Order tidak dapat direject dalam status ini.');
        }

        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $deliveryOrder->update([
                'status' => DeliveryOrder::STATUS_REJECTED,
                'rejection_reason' => $request->rejection_reason,
                'rejected_by' => Auth::id(),
                'rejected_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order rejected');

            return redirect()->back()
                ->with('success', 'Delivery Order berhasil direject.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Set DO to In Transit
     */
    public function inTransit(DeliveryOrder $deliveryOrder)
    {
        if (!$deliveryOrder->canBeInTransit()) {
            return redirect()->back()
                ->with('error', 'Delivery Order tidak dapat diset ke In Transit dalam status ini.');
        }

        try {
            $deliveryOrder->update([
                'status' => DeliveryOrder::STATUS_IN_TRANSIT,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order in transit');

            return redirect()->back()
                ->with('success', 'Delivery Order berhasil diset ke In Transit.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Deliver DO
     */
    public function deliver(DeliveryOrder $deliveryOrder)
    {
        if (!$deliveryOrder->canBeDelivered()) {
            return redirect()->back()
                ->with('error', 'Delivery Order tidak dapat diset ke Delivered dalam status ini.');
        }

        try {
            $deliveryOrder->update([
                'status' => DeliveryOrder::STATUS_DELIVERED,
                'delivered_by' => Auth::id(),
                'delivered_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            // Update qty_delivered for all DO details when status changes to DELIVERED
            foreach ($deliveryOrder->details as $detail) {
                $detail->update([
                    'qty_delivered' => $detail->qty_ordered,
                    'updated_by' => Auth::id()
                ]);
            }

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order delivered');

            return redirect()->back()
                ->with('success', 'Delivery Order berhasil diset ke Delivered.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Receive DO
     */
    public function receive(DeliveryOrder $deliveryOrder)
    {
        if (!$deliveryOrder->canBeReceived()) {
            return redirect()->back()
                ->with('error', 'Delivery Order tidak dapat diset ke Received dalam status ini.');
        }

        DB::beginTransaction();
        try {
            // Update DO status
            $deliveryOrder->update([
                'status' => DeliveryOrder::STATUS_RECEIVED,
                'received_by' => Auth::id(),
                'received_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            // Update inventory for each item (use receiving location)
            foreach ($deliveryOrder->details as $detail) {
                $receivingLokasiId = $deliveryOrder->receiving_lokasi_id ?? Auth::user()->id_lokasi;

                $inventory = Inventory::where('sparepart_id', $detail->sparepart_id)
                    ->where('lokasi_id', $receivingLokasiId)
                    ->first();

                if ($inventory) {
                    $inventory->addStock($detail->qty_received, "Barang masuk dari DO: {$deliveryOrder->nomor_do}");
                } else {
                    // Create new inventory record if doesn't exist
                    Inventory::create([
                        'sparepart_id' => $detail->sparepart_id,
                        'lokasi_id' => $receivingLokasiId,
                        'quantity' => $detail->qty_received,
                        'min_stock' => 0,
                        'unit' => $detail->satuan->nama_satuan ?? 'PCS',
                        'keterangan' => "Auto created from DO: {$deliveryOrder->nomor_do}",
                        'created_by' => Auth::id(),
                    ]);
                }
            }

            DB::commit();

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order received and inventory updated');

            return redirect()->back()
                ->with('success', 'Delivery Order berhasil diset ke Received dan inventory telah diupdate.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Close DO
     */
    public function close(DeliveryOrder $deliveryOrder)
    {
        if (!$deliveryOrder->canBeClosed()) {
            return redirect()->back()
                ->with('error', 'Delivery Order tidak dapat ditutup dalam status ini.');
        }

        try {
            $deliveryOrder->update([
                'status' => DeliveryOrder::STATUS_CLOSED,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order closed');

            return redirect()->back()
                ->with('success', 'Delivery Order berhasil ditutup.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Cancel DO
     */
    public function cancel(DeliveryOrder $deliveryOrder)
    {
        if (!$deliveryOrder->canBeCancelled()) {
            return redirect()->back()
                ->with('error', 'Delivery Order tidak dapat dibatalkan dalam status ini.');
        }

        try {
            $deliveryOrder->update([
                'status' => DeliveryOrder::STATUS_CANCELLED,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order cancelled');

            return redirect()->back()
                ->with('success', 'Delivery Order berhasil dibatalkan.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get PO details for AJAX
     */
    public function getPODetails($id)
    {
        $poId = $id;

        Log::info('DO getPODetails called', ['po_id' => $poId]);

        if (!$poId) {
            Log::warning('DO getPODetails: No PO ID provided');
            return response()->json([]);
        }

        $po = PurchaseOrder::with(['details.sparepart', 'details.deliveryOrderDetails.deliveryOrder'])
            ->find($poId);

        if (!$po) {
            Log::warning('DO getPODetails: PO not found', ['po_id' => $poId]);
            return response()->json([]);
        }

        Log::info('DO getPODetails: PO found', [
            'po_id' => $po->id,
            'po_number' => $po->nomor_po,
            'details_count' => $po->details->count()
        ]);

        // Filter details to only show those with remaining quantities
        $details = $po->details
            ->filter(function($detail) {
                $remainingQty = $detail->getRemainingQuantity();
                Log::info('DO getPODetails: Checking detail remaining quantity', [
                    'detail_id' => $detail->id,
                    'nomor_part' => $detail->nomor_part,
                    'qty_ordered' => $detail->qty_ordered,
                    'remaining_qty' => $remainingQty,
                    'has_remaining' => $remainingQty > 0
                ]);
                return $remainingQty > 0;
            })
            ->map(function($detail) {
                return [
                    'id' => $detail->id,
                    'sparepart_id' => $detail->sparepart_id,
                    'nomor_part' => $detail->nomor_part,
                    'nama_part' => $detail->nama_part,
                    'nama_merek' => $detail->nama_merek,
                    'satuan_name' => $detail->nama_satuan ?? '-',
                    'qty_ordered' => $detail->qty_ordered,
                    'qty_remaining' => $detail->getRemainingQuantity(),
                    'unit_price' => $detail->unit_price,
                    'total_price' => $detail->total_price,
                    'keterangan' => $detail->keterangan,
                ];
            });

        // If no details have remaining quantities, return response with empty details array
        if ($details->isEmpty()) {
            Log::info('DO getPODetails: No details with remaining quantities', [
                'po_id' => $po->id,
                'po_number' => $po->nomor_po,
                'total_details' => $po->details->count(),
                'filtered_details' => $details->count()
            ]);

            // Return response with empty details array instead of empty array
            $response = [
                'po' => [
                    'id' => $po->id,
                    'nomor_po' => $po->nomor_po,
                    'supplier_id' => $po->supplier_id,
                    'supplier_name' => $po->supplier_name,
                    'priority' => $po->priority,
                    'total_amount' => $po->total_amount,
                ],
                'details' => []
            ];

            return response()->json($response);
        }

        Log::info('DO getPODetails: Details filtered successfully', [
            'po_id' => $po->id,
            'po_number' => $po->nomor_po,
            'total_details' => $po->details->count(),
            'filtered_details' => $details->count()
        ]);

        $response = [
            'po' => [
                'id' => $po->id,
                'nomor_po' => $po->nomor_po,
                'supplier_id' => $po->supplier_id,
                'supplier_name' => $po->supplier_name,
                'priority' => $po->priority,
                'total_amount' => $po->total_amount,
            ],
            'details' => $details->values()->toArray() // Convert collection to array and reset keys
        ];

        Log::info('DO getPODetails: Response prepared', [
            'po_id' => $po->id,
            'details_count' => $details->count(),
            'details_array_count' => count($response['details']),
            'response_keys' => array_keys($response),
            'response_structure' => [
                'has_po' => isset($response['po']),
                'has_details' => isset($response['details']),
                'details_is_array' => is_array($response['details']),
                'details_length' => is_array($response['details']) ? count($response['details']) : 'N/A'
            ]
        ]);

        return response()->json($response);
    }

    public function getOLDetails($id)
    {
        $olId = $id;

        Log::info('DO getOLDetails called', ['ol_id' => $olId]);

        if (!$olId) {
            Log::warning('DO getOLDetails: No OL ID provided');
            return response()->json(['error' => 'OL ID is required'], 400);
        }

        try {
            $orderList = \App\Models\OrderList::with(['details.sparepart.satuan', 'lokasi'])->find($olId);

            if (!$orderList) {
                Log::warning('DO getOLDetails: OL not found', ['ol_id' => $olId]);
                return response()->json(['error' => 'Order List not found'], 404);
            }

            Log::info('DO getOLDetails: OL found', [
                'ol_id' => $olId,
                'ol_number' => $orderList->nomor_ol,
                'details_count' => $orderList->details->count()
            ]);

            // Filter details to only show those with remaining quantities for DO
            $details = $orderList->details
                ->filter(function($detail) {
                    $remainingQty = $detail->getRemainingQtyForDO();
                    Log::info('DO getOLDetails: Checking detail remaining quantity for DO', [
                        'detail_id' => $detail->id,
                        'nomor_part' => $detail->nomor_part,
                        'jumlah_permintaan' => $detail->jumlah_permintaan,
                        'remaining_qty_for_do' => $remainingQty,
                        'has_remaining' => $remainingQty > 0
                    ]);
                    return $remainingQty > 0;
                })
                ->map(function($detail) {
                    $remainingQty = $detail->getRemainingQtyForDO();
                    return [
                        'id' => $detail->id,
                        'sparepart_id' => $detail->sparepart_id,
                        'nomor_part' => $detail->nomor_part,
                        'nama_part' => $detail->nama_part,
                        'satuan_id' => $detail->satuan_id ?? null,
                        'satuan_name' => $detail->satuan ? $detail->satuan->nama_satuan : null,
                        'jumlah_permintaan' => $detail->jumlah_permintaan,
                        'qty_remaining' => $remainingQty,
                        'keterangan' => $detail->keterangan,
                    ];
                });

            $response = [
                'ol' => [
                    'id' => $orderList->id,
                    'nomor_ol' => $orderList->nomor_ol,
                    'unit_name' => $orderList->unit_name,
                    'category' => $orderList->category,
                    'lokasi_nama' => $orderList->lokasi ? $orderList->lokasi->lokasi_nama : 'Unknown',
                ],
                'details' => $details
            ];

            Log::info('DO getOLDetails: Response prepared', [
                'ol_id' => $olId,
                'details_count' => $details->count()
            ]);

            return response()->json($response);

        } catch (\Exception $e) {
            Log::error('DO getOLDetails: Exception occurred', [
                'ol_id' => $olId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json(['error' => 'Internal server error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Print the specified Delivery Order as PDF
     */
    public function print($id)
    {
        $deliveryOrder = DeliveryOrder::with([
            'details.sparepart',
            'details.satuan',
            'orderList',
            'purchaseOrder.details',
            'purchaseOrder.orderLists',
            'supplier',
            'creator',
            'updater',
            'approver',
            'acknowledger',
            'rejector',
            'deliverer',
            'receiver',
            'lokasi'
        ])->findOrFail($id);

        $nomor = preg_replace('/[\/\\\\]/', '-', $deliveryOrder->nomor_do ?? $deliveryOrder->id);
        $filename = 'delivery-order-' . $nomor . '.pdf';
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('delivery-order.print', compact('deliveryOrder'));
        return $pdf->download($filename);
    }

    /**
     * Print the specified Delivery Order for browser
     */
    public function printBrowser($id)
    {
        $deliveryOrder = DeliveryOrder::with([
            'details.sparepart',
            'details.satuan',
            'orderList',
            'purchaseOrder.details',
            'purchaseOrder.orderLists',
            'supplier',
            'creator',
            'updater',
            'approver',
            'acknowledger',
            'rejector',
            'deliverer',
            'receiver',
            'lokasi'
        ])->findOrFail($id);

        return view('delivery-order.print-browser', compact('deliveryOrder'));
    }

    /**
     * Update delivery order details
     */
    private function updateDeliveryOrderDetails(DeliveryOrder $deliveryOrder, array $details)
    {
        $existingDetailIds = [];

        foreach ($details as $detailData) {
            if (!empty($detailData['id'])) {
                // Update existing detail
                $detail = $deliveryOrder->details()->find($detailData['id']);
                if ($detail) {
                    $detail->update([
                        'nomor_part' => $detailData['nomor_part'],
                        'nama_part' => $detailData['nama_part'],
                        'nama_merek' => $detailData['nama_merek'] ?? null,
                        'qty_ordered' => $detailData['qty_ordered'],
                        'updated_by' => Auth::id()
                    ]);
                    $existingDetailIds[] = $detail->id;
                }
            } else {
                // Create new detail
                $newDetail = $deliveryOrder->details()->create([
                    'nomor_part' => $detailData['nomor_part'],
                    'nama_part' => $detailData['nama_part'],
                    'nama_merek' => $detailData['nama_merek'] ?? null,
                    'satuan_id' => 1, // Default satuan ID (PCS)
                    'qty_ordered' => $detailData['qty_ordered'],
                    'unit_price' => 0, // No pricing in DO
                    'total_price' => 0, // No pricing in DO
                    'qty_delivered' => 0,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id()
                ]);
                $existingDetailIds[] = $newDetail->id;
            }
        }

        // Delete details that are no longer in the request
        $deliveryOrder->details()->whereNotIn('id', $existingDetailIds)->delete();
    }
}
