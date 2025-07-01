<?php

namespace App\Http\Controllers;

use App\Models\MasterSatuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Rules\UniqueSoftDelete;

class MasterSatuanController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_satuan|create_satuan|edit_satuan|delete_satuan']);
    }

    public function index(Request $request)
    {
        $this->middleware(['permission:view_satuan']);
        $query = MasterSatuan::query();

        // Filter nama satuan
        if ($request->filled('nama_satuan')) {
            $query->where('nama_satuan', 'like', '%' . $request->nama_satuan . '%');
        }

        // Filter kode satuan
        if ($request->filled('kode_satuan')) {
            $query->where('kode_satuan', 'like', '%' . $request->kode_satuan . '%');
        }

        $satuan = $query->latest()->paginate(10);
        return view('master.satuan.index', compact('satuan'));
    }

    public function create()
    {
        $this->middleware(['permission:create_satuan']);
        return view('master.satuan.create');
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_satuan']);
        
        $request->validate([
            'kode_satuan' => [
                'required',
                'max:20',
                Rule::unique('master_satuan', 'kode_satuan')->whereNull('deleted_at')
            ],
            'nama_satuan' => 'required|max:50',
        ]);

        $data = $request->all();
        $data['created_by'] = Auth::id();
        
        MasterSatuan::create($data);
        return redirect()
            ->route('satuan.index')
            ->with('success', 'Data satuan berhasil ditambahkan');
    }

    public function show(MasterSatuan $satuan)
    {
        $this->middleware(['permission:view_satuan']);
        return view('master.satuan.show', compact('satuan'));
    }

    public function edit(MasterSatuan $satuan)
    {
        $this->middleware(['permission:edit_satuan']);
        return view('master.satuan.edit', compact('satuan'));
    }

    public function update(Request $request, MasterSatuan $satuan)
    {
        $this->middleware(['permission:edit_satuan']);
        
        $request->validate([
            'kode_satuan' => [
                'required',
                'max:20',
                Rule::unique('master_satuan', 'kode_satuan')
                    ->whereNull('deleted_at')
                    ->ignore($satuan->id)
            ],
            'nama_satuan' => 'required|max:50',
        ]);

        $data = $request->all();
        $data['updated_by'] = Auth::id();
        
        $satuan->update($data);
        return redirect()
            ->route('satuan.index')
            ->with('success', 'Data satuan berhasil diperbarui');
    }

    public function destroy(MasterSatuan $satuan)
    {
        $this->middleware(['permission:delete_satuan']);
        
        $satuan->deleted_by = Auth::id();
        $satuan->save();
        $satuan->delete();
        
        return redirect()
            ->route('satuan.index')
            ->with('success', 'Data satuan berhasil dihapus');
    }
} 