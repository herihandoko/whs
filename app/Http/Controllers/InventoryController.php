<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Sparepart;
use App\Models\MasterDataLokasi;
use App\Services\LocationAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Models\Activity;

class InventoryController extends Controller
{
    protected $locationService;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_inventory');
        $this->locationService = new LocationAccessService();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Inventory::with(['sparepart.jenisBarang', 'lokasi', 'sparepart.interchanges'])
            ->whereHas('sparepart', function($q) {
                $q->whereNull('deleted_at')
                  ->where('is_non_inventory', 0);
            });

        // Add last unit price for HO users
        if ($user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $query->addSelect([
                'last_unit_price' => \App\Models\PurchaseOrderDetail::select('unit_price')
                    ->join('purchase_orders', 'purchase_order_details.purchase_order_id', '=', 'purchase_orders.id')
                    ->join('purchase_order_order_list', 'purchase_orders.id', '=', 'purchase_order_order_list.purchase_order_id')
                    ->join('order_list_detail', 'purchase_order_order_list.order_list_id', '=', 'order_list_detail.order_list_id')
                    ->whereColumn('order_list_detail.sparepart_id', 'inventory.sparepart_id')
                    ->where('purchase_orders.status', '!=', 'cancelled')
                    ->where('purchase_orders.status', '!=', 'rejected')
                    ->orderBy('purchase_orders.created_at', 'desc')
                    ->limit(1)
            ]);
        }

