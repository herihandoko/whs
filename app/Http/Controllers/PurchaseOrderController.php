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

class PurchaseOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:purchase-order-list', ['only' => ['index', 'show']]);
        $this->middleware('permission:purchase-order-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:purchase-order-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:purchase-order-delete', ['only' => ['destroy']]);
        $this->middleware('permission:purchase-order-approve', ['only' => ['approve', 'reject']]);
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
        $spareparts = Sparepart::with(['satuan'])->orderBy('nama_part')->get();
        $orderLists = OrderList::with(['details'])->where('status', 'processed_to_po')->orderBy('created_at', 'desc')->get();
        $priorities = PurchaseOrder::getPriorityLabels();
        $poNumber = PurchaseOrder::generatePONumber();

        return view('purchase-order.create', compact('suppliers', 'spareparts', 'orderLists', 'priorities', 'poNumber'));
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
            'order_list_ids' => 'nullable|array',
            'order_list_ids.*' => 'exists:order_list,id',
            'details' => 'required|array|min:1',
            'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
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
                'currency' => 'IDR',
                'lokasi_id' => Auth::user()->id_lokasi,
                'created_by' => Auth::id(),
            ]);

            // Create PO details
            foreach ($request->details as $detail) {
                $sparepart = Sparepart::with(['satuan'])->findOrFail($detail['sparepart_id']);
                
                PurchaseOrderDetail::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'sparepart_id' => $detail['sparepart_id'],
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'nama_merek' => '-',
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
        $spareparts = Sparepart::with(['satuan'])->orderBy('nama_part')->get();
        $orderLists = OrderList::with(['details'])->where('status', 'processed_to_po')->orderBy('created_at', 'desc')->get();
        $priorities = PurchaseOrder::getPriorityLabels();

        $purchaseOrder->load(['details', 'orderLists']);

        return view('purchase-order.edit', compact('purchaseOrder', 'suppliers', 'spareparts', 'orderLists', 'priorities'));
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
            'order_list_ids' => 'nullable|array',
            'order_list_ids.*' => 'exists:order_list,id',
            'details' => 'required|array|min:1',
            'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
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
                'updated_by' => Auth::id(),
            ]);

            // Delete existing details
            $purchaseOrder->details()->delete();

            // Create new PO details
            foreach ($request->details as $detail) {
                $sparepart = Sparepart::with(['satuan'])->findOrFail($detail['sparepart_id']);
                
                PurchaseOrderDetail::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'sparepart_id' => $detail['sparepart_id'],
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'nama_merek' => '-',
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
     * Submit PO for approval
     */
    public function submit(PurchaseOrder $purchaseOrder)
    {
        if (!$purchaseOrder->canBeSubmitted()) {
            return redirect()->back()
                ->with('error', 'Purchase Order tidak dapat disubmit dalam status ini.');
        }

        try {
            $purchaseOrder->update([
                'status' => PurchaseOrder::STATUS_PENDING_APPROVAL,
                'updated_by' => Auth::id(),
            ]);

            activity()
                ->performedOn($purchaseOrder)
                ->log('Purchase Order submitted for approval');

            return redirect()->back()
                ->with('success', 'Purchase Order berhasil disubmit untuk approval.');

        } catch (\Exception $e) {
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
            $sparepartArray['nama_merek'] = 'N/A'; // Since merek field has been removed
            $result[] = $sparepartArray;
        }

        return response()->json($result);
    }

    /**
     * Get Order List items for AJAX
     */
    public function getOrderListItems($id)
    {
        $orderList = OrderList::with(['details.sparepart.satuan'])->findOrFail($id);
        
        $items = [];
        foreach ($orderList->details as $detail) {
            $sparepart = $detail->sparepart;
            $items[] = [
                'sparepart_id' => $sparepart ? $sparepart->id : $detail->sparepart_id,
                'nomor_part' => $sparepart ? $sparepart->nomor_part : $detail->nomor_part,
                'nama_part' => $sparepart ? $sparepart->nama_part : $detail->nama_part,
                // Tidak ada field nama_merek
                'qty_requested' => $detail->jumlah_permintaan,
                'qty_ordered' => $detail->jumlah_permintaan,
                'unit_price' => 0,
                'keterangan' => $detail->keterangan,
            ];
        }
        
        return response()->json($items);
    }
} 