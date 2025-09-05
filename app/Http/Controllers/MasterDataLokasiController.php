<?php

namespace App\Http\Controllers;

use App\Models\MasterDataLokasi;
use App\Models\Inventory;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MasterDataLokasiController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_lokasi|create_lokasi|edit_lokasi|delete_lokasi']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->middleware(['permission:view_lokasi']);
        $query = MasterDataLokasi::query();

        // Filter nama lokasi
        if ($request->filled('lokasi_nama')) {
            $query->where('lokasi_nama', 'like', '%' . $request->lokasi_nama . '%');
        }

        // Filter kota
        if ($request->filled('lokasi_kota')) {
            $query->where('lokasi_kota', 'like', '%' . $request->lokasi_kota . '%');
        }

        // Filter provinsi
        if ($request->filled('lokasi_provinsi')) {
            $query->where('lokasi_provinsi', 'like', '%' . $request->lokasi_provinsi . '%');
        }

        // Filter negara
        if ($request->filled('lokasi_negara')) {
            $query->where('lokasi_negara', 'like', '%' . $request->lokasi_negara . '%');
        }

        // Filter kode pos
        if ($request->filled('lokasi_kode_pos')) {
            $query->where('kode_pos', 'like', '%' . $request->lokasi_kode_pos . '%');
        }

        // Filter telepon
        if ($request->filled('lokasi_telepon')) {
            $query->where('lokasi_telepon', 'like', '%' . $request->lokasi_telepon . '%');
        }

        // Filter email
        if ($request->filled('lokasi_email')) {
            $query->where('lokasi_email', 'like', '%' . $request->lokasi_email . '%');
        }

        $locations = $query->latest()->paginate(10);
        return view('master.lokasi.index', compact('locations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->middleware(['permission:create_lokasi']);
        return view('master.lokasi.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->middleware(['permission:create_lokasi']);
        $validator = Validator::make($request->all(), [
            'lokasi_nama' => 'required|max:50',
            'lokasi_initial' => 'required|max:50',
            'lokasi_kota' => 'required|max:50',
            'kode_pos' => 'required|max:50',
            'lokasi_alamat' => 'required',
            'lokasi_provinsi' => 'required|max:255',
            'lokasi_negara' => 'required|max:255',
            'lokasi_telepon' => 'nullable|string|max:20',
            'lokasi_email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $validated = $request->all();
            $validated['lokasi_nama'] = strtoupper($validated['lokasi_nama']);
            $validated['created_by'] = auth()->id();
            
            // Create the location
            $newLocation = MasterDataLokasi::create($validated);
            
            // Generate inventory records for all spareparts from HO location
            $this->generateInventoryForNewLocation($newLocation->id);
            
            DB::commit();
            
            return redirect()->route('lokasi.index')
                ->with('success', 'Lokasi berhasil ditambahkan dan inventory telah digenerate otomatis.');
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error creating location and generating inventory: ' . $e->getMessage());
            
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat membuat lokasi. Silakan coba lagi.'])
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(MasterDataLokasi $lokasi)
    {
        $this->middleware(['permission:view_lokasi']);
        return view('master.lokasi.show', compact('lokasi'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(MasterDataLokasi $lokasi)
    {
        $this->middleware(['permission:edit_lokasi']);
        return view('master.lokasi.edit', compact('lokasi'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MasterDataLokasi $lokasi)
    {
        $this->middleware(['permission:edit_lokasi']);
        $validator = Validator::make($request->all(), [
            'lokasi_nama' => 'required|max:50',
            'lokasi_initial' => 'required|max:50',
            'lokasi_kota' => 'required|max:50',
            'kode_pos' => 'required|max:50',
            'lokasi_alamat' => 'required',
            'lokasi_provinsi' => 'required|max:255',
            'lokasi_negara' => 'required|max:255',
            'lokasi_telepon' => 'nullable|string|max:20',
            'lokasi_email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $validated = $request->all();
            $validated['lokasi_nama'] = strtoupper($validated['lokasi_nama']);
            $validated['updated_by'] = auth()->id();
            
            // Update the location
            $lokasi->update($validated);
            
            // Check and generate missing inventory for this location
            $this->generateMissingInventoryForLocation($lokasi->id);
            
            DB::commit();
            
            return redirect()->route('lokasi.index')
                ->with('success', 'Lokasi berhasil diperbarui dan inventory yang hilang telah digenerate.');
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error updating location and generating missing inventory: ' . $e->getMessage());
            
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui lokasi. Silakan coba lagi.'])
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(MasterDataLokasi $lokasi)
    {
        $this->middleware(['permission:delete_lokasi']);
        $lokasi->deleted_by = auth()->id();
        $lokasi->save();
        $lokasi->delete();
        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }

    /**
     * Generate inventory records for a new location based on HO location inventory
     *
     * @param int $newLocationId
     * @return void
     */
    private function generateInventoryForNewLocation($newLocationId)
    {
        try {
            // Get HO location ID
            $hoLocation = MasterDataLokasi::where('lokasi_initial', 'HO')->first();
            
            if (!$hoLocation) {
                throw new \Exception('HO location not found');
            }

            // Get all spareparts that have inventory in HO location
            $hoInventory = Inventory::where('lokasi_id', $hoLocation->id)
                ->with('sparepart')
                ->get();

            if ($hoInventory->isEmpty()) {
                Log::info("No inventory found in HO location for new location ID: {$newLocationId}");
                return;
            }

            $inventoryData = [];
            $currentUserId = auth()->id();

            foreach ($hoInventory as $hoItem) {
                // Check if inventory already exists for this sparepart in new location
                $existingInventory = Inventory::where('sparepart_id', $hoItem->sparepart_id)
                    ->where('lokasi_id', $newLocationId)
                    ->first();

                if (!$existingInventory) {
                    $inventoryData[] = [
                        'sparepart_id' => $hoItem->sparepart_id,
                        'lokasi_id' => $newLocationId,
                        'quantity' => 0, // Default quantity
                        'min_stock' => 5, // Default min stock
                        'max_stock' => 20, // Default max stock
                        'unit' => $hoItem->unit ?? 'PCS',
                        'keterangan' => 'Auto-generated for new location',
                        'created_by' => $currentUserId,
                        'updated_by' => $currentUserId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            if (!empty($inventoryData)) {
                // Bulk insert inventory records
                Inventory::insert($inventoryData);
                
                Log::info("Generated " . count($inventoryData) . " inventory records for new location ID: {$newLocationId}");
            }

        } catch (\Exception $e) {
            Log::error("Error generating inventory for new location {$newLocationId}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate missing inventory records for an existing location based on HO location inventory
     * Only generates inventory for spareparts that don't already exist in the location
     *
     * @param int $locationId
     * @return void
     */
    private function generateMissingInventoryForLocation($locationId)
    {
        try {
            // Get HO location ID
            $hoLocation = MasterDataLokasi::where('lokasi_initial', 'HO')->first();
            
            if (!$hoLocation) {
                throw new \Exception('HO location not found');
            }

            // Get all spareparts that have inventory in HO location
            $hoInventory = Inventory::where('lokasi_id', $hoLocation->id)
                ->with('sparepart')
                ->get();

            if ($hoInventory->isEmpty()) {
                Log::info("No inventory found in HO location for location ID: {$locationId}");
                return;
            }

            // Get existing inventory for this location
            $existingInventory = Inventory::where('lokasi_id', $locationId)
                ->pluck('sparepart_id')
                ->toArray();

            $inventoryData = [];
            $currentUserId = auth()->id();
            $generatedCount = 0;

            foreach ($hoInventory as $hoItem) {
                // Only generate if inventory doesn't exist for this sparepart in this location
                if (!in_array($hoItem->sparepart_id, $existingInventory)) {
                    $inventoryData[] = [
                        'sparepart_id' => $hoItem->sparepart_id,
                        'lokasi_id' => $locationId,
                        'quantity' => 0, // Default quantity
                        'min_stock' => 5, // Default min stock
                        'max_stock' => 20, // Default max stock
                        'unit' => $hoItem->unit ?? 'PCS',
                        'keterangan' => 'Auto-generated for existing location',
                        'created_by' => $currentUserId,
                        'updated_by' => $currentUserId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $generatedCount++;
                }
            }

            if (!empty($inventoryData)) {
                // Bulk insert inventory records
                Inventory::insert($inventoryData);
                
                Log::info("Generated {$generatedCount} missing inventory records for location ID: {$locationId}");
            } else {
                Log::info("No missing inventory to generate for location ID: {$locationId} - all spareparts already have inventory");
            }

        } catch (\Exception $e) {
            Log::error("Error generating missing inventory for location {$locationId}: " . $e->getMessage());
            throw $e;
        }
    }
}
