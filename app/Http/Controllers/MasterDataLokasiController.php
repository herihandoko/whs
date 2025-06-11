<?php

namespace App\Http\Controllers;

use App\Models\MasterDataLokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MasterDataLokasiController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_lokasi|create_lokasi|edit_lokasi|delete_lokasi']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $this->middleware(['permission:view_lokasi']);
        $query = MasterDataLokasi::query();

        // Filter nama lokasi
        if ($request->filled('lokasi_nama')) {
            $query->where('lokasi_nama', 'like', '%' . $request->lokasi_nama . '%');
        }

        // Filter kota
        if ($request->filled('lokasi_kota')) {
            $query->where('lokasi_kota', 'like', '%' . $request->lokasi_kota . '%');
        }

        // Filter negara supplier
        if ($request->filled('country_supplier')) {
            $query->where('country_supplier', 'like', '%' . $request->country_supplier . '%');
        }

        // Filter provinsi supplier
        if ($request->filled('province_supplier')) {
            $query->where('province_supplier', 'like', '%' . $request->province_supplier . '%');
        }

        $locations = $query->latest()->paginate(10);
        return view('master.lokasi.index', compact('locations'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->middleware(['permission:create_lokasi']);
        return view('master.lokasi.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->middleware(['permission:create_lokasi']);
        $validator = Validator::make($request->all(), [
            'lokasi_nama' => 'required|max:50',
            'lokasi_initial' => 'required|max:50',
            'lokasi_kota' => 'required|max:50',
            'country_supplier' => 'required|max:50',
            'city_supplier' => 'required|max:50',
            'province_supplier' => 'required|max:50',
            'kode_pos' => 'required|max:50',
            'lokasi_alamat' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        MasterDataLokasi::create($request->all());
        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(MasterDataLokasi $lokasi)
    {
        $this->middleware(['permission:view_lokasi']);
        return view('master.lokasi.show', compact('lokasi'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(MasterDataLokasi $lokasi)
    {
        $this->middleware(['permission:edit_lokasi']);
        return view('master.lokasi.edit', compact('lokasi'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MasterDataLokasi $lokasi)
    {
        $this->middleware(['permission:edit_lokasi']);
        $validator = Validator::make($request->all(), [
            'lokasi_nama' => 'required|max:50',
            'lokasi_initial' => 'required|max:50',
            'lokasi_kota' => 'required|max:50',
            'country_supplier' => 'required|max:50',
            'city_supplier' => 'required|max:50',
            'province_supplier' => 'required|max:50',
            'kode_pos' => 'required|max:50',
            'lokasi_alamat' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $lokasi->update($request->all());
        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(MasterDataLokasi $lokasi)
    {
        $this->middleware(['permission:delete_lokasi']);
        $lokasi->delete();
        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}
