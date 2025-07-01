<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Sparepart;
use App\Models\MasterDataLokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;

class InventoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:super-admin|admin|manager|supervisor');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Inventory::with(['sparepart', 'lokasi']);

        // Filter by location if user is not super admin
        if (!$user->hasRole('super-admin')) {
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
                    $query->available();
                    break;
                case 'low_stock':
                    $query->lowStock();
                    break;
                case 'out_of_stock':
                    $query->outOfStock();
                    break;
            }
        }

        // Apply location filter (only for super admin)
        if ($request->filled('lokasi_id') && $user->hasRole('super-admin')) {
            $query->where('lokasi_id', $request->lokasi_id);
        }

        $inventories = $query->orderBy('updated_at', 'desc')->paginate(15);

        // Get data for filters
        $lokasi = MasterDataLokasi::all();

        return view('inventory.index', compact('inventories', 'lokasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Get spareparts filtered by user location
        $sparepartsQuery = Sparepart::with(['merek', 'jenis', 'kelompok', 'supplier', 'satuan']);
        if (!$user->hasRole('super-admin')) {
            $sparepartsQuery->where('lokasi_id', $user->id_lokasi);
        }
        $spareparts = $sparepartsQuery->get();

        // Get locations
        $lokasiQuery = MasterDataLokasi::query();
        if (!$user->hasRole('super-admin')) {
            $lokasiQuery->where('id', $user->id_lokasi);
        }
        $lokasi = $lokasiQuery->get();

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
            'quantity' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'max_stock' => 'nullable|integer|min:0',
            'unit' => 'required|string|max:20',
            'keterangan' => 'nullable|string'
        ]);

        // Check if user can create inventory for this location
        if (!$user->hasRole('super-admin') && $request->lokasi_id != $user->id_lokasi) {
            abort(403, 'Anda tidak memiliki akses untuk membuat inventory di lokasi ini.');
        }

        // Check if inventory already exists for this sparepart and location
        $existing = Inventory::where('sparepart_id', $request->sparepart_id)
                            ->where('lokasi_id', $request->lokasi_id)
                            ->first();

        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['sparepart_id' => 'Inventory untuk spare part dan lokasi ini sudah ada.']);
        }

        Inventory::create([
            'sparepart_id' => $request->sparepart_id,
            'lokasi_id' => $request->lokasi_id,
            'quantity' => $request->quantity,
            'min_stock' => $request->min_stock,
            'max_stock' => $request->max_stock,
            'unit' => $request->unit,
            'keterangan' => $request->keterangan,
            'created_by' => Auth::id()
        ]);

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Inventory $inventory)
    {
        $user = Auth::user();
        
        // Check if user can view this inventory
        if (!$user->hasRole('super-admin') && $inventory->lokasi_id !== $user->id_lokasi) {
            abort(403, 'Anda tidak memiliki akses untuk melihat inventory ini.');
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
        if (!$user->hasRole('super-admin') && $inventory->lokasi_id !== $user->id_lokasi) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit inventory ini.');
        }

        // Get spareparts filtered by user location
        $sparepartsQuery = Sparepart::with(['merek', 'jenis', 'kelompok', 'supplier', 'satuan']);
        if (!$user->hasRole('super-admin')) {
            $sparepartsQuery->where('lokasi_id', $user->id_lokasi);
        }
        $spareparts = $sparepartsQuery->get();

        // Get locations
        $lokasiQuery = MasterDataLokasi::query();
        if (!$user->hasRole('super-admin')) {
            $lokasiQuery->where('id', $user->id_lokasi);
        }
        $lokasi = $lokasiQuery->get();

        return view('inventory.edit', compact('inventory', 'spareparts', 'lokasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inventory $inventory)
    {
        $user = Auth::user();
        
        // Check if user can update this inventory
        if (!$user->hasRole('super-admin') && $inventory->lokasi_id !== $user->id_lokasi) {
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
        if (!$user->hasRole('super-admin') && $inventory->lokasi_id !== $user->id_lokasi) {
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
        $availableItems = $query->available()->count();
        $lowStockItems = $query->lowStock()->count();
        $outOfStockItems = $query->outOfStock()->count();

        // Get low stock alerts
        $lowStockAlerts = $query->lowStock()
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

        $callback = function() use ($inventories) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Nomor Part',
                'Nama Part',
                'Lokasi',
                'Quantity',
                'Min Stock',
                'Max Stock',
                'Unit',
                'Status',
                'Keterangan'
            ]);

            foreach ($inventories as $inventory) {
                fputcsv($file, [
                    $inventory->sparepart->nomor_part,
                    $inventory->sparepart->nama_part,
                    $inventory->lokasi->lokasi_nama,
                    $inventory->quantity,
                    $inventory->min_stock,
                    $inventory->max_stock,
                    $inventory->unit,
                    $inventory->stock_status_text,
                    $inventory->keterangan
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
