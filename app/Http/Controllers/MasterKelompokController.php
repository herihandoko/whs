<?php

namespace App\Http\Controllers;

use App\Models\MasterKelompok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MasterKelompokController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_kelompok')->only('index');
        $this->middleware('permission:create_kelompok')->only(['create', 'store']);
        $this->middleware('permission:edit_kelompok')->only(['edit', 'update']);
        $this->middleware('permission:delete_kelompok')->only('destroy');
    }

    public function index()
    {
        $kelompok = MasterKelompok::all();
        return view('master.kelompok.index', compact('kelompok'));
    }

    public function create()
    {
        return view('master.kelompok.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kelompok' => 'required|string|max:100',
            'kode_kelompok' => 'required|string|max:50|unique:master_kelompok,kode_kelompok',
            'deskripsi' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();
            $data = $request->all();
            $data['created_by'] = auth()->id();
            MasterKelompok::create($data);
            DB::commit();
            return redirect()->route('kelompok.index')->with('success', 'Data berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $kelompok = MasterKelompok::findOrFail($id);
        return view('master.kelompok.edit', compact('kelompok'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_kelompok' => 'required|string|max:100',
            'kode_kelompok' => 'required|string|max:50|unique:master_kelompok,kode_kelompok,' . $id,
            'deskripsi' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();
            $kelompok = MasterKelompok::findOrFail($id);
            $data = $request->all();
            $data['updated_by'] = auth()->id();
            $kelompok->update($data);
            DB::commit();
            return redirect()->route('kelompok.index')->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $kelompok = MasterKelompok::findOrFail($id);
            $kelompok->deleted_by = auth()->id();
            $kelompok->save();
            $kelompok->delete();
            DB::commit();
            return redirect()->route('kelompok.index')->with('success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
