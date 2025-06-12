<?php

namespace App\Http\Controllers;

use App\Models\MasterPosisiBarang;
use Illuminate\Http\Request;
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

        $posisi_barang = $query->paginate(10);
        return view('master.posisi-barang.index', compact('posisi_barang'));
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
            'nama' => 'required|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('posisi-barang.create')
                ->withErrors($validator)
                ->withInput();
        }

        MasterPosisiBarang::create($request->all());
        return redirect()
            ->route('posisi-barang.index')
            ->with('success', 'Data posisi barang berhasil ditambahkan');
    }

    public function show(MasterPosisiBarang $posisi_barang)
    {
        $this->middleware(['permission:view_posisi_barang']);
        return view('master.posisi-barang.show', compact('posisi_barang'));
    }

    public function edit(MasterPosisiBarang $posisi_barang)
    {
        $this->middleware(['permission:edit_posisi_barang']);
        return view('master.posisi-barang.edit', compact('posisi_barang'));
    }

    public function update(Request $request, MasterPosisiBarang $posisi_barang)
    {
        $this->middleware(['permission:edit_posisi_barang']);
        
        $validator = Validator::make($request->all(), [
            'nama' => 'required|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('posisi-barang.edit', $posisi_barang->id)
                ->withErrors($validator)
                ->withInput();
        }

        $posisi_barang->update($request->all());
        return redirect()
            ->route('posisi-barang.index')
            ->with('success', 'Data posisi barang berhasil diperbarui');
    }

    public function destroy(MasterPosisiBarang $posisi_barang)
    {
        $this->middleware(['permission:delete_posisi_barang']);
        $posisi_barang->delete();
        return redirect()
            ->route('posisi-barang.index')
            ->with('success', 'Data posisi barang berhasil dihapus');
    }
}
