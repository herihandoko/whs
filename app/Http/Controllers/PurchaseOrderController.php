<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use App\Models\MasterSupplier;
use App\Models\Sparepart;
use App\Models\OrderList;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PurchaseOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:purchase-order-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:purchase-order-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:purchase-order-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:purchase-order-delete', ['only' => ['destroy']]);
        $this->middleware('permission:purchase-order-submit', ['only' => ['submit', 'cancel']]);
        $this->middleware('permission:purchase-order-acknowledge', ['only' => ['acknowledge']]);
        $this->middleware('permission:purchase-order-approve', ['only' => ['approve', 'reject']]);
        $this->middleware('permission:purchase-order-process', ['only' => ['process', 'close']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PurchaseOrder::with(['supplier', 'creator', 'approver', 'lokasi'])
            ->byLokasi() // Filter by current user's location
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by supplier
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter by tanggal PO
        if ($request->filled('tanggal_po')) {
            $query->where('tanggal_po', $request->tanggal_po);
        }

        // Filter by tanggal dibutuhkan
        if ($request->filled('tanggal_dibutuhkan')) {
            $query->where('tanggal_dibutuhkan', $request->tanggal_dibutuhkan);
        }

        // Filter by date range
        if ($request->filled('date_range')) {
            $today = Carbon::today();
            
            switch ($request->date_range) {
                case 'today':
                    $query->whereDate('tanggal_po', $today);
                    break;
                case 'week':
                    $query->whereBetween('tanggal_po', [$today->startOfWeek(), $today->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereBetween('tanggal_po', [$today->startOfMonth(), $today->endOfMonth()]);
                    break;
                case 'quarter':
                    $query->whereBetween('tanggal_po', [$today->startOfQuarter(), $today->endOfQuarter()]);
                    break;
            }
        }

        // Filter by created_at
        if ($request->filled('created_at')) {
            $query->whereDate('created_at', $request->created_at);
        }

        // Filter by PO number
        if ($request->filled('nomor_po')) {
            $query->where('nomor_po', 'like', '%' . $request->nomor_po . '%');
        }

        $purchaseOrders = $query->paginate(10);

        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $statuses = PurchaseOrder::getStatusLabels();
        $priorities = PurchaseOrder::getPriorityLabels();

        return view('purchase-order.index', compact('purchaseOrders', 'suppliers', 'statuses', 'priorities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $spareparts = Sparepart::with(['satuan'])
            ->where('lokasi_id', Auth::user()->id_lokasi)
            ->orderBy('nama_part')
            ->get();
        $satuan = \App\Models\MasterSatuan::orderBy('nama_satuan')->get();
        $merek = \App\Models\MasterMerek::orderBy('nama_merek')->get();
        $orderLists = OrderList::with(['details'])
            ->where('status', OrderList::STATUS_DRAFT)
            ->where('lokasi_id', Auth::user()->id_lokasi)
            ->orderBy('created_at', 'desc')
            ->get();
        $priorities = PurchaseOrder::getPriorityLabels();
        $poNumber = PurchaseOrder::generatePONumber();

        return view('purchase-order.create', compact('suppliers', 'spareparts', 'satuan', 'merek', 'orderLists', 'priorities', 'poNumber'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nomor_po' => 'required|string|max:50|unique:purchase_orders,nomor_po',
            'supplier_id' => 'required|exists:master_supplier,id',
            'tanggal_po' => 'required|date',
            'tanggal_dibutuhkan' => 'required|date|after_or_equal:tanggal_po',
            'priority' => 'required|in:' . implode(',', array_keys(PurchaseOrder::getPriorityLabels())),
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'payment_remarks' => 'nullable|string',
            'ppn_percentage' => 'nullable|numeric|min:0|max:100',
            'pph23_amount' => 'nullable|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'order_list_ids' => 'nullable|array',
            'order_list_ids.*' => 'exists:order_list,id',
            'details' => 'required|array|min:1',
            'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
            'details.*.merek_id' => 'required|exists:master_merek,id',
            'details.*.satuan_id' => 'required|exists:master_satuan,id',
            'details.*.qty_requested' => 'required|integer|min:1',
            'details.*.qty_ordered' => 'required|integer|min:1',
            'details.*.unit_price' => 'required|numeric|min:0',
            'details.*.keterangan' => 'nullable|string',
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

            // Calculate financial components
            $subtotal = 0;
            foreach ($request->details as $detail) {
                $subtotal += $detail['qty_ordered'] * $detail['unit_price'];
            }
            
            $discountPercentage = $request->discount_percentage ?? 0;
            $discountAmount = $request->discount_amount ?? 0;
            $ppnPercentage = $request->ppn_percentage ?? 0;
            $pph23Amount = $request->pph23_amount ?? 0;
            
            // Calculate discount
            $discountFromPercentage = ($subtotal * $discountPercentage) / 100;
            $totalDiscount = $discountFromPercentage + $discountAmount;
            
            // Calculate subtotal after discount
            $subtotalAfterDiscount = max(0, $subtotal - $totalDiscount);
            
            // Calculate PPN
            $ppnAmount = ($subtotalAfterDiscount * $ppnPercentage) / 100;
            
            // Calculate grand total
            $grandTotal = $subtotalAfterDiscount + $ppnAmount;

            // Create PO
            $purchaseOrder = PurchaseOrder::create([
                'nomor_po' => $request->nomor_po,
                'supplier_id' => $request->supplier_id,
                'supplier_name' => $supplier->nama_supplier,
                'supplier_address' => $supplier->alamat,
                'supplier_phone' => $supplier->telepon,
                'supplier_email' => $supplier->email,
                'tanggal_po' => $request->tanggal_po,
                'tanggal_dibutuhkan' => $request->tanggal_dibutuhkan,
                'status' => PurchaseOrder::STATUS_DRAFT,
                'priority' => $request->priority,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
                'payment_remarks' => $request->payment_remarks,
                'ppn_percentage' => $ppnPercentage,
                'pph23_amount' => $pph23Amount,
                'discount_percentage' => $discountPercentage,
                'discount_amount' => $discountAmount,
                'calculated_subtotal' => $subtotal,
                'calculated_discount_total' => $totalDiscount,
                'calculated_subtotal_after_discount' => $subtotalAfterDiscount,
                'calculated_ppn_amount' => $ppnAmount,
                'calculated_grand_total' => $grandTotal,
                'currency' => 'IDR',
                'lokasi_id' => Auth::user()->id_lokasi,
                'created_by' => Auth::id(),
            ]);

            // Create PO details
            foreach ($request->details as $detail) {
                $sparepart = Sparepart::with(['satuan'])->findOrFail($detail['sparepart_id']);
                $merek = \App\Models\MasterMerek::findOrFail($detail['merek_id']);
                $satuan = \App\Models\MasterSatuan::findOrFail($detail['satuan_id']);
                
                PurchaseOrderDetail::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'sparepart_id' => $detail['sparepart_id'],
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'nama_merek' => $merek->nama_merek,
                    'nama_satuan' => $satuan->nama_satuan,
                    'qty_requested' => $detail['qty_requested'],
                    'qty_ordered' => $detail['qty_ordered'],
                    'unit_price' => $detail['unit_price'],
                    'keterangan' => $detail['keterangan'] ?? null,
                    'created_by' => Auth::id(),
                ]);
            }

            // Attach Order Lists if provided
            if ($request->filled('order_list_ids')) {
                $purchaseOrder->orderLists()->attach($request->order_list_ids);
            }

            // Calculate total amount
            $purchaseOrder->calculateTotalAmount();

            DB::commit();

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order created');

            return redirect()->route('purchase-order.index')
                ->with('success', 'Purchase Order berhasil dibuat.');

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
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load([
            'details.sparepart',
            'supplier',
            'creator',
            'updater',
            'approver',
            'rejector',
            'orderLists'
        ]);

        return view('purchase-order.show', compact('purchaseOrder'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PurchaseOrder $purchaseOrder)
    {
        // Check if PO can be edited
        if (!in_array($purchaseOrder->status, [PurchaseOrder::STATUS_DRAFT, PurchaseOrder::STATUS_REJECTED])) {
            return redirect()->route('purchase-order.show', $purchaseOrder)
                ->with('error', 'Purchase Order tidak dapat diedit dalam status ini.');
        }

        $suppliers = MasterSupplier::orderBy('nama_supplier')->get();
        $spareparts = Sparepart::with(['satuan'])
            ->where('lokasi_id', Auth::user()->id_lokasi)
            ->orderBy('nama_part')
            ->get();
        $satuan = \App\Models\MasterSatuan::orderBy('nama_satuan')->get();
        $merek = \App\Models\MasterMerek::orderBy('nama_merek')->get();
        $orderLists = OrderList::with(['details'])
            ->where('status', OrderList::STATUS_DRAFT)
            ->where('lokasi_id', Auth::user()->id_lokasi)
            ->orderBy('created_at', 'desc')
            ->get();
        $priorities = PurchaseOrder::getPriorityLabels();

        $purchaseOrder->load(['details.sparepart', 'orderLists']);

        return view('purchase-order.edit', compact('purchaseOrder', 'suppliers', 'spareparts', 'satuan', 'merek', 'orderLists', 'priorities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        // Check if PO can be edited
        if (!in_array($purchaseOrder->status, [PurchaseOrder::STATUS_DRAFT, PurchaseOrder::STATUS_REJECTED])) {
            return redirect()->route('purchase-order.show', $purchaseOrder)
                ->with('error', 'Purchase Order tidak dapat diedit dalam status ini.');
        }

        $validator = Validator::make($request->all(), [
            'nomor_po' => [
                'required',
                'string',
                'max:50',
                Rule::unique('purchase_orders', 'nomor_po')->ignore($purchaseOrder->id),
            ],
            'supplier_id' => 'required|exists:master_supplier,id',
            'tanggal_po' => 'required|date',
            'tanggal_dibutuhkan' => 'required|date|after_or_equal:tanggal_po',
            'priority' => 'required|in:' . implode(',', array_keys(PurchaseOrder::getPriorityLabels())),
            'keterangan' => 'nullable|string',
            'remarks' => 'nullable|string',
            'payment_remarks' => 'nullable|string',
            'ppn_percentage' => 'nullable|numeric|min:0|max:100',
            'pph23_amount' => 'nullable|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'order_list_ids' => 'nullable|array',
            'order_list_ids.*' => 'exists:order_list,id',
            'details' => 'required|array|min:1',
            'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
            'details.*.merek_id' => 'required|exists:master_merek,id',
            'details.*.satuan_id' => 'required|exists:master_satuan,id',
            'details.*.qty_requested' => 'required|integer|min:1',
            'details.*.qty_ordered' => 'required|integer|min:1',
            'details.*.unit_price' => 'required|numeric|min:0',
            'details.*.keterangan' => 'nullable|string',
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

            // Calculate financial components
            $subtotal = 0;
            foreach ($request->details as $detail) {
                $subtotal += $detail['qty_ordered'] * $detail['unit_price'];
            }
            
            $discountPercentage = $request->discount_percentage ?? 0;
            $discountAmount = $request->discount_amount ?? 0;
            $ppnPercentage = $request->ppn_percentage ?? 0;
            $pph23Amount = $request->pph23_amount ?? 0;
            
            // Calculate discount
            $discountFromPercentage = ($subtotal * $discountPercentage) / 100;
            $totalDiscount = $discountFromPercentage + $discountAmount;
            
            // Calculate subtotal after discount
            $subtotalAfterDiscount = max(0, $subtotal - $totalDiscount);
            
            // Calculate PPN
            $ppnAmount = ($subtotalAfterDiscount * $ppnPercentage) / 100;
            
            // Calculate grand total
            $grandTotal = $subtotalAfterDiscount + $ppnAmount;

            // Update PO
            $purchaseOrder->update([
                'nomor_po' => $request->nomor_po,
                'supplier_id' => $request->supplier_id,
                'supplier_name' => $supplier->nama_supplier,
                'supplier_address' => $supplier->alamat,
                'supplier_phone' => $supplier->telepon,
                'supplier_email' => $supplier->email,
                'tanggal_po' => $request->tanggal_po,
                'tanggal_dibutuhkan' => $request->tanggal_dibutuhkan,
                'priority' => $request->priority,
                'keterangan' => $request->keterangan,
                'remarks' => $request->remarks,
                'payment_remarks' => $request->payment_remarks,
                'ppn_percentage' => $ppnPercentage,
                'pph23_amount' => $pph23Amount,
                'discount_percentage' => $discountPercentage,
                'discount_amount' => $discountAmount,
                'calculated_subtotal' => $subtotal,
                'calculated_discount_total' => $totalDiscount,
                'calculated_subtotal_after_discount' => $subtotalAfterDiscount,
                'calculated_ppn_amount' => $ppnAmount,
                'calculated_grand_total' => $grandTotal,
                'updated_by' => Auth::id(),
            ]);

            // Delete existing details
            $purchaseOrder->details()->delete();

            // Create new PO details
            foreach ($request->details as $detail) {
                $sparepart = Sparepart::with(['satuan'])->findOrFail($detail['sparepart_id']);
                $merek = \App\Models\MasterMerek::findOrFail($detail['merek_id']);
                $satuan = \App\Models\MasterSatuan::findOrFail($detail['satuan_id']);
                
                PurchaseOrderDetail::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'sparepart_id' => $detail['sparepart_id'],
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'nama_merek' => $merek->nama_merek,
                    'nama_satuan' => $satuan->nama_satuan,
                    'qty_requested' => $detail['qty_requested'],
                    'qty_ordered' => $detail['qty_ordered'],
                    'unit_price' => $detail['unit_price'],
                    'keterangan' => $detail['keterangan'] ?? null,
                    'created_by' => Auth::id(),
                ]);
            }

            // Sync Order Lists
            $purchaseOrder->orderLists()->sync($request->order_list_ids ?? []);

            // Calculate total amount
            $purchaseOrder->calculateTotalAmount();

            DB::commit();

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order updated');

            return redirect()->route('purchase-order.show', $purchaseOrder)
                ->with('success', 'Purchase Order berhasil diperbarui.');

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
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        // Check if PO can be deleted
        if (!in_array($purchaseOrder->status, [PurchaseOrder::STATUS_DRAFT, PurchaseOrder::STATUS_REJECTED])) {
            return redirect()->route('purchase-order.show', $purchaseOrder)
                ->with('error', 'Purchase Order tidak dapat dihapus dalam status ini.');
        }

        try {
            $purchaseOrder->update(['deleted_by' => Auth::id()]);
            $purchaseOrder->delete();

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order deleted');

            return redirect()->route('purchase-order.index')
                ->with('success', 'Purchase Order berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Acknowledge PO
     */
    public function acknowledge(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeAcknowledged()) {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat diakui dalam status ini.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_ACKNOWLEDGED,
                'acknowledged_by' => Auth::id(),
                'acknowledged_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            Log::info('PO ACKNOWLEDGE: Status berhasil diupdate', [
                'po_id' => $purchaseOrder->id,
                'status_sesudah' => $purchaseOrder->status,
                'user_id' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order acknowledged');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil diakui.');

        } catch (\Exception $e) {
            Log::error('PO ACKNOWLEDGE: Error saat acknowledge', [
                'po_id' => $purchaseOrder->id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
            ]);
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Submit PO for approval
     */
    public function submit(PurchaseOrder $purchaseOrder)
    {
        Log::info('PO SUBMIT: Mulai submit', [
            'po_id' => $purchaseOrder->id,
            'status_sebelum' => $purchaseOrder->status,
            'user_id' => Auth::id(),
        ]);
        if (!$purchaseOrder->canBeSubmitted()) {
            Log::warning('PO SUBMIT: Tidak bisa submit', [
                'po_id' => $purchaseOrder->id,
                'status' => $purchaseOrder->status,
                'user_id' => Auth::id(),
            ]);
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat disubmit dalam status ini.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_SUBMITTED,
                'updated_by' => Auth::id(),
            ]);

            Log::info('PO SUBMIT: Status berhasil diupdate', [
                'po_id' => $purchaseOrder->id,
                'status_sesudah' => $purchaseOrder->status,
                'user_id' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order submitted for approval');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil disubmit untuk approval.');

        } catch (\Exception $e) {
            Log::error('PO SUBMIT: Error saat submit', [
                'po_id' => $purchaseOrder->id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
            ]);
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Approve PO
     */
    public function approve(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeApproved()) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Purchase Order tidak dapat diapprove dalam status ini.']);
            }
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat diapprove dalam status ini.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_APPROVED,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order approved');

            if (request()->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Purchase Order berhasil diapprove.']);
            }

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil diapprove.');

        } catch (\Exception $e) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
            }
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reject PO
     */
    public function reject(Request $request, PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeRejected()) {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat direject dalam status ini.');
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
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_REJECTED,
                'rejection_reason' => $request->rejection_reason,
                'rejected_by' => Auth::id(),
                'rejected_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order rejected');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil direject.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Process PO
     */
    public function process(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeProcessed()) {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat diproses dalam status ini.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_PROCESSED,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order processed');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil diproses.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Close PO
     */
    public function close(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeClosed()) {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat ditutup dalam status ini.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_CLOSED,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order closed');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil ditutup.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Cancel PO
     */
    public function cancel(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeCancelled()) {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat dibatalkan dalam status ini.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_CANCELLED,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order cancelled');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil dibatalkan.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get sparepart info for AJAX
     */
    public function getSparepartInfo($id)
    {
        $sparepart = Sparepart::with(['satuan'])->findOrFail($id);
        
        return response()->json([
            'nomor_part' => $sparepart->nomor_part,
            'nama_part' => $sparepart->nama_part,
            'nama_merek' => '-',
            'satuan' => $sparepart->satuan->nama_satuan ?? '',
        ]);
    }

    /**
     * Get sparepart data for AJAX search
     */
    public function getSparepartData(Request $request)
    {
        $currentUser = Auth::user();
        $search = $request->get('search', '');

        $query = Sparepart::with(['jenisBarang']);

        // Filter by user location
        if ($currentUser->id_lokasi) {
            $query->where('lokasi_id', $currentUser->id_lokasi);
        }

        // Apply search
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nomor_part', 'like', "%{$search}%")
                  ->orWhere('nama_part', 'like', "%{$search}%");
            });
        }

        $spareparts = $query->limit(20)->get();

        // Convert to array and add current stock data
        $result = [];
        foreach ($spareparts as $sparepart) {
            $stock = Inventory::getCurrentStock($sparepart->id, $currentUser->id_lokasi);
            $sparepartArray = $sparepart->toArray();
            $sparepartArray['current_stock'] = $stock;
            $sparepartArray['nama_merek'] = '-'; // Since merek field has been removed
            $sparepartArray['satuan_id'] = $sparepart->satuan_id ?? null;
            $result[] = $sparepartArray;
        }

        return response()->json($result);
    }

    /**
     * Get Order List items for a specific Order List
     */
    public function getOrderListItems($id)
    {
        $orderList = OrderList::with(['details.sparepart'])->findOrFail($id);
        
        $items = $orderList->details->map(function($detail) {
            return [
                'sparepart_id' => $detail->sparepart_id,
                'nomor_part' => $detail->nomor_part,
                'nama_part' => $detail->nama_part,
                'nama_merek' => $detail->nama_merek,
                'merek_id' => $detail->merek_id,
                'satuan_id' => $detail->satuan_id,
                'nama_satuan' => $detail->nama_satuan,
                'qty_requested' => $detail->jumlah_permintaan,
                'qty_ordered' => $detail->jumlah_permintaan, // Default to requested qty
                'unit_price' => 0, // Default to 0, user can fill later
                'keterangan' => $detail->keterangan,
            ];
        });
        
        return response()->json($items);
    }

    /**
     * Search Order Lists for dropdown/autocomplete
     */
    public function searchOrderLists(Request $request)
    {
        $query = OrderList::with(['details'])
            ->where('status', OrderList::STATUS_DRAFT)
            ->where('lokasi_id', Auth::user()->id_lokasi)
            ->orderBy('created_at', 'desc');

        // Search by nomor_ol, unit_name, or category
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nomor_ol', 'like', '%' . $search . '%')
                  ->orWhere('unit_name', 'like', '%' . $search . '%')
                  ->orWhere('category', 'like', '%' . $search . '%');
            });
        }

        // Filter by category if provided
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Limit results for performance
        $orderLists = $query->limit(50)->get();

        $formattedOrderLists = $orderLists->map(function($ol) {
            $categoryClass = $ol->category === 'urgent' ? 'bg-danger' : 'bg-info';
            $categoryText = $ol->category === 'urgent' ? 'Urgent' : 'Normal';
            
            return [
                'id' => $ol->id,
                'nomor_ol' => $ol->nomor_ol,
                'unit_name' => $ol->unit_name,
                'category' => $ol->category,
                'category_class' => $categoryClass,
                'category_text' => $categoryText,
                'tanggal_ol' => $ol->tanggal_ol->format('d/m/Y'),
                'item_count' => $ol->details->count(),
                'display_text' => $ol->nomor_ol . ' - ' . $ol->unit_name . ' (' . $categoryText . ') - ' . $ol->details->count() . ' items'
            ];
        });

        return response()->json($formattedOrderLists);
    }

    /**
     * Print the specified Purchase Order as PDF
     */
    public function print($id)
    {
        $purchaseOrder = PurchaseOrder::with(['details.sparepart', 'supplier', 'creator', 'approver', 'acknowledger', 'lokasi'])->findOrFail($id);
        
        // Load user data for signatures
        $requestedByUser = null;
        $acknowledgedByUser = null;
        $approvedByUser = null;
        
        if ($purchaseOrder->created_by) {
            $requestedByUser = \App\Models\User::find($purchaseOrder->created_by);
        }
        if ($purchaseOrder->acknowledged_by) {
            $acknowledgedByUser = \App\Models\User::find($purchaseOrder->acknowledged_by);
        }
        if ($purchaseOrder->approved_by) {
            $approvedByUser = \App\Models\User::find($purchaseOrder->approved_by);
        }
        
        $nomor = preg_replace('/[\/\\\\]/', '-', $purchaseOrder->nomor_po ?? $purchaseOrder->id);
        $filename = 'purchase-order-' . $nomor . '.pdf';
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('purchase-order.print', compact('purchaseOrder', 'requestedByUser', 'acknowledgedByUser', 'approvedByUser'));
        return $pdf->download($filename);
    }

    /**
     * Print the specified Purchase Order for browser
     */
    public function printBrowser($id)
    {
        $purchaseOrder = PurchaseOrder::with(['details.sparepart', 'supplier', 'creator', 'approver', 'acknowledger', 'lokasi'])->findOrFail($id);
        
        return view('purchase-order.print-browser', compact('purchaseOrder'));
    }
} 