<?php

namespace App\Http\Controllers;

use App\Models\MasterJenisBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MasterJenisBarangController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_jenis_barang|create_jenis_barang|edit_jenis_barang|delete_jenis_barang']);
    }

    public function index(Request $request)
    {
        $this->middleware(['permission:view_jenis_barang']);
        $query = MasterJenisBarang::query();

        // Filter nama jenis
        if ($request->has('nama_jenis') && !empty($request->nama_jenis)) {
            $query->where('nama_jenis', 'like', '%' . $request->nama_jenis . '%');
        }

        $jenis_barang = $query->paginate(10);
        return view('master.jenis-barang.index', compact('jenis_barang'));
    }

    public function create()
    {
        $this->middleware(['permission:create_jenis_barang']);
        return view('master.jenis-barang.create');
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_jenis_barang']);
        
        $validator = Validator::make($request->all(), [
            'nama_jenis' => 'required|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('jenis-barang.create')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['created_by'] = auth()->id();
        MasterJenisBarang::create($data);
        return redirect()
            ->route('jenis-barang.index')
            ->with('success', 'Data jenis barang berhasil ditambahkan');
    }

    public function show(MasterJenisBarang $jenis_barang)
    {
        $this->middleware(['permission:view_jenis_barang']);
        return view('master.jenis-barang.show', compact('jenis_barang'));
    }

    public function edit(MasterJenisBarang $jenis_barang)
    {
        $this->middleware(['permission:edit_jenis_barang']);
        return view('master.jenis-barang.edit', compact('jenis_barang'));
    }

    public function update(Request $request, MasterJenisBarang $jenis_barang)
    {
        $this->middleware(['permission:edit_jenis_barang']);
        
        $validator = Validator::make($request->all(), [
            'nama_jenis' => 'required|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('jenis-barang.edit', $jenis_barang->id)
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['updated_by'] = auth()->id();
        $jenis_barang->update($data);
        return redirect()
            ->route('jenis-barang.index')
            ->with('success', 'Data jenis barang berhasil diperbarui');
    }

    public function destroy(MasterJenisBarang $jenis_barang)
    {
        $this->middleware(['permission:delete_jenis_barang']);
        $jenis_barang->delete();
        return redirect()
            ->route('jenis-barang.index')
            ->with('success', 'Data jenis barang berhasil dihapus');
    }
}
