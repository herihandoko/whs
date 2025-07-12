<?php

namespace App\Http\Controllers;

use App\Models\MasterUnit;
use App\Models\Brand;
use App\Models\MasterJenisUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MasterUnitController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_unit|create_unit|edit_unit|delete_unit']);
    }

    public function index(Request $request)
    {
        $this->middleware(['permission:view_unit']);
        $query = MasterUnit::with(['brand', 'jenisUnit']);

        // Filter kode unit
        if ($request->has('kode_unit') && !empty($request->kode_unit)) {
            $query->where('kode_unit', 'like', '%' . $request->kode_unit . '%');
        }

        // Filter nama unit
        if ($request->has('nama_unit') && !empty($request->nama_unit)) {
            $query->where('nama_unit', 'like', '%' . $request->nama_unit . '%');
        }

        // Filter brand
        if ($request->has('brand_id_hidden') && !empty($request->brand_id_hidden)) {
            $query->where('brand_id', $request->brand_id_hidden);
        }

        // Filter jenis unit
        if ($request->has('jenis_unit_id_hidden') && !empty($request->jenis_unit_id_hidden)) {
            $query->where('id_jenis_unit', $request->jenis_unit_id_hidden);
        }

        // Filter serial number
        if ($request->has('serial_number') && !empty($request->serial_number)) {
            $query->where('serial_number', 'like', '%' . $request->serial_number . '%');
        }

        $unit = $query->paginate(10);
        $brands = Brand::orderBy('nama_brand', 'asc')->get();
        $jenisUnits = MasterJenisUnit::orderBy('nama', 'asc')->get();

        return view('master.unit.index', compact('unit', 'brands', 'jenisUnits'));
    }

    public function create()
    {
        $this->middleware(['permission:create_unit']);
        $brands = Brand::orderBy('nama_brand', 'asc')->get();
        $jenisUnit = MasterJenisUnit::orderBy('nama', 'asc')->get();
        return view('master.unit.create', compact('brands', 'jenisUnit'));
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_unit']);

        $request->validate([
            'kode_unit' => [
                'required',
                'max:20',
                Rule::unique('master_unit', 'kode_unit')->whereNull('deleted_at')
            ],
            'nama_unit' => [
                'required',
                'max:100'
            ],
            'brand_id' => 'required|exists:brands,id',
            'id_jenis_unit' => 'required|exists:master_jenis_unit,id',
            'serial_number' => [
                'required',
                'max:50',
                Rule::unique('master_unit', 'serial_number')->whereNull('deleted_at')
            ],
        ]);

        $data = $request->all();
        $data['kode_unit'] = strtoupper($data['kode_unit']);
        $data['nama_unit'] = strtoupper($data['nama_unit']);
        $data['serial_number'] = strtoupper($data['serial_number']);
        $data['created_by'] = Auth::id();

        MasterUnit::create($data);
        return redirect()
            ->route('unit.index')
            ->with('success', 'Data unit berhasil ditambahkan');
    }

    public function show(MasterUnit $unit)
    {
        $this->middleware(['permission:view_unit']);
        return view('master.unit.show', compact('unit'));
    }

    public function edit(MasterUnit $unit)
    {
        $this->middleware(['permission:edit_unit']);
        $brands = Brand::orderBy('nama_brand', 'asc')->get();
        $jenisUnit = MasterJenisUnit::orderBy('nama', 'asc')->get();
        return view('master.unit.edit', compact('unit', 'brands', 'jenisUnit'));
    }

    public function update(Request $request, MasterUnit $unit)
    {
        $this->middleware(['permission:edit_unit']);

        $request->validate([
            'kode_unit' => [
                'required',
                'max:20',
                Rule::unique('master_unit', 'kode_unit')
                    ->whereNull('deleted_at')
                    ->ignore($unit->id)
            ],
            'nama_unit' => [
                'required',
                'max:100'
            ],
            'brand_id' => 'required|exists:brands,id',
            'id_jenis_unit' => 'required|exists:master_jenis_unit,id',
            'serial_number' => [
                'required',
                'max:50',
                Rule::unique('master_unit', 'serial_number')
                    ->whereNull('deleted_at')
                    ->ignore($unit->id)
            ],
        ]);

        $data = $request->all();
        $data['kode_unit'] = strtoupper($data['kode_unit']);
        $data['nama_unit'] = strtoupper($data['nama_unit']);
        $data['serial_number'] = strtoupper($data['serial_number']);
        $data['updated_by'] = Auth::id();

        $unit->update($data);
        return redirect()
            ->route('unit.index')
            ->with('success', 'Data unit berhasil diupdate');
    }

    public function destroy(MasterUnit $unit)
    {
        $this->middleware(['permission:delete_unit']);

        $unit->deleted_by = Auth::id();
        $unit->save();
        $unit->delete();

        return redirect()
            ->route('unit.index')
            ->with('success', 'Data unit berhasil dihapus');
    }
}
