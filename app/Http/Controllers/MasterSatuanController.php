<?php

namespace App\Http\Controllers;

use App\Models\MasterSatuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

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
        if ($request->has('nama_satuan') && !empty($request->nama_satuan)) {
            $query->where('nama_satuan', 'like', '%' . $request->nama_satuan . '%');
        }

        // Filter kode satuan
        if ($request->has('kode_satuan') && !empty($request->kode_satuan)) {
            $query->where('kode_satuan', 'like', '%' . $request->kode_satuan . '%');
        }

        $satuan = $query->paginate(10);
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
        
        $validator = Validator::make($request->all(), [
            'kode_satuan' => 'required|unique:master_satuan,kode_satuan|max:20',
            'nama_satuan' => 'required|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('satuan.create')
                ->withErrors($validator)
                ->withInput();
        }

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
        
        $validator = Validator::make($request->all(), [
            'kode_satuan' => 'required|max:20|unique:master_satuan,kode_satuan,' . $satuan->id,
            'nama_satuan' => 'required|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('satuan.edit', $satuan->id)
                ->withErrors($validator)
                ->withInput();
        }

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