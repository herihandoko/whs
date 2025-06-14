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
            'kode_pos' => 'required|max:50',
            'lokasi_alamat' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $request->all();
        $validated['created_by'] = auth()->id();
        MasterDataLokasi::create($validated);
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
            'kode_pos' => 'required|max:50',
            'lokasi_alamat' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $request->all();
        $validated['updated_by'] = auth()->id();
        $lokasi->update($validated);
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
        $lokasi->deleted_by = auth()->id();
        $lokasi->save();
        $lokasi->delete();
        return redirect()->route('lokasi.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}
