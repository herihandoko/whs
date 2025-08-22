<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ItemGroup;
use App\Models\MasterSatuan;
use App\Models\Sparepart;
use App\Models\StockOut;
use App\Models\StockOutItem;
use App\Models\Inventory;
use App\Models\MasterDataLokasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StockOutController extends Controller
{
    /**
     * Generate GI Number
     */
    private function generateGINumber()
    {
        $year = date('y');
        $currentUser = auth()->user();
        
        // Get user's location initial
        $lokasiInitial = 'ADG'; // Default fallback
        if ($currentUser && $currentUser->id_lokasi) {
            $lokasi = MasterDataLokasi::find($currentUser->id_lokasi);
            if ($lokasi && $lokasi->lokasi_initial) {
                $lokasiInitial = $lokasi->lokasi_initial;
            }
        }
        
        // Get last GI for current year and location
        $lastGI = StockOut::whereYear('created_at', date('Y'))
                          ->where('lokasi_id', $currentUser ? $currentUser->id_lokasi : null)
                          ->orderBy('id', 'desc')
                          ->first();
        
        $sequence = 1;
        if ($lastGI && $lastGI->nomor_barang_keluar) {
            // Extract sequence number from existing GI number
            $parts = explode('/', $lastGI->nomor_barang_keluar);
            if (count($parts) >= 1) {
                $sequence = intval($parts[0]) + 1;
            }
        }
        
        return sprintf('%04d/GI-%s/%s/%s', $sequence, $lokasiInitial, $this->getRomanMonth(), $year);
    }
    
    /**
     * Get current month in Roman numerals
     */
    private function getRomanMonth()
    {
        $month = date('n');
        $romans = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $romans[$month] ?? 'I';
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = StockOut::with(['creator', 'lokasi']);
        if ($request->filled('nomor_transaksi')) {
            $query->where('nomor_transaksi', 'like', '%' . $request->nomor_transaksi . '%');
        }
        if ($request->filled('nomor_barang_keluar')) {
            $query->where('nomor_barang_keluar', 'like', '%' . $request->nomor_barang_keluar . '%');
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $stockOuts = $query->orderByDesc('tanggal')->paginate(20);
        $kelompoks = ItemGroup::orderBy('name')->get();
        $statusLabels = StockOut::getStatusLabels();
        return view('stock-out.index', compact('stockOuts', 'kelompoks', 'statusLabels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelompoks = ItemGroup::orderBy('name')->get();
        $user = Auth::user();
        $lokasiId = $user->id_lokasi;
        
        // Get Work Orders that can be used for Stock Out (approved and have stock)
        $workOrders = \App\Models\PermohonanBarang::with(['details.sparepart.satuan', 'lokasi'])
            ->where('status', \App\Models\PermohonanBarang::STATUS_APPROVED)
            ->where('lokasi_id', $lokasiId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->filter(function($wo) use ($lokasiId) {
                // Check if all items in WO have stock
                foreach ($wo->details as $detail) {
                    $inventory = \App\Models\Inventory::where('sparepart_id', $detail->sparepart_id)
                        ->where('lokasi_id', $lokasiId)
                        ->first();
                    
                    if (!$inventory || $inventory->quantity < $detail->jumlah_permintaan) {
                        return false;
                    }
                }
                return true;
            });
        
        // Get spareparts with inventory for current location (for manual input)
        $spareparts = Sparepart::with(['jenisBarang', 'satuan', 'inventory' => function($q) use ($lokasiId) {
            $q->where('lokasi_id', $lokasiId);
        }])
        ->whereHas('inventory', function($q) use ($lokasiId) {
            $q->where('lokasi_id', $lokasiId)
              ->where('quantity', '>', 0);
        })
        ->orderBy('nama_part')
        ->get();
        
        // Get units for the current location (same as WO)
        $units = \App\Models\MasterUnit::with(['brand', 'jenisUnit'])
            ->orderBy('nama_unit')
            ->get();
        
        $lokasi = MasterDataLokasi::find($user->id_lokasi);
        $nomorBarangKeluar = $this->generateGINumber();
        $satuan = MasterSatuan::orderBy('nama_satuan')->get();
        

        
        return view('stock-out.create', compact('kelompoks', 'spareparts', 'workOrders', 'lokasi', 'nomorBarangKeluar', 'satuan', 'units'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Log::info('StockOut store called', [
            'request_data' => $request->all(),
            'user_id' => Auth::id()
        ]);

        $request->validate([
            'tanggal' => 'required|date',
            'unit_id' => 'required|exists:master_unit,kode_unit',
            'nomor_barang_keluar' => 'required|string|max:50|unique:stock_outs,nomor_barang_keluar',
            'keterangan' => 'nullable|string',
            'action_type' => 'nullable|in:save,submit',
            'items' => 'required|array|min:1',
            'items.*.sparepart_id' => 'required|exists:master_sparepart,id',
            'items.*.satuan_id' => 'required|exists:master_satuan,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $lokasiId = $user->id_lokasi;
        $actionType = $request->input('action_type', 'save');
        $status = ($actionType === 'submit') ? StockOut::STATUS_APPROVED : StockOut::STATUS_DRAFT; // Langsung approved jika submit

        DB::beginTransaction();
        try {
            // Get unit by kode_unit
            $unit = \App\Models\MasterUnit::where('kode_unit', $request->unit_id)->first();
            if (!$unit) {
                throw new \Exception('Unit tidak ditemukan');
            }
            
            $stockOut = StockOut::create([
                'nomor_transaksi' => 'SO-' . date('YmdHis'),
                'nomor_barang_keluar' => $request->nomor_barang_keluar,
                'tanggal' => $request->tanggal,
                'unit_id' => $unit->id,
                'kelompok_id' => null, // Tidak lagi menggunakan kelompok
                'lokasi_id' => $lokasiId,
                'keterangan' => $request->keterangan,
                'status' => $status,
                'created_by' => $user->id,
            ]);

            // Proses items
            foreach ($request->items as $item) {
                $sparepartId = $item['sparepart_id'];
                $qty = (int) $item['qty'];
                
                if ($qty > 0) {
                    // Cek dan kurangi stok langsung jika status approved
                    if ($status === StockOut::STATUS_APPROVED) {
                        Log::info('Processing stock reduction for StockOut', [
                            'stock_out_id' => $stockOut->id,
                            'sparepart_id' => $sparepartId,
                            'lokasi_id' => $lokasiId,
                            'qty' => $qty
                        ]);
                        
                        $inventory = Inventory::where('sparepart_id', $sparepartId)
                            ->where('lokasi_id', $lokasiId)
                            ->first();
                        
                        if (!$inventory) {
                            throw new \Exception('Inventory tidak ditemukan untuk sparepart: ' . $sparepartId . ' di lokasi: ' . $lokasiId);
                        }
                        
                        if ($inventory->quantity < $qty) {
                            throw new \Exception('Stok tidak cukup untuk sparepart: ' . $sparepartId . '. Tersedia: ' . $inventory->quantity . ', Dibutuhkan: ' . $qty);
                        }
                        
                        Log::info('Before stock reduction', [
                            'inventory_id' => $inventory->id,
                            'current_quantity' => $inventory->quantity,
                            'reduction_qty' => $qty
                        ]);
                        
                        // Langsung kurangi stok saat submit
                        $inventory->reduceStock($qty, 'Barang keluar: ' . $stockOut->nomor_barang_keluar);
                        
                        Log::info('After stock reduction', [
                            'inventory_id' => $inventory->id,
                            'new_quantity' => $inventory->quantity
                        ]);
                    }
                    
                    StockOutItem::create([
                        'stock_out_id' => $stockOut->id,
                        'sparepart_id' => $sparepartId,
                        'satuan_id' => $item['satuan_id'] ?? null,
                        'qty' => $qty,
                        'is_interchange' => false,
                        'keterangan' => $item['keterangan'] ?? null
                    ]);
                }
            }

            DB::commit();
            
            $message = ($status === StockOut::STATUS_APPROVED) 
                ? 'Transaksi barang keluar berhasil disubmit dan stok telah berkurang.' 
                : 'Transaksi barang keluar berhasil disimpan sebagai draft.';
                
            return redirect()->route('stock-outs.index')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $stockOut = StockOut::with(['creator', 'lokasi', 'unit', 'items.sparepart.jenisBarang', 'items.satuan'])->findOrFail($id);
        return view('stock-out.show', compact('stockOut'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $stockOut = StockOut::with(['items.sparepart.jenisBarang', 'items.satuan', 'unit'])->findOrFail($id);
        $kelompoks = ItemGroup::orderBy('name')->get();
        $user = Auth::user();
        $lokasiId = $user->id_lokasi;
        
        // Get spareparts with inventory for current location
        $spareparts = Sparepart::with(['jenisBarang', 'satuan', 'inventory' => function($q) use ($lokasiId) {
            $q->where('lokasi_id', $lokasiId);
        }])
        ->whereHas('inventory', function($q) use ($lokasiId) {
            $q->where('lokasi_id', $lokasiId)
              ->where('quantity', '>', 0);
        })
        ->orderBy('nama_part')
        ->get();
        
        // Get units for the current location (same as create)
        $units = \App\Models\MasterUnit::with(['brand', 'jenisUnit'])
            ->orderBy('nama_unit')
            ->get();
        
        $lokasi = MasterDataLokasi::find($user->id_lokasi);
        $satuan = MasterSatuan::orderBy('nama_satuan')->get();
        
        return view('stock-out.edit', compact('stockOut', 'kelompoks', 'spareparts', 'lokasi', 'satuan', 'units'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'unit_id' => 'required|exists:master_unit,kode_unit',
            'nomor_barang_keluar' => 'required|string|max:50|unique:stock_outs,nomor_barang_keluar,' . $id,
            'keterangan' => 'nullable|string',
            'action_type' => 'nullable|in:update,submit',
            'items' => 'required|array|min:1',
            'items.*.sparepart_id' => 'required|exists:master_sparepart,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $stockOut = StockOut::findOrFail($id);
        $user = Auth::user();
        $lokasiId = $user->id_lokasi;
        $actionType = $request->input('action_type', 'update');
        $status = ($actionType === 'submit') ? StockOut::STATUS_APPROVED : $stockOut->status; // Langsung approved jika submit

        // Jika status berubah dari draft ke approved, cek dan kurangi stok
        if ($stockOut->status === StockOut::STATUS_DRAFT && $status === StockOut::STATUS_APPROVED) {
            foreach ($request->items as $item) {
                $sparepartId = $item['sparepart_id'];
                $qty = (int) $item['qty'];
                
                $inventory = Inventory::where('sparepart_id', $sparepartId)
                    ->where('lokasi_id', $lokasiId)
                    ->first();
                
                if (!$inventory || $inventory->quantity < $qty) {
                    return redirect()->back()->withInput()->withErrors(['error' => 'Stok tidak cukup untuk sparepart: ' . $sparepartId]);
                }
            }
        }

        DB::beginTransaction();
        try {
            // Get unit by kode_unit
            $unit = \App\Models\MasterUnit::where('kode_unit', $request->unit_id)->first();
            if (!$unit) {
                throw new \Exception('Unit tidak ditemukan');
            }
            
            $stockOut->update([
                'nomor_barang_keluar' => $request->nomor_barang_keluar,
                'tanggal' => $request->tanggal,
                'unit_id' => $unit->id,
                'keterangan' => $request->keterangan,
                'status' => $status,
            ]);

            // Hapus items lama
            $stockOut->items()->delete();

            // Proses items baru
            foreach ($request->items as $item) {
                $sparepartId = $item['sparepart_id'];
                $qty = (int) $item['qty'];
                
                if ($qty > 0) {
                    // Cek dan kurangi stok jika status berubah ke approved
                    if ($stockOut->status === StockOut::STATUS_DRAFT && $status === StockOut::STATUS_APPROVED) {
                        Log::info('Processing stock reduction for StockOut update', [
                            'stock_out_id' => $stockOut->id,
                            'sparepart_id' => $sparepartId,
                            'lokasi_id' => $lokasiId,
                            'qty' => $qty,
                            'old_status' => $stockOut->status,
                            'new_status' => $status
                        ]);
                        
                        $inventory = Inventory::where('sparepart_id', $sparepartId)
                            ->where('lokasi_id', $lokasiId)
                            ->first();
                        
                        if (!$inventory) {
                            throw new \Exception('Inventory tidak ditemukan untuk sparepart: ' . $sparepartId . ' di lokasi: ' . $lokasiId);
                        }
                        
                        if ($inventory->quantity < $qty) {
                            throw new \Exception('Stok tidak cukup untuk sparepart: ' . $sparepartId . '. Tersedia: ' . $inventory->quantity . ', Dibutuhkan: ' . $qty);
                        }
                        
                        Log::info('Before stock reduction (update)', [
                            'inventory_id' => $inventory->id,
                            'current_quantity' => $inventory->quantity,
                            'reduction_qty' => $qty
                        ]);
                        
                        // Langsung kurangi stok saat submit
                        $inventory->reduceStock($qty, 'Barang keluar: ' . $stockOut->nomor_barang_keluar);
                        
                        Log::info('After stock reduction (update)', [
                            'inventory_id' => $inventory->id,
                            'new_quantity' => $inventory->quantity
                        ]);
                    }
                    
                    StockOutItem::create([
                        'stock_out_id' => $stockOut->id,
                        'sparepart_id' => $sparepartId,
                        'satuan_id' => $item['satuan_id'] ?? null,
                        'qty' => $qty,
                        'is_interchange' => false,
                        'keterangan' => $item['keterangan'] ?? null
                    ]);
                }
            }

            DB::commit();
            
            $message = ($status === StockOut::STATUS_APPROVED) 
                ? 'Transaksi barang keluar berhasil disubmit dan stok telah berkurang.' 
                : 'Transaksi barang keluar berhasil diperbarui.';
                
            return redirect()->route('stock-outs.index')->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $stockOut = StockOut::findOrFail($id);
        
        if ($stockOut->status !== StockOut::STATUS_DRAFT) {
            return redirect()->back()->with('error', 'Hanya transaksi draft yang dapat dihapus.');
        }
        
        DB::beginTransaction();
        try {
            $stockOut->items()->delete();
            $stockOut->delete();
            DB::commit();
            return redirect()->route('stock-outs.index')->with('success', 'Transaksi barang keluar berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }



    /**
     * Submit stock out (change from draft to approved)
     */
    public function submit(StockOut $stockOut)
    {
        if (!$stockOut->canBeSubmitted()) {
            return redirect()->back()->with('error', 'Transaksi tidak dapat disubmit.');
        }
        
        $user = Auth::user();
        $lokasiId = $user->id_lokasi;
        
        DB::beginTransaction();
        try {
            // Update status to approved
            $stockOut->update(['status' => StockOut::STATUS_APPROVED]);
            
            // Reduce stock for each item
            foreach ($stockOut->items as $item) {
                Log::info('Processing stock reduction for StockOut submit', [
                    'stock_out_id' => $stockOut->id,
                    'sparepart_id' => $item->sparepart_id,
                    'lokasi_id' => $lokasiId,
                    'qty' => $item->qty
                ]);
                
                $inventory = Inventory::where('sparepart_id', $item->sparepart_id)
                    ->where('lokasi_id', $lokasiId)
                    ->first();
                
                if (!$inventory) {
                    throw new \Exception('Inventory tidak ditemukan untuk sparepart: ' . $item->sparepart->nomor_part . ' di lokasi: ' . $lokasiId);
                }
                
                if ($inventory->quantity < $item->qty) {
                    throw new \Exception('Stok tidak cukup untuk sparepart: ' . $item->sparepart->nomor_part . '. Tersedia: ' . $inventory->quantity . ', Dibutuhkan: ' . $item->qty);
                }
                
                Log::info('Before stock reduction (submit)', [
                    'inventory_id' => $inventory->id,
                    'current_quantity' => $inventory->quantity,
                    'reduction_qty' => $item->qty
                ]);
                
                // Reduce stock
                $inventory->reduceStock($item->qty, 'Barang keluar: ' . $stockOut->nomor_barang_keluar);
                
                Log::info('After stock reduction (submit)', [
                    'inventory_id' => $inventory->id,
                    'new_quantity' => $inventory->quantity
                ]);
            }
            
            DB::commit();
            return redirect()->back()->with('success', 'Transaksi barang keluar berhasil disubmit dan stok telah berkurang.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error submitting StockOut: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal submit transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Cancel stock out
     */
    public function cancel(Request $request, StockOut $stockOut)
    {
        $request->validate([
            'cancellation_reason' => 'required|string|max:500'
        ]);
        
        if (!$stockOut->canBeCancelled()) {
            return redirect()->back()->with('error', 'Transaksi tidak dapat dibatalkan.');
        }
        
        $stockOut->update([
            'status' => StockOut::STATUS_CANCELLED,
            'keterangan' => $request->cancellation_reason
        ]);
        
        return redirect()->back()->with('success', 'Transaksi barang keluar berhasil dibatalkan.');
    }

    /**
     * Get sparepart list for AJAX
     */
    public function sparepartList($kelompokId)
    {
        $spareparts = Sparepart::where('kelompok_id', $kelompokId)
            ->with(['jenisBarang', 'satuan'])
            ->get();
        
        return view('stock-out.partials.sparepart-list', compact('spareparts'));
    }

    /**
     * Get Work Order details for Stock Out
     */
    public function getWODetails($id)
    {
        try {
            $workOrder = \App\Models\PermohonanBarang::with(['details.sparepart.satuan', 'lokasi'])
                ->where('status', \App\Models\PermohonanBarang::STATUS_APPROVED)
                ->findOrFail($id);

            $user = Auth::user();
            $lokasiId = $user->id_lokasi;

            // Check if all items have stock
            $details = [];
            foreach ($workOrder->details as $detail) {
                $inventory = \App\Models\Inventory::where('sparepart_id', $detail->sparepart_id)
                    ->where('lokasi_id', $lokasiId)
                    ->first();
                
                $stockAvailable = $inventory ? $inventory->quantity : 0;
                
                $details[] = [
                    'id' => $detail->id,
                    'sparepart_id' => $detail->sparepart_id,
                    'sparepart' => $detail->sparepart,
                    'nomor_part' => $detail->nomor_part,
                    'nama_part' => $detail->nama_part,
                    'satuan_id' => $detail->satuan_id,
                    'satuan' => $detail->satuan,
                    'jumlah_permintaan' => $detail->jumlah_permintaan,
                    'stock_available' => $stockAvailable,
                    'keterangan' => $detail->keterangan,
                ];
            }

            $response = [
                'id' => $workOrder->id,
                'nomor_permohonan' => $workOrder->nomor_permohonan,
                'unit_name' => $workOrder->unit_name,
                'keperluan' => $workOrder->keperluan,
                'details' => $details
            ];

            return response()->json([
                'success' => true,
                'data' => $response
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search spareparts for AJAX
     */
    public function searchSpareparts(Request $request)
    {
        try {
            $query = $request->get('q');
            $user = Auth::user();
            $lokasiId = $user->id_lokasi;
            
            if (!$query || strlen($query) < 2) {
                return response()->json([]);
            }
            
            // Cek apakah ada sparepart dengan query ini
            $spareparts = Sparepart::with(['jenisBarang', 'satuan'])
                ->where(function($q) use ($query) {
                    $q->where('nomor_part', 'like', '%' . $query . '%')
                      ->orWhere('nama_part', 'like', '%' . $query . '%');
                })
                ->limit(10)
                ->get();
            
            // Filter yang punya inventory di lokasi user
            $result = [];
            foreach ($spareparts as $sparepart) {
                $inventory = Inventory::where('sparepart_id', $sparepart->id)
                    ->where('lokasi_id', $lokasiId)
                    ->where('quantity', '>', 0)
                    ->first();
                
                if ($inventory) {
                    $result[] = [
                        'id' => $sparepart->id,
                        'nomor_part' => $sparepart->nomor_part,
                        'nama_part' => $sparepart->nama_part,
                        'jenis_barang' => $sparepart->jenisBarang ? [
                            'id' => $sparepart->jenisBarang->id,
                            'nama_jenis' => $sparepart->jenisBarang->nama_jenis
                        ] : null,
                        'satuan' => $sparepart->satuan ? [
                            'id' => $sparepart->satuan->id,
                            'nama_satuan' => $sparepart->satuan->nama_satuan
                        ] : null,
                        'inventory' => [
                            'quantity' => $inventory->quantity
                        ]
                    ];
                }
            }
            
            return response()->json($result);
            
        } catch (\Exception $e) {
            Log::error('Error in searchSpareparts: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Terjadi kesalahan saat mencari sparepart: ' . $e->getMessage()], 500);
        }
    }
}
