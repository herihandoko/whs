<?php

namespace App\Http\Controllers;

use App\Models\OrderList;
use App\Models\OrderListDetail;
use App\Models\OrderListPo;
use App\Models\PermohonanBarang;
use App\Models\Sparepart;
use App\Models\MasterUnit;
use App\Models\MasterSatuan;
use App\Models\User;
use App\Notifications\OrderListNotification;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderListController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_order_list')->only(['index', 'show', 'dashboard']);
        $this->middleware('permission:create_order_list')->only(['create', 'store']);
        $this->middleware('permission:edit_order_list')->only(['edit', 'update']);
        $this->middleware('permission:delete_order_list')->only(['destroy']);
    }

    /**
     * Display dashboard with analytics and statistics.
     */
    public function dashboard()
    {
        $currentUser = Auth::user();
        $userLocationId = $currentUser->id_lokasi;
        
        // Get current date and date ranges
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfWeek = $now->copy()->startOfWeek();
        $thirtyDaysAgo = $now->copy()->subDays(30);
        
        // Base query - if user is HO, show all OL, otherwise filter by location
        $baseQuery = OrderList::query();
        if (!$currentUser->roles->where('name', 'ho')->count()) {
            $baseQuery->byLokasi();
        }
        
        // Overall Statistics
        $totalOrderLists = $baseQuery->count();
        
        // For total items, use the same logic as base query
        $totalItemsQuery = OrderListDetail::whereHas('orderList', function($q) use ($currentUser) {
            if (!$currentUser->roles->where('name', 'ho')->count()) {
                $q->where('lokasi_id', $currentUser->id_lokasi);
            }
        });
        $totalItems = $totalItemsQuery->sum('jumlah_permintaan');
        
        // For now, we'll set total value to 0 since we don't have reliable price data
        // This can be enhanced later when price data is available
        $totalValue = 0;
        
        // Status Distribution - use same logic as base query
        $statusQuery = DB::table('order_list');
        if (!$currentUser->roles->where('name', 'ho')->count()) {
            $statusQuery->where('lokasi_id', $currentUser->id_lokasi);
        }
        $statusDistribution = $statusQuery
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        
        // Category Distribution - use same logic as base query
        $categoryQuery = DB::table('order_list');
        if (!$currentUser->roles->where('name', 'ho')->count()) {
            $categoryQuery->where('lokasi_id', $currentUser->id_lokasi);
        }
        $categoryDistribution = $categoryQuery
            ->select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();
        
        // Monthly Trend (Last 12 months) - Using raw query to avoid GROUP BY issues
        $monthlyTrendQuery = DB::table('order_list');
        if (!$currentUser->roles->where('name', 'ho')->count()) {
            $monthlyTrendQuery->where('lokasi_id', $currentUser->id_lokasi);
        }
        $monthlyTrend = $monthlyTrendQuery
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('count(*) as count')
            )
            ->where('created_at', '>=', $now->copy()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();
        
        // Recent Activity (Last 30 days)
        $recentActivity = $baseQuery
            ->with(['creator', 'details'])
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Expiring Soon (Next 7 days)
        $expiringSoon = $baseQuery
            ->with(['creator', 'details'])
            ->where('masa_aktif', '>=', $now)
            ->where('masa_aktif', '<=', $now->copy()->addDays(7))
            ->whereNotIn('status', [OrderList::STATUS_CLOSED, OrderList::STATUS_CANCELLED])
            ->orderBy('masa_aktif')
            ->limit(5)
            ->get();
        
        // Top Units by Order Lists
        $topUnitsQuery = DB::table('order_list');
        if (!$currentUser->roles->where('name', 'ho')->count()) {
            $topUnitsQuery->where('lokasi_id', $currentUser->id_lokasi);
        }
        $topUnits = $topUnitsQuery
            ->select('unit_name', DB::raw('count(*) as count'))
            ->groupBy('unit_name')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();
        
        // Top Spareparts by Quantity
        $topSparepartsQuery = DB::table('order_list_detail')
            ->join('order_list', 'order_list_detail.order_list_id', '=', 'order_list.id');
        if (!$currentUser->roles->where('name', 'ho')->count()) {
            $topSparepartsQuery->where('order_list.lokasi_id', $currentUser->id_lokasi);
        }
        $topSpareparts = $topSparepartsQuery
            ->select('order_list_detail.sparepart_id', DB::raw('sum(order_list_detail.jumlah_permintaan) as total_qty'))
            ->groupBy('order_list_detail.sparepart_id')
            ->orderBy('total_qty', 'desc')
            ->limit(10)
            ->get();
        
        // Performance Metrics
        $thisMonthOrderLists = $baseQuery->where('created_at', '>=', $startOfMonth)->count();
        $lastMonthOrderLists = $baseQuery->where('created_at', '>=', $startOfMonth->copy()->subMonth())
            ->where('created_at', '<', $startOfMonth)->count();
        
        $thisWeekOrderLists = $baseQuery->where('created_at', '>=', $startOfWeek)->count();
        $lastWeekOrderLists = $baseQuery->where('created_at', '>=', $startOfWeek->copy()->subWeek())
            ->where('created_at', '<', $startOfWeek)->count();
        
        // Calculate percentage changes
        $monthlyGrowth = $lastMonthOrderLists > 0 ? 
            (($thisMonthOrderLists - $lastMonthOrderLists) / $lastMonthOrderLists) * 100 : 0;
        $weeklyGrowth = $lastWeekOrderLists > 0 ? 
            (($thisWeekOrderLists - $lastWeekOrderLists) / $lastWeekOrderLists) * 100 : 0;
        
        // Process data for charts
        $chartData = [
            'status' => [
                'labels' => array_map(function($status) {
                    return ucfirst(str_replace('_', ' ', $status));
                }, array_keys($statusDistribution)),
                'data' => array_values($statusDistribution),
                'colors' => ['#28a745', '#ffc107', '#17a2b8', '#6c757d', '#dc3545']
            ],
            'category' => [
                'labels' => array_map(function($category) {
                    return ucfirst($category);
                }, array_keys($categoryDistribution)),
                'data' => array_values($categoryDistribution),
                'colors' => ['#007bff', '#dc3545']
            ],
            'monthly' => [
                'labels' => $monthlyTrend->map(function($item) {
                    return Carbon::createFromDate($item->year, $item->month, 1)->format('M Y');
                })->toArray(),
                'data' => $monthlyTrend->pluck('count')->toArray()
            ]
        ];
        
        return view('order-list.dashboard', compact(
            'totalOrderLists',
            'totalItems',
            'totalValue',
            'statusDistribution',
            'categoryDistribution',
            'monthlyTrend',
            'recentActivity',
            'expiringSoon',
            'topUnits',
            'topSpareparts',
            'thisMonthOrderLists',
            'thisWeekOrderLists',
            'monthlyGrowth',
            'weeklyGrowth',
            'chartData'
        ));
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $currentUser = Auth::user();
        
        $query = OrderList::with(['creator', 'details', 'lokasi'])
            ->withCount('details');
            
        // If user is not HO (head office), filter by their location
        if (!$currentUser->roles->where('name', 'ho')->count()) {
            $query->byLokasi(); // Filter by current user's location
        }

        // Apply filters
        if ($request->filled('nomor_ol')) {
            $query->where('nomor_ol', 'like', '%' . $request->nomor_ol . '%');
        }

        if ($request->filled('unit_code')) {
            $query->where('unit_code', 'like', '%' . $request->unit_code . '%');
        }

        if ($request->filled('unit_name')) {
            $query->where('unit_name', 'like', '%' . $request->unit_name . '%');
        }

        if ($request->filled('serial_number')) {
            $query->where('serial_number', 'like', '%' . $request->serial_number . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal_ol')) {
            $query->whereDate('tanggal_ol', $request->tanggal_ol);
        }

        if ($request->filled('created_at')) {
            $query->whereDate('created_at', $request->created_at);
        }

        if ($request->filled('nomor_sparepart')) {
            $query->whereHas('details', function($q) use ($request) {
                $q->where('nomor_part', 'like', '%' . $request->nomor_sparepart . '%');
            });
        }

        $orderLists = $query->orderBy('created_at', 'desc')->paginate(25);

        // Get units for filter autocomplete
        $units = MasterUnit::all();

        // Get spareparts for filter autocomplete
        $spareparts = Sparepart::all();
            
        return view('order-list.index', compact('orderLists', 'units', 'spareparts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $spareparts = Sparepart::all(); // Now all spareparts are global
        $units = MasterUnit::all();
        $users = User::all();
        $currentDate = Carbon::now()->format('d F Y');
        $olNumber = OrderList::generateOLNumber();
        $satuan = MasterSatuan::orderBy('nama_satuan')->get();

        // Get masa aktif from config (default 30 hari)
        $masaAktifDays = config('app.order_list_masa_aktif_days', 30);
        $masaAktif = Carbon::now()->addDays($masaAktifDays)->format('Y-m-d');

        // Ambil WO yang belum pernah dipakai di OL lain
        $usedWOIds = DB::table('order_list_work_order')->pluck('permohonan_barang_id')->toArray();
        $workOrders = PermohonanBarang::where('status', PermohonanBarang::STATUS_APPROVED)
            ->whereNotIn('id', $usedWOIds)
            ->get();

        return view('order-list.create', compact('spareparts', 'units', 'users', 'currentDate', 'olNumber', 'satuan', 'workOrders', 'masaAktif'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'unit_code' => 'required|string|max:50',
            'unit_name' => 'required|string|max:100',
            'serial_number' => 'required|string|max:100',
            'category' => 'required|in:urgent,normal',
            'tanggal_ol' => 'required|date',
            'masa_aktif' => 'required|date|after:tanggal_ol',
            'keterangan' => 'nullable|string',
            'work_order_ids' => 'nullable|array',
            'work_order_ids.*' => 'exists:permohonan_barang,id',
            'details' => 'required|array|min:1',
            'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
            'details.*.satuan_id' => 'required|exists:master_satuan,id',
            'details.*.jumlah_permintaan' => 'required|integer|min:1',
            'details.*.keterangan' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            // Create main order list
            $orderList = OrderList::create([
                'nomor_ol' => OrderList::generateOLNumber(),
                'unit_code' => $request->unit_code,
                'unit_name' => $request->unit_name,
                'serial_number' => $request->serial_number,
                'category' => $request->category,
                'status' => OrderList::STATUS_DRAFT,
                'tanggal_ol' => $request->tanggal_ol,
                'masa_aktif' => $request->masa_aktif,
                'keterangan' => $request->keterangan,
                'lokasi_id' => Auth::user()->id_lokasi, // Set current user's location
                'created_by' => Auth::id()
            ]);

            // Create details
            foreach ($request->details as $index => $detail) {
                $sparepart = Sparepart::find($detail['sparepart_id']);
                
                OrderListDetail::create([
                    'order_list_id' => $orderList->id,
                    'sparepart_id' => $detail['sparepart_id'],
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'nama_merek' => '-',
                    'satuan_id' => $detail['satuan_id'] ?? null,
                    'jumlah_permintaan' => $detail['jumlah_permintaan'],
                    'qty_po' => 0,
                    'keterangan' => $detail['keterangan'] ?? null,
                    'created_by' => Auth::id()
                ]);
            }

            // Attach work orders if provided
            if ($request->filled('work_order_ids')) {
                $orderList->workOrders()->attach($request->work_order_ids);
            }

            DB::commit();
            return redirect()->route('order-list.index')->with('success', 'Order List berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $orderList = OrderList::with([
            'details.sparepart', 
            'workOrders.details', 
            'creator', 
            'updater'
        ])->findOrFail($id);
        
        // Load PO items separately to avoid relationship issues
        $poItems = OrderListPo::with('orderListDetail')
            ->where('order_list_id', $orderList->id)
            ->get();
        
        return view('order-list.show', compact('orderList', 'poItems'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $orderList = OrderList::with(['details.sparepart', 'workOrders'])->findOrFail($id);
        
        if (!in_array($orderList->status, [OrderList::STATUS_DRAFT, OrderList::STATUS_PROCESSED_TO_PO])) {
            return redirect()->route('order-list.show', $id)->with('error', 'Order List yang sudah diproses tidak dapat diedit!');
        }

        $spareparts = Sparepart::all(); // Now all spareparts are global
        $units = MasterUnit::all();
        $users = User::all();
        $satuan = MasterSatuan::orderBy('nama_satuan')->get();

        // Ambil WO yang belum pernah dipakai di OL lain, atau sudah terhubung ke OL ini
        $usedWOIds = DB::table('order_list_work_order')
            ->where('order_list_id', '!=', $orderList->id)
            ->pluck('permohonan_barang_id')->toArray();
        $workOrders = PermohonanBarang::where('status', PermohonanBarang::STATUS_APPROVED)
            ->whereNotIn('id', $usedWOIds)
            ->get();

        $details = $orderList->details->map(function($d) {
            return [
                'sparepart_id' => $d->sparepart_id,
                'nomor_part' => $d->nomor_part,
                'nama_part' => $d->nama_part,
                'nama_merek' => $d->nama_merek,
                'satuan_id' => $d->satuan_id,
                'jumlah_permintaan' => $d->jumlah_permintaan,
                'keterangan' => $d->keterangan,
                'work_order_id' => $d->work_order_id ?? null,
            ];
        });

        return view('order-list.edit', compact('orderList', 'spareparts', 'units', 'users', 'workOrders', 'details', 'satuan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $orderList = OrderList::findOrFail($id);
        
        if (!in_array($orderList->status, [OrderList::STATUS_DRAFT, OrderList::STATUS_PROCESSED_TO_PO])) {
            return back()->with('error', 'Order List yang sudah diproses tidak dapat diedit!');
        }

        $request->validate([
            'unit_code' => 'required|string|max:50',
            'unit_name' => 'required|string|max:100',
            'serial_number' => 'required|string|max:100',
            'category' => 'required|in:urgent,normal',
            'tanggal_ol' => 'required|date',
            'masa_aktif' => 'required|date|after:tanggal_ol',
            'keterangan' => 'nullable|string',
            'work_order_ids' => 'nullable|array',
            'work_order_ids.*' => 'exists:permohonan_barang,id',
            'details' => 'required|array|min:1',
            'details.*.sparepart_id' => 'required|exists:master_sparepart,id',
            'details.*.satuan_id' => 'required|exists:master_satuan,id',
            'details.*.jumlah_permintaan' => 'required|integer|min:1',
            'details.*.keterangan' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            // Update main order list
            $orderList->update([
                'unit_code' => $request->unit_code,
                'unit_name' => $request->unit_name,
                'serial_number' => $request->serial_number,
                'category' => $request->category,
                'tanggal_ol' => $request->tanggal_ol,
                'masa_aktif' => $request->masa_aktif,
                'keterangan' => $request->keterangan,
                'updated_by' => Auth::id()
            ]);

            // Delete existing details
            $orderList->details()->delete();

            // Create new details
            foreach ($request->details as $index => $detail) {
                $sparepart = Sparepart::find($detail['sparepart_id']);
                
                OrderListDetail::create([
                    'order_list_id' => $orderList->id,
                    'sparepart_id' => $detail['sparepart_id'],
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'nama_merek' => '-',
                    'satuan_id' => $detail['satuan_id'] ?? null,
                    'jumlah_permintaan' => $detail['jumlah_permintaan'],
                    'qty_po' => 0,
                    'keterangan' => $detail['keterangan'] ?? null,
                    'created_by' => Auth::id()
                ]);
            }

            // Sync work orders
            $orderList->workOrders()->sync($request->work_order_ids ?? []);

            DB::commit();
            return redirect()->route('order-list.index')->with('success', 'Order List berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $orderList = OrderList::findOrFail($id);
        
        if (!in_array($orderList->status, [OrderList::STATUS_DRAFT, OrderList::STATUS_PROCESSED_TO_PO])) {
            return back()->with('error', 'Order List yang sudah diproses tidak dapat dihapus!');
        }

        DB::beginTransaction();
        try {
            $orderList->deleted_by = Auth::id();
            $orderList->save();
            $orderList->delete();

            DB::commit();
            return redirect()->route('order-list.index')->with('success', 'Order List berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Cancel Order List
     */
    public function cancel(Request $request, string $id)
    {
        $orderList = OrderList::findOrFail($id);
        
        if (!$orderList->canBeCancelled()) {
            return back()->with('error', 'Order List tidak dapat dibatalkan!');
        }

        $request->validate([
            'cancelled_reason' => 'required|string|max:500'
        ]);

        $orderList->update([
            'status' => OrderList::STATUS_CANCELLED,
            'cancelled_reason' => $request->cancelled_reason,
            'updated_by' => Auth::id()
        ]);

        return redirect()->route('order-list.show', $id)->with('success', 'Order List berhasil dibatalkan!');
    }

    /**
     * Submit Order List to HO
     */
    public function submit(string $id)
    {
        $orderList = OrderList::findOrFail($id);
        
        if (!$orderList->canBeSubmitted()) {
            return back()->with('error', 'Order List tidak dapat di-submit!');
        }

        // Check stock availability in HO
        $inventoryService = app(InventoryService::class);
        $stockAvailable = $inventoryService->checkOrderListStockInHO($orderList);
        
        if ($orderList->submit()) {
            activity()
                ->performedOn($orderList)
                ->log('Order List submitted to HO');
            
            $message = 'Order List berhasil di-submit ke HO.';
            if ($stockAvailable) {
                $message .= ' Stok tersedia di HO - dapat langsung diproses menjadi DO.';
            } else {
                $message .= ' Stok tidak tersedia di HO - akan diproses menjadi Inquiry & PO.';
            }
            
            return redirect()->route('order-list.index')
                ->with('success', $message);
        }
        
        return back()->with('error', 'Gagal submit Order List.');
    }

    /**
     * Close Order List
     */
    public function close(string $id)
    {
        $orderList = OrderList::findOrFail($id);
        
        if (!$orderList->canBeClosed()) {
            return back()->with('error', 'Order List tidak dapat ditutup!');
        }

        $orderList->update([
            'status' => OrderList::STATUS_CLOSED,
            'updated_by' => Auth::id()
        ]);

        return redirect()->route('order-list.show', $id)->with('success', 'Order List berhasil ditutup!');
    }

    /**
     * Get work orders by unit code
     */
    public function getWorkOrdersByUnit(Request $request)
    {
        $unitCode = $request->unit_code;
        
        // If requesting items from specific work orders
        if ($request->get_items && $request->wo_ids) {
            $woIds = explode(',', $request->wo_ids);
            
            // Get items from selected work orders
            $items = [];
            foreach ($woIds as $woId) {
                $workOrder = PermohonanBarang::with(['details.satuan'])->find($woId);
                if ($workOrder && $workOrder->status === PermohonanBarang::STATUS_APPROVED) {
                    foreach ($workOrder->details as $detail) {
                        $items[] = [
                            'sparepart_id' => $detail->sparepart_id,
                            'nomor_part' => $detail->nomor_part,
                            'nama_part' => $detail->nama_part,
                            'satuan_id' => $detail->satuan_id,
                            'nama_satuan' => $detail->satuan ? $detail->satuan->nama_satuan : null,
                            'jumlah_permintaan' => $detail->jumlah_permintaan,
                            'keterangan' => $detail->keterangan,
                            'work_order_id' => $workOrder->id,
                            'work_order_number' => $workOrder->nomor_permohonan
                        ];
                    }
                }
            }
            
            return response()->json([
                'items' => $items,
                'message' => count($items) . ' items found from selected Work Orders'
            ]);
        }
        
        // Filter WO yang sudah pernah dipakai di OL lain
        // $usedWOIds = DB::table('order_list_work_order')->pluck('permohonan_barang_id')->toArray();
        $workOrders = PermohonanBarang::where('status', PermohonanBarang::STATUS_APPROVED)
            ->where('unit_code', $unitCode)
            // ->whereNotIn('id', $usedWOIds)
            ->select('id', 'nomor_permohonan', 'keperluan', 'priority', 'tanggal_periode', 'status')
            ->with(['details'])
            ->get();
        
        return response()->json($workOrders);
    }

    /**
     * Get work order items for AJAX
     */
    public function getWorkOrderItems(Request $request)
    {
        $workOrderId = $request->work_order_id;
        
        $workOrder = PermohonanBarang::with(['details.satuan'])->find($workOrderId);
        
        if (!$workOrder || $workOrder->status !== PermohonanBarang::STATUS_APPROVED) {
            return response()->json([]);
        }
        
        $items = [];
        foreach ($workOrder->details as $detail) {
            $items[] = [
                'sparepart_id' => $detail->sparepart_id,
                'nomor_part' => $detail->nomor_part,
                'nama_part' => $detail->nama_part,
                'satuan_id' => $detail->satuan_id,
                'nama_satuan' => $detail->satuan ? $detail->satuan->nama_satuan : null,
                'jumlah_permintaan' => $detail->jumlah_permintaan,
                'keterangan' => $detail->keterangan,
                'work_order_id' => $workOrder->id
            ];
        }
        
        return response()->json($items);
    }

    /**
     * Search Work Orders for dropdown/autocomplete
     */
    public function searchWorkOrders(Request $request)
    {
        $unitCode = $request->unit_code;
        
        if (!$unitCode) {
            return response()->json([]);
        }
        
        // Filter WO yang sudah pernah dipakai di OL lain
        $usedWOIds = DB::table('order_list_work_order')->pluck('permohonan_barang_id')->toArray();
        $query = PermohonanBarang::where('status', PermohonanBarang::STATUS_APPROVED)
            ->where('unit_code', $unitCode)
            ->whereNotIn('id', $usedWOIds);
        
        // Search by nomor_permohonan, keperluan, or status
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nomor_permohonan', 'like', '%' . $search . '%')
                  ->orWhere('keperluan', 'like', '%' . $search . '%')
                  ->orWhere('status', 'like', '%' . $search . '%');
            });
        }
        
        // Filter by priority if provided
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        
        // Limit results for performance
        $workOrders = $query->limit(50)->get();
        
        $formattedWorkOrders = $workOrders->map(function($wo) {
            $priorityClass = $wo->priority === 'urgent' ? 'bg-danger' : 'bg-info';
            $priorityText = $wo->priority === 'urgent' ? 'Urgent' : 'Normal';
            
            return [
                'id' => $wo->id,
                'nomor_permohonan' => $wo->nomor_permohonan,
                'keperluan' => $wo->keperluan,
                'priority' => $wo->priority,
                'priority_class' => $priorityClass,
                'priority_text' => $priorityText,
                'tanggal_periode' => $wo->tanggal_periode ? $wo->tanggal_periode->format('d/m/Y') : '-',
                'item_count' => $wo->details->count(),
                'display_text' => $wo->nomor_permohonan . ' - ' . $wo->keperluan . ' (' . $priorityText . ') - ' . $wo->details->count() . ' items'
            ];
        });
        
        return response()->json($formattedWorkOrders);
    }

    /**
     * Get sparepart data for AJAX
     */
    public function getSparepartData(Request $request)
    {
        $query = Sparepart::query();
        
        // If search term is provided, filter by it
        if ($request->filled('search') && $request->search !== '') {
            $query->where(function($q) use ($request) {
                $q->where('nomor_part', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_part', 'like', '%' . $request->search . '%');
            });
        }
        
        $spareparts = $query->limit(20)->get();
        
        return response()->json($spareparts);
    }

    /**
     * Add PO information to OL item
     */
    public function addPoInfo(Request $request, string $id)
    {
        $request->validate([
            'order_list_detail_id' => 'required|exists:order_list_detail,id',
            'nomor_po' => 'required|string|max:50',
            'supplier_name' => 'required|string|max:100',
            'qty_po' => 'required|integer|min:1'
        ]);

        $orderList = OrderList::findOrFail($id);
        $detail = OrderListDetail::findOrFail($request->order_list_detail_id);

        // Check if qty_po doesn't exceed remaining quantity
        $remainingQty = $detail->jumlah_permintaan - $detail->qty_po;
        if ($request->qty_po > $remainingQty) {
            return back()->with('error', 'Quantity PO melebihi sisa permintaan!');
        }

        DB::beginTransaction();
        try {
            // Add PO information
            OrderListPo::create([
                'order_list_id' => $orderList->id,
                'order_list_detail_id' => $detail->id,
                'nomor_po' => $request->nomor_po,
                'supplier_name' => $request->supplier_name,
                'qty_po' => $request->qty_po
            ]);

            // Update qty_po in detail
            $detail->update([
                'qty_po' => $detail->qty_po + $request->qty_po
            ]);

            // Update OL status based on all items
            $this->updateOLStatus($orderList);

            DB::commit();
            return back()->with('success', 'Informasi PO berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Update OL status based on all items
     */
    private function updateOLStatus($orderList)
    {
        $allItems = $orderList->details;
        $totalItems = $allItems->count();
        $fullyProcessedItems = $allItems->where('qty_po', '>=', DB::raw('jumlah_permintaan'))->count();
        $partiallyProcessedItems = $allItems->where('qty_po', '>', 0)->where('qty_po', '<', DB::raw('jumlah_permintaan'))->count();

        if ($fullyProcessedItems == $totalItems) {
            $orderList->update(['status' => OrderList::STATUS_PROCESSED_TO_PO]);
        } elseif ($partiallyProcessedItems > 0 || $fullyProcessedItems > 0) {
            $orderList->update(['status' => OrderList::STATUS_OUTSTANDING_PO]);
        }
    }

    /**
     * Get order list items for AJAX
     */
    public function getItems(string $id)
    {
        $orderList = OrderList::with(['details.sparepart'])->findOrFail($id);
        
        $items = [];
        foreach ($orderList->details as $detail) {
            $items[] = [
                'sparepart_id' => $detail->sparepart_id,
                'nomor_part' => $detail->nomor_part,
                'nama_part' => $detail->nama_part,
                'nama_merek' => $detail->nama_merek,
                'qty_requested' => $detail->jumlah_permintaan,
                'qty_ordered' => $detail->jumlah_permintaan,
                'unit_price' => 0,
                'keterangan' => $detail->keterangan,
            ];
        }
        
        return response()->json($items);
    }

    /**
     * Print the specified Order List as PDF
     */
    public function print($id)
    {
        $orderList = \App\Models\OrderList::with(['details.sparepart', 'creator', 'updater', 'unit', 'lokasi', 'workOrders'])->findOrFail($id);
        
        // Load user data for signatures
        $requestedByUser = null;
        $acknowledgedByUser = null;
        $approvedByUser = null;
        
        if ($orderList->requested_by_user_id) {
            $requestedByUser = \App\Models\User::find($orderList->requested_by_user_id);
        }
        if ($orderList->acknowledged_by_user_id) {
            $acknowledgedByUser = \App\Models\User::find($orderList->acknowledged_by_user_id);
        }
        if ($orderList->approved_by_user_id) {
            $approvedByUser = \App\Models\User::find($orderList->approved_by_user_id);
        }
        
        $nomor = preg_replace('/[\/\\\\]/', '-', $orderList->nomor_ol ?? $orderList->id);
        $filename = 'order-list-' . $nomor . '.pdf';
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('order-list.print', compact('orderList', 'requestedByUser', 'acknowledgedByUser', 'approvedByUser'));
        return $pdf->download($filename);
    }

    /**
     * Print the specified Order List for browser
     */
    public function printBrowser($id)
    {
        $orderList = \App\Models\OrderList::with(['details.sparepart', 'creator', 'updater', 'unit', 'lokasi', 'workOrders'])->findOrFail($id);
        
        return view('order-list.print-browser', compact('orderList'));
    }
} 