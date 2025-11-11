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
use App\Services\LocationAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class OrderListController extends Controller
{
    protected $locationService;

    public function __construct()
    {
        $this->middleware('permission:view_order_list')->only(['index', 'show', 'dashboard']);
        $this->middleware('permission:create_order_list')->only(['create', 'store']);
        $this->middleware('permission:edit_order_list')->only(['edit', 'update']);
        $this->middleware('permission:delete_order_list')->only(['destroy']);
        $this->locationService = new LocationAccessService();
    }

    /**
     * Display dashboard with analytics and statistics.
     */
    public function dashboard()
    {
        $currentUser = Auth::user();

        // Get current date and date ranges
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfWeek = $now->copy()->startOfWeek();
        $thirtyDaysAgo = $now->copy()->subDays(30);

        // Base query with location-based filtering
        $baseQuery = OrderList::query();
        $this->locationService->applyLocationFilter($baseQuery, 'lokasi_id');

        // Overall Statistics
        $totalOrderLists = $baseQuery->count();

        // For total items, use the same logic as base query
        $totalItemsQuery = OrderListDetail::whereHas('orderList', function ($q) {
            $this->locationService->applyLocationFilter($q, 'lokasi_id');
        });
        $totalItems = $totalItemsQuery->sum('jumlah_permintaan');

        // For now, we'll set total value to 0 since we don't have reliable price data
        // This can be enhanced later when price data is available
        $totalValue = 0;

        // Status Distribution - use same logic as base query
        $statusQuery = DB::table('order_list');
        $accessibleLocationIds = $this->locationService->getAccessibleLocationIds();
        if (!empty($accessibleLocationIds)) {
            $statusQuery->whereIn('lokasi_id', $accessibleLocationIds);
        } else {
            $statusQuery->whereRaw('1 = 0'); // No access
        }
        $statusDistribution = $statusQuery
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Category Distribution - use same logic as base query
        $categoryQuery = DB::table('order_list');
        if (!empty($accessibleLocationIds)) {
            $categoryQuery->whereIn('lokasi_id', $accessibleLocationIds);
        } else {
            $categoryQuery->whereRaw('1 = 0'); // No access
        }
        $categoryDistribution = $categoryQuery
            ->select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        // Monthly Trend (Last 12 months) - Using raw query to avoid GROUP BY issues
        $monthlyTrendQuery = DB::table('order_list');
        if (!empty($accessibleLocationIds)) {
            $monthlyTrendQuery->whereIn('lokasi_id', $accessibleLocationIds);
        } else {
            $monthlyTrendQuery->whereRaw('1 = 0'); // No access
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

        // Weekly Trend (Last 12 weeks)
        $weeklyTrendQuery = DB::table('order_list');
        if (!empty($accessibleLocationIds)) {
            $weeklyTrendQuery->whereIn('lokasi_id', $accessibleLocationIds);
        } else {
            $weeklyTrendQuery->whereRaw('1 = 0'); // No access
        }
        $weeklyTrend = $weeklyTrendQuery
            ->select(
                DB::raw('YEARWEEK(created_at) as yearweek'),
                DB::raw('count(*) as count')
            )
            ->where('created_at', '>=', $now->copy()->subWeeks(12))
            ->groupBy('yearweek')
            ->orderBy('yearweek', 'asc')
            ->get();

        // Recent Activity (Last 30 days) - Get actual Order List records
        $recentActivityQuery = OrderList::query();
        $this->locationService->applyLocationFilter($recentActivityQuery, 'lokasi_id');
        $recentActivity = $recentActivityQuery
            ->with(['creator', 'details'])
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Top Units (by number of OLs)
        $topUnitsQuery = DB::table('order_list');
        if (!empty($accessibleLocationIds)) {
            $topUnitsQuery->whereIn('lokasi_id', $accessibleLocationIds);
        } else {
            $topUnitsQuery->whereRaw('1 = 0'); // No access
        }
        $topUnits = $topUnitsQuery
            ->select('unit_name', DB::raw('count(*) as count'))
            ->groupBy('unit_name')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        // This Month Order Lists
        $thisMonthQuery = DB::table('order_list');
        if (!empty($accessibleLocationIds)) {
            $thisMonthQuery->whereIn('lokasi_id', $accessibleLocationIds);
        } else {
            $thisMonthQuery->whereRaw('1 = 0'); // No access
        }
        $thisMonthOrderLists = $thisMonthQuery
            ->where('created_at', '>=', $startOfMonth)
            ->count();

        // This Week Order Lists
        $thisWeekQuery = DB::table('order_list');
        if (!empty($accessibleLocationIds)) {
            $thisWeekQuery->whereIn('lokasi_id', $accessibleLocationIds);
        } else {
            $thisWeekQuery->whereRaw('1 = 0'); // No access
        }
        $thisWeekOrderLists = $thisWeekQuery
            ->where('created_at', '>=', $startOfWeek)
            ->count();

        // Monthly Growth (compare with last month)
        $lastMonthStart = $now->copy()->subMonth()->startOfMonth();
        $lastMonthEnd = $now->copy()->subMonth()->endOfMonth();

        $lastMonthQuery = DB::table('order_list');
        if (!empty($accessibleLocationIds)) {
            $lastMonthQuery->whereIn('lokasi_id', $accessibleLocationIds);
        } else {
            $lastMonthQuery->whereRaw('1 = 0'); // No access
        }
        $lastMonthOrderLists = $lastMonthQuery
            ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
            ->count();

        $monthlyGrowth = $lastMonthOrderLists > 0 ?
            (($thisMonthOrderLists - $lastMonthOrderLists) / $lastMonthOrderLists) * 100 : 0;

        // Weekly Growth (compare with last week)
        $lastWeekStart = $now->copy()->subWeek()->startOfWeek();
        $lastWeekEnd = $now->copy()->subWeek()->endOfWeek();

        $lastWeekQuery = DB::table('order_list');
        if (!empty($accessibleLocationIds)) {
            $lastWeekQuery->whereIn('lokasi_id', $accessibleLocationIds);
        } else {
            $lastWeekQuery->whereRaw('1 = 0'); // No access
        }
        $lastWeekOrderLists = $lastWeekQuery
            ->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])
            ->count();

        $weeklyGrowth = $lastWeekOrderLists > 0 ?
            (($thisWeekOrderLists - $lastWeekOrderLists) / $lastWeekOrderLists) * 100 : 0;

        // Expiring Soon (Order Lists that will expire in next 7 days)
        $expiringSoonQuery = OrderList::query();
        $this->locationService->applyLocationFilter($expiringSoonQuery, 'lokasi_id');
        $expiringSoon = $expiringSoonQuery
            ->where('status', '!=', 'closed')
            ->where('status', '!=', 'cancelled')
            ->where('masa_aktif', '>=', $now->format('Y-m-d'))
            ->where('masa_aktif', '<=', $now->copy()->addDays(7)->format('Y-m-d'))
            ->orderBy('masa_aktif', 'asc')
            ->get();

        return view('order-list.dashboard', compact(
            'totalOrderLists',
            'totalItems',
            'totalValue',
            'statusDistribution',
            'categoryDistribution',
            'monthlyTrend',
            'weeklyTrend',
            'recentActivity',
            'topUnits',
            'thisMonthOrderLists',
            'thisWeekOrderLists',
            'monthlyGrowth',
            'weeklyGrowth',
            'expiringSoon'
        ));
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        ini_set('memory_limit', '2048M');

        $currentUser = Auth::user();

        $query = OrderList::with(['creator', 'details', 'lokasi'])
            ->withCount('details');

        // If user is not HO or super-admin, filter by their location
        if (!$currentUser->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $query->where('lokasi_id', $currentUser->id_lokasi);
        } else {
            $query->whereIn('status', [OrderList::STATUS_SUBMITTED, OrderList::STATUS_REVISION, OrderList::STATUS_PROCESSED_TO_PO, OrderList::STATUS_PROCESSED_TO_DO, OrderList::STATUS_OUTSTANDING_PO, OrderList::STATUS_CLOSED, OrderList::STATUS_CANCELLED]);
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

        // Apply processing status filter
        if ($request->filled('processing_status')) {
            $processingStatus = $request->processing_status;

            // Since processing status is calculated dynamically, we need to filter after getting the data
            // We'll handle this in the view or use a different approach
            // For now, we'll store the filter in session and handle it in the view
            session(['processing_status_filter' => $processingStatus]);
        } else {
            session()->forget('processing_status_filter');
        }



        if ($request->filled('tanggal_ol')) {
            $query->whereDate('tanggal_ol', $request->tanggal_ol);
        }

        if ($request->filled('created_at')) {
            $query->whereDate('created_at', $request->created_at);
        }

        if ($request->filled('nomor_sparepart')) {
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('nomor_part', 'like', '%' . $request->nomor_sparepart . '%');
            });
        }

        // Apply PO filter
        if ($request->filled('nomor_po')) {
            $query->where(function ($q) use ($request) {
                // Check in purchaseOrders relationship
                $q->whereHas('purchaseOrders', function ($subQ) use ($request) {
                    $subQ->where('nomor_po', 'like', '%' . $request->nomor_po . '%');
                })
                    // Check in poItems relationship
                    ->orWhereHas('poItems', function ($subQ) use ($request) {
                        $subQ->where('nomor_po', 'like', '%' . $request->nomor_po . '%');
                    });
            });
        }

        // Apply jenis barang filter
        if ($request->filled('jenis_barang')) {
            $query->where('jenis_barang', $request->jenis_barang);
        }

        $orderLists = $query->orderBy('created_at', 'desc')->paginate(25);

        // Get units for filter autocomplete
        $units = MasterUnit::all();

        // Get POs for filter autocomplete - get unique PO numbers from both relationships
        $pos = collect();

        // Get POs from purchaseOrders relationship
        $purchaseOrderPos = DB::table('purchase_order_order_list')
            ->join('purchase_orders', 'purchase_order_order_list.purchase_order_id', '=', 'purchase_orders.id')
            ->select('purchase_orders.nomor_po', 'purchase_orders.supplier_name')
            ->distinct()
            ->get();

        // Get POs from poItems relationship
        $poItemPos = DB::table('order_list_po')
            ->select('nomor_po', 'supplier_name')
            ->distinct()
            ->get();

        // Combine and deduplicate
        $pos = $purchaseOrderPos->concat($poItemPos)
            ->unique('nomor_po')
            ->values();

        // Get actual status data from database
        $statusData = OrderList::select('status')
            ->distinct()
            ->whereNotNull('status')
            ->pluck('status')
            ->mapWithKeys(function ($status) {
                return [$status => OrderList::getStatusLabels()[$status] ?? ucfirst(str_replace('_', ' ', $status))];
            })
            ->toArray();

        // Get processing status data
        $processingStatusData = [
            'Not Processed' => 'Not Processed',
            'Partially Processed' => 'Partially Processed',
            'Processed' => 'Processed',
            'Processed to DO' => 'Processed to DO',
            'Partially Received' => 'Partially Received',
            'Completed' => 'Completed',
            'Expired' => 'Expired'
        ];


        // Get actual category data from database
        $categoryData = OrderList::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->pluck('category')
            ->mapWithKeys(function ($category) {
                return [$category => OrderList::getCategoryLabels()[$category] ?? ucfirst($category)];
            })
            ->toArray();

        // Get actual jenis barang data from database
        $jenisBarangData = OrderList::select('jenis_barang')
            ->distinct()
            ->whereNotNull('jenis_barang')
            ->pluck('jenis_barang')
            ->toArray();

        return view('order-list.index', compact('orderLists', 'units', 'pos', 'statusData', 'processingStatusData', 'categoryData', 'jenisBarangData'));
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
        // Debug: Log all request data
        \Log::info('Order List Store - Request received');
        \Log::info('Order List Store - All request data: ' . json_encode($request->all()));

        try {
            $request->validate([
                'nomor_ol' => 'required|string|max:50|unique:order_list,nomor_ol',
                'unit_code' => 'nullable|string|max:50',
                'unit_name' => 'nullable|string|max:100',
                'serial_number' => 'nullable|string|max:100',
                'category' => 'required|in:urgent,normal',
                'tanggal_ol' => 'required|date',
                'masa_aktif' => 'required|date|after:tanggal_ol',
                'keterangan' => 'nullable|string',
                'work_order_ids' => 'nullable|array',
                'work_order_ids.*' => 'exists:permohonan_barang,id',
                'details' => 'required|array|min:1',
                'details.*.satuan_id' => 'required|exists:master_satuan,id',
                'details.*.jumlah_permintaan' => 'required|integer|min:1',
                'details.*.keterangan' => 'nullable|string',
                'action_type' => 'nullable|in:draft,submit'
            ]);
            \Log::info('Order List Store - Validation passed');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Order List Store - Validation failed: ' . json_encode($e->errors()));
            throw $e;
        }

        DB::beginTransaction();
        try {
            // Debug action_type
            \Log::info('Order List Store - Action Type: ' . $request->input('action_type'));

            // Determine status based on action_type
            $status = $request->input('action_type') === 'submit' ?
                OrderList::STATUS_SUBMITTED :
                OrderList::STATUS_DRAFT;

            \Log::info('Order List Store - Determined Status: ' . $status);

            // Create main order list
            $orderList = OrderList::create([
                // 'nomor_ol' => OrderList::generateOLNumber(),
                'nomor_ol' => $request->nomor_ol,
                'unit_code' => $request->unit_code,
                'unit_name' => $request->unit_name,
                'serial_number' => $request->serial_number,
                'category' => $request->category,
                'jenis_barang' => $request->jenis_barang,
                'status' => $status,
                'tanggal_ol' => $request->tanggal_ol,
                'masa_aktif' => $request->masa_aktif,
                'keterangan' => $request->keterangan,
                'lokasi_id' => Auth::user()->id_lokasi, // Set current user's location
                'created_by' => Auth::id()
            ]);

            // Create details
            $nonInventoryCounter = 0; // Counter for non-inventory items that need auto-generation
            foreach ($request->details as $index => $detail) {
                $detailData = [
                    'order_list_id' => $orderList->id,
                    'satuan_id' => $detail['satuan_id'] ?? null,
                    'jumlah_permintaan' => $detail['jumlah_permintaan'],
                    'qty_po' => 0,
                    'keterangan' => $detail['keterangan'] ?? null,
                    'created_by' => Auth::id()
                ];

                // Check if this is a non-inventory item (global setting or individual)
                $isNonInventory = $request->has('global_non_inventory') ||
                    (isset($detail['is_non_inventory']) && $detail['is_non_inventory']);

                if ($isNonInventory) {
                    // Non-inventory item - check if sparepart already exists
                    $manualNomorPart = trim($detail['manual_nomor_part'] ?? '');
                    $manualNamaPart = $detail['manual_nama_part'] ?? '';

                    // Auto-generate nomor_part if empty with pattern "OL{timestamp}-{counter}"
                    // Using counter to ensure uniqueness within the same OL (starting from 001)
                    if (empty($manualNomorPart)) {
                        $timestamp = now()->format('YmdHis');
                        $nonInventoryCounter++;
                        $itemIndex = str_pad($nonInventoryCounter, 3, '0', STR_PAD_LEFT); // 001, 002, etc.
                        // $manualNomorPart = 'OL' . $timestamp . '-' . $itemIndex;
                        $manualNomorPart = 'NI' . $timestamp . '-' . $itemIndex;
                    }

                    // Try to find existing sparepart with same nomor_part
                    $sparepart = Sparepart::where('nomor_part', $manualNomorPart)
                        ->whereNull('deleted_at')
                        ->first();

                    if (!$sparepart) {
                        // Create new sparepart if doesn't exist
                        $sparepart = Sparepart::create([
                            'nomor_part' => $manualNomorPart,
                            'nama_part' => $manualNamaPart,
                            'ukuran_sparepart' => '',
                            'description_sparepart' => '',
                            'jenis_barang_id' => 8, // Use valid jenis_barang_id
                            'peringatan_stock' => 0,
                            'is_non_inventory' => true,
                            'created_by' => Auth::id()
                        ]);
                    }

                    // Use the sparepart_id (either existing or newly created)
                    $detailData['is_non_inventory'] = true;
                    $detailData['sparepart_id'] = $sparepart->id;
                    $detailData['nomor_part'] = $sparepart->nomor_part;
                    $detailData['nama_part'] = $sparepart->nama_part;
                    $detailData['nama_merek'] = '-';
                    $detailData['manual_nomor_part'] = null;
                    $detailData['manual_nama_part'] = null;
                    $detailData['manual_nama_merek'] = null;
                } else {
                    // Inventory item - use existing sparepart data
                    $sparepart = Sparepart::find($detail['sparepart_id']);
                    $detailData['is_non_inventory'] = false;
                    $detailData['sparepart_id'] = $detail['sparepart_id'];
                    $detailData['nomor_part'] = $sparepart->nomor_part;
                    $detailData['nama_part'] = $sparepart->nama_part;
                    $detailData['nama_merek'] = '-';
                    $detailData['manual_nomor_part'] = null;
                    $detailData['manual_nama_part'] = null;
                    $detailData['manual_nama_merek'] = null;
                }

                OrderListDetail::create($detailData);
            }

            // Attach work orders if provided
            if ($request->filled('work_order_ids')) {
                $orderList->workOrders()->attach($request->work_order_ids);
            }

            DB::commit();

            $successMessage = $status === OrderList::STATUS_SUBMITTED ?
                'Order List berhasil dibuat dan disubmit ke HO!' :
                'Order List berhasil dibuat sebagai draft!';

            return redirect()->route('order-list.index')->with('success', $successMessage);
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
            'purchaseOrders.details.sparepart',
            'deliveryOrders',
            'creator',
            'updater',
            'activePoItems.purchaseOrder' // Load only active PO items
        ])->findOrFail($id);


        // Get PO information from order_list_po table (only active POs)
        $poItems = $orderList->activePoItems;

        return view('order-list.show', compact('orderList', 'poItems'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $orderList = OrderList::with(['details.sparepart', 'workOrders'])->findOrFail($id);

        // Check if OL is expired first
        if ($orderList->isExpired()) {
            return redirect()->route('order-list.show', $id)->with('error', 'Order List tidak bisa di edit atau di cancel karena OL sudah expired');
        }

        if (!$orderList->canBeRevised()) {
            return redirect()->route('order-list.show', $id)->with('error', 'Order List ini tidak dapat diedit.');
        }

        $spareparts = Sparepart::all(); // Now all spareparts are global
        $units = MasterUnit::all();
        $users = User::all();
        $satuan = MasterSatuan::orderBy('nama_satuan')->get();

        // Ambil WO yang belum pernah dipakai di OL lain, atau sudah terhubung ke OL ini
        $usedWOIds = DB::table('order_list_work_order')
            ->where('order_list_id', '!=', $orderList->id)
            ->pluck('permohonan_barang_id')->toArray();

        // Get current OL's work orders to include them in the list
        $currentOLWorkOrderIds = DB::table('order_list_work_order')
            ->where('order_list_id', $orderList->id)
            ->pluck('permohonan_barang_id')->toArray();

        $workOrders = PermohonanBarang::where('status', PermohonanBarang::STATUS_APPROVED)
            ->where(function ($query) use ($usedWOIds, $currentOLWorkOrderIds) {
                $query->whereNotIn('id', $usedWOIds)
                    ->orWhereIn('id', $currentOLWorkOrderIds);
            })
            ->get();

        $details = $orderList->details->map(function ($d) {
            return [
                'id' => $d->id, // Add detail ID for revision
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
        \Log::info('Order List Update - Starting update for ID: ' . $id);
        \Log::info('Order List Update - Request data: ' . json_encode($request->all()));

        $orderList = OrderList::findOrFail($id);
        \Log::info('Order List Update - Current status: ' . $orderList->status);

        // Check if OL is expired first
        if ($orderList->isExpired()) {
            \Log::warning('Order List Update - Order List is expired');
            return back()->with('error', 'Order List tidak bisa di edit atau di cancel karena OL sudah expired');
        }

        if (!$orderList->canBeRevised()) {
            \Log::warning('Order List Update - Invalid status for editing: ' . $orderList->status);
            return back()->with('error', 'Order List ini tidak dapat diedit.');
        }

        \Log::info('Order List Update - Starting validation...');

        try {
            // Check if this is a revision
            $isRevision = in_array($orderList->status, [OrderList::STATUS_SUBMITTED, OrderList::STATUS_REVISION]) || $request->has('revision_reason');

            $validationRules = [
                'nomor_ol' => 'required|string|max:50|unique:order_list,nomor_ol' . ($id ? ',' . $id : ''),
                'unit_code' => 'nullable|string|max:50',
                'unit_name' => 'nullable|string|max:100',
                'serial_number' => 'nullable|string|max:100',
                'category' => 'required|in:urgent,normal',
                'jenis_barang' => 'required|string|max:100',
                'tanggal_ol' => 'required|date',
                'masa_aktif' => 'required|date|after:tanggal_ol',
                'keterangan' => 'nullable|string',
                'work_order_ids' => 'nullable|array',
                'work_order_ids.*' => 'exists:permohonan_barang,id',
                'details' => 'required|array|min:1',
                'details.*.satuan_id' => 'required|exists:master_satuan,id',
                'details.*.jumlah_permintaan' => 'required|integer|min:1',
                'details.*.keterangan' => 'nullable|string',
                'details.*.sparepart_id' => 'nullable|exists:master_sparepart,id',
                'action_type' => 'nullable|in:update,submit'
            ];

            // Add revision reason validation if this is a revision
            if ($isRevision) {
                $validationRules['revision_reason'] = 'required|string|max:500';
            }

            $request->validate($validationRules);
            \Log::info('Order List Update - Validation passed');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Order List Update - Validation failed: ' . json_encode($e->errors()));
            throw $e;
        }

        DB::beginTransaction();
        try {
            // Debug action_type
            \Log::info('Order List Update - Action Type: ' . $request->input('action_type'));
            \Log::info('Order List Update - Details count: ' . count($request->details));
            \Log::info('Order List Update - Is Revision: ' . ($isRevision ? 'Yes' : 'No'));

            // Determine if we should submit the order list
            $shouldSubmit = $request->input('action_type') === 'submit';

            // If this is a revision, use revision system
            if ($isRevision) {
                \Log::info('Order List Update - Processing as revision');

                // Prepare updated details for revision
                $updatedDetails = [];
                $nonInventoryCounter = 0; // Counter for non-inventory items that need auto-generation
                \Log::info('Order List Revision - All request details', [
                    'details' => $request->details
                ]);

                foreach ($request->details as $detailData) {
                    if (isset($detailData['id'])) {
                        // Existing item - update it
                        $updatedDetails[$detailData['id']] = [
                            'jumlah_permintaan' => $detailData['jumlah_permintaan'],
                            'keterangan' => $detailData['keterangan'] ?? null
                        ];
                        \Log::info('Order List Revision - Detail update', [
                            'detail_id' => $detailData['id'],
                            'old_qty' => $orderList->details()->find($detailData['id'])->jumlah_permintaan ?? 'not found',
                            'new_qty' => $detailData['jumlah_permintaan']
                        ]);
                    } else {
                        // New item - create it directly
                        \Log::info('Order List Revision - New item detected, creating detail', [
                            'detail_data' => $detailData
                        ]);

                        $newDetailData = [
                            'order_list_id' => $orderList->id,
                            'satuan_id' => $detailData['satuan_id'] ?? null,
                            'jumlah_permintaan' => $detailData['jumlah_permintaan'],
                            'qty_po' => 0,
                            'keterangan' => $detailData['keterangan'] ?? null,
                            'created_by' => Auth::id()
                        ];

                        // Check if this is a non-inventory item
                        $isNonInventory = $request->has('global_non_inventory') ||
                            (isset($detailData['is_non_inventory']) && $detailData['is_non_inventory']);

                        $sparepartId = $detailData['sparepart_id'] ?? null;
                        $manualNomorPart = $detailData['manual_nomor_part'] ?? '';

                        // For new items: if sparepart_id is empty but manual fields exist, treat as non-inventory
                        if (empty($sparepartId) && !empty($manualNomorPart)) {
                            $isNonInventory = true;
                        }

                        if ($isNonInventory) {
                            // Non-inventory item
                            $manualNomorPart = trim($manualNomorPart ?? '');

                            // Auto-generate nomor_part if empty with pattern "OL{timestamp}-{counter}"
                            // Using counter to ensure uniqueness within the same revision (starting from 001)
                            if (empty($manualNomorPart)) {
                                $timestamp = now()->format('YmdHis');
                                $nonInventoryCounter++;
                                $itemIndex = str_pad($nonInventoryCounter, 3, '0', STR_PAD_LEFT);
                                $manualNomorPart = 'NI' . $timestamp . '-' . $itemIndex;
                            }

                            $sparepart = Sparepart::where('nomor_part', $manualNomorPart)
                                ->whereNull('deleted_at')
                                ->first();

                            if (!$sparepart) {
                                $sparepart = Sparepart::create([
                                    'nomor_part' => $manualNomorPart,
                                    'nama_part' => $detailData['manual_nama_part'] ?? '',
                                    'ukuran_sparepart' => '',
                                    'description_sparepart' => '',
                                    'jenis_barang_id' => 8,
                                    'peringatan_stock' => 0,
                                    'is_non_inventory' => true,
                                    'created_by' => Auth::id()
                                ]);
                            }

                            $newDetailData['is_non_inventory'] = true;
                            $newDetailData['sparepart_id'] = $sparepart->id;
                            $newDetailData['nomor_part'] = $sparepart->nomor_part;
                            $newDetailData['nama_part'] = $sparepart->nama_part;
                            $newDetailData['nama_merek'] = '-';
                        } else {
                            // Inventory item
                            if (empty($sparepartId)) {
                                \Log::warning('Order List Revision - New inventory item without sparepart_id', [
                                    'detail' => $detailData
                                ]);
                                continue;
                            }

                            $sparepart = Sparepart::find($sparepartId);
                            if (!$sparepart) {
                                \Log::warning('Order List Revision - Sparepart not found for new item', [
                                    'sparepart_id' => $sparepartId,
                                    'detail' => $detailData
                                ]);
                                continue;
                            }

                            $newDetailData['is_non_inventory'] = false;
                            $newDetailData['sparepart_id'] = $sparepart->id;
                            $newDetailData['nomor_part'] = $sparepart->nomor_part;
                            $newDetailData['nama_part'] = $sparepart->nama_part;
                            $newDetailData['nama_merek'] = '-';
                        }

                        OrderListDetail::create($newDetailData);
                    }
                }

                \Log::info('Order List Revision - Updated details prepared', [
                    'updated_details' => $updatedDetails
                ]);

                // Create revision
                $orderList->createRevision($request->revision_reason, $updatedDetails);

                // Update main order list data
                $updateData = [
                    'unit_code' => $request->unit_code,
                    'unit_name' => $request->unit_name,
                    'serial_number' => $request->serial_number,
                    'category' => $request->category,
                    'jenis_barang' => $request->jenis_barang,
                    'tanggal_ol' => $request->tanggal_ol,
                    'masa_aktif' => $request->masa_aktif,
                    'keterangan' => $request->keterangan,
                    'updated_by' => Auth::id(),
                    'nomor_ol' => $request->nomor_ol
                ];

                // If submitting revision, set status to submitted
                if ($shouldSubmit) {
                    $updateData['status'] = OrderList::STATUS_SUBMITTED;
                    \Log::info('Order List Update - Submitting revision');
                } else {
                    $updateData['status'] = OrderList::STATUS_REVISION;
                }

                $orderList->update($updateData);

                \Log::info('Order List Update - Revision created successfully');
            } else {
                // Regular update (not revision)
                $updateData = [
                    'unit_code' => $request->unit_code,
                    'unit_name' => $request->unit_name,
                    'serial_number' => $request->serial_number,
                    'category' => $request->category,
                    'jenis_barang' => $request->jenis_barang,
                    'tanggal_ol' => $request->tanggal_ol,
                    'masa_aktif' => $request->masa_aktif,
                    'keterangan' => $request->keterangan,
                    'updated_by' => Auth::id()
                ];

                // If submitting, update status
                if ($shouldSubmit) {
                    $updateData['status'] = OrderList::STATUS_SUBMITTED;
                    \Log::info('Order List Update - Submitting order list');
                }

                // Update main order list
                $orderList->update($updateData);
            }

            // Only delete and recreate details if this is NOT a revision
            // For revisions, details are handled by createRevision method
            if (!$isRevision) {
                // Delete existing details
                $orderList->details()->delete();

                // Create new details
                \Log::info('Order List Update - Processing details: ' . json_encode($request->details));
                $nonInventoryCounter = 0; // Counter for non-inventory items that need auto-generation
                foreach ($request->details as $index => $detail) {
                    \Log::info('Order List Update - Processing detail ' . $index . ': ' . json_encode($detail));
                    $detailData = [
                        'order_list_id' => $orderList->id,
                        'satuan_id' => $detail['satuan_id'] ?? null,
                        'jumlah_permintaan' => $detail['jumlah_permintaan'],
                        'qty_po' => 0,
                        'keterangan' => $detail['keterangan'] ?? null,
                        'created_by' => Auth::id()
                    ];

                    // Check if this is a non-inventory item (global setting or individual)
                    $isNonInventory = $request->has('global_non_inventory') ||
                        (isset($detail['is_non_inventory']) && $detail['is_non_inventory']);

                    if ($isNonInventory) {
                        // Non-inventory item - check if sparepart already exists
                        $manualNomorPart = trim($detail['manual_nomor_part'] ?? '');
                        $manualNamaPart = $detail['manual_nama_part'] ?? '';

                        // Auto-generate nomor_part if empty with pattern "OL{timestamp}-{counter}"
                        // Using counter to ensure uniqueness within the same OL (starting from 001)
                        if (empty($manualNomorPart)) {
                            $timestamp = now()->format('YmdHis');
                            $nonInventoryCounter++;
                            $itemIndex = str_pad($nonInventoryCounter, 3, '0', STR_PAD_LEFT);
                            $manualNomorPart = 'NI' . $timestamp . '-' . $itemIndex;
                        }

                        // Try to find existing sparepart with same nomor_part
                        $sparepart = Sparepart::where('nomor_part', $manualNomorPart)
                            ->whereNull('deleted_at')
                            ->first();

                        if (!$sparepart) {
                            // Create new sparepart if doesn't exist
                            $sparepart = Sparepart::create([
                                'nomor_part' => $manualNomorPart,
                                'nama_part' => $manualNamaPart,
                                'ukuran_sparepart' => '',
                                'description_sparepart' => '',
                                'jenis_barang_id' => 8, // Use valid jenis_barang_id
                                'peringatan_stock' => 0,
                                'is_non_inventory' => true,
                                'created_by' => Auth::id()
                            ]);
                        }

                        // Use the sparepart_id (either existing or newly created)
                        $detailData['is_non_inventory'] = true;
                        $detailData['sparepart_id'] = $sparepart->id;
                        $detailData['nomor_part'] = $sparepart->nomor_part;
                        $detailData['nama_part'] = $sparepart->nama_part;
                        $detailData['nama_merek'] = '-';
                        $detailData['manual_nomor_part'] = null;
                        $detailData['manual_nama_part'] = null;
                        $detailData['manual_nama_merek'] = null;
                    } else {
                        // Inventory item - use existing sparepart data
                        $sparepartId = $detail['sparepart_id'] ?? null;

                        // Check if this is a new item without sparepart_id but has manual fields
                        $isNewItem = !isset($detail['id']) || empty($detail['id']);

                        // For new items: if sparepart_id is empty but manual fields exist, treat as non-inventory
                        $manualNomorPart = trim($detail['manual_nomor_part'] ?? '');
                        if ($isNewItem && empty($sparepartId)) {
                            // Auto-generate nomor_part if empty with pattern "OL{timestamp}-{counter}"
                            // Using counter to ensure uniqueness within the same OL (starting from 001)
                            if (empty($manualNomorPart)) {
                                $timestamp = now()->format('YmdHis');
                                $nonInventoryCounter++;
                                $itemIndex = str_pad($nonInventoryCounter, 3, '0', STR_PAD_LEFT);
                                $manualNomorPart = 'NI' . $timestamp . '-' . $itemIndex;
                            }

                            // Treat as non-inventory
                            $sparepart = Sparepart::where('nomor_part', $manualNomorPart)
                                ->whereNull('deleted_at')
                                ->first();

                            if (!$sparepart) {
                                $sparepart = Sparepart::create([
                                    'nomor_part' => $manualNomorPart,
                                    'nama_part' => $detail['manual_nama_part'] ?? '',
                                    'ukuran_sparepart' => '',
                                    'description_sparepart' => '',
                                    'jenis_barang_id' => 8,
                                    'peringatan_stock' => 0,
                                    'is_non_inventory' => true,
                                    'created_by' => Auth::id()
                                ]);
                            }

                            $detailData['is_non_inventory'] = true;
                            $detailData['sparepart_id'] = $sparepart->id;
                            $detailData['nomor_part'] = $sparepart->nomor_part;
                            $detailData['nama_part'] = $sparepart->nama_part;
                            $detailData['nama_merek'] = '-';
                            $detailData['manual_nomor_part'] = null;
                            $detailData['manual_nama_part'] = null;
                            $detailData['manual_nama_merek'] = null;
                        } else {
                            // Regular inventory item
                            if (empty($sparepartId)) {
                                \Log::warning('Order List Update - Inventory item without sparepart_id', [
                                    'detail' => $detail,
                                    'index' => $index
                                ]);
                                continue; // Skip this item
                            }

                            $sparepart = Sparepart::find($sparepartId);
                            if (!$sparepart) {
                                \Log::warning('Order List Update - Sparepart not found', [
                                    'sparepart_id' => $sparepartId,
                                    'detail' => $detail,
                                    'index' => $index
                                ]);
                                continue; // Skip this item
                            }

                            $detailData['is_non_inventory'] = false;
                            $detailData['sparepart_id'] = $sparepart->id;
                            $detailData['nomor_part'] = $sparepart->nomor_part;
                            $detailData['nama_part'] = $sparepart->nama_part;
                            $detailData['nama_merek'] = '-';
                            $detailData['manual_nomor_part'] = null;
                            $detailData['manual_nama_part'] = null;
                            $detailData['manual_nama_merek'] = null;
                        }
                    }

                    OrderListDetail::create($detailData);
                }
            } // End of if (!$isRevision)

            // Sync work orders
            $orderList->workOrders()->sync($request->work_order_ids ?? []);

            DB::commit();

            $successMessage = $shouldSubmit ?
                'Order List berhasil diupdate dan disubmit ke HO!' :
                'Order List berhasil diupdate!';

            // For revisions, redirect to show page to see updated data
            if ($isRevision) {
                return redirect()->route('order-list.show', $orderList->id)->with('success', $successMessage);
            }

            return redirect()->route('order-list.index')->with('success', $successMessage);
        } catch (\Exception $e) {
            DB::rollback();
            // Log error details
            \Log::error('Order List Update - Error: ' . $e->getMessage());
            \Log::error('Order List Update - Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $orderList = OrderList::findOrFail($id);

        if (!in_array($orderList->status, [OrderList::STATUS_DRAFT, OrderList::STATUS_REVISION, OrderList::STATUS_PROCESSED_TO_PO])) {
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

        // Check if OL is expired first
        if ($orderList->isExpired()) {
            return back()->with('error', 'Order List tidak bisa di edit atau di cancel karena OL sudah expired');
        }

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
     * Check if Order List can be revised (AJAX endpoint)
     */
    public function checkRevisionEligibility(string $id)
    {
        $orderList = OrderList::findOrFail($id);

        // Check if OL is expired first
        if ($orderList->isExpired()) {
            return response()->json([
                'can_revise' => false,
                'message' => 'Order List tidak bisa di edit atau di cancel karena OL sudah expired'
            ]);
        }

        // Check basic revision eligibility
        if (!$orderList->canBeRevised()) {
            return response()->json([
                'can_revise' => false,
                'message' => 'Order List tidak dapat diedit karena status tidak sesuai!'
            ]);
        }

        // Check if OL has related PO or DO
        $relatedData = $orderList->hasRelatedPOOrDO();

        if ($relatedData['has_any']) {
            $message = 'Order List tidak dapat diedit karena sudah dibuatkan ';
            $relatedItems = [];

            if ($relatedData['has_po']) {
                $relatedItems[] = 'PO dengan nomor: ' . implode(', ', $relatedData['po_numbers']);
            }

            if ($relatedData['has_do']) {
                $relatedItems[] = 'DO dengan nomor: ' . implode(', ', $relatedData['do_numbers']);
            }

            $message .= implode(' dan ', $relatedItems) . '. Harap cancel PO/DO tersebut terlebih dahulu.';

            return response()->json([
                'can_revise' => false,
                'message' => $message,
                'related_data' => $relatedData
            ]);
        }

        return response()->json([
            'can_revise' => true,
            'message' => 'Order List dapat diedit.'
        ]);
    }

    /**
     * Show revision form - redirect to edit like PO
     */
    public function showRevisionForm(string $id)
    {
        $orderList = OrderList::findOrFail($id);

        // Check if OL is expired first
        if ($orderList->isExpired()) {
            return redirect()->back()
                ->with('error', 'Order List tidak bisa di edit atau di cancel karena OL sudah expired');
        }

        if (!$orderList->canBeRevised()) {
            return redirect()->back()
                ->with('error', 'Order List ini tidak dapat diedit.');
        }

        // Check if OL has related PO or DO
        $relatedData = $orderList->hasRelatedPOOrDO();
        if ($relatedData['has_any']) {
            $message = 'Order List tidak dapat diedit karena sudah dibuatkan ';
            $relatedItems = [];

            if ($relatedData['has_po']) {
                $relatedItems[] = 'PO dengan nomor: ' . implode(', ', $relatedData['po_numbers']);
            }

            if ($relatedData['has_do']) {
                $relatedItems[] = 'DO dengan nomor: ' . implode(', ', $relatedData['do_numbers']);
            }

            $message .= implode(' dan ', $relatedItems) . '. Harap cancel PO/DO tersebut terlebih dahulu.';

            return redirect()->back()
                ->with('error', $message);
        }

        // Set session flag for revision and redirect to edit form
        return redirect()->route('order-list.edit', $orderList)
            ->with('is_revision', true)
            ->with('info', 'Order List dapat diedit karena belum ada item yang diproses di PO atau DO.');
    }

    /**
     * Show revision history
     */
    public function showRevisionHistory(string $id)
    {
        $orderList = OrderList::with(['revisionHistory.reviser', 'revisionHistory.sparepart'])->findOrFail($id);

        // Get all revisions including original
        $allRevisions = $orderList->getAllRevisions();

        return view('order-list.revision-history', compact('orderList', 'allRevisions'));
    }

    /**
     * Process revision request
     */
    public function processRevision(Request $request, string $id)
    {
        $orderList = OrderList::findOrFail($id);

        // Check if OL is expired first
        if ($orderList->isExpired()) {
            return back()->with('error', 'Order List tidak bisa di edit atau di cancel karena OL sudah expired');
        }

        if (!$orderList->canBeRevised()) {
            return back()->with('error', 'Order List ini tidak dapat diedit.');
        }

        $request->validate([
            'revision_reason' => 'required|string|max:500',
            'updated_details' => 'required|array|min:1',
            'updated_details.*.jumlah_permintaan' => 'required|integer|min:1',
            'updated_details.*.keterangan' => 'nullable|string|max:255'
        ]);

        try {
            DB::beginTransaction();

            // Create revision
            $orderList->createRevision(
                $request->revision_reason,
                $request->updated_details
            );

            // Update status to revision
            $orderList->update(['status' => OrderList::STATUS_REVISION]);

            DB::commit();

            return redirect()->route('order-list.show', $id)
                ->with('success', 'Order List berhasil direvisi!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan saat merevisi Order List: ' . $e->getMessage());
        }
    }

    /**
     * Request revision for Order List
     */
    public function requestRevision(Request $request, string $id)
    {
        $orderList = OrderList::findOrFail($id);

        if (!$orderList->canBeRevised()) {
            return back()->with('error', 'Order List tidak dapat direvisi!');
        }

        // Check if OL has related PO or DO
        $relatedData = $orderList->hasRelatedPOOrDO();
        if ($relatedData['has_any']) {
            $message = 'Order List tidak dapat diedit karena sudah dibuatkan ';
            $relatedItems = [];

            if ($relatedData['has_po']) {
                $relatedItems[] = 'PO dengan nomor: ' . implode(', ', $relatedData['po_numbers']);
            }

            if ($relatedData['has_do']) {
                $relatedItems[] = 'DO dengan nomor: ' . implode(', ', $relatedData['do_numbers']);
            }

            $message .= implode(' dan ', $relatedItems) . '. Harap cancel PO/DO tersebut terlebih dahulu.';

            return back()->with('error', $message);
        }

        $request->validate([
            'revision_reason' => 'required|string|max:500'
        ]);

        if ($orderList->requestRevision($request->revision_reason)) {
            $orderList->update(['updated_by' => Auth::id()]);

            activity()
                ->performedOn($orderList)
                ->log('Order List requested for revision');

            return redirect()->route('order-list.show', $id)->with('success', 'Order List berhasil diminta untuk revisi!');
        }

        return back()->with('error', 'Gagal meminta revisi Order List.');
    }

    /**
     * Submit Order List to HO
     */
    public function submit(string $id)
    {
        $orderList = OrderList::findOrFail($id);

        // Check if OL is expired first
        if ($orderList->isExpired()) {
            return back()->with('error', 'Order List tidak bisa di edit atau di cancel karena OL sudah expired');
        }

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
        $orderListId = $request->order_list_id; // For edit mode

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
        if ($orderListId) {
            // Edit mode: exclude WO used in other OLs, but include WO already connected to this OL
            $usedWOIds = DB::table('order_list_work_order')
                ->where('order_list_id', '!=', $orderListId)
                ->pluck('permohonan_barang_id')->toArray();

            $currentOLWorkOrderIds = DB::table('order_list_work_order')
                ->where('order_list_id', $orderListId)
                ->pluck('permohonan_barang_id')->toArray();

            $workOrders = PermohonanBarang::where('status', PermohonanBarang::STATUS_APPROVED)
                ->where('unit_code', $unitCode)
                ->where(function ($query) use ($usedWOIds, $currentOLWorkOrderIds) {
                    $query->whereNotIn('id', $usedWOIds)
                        ->orWhereIn('id', $currentOLWorkOrderIds);
                })
                ->select('id', 'nomor_permohonan', 'keperluan', 'priority', 'tanggal_periode', 'status')
                ->with(['details'])
                ->get();
        } else {
            // Create mode: exclude all WO used in any OL
            $usedWOIds = DB::table('order_list_work_order')->pluck('permohonan_barang_id')->toArray();
            $workOrders = PermohonanBarang::where('status', PermohonanBarang::STATUS_APPROVED)
                ->where('unit_code', $unitCode)
                ->whereNotIn('id', $usedWOIds)
                ->select('id', 'nomor_permohonan', 'keperluan', 'priority', 'tanggal_periode', 'status')
                ->with(['details'])
                ->get();
        }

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
        $orderListId = $request->order_list_id; // For edit mode

        if (!$unitCode) {
            return response()->json([]);
        }

        // Filter WO yang sudah pernah dipakai di OL lain
        if ($orderListId) {
            // Edit mode: exclude WO used in other OLs, but include WO already connected to this OL
            $usedWOIds = DB::table('order_list_work_order')
                ->where('order_list_id', '!=', $orderListId)
                ->pluck('permohonan_barang_id')->toArray();

            $currentOLWorkOrderIds = DB::table('order_list_work_order')
                ->where('order_list_id', $orderListId)
                ->pluck('permohonan_barang_id')->toArray();

            $query = PermohonanBarang::where('status', PermohonanBarang::STATUS_APPROVED)
                ->where('unit_code', $unitCode)
                ->where(function ($q) use ($usedWOIds, $currentOLWorkOrderIds) {
                    $q->whereNotIn('id', $usedWOIds)
                        ->orWhereIn('id', $currentOLWorkOrderIds);
                });
        } else {
            // Create mode: exclude all WO used in any OL
            $usedWOIds = DB::table('order_list_work_order')->pluck('permohonan_barang_id')->toArray();
            $query = PermohonanBarang::where('status', PermohonanBarang::STATUS_APPROVED)
                ->where('unit_code', $unitCode)
                ->whereNotIn('id', $usedWOIds);
        }

        // Search by nomor_permohonan, keperluan, or status
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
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

        $formattedWorkOrders = $workOrders->map(function ($wo) {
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
        $query = Sparepart::query()->where('deleted_at', null)->where('is_non_inventory', false);

        // If search term is provided, filter by it
        if ($request->filled('search') && $request->search !== '') {
            $query->where(function ($q) use ($request) {
                $q->where('nomor_part', 'like', '%' . $request->search . '%')
                    ->orWhere('nama_part', 'like', '%' . $request->search . '%');
            });
        }

        $spareparts = $query->limit(20)->get();

        return response()->json([
            'data' => $spareparts,
            'next_page_url' => null
        ]);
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
            'qty_po' => 'required|integer|min:1',
            'tanggal_po' => 'nullable|date'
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
                'qty_po' => $request->qty_po,
                'tanggal_po' => $request->tanggal_po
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

    /**
     * Get sparepart details for AJAX
     */
    public function getSparepartDetails(Request $request)
    {
        $id = $request->get('id');
        $sparepart = Sparepart::find($id);

        if (!$sparepart) {
            return response()->json(['error' => 'Sparepart not found'], 404);
        }

        return response()->json([
            'id' => $sparepart->id,
            'nomor_part' => $sparepart->nomor_part,
            'nama_part' => $sparepart->nama_part,
            'nama_merek' => '-'
        ]);
    }

    /**
     * Check if sparepart exists by nomor_part for non-inventory items
     */
    public function checkSparepartExists(Request $request)
    {
        $nomorPart = $request->get('nomor_part');

        if (!$nomorPart) {
            return response()->json(['exists' => false]);
        }

        // Check if sparepart exists (both inventory and non-inventory)
        $sparepart = Sparepart::where('nomor_part', $nomorPart)
            ->whereNull('deleted_at')
            ->first();

        if ($sparepart) {
            return response()->json([
                'exists' => true,
                'sparepart' => [
                    'id' => $sparepart->id,
                    'nomor_part' => $sparepart->nomor_part,
                    'nama_part' => $sparepart->nama_part,
                    'is_non_inventory' => $sparepart->is_non_inventory
                ]
            ]);
        }

        return response()->json(['exists' => false]);
    }
}
