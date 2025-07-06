<?php

namespace App\Http\Controllers;

use App\Models\MasterMerek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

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
        $this->middleware(['permission:view_merek']);

        $query = MasterMerek::query();

        if ($request->filled('nama_merek')) {
            $query->where('nama_merek', 'like', '%' . $request->nama_merek . '%');
        }

        if ($request->filled('kode_merek')) {
            $query->where('kode_merek', 'like', '%' . $request->kode_merek . '%');
        }

        $merek = $query->latest()->paginate(10);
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
        $this->middleware(['permission:create_merek']);
        return view('master.merek.create');
    }

    public function store(Request $request)
    {
        $this->middleware(['permission:create_merek']);
        
        $request->validate([
            'kode_merek' => [
                'required',
                'max:20',
                Rule::unique('master_merek', 'kode_merek')->whereNull('deleted_at')
            ],
            'nama_merek' => [
                'required',
                'max:100',
                Rule::unique('master_merek', 'nama_merek')->whereNull('deleted_at')
            ],
        ]);

        $data = $request->all();
        $data['kode_merek'] = strtoupper($data['kode_merek']);
        $data['nama_merek'] = strtoupper($data['nama_merek']);
        $data['created_by'] = Auth::id();
        MasterMerek::create($data);

        return redirect()->route('merek.index')
            ->with('success', 'Merek berhasil ditambahkan.');
    }

    public function show(MasterMerek $merek)
    {
        $this->middleware(['permission:view_merek']);
        return view('master.merek.show', compact('merek'));
    }

    public function edit(MasterMerek $merek)
    {
        $this->middleware(['permission:edit_merek']);
        return view('master.merek.edit', compact('merek'));
    }

    public function update(Request $request, MasterMerek $merek)
    {
        $this->middleware(['permission:edit_merek']);
        
        $request->validate([
            'kode_merek' => [
                'required',
                'max:20',
                Rule::unique('master_merek', 'kode_merek')
                    ->whereNull('deleted_at')
                    ->ignore($merek->id)
            ],
            'nama_merek' => [
                'required',
                'max:100',
                Rule::unique('master_merek', 'nama_merek')
                    ->whereNull('deleted_at')
                    ->ignore($merek->id)
            ],
        ]);

        $data = $request->all();
        $data['kode_merek'] = strtoupper($data['kode_merek']);
        $data['nama_merek'] = strtoupper($data['nama_merek']);
        $data['updated_by'] = Auth::id();
        $merek->update($data);

        return redirect()->route('merek.index')
            ->with('success', 'Merek berhasil diperbarui.');
    }

    public function destroy(MasterMerek $merek)
    {
        $this->middleware(['permission:delete_merek']);

        $merek->deleted_by = Auth::id();
        $merek->save();
        $merek->delete();

        return redirect()->route('merek.index')
            ->with('success', 'Merek berhasil dihapus.');
    }
}
