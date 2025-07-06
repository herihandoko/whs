<?php

namespace App\Http\Controllers;

use App\Models\MasterKelompok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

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

    public function index(Request $request)
    {
        $this->middleware(['permission:view_kelompok']);

        $query = MasterKelompok::query();

        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }
        if ($request->filled('kode_kelompok')) {
            $query->where('kode_kelompok', 'like', '%' . $request->kode_kelompok . '%');
        }
        $kelompok = $query->latest()->paginate(10);
        return view('master.kelompok.index', compact('kelompok'));
    }

    public function create()
    {
        $this->middleware(['permission:create_kelompok']);
        return view('master.kelompok.create');
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_kelompok']);
        
        $request->validate([
            'kode_kelompok' => [
                'required',
                'max:100',
                Rule::unique('master_kelompok', 'kode_kelompok')->whereNull('deleted_at')
            ],
            'nama_kelompok' => [
                'required',
                'max:100',
                Rule::unique('master_kelompok', 'nama_kelompok')->whereNull('deleted_at')
            ],
            'keterangan' => 'nullable',
        ]);

        $data = $request->all();
        $data['kode_kelompok'] = strtoupper($data['kode_kelompok']);
        $data['nama_kelompok'] = strtoupper($data['nama_kelompok']);
        $data['created_by'] = Auth::id();
        MasterKelompok::create($data);

        return redirect()->route('kelompok.index')
            ->with('success', 'Kelompok berhasil ditambahkan.');
    }

    public function show(MasterKelompok $kelompok)
    {
        $this->middleware(['permission:view_kelompok']);
        return view('master.kelompok.show', compact('kelompok'));
    }

    public function edit(MasterKelompok $kelompok)
    {
        $this->middleware(['permission:edit_kelompok']);
        return view('master.kelompok.edit', compact('kelompok'));
    }

    public function update(Request $request, MasterKelompok $kelompok)
    {
        $this->middleware(['permission:edit_kelompok']);
        
        $request->validate([
            'kode_kelompok' => [
                'required',
                'max:100',
                Rule::unique('master_kelompok', 'kode_kelompok')
                    ->whereNull('deleted_at')
                    ->ignore($kelompok->id)
            ],
            'keterangan' => 'nullable',
            'nama_kelompok' => [
                'required',
                'max:100',
                Rule::unique('master_kelompok', 'nama_kelompok')
                    ->whereNull('deleted_at')
                    ->ignore($kelompok->id)
            ],
        ]);

        $data = $request->all();
        $data['kode_kelompok'] = strtoupper($data['kode_kelompok']);
        $data['nama_kelompok'] = strtoupper($data['nama_kelompok']);
        $data['updated_by'] = Auth::id();
        $kelompok->update($data);

        return redirect()->route('kelompok.index')
            ->with('success', 'Kelompok berhasil diperbarui.');
    }

    public function destroy(MasterKelompok $kelompok)
    {
        $this->middleware(['permission:delete_kelompok']);

        $kelompok->deleted_by = Auth::id();
        $kelompok->save();
        $kelompok->delete();

        return redirect()->route('kelompok.index')
            ->with('success', 'Kelompok berhasil dihapus.');
    }
}
