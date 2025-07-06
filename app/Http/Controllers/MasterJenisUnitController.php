<?php

namespace App\Http\Controllers;

use App\Models\MasterJenisUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MasterJenisUnitController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_jenis_unit', ['only' => ['index', 'show', 'getData']]);
        $this->middleware('permission:create_jenis_unit', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit_jenis_unit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_jenis_unit', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $query = MasterJenisUnit::query();

        // Filter nama
        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        $jenis_unit = $query->orderBy('nama', 'asc')->paginate(10);
        
        // Append query parameters to pagination links
        $jenis_unit->appends($request->all());
        
        return view('master.jenis-unit.index', compact('jenis_unit'));
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data = MasterJenisUnit::select('*');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $actionBtn = '';
                    if (auth()->user()->can('edit_jenis_unit')) {
                        $actionBtn .= '<a href="' . route('jenis-unit.edit', $row->id) . '" class="edit btn btn-success btn-sm">Edit</a> ';
                    }
                    if (auth()->user()->can('delete_jenis_unit')) {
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
        return view('master.jenis-unit.create');
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_jenis_unit']);
        
        $request->validate([
            'nama' => [
                'required',
                'max:100',
                Rule::unique('master_jenis_unit', 'nama')->whereNull('deleted_at')
            ],
            'keterangan' => 'nullable'
        ]);

        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['nama'] = strtoupper($data['nama']);
            $data['created_by'] = Auth::id();
            MasterJenisUnit::create($data);
            DB::commit();
            return redirect()->route('jenis-unit.index')
                ->with('success', 'Data jenis unit berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $jenis_unit = MasterJenisUnit::findOrFail($id);
        return view('master.jenis-unit.edit', compact('jenis_unit'));
    }

    public function update(Request $request, $id)
    {
        $this->middleware(['permission:edit_jenis_unit']);
        
        $request->validate([
            'nama' => [
                'required',
                'max:100',
                Rule::unique('master_jenis_unit', 'nama')
                    ->whereNull('deleted_at')
                    ->ignore($id)
            ],
            'keterangan' => 'nullable'
        ]);

        DB::beginTransaction();
        try {
            $jenis_unit = MasterJenisUnit::findOrFail($id);
            $data = $request->all();
            $data['nama'] = strtoupper($data['nama']);
            $data['updated_by'] = Auth::id();
            $jenis_unit->update($data);
            DB::commit();
            return redirect()->route('jenis-unit.index')
                ->with('success', 'Data jenis unit berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $this->middleware(['permission:delete_jenis_unit']);

        DB::beginTransaction();
        try {
            $jenis_unit = MasterJenisUnit::findOrFail($id);
            $jenis_unit->deleted_by = Auth::id();
            $jenis_unit->save();
            $jenis_unit->delete();
            DB::commit();
            return redirect()->route('jenis-unit.index')
                ->with('success', 'Data jenis unit berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
