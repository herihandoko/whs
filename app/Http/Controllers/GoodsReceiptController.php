<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptDetail;
use App\Models\DeliveryOrder;
use App\Models\DeliveryOrderDetail;
use App\Models\PurchaseOrder;
use App\Models\MasterSupplier;
use App\Models\Sparepart;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GoodsReceiptController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:goods-receipt-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:goods-receipt-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:goods-receipt-edit', ['only' => ['edit', 'update', 'showRevisionForm', 'createRevision']]);
        $this->middleware('permission:goods-receipt-delete', ['only' => ['destroy', 'cancel']]);
        $this->middleware('permission:goods-receipt-submit', ['only' => ['submit']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = GoodsReceipt::with(['deliveryOrder', 'purchaseOrder', 'supplier', 'creator'])
            ->withCount('details')
            ->byLokasi();

        // Apply filters
        if ($request->filled('nomor_gr')) {
            $query->where('nomor_gr', 'like', '%' . $request->nomor_gr . '%');
        }

        if ($request->filled('nomor_do')) {
            $query->whereHas('deliveryOrder', function($q) use ($request) {
                $q->where('nomor_do', 'like', '%' . $request->nomor_do . '%');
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

        if ($request->filled('tanggal_gr')) {
            $query->where('tanggal_gr', $request->tanggal_gr);
        }

        if ($request->filled('tanggal_penerimaan')) {
            $query->where('tanggal_penerimaan', $request->tanggal_penerimaan);
        }

        $goodsReceipts = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get data for filters
        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $statuses = GoodsReceipt::getStatusLabels();
        $priorities = GoodsReceipt::getPriorityLabels();

        return view('goods-receipt.index', compact('goodsReceipts', 'suppliers', 'statuses', 'priorities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get approved and processed POs that have remaining qty to be received
        $purchaseOrders = PurchaseOrder::whereIn('status', [PurchaseOrder::STATUS_APPROVED, PurchaseOrder::STATUS_PROCESSED])
            ->where(function($query) {
                $query->where('lokasi_id', Auth::user()->id_lokasi) // Same location
                      ->orWhere('delivery_location_id', Auth::user()->id_lokasi) // Cross-location
                      ->orWhereNull('delivery_location_id'); // Allow access to PO without delivery location
            })
            ->with(['supplier', 'details.sparepart.satuan', 'goodsReceipts.details'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function($po) {
                // Check if PO has any remaining qty to be received
                foreach ($po->details as $detail) {
                    $totalReceived = $po->goodsReceipts->sum(function($gr) use ($detail) {
                        return $gr->details->where('purchase_order_detail_id', $detail->id)->sum('qty_received');
                    });

                    if ($totalReceived < $detail->qty_ordered) {
                        return true; // PO has remaining qty
                    }
                }
                return false; // All items fully received
            });

        // Get DOs that can be used for GR creation (approved and delivered DOs)
        $deliveryOrders = DeliveryOrder::whereIn('status', [DeliveryOrder::STATUS_APPROVED, DeliveryOrder::STATUS_DELIVERED, DeliveryOrder::STATUS_SUBMITTED])
            ->whereDoesntHave('goodsReceipts')
            ->where(function($query) {
                $query->where('receiving_lokasi_id', Auth::user()->id_lokasi) // Same location
                      ->orWhere('receiving_lokasi_id', '!=', Auth::user()->id_lokasi); // Cross-location
            })
            ->with(['details.sparepart.satuan', 'orderList', 'purchaseOrder'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get jalur pengiriman options
        $jalurPengirimanOptions = GoodsReceipt::getJalurPengirimanLabels();

        return view('goods-receipt.create', compact('purchaseOrders', 'deliveryOrders', 'jalurPengirimanOptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Determine validation rules based on source
        $validationRules = [
            'tanggal_gr' => 'required|date',
            'priority' => 'required|in:normal,urgent',
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'jalur_pengiriman' => 'nullable|in:darat,laut,udara',
            'jasa_pengiriman' => 'nullable|string|max:100',
            'action_type' => 'nullable|in:save,submit',
            'details' => 'required|array|min:1',
            'details.*.qty_received' => 'required|integer|min:0',
        ];

        // Add source-specific validation
        if ($request->gr_source === 'po') {
            $validationRules['purchase_order_id'] = 'required|exists:purchase_orders,id';
        } else if ($request->gr_source === 'do') {
            $validationRules['delivery_order_id'] = 'required|exists:delivery_orders,id';
        }

        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Custom validation for PO quantity
        if ($request->gr_source === 'po') {
            $purchaseOrder = PurchaseOrder::with(['details', 'goodsReceipts.details'])->findOrFail($request->purchase_order_id);

            foreach ($request->details as $index => $detailData) {
                if ($detailData['qty_received'] > 0) {
                    $poDetail = $purchaseOrder->details->where('id', $detailData['item_id'])->first();
                    if ($poDetail) {
                        // Calculate total received qty for this detail
                        $totalReceived = $purchaseOrder->goodsReceipts->sum(function($gr) use ($poDetail) {
                            return $gr->details->where('purchase_order_detail_id', $poDetail->id)->sum('qty_received');
                        });

                        $remainingQty = $poDetail->qty_ordered - $totalReceived;

                        if ($detailData['qty_received'] > $remainingQty) {
                            return redirect()->back()
                                ->withErrors(['details.' . $index . '.qty_received' => "Jumlah yang diterima ({$detailData['qty_received']}) melebihi sisa quantity yang tersedia ({$remainingQty}) untuk item {$poDetail->nama_part}. Silakan periksa kembali jumlah yang akan diterima."])
                                ->withInput();
                        }

                        // Additional validation: check if this would exceed PO total
                        if ($detailData['qty_received'] > $poDetail->qty_ordered) {
                            return redirect()->back()
                                ->withErrors(['details.' . $index . '.qty_received' => "Jumlah yang diterima ({$detailData['qty_received']}) melebihi jumlah yang dipesan ({$poDetail->qty_ordered}) untuk item {$poDetail->nama_part}. Silakan periksa kembali jumlah yang akan diterima."])
                                ->withInput();
                        }
                    }
                }
            }
        }

        DB::beginTransaction();
        try {
            if ($request->gr_source === 'po') {
                // PO workflow
                $purchaseOrder = PurchaseOrder::with(['supplier', 'details.sparepart.satuan'])->findOrFail($request->purchase_order_id);

                // Create GR from PO
                $goodsReceipt = GoodsReceipt::create([
                    'nomor_gr' => GoodsReceipt::generateGRNumber(),
                    'delivery_order_id' => null,
                    'purchase_order_id' => $purchaseOrder->id,
                    'supplier_id' => $purchaseOrder->supplier_id,
                    'supplier_name' => $purchaseOrder->supplier_name,
                    'supplier_address' => $purchaseOrder->supplier_address,
                    'supplier_phone' => $purchaseOrder->supplier_phone,
                    'supplier_email' => $purchaseOrder->supplier_email,
                    'tanggal_gr' => $request->tanggal_gr,
                    'tanggal_penerimaan' => $request->tanggal_gr, // Default sama dengan tanggal GR
                    'status' => $request->action_type === 'submit' ? GoodsReceipt::STATUS_SUBMITTED : GoodsReceipt::STATUS_DRAFT,
                    'priority' => $request->priority,
                    'keterangan' => $request->keterangan,
                    'remarks' => $request->remarks,
                    'jalur_pengiriman' => $request->jalur_pengiriman,
                    'jasa_pengiriman' => $request->jasa_pengiriman,
                    'total_amount' => 0,
                    'currency' => 'IDR',
                    'lokasi_id' => Auth::user()->id_lokasi,
                    'sending_lokasi_id' => null, // Direct supplier delivery - no sending location
                    'receiving_lokasi_id' => null, // Direct supplier delivery - no receiving location
                    'created_by' => Auth::id(),
                ]);

                // Create GR details from form data
                $totalAmount = 0;
                foreach ($request->details as $detailData) {
                    if ($detailData['qty_received'] > 0) {
                        $qtyReceived = (int)$detailData['qty_received'];
                        $unitPrice = (float)$detailData['unit_price'];
                        $totalPrice = $qtyReceived * $unitPrice;
                        $totalAmount += $totalPrice;

                        // Validate and get valid satuan_id
                        $satuanId = (int)$detailData['satuan_id'];
                        $validSatuan = \App\Models\MasterSatuan::find($satuanId);
                        if (!$validSatuan) {
                            // Fallback to first available satuan
                            $fallbackSatuan = \App\Models\MasterSatuan::first();
                            $satuanId = $fallbackSatuan ? $fallbackSatuan->id : 11; // Default to 11 if no satuan exists
                        }

                        GoodsReceiptDetail::create([
                            'goods_receipt_id' => $goodsReceipt->id,
                            'delivery_order_detail_id' => null,
                            'purchase_order_detail_id' => $detailData['item_id'],
                            'sparepart_id' => $detailData['sparepart_id'],
                            'nomor_part' => $detailData['nomor_part'],
                            'nama_part' => $detailData['nama_part'],
                            'nama_merek' => $detailData['nama_merek'],
                            'satuan_id' => $satuanId,
                            'qty_ordered' => $detailData['qty_ordered'],
                            'qty_delivered' => 0,
                            'qty_received' => $qtyReceived,
                            'unit_price' => $unitPrice,
                            'total_price' => $totalPrice,
                            'keterangan' => null,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }

                // Update GR total amount
                $goodsReceipt->update(['total_amount' => $totalAmount]);

            } else if ($request->gr_source === 'do') {
                // DO workflow
                $deliveryOrder = DeliveryOrder::with(['details.sparepart.satuan', 'orderList'])->findOrFail($request->delivery_order_id);

                // Create GR from DO
                $goodsReceipt = GoodsReceipt::create([
                    'nomor_gr' => GoodsReceipt::generateGRNumber(),
                    'delivery_order_id' => $deliveryOrder->id,
                    'purchase_order_id' => null,
                    'supplier_id' => null,
                    'supplier_name' => null,
                    'supplier_address' => null,
                    'supplier_phone' => null,
                    'supplier_email' => null,
                    'tanggal_gr' => $request->tanggal_gr,
                    'tanggal_penerimaan' => $request->tanggal_gr,
                    'status' => $request->action_type === 'submit' ? GoodsReceipt::STATUS_SUBMITTED : GoodsReceipt::STATUS_DRAFT,
                    'priority' => $request->priority,
                    'keterangan' => $request->keterangan,
                    'remarks' => $request->remarks,
                    'jalur_pengiriman' => $request->jalur_pengiriman ?: $deliveryOrder->jalur_pengiriman,
                    'jasa_pengiriman' => $request->jasa_pengiriman ?: $deliveryOrder->jasa_pengiriman,
                    'total_amount' => 0,
                    'currency' => 'IDR',
                    'lokasi_id' => Auth::user()->id_lokasi,
                    'sending_lokasi_id' => $deliveryOrder->sending_lokasi_id,
                    'receiving_lokasi_id' => $deliveryOrder->receiving_lokasi_id,
                    'created_by' => Auth::id(),
                ]);

                // Create GR details from form data
                $totalAmount = 0;
                foreach ($request->details as $detailData) {
                    if ($detailData['qty_received'] > 0) {
                        $qtyReceived = (int)$detailData['qty_received'];
                        $unitPrice = (float)$detailData['unit_price'];
                        $totalPrice = $qtyReceived * $unitPrice;
                        $totalAmount += $totalPrice;

                        // Validate and get valid satuan_id
                        $satuanId = (int)$detailData['satuan_id'];
                        $validSatuan = \App\Models\MasterSatuan::find($satuanId);
                        if (!$validSatuan) {
                            // Fallback to first available satuan
                            $fallbackSatuan = \App\Models\MasterSatuan::first();
                            $satuanId = $fallbackSatuan ? $fallbackSatuan->id : 11; // Default to 11 if no satuan exists
                        }

                        GoodsReceiptDetail::create([
                            'goods_receipt_id' => $goodsReceipt->id,
                            'delivery_order_detail_id' => $detailData['item_id'],
                            'purchase_order_detail_id' => null,
                            'sparepart_id' => $detailData['sparepart_id'],
                            'nomor_part' => $detailData['nomor_part'],
                            'nama_part' => $detailData['nama_part'],
                            'nama_merek' => $detailData['nama_merek'],
                            'satuan_id' => $satuanId,
                            'qty_ordered' => $detailData['qty_ordered'],
                            'qty_delivered' => $detailData['qty_ordered'], // For DO, qty_delivered = qty_ordered
                            'qty_received' => $qtyReceived,
                            'unit_price' => $unitPrice,
                            'total_price' => $totalPrice,
                            'keterangan' => null,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }

                // Update GR total amount
                $goodsReceipt->update(['total_amount' => $totalAmount]);
            }

            DB::commit();

            // If GR is created with submit action, handle inventory update and PO closing
            if ($request->action_type === 'submit') {
                // Update inventory for each received item
                foreach ($goodsReceipt->details as $detail) {
                    if ($detail->qty_received > 0) {
                        $receivingLokasiId = $goodsReceipt->receiving_lokasi_id ?? Auth::user()->id_lokasi;
                        $sendingLokasiId = $goodsReceipt->sending_lokasi_id;

                        // Add stock to receiving location
                        $receivingInventory = Inventory::where('sparepart_id', $detail->sparepart_id)
                            ->where('lokasi_id', $receivingLokasiId)
                            ->first();

                        if ($receivingInventory) {
                            $receivingInventory->addStock($detail->qty_received, "Barang masuk dari GR: {$goodsReceipt->nomor_gr}");
                        } else {
                            // Create new inventory record if doesn't exist
                            Inventory::create([
                                'sparepart_id' => $detail->sparepart_id,
                                'lokasi_id' => $receivingLokasiId,
                                'quantity' => $detail->qty_received,
                                'min_stock' => 0,
                                'unit' => $detail->satuan->nama_satuan ?? 'PCS',
                                'keterangan' => "Auto created from GR: {$goodsReceipt->nomor_gr}",
                                'created_by' => Auth::id(),
                            ]);
                        }

                        // Reduce stock from sending location (for cross-location transfers)
                        // Only reduce stock if this is NOT a direct delivery (PO delivery_location_id != PO lokasi_id)
                        if ($sendingLokasiId && $sendingLokasiId !== $receivingLokasiId) {
                            $purchaseOrder = $goodsReceipt->purchaseOrder;

                            // Check if this is direct delivery (supplier sends directly to delivery location)
                            $isDirectDelivery = $purchaseOrder && $purchaseOrder->delivery_location_id &&
                                               $purchaseOrder->delivery_location_id !== $purchaseOrder->lokasi_id;

                            if (!$isDirectDelivery) {
                                // Only reduce stock if it's NOT direct delivery
                                $sendingInventory = Inventory::where('sparepart_id', $detail->sparepart_id)
                                    ->where('lokasi_id', $sendingLokasiId)
                                    ->first();

                                if ($sendingInventory) {
                                    $sendingInventory->reduceStock($detail->qty_received, "Barang keluar untuk GR: {$goodsReceipt->nomor_gr}");
                                } else {
                                    Log::warning("No inventory found in sending location {$sendingLokasiId} for sparepart {$detail->sparepart_id} when processing GR {$goodsReceipt->nomor_gr}");
                                }
                            } else {
                                Log::info("Direct delivery detected for GR {$goodsReceipt->nomor_gr}, skipping stock reduction from sending location");
                            }
                        }
                    }
                }

                // Handle PO closing logic based on location
                // COMMENTED: PO closing logic moved to Purchase Invoice
                // $purchaseOrder = $goodsReceipt->purchaseOrder;
                // if ($purchaseOrder) {
                //     // Check if GR is submitted at the same location as PO (Pusat)
                //     if ($goodsReceipt->receiving_lokasi_id === $purchaseOrder->lokasi_id) {
                //         // Scenario 1: Supplier → Pusat
                //         // Close PO directly
                //         $purchaseOrder->update([
                //             'status' => PurchaseOrder::STATUS_CLOSED,
                //             'updated_by' => Auth::id(),
                //         ]);
                //
                //         activity()
                //             ->performedOn($purchaseOrder)
                //             ->log('Purchase Order closed after GR submitted at Pusat');
                //
                //     } else {
                //         // Scenario 2: Supplier → Cabang
                //         // Set PO to pending confirmation
                //         $purchaseOrder->update([
                //             'status' => 'pending_confirmation',
                //             'updated_by' => Auth::id(),
                //         ]);
                //
                //         activity()
                //             ->performedOn($purchaseOrder)
                //             ->log('Purchase Order pending confirmation from Cabang');
                //     }
                // }

                activity()
                    ->performedOn($goodsReceipt)
                    ->log('Goods Receipt submitted and inventory updated');
            }

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt created');

            $message = 'Goods Receipt berhasil dibuat.';
            if ($request->action_type === 'submit') {
                $message = 'Goods Receipt berhasil dibuat dan disubmit.';

                // COMMENTED: PO status message removed - moved to Purchase Invoice
                // // Add message based on PO status
                // if (isset($purchaseOrder)) {
                //     if ($goodsReceipt->receiving_lokasi_id === $purchaseOrder->lokasi_id) {
                //         $message .= ' Purchase Order telah ditutup.';
                //     } else {
                //         $message .= ' Purchase Order menunggu konfirmasi dari Pusat.';
                //     }
                // }
            }

            return redirect()->route('goods-receipt.show', $goodsReceipt)
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error creating Goods Receipt: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membuat Goods Receipt: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(GoodsReceipt $goodsReceipt)
    {
        $goodsReceipt->load([
            'details.sparepart',
            'details.satuan',
            'deliveryOrder',
            'purchaseOrder',
            'supplier',
            'details.sparepart',
            'details.satuan',
            'creator'
        ]);

        return view('goods-receipt.show', compact('goodsReceipt'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GoodsReceipt $goodsReceipt)
    {
        if (!in_array($goodsReceipt->status, [GoodsReceipt::STATUS_DRAFT])) {
            return redirect()->route('goods-receipt.show', $goodsReceipt)
                ->with('error', 'Goods Receipt tidak dapat diedit dalam status ini.');
        }

        $goodsReceipt->load(['details.sparepart', 'details.satuan', 'deliveryOrder', 'purchaseOrder']);
        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $jalurPengirimanOptions = GoodsReceipt::getJalurPengirimanLabels();

        return view('goods-receipt.edit', compact('goodsReceipt', 'suppliers', 'jalurPengirimanOptions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GoodsReceipt $goodsReceipt)
    {
        if (!in_array($goodsReceipt->status, [GoodsReceipt::STATUS_DRAFT])) {
            return redirect()->route('goods-receipt.show', $goodsReceipt)
                ->with('error', 'Goods Receipt tidak dapat diedit dalam status ini.');
        }

        // Determine validation rules based on GR source
        $validationRules = [
            'tanggal_gr' => 'required|date',
            'priority' => 'required|in:normal,urgent',
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'jalur_pengiriman' => 'nullable|in:darat,laut,udara',
            'jasa_pengiriman' => 'nullable|string|max:100',
            'action_type' => 'nullable|in:update,submit',
            'details' => 'required|array|min:1',
            'details.*.qty_received' => 'required|integer|min:0',
        ];

        // Add workflow-specific validation rules
        if ($goodsReceipt->purchase_order_id) {
            // PO workflow: supplier_id required
            $validationRules['supplier_id'] = 'required|exists:master_supplier,id';
        } else if ($goodsReceipt->delivery_order_id) {
            // DO workflow: supplier_id not required
        }

        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Custom validation for PO quantity (for update)
        if ($goodsReceipt->purchase_order_id) {
            $purchaseOrder = PurchaseOrder::with(['details', 'goodsReceipts.details'])->findOrFail($goodsReceipt->purchase_order_id);

            foreach ($request->details as $detailId => $detailData) {
                if ($detailData['qty_received'] > 0) {
                    $grDetail = GoodsReceiptDetail::find($detailId);
                    if ($grDetail && $grDetail->goods_receipt_id === $goodsReceipt->id) {
                        $poDetail = $purchaseOrder->details->where('id', $grDetail->purchase_order_detail_id)->first();
                        if ($poDetail) {
                            // Calculate total received qty for this detail from OTHER GRs (excluding current GR)
                            $totalReceivedFromOtherGRs = $purchaseOrder->goodsReceipts
                                ->where('id', '!=', $goodsReceipt->id) // Exclude current GR
                                ->sum(function($gr) use ($poDetail) {
                                    return $gr->details->where('purchase_order_detail_id', $poDetail->id)->sum('qty_received');
                                });

                            $remainingQty = $poDetail->qty_ordered - $totalReceivedFromOtherGRs;

                            if ($detailData['qty_received'] > $remainingQty) {
                                return redirect()->back()
                                    ->withErrors(['details.' . $detailId . '.qty_received' => "Jumlah yang diterima ({$detailData['qty_received']}) melebihi sisa quantity yang tersedia ({$remainingQty}) untuk item {$poDetail->nama_part}. Silakan periksa kembali jumlah yang akan diterima."])
                                    ->withInput();
                            }

                            // Additional validation: check if this would exceed PO total
                            if ($detailData['qty_received'] > $poDetail->qty_ordered) {
                                return redirect()->back()
                                    ->withErrors(['details.' . $detailId . '.qty_received' => "Jumlah yang diterima ({$detailData['qty_received']}) melebihi jumlah yang dipesan ({$poDetail->qty_ordered}) untuk item {$poDetail->nama_part}. Silakan periksa kembali jumlah yang akan diterima."])
                                    ->withInput();
                            }
                        }
                    }
                }
            }
        }

        DB::beginTransaction();
        try {
            // Prepare update data
            $updateData = [
                'tanggal_gr' => $request->tanggal_gr,
                'tanggal_penerimaan' => $request->tanggal_gr, // Default sama dengan tanggal GR
                'priority' => $request->priority,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
                'jalur_pengiriman' => $request->jalur_pengiriman,
                'jasa_pengiriman' => $request->jasa_pengiriman,
                'status' => $request->action_type === 'submit' ? GoodsReceipt::STATUS_SUBMITTED : $goodsReceipt->status,
                'updated_by' => Auth::id(),
            ];

            // Handle supplier info based on workflow
            if ($goodsReceipt->purchase_order_id) {
                // PO workflow: Update supplier info
                $supplier = MasterSupplier::findOrFail($request->supplier_id);
                $updateData['supplier_id'] = $supplier->id;
                $updateData['supplier_name'] = $supplier->nama_supplier;
                $updateData['supplier_address'] = $supplier->alamat;
                $updateData['supplier_phone'] = $supplier->telepon;
                $updateData['supplier_email'] = $supplier->email;
            } else {
                // DO workflow: Keep existing supplier info (could be null)
                $updateData['supplier_id'] = $goodsReceipt->supplier_id;
                $updateData['supplier_name'] = $goodsReceipt->supplier_name;
                $updateData['supplier_address'] = $goodsReceipt->supplier_address;
                $updateData['supplier_phone'] = $goodsReceipt->supplier_phone;
                $updateData['supplier_email'] = $goodsReceipt->supplier_email;
            }

            // Update GR details
            $totalAmount = 0;
            foreach ($request->details as $detailId => $detailData) {
                $qtyReceived = (int)$detailData['qty_received'];
                $unitPrice = (float)$detailData['unit_price'] ?? 0;
                $totalPrice = $qtyReceived * $unitPrice;
                $totalAmount += $totalPrice;

                // Update GR detail
                $grDetail = GoodsReceiptDetail::find($detailId);
                if ($grDetail && $grDetail->goods_receipt_id === $goodsReceipt->id) {
                    $grDetail->update([
                        'qty_received' => $qtyReceived,
                        'total_price' => $totalPrice,
                        'updated_by' => Auth::id(),
                    ]);
                }
            }

            // Update GR total amount
            $updateData['total_amount'] = $totalAmount;

            $goodsReceipt->update($updateData);

            DB::commit();

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt updated');

            $successMessage = $request->action_type === 'submit'
                ? 'Goods Receipt berhasil diupdate dan disubmit.'
                : 'Goods Receipt berhasil diupdate.';

            return redirect()->route('goods-receipt.show', $goodsReceipt)
                ->with('success', $successMessage);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error updating Goods Receipt: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengupdate Goods Receipt: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GoodsReceipt $goodsReceipt)
    {
        if (!in_array($goodsReceipt->status, [GoodsReceipt::STATUS_DRAFT])) {
            return redirect()->back()
                ->with('error', 'Goods Receipt tidak dapat dihapus dalam status ini.');
        }

        DB::beginTransaction();
        try {
            $goodsReceipt->update(['deleted_by' => Auth::id()]);
            $goodsReceipt->delete();

            DB::commit();

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt deleted');

            return redirect()->route('goods-receipt.index')
                ->with('success', 'Goods Receipt berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error deleting Goods Receipt: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus Goods Receipt.');
        }
    }

    /**
     * Submit GR
     */
    public function submit(GoodsReceipt $goodsReceipt)
    {
        if (!$goodsReceipt->canBeSubmitted()) {
            return redirect()->back()
                ->with('error', 'Goods Receipt tidak dapat disubmit dalam status ini.');
        }

        DB::beginTransaction();
        try {
            // Update GR status
            $goodsReceipt->update([
                'status' => GoodsReceipt::STATUS_RECEIVED,
                'received_by' => Auth::id(),
                'received_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            // Update inventory for each received item
            foreach ($goodsReceipt->details as $detail) {
                if ($detail->qty_received > 0) {
                    $receivingLokasiId = $goodsReceipt->receiving_lokasi_id ?? Auth::user()->id_lokasi;
                    $sendingLokasiId = $goodsReceipt->sending_lokasi_id;

                    // Add stock to receiving location
                    $receivingInventory = Inventory::where('sparepart_id', $detail->sparepart_id)
                        ->where('lokasi_id', $receivingLokasiId)
                        ->first();

                    if ($receivingInventory) {
                        $receivingInventory->addStock($detail->qty_received, "Barang masuk dari GR: {$goodsReceipt->nomor_gr}");
                    } else {
                        // Create new inventory record if doesn't exist
                        Inventory::create([
                            'sparepart_id' => $detail->sparepart_id,
                            'lokasi_id' => $receivingLokasiId,
                            'quantity' => $detail->qty_received,
                            'min_stock' => 0,
                            'unit' => $detail->satuan->nama_satuan ?? 'PCS',
                            'keterangan' => "Auto created from GR: {$goodsReceipt->nomor_gr}",
                            'created_by' => Auth::id(),
                        ]);
                    }

                    // Reduce stock from sending location (for cross-location transfers)
                    // Only reduce stock if this is NOT a direct delivery (PO delivery_location_id != PO lokasi_id)
                    if ($sendingLokasiId && $sendingLokasiId !== $receivingLokasiId) {
                        $purchaseOrder = $goodsReceipt->purchaseOrder;

                        // Check if this is direct delivery (supplier sends directly to delivery location)
                        $isDirectDelivery = $purchaseOrder && $purchaseOrder->delivery_location_id &&
                                           $purchaseOrder->delivery_location_id !== $purchaseOrder->lokasi_id;

                        if (!$isDirectDelivery) {
                            // Only reduce stock if it's NOT direct delivery
                            $sendingInventory = Inventory::where('sparepart_id', $detail->sparepart_id)
                                ->where('lokasi_id', $sendingLokasiId)
                                ->first();

                            if ($sendingInventory) {
                                $sendingInventory->reduceStock($detail->qty_received, "Barang keluar untuk GR: {$goodsReceipt->nomor_gr}");
                            } else {
                                Log::warning("No inventory found in sending location {$sendingLokasiId} for sparepart {$detail->sparepart_id} when processing GR {$goodsReceipt->nomor_gr}");
                            }
                        } else {
                            Log::info("Direct delivery detected for GR {$goodsReceipt->nomor_gr}, skipping stock reduction from sending location");
                        }
                    }
                }
            }

            // Update Order List status to completed if applicable
            $this->updateOrderListStatusToCompleted($goodsReceipt);

            // Handle PO closing logic based on location
            // COMMENTED: PO closing logic moved to Purchase Invoice
            // $purchaseOrder = $goodsReceipt->purchaseOrder;
            // if ($purchaseOrder) {
            //     // Check if GR is submitted at the same location as PO (Pusat)
            //     if ($goodsReceipt->receiving_lokasi_id === $purchaseOrder->lokasi_id) {
            //         // Scenario 1: Supplier → Pusat
            //         // Close PO directly
            //         $purchaseOrder->update([
            //             'status' => PurchaseOrder::STATUS_CLOSED,
            //             'updated_by' => Auth::id(),
            //         ]);
            //
            //         activity()
            //             ->performedOn($purchaseOrder)
            //             ->log('Purchase Order closed after GR submitted at Pusat');
            //
            //     } else {
            //         // Scenario 2: Supplier → Cabang
            //         // Set PO to pending confirmation
            //         $purchaseOrder->update([
            //             'status' => 'pending_confirmation',
            //             'updated_by' => Auth::id(),
            //         ]);
            //
            //         activity()
            //             ->performedOn($purchaseOrder)
            //             ->log('Purchase Order pending confirmation from Cabang');
            //     }
            // }

            DB::commit();

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt submitted and inventory updated');

            $message = 'Goods Receipt berhasil disubmit dan inventory telah diupdate.';

            // COMMENTED: PO status message removed - moved to Purchase Invoice
            // // Add message based on PO status
            // if ($purchaseOrder) {
            //     if ($goodsReceipt->receiving_lokasi_id === $purchaseOrder->lokasi_id) {
            //         $message .= ' Purchase Order telah ditutup.';
            //     } else {
            //         $message .= ' Purchase Order menunggu konfirmasi dari Pusat.';
            //     }
            // }

            return redirect()->back()
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error submitting Goods Receipt: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat submit Goods Receipt.');
        }
    }

    // AJAX Endpoints

    /**
     * Get DO details for AJAX
     */
    public function getDODetails($id)
    {
        try {
            $deliveryOrder = DeliveryOrder::with(['details.sparepart.satuan'])
                ->findOrFail($id);

            $details = $deliveryOrder->details->map(function($detail) {
                // Get valid satuan_id
                $satuanId = 11; // Default fallback
                $satuanNama = 'PCS'; // Default fallback

                if ($detail->sparepart && $detail->sparepart->satuan) {
                    $satuanId = $detail->sparepart->satuan->id;
                    $satuanNama = $detail->sparepart->satuan->nama_satuan;
                }

                return [
                    'id' => $detail->id,
                    'sparepart_id' => $detail->sparepart_id,
                    'nomor_part' => $detail->nomor_part,
                    'nama_part' => $detail->nama_part,
                    'nama_merek' => $detail->nama_merek,
                    'satuan_id' => $satuanId,
                    'satuan_nama' => $satuanNama,
                    'qty_ordered' => $detail->qty_ordered,
                    'qty_delivered' => $detail->qty_delivered,
                    'qty_remaining' => $detail->qty_ordered - $detail->qty_delivered,
                    'unit_price' => $detail->unit_price,
                    'total_price' => $detail->total_price,
                    'keterangan' => $detail->keterangan,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'delivery_order' => [
                        'id' => $deliveryOrder->id,
                        'nomor_do' => $deliveryOrder->nomor_do,
                        'tanggal_do' => $deliveryOrder->tanggal_do,
                        'status' => $deliveryOrder->status,
                        'priority' => $deliveryOrder->priority,
                        'total_amount' => $deliveryOrder->total_amount,
                        'jalur_pengiriman' => $deliveryOrder->jalur_pengiriman,
                        'jasa_pengiriman' => $deliveryOrder->jasa_pengiriman,
                    ],
                    'details' => $details
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading DO details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get PO details for AJAX
     */
    public function getPODetails($id)
    {
        try {
            $purchaseOrder = PurchaseOrder::with(['details.sparepart.satuan', 'supplier', 'goodsReceipts.details'])
                ->findOrFail($id);

            $details = $purchaseOrder->details->map(function($detail) use ($purchaseOrder) {
                // Calculate total received qty for this detail
                $totalReceived = $purchaseOrder->goodsReceipts->sum(function($gr) use ($detail) {
                    return $gr->details->where('purchase_order_detail_id', $detail->id)->sum('qty_received');
                });

                $remainingQty = $detail->qty_ordered - $totalReceived;

                // Get valid satuan_id
                $satuanId = 11; // Default fallback
                $satuanNama = 'PCS'; // Default fallback

                if ($detail->sparepart && $detail->sparepart->satuan) {
                    $satuanId = $detail->sparepart->satuan->id;
                    $satuanNama = $detail->sparepart->satuan->nama_satuan;
                }

                return [
                    'id' => $detail->id,
                    'sparepart_id' => $detail->sparepart_id,
                    'nomor_part' => $detail->nomor_part,
                    'nama_part' => $detail->nama_part,
                    'nama_merek' => $detail->nama_merek,
                    'satuan_id' => $satuanId,
                    'satuan_nama' => $satuanNama,
                    'qty_ordered' => $detail->qty_ordered,
                    'qty_received' => $totalReceived,
                    'qty_remaining' => $remainingQty,
                    'unit_price' => $detail->unit_price,
                    'total_price' => $detail->total_price,
                    'keterangan' => $detail->keterangan,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'purchase_order' => [
                        'id' => $purchaseOrder->id,
                        'nomor_po' => $purchaseOrder->nomor_po,
                        'supplier_id' => $purchaseOrder->supplier_id,
                        'supplier_name' => $purchaseOrder->supplier_name,
                        'supplier_address' => $purchaseOrder->supplier_address,
                        'tanggal_po' => $purchaseOrder->tanggal_po,
                        'status' => $purchaseOrder->status,
                        'priority' => $purchaseOrder->priority,
                        'total_amount' => $purchaseOrder->total_amount,
                    ],
                    'details' => $details
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading PO details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search PO by keyword for AJAX
     */
    public function searchPO(Request $request)
    {
        try {
            $keyword = $request->get('q', '');

            if (empty($keyword)) {
                return response()->json(['results' => []]);
            }

            $userLocationId = Auth::user()->id_lokasi;

            // $purchaseOrders = PurchaseOrder::whereIn('status', [PurchaseOrder::STATUS_APPROVED, PurchaseOrder::STATUS_PROCESSED])
            $purchaseOrders = PurchaseOrder::whereIn('status', [PurchaseOrder::STATUS_PROCESSED])
                ->where(function($query) use ($keyword) {
                    $query->where('nomor_po', 'like', '%' . $keyword . '%')
                          ->orWhere('supplier_name', 'like', '%' . $keyword . '%')
                          ->orWhereHas('supplier', function($q) use ($keyword) {
                              $q->where('nama_supplier', 'like', '%' . $keyword . '%');
                          });
                })
                ->where(function($query) use ($userLocationId) {
                    // Show PO if:
                    // 1. delivery_location_id is null (for all locations)
                    // 2. delivery_location_id matches user's location
                    $query->whereNull('delivery_location_id')
                          ->orWhere('delivery_location_id', $userLocationId);
                })
                ->with(['supplier', 'goodsReceipts.details', 'details'])
                ->limit(20)
                ->get()
                ->filter(function($po) {
                    // Check if PO has any remaining qty to be received
                    foreach ($po->details as $detail) {
                        $totalReceived = $po->goodsReceipts->sum(function($gr) use ($detail) {
                            return $gr->details->where('purchase_order_detail_id', $detail->id)->sum('qty_received');
                        });

                        if ($totalReceived < $detail->qty_ordered) {
                            return true; // PO has remaining qty
                        }
                    }
                    return false; // All items fully received
                });

            $results = $purchaseOrders->map(function($po) {
                return [
                    'id' => $po->id,
                    'text' => $po->nomor_po . ' - ' . $po->supplier_name,
                    'nomor_po' => $po->nomor_po,
                    'supplier_name' => $po->supplier_name,
                    'supplier_address' => $po->supplier_address ?? ($po->supplier->alamat ?? 'Alamat tidak tersedia'),
                    'tanggal_po' => $po->tanggal_po,
                    'total_amount' => $po->total_amount,
                ];
            });

            return response()->json(['results' => $results->values()->toArray()]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error searching PO: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel GR
     */
    public function cancel(Request $request, GoodsReceipt $goodsReceipt)
    {
        if (!$goodsReceipt->canBeCancelled()) {
            return redirect()->back()
                ->with('error', 'Goods Receipt tidak dapat dibatalkan dalam status ini.');
        }

        $validator = Validator::make($request->all(), [
            'cancellation_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $goodsReceipt->update([
                'status' => GoodsReceipt::STATUS_CANCELLED,
                'rejection_reason' => $request->cancellation_reason,
                'rejected_by' => Auth::id(),
                'rejected_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt cancelled');

            return redirect()->back()
                ->with('success', 'Goods Receipt berhasil dibatalkan.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show revision form
     */
    public function showRevisionForm(GoodsReceipt $goodsReceipt)
    {
        if (!$goodsReceipt->canBeRevised()) {
            return redirect()->back()
                ->with('error', 'Goods Receipt ini tidak dapat direvisi.');
        }

        return view('goods-receipt.revision-form', compact('goodsReceipt'));
    }

    /**
     * Create revision
     */
    public function createRevision(Request $request, GoodsReceipt $goodsReceipt)
    {
        try {
            $request->validate([
                'revision_reason' => 'required|string|max:500',
                'details' => 'required|array',
                'tanggal_gr' => 'required|date',
                'priority' => 'required|in:normal,urgent',
                'keterangan' => 'nullable|string|max:1000',
                'remarks' => 'nullable|string|max:1000',
                'jalur_pengiriman' => 'nullable|in:darat,laut,udara',
                'jasa_pengiriman' => 'nullable|string|max:100'
            ]);

            if (!$goodsReceipt->canBeRevised()) {
                return redirect()->back()
                    ->with('error', 'Goods Receipt ini tidak dapat direvisi.');
            }

            // Prepare updated details
            $updatedDetails = [];
            foreach ($request->details as $detailId => $detailData) {
                $originalDetail = $goodsReceipt->details()->find($detailId);
                if ($originalDetail) {
                    $changes = [];

                    // Check if qty_received changed
                    if (isset($detailData['qty_received']) && $detailData['qty_received'] != $originalDetail->qty_received) {
                        $changes['qty_received'] = (int) $detailData['qty_received'];
                    }

                    if (!empty($changes)) {
                        $updatedDetails[$detailId] = $changes;
                    }
                }
            }

            // Debug: Log all request data
            Log::info('=== REVISION DEBUG START ===');
            Log::info('All request data:', $request->all());
            Log::info('Has jalur_pengiriman: ' . ($request->has('jalur_pengiriman') ? 'true' : 'false'));
            Log::info('Has jasa_pengiriman: ' . ($request->has('jasa_pengiriman') ? 'true' : 'false'));
            Log::info('Jalur value: ' . ($request->jalur_pengiriman ?? 'null'));
            Log::info('Jasa value: ' . ($request->jasa_pengiriman ?? 'null'));
            Log::info('Updated details count: ' . count($updatedDetails));
            Log::info('=== REVISION DEBUG END ===');

            // REMOVE ALL VALIDATION - Just process the revision
            // if (empty($updatedDetails) && !$request->has('revision_reason')) {
            //     return redirect()->back()
            //         ->with('error', 'Tidak ada perubahan yang dilakukan.');
            // }

            // Update details if there are changes
            if (!empty($updatedDetails)) {
                foreach ($updatedDetails as $detailId => $changes) {
                    $detail = $goodsReceipt->details()->find($detailId);
                    if ($detail) {
                        $detail->update($changes);
                    }
                }
            }

            // Update Goods Receipt header fields
            $grUpdates = [
                'tanggal_gr' => $request->tanggal_gr,
                'priority' => $request->priority,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
            ];

            // Update shipping fields if provided
            if ($request->has('jalur_pengiriman')) {
                $grUpdates['jalur_pengiriman'] = $request->jalur_pengiriman;
            }
            if ($request->has('jasa_pengiriman')) {
                $grUpdates['jasa_pengiriman'] = $request->jasa_pengiriman;
            }

            // Update Goods Receipt
            $goodsReceipt->update($grUpdates);
            
            Log::info('GR updated in revision:', [
                'tanggal_gr' => $request->tanggal_gr,
                'priority' => $request->priority,
                'keterangan' => $request->keterangan ? 'provided' : 'empty',
                'remarks' => $request->remarks ? 'provided' : 'empty',
                'jalur' => $request->jalur_pengiriman ?? 'not provided',
                'jasa' => $request->jasa_pengiriman ?? 'not provided'
            ]);

            // Recalculate total amount
            $goodsReceipt->calculateTotalAmount();

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt revised');

            return redirect()->route('goods-receipt.show', $goodsReceipt->id)
                ->with('success', 'Revisi Goods Receipt berhasil dibuat.');

        } catch (\Exception $e) {
            Log::error('Error creating GR revision: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membuat revisi Goods Receipt.');
        }
    }

    /**
     * Update Order List status to completed when GR is finished
     */
    private function updateOrderListStatusToCompleted($goodsReceipt)
    {
        try {
            // Check if GR is from DO workflow
            if ($goodsReceipt->delivery_order_id) {
                $deliveryOrder = $goodsReceipt->deliveryOrder;
                if ($deliveryOrder && $deliveryOrder->order_list_id) {
                    $orderList = $deliveryOrder->orderList;

                    // Check if all items are fully received at the same location as OL
                    if ($this->isOrderListFullyReceived($orderList, $goodsReceipt)) {
                        $orderList->update([
                            'status' => \App\Models\OrderList::STATUS_COMPLETED,
                            'updated_by' => \Illuminate\Support\Facades\Auth::id(),
                        ]);

                        \Illuminate\Support\Facades\Log::info('Order List status updated to completed', [
                            'order_list_id' => $orderList->id,
                            'order_list_nomor' => $orderList->nomor_ol,
                            'goods_receipt_id' => $goodsReceipt->id,
                            'goods_receipt_nomor' => $goodsReceipt->nomor_gr
                        ]);
                    }
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error updating Order List status to completed: ' . $e->getMessage());
        }
    }

    /**
     * Check if Order List is fully received
     */
    private function isOrderListFullyReceived($orderList, $goodsReceipt)
    {
        // Check if GR is at the same location as OL receiving location
        if ($goodsReceipt->receiving_lokasi_id != $orderList->lokasi_id) {
            return false;
        }

        // Check if all quantities are received
        $allItemsReceived = true;
        $totalRequested = 0;
        $totalReceived = 0;

        foreach ($orderList->details as $detail) {
            $totalRequested += $detail->jumlah_permintaan;
            $receivedQty = $goodsReceipt->details->where('sparepart_id', $detail->sparepart_id)->sum('qty_received');
            $totalReceived += $receivedQty;

            if ($receivedQty < $detail->jumlah_permintaan) {
                $allItemsReceived = false;
            }
        }

        return $allItemsReceived && $totalReceived >= $totalRequested;
    }
}
