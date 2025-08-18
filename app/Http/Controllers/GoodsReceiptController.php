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
        $this->middleware('permission:goods-receipt-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:goods-receipt-delete', ['only' => ['destroy']]);
        $this->middleware('permission:goods-receipt-submit', ['only' => ['submit', 'cancel']]);
        $this->middleware('permission:goods-receipt-acknowledge', ['only' => ['acknowledge']]);
        $this->middleware('permission:goods-receipt-approve', ['only' => ['approve', 'reject']]);
        $this->middleware('permission:goods-receipt-process', ['only' => ['inspect', 'receive', 'close']]);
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
                      ->orWhere('lokasi_id', '!=', Auth::user()->id_lokasi); // Cross-location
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

        // Get DOs that can be used for GR creation (approved and delivered DOs to current location)
        $deliveryOrders = DeliveryOrder::whereIn('status', [DeliveryOrder::STATUS_APPROVED, DeliveryOrder::STATUS_DELIVERED])
            ->whereDoesntHave('goodsReceipts')
            ->where('receiving_lokasi_id', Auth::user()->id_lokasi) // DOs delivered to current location
            ->with(['details.sparepart.satuan', 'orderList', 'purchaseOrder'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('goods-receipt.create', compact('purchaseOrders', 'deliveryOrders'));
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
            'action_type' => 'nullable|in:save,submit',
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
                    'total_amount' => 0,
                    'currency' => 'IDR',
                    'lokasi_id' => Auth::user()->id_lokasi,
                    'sending_lokasi_id' => $purchaseOrder->lokasi_id,
                    'receiving_lokasi_id' => Auth::user()->id_lokasi,
                    'created_by' => Auth::id(),
                ]);

                // Create GR details from PO details
                foreach ($purchaseOrder->details as $poDetail) {
                    // Calculate total received qty for this detail
                    $totalReceived = $purchaseOrder->goodsReceipts->sum(function($gr) use ($poDetail) {
                        return $gr->details->where('purchase_order_detail_id', $poDetail->id)->sum('qty_received');
                    });
                    
                    $remainingQty = $poDetail->qty_ordered - $totalReceived;
                    
                    // Only create GR detail if there's remaining qty
                    if ($remainingQty > 0) {
                        GoodsReceiptDetail::create([
                            'goods_receipt_id' => $goodsReceipt->id,
                            'delivery_order_detail_id' => null,
                            'purchase_order_detail_id' => $poDetail->id,
                            'sparepart_id' => $poDetail->sparepart_id,
                            'nomor_part' => $poDetail->nomor_part,
                            'nama_part' => $poDetail->nama_part,
                            'nama_merek' => $poDetail->nama_merek,
                            'satuan_id' => $poDetail->sparepart->satuan_id ?? \App\Models\MasterSatuan::first()->id ?? 11,
                            'qty_ordered' => $remainingQty, // Use remaining qty instead of full qty
                            'qty_delivered' => 0,
                            'qty_received' => 0,
                            'qty_inspected' => 0,
                            'qty_accepted' => 0,
                            'qty_rejected' => 0,
                            'unit_price' => $poDetail->unit_price,
                            'total_price' => 0,
                            'inspection_status' => GoodsReceiptDetail::INSPECTION_STATUS_PENDING,
                            'created_by' => Auth::id(),
                        ]);
                    }
                }

            } else if ($request->gr_source === 'do') {
                // DO workflow
                $deliveryOrder = DeliveryOrder::with(['details.sparepart.satuan'])->findOrFail($request->delivery_order_id);
                
                // Create GR from DO
                $goodsReceipt = GoodsReceipt::create([
                    'nomor_gr' => GoodsReceipt::generateGRNumber(),
                    'delivery_order_id' => $deliveryOrder->id,
                    'purchase_order_id' => $deliveryOrder->purchase_order_id,
                    'supplier_id' => $deliveryOrder->supplier_id,
                    'supplier_name' => $deliveryOrder->supplier_name,
                    'supplier_address' => $deliveryOrder->supplier_address,
                    'supplier_phone' => $deliveryOrder->supplier_phone,
                    'supplier_email' => $deliveryOrder->supplier_email,
                    'tanggal_gr' => $request->tanggal_gr,
                    'tanggal_penerimaan' => $request->tanggal_gr, // Default sama dengan tanggal GR
                    'status' => $request->action_type === 'submit' ? GoodsReceipt::STATUS_SUBMITTED : GoodsReceipt::STATUS_DRAFT,
                    'priority' => $request->priority,
                    'keterangan' => $request->keterangan,
                    'remarks' => $request->remarks,
                    'total_amount' => 0,
                    'currency' => 'IDR',
                    'lokasi_id' => Auth::user()->id_lokasi,
                    'sending_lokasi_id' => $deliveryOrder->sending_lokasi_id,
                    'receiving_lokasi_id' => $deliveryOrder->receiving_lokasi_id,
                    'created_by' => Auth::id(),
                ]);

                // Create GR details from DO details
                foreach ($deliveryOrder->details as $doDetail) {
                    GoodsReceiptDetail::create([
                        'goods_receipt_id' => $goodsReceipt->id,
                        'delivery_order_detail_id' => $doDetail->id,
                        'purchase_order_detail_id' => $doDetail->purchase_order_detail_id,
                        'sparepart_id' => $doDetail->sparepart_id,
                        'nomor_part' => $doDetail->nomor_part,
                        'nama_part' => $doDetail->nama_part,
                        'nama_merek' => $doDetail->nama_merek,
                        'satuan_id' => $doDetail->sparepart->satuan_id ?? \App\Models\MasterSatuan::first()->id ?? 11,
                        'qty_ordered' => $doDetail->qty_ordered,
                        'qty_delivered' => 0,
                        'qty_received' => 0,
                        'qty_inspected' => 0,
                        'qty_accepted' => 0,
                        'qty_rejected' => 0,
                        'unit_price' => $doDetail->unit_price,
                        'total_price' => 0,
                        'inspection_status' => GoodsReceiptDetail::INSPECTION_STATUS_PENDING,
                        'created_by' => Auth::id(),
                    ]);
                }
            }

            $goodsReceipt->calculateTotalAmount();

            // Update Order List status to "Closed" if GR is created from DO
            if ($request->gr_source === 'do' && isset($deliveryOrder) && $deliveryOrder->order_list_id) {
                try {
                    Log::info('GR Store: Updating Order List status to Closed', [
                        'order_list_id' => $deliveryOrder->order_list_id,
                        'goods_receipt_id' => $goodsReceipt->id
                    ]);
                    
                    $orderList = \App\Models\OrderList::find($deliveryOrder->order_list_id);
                    if ($orderList) {
                        $orderList->update([
                            'status' => 'closed',
                            'updated_by' => Auth::id(),
                        ]);
                        
                        Log::info('GR Store: Order List status updated to Closed successfully');
                    }
                } catch (\Exception $e) {
                    Log::error('GR Store: Error updating Order List status', ['error' => $e->getMessage()]);
                    // Don't throw exception, just log the error
                }
            }

            DB::commit();

            $sourceMessage = $request->gr_source === 'do' ? 'Delivery Order' : 'Purchase Order';
            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt created from ' . $sourceMessage);

            $successMessage = $request->action_type === 'submit' 
                ? 'Goods Receipt berhasil dibuat dan disubmit dari ' . $sourceMessage . '.'
                : 'Goods Receipt berhasil dibuat dari ' . $sourceMessage . '.';
                
            return redirect()->route('goods-receipt.show', $goodsReceipt)
                ->with('success', $successMessage);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error creating Goods Receipt: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membuat Goods Receipt.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(GoodsReceipt $goodsReceipt)
    {
        $goodsReceipt->load([
            'deliveryOrder.purchaseOrder',
            'purchaseOrder',
            'supplier',
            'details.sparepart',
            'details.satuan',
            'creator',
            'approver',
            'acknowledger',
            'rejecter',
            'receiver'
        ]);

        return view('goods-receipt.show', compact('goodsReceipt'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GoodsReceipt $goodsReceipt)
    {
        if (!in_array($goodsReceipt->status, [GoodsReceipt::STATUS_DRAFT, GoodsReceipt::STATUS_REJECTED])) {
            return redirect()->route('goods-receipt.show', $goodsReceipt)
                ->with('error', 'Goods Receipt tidak dapat diedit dalam status ini.');
        }

        $goodsReceipt->load(['details.sparepart', 'details.satuan', 'deliveryOrder', 'purchaseOrder']);
        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();

        return view('goods-receipt.edit', compact('goodsReceipt', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GoodsReceipt $goodsReceipt)
    {
        if (!in_array($goodsReceipt->status, [GoodsReceipt::STATUS_DRAFT, GoodsReceipt::STATUS_REJECTED])) {
            return redirect()->route('goods-receipt.show', $goodsReceipt)
                ->with('error', 'Goods Receipt tidak dapat diedit dalam status ini.');
        }

        // Determine validation rules based on GR source
        $validationRules = [
            'tanggal_gr' => 'required|date',
            'priority' => 'required|in:normal,urgent',
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'action_type' => 'nullable|in:update,submit',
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

        DB::beginTransaction();
        try {
            // Prepare update data
            $updateData = [
                'tanggal_gr' => $request->tanggal_gr,
                'tanggal_penerimaan' => $request->tanggal_gr, // Default sama dengan tanggal GR
                'priority' => $request->priority,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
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
                ->with('error', 'Terjadi kesalahan saat mengupdate Goods Receipt.')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GoodsReceipt $goodsReceipt)
    {
        if (!in_array($goodsReceipt->status, [GoodsReceipt::STATUS_DRAFT, GoodsReceipt::STATUS_REJECTED])) {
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

    // Workflow Actions

    /**
     * Submit GR
     */
    public function submit(GoodsReceipt $goodsReceipt)
    {
        if (!$goodsReceipt->canBeSubmitted()) {
            return redirect()->back()
                ->with('error', 'Goods Receipt tidak dapat disubmit dalam status ini.');
        }

        $goodsReceipt->update([
            'status' => GoodsReceipt::STATUS_SUBMITTED,
            'updated_by' => Auth::id(),
        ]);

        activity()
            ->performedOn($goodsReceipt)
            ->log('Goods Receipt submitted');

        return redirect()->back()
            ->with('success', 'Goods Receipt berhasil disubmit.');
    }

    /**
     * Acknowledge GR
     */
    public function acknowledge(GoodsReceipt $goodsReceipt)
    {
        if (!$goodsReceipt->canBeAcknowledged()) {
            return redirect()->back()
                ->with('error', 'Goods Receipt tidak dapat diacknowledge dalam status ini.');
        }

        $goodsReceipt->update([
            'status' => GoodsReceipt::STATUS_ACKNOWLEDGED,
            'acknowledged_by' => Auth::id(),
            'acknowledged_at' => now(),
            'updated_by' => Auth::id(),
        ]);

        activity()
            ->performedOn($goodsReceipt)
            ->log('Goods Receipt acknowledged');

        return redirect()->back()
            ->with('success', 'Goods Receipt berhasil diacknowledge.');
    }

    /**
     * Approve GR
     */
    public function approve(GoodsReceipt $goodsReceipt)
    {
        if (!$goodsReceipt->canBeApproved()) {
            return redirect()->back()
                ->with('error', 'Goods Receipt tidak dapat diapprove dalam status ini.');
        }

        $goodsReceipt->update([
            'status' => GoodsReceipt::STATUS_APPROVED,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'updated_by' => Auth::id(),
        ]);

        activity()
            ->performedOn($goodsReceipt)
            ->log('Goods Receipt approved');

        return redirect()->back()
            ->with('success', 'Goods Receipt berhasil diapprove.');
    }

    /**
     * Reject GR
     */
    public function reject(Request $request, GoodsReceipt $goodsReceipt)
    {
        if (!$goodsReceipt->canBeRejected()) {
            return redirect()->back()
                ->with('error', 'Goods Receipt tidak dapat direject dalam status ini.');
        }

        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Alasan rejection harus diisi.');
        }

        $goodsReceipt->update([
            'status' => GoodsReceipt::STATUS_REJECTED,
            'rejection_reason' => $request->rejection_reason,
            'rejected_by' => Auth::id(),
            'rejected_at' => now(),
            'updated_by' => Auth::id(),
        ]);

        activity()
            ->performedOn($goodsReceipt)
            ->log('Goods Receipt rejected');

        return redirect()->back()
            ->with('success', 'Goods Receipt berhasil direject.');
    }

    /**
     * Inspect GR
     */
    public function inspect(Request $request, GoodsReceipt $goodsReceipt)
    {
        if (!$goodsReceipt->canBeInspected()) {
            return redirect()->back()
                ->with('error', 'Goods Receipt tidak dapat diinspect dalam status ini.');
        }

        $validator = Validator::make($request->all(), [
            'inspection_notes' => 'nullable|string|max:1000',
            'details' => 'required|array',
            'details.*.id' => 'required|exists:goods_receipt_details,id',
            'details.*.qty_accepted' => 'nullable|integer|min:0',
            'details.*.qty_rejected' => 'nullable|integer|min:0',
            'details.*.inspection_notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Update GR status
            $goodsReceipt->update([
                'status' => GoodsReceipt::STATUS_INSPECTED,
                'inspection_notes' => $request->inspection_notes,
                'updated_by' => Auth::id(),
            ]);

            // Update details
            foreach ($request->details as $detailData) {
                $detail = GoodsReceiptDetail::findOrFail($detailData['id']);
                $qty_accepted = isset($detailData['qty_accepted']) && $detailData['qty_accepted'] !== '' ? $detailData['qty_accepted'] : 0;
                $qty_rejected = $detail->qty_ordered - $qty_accepted; // Auto-calculate qty_rejected
                
                $detail->update([
                    'qty_inspected' => $detail->qty_ordered, // Set qty_inspected = qty_ordered (all items inspected)
                    'qty_accepted' => $qty_accepted,
                    'qty_received' => $qty_accepted, // Set qty_received = qty_accepted
                    'qty_rejected' => max(0, $qty_rejected), // Ensure qty_rejected is not negative
                    'inspection_notes' => $detailData['inspection_notes'] ?? null,
                    'updated_by' => Auth::id(),
                ]);

                $detail->updateInspectionStatus();
                $detail->calculateTotalPrice();
            }

            $goodsReceipt->calculateTotalAmount();

            // Update inventory for each accepted item (use receiving location)
            foreach ($goodsReceipt->details as $detail) {
                if ($detail->qty_accepted > 0) {
                    $receivingLokasiId = $goodsReceipt->receiving_lokasi_id ?? Auth::user()->id_lokasi;
                    
                    $inventory = Inventory::where('sparepart_id', $detail->sparepart_id)
                        ->where('lokasi_id', $receivingLokasiId)
                        ->first();

                    if ($inventory) {
                        $inventory->addStock($detail->qty_accepted, "Barang masuk dari GR: {$goodsReceipt->nomor_gr}");
                    } else {
                        // Create new inventory record if doesn't exist
                        Inventory::create([
                            'sparepart_id' => $detail->sparepart_id,
                            'lokasi_id' => $receivingLokasiId,
                            'quantity' => $detail->qty_accepted,
                            'min_stock' => 0,
                            'unit' => $detail->satuan->nama_satuan ?? 'PCS',
                            'keterangan' => "Auto created from GR: {$goodsReceipt->nomor_gr}",
                            'created_by' => Auth::id(),
                        ]);
                    }
                }
            }

            DB::commit();

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt inspected and inventory updated');

            return redirect()->back()
                ->with('success', 'Goods Receipt berhasil diinspect dan inventory telah diupdate.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error inspecting Goods Receipt: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat inspect Goods Receipt.')
                ->withInput();
        }
    }

    /**
     * Receive GR
     */
    public function receive(GoodsReceipt $goodsReceipt)
    {
        if (!$goodsReceipt->canBeReceived()) {
            return redirect()->back()
                ->with('error', 'Goods Receipt tidak dapat diset ke Received dalam status ini.');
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

            // Update inventory for each accepted item (use receiving location)
            foreach ($goodsReceipt->details as $detail) {
                if ($detail->qty_accepted > 0) {
                    $receivingLokasiId = $goodsReceipt->receiving_lokasi_id ?? Auth::user()->id_lokasi;
                    
                    $inventory = Inventory::where('sparepart_id', $detail->sparepart_id)
                        ->where('lokasi_id', $receivingLokasiId)
                        ->first();

                    if ($inventory) {
                        $inventory->addStock($detail->qty_accepted, "Barang masuk dari GR: {$goodsReceipt->nomor_gr}");
                    } else {
                        // Create new inventory record if doesn't exist
                        Inventory::create([
                            'sparepart_id' => $detail->sparepart_id,
                            'lokasi_id' => $receivingLokasiId,
                            'quantity' => $detail->qty_accepted,
                            'min_stock' => 0,
                            'unit' => $detail->satuan->nama_satuan ?? 'PCS',
                            'keterangan' => "Auto created from GR: {$goodsReceipt->nomor_gr}",
                            'created_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // Handle PO closing logic based on location
            $purchaseOrder = $goodsReceipt->purchaseOrder;
            if ($purchaseOrder) {
                // Check if GR is received at the same location as PO (Pusat)
                if ($goodsReceipt->receiving_lokasi_id === $purchaseOrder->lokasi_id) {
                    // Scenario 1: Supplier → Pusat
                    // Close PO directly
                    $purchaseOrder->update([
                        'status' => PurchaseOrder::STATUS_CLOSED,
                        'updated_by' => Auth::id(),
                    ]);
                    
                    activity()
                        ->performedOn($purchaseOrder)
                        ->log('Purchase Order closed after GR received at Pusat');
                        
                } else {
                    // Scenario 2: Supplier → Cabang
                    // Set PO to pending confirmation
                    $purchaseOrder->update([
                        'status' => 'pending_confirmation',
                        'updated_by' => Auth::id(),
                    ]);
                    
                    activity()
                        ->performedOn($purchaseOrder)
                        ->log('Purchase Order pending confirmation from Cabang');
                }
            }

            DB::commit();

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt received and inventory updated');

            $message = 'Goods Receipt berhasil diset ke Received dan inventory telah diupdate.';
            
            // Add message based on PO status
            if ($purchaseOrder) {
                if ($goodsReceipt->receiving_lokasi_id === $purchaseOrder->lokasi_id) {
                    $message .= ' Purchase Order telah ditutup.';
                } else {
                    $message .= ' Purchase Order menunggu konfirmasi dari Pusat.';
                }
            }

            return redirect()->back()
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error receiving Goods Receipt: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat receive Goods Receipt.');
        }
    }

    /**
     * Close GR
     */
    public function close(GoodsReceipt $goodsReceipt)
    {
        if (!$goodsReceipt->canBeClosed()) {
            return redirect()->back()
                ->with('error', 'Goods Receipt tidak dapat ditutup dalam status ini.');
        }

        $goodsReceipt->update([
            'status' => GoodsReceipt::STATUS_CLOSED,
            'updated_by' => Auth::id(),
        ]);

        activity()
            ->performedOn($goodsReceipt)
            ->log('Goods Receipt closed');

        return redirect()->back()
            ->with('success', 'Goods Receipt berhasil ditutup.');
    }

    /**
     * Cancel GR
     */
    public function cancel(GoodsReceipt $goodsReceipt)
    {
        if (!$goodsReceipt->canBeCancelled()) {
            return redirect()->back()
                ->with('error', 'Goods Receipt tidak dapat dibatalkan dalam status ini.');
        }

        $goodsReceipt->update([
            'status' => GoodsReceipt::STATUS_CANCELLED,
            'updated_by' => Auth::id(),
        ]);

        activity()
            ->performedOn($goodsReceipt)
            ->log('Goods Receipt cancelled');

        return redirect()->back()
            ->with('success', 'Goods Receipt berhasil dibatalkan.');
    }

    /**
     * Confirm receipt to Pusat (for Cabang scenario)
     */
    public function confirmReceiptToPusat(GoodsReceipt $goodsReceipt)
    {
        $purchaseOrder = $goodsReceipt->purchaseOrder;
        
        if (!$purchaseOrder) {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak ditemukan.');
        }

        if ($purchaseOrder->status !== 'pending_confirmation') {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dalam status pending confirmation.');
        }

        // Check if user is from Cabang (receiving location)
        if ($goodsReceipt->receiving_lokasi_id !== Auth::user()->id_lokasi) {
            return redirect()->back()
                ->with('error', 'Anda hanya dapat mengkonfirmasi receipt dari lokasi penerimaan.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_CLOSED,
                'confirmed_by' => Auth::id(),
                'confirmed_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order confirmed and closed by Cabang');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil dikonfirmasi dan ditutup.');

        } catch (\Exception $e) {
            Log::error('Error confirming PO: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengkonfirmasi Purchase Order.');
        }
    }

    // AJAX Endpoints

    /**
     * Get DO details for AJAX
     */
    public function getDODetails($id)
    {
        $deliveryOrder = DeliveryOrder::with(['details.sparepart', 'details.satuan'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $deliveryOrder
        ]);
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
                
                return [
                    'id' => $detail->id,
                    'sparepart_id' => $detail->sparepart_id,
                    'nomor_part' => $detail->nomor_part,
                    'nama_part' => $detail->nama_part,
                    'nama_merek' => $detail->nama_merek,
                    'satuan_id' => $detail->sparepart->satuan_id ?? 1,
                    'satuan_nama' => $detail->sparepart->satuan->nama_satuan ?? 'PCS',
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

            $purchaseOrders = PurchaseOrder::whereIn('status', [PurchaseOrder::STATUS_APPROVED, PurchaseOrder::STATUS_PROCESSED])
                ->where(function($query) use ($keyword) {
                    $query->where('nomor_po', 'like', '%' . $keyword . '%')
                          ->orWhere('supplier_name', 'like', '%' . $keyword . '%')
                          ->orWhereHas('supplier', function($q) use ($keyword) {
                              $q->where('nama_supplier', 'like', '%' . $keyword . '%');
                          });
                })
                ->with(['supplier', 'goodsReceipts.details'])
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

            return response()->json(['results' => $results]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error searching PO: ' . $e->getMessage()
            ], 500);
        }
    }
}
