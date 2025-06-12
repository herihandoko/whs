<?php

namespace App\Http\Controllers;

use App\Models\MasterSupplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MasterSupplierController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_supplier|create_supplier|edit_supplier|delete_supplier']);
    }

    public function index(Request $request)
    {
        $this->middleware(['permission:view_supplier']);
        $query = MasterSupplier::query();

        // Filter kode supplier
        if ($request->has('kode_supplier') && !empty($request->kode_supplier)) {
            $query->where('kode_supplier', 'like', '%' . $request->kode_supplier . '%');
        }

        // Filter nama supplier
        if ($request->has('nama_supplier') && !empty($request->nama_supplier)) {
            $query->where('nama_supplier', 'like', '%' . $request->nama_supplier . '%');
        }

        $supplier = $query->paginate(10);
        return view('master.supplier.index', compact('supplier'));
    }

    public function create()
    {
        $this->middleware(['permission:create_supplier']);
        return view('master.supplier.create');
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_supplier']);
        
        $validator = Validator::make($request->all(), [
            'kode_supplier' => 'required|unique:master_supplier,kode_supplier|max:20',
            'nama_supplier' => 'required|max:255',
            'alamat' => 'required',
            'kota' => 'nullable|max:100',
            'propinsi' => 'nullable|max:100',
            'negara' => 'nullable|max:100',
            'kode_pos' => 'nullable|max:10',
            'telepon' => 'required|max:20',
            'email' => 'required|email|max:100',
            'kontak_person' => 'required|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('supplier.create')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['created_by'] = Auth::id();
        
        MasterSupplier::create($data);
        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil ditambahkan');
    }

    public function show(MasterSupplier $supplier)
    {
        $this->middleware(['permission:view_supplier']);
        return view('master.supplier.show', compact('supplier'));
    }

    public function edit(MasterSupplier $supplier)
    {
        $this->middleware(['permission:edit_supplier']);
        return view('master.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, MasterSupplier $supplier)
    {
        $this->middleware(['permission:edit_supplier']);
        
        $validator = Validator::make($request->all(), [
            'kode_supplier' => 'required|max:20|unique:master_supplier,kode_supplier,' . $supplier->id,
            'nama_supplier' => 'required|max:255',
            'alamat' => 'required',
            'kota' => 'nullable|max:100',
            'propinsi' => 'nullable|max:100',
            'negara' => 'nullable|max:100',
            'kode_pos' => 'nullable|max:10',
            'telepon' => 'required|max:20',
            'email' => 'required|email|max:100',
            'kontak_person' => 'required|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('supplier.edit', $supplier->id)
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['updated_by'] = Auth::id();
        
        $supplier->update($data);
        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil diperbarui');
    }

    public function destroy(MasterSupplier $supplier)
    {
        $this->middleware(['permission:delete_supplier']);
        
        $supplier->deleted_by = Auth::id();
        $supplier->save();
        $supplier->delete();
        
        return redirect()
            ->route('supplier.index')
            ->with('success', 'Data supplier berhasil dihapus');
    }
}
