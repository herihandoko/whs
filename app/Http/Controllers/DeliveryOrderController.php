<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use App\Models\DeliveryOrderDetail;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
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

class DeliveryOrderController extends Controller
{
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
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = DeliveryOrder::with(['purchaseOrder', 'supplier', 'creator', 'lokasi'])
            ->withCount('details')
            ->byLokasi();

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

        if ($request->filled('tanggal_estimasi_tiba')) {
            $query->whereDate('tanggal_estimasi_tiba', $request->tanggal_estimasi_tiba);
        }

        $deliveryOrders = $query->orderBy('created_at', 'desc')->paginate(10);

        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $statuses = DeliveryOrder::getStatusLabels();
        $priorities = DeliveryOrder::getPriorityLabels();

        return view('delivery-order.index', compact('deliveryOrders', 'suppliers', 'statuses', 'priorities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get approved PO that don't have DO yet (same location + cross-location)
        $purchaseOrders = PurchaseOrder::where('status', PurchaseOrder::STATUS_APPROVED)
            ->whereDoesntHave('deliveryOrders')
            ->where(function($query) {
                $query->where('lokasi_id', Auth::user()->id_lokasi) // Same location
                      ->orWhere('lokasi_id', '!=', Auth::user()->id_lokasi); // Cross-location
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $priorities = DeliveryOrder::getPriorityLabels();
        $doNumber = DeliveryOrder::generateDONumber();
        
        // Get all locations for cross-location selection
        $locations = \App\Models\MasterDataLokasi::orderBy('lokasi_nama')->get();

        return view('delivery-order.create', compact('purchaseOrders', 'suppliers', 'priorities', 'doNumber', 'locations'));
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
        
        $validator = Validator::make($request->all(), [
            'nomor_do' => 'required|string|max:50|unique:delivery_orders,nomor_do',
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'supplier_id' => 'required|exists:master_supplier,id',
            'tanggal_do' => 'required|date',
            'tanggal_estimasi_tiba' => 'required|date|after_or_equal:tanggal_do',
            'priority' => 'required|in:' . implode(',', array_keys(DeliveryOrder::getPriorityLabels())),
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
                    // Get PO and supplier info
        $purchaseOrder = PurchaseOrder::with(['details.sparepart.satuan', 'supplier'])->findOrFail($request->purchase_order_id);
            $supplier = MasterSupplier::findOrFail($request->supplier_id);

            // Create DO
            $deliveryOrder = DeliveryOrder::create([
                'nomor_do' => $request->nomor_do,
                'purchase_order_id' => $request->purchase_order_id,
                'supplier_id' => $request->supplier_id,
                'supplier_name' => $supplier->nama_supplier,
                'supplier_address' => $supplier->alamat,
                'supplier_phone' => $supplier->telepon,
                'supplier_email' => $supplier->email,
                'tanggal_do' => $request->tanggal_do,
                'tanggal_estimasi_tiba' => $request->tanggal_estimasi_tiba,
                'status' => DeliveryOrder::STATUS_DRAFT,
                'priority' => $request->priority,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
                'currency' => 'IDR',
                'lokasi_id' => Auth::user()->id_lokasi,
                'sending_lokasi_id' => $purchaseOrder->lokasi_id, // PO location
                'receiving_lokasi_id' => Auth::user()->id_lokasi, // Current user location
                'created_by' => Auth::id(),
            ]);

            // Create DO details from PO details
            foreach ($purchaseOrder->details as $poDetail) {
                DeliveryOrderDetail::create([
                    'delivery_order_id' => $deliveryOrder->id,
                    'purchase_order_detail_id' => $poDetail->id,
                    'sparepart_id' => $poDetail->sparepart_id,
                    'nomor_part' => $poDetail->nomor_part,
                    'nama_part' => $poDetail->nama_part,
                    'nama_merek' => $poDetail->nama_merek,
                    'satuan_id' => $poDetail->sparepart->satuan_id ?? 1, // Default to first satuan if null
                    'qty_ordered' => $poDetail->qty_ordered,
                    'qty_delivered' => 0,
                    'qty_received' => 0,
                    'unit_price' => $poDetail->unit_price,
                    'total_price' => $poDetail->total_price,
                    'keterangan' => $poDetail->keterangan,
                    'created_by' => Auth::id(),
                ]);
            }

            // Calculate total amount
            $deliveryOrder->calculateTotalAmount();

            DB::commit();

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order created');

            return redirect()->route('delivery-order.index')
                ->with('success', 'Delivery Order berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollback();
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
     * Show the form for editing the specified resource.
     */
    public function edit(DeliveryOrder $deliveryOrder)
    {
        // Check if DO can be edited
        if (!in_array($deliveryOrder->status, [DeliveryOrder::STATUS_DRAFT, DeliveryOrder::STATUS_REJECTED])) {
            return redirect()->route('delivery-order.show', $deliveryOrder)
                ->with('error', 'Delivery Order tidak dapat diedit dalam status ini.');
        }

        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $priorities = DeliveryOrder::getPriorityLabels();

        $deliveryOrder->load(['details.sparepart', 'purchaseOrder']);

        return view('delivery-order.edit', compact('deliveryOrder', 'suppliers', 'priorities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DeliveryOrder $deliveryOrder)
    {
        // Check if DO can be edited
        if (!in_array($deliveryOrder->status, [DeliveryOrder::STATUS_DRAFT, DeliveryOrder::STATUS_REJECTED])) {
            return redirect()->route('delivery-order.show', $deliveryOrder)
                ->with('error', 'Delivery Order tidak dapat diedit dalam status ini.');
        }

        $validator = Validator::make($request->all(), [
            'nomor_do' => [
                'required',
                'string',
                'max:50',
                Rule::unique('delivery_orders', 'nomor_do')->ignore($deliveryOrder->id),
            ],
            'supplier_id' => 'required|exists:master_supplier,id',
            'tanggal_do' => 'required|date',
            'tanggal_estimasi_tiba' => 'required|date|after_or_equal:tanggal_do',
            'priority' => 'required|in:' . implode(',', array_keys(DeliveryOrder::getPriorityLabels())),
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
            // Get supplier info
            $supplier = MasterSupplier::findOrFail($request->supplier_id);

            // Update DO
            $deliveryOrder->update([
                'nomor_do' => $request->nomor_do,
                'supplier_id' => $request->supplier_id,
                'supplier_name' => $supplier->nama_supplier,
                'supplier_address' => $supplier->alamat,
                'supplier_phone' => $supplier->telepon,
                'supplier_email' => $supplier->email,
                'tanggal_do' => $request->tanggal_do,
                'tanggal_estimasi_tiba' => $request->tanggal_estimasi_tiba,
                'priority' => $request->priority,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
                'updated_by' => Auth::id(),
            ]);

            DB::commit();

            activity()
                ->performedOn($deliveryOrder)
                ->log('Delivery Order updated');

            return redirect()->route('delivery-order.index')
                ->with('success', 'Delivery Order berhasil diupdate.');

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
        
        $po = PurchaseOrder::with(['details.sparepart'])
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
        
        $details = $po->details->map(function($detail) {
            return [
                'id' => $detail->id,
                'sparepart_id' => $detail->sparepart_id,
                'nomor_part' => $detail->nomor_part,
                'nama_part' => $detail->nama_part,
                'nama_merek' => $detail->nama_merek,
                'satuan_name' => $detail->nama_satuan ?? '-',
                'qty_ordered' => $detail->qty_ordered,
                'unit_price' => $detail->unit_price,
                'total_price' => $detail->total_price,
                'keterangan' => $detail->keterangan,
            ];
        });
        
        $response = [
            'po' => [
                'id' => $po->id,
                'nomor_po' => $po->nomor_po,
                'supplier_id' => $po->supplier_id,
                'supplier_name' => $po->supplier_name,
                'total_amount' => $po->total_amount,
            ],
            'details' => $details
        ];
        
        Log::info('DO getPODetails: Response prepared', [
            'po_id' => $po->id,
            'details_count' => $details->count(),
            'response_keys' => array_keys($response)
        ]);
        
        return response()->json($response);
    }

    /**
     * Print the specified Delivery Order as PDF
     */
    public function print($id)
    {
        $deliveryOrder = DeliveryOrder::with([
            'details.sparepart', 
            'details.satuan',
            'purchaseOrder.details',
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
            'purchaseOrder.details',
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
}
