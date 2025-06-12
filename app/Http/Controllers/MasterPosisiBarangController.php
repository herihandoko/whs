<?php

namespace App\Http\Controllers;

use App\Models\MasterPosisiBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MasterPosisiBarangController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_posisi_barang|create_posisi_barang|edit_posisi_barang|delete_posisi_barang']);
    }

    public function index(Request $request)
    {
        $this->middleware(['permission:view_posisi_barang']);
        $query = MasterPosisiBarang::query();

        // Filter nama
        if ($request->has('nama') && !empty($request->nama)) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        $posisiBarang = $query->paginate(10);
        return view('master.posisi-barang.index', compact('posisiBarang'));
    }

    public function create()
    {
        $this->middleware(['permission:create_posisi_barang']);
        return view('master.posisi-barang.create');
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_posisi_barang']);
        
        $validator = Validator::make($request->all(), [
            'nama' => 'required|max:255',
            'description' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('posisi-barang.create')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['created_by'] = Auth::id();
        
        MasterPosisiBarang::create($data);
        return redirect()
            ->route('posisi-barang.index')
            ->with('success', 'Data posisi barang berhasil ditambahkan');
    }

    public function show(MasterPosisiBarang $posisiBarang)
    {
        $this->middleware(['permission:view_posisi_barang']);
        return view('master.posisi-barang.show', compact('posisiBarang'));
    }

    public function edit(MasterPosisiBarang $posisiBarang)
    {
        $this->middleware(['permission:edit_posisi_barang']);
        return view('master.posisi-barang.edit', compact('posisiBarang'));
    }

    public function update(Request $request, MasterPosisiBarang $posisiBarang)
    {
        $this->middleware(['permission:edit_posisi_barang']);
        
        $validator = Validator::make($request->all(), [
            'nama' => 'required|max:255',
            'description' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('posisi-barang.edit', $posisiBarang->id)
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['updated_by'] = Auth::id();
        
        $posisiBarang->update($data);
        return redirect()
            ->route('posisi-barang.index')
            ->with('success', 'Data posisi barang berhasil diperbarui');
    }

    public function destroy(MasterPosisiBarang $posisiBarang)
    {
        $this->middleware(['permission:delete_posisi_barang']);
        
        $posisiBarang->deleted_by = Auth::id();
        $posisiBarang->save();
        $posisiBarang->delete();
        
        return redirect()
            ->route('posisi-barang.index')
            ->with('success', 'Data posisi barang berhasil dihapus');
    }
}
