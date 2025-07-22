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
        // Get delivered DOs that don't have GR yet (same location + cross-location)
        $deliveryOrders = DeliveryOrder::where('status', DeliveryOrder::STATUS_DELIVERED)
            ->whereDoesntHave('goodsReceipts')
            ->where(function($query) {
                $query->where('lokasi_id', Auth::user()->id_lokasi) // Same location
                      ->orWhere('receiving_lokasi_id', Auth::user()->id_lokasi); // Cross-location
            })
            ->with(['purchaseOrder', 'supplier'])
            ->orderBy('created_at', 'desc')
            ->get();

        $priorities = GoodsReceipt::getPriorityLabels();

        return view('goods-receipt.create', compact('deliveryOrders', 'priorities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'delivery_order_id' => 'required|exists:delivery_orders,id',
            'tanggal_gr' => 'required|date',
            'tanggal_penerimaan' => 'required|date|after_or_equal:tanggal_gr',
            'priority' => 'required|in:low,normal,high,urgent',
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $deliveryOrder = DeliveryOrder::findOrFail($request->delivery_order_id);
            
            // Create GR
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
                'tanggal_penerimaan' => $request->tanggal_penerimaan,
                'status' => GoodsReceipt::STATUS_DRAFT,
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
                    'satuan_id' => $doDetail->satuan_id,
                    'qty_ordered' => $doDetail->qty_ordered,
                    'qty_delivered' => $doDetail->qty_delivered,
                    'qty_received' => $doDetail->qty_received,
                    'qty_inspected' => 0,
                    'qty_accepted' => 0,
                    'qty_rejected' => 0,
                    'unit_price' => $doDetail->unit_price,
                    'total_price' => 0,
                    'inspection_status' => GoodsReceiptDetail::INSPECTION_STATUS_PENDING,
                    'created_by' => Auth::id(),
                ]);
            }

            $goodsReceipt->calculateTotalAmount();

            DB::commit();

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt created');

            return redirect()->route('goods-receipt.show', $goodsReceipt)
                ->with('success', 'Goods Receipt berhasil dibuat.');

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

        $goodsReceipt->load(['details.sparepart', 'details.satuan']);
        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $priorities = GoodsReceipt::getPriorityLabels();

        return view('goods-receipt.edit', compact('goodsReceipt', 'suppliers', 'priorities'));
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

        $validator = Validator::make($request->all(), [
            'supplier_id' => 'required|exists:master_supplier,id',
            'tanggal_gr' => 'required|date',
            'tanggal_penerimaan' => 'required|date|after_or_equal:tanggal_gr',
            'priority' => 'required|in:low,normal,high,urgent',
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $supplier = MasterSupplier::findOrFail($request->supplier_id);
            
            $goodsReceipt->update([
                'supplier_id' => $supplier->id,
                'supplier_name' => $supplier->nama_supplier,
                'supplier_address' => $supplier->alamat,
                'supplier_phone' => $supplier->telepon,
                'supplier_email' => $supplier->email,
                'tanggal_gr' => $request->tanggal_gr,
                'tanggal_penerimaan' => $request->tanggal_penerimaan,
                'priority' => $request->priority,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
                'updated_by' => Auth::id(),
            ]);

            DB::commit();

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt updated');

            return redirect()->route('goods-receipt.show', $goodsReceipt)
                ->with('success', 'Goods Receipt berhasil diupdate.');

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
            'details.*.qty_inspected' => 'required|integer|min:0',
            'details.*.qty_accepted' => 'required|integer|min:0',
            'details.*.qty_rejected' => 'required|integer|min:0',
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
                
                $detail->update([
                    'qty_inspected' => $detailData['qty_inspected'],
                    'qty_accepted' => $detailData['qty_accepted'],
                    'qty_rejected' => $detailData['qty_rejected'],
                    'inspection_notes' => $detailData['inspection_notes'] ?? null,
                    'updated_by' => Auth::id(),
                ]);

                $detail->updateInspectionStatus();
                $detail->calculateTotalPrice();
            }

            $goodsReceipt->calculateTotalAmount();

            DB::commit();

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt inspected');

            return redirect()->back()
                ->with('success', 'Goods Receipt berhasil diinspect.');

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

            DB::commit();

            activity()
                ->performedOn($goodsReceipt)
                ->log('Goods Receipt received and inventory updated');

            return redirect()->back()
                ->with('success', 'Goods Receipt berhasil diset ke Received dan inventory telah diupdate.');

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
}
