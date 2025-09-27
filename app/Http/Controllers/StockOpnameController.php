<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\Inventory;
use App\Models\MasterDataLokasi;
use App\Models\Sparepart;
use App\Services\LocationAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Spatie\Activitylog\Models\Activity;

class StockOpnameController extends Controller
{
    protected $locationService;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:super-admin|admin|manager|supervisor|site|ho|staff-request');
        $this->locationService = new LocationAccessService();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = StockOpname::with(['lokasi', 'creator', 'approver']);

        // If user is not HO or super-admin, filter by their location
        if (!$user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $query->where('lokasi_id', $user->id_lokasi);
        }

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nomor_opname', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%");
            });
        }

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Apply type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Apply date range filter
        if ($request->filled('date_from')) {
            $query->where('tanggal_opname', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('tanggal_opname', '<=', $request->date_to);
        }

        // Apply specific location filter (only for HO or super-admin users)
        if ($request->filled('lokasi_id_hidden') && $user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $query->where('lokasi_id', $request->lokasi_id_hidden);
        }

        $stockOpnames = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get locations for filter dropdown (all for HO or super-admin, only user's location for site)
        if ($user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $lokasi = MasterDataLokasi::orderBy('lokasi_nama')->get();
        } else {
            $lokasi = MasterDataLokasi::where('id', $user->id_lokasi)->get();
        }

        return view('stock-opname.index', compact('stockOpnames', 'lokasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();

        // Get locations (all for HO or super-admin, only user's location for site)
        if ($user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $lokasi = MasterDataLokasi::orderBy('lokasi_nama')->get();
        } else {
            $lokasi = MasterDataLokasi::where('id', $user->id_lokasi)->get();
        }

        // Get jenis barang for dropdown
        $jenisBarang = \App\Models\MasterJenisBarang::orderBy('nama_jenis')->get();

        return view('stock-opname.create', compact('lokasi', 'jenisBarang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tanggal_opname' => 'required|date',
            'type' => 'required|in:monthly,quarterly,yearly,special',
            'lokasi_id' => 'required|exists:master_data_lokasi,id',
            'jenis_barang_id' => 'nullable|exists:master_jenis_barang,id',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Generate nomor opname
            $nomorOpname = $this->generateOpnameNumber();

            // Create stock opname
            $stockOpname = StockOpname::create([
                'nomor_opname' => $nomorOpname,
                'title' => $request->title,
                'description' => $request->description,
                'tanggal_opname' => $request->tanggal_opname,
                'type' => $request->type,
                'lokasi_id' => $request->lokasi_id,
                'jenis_barang_id' => $request->jenis_barang_id,
                'notes' => $request->notes,
                'status' => StockOpname::STATUS_DRAFT,
                'created_by' => $user->id
            ]);

            DB::commit();

            return redirect()->route('stock-opname.show', $stockOpname->id)
                ->with('success', 'Stock Opname berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error creating stock opname: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membuat Stock Opname: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(StockOpname $stockOpname)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($stockOpname->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses ke lokasi ini.');
        }

        $stockOpname->load(['lokasi', 'creator', 'approver', 'details.sparepart', 'details.counter', 'details.verifier']);

        // Get available spareparts for adding new items
        $availableSpareparts = Sparepart::with(['jenisBarang', 'satuan'])
            ->whereHas('inventory', function($query) use ($stockOpname) {
                $query->where('lokasi_id', $stockOpname->lokasi_id);
            })
            ->whereNotIn('id', function($query) use ($stockOpname) {
                $query->select('sparepart_id')
                    ->from('stock_opname_details')
                    ->where('stock_opname_id', $stockOpname->id);
            });

        // Filter by jenis barang if specified
        if ($stockOpname->jenis_barang_id) {
            $availableSpareparts->where('jenis_barang_id', $stockOpname->jenis_barang_id);
        }

        $availableSpareparts = $availableSpareparts->orderBy('nomor_part')->get();

        return view('stock-opname.show', compact('stockOpname', 'availableSpareparts'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockOpname $stockOpname)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($stockOpname->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses ke lokasi ini.');
        }

        // Only allow editing if status is draft
        if ($stockOpname->status !== StockOpname::STATUS_DRAFT) {
            return redirect()->route('stock-opname.show', $stockOpname->id)
                ->with('error', 'Stock Opname tidak dapat diedit karena status bukan draft.');
        }

        // Get accessible locations
        $lokasi = $this->locationService->getAccessibleLocations();

        // Get jenis barang for dropdown
        $jenisBarang = \App\Models\MasterJenisBarang::orderBy('nama_jenis')->get();

        return view('stock-opname.edit', compact('stockOpname', 'lokasi', 'jenisBarang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockOpname $stockOpname)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($stockOpname->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses ke lokasi ini.');
        }

        // Only allow updating if status is draft
        if ($stockOpname->status !== StockOpname::STATUS_DRAFT) {
            return redirect()->route('stock-opname.show', $stockOpname->id)
                ->with('error', 'Stock Opname tidak dapat diupdate karena status bukan draft.');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tanggal_opname' => 'required|date',
            'type' => 'required|in:monthly,quarterly,yearly,special',
            'lokasi_id' => 'required|exists:master_data_lokasi,id',
            'jenis_barang_id' => 'nullable|exists:master_jenis_barang,id',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $stockOpname->update([
                'title' => $request->title,
                'description' => $request->description,
                'tanggal_opname' => $request->tanggal_opname,
                'type' => $request->type,
                'lokasi_id' => $request->lokasi_id,
                'jenis_barang_id' => $request->jenis_barang_id,
                'notes' => $request->notes
            ]);

            return redirect()->route('stock-opname.show', $stockOpname->id)
                ->with('success', 'Stock Opname berhasil diupdate!');

        } catch (\Exception $e) {
            Log::error('Error updating stock opname: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat mengupdate Stock Opname: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockOpname $stockOpname)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($stockOpname->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses ke lokasi ini.');
        }

        // Only allow deletion if status is draft
        if ($stockOpname->status !== StockOpname::STATUS_DRAFT) {
            return redirect()->route('stock-opname.show', $stockOpname->id)
                ->with('error', 'Stock Opname tidak dapat dihapus karena status bukan draft.');
        }

        try {
            $stockOpname->delete();
            return redirect()->route('stock-opname.index')
                ->with('success', 'Stock Opname berhasil dihapus!');

        } catch (\Exception $e) {
            Log::error('Error deleting stock opname: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus Stock Opname: ' . $e->getMessage());
        }
    }

    /**
     * Start the stock opname process.
     */
    public function start(StockOpname $stockOpname)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($stockOpname->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses ke lokasi ini.');
        }

        if (!$stockOpname->canBeStarted()) {
            return redirect()->back()
                ->with('error', 'Stock Opname tidak dapat dimulai.');
        }

        try {
            DB::beginTransaction();

            // Update status to in_progress
            $stockOpname->update([
                'status' => StockOpname::STATUS_IN_PROGRESS
            ]);

            // Get inventory items for this location, filtered by jenis barang if specified
            $inventoryQuery = Inventory::where('lokasi_id', $stockOpname->lokasi_id)
                ->with(['sparepart.satuan', 'sparepart.jenisBarang']);

            // Filter by jenis barang if specified
            if ($stockOpname->jenis_barang_id) {
                $inventoryQuery->whereHas('sparepart', function($query) use ($stockOpname) {
                    $query->where('jenis_barang_id', $stockOpname->jenis_barang_id);
                });
            }

            $inventoryItems = $inventoryQuery->get();

            // Create stock opname details
            foreach ($inventoryItems as $inventory) {
                StockOpnameDetail::create([
                    'stock_opname_id' => $stockOpname->id,
                    'sparepart_id' => $inventory->sparepart_id,
                    'inventory_id' => $inventory->id,
                    'system_quantity' => $inventory->quantity,
                    'physical_quantity' => 0,
                    'variance' => 0,
                    'adjusted_quantity' => $inventory->quantity,
                    // Prefer explicit inventory unit; fallback to sparepart.satuan name; default 'PCS'
                    'unit' => ($inventory->unit ?: ($inventory->sparepart->satuan->nama_satuan ?? 'PCS')),
                    'status' => StockOpnameDetail::STATUS_PENDING,
                    'notes' => null
                ]);
            }

            DB::commit();

            return redirect()->route('stock-opname.show', $stockOpname->id)
                ->with('success', 'Stock Opname berhasil dimulai!');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error starting stock opname: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat memulai Stock Opname: ' . $e->getMessage());
        }
    }

    /**
     * Complete the stock opname process.
     */
    public function complete(StockOpname $stockOpname)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($stockOpname->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses ke lokasi ini.');
        }

        if (!$stockOpname->canBeCompleted()) {
            return redirect()->back()
                ->with('error', 'Stock Opname tidak dapat diselesaikan.');
        }

        try {
            $stockOpname->update([
                'status' => StockOpname::STATUS_COMPLETED,
                'tanggal_selesai' => now()
            ]);

            return redirect()->route('stock-opname.show', $stockOpname->id)
                ->with('success', 'Stock Opname berhasil diselesaikan!');

        } catch (\Exception $e) {
            Log::error('Error completing stock opname: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyelesaikan Stock Opname: ' . $e->getMessage());
        }
    }

    /**
     * Cancel the stock opname process.
     */
    public function cancel(StockOpname $stockOpname)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($stockOpname->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses ke lokasi ini.');
        }

        if (!$stockOpname->canBeCancelled()) {
            return redirect()->back()
                ->with('error', 'Stock Opname tidak dapat dibatalkan.');
        }

        try {
            $stockOpname->update([
                'status' => StockOpname::STATUS_CANCELLED
            ]);

            return redirect()->route('stock-opname.show', $stockOpname->id)
                ->with('success', 'Stock Opname berhasil dibatalkan!');

        } catch (\Exception $e) {
            Log::error('Error cancelling stock opname: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat membatalkan Stock Opname: ' . $e->getMessage());
        }
    }

    /**
     * Approve the stock opname.
     */
    public function approve(StockOpname $stockOpname)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($stockOpname->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses ke lokasi ini.');
        }

        if (!$stockOpname->canBeApproved()) {
            return redirect()->back()
                ->with('error', 'Stock Opname tidak dapat diapprove.');
        }

        try {
            DB::beginTransaction();

            $stockOpname->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now()
            ]);

            // Apply adjustments to inventory
            $details = $stockOpname->details()->where('status', StockOpnameDetail::STATUS_VERIFIED)->get();

            foreach ($details as $detail) {
                if ($detail->variance != 0) {
                    // Update inventory quantity
                    $inventory = Inventory::find($detail->inventory_id);
                    if ($inventory) {
                        $inventory->update([
                            'quantity' => $detail->adjusted_quantity
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('stock-opname.show', $stockOpname->id)
                ->with('success', 'Stock Opname berhasil diapprove!');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error approving stock opname: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat approve Stock Opname: ' . $e->getMessage());
        }
    }

    /**
     * Update physical quantity for a detail.
     */
    public function updatePhysicalQuantity(Request $request, StockOpnameDetail $detail)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($detail->stockOpname->lokasi_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke lokasi ini.'
            ], 403);
        }

        // $validator = Validator::make($request->all(), [
        //     'physical_quantity' => 'required|numeric|min:0',
        //     'mark_as_counted' => 'boolean'
        // ]);

        // if ($validator->fails()) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Validasi gagal',
        //         'errors' => $validator->errors()
        //     ], 422);
        // }

        try {
            // If marking as counted, use current physical_quantity or system_quantity
            if ($request->boolean('mark_as_counted')) {
                $physicalQty = $request->physical_quantity ?? $detail->physical_quantity ?? $detail->system_quantity;
                $updateData = [
                    'status' => StockOpnameDetail::STATUS_COUNTED,
                    'counted_by' => Auth::id(),
                    'counted_at' => now(),
                    'physical_quantity' => $physicalQty,
                    'variance' => $physicalQty - $detail->system_quantity,
                    'adjusted_quantity' => $physicalQty
                ];
            } else {
                // Regular physical quantity update
                $physicalQty = $request->physical_quantity ?? 0;
                $variance = $physicalQty - $detail->system_quantity;

                $updateData = [
                    'physical_quantity' => $physicalQty,
                    'variance' => $variance,
                    'adjusted_quantity' => $physicalQty
                ];
            }

            $detail->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Physical quantity berhasil diupdate!'
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating physical quantity: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupdate physical quantity: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Apply adjustment to a detail.
     */
    public function applyAdjustment(Request $request, StockOpnameDetail $detail)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($detail->stockOpname->lokasi_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke lokasi ini.'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'adjusted_quantity' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $adjustedQty = $request->adjusted_quantity;
            $variance = $adjustedQty - $detail->system_quantity;

            $detail->update([
                'adjusted_quantity' => $adjustedQty,
                'variance' => $variance,
                'status' => StockOpnameDetail::STATUS_ADJUSTED,
                'notes' => $request->notes
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Adjustment berhasil diapply!'
            ]);

        } catch (\Exception $e) {
            Log::error('Error applying adjustment: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat apply adjustment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify a detail.
     */
    public function verifyDetail(Request $request, StockOpnameDetail $detail)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($detail->stockOpname->lokasi_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke lokasi ini.'
            ], 403);
        }

        try {
            $detail->update([
                'status' => StockOpnameDetail::STATUS_VERIFIED,
                'verified_by' => Auth::id(),
                'verified_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Detail berhasil diverifikasi!'
            ]);

        } catch (\Exception $e) {
            Log::error('Error verifying detail: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat verifikasi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Print stock opname (PDF).
     */
    public function print(StockOpname $stockOpname)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($stockOpname->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses ke lokasi ini.');
        }

        $stockOpname->load(['lokasi', 'creator', 'approver', 'details.sparepart', 'details.counter', 'details.verifier']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('stock-opname.print', compact('stockOpname'));

        return $pdf->stream('stock-opname-' . str_replace(['/', '\\'], '-', $stockOpname->nomor_opname) . '.pdf');
    }

    /**
     * Print browser version.
     */
    public function printBrowser(StockOpname $stockOpname)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($stockOpname->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses ke lokasi ini.');
        }

        $stockOpname->load(['lokasi', 'creator', 'approver', 'details.sparepart', 'details.counter', 'details.verifier']);

        return view('stock-opname.print-browser', compact('stockOpname'));
    }

    /**
     * Add new item to stock opname.
     */
    public function addItem(Request $request, StockOpname $stockOpname)
    {
        // Check if user has access to this stock opname's location
        if (!$this->locationService->hasAccessToLocation($stockOpname->lokasi_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke lokasi ini.'
            ], 403);
        }

        // Check if stock opname is in progress
        if ($stockOpname->status !== StockOpname::STATUS_IN_PROGRESS) {
            return response()->json([
                'success' => false,
                'message' => 'Item hanya dapat ditambahkan saat Stock Opname sedang berjalan.'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'sparepart_id' => 'required|exists:master_sparepart,id',
            'system_quantity' => 'required|numeric|min:0',
            'physical_quantity' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Check if item already exists in this stock opname
            $existingDetail = StockOpnameDetail::where('stock_opname_id', $stockOpname->id)
                ->where('sparepart_id', $request->sparepart_id)
                ->first();

            if ($existingDetail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Item ini sudah ada dalam Stock Opname.'
                ], 400);
            }

            // Create new stock opname detail
            $detail = StockOpnameDetail::create([
                'stock_opname_id' => $stockOpname->id,
                'sparepart_id' => $request->sparepart_id,
                'system_quantity' => $request->system_quantity,
                'physical_quantity' => $request->physical_quantity,
                'unit' => $request->unit,
                'notes' => $request->notes,
                'status' => StockOpnameDetail::STATUS_PENDING,
                'counted_by' => Auth::id(),
                'counted_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item berhasil ditambahkan!',
                'data' => $detail
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error adding item to stock opname: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menambahkan item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate opname number.
     */
    private function generateOpnameNumber()
    {
        $year = date('Y');
        $month = date('m');

        do {
            // Get the last opname number for this year and month
            $lastOpname = StockOpname::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->orderBy('id', 'desc')
                ->first();

            if ($lastOpname) {
                // Extract the sequence number from the beginning (first 4 digits)
                $lastNumber = (int) substr($lastOpname->nomor_opname, 0, 4);
                $sequence = $lastNumber + 1;
            } else {
                $sequence = 1;
            }

            $nomorOpname = sprintf('%04d/OPNAME/%s/%s', $sequence, $month, $year);

            // Check if this number already exists
            $exists = StockOpname::where('nomor_opname', $nomorOpname)->exists();

        } while ($exists);

        return $nomorOpname;
    }
}
