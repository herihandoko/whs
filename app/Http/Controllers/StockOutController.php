<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ItemGroup;
use App\Models\Sparepart;
use App\Models\StockOut;
use App\Models\StockOutItem;
use App\Models\Inventory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockOutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = StockOut::with(['kelompok', 'creator']);
        if ($request->filled('nomor_transaksi')) {
            $query->where('nomor_transaksi', 'like', '%' . $request->nomor_transaksi . '%');
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }
        if ($request->filled('kelompok_id')) {
            $query->where('kelompok_id', $request->kelompok_id);
        }
        $stockOuts = $query->orderByDesc('tanggal')->paginate(20);
        $kelompoks = ItemGroup::orderBy('name')->get();
        return view('stock-out.index', compact('stockOuts', 'kelompoks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelompoks = ItemGroup::orderBy('name')->get();
        return view('stock-out.create', compact('kelompoks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelompok_id' => 'required|exists:item_groups,id',
        ]);
        $qty = $request->input('qty', []);
        $interchangeQty = $request->input('interchange_qty', []);
        $user = Auth::user();
        $lokasiId = $user->id_lokasi;

        DB::beginTransaction();
        try {
            $stockOut = StockOut::create([
                'nomor_transaksi' => 'SO-' . date('YmdHis'),
                'tanggal' => now(),
                'kelompok_id' => $request->kelompok_id,
                'keterangan' => $request->keterangan,
                'created_by' => $user->id,
            ]);

            // Proses sparepart utama
            foreach ($qty as $sparepartId => $jumlah) {
                $jumlah = (int) $jumlah;
                if ($jumlah > 0) {
                    $inventory = Inventory::where('sparepart_id', $sparepartId)->where('lokasi_id', $lokasiId)->first();
                    if ($inventory && $inventory->quantity >= $jumlah) {
                        $inventory->reduceStock($jumlah, 'Barang keluar SO');
                        StockOutItem::create([
                            'stock_out_id' => $stockOut->id,
                            'sparepart_id' => $sparepartId,
                            'qty' => $jumlah,
                            'is_interchange' => false,
                            'keterangan' => null
                        ]);
                    } else {
                        throw new \Exception('Stok tidak cukup untuk sparepart utama.');
                    }
                }
            }

            // Proses sparepart interchange
            foreach ($interchangeQty as $utamaId => $list) {
                foreach ($list as $interchangeId => $jumlah) {
                    $jumlah = (int) $jumlah;
                    if ($jumlah > 0) {
                        $inventory = Inventory::where('sparepart_id', $interchangeId)->where('lokasi_id', $lokasiId)->first();
                        if ($inventory && $inventory->quantity >= $jumlah) {
                            $inventory->reduceStock($jumlah, 'Barang keluar SO (interchange)');
                            StockOutItem::create([
                                'stock_out_id' => $stockOut->id,
                                'sparepart_id' => $interchangeId,
                                'qty' => $jumlah,
                                'is_interchange' => true,
                                'keterangan' => 'Interchange untuk ' . $utamaId
                            ]);
                        } else {
                            throw new \Exception('Stok tidak cukup untuk sparepart interchange.');
                        }
                    }
                }
            }

            DB::commit();
            return redirect()->route('stock-outs.create')->with('success', 'Transaksi barang keluar berhasil disimpan.');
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
        $stockOut = StockOut::with(['kelompok', 'creator', 'items.sparepart'])->findOrFail($id);
        return view('stock-out.show', compact('stockOut'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $stockOut = StockOut::with(['kelompok', 'items.sparepart'])->findOrFail($id);
        $kelompoks = ItemGroup::orderBy('name')->get();
        return view('stock-out.edit', compact('stockOut', 'kelompoks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'kelompok_id' => 'required|exists:item_groups,id',
        ]);
        $qty = $request->input('qty', []);
        $interchangeQty = $request->input('interchange_qty', []);
        $user = Auth::user();
        $lokasiId = $user->id_lokasi;

        DB::beginTransaction();
        try {
            $stockOut = StockOut::findOrFail($id);
            $stockOut->update([
                'kelompok_id' => $request->kelompok_id,
                'keterangan' => $request->keterangan,
            ]);

            // Kembalikan stok lama
            foreach ($stockOut->items as $item) {
                $inventory = Inventory::where('sparepart_id', $item->sparepart_id)->where('lokasi_id', $lokasiId)->first();
                if ($inventory) {
                    $inventory->addStock($item->qty, 'Revert edit Stock Out');
                }
            }
            // Hapus item lama
            $stockOut->items()->delete();

            // Simpan item baru (sama seperti store)
            foreach ($qty as $sparepartId => $jumlah) {
                $jumlah = (int) $jumlah;
                if ($jumlah > 0) {
                    $inventory = Inventory::where('sparepart_id', $sparepartId)->where('lokasi_id', $lokasiId)->first();
                    if ($inventory && $inventory->quantity >= $jumlah) {
                        $inventory->reduceStock($jumlah, 'Barang keluar SO (edit)');
                        StockOutItem::create([
                            'stock_out_id' => $stockOut->id,
                            'sparepart_id' => $sparepartId,
                            'qty' => $jumlah,
                            'is_interchange' => false,
                            'keterangan' => null
                        ]);
                    } else {
                        throw new \Exception('Stok tidak cukup untuk sparepart utama.');
                    }
                }
            }
            foreach ($interchangeQty as $utamaId => $list) {
                foreach ($list as $interchangeId => $jumlah) {
                    $jumlah = (int) $jumlah;
                    if ($jumlah > 0) {
                        $inventory = Inventory::where('sparepart_id', $interchangeId)->where('lokasi_id', $lokasiId)->first();
                        if ($inventory && $inventory->quantity >= $jumlah) {
                            $inventory->reduceStock($jumlah, 'Barang keluar SO (edit, interchange)');
                            StockOutItem::create([
                                'stock_out_id' => $stockOut->id,
                                'sparepart_id' => $interchangeId,
                                'qty' => $jumlah,
                                'is_interchange' => true,
                                'keterangan' => 'Interchange untuk ' . $utamaId
                            ]);
                        } else {
                            throw new \Exception('Stok tidak cukup untuk sparepart interchange.');
                        }
                    }
                }
            }
            DB::commit();
            return redirect()->route('stock-outs.index')->with('success', 'Transaksi barang keluar berhasil diupdate.');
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
        $user = Auth::user();
        $lokasiId = $user->id_lokasi;
        DB::beginTransaction();
        try {
            $stockOut = StockOut::with('items')->findOrFail($id);
            // Kembalikan stok
            foreach ($stockOut->items as $item) {
                $inventory = Inventory::where('sparepart_id', $item->sparepart_id)->where('lokasi_id', $lokasiId)->first();
                if ($inventory) {
                    $inventory->addStock($item->qty, 'Revert delete Stock Out');
                }
            }
            $stockOut->items()->delete();
            $stockOut->delete();
            DB::commit();
            return redirect()->route('stock-outs.index')->with('success', 'Transaksi barang keluar berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    // Endpoint AJAX untuk menampilkan daftar sparepart utama + stok + interchange
    public function sparepartList($kelompokId)
    {
        $kelompok = ItemGroup::with(['items.sparepart.interchanges'])->findOrFail($kelompokId);
        $spareparts = $kelompok->items->map(function($item) {
            $sparepart = $item->sparepart;
            $sparepart->current_stock = $sparepart->getCurrentStockAttribute();
            return $sparepart;
        });
        return view('stock-out.partials.sparepart-list', compact('spareparts'))->render();
    }
}
