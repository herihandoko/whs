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
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SparepartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->middleware(['permission:view_spare_part']);

        $query = Sparepart::with(['merek', 'jenis', 'kelompok', 'supplier', 'satuan', 'lokasi'])
            ->byLokasi(); // Filter by current user's location

        // Filter by nomor_part
        if ($request->has('nomor_part') && $request->nomor_part !== null) {
            $query->where('nomor_part', 'like', '%' . $request->nomor_part . '%');
        }

        // Filter by nama_part
        if ($request->has('nama_part') && $request->nama_part !== null) {
            $query->where('nama_part', 'like', '%' . $request->nama_part . '%');
        }

        // Filter by merek
        if ($request->has('merek_id') && $request->merek_id !== null) {
            $query->where('merek_id', $request->merek_id);
        }

        // Filter by jenis
        if ($request->has('jenis_id') && $request->jenis_id !== null) {
            $query->where('jenis_id', $request->jenis_id);
        }

        // Filter by kelompok
        if ($request->has('kelompok_id') && $request->kelompok_id !== null) {
            $query->where('kelompok_id', $request->kelompok_id);
        }

        // Filter by supplier
        if ($request->has('supplier_id') && $request->supplier_id !== null) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter by satuan
        if ($request->has('satuan_id') && $request->satuan_id !== null) {
            $query->where('satuan_id', $request->satuan_id);
        }

        $spareparts = $query->latest()->paginate(10);
        $mereks = MasterMerek::all();
        $jenisBarangs = MasterJenisBarang::all();
        $kelompoks = MasterKelompok::all();
        $suppliers = MasterSupplier::all();
        $satuans = MasterSatuan::all();

        return view('sparepart.index', compact('spareparts', 'mereks', 'jenisBarangs', 'kelompoks', 'suppliers', 'satuans'));
    }

    public function create()
    {
        $this->middleware(['permission:create_spare_part']);
        $mereks = MasterMerek::all();
        $jenisBarangs = MasterJenisBarang::all();
        $kelompoks = MasterKelompok::all();
        $suppliers = MasterSupplier::all();
        $satuans = MasterSatuan::all();

        return view('sparepart.create', compact('mereks', 'jenisBarangs', 'kelompoks', 'suppliers', 'satuans'));
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_spare_part']);
        
        $request->validate([
            'nomor_part' => [
                'required',
                'max:50',
                Rule::unique('master_sparepart', 'nomor_part')->whereNull('deleted_at')
            ],
            'nama_part' => [
                'required',
                'max:100',
                Rule::unique('master_sparepart', 'nama_part')->whereNull('deleted_at')
            ],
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
            $sparepart->lokasi_id = Auth::user()->id_lokasi; // Set current user's location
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
        $this->middleware(['permission:edit_spare_part']);
        $mereks = MasterMerek::all();
        $jenisBarangs = MasterJenisBarang::all();
        $kelompoks = MasterKelompok::all();
        $suppliers = MasterSupplier::all();
        $satuans = MasterSatuan::all();

        return view('sparepart.edit', compact('sparepart', 'mereks', 'jenisBarangs', 'kelompoks', 'suppliers', 'satuans'));
    }

    public function update(Request $request, Sparepart $sparepart)
    {
        $this->middleware(['permission:edit_spare_part']);
        
        $request->validate([
            'nomor_part' => [
                'required',
                'max:50',
                Rule::unique('master_sparepart', 'nomor_part')
                    ->whereNull('deleted_at')
                    ->ignore($sparepart->id)
            ],
            'nama_part' => [
                'required',
                'max:100',
                Rule::unique('master_sparepart', 'nama_part')
                    ->whereNull('deleted_at')
                    ->ignore($sparepart->id)
            ],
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
        $this->middleware(['permission:delete_spare_part']);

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