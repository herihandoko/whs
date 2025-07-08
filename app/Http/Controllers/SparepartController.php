<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\MasterKelompok;
use App\Models\MasterSupplier;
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
        $this->middleware(['permission:view_sparepart']);

        $query = Sparepart::with(['kelompok', 'supplier', 'lokasi'])
            ->byLokasi(); // Filter by current user's location

        // Filter by nomor_part
        if ($request->has('nomor_part') && $request->nomor_part !== null) {
            $query->where('nomor_part', 'like', '%' . $request->nomor_part . '%');
        }

        // Filter by nama_part
        if ($request->has('nama_part') && $request->nama_part !== null) {
            $query->where('nama_part', 'like', '%' . $request->nama_part . '%');
        }

        // Filter by kelompok
        if ($request->has('kelompok_id') && $request->kelompok_id !== null) {
            $query->where('kelompok_id', $request->kelompok_id);
        }

        // Filter by supplier
        if ($request->has('supplier_id') && $request->supplier_id !== null) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $spareparts = $query->latest()->paginate(10);
        $kelompoks = MasterKelompok::all();
        $suppliers = MasterSupplier::all();

        return view('sparepart.index', compact('spareparts', 'kelompoks', 'suppliers'));
    }

    public function create()
    {
        $this->middleware(['permission:create_sparepart']);
        $kelompoks = MasterKelompok::all();
        $suppliers = MasterSupplier::all();

        return view('sparepart.create', compact('kelompoks', 'suppliers'));
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_sparepart']);
        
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
            'kelompok_id' => 'required|exists:master_kelompok,id',
            'supplier_id' => 'required|exists:master_supplier,id',
            'peringatan_stock' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $sparepart = new Sparepart($request->all());
            $sparepart->lokasi_id = Auth::user()->id_lokasi; // Set current user's location
            $sparepart->created_by = Auth::id();
            $sparepart->peringatan_stock = $request->peringatan_stock ?? 0; // Set default value if null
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
        $this->middleware(['permission:edit_sparepart']);
        $kelompoks = MasterKelompok::all();
        $suppliers = MasterSupplier::all();

        return view('sparepart.edit', compact('sparepart', 'kelompoks', 'suppliers'));
    }

    public function update(Request $request, Sparepart $sparepart)
    {
        $this->middleware(['permission:edit_sparepart']);
        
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
            'kelompok_id' => 'required|exists:master_kelompok,id',
            'supplier_id' => 'required|exists:master_supplier,id',
            'peringatan_stock' => 'nullable|numeric|min:0',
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
        $this->middleware(['permission:delete_sparepart']);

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