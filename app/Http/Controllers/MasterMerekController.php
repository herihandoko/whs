<?php

namespace App\Http\Controllers;

use App\Models\MasterMerek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class MasterMerekController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_merek', ['only' => ['index', 'show', 'getData']]);
        $this->middleware('permission:create_merek', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit_merek', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_merek', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $query = MasterMerek::query();

        // Filter kode merek
        if ($request->filled('kode_merek')) {
            $query->where('kode_merek', 'like', '%' . $request->kode_merek . '%');
        }

        // Filter nama merek
        if ($request->filled('nama_merek')) {
            $query->where('nama_merek', 'like', '%' . $request->nama_merek . '%');
        }

        $merek = $query->orderBy('nama_merek', 'asc')->paginate(10);
        
        // Append query parameters to pagination links
        $merek->appends($request->all());
        
        return view('master.merek.index', compact('merek'));
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = MasterMerek::select('*');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $actionBtn = '';
                    if (auth()->user()->can('edit_merek')) {
                        $actionBtn .= '<a href="' . route('merek.edit', $row->id) . '" class="edit btn btn-success btn-sm">Edit</a> ';
                    }
                    if (auth()->user()->can('delete_merek')) {
                        $actionBtn .= '<a href="javascript:void(0)" data-id="' . $row->id . '" class="delete btn btn-danger btn-sm">Delete</a>';
                    }
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function create()
    {
        return view('master.merek.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_merek' => 'required|max:50|unique:master_merek,kode_merek',
            'nama_merek' => 'required|max:100|unique:master_merek,nama_merek'
        ]);

        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['created_by'] = auth()->id();
            MasterMerek::create($data);
            DB::commit();
            return redirect()->route('merek.index')
                ->with('success', 'Data merek berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $merek = MasterMerek::findOrFail($id);
        return view('master.merek.edit', compact('merek'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_merek' => 'required|max:50|unique:master_merek,kode_merek,' . $id,
            'nama_merek' => 'required|max:100|unique:master_merek,nama_merek,' . $id
        ]);

        DB::beginTransaction();
        try {
            $merek = MasterMerek::findOrFail($id);
            $data = $request->all();
            $data['updated_by'] = auth()->id();
            $merek->update($data);
            DB::commit();
            return redirect()->route('merek.index')
                ->with('success', 'Data merek berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $merek = MasterMerek::findOrFail($id);
            $merek->deleted_by = auth()->id();
            $merek->save();
            $merek->delete();
            DB::commit();
            return redirect()->route('merek.index')
                ->with('success', 'Data merek berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