        // If user is not HO or super-admin, filter by their location
        if (!$user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $query->where('lokasi_id', $user->id_lokasi);
        }

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('sparepart', function($q) use ($search) {
                $q->where('nomor_part', 'like', "%{$search}%")
                  ->orWhere('nama_part', 'like', "%{$search}%");
            });
        }

        // Apply stock status filter
        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'available':
                    $query->inStock();
                    break;
                case 'low_stock':
                    $query->lowStock();
                    break;
                case 'out_of_stock':
                    $query->outOfStock();
                    break;
            }
        }

        // Apply specific location filter (only for HO or super-admin users)
        if ($request->filled('lokasi_id') && $user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $query->where('lokasi_id', $request->lokasi_id);
        }

        // Apply jenis barang filter
        if ($request->filled('jenis_barang')) {
            $query->whereHas('sparepart.jenisBarang', function($q) use ($request) {
                $q->where('nama_jenis', $request->jenis_barang);
            });
        }

        $inventories = $query->orderBy('updated_at', 'desc')->paginate(15);

        // Get locations for filter dropdown (all for HO or super-admin, only user's location for site)
        if ($user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $lokasi = MasterDataLokasi::orderBy('lokasi_nama')->get();
        } else {
            $lokasi = MasterDataLokasi::where('id', $user->id_lokasi)->get();
        }

        // Get jenis barang for filter dropdown
        $jenisBarang = \App\Models\MasterJenisBarang::orderBy('nama_jenis')->pluck('nama_jenis');

        return view('inventory.index', compact('inventories', 'lokasi', 'jenisBarang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();

        // Get spareparts (now global) - only non-deleted and inventory items
        $spareparts = Sparepart::with(['jenisBarang', 'supplier'])
            ->whereNull('deleted_at')
            ->where('is_non_inventory', 0)
            ->get();

        // Get locations (all for HO or super-admin, only user's location for site)
        if ($user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $lokasi = MasterDataLokasi::orderBy('lokasi_nama')->get();
        } else {
            $lokasi = MasterDataLokasi::where('id', $user->id_lokasi)->get();
        }

        return view('inventory.create', compact('spareparts', 'lokasi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'sparepart_id' => 'required|exists:master_sparepart,id',
            'lokasi_id' => 'required|exists:master_data_lokasi,id',
            'quantity' => 'required|numeric|min:0',
            'min_stock' => 'nullable|numeric|min:0',
            'max_stock' => 'nullable|numeric|min:0',
        ]);

        // Check if user has access to the specified location
        if (!$this->locationService->hasAccessToLocation($request->lokasi_id)) {
            return back()->withErrors(['lokasi_id' => 'You do not have access to this location.'])->withInput();
        }

        // Check if inventory already exists for this sparepart and location
        $existingInventory = Inventory::where('sparepart_id', $request->sparepart_id)
                                    ->where('lokasi_id', $request->lokasi_id)
                                    ->first();

        if ($existingInventory) {
            return back()->withErrors(['sparepart_id' => 'Inventory for this sparepart already exists in this location.'])->withInput();
        }

        try {
            $inventory = Inventory::create([
                'sparepart_id' => $request->sparepart_id,
                'lokasi_id' => $request->lokasi_id,
                'quantity' => $request->quantity,
                'min_stock' => $request->min_stock,
                'max_stock' => $request->max_stock,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            // Log activity
            activity()
                ->performedOn($inventory)
                ->causedBy($user)
                ->log('created');

            return redirect()->route('inventory.index')
                ->with('success', 'Inventory created successfully.');
        } catch (\Exception $e) {
            Log::error('Error creating inventory: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to create inventory. Please try again.'])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Inventory $inventory)
    {
        $user = Auth::user();

        // Check if user can view this inventory
        if (!$this->locationService->hasAccessToLocation($inventory->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses untuk melihat inventory ini.');
        }

        // Load sparepart with last unit price from PO if not set in master_sparepart
        $inventory->load(['sparepart']);

        // If unit_price is not set in master_sparepart, get last unit price from PO
        if (!$inventory->sparepart->unit_price && ($user->hasRole('ho') || $user->hasRole('super-admin'))) {
            $lastUnitPrice = \App\Models\PurchaseOrderDetail::select('unit_price')
                ->join('purchase_orders', 'purchase_order_details.purchase_order_id', '=', 'purchase_orders.id')
                ->join('purchase_order_order_list', 'purchase_orders.id', '=', 'purchase_order_order_list.purchase_order_id')
                ->join('order_list_detail', 'purchase_order_order_list.order_list_id', '=', 'order_list_detail.order_list_id')
                ->where('order_list_detail.sparepart_id', $inventory->sparepart_id)
                ->where('purchase_orders.status', '!=', 'cancelled')
                ->where('purchase_orders.status', '!=', 'rejected')
                ->orderBy('purchase_orders.created_at', 'desc')
                ->value('unit_price');

            // Add last_unit_price_from_po as a dynamic attribute
            $inventory->sparepart->last_unit_price_from_po = $lastUnitPrice;
        }

        return view('inventory.show', compact('inventory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inventory $inventory)
    {
        $user = Auth::user();

        // Check if user can edit this inventory
        if (!$this->locationService->hasAccessToLocation($inventory->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit inventory ini.');
        }

        // Get spareparts (now global) - only non-deleted and inventory items
        $spareparts = Sparepart::with(['jenisBarang', 'supplier'])
            ->whereNull('deleted_at')
            ->where('is_non_inventory', 0)
            ->get();

        // Get accessible locations
        $lokasi = $this->locationService->getAccessibleLocations();

        return view('inventory.edit', compact('inventory', 'spareparts', 'lokasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inventory $inventory)
    {
        $user = Auth::user();

        // Check if user can update this inventory
        if (!$this->locationService->hasAccessToLocation($inventory->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses untuk mengupdate inventory ini.');
        }

        $request->validate([
            'sparepart_id' => 'required|exists:master_sparepart,id',
            'lokasi_id' => 'required|exists:master_data_lokasi,id',
            'quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'max_stock' => 'nullable|integer|min:0',
            'unit' => 'required|string|max:20',
            'keterangan' => 'nullable|string'
        ]);

        // Check if inventory already exists for this sparepart and location (excluding current)
        $existing = Inventory::where('sparepart_id', $request->sparepart_id)
                            ->where('lokasi_id', $request->lokasi_id)
                            ->where('id', '!=', $inventory->id)
                            ->first();

        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['sparepart_id' => 'Inventory untuk spare part dan lokasi ini sudah ada.']);
        }

        $inventory->update([
            'sparepart_id' => $request->sparepart_id,
            'lokasi_id' => $request->lokasi_id,
            'quantity' => $request->quantity,
            'min_stock' => $request->min_stock,
            'max_stock' => $request->max_stock,
            'unit' => $request->unit,
            'keterangan' => $request->keterangan,
            'updated_by' => Auth::id()
        ]);

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inventory $inventory)
    {
        $user = Auth::user();

        // Check if user can delete this inventory
        if (!$this->locationService->hasAccessToLocation($inventory->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus inventory ini.');
        }

        $inventory->update(['deleted_by' => Auth::id()]);
        $inventory->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory berhasil dihapus.');
    }

    /**
     * Stock adjustment methods
     */
    public function addStock(Request $request, Inventory $inventory)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'keterangan' => 'nullable|string'
        ]);

        $inventory->addStock($request->quantity, $request->keterangan);

        return redirect()->route('inventory.show', $inventory)
            ->with('success', "Stock berhasil ditambahkan: +{$request->quantity} {$inventory->unit}");
    }

    public function reduceStock(Request $request, Inventory $inventory)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $inventory->quantity,
            'keterangan' => 'nullable|string'
        ]);

        if ($inventory->reduceStock($request->quantity, $request->keterangan)) {
            return redirect()->route('inventory.show', $inventory)
                ->with('success', "Stock berhasil dikurangi: -{$request->quantity} {$inventory->unit}");
        }

        return redirect()->back()
            ->withErrors(['quantity' => 'Stock tidak mencukupi untuk pengurangan ini.']);
    }

    public function setStock(Request $request, Inventory $inventory)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'keterangan' => 'nullable|string'
        ]);

        $inventory->setStock($request->quantity, $request->keterangan);

        return redirect()->route('inventory.show', $inventory)
            ->with('success', "Stock berhasil diatur: {$request->quantity} {$inventory->unit}");
    }

    /**
     * Dashboard methods
     */
    public function dashboard()
    {
        $user = Auth::user();
        $query = Inventory::with(['sparepart', 'lokasi']);

        // Filter by location if user is not super admin
        if (!$user->hasRole('super-admin')) {
            $query->where('lokasi_id', $user->id_lokasi);
        }

        $totalItems = $query->count();
        $availableItems = $query->inStock()->count();
        $lowStockItems = $query->lowStock()->count();
        $outOfStockItems = $query->outOfStock()->count();

        // Get low stock alerts
        $lowStockAlerts = $query->clone()->lowStock()
            ->orWhere('quantity', 0)
            ->orderBy('quantity', 'asc')
            ->limit(10)
            ->get();

        // Get location data for chart
        $locationData = DB::table('inventory')
            ->join('master_data_lokasi', 'inventory.lokasi_id', '=', 'master_data_lokasi.id')
            ->select('master_data_lokasi.lokasi_nama', DB::raw('count(*) as total_items'))
            ->when(!$user->hasRole('super-admin'), function($q) use ($user) {
                return $q->where('inventory.lokasi_id', $user->id_lokasi);
            })
            ->groupBy('master_data_lokasi.id', 'master_data_lokasi.lokasi_nama')
            ->get();

        // Get recent activities using activity log
        $recentActivities = \Spatie\Activitylog\Models\Activity::where('subject_type', Inventory::class)
            ->with(['subject.sparepart', 'subject.lokasi', 'causer'])
            ->when(!$user->hasRole('super-admin'), function($q) use ($user) {
                return $q->whereHas('subject', function($subQ) use ($user) {
                    $subQ->where('lokasi_id', $user->id_lokasi);
                });
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('inventory.dashboard', compact(
            'totalItems',
            'availableItems',
            'lowStockItems',
            'outOfStockItems',
            'lowStockAlerts',
            'locationData',
            'recentActivities'
        ));
    }

    /**
     * Export methods
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        $query = Inventory::with(['sparepart', 'lokasi']);

        // Add last unit price for HO users
        if ($user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
            $query->addSelect([
                'last_unit_price' => \App\Models\PurchaseOrderDetail::select('unit_price')
                    ->join('purchase_orders', 'purchase_order_details.purchase_order_id', '=', 'purchase_orders.id')
                    ->join('purchase_order_order_list', 'purchase_orders.id', '=', 'purchase_order_order_list.purchase_order_id')
                    ->join('order_list_detail', 'purchase_order_order_list.order_list_id', '=', 'order_list_detail.order_list_id')
                    ->whereColumn('order_list_detail.sparepart_id', 'inventory.sparepart_id')
                    ->where('purchase_orders.status', '!=', 'cancelled')
                    ->where('purchase_orders.status', '!=', 'rejected')
                    ->orderBy('purchase_orders.created_at', 'desc')
                    ->limit(1)
            ]);
        }

        // Filter by location if user is not super admin
        if (!$user->hasRole('super-admin')) {
            $query->where('lokasi_id', $user->id_lokasi);
        }

        // Apply filters
        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'low_stock':
                    $query->lowStock();
                    break;
                case 'out_of_stock':
                    $query->outOfStock();
                    break;
            }
        }

        $inventories = $query->get();

        // Generate CSV
        $filename = 'inventory_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($inventories, $user) {
            $file = fopen('php://output', 'w');

            // CSV headers
            $headers = [
                'Nomor Part',
                'Nama Part',
                'Lokasi',
                'Quantity',
                'Min Stock',
                'Max Stock',
                'Unit',
                'Status',
                'Keterangan'
            ];

            // Add Unit Price header for HO users
            if ($user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
                $headers[] = 'Unit Price';
            }

            fputcsv($file, $headers);

            foreach ($inventories as $inventory) {
                // Format part_number with tab character to preserve leading zeros in Excel
                $partNumber = $inventory->sparepart->nomor_part ?? '-';
                if ($partNumber !== '-' && is_numeric($partNumber)) {
                    // Add tab character to force Excel to treat as text
                    $partNumber = "\t" . $partNumber;
                }

                $row = [
                    $partNumber,
                    $inventory->sparepart->nama_part ?? '-',
                    $inventory->lokasi->lokasi_nama ?? '-',
                    $inventory->quantity,
                    $inventory->min_stock,
                    $inventory->max_stock,
                    $inventory->unit,
                    $inventory->stock_status_text,
                    $inventory->keterangan
                ];

                // Add Unit Price data for HO users
                if ($user->roles->whereIn('name', ['ho', 'super-admin'])->count()) {
                    $unitPrice = isset($inventory->last_unit_price) && $inventory->last_unit_price > 0
                        ? 'Rp ' . number_format($inventory->last_unit_price, 0)
                        : '-';
                    $row[] = $unitPrice;
                }

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Update unit price for sparepart
     */
    public function updateUnitPrice(Request $request, Inventory $inventory)
    {
        $user = Auth::user();

        // Check if user can edit this inventory
        if (!$this->locationService->hasAccessToLocation($inventory->lokasi_id)) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit inventory ini.');
        }

        // Only HO and super-admin can update unit price
        if (!$user->hasRole('ho') && !$user->hasRole('super-admin')) {
            abort(403, 'Hanya user HO yang dapat mengupdate unit price.');
        }

        $request->validate([
            'unit_price' => 'nullable|numeric|min:0',
        ]);

        try {
            $sparepart = $inventory->sparepart;
            $oldPrice = $sparepart->unit_price;

            $sparepart->update([
                'unit_price' => $request->unit_price,
                'updated_by' => $user->id,
            ]);

            // Log activity
            activity()
                ->performedOn($sparepart)
                ->causedBy($user)
                ->withProperties([
                    'old_unit_price' => $oldPrice,
                    'new_unit_price' => $request->unit_price,
                    'keterangan' => $request->keterangan ?? 'Unit price updated'
                ])
                ->log('Unit price updated from Rp ' . number_format($oldPrice ?? 0, 0) . ' to Rp ' . number_format($request->unit_price ?? 0, 0));

            return redirect()->back()->with('success', 'Unit price berhasil diupdate.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal mengupdate unit price: ' . $e->getMessage());
        }
    }
}
