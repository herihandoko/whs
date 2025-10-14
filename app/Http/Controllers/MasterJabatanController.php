<?php

namespace App\Http\Controllers;

use App\Models\MasterJabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MasterJabatanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_jabatan');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = MasterJabatan::with(['creator', 'updater'])
            ->withCount('users');

        // Apply kode filter
        if ($request->filled('kode')) {
            $query->where('kode_jabatan', 'like', "%{$request->kode}%");
        }

        // Apply nama filter
        if ($request->filled('nama')) {
            $query->where('nama_jabatan', 'like', "%{$request->nama}%");
        }

        // Apply status filter
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $jabatan = $query->orderBy('level', 'asc')
                        ->orderBy('nama_jabatan', 'asc')
                        ->paginate(15);

        return view('master.jabatan.index', compact('jabatan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('master.jabatan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_jabatan' => [
                'required',
                'string',
                'max:20',
                Rule::unique('master_jabatan', 'kode_jabatan')->whereNull('deleted_at')
            ],
            'nama_jabatan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'level' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean'
        ]);

        $jabatan = MasterJabatan::create([
            'kode_jabatan' => strtoupper($request->kode_jabatan),
            'nama_jabatan' => $request->nama_jabatan,
            'deskripsi' => $request->deskripsi,
            'level' => $request->level,
            'is_active' => $request->has('is_active'),
            'created_by' => Auth::id()
        ]);

        return redirect()->route('jabatan.index')
            ->with('success', 'Jabatan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MasterJabatan $jabatan)
    {
        $jabatan->load(['creator', 'updater', 'users']);
        $jabatan->loadCount('users');
        return view('master.jabatan.show', compact('jabatan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MasterJabatan $jabatan)
    {
        return view('master.jabatan.edit', compact('jabatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MasterJabatan $jabatan)
    {
        $request->validate([
            'kode_jabatan' => [
                'required',
                'string',
                'max:20',
                Rule::unique('master_jabatan', 'kode_jabatan')
                    ->whereNull('deleted_at')
                    ->ignore($jabatan->id)
            ],
            'nama_jabatan' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'level' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean'
        ]);

        $jabatan->update([
            'kode_jabatan' => strtoupper($request->kode_jabatan),
            'nama_jabatan' => $request->nama_jabatan,
            'deskripsi' => $request->deskripsi,
            'level' => $request->level,
            'is_active' => $request->has('is_active'),
            'updated_by' => Auth::id()
        ]);

        return redirect()->route('jabatan.index')
            ->with('success', 'Jabatan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MasterJabatan $jabatan)
    {
        // Check if jabatan is being used by any users
        if ($jabatan->users()->count() > 0) {
            return redirect()->route('jabatan.index')
                ->with('error', 'Jabatan tidak dapat dihapus karena masih digunakan oleh user.');
        }

        $jabatan->update(['deleted_by' => Auth::id()]);
        $jabatan->delete();

        return redirect()->route('jabatan.index')
            ->with('success', 'Jabatan berhasil dihapus.');
    }

    /**
     * Get data for DataTables
     */
    public function getData(Request $request)
    {
        $query = MasterJabatan::with(['creator', 'updater'])
            ->withCount('users');

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_jabatan', 'like', "%{$search}%")
                  ->orWhere('nama_jabatan', 'like', "%{$search}%");
            });
        }

        $jabatan = $query->orderBy('level', 'asc')
                        ->orderBy('nama_jabatan', 'asc')
                        ->get();

        return response()->json(['data' => $jabatan]);
    }
}
