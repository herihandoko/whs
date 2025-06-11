<?php

namespace App\Http\Controllers;

use App\Models\MasterUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MasterUnitController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_unit|create_unit|edit_unit|delete_unit']);
    }

    public function index(Request $request)
    {
        $this->middleware(['permission:view_unit']);
        $query = MasterUnit::query();

        // Filter kode unit
        if ($request->has('kode_unit') && !empty($request->kode_unit)) {
            $query->where('kode_unit', 'like', '%' . $request->kode_unit . '%');
        }

        // Filter nama unit
        if ($request->has('nama_unit') && !empty($request->nama_unit)) {
            $query->where('nama_unit', 'like', '%' . $request->nama_unit . '%');
        }

        // Filter merek
        if ($request->has('merek') && !empty($request->merek)) {
            $query->where('merek', 'like', '%' . $request->merek . '%');
        }

        // Filter serial number
        if ($request->has('serial_number') && !empty($request->serial_number)) {
            $query->where('serial_number', 'like', '%' . $request->serial_number . '%');
        }

        $unit = $query->paginate(10);
        return view('master.unit.index', compact('unit'));
    }

    public function create()
    {
        $this->middleware(['permission:create_unit']);
        return view('master.unit.create');
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_unit']);
        
        $validator = Validator::make($request->all(), [
            'kode_unit' => 'required|max:50',
            'nama_unit' => 'required|max:100',
            'merek' => 'nullable|max:100',
            'serial_number' => 'nullable|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('unit.create')
                ->withErrors($validator)
                ->withInput();
        }

        MasterUnit::create($request->all());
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
        return view('master.unit.edit', compact('unit'));
    }

    public function update(Request $request, MasterUnit $unit)
    {
        $this->middleware(['permission:edit_unit']);
        
        $validator = Validator::make($request->all(), [
            'kode_unit' => 'required|max:50',
            'nama_unit' => 'required|max:100',
            'merek' => 'nullable|max:100',
            'serial_number' => 'nullable|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('unit.edit', $unit->id)
                ->withErrors($validator)
                ->withInput();
        }

        $unit->update($request->all());
        return redirect()
            ->route('unit.index')
            ->with('success', 'Data unit berhasil diperbarui');
    }

    public function destroy(MasterUnit $unit)
    {
        $this->middleware(['permission:delete_unit']);
        $unit->delete();
        return redirect()
            ->route('unit.index')
            ->with('success', 'Data unit berhasil dihapus');
    }
} 