<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Brand::query();
        
        if ($request->has('nama_brand') && $request->nama_brand != '') {
            $query->where('nama_brand', 'like', "%{$request->nama_brand}%");
        }
        
        if ($request->has('keterangan') && $request->keterangan != '') {
            $query->where('keterangan', 'like', "%{$request->keterangan}%");
        }
        
        $brands = $query->orderBy('nama_brand')->paginate(15);
        return view('brand.index', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('brand.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_brand' => 'required|string|max:100|unique:brands,nama_brand',
            'keterangan' => 'nullable|string|max:255',
        ]);
        
        $data = $request->only(['nama_brand', 'keterangan']);
        $data['nama_brand'] = strtoupper($data['nama_brand']);
        
        Brand::create($data);
        return redirect()->route('brand.index')->with('success', 'Brand berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand)
    {
        return view('brand.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'nama_brand' => 'required|string|max:100|unique:brands,nama_brand,' . $brand->id,
            'keterangan' => 'nullable|string|max:255',
        ]);
        
        $data = $request->only(['nama_brand', 'keterangan']);
        $data['nama_brand'] = strtoupper($data['nama_brand']);
        
        $brand->update($data);
        return redirect()->route('brand.index')->with('success', 'Brand berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('brand.index')->with('success', 'Brand berhasil dihapus');
    }
}
