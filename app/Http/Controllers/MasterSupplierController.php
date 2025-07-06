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
            'nama_supplier' => 'required|max:255',
            'alamat' => 'nullable|max:500',
            'kota' => 'nullable|max:100',
            'propinsi' => 'nullable|max:100',
            'negara' => 'nullable|max:100',
            'kode_pos' => 'nullable|max:10',
            'telepon' => 'nullable|max:20',
            'email' => 'nullable|email|max:100',
            'kontak_person' => 'nullable|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('supplier.create')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['nama_supplier'] = strtoupper($data['nama_supplier']);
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
            'nama_supplier' => 'required|max:255',
            'alamat' => 'nullable|max:500',
            'kota' => 'nullable|max:100',
            'propinsi' => 'nullable|max:100',
            'negara' => 'nullable|max:100',
            'kode_pos' => 'nullable|max:10',
            'telepon' => 'nullable|max:20',
            'email' => 'nullable|email|max:100',
            'kontak_person' => 'nullable|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('supplier.edit', $supplier->id)
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $data['nama_supplier'] = strtoupper($data['nama_supplier']);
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
