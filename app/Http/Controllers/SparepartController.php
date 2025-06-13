<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\MasterMerek;
use App\Models\MasterJenisBarang;
use App\Models\MasterKelompok;
use App\Models\MasterSupplier;
use App\Models\MasterSatuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SparepartController extends Controller
{
    public function index(Request $request)
    {
        $query = Sparepart::with(['merek', 'jenis', 'kelompok', 'supplier', 'satuan']);

        // Filter by nomor_part
        if ($request->has('nomor_part')) {
            $query->where('nomor_part', 'like', '%' . $request->nomor_part . '%');
        }

        // Filter by nama_part
        if ($request->has('nama_part')) {
            $query->where('nama_part', 'like', '%' . $request->nama_part . '%');
        }

        // Filter by merek
        if ($request->has('merek_id')) {
            $query->where('merek_id', $request->merek_id);
        }

        // Filter by jenis
        if ($request->has('jenis_id')) {
            $query->where('jenis_id', $request->jenis_id);
        }

        // Filter by kelompok
        if ($request->has('kelompok_id')) {
            $query->where('kelompok_id', $request->kelompok_id);
        }

        // Filter by supplier
        if ($request->has('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter by satuan
        if ($request->has('satuan_id')) {
            $query->where('satuan_id', $request->satuan_id);
        }

        $spareparts = $query->paginate(10);
        $mereks = MasterMerek::all();
        $jenisBarangs = MasterJenisBarang::all();
        $kelompoks = MasterKelompok::all();
        $suppliers = MasterSupplier::all();
        $satuans = MasterSatuan::all();

        return view('sparepart.index', compact('spareparts', 'mereks', 'jenisBarangs', 'kelompoks', 'suppliers', 'satuans'));
    }

    public function create()
    {
        $mereks = MasterMerek::all();
        $jenisBarangs = MasterJenisBarang::all();
        $kelompoks = MasterKelompok::all();
        $suppliers = MasterSupplier::all();
        $satuans = MasterSatuan::all();

        return view('sparepart.create', compact('mereks', 'jenisBarangs', 'kelompoks', 'suppliers', 'satuans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_part' => 'required|unique:master_sparepart,nomor_part',
            'nama_part' => 'required',
            'merek_id' => 'required|exists:master_merek,id',
            'jenis_id' => 'required|exists:master_jenis_barang,id',
            'kelompok_id' => 'required|exists:master_kelompok,id',
            'supplier_id' => 'required|exists:master_supplier,id',
            'satuan_id' => 'required|exists:master_satuan,id',
            'peringatan_stock' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $sparepart = new Sparepart($request->all());
            $sparepart->created_by = Auth::id();
            $sparepart->save();

            DB::commit();
            return redirect()->route('sparepart.index')->with('success', 'Sparepart berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit(Sparepart $sparepart)
    {
        $mereks = MasterMerek::all();
        $jenisBarangs = MasterJenisBarang::all();
        $kelompoks = MasterKelompok::all();
        $suppliers = MasterSupplier::all();
        $satuans = MasterSatuan::all();

        return view('sparepart.edit', compact('sparepart', 'mereks', 'jenisBarangs', 'kelompoks', 'suppliers', 'satuans'));
    }

    public function update(Request $request, Sparepart $sparepart)
    {
        $request->validate([
            'nomor_part' => 'required|unique:master_sparepart,nomor_part,' . $sparepart->id,
            'nama_part' => 'required',
            'merek_id' => 'required|exists:master_merek,id',
            'jenis_id' => 'required|exists:master_jenis_barang,id',
            'kelompok_id' => 'required|exists:master_kelompok,id',
            'supplier_id' => 'required|exists:master_supplier,id',
            'satuan_id' => 'required|exists:master_satuan,id',
            'peringatan_stock' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $sparepart->update($request->all());
            $sparepart->updated_by = Auth::id();
            $sparepart->save();

            DB::commit();
            return redirect()->route('sparepart.index')->with('success', 'Sparepart berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(Sparepart $sparepart)
    {
        DB::beginTransaction();
        try {
            $sparepart->deleted_by = Auth::id();
            $sparepart->save();
            $sparepart->delete();

            DB::commit();
            return redirect()->route('sparepart.index')->with('success', 'Sparepart berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
} 