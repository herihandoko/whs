<?php

namespace App\Http\Controllers;

use App\Models\MasterBiayaTambahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MasterBiayaTambahanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_biaya_tambahan')->only('index');
        $this->middleware('permission:create_biaya_tambahan')->only(['create', 'store']);
        $this->middleware('permission:edit_biaya_tambahan')->only(['edit', 'update']);
        $this->middleware('permission:delete_biaya_tambahan')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $biayaTambahan = MasterBiayaTambahan::all();
        return view('master.biaya-tambahan.index', compact('biayaTambahan'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('master.biaya-tambahan.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_biaya' => 'required|string|max:150',
            'kode_biaya' => 'required|string|max:50|unique:master_biaya_tambahan,kode_biaya',
            'deskripsi' => 'nullable|string',
            'nominal' => 'required|numeric|min:0',
            'satuan' => 'nullable|string|max:50',
            'aktif' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();
            MasterBiayaTambahan::create($request->all());
            DB::commit();
            return redirect()->route('biaya-tambahan.index')->with('success', 'Data berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $biayaTambahan = MasterBiayaTambahan::findOrFail($id);
        return view('master.biaya-tambahan.edit', compact('biayaTambahan'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_biaya' => 'required|string|max:150',
            'kode_biaya' => 'required|string|max:50|unique:master_biaya_tambahan,kode_biaya,' . $id,
            'deskripsi' => 'nullable|string',
            'nominal' => 'required|numeric|min:0',
            'satuan' => 'nullable|string|max:50',
            'aktif' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();
            $biayaTambahan = MasterBiayaTambahan::findOrFail($id);
            $biayaTambahan->update($request->all());
            DB::commit();
            return redirect()->route('biaya-tambahan.index')->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $biayaTambahan = MasterBiayaTambahan::findOrFail($id);
            $biayaTambahan->delete();
            DB::commit();
            return redirect()->route('biaya-tambahan.index')->with('success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
