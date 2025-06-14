<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MasterDataLokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class MasterKaryawanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_karyawan', ['only' => ['index', 'show']]);
        $this->middleware('permission:create_karyawan', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit_karyawan', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_karyawan', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $query = User::query();

        // Filter nama
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Filter email
        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        // Filter jabatan
        if ($request->filled('jabatan')) {
            $query->where('jabatan', 'like', '%' . $request->jabatan . '%');
        }

        // Filter lokasi
        if ($request->filled('id_lokasi')) {
            $query->where('id_lokasi', $request->id_lokasi);
        }

        $karyawan = $query->with('lokasi')->paginate(10);
        $lokasi = MasterDataLokasi::all();
        
        return view('master.karyawan.index', compact('karyawan', 'lokasi'));
    }

    public function create()
    {
        $roles = Role::all();
        $lokasi = MasterDataLokasi::all();
        return view('master.karyawan.create', compact('roles', 'lokasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'jabatan' => 'required|string|max:255',
            'id_lokasi' => 'required|exists:master_data_lokasi,id',
            'is_attn' => 'nullable|in:1',
            'roles' => 'required|array'
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'jabatan' => $request->jabatan,
                'id_lokasi' => $request->id_lokasi,
                'is_attn' => $request->is_attn ?? false,
                'created_by' => auth()->id()
            ]);

            // Get role names from IDs
            $roleNames = Role::whereIn('id', $request->roles)->pluck('name')->toArray();
            $user->assignRole($roleNames);

            DB::commit();
            return redirect()->route('karyawan.index')
                ->with('success', 'Data karyawan berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $karyawan = User::findOrFail($id);
        $roles = Role::all();
        $lokasi = MasterDataLokasi::all();
        return view('master.karyawan.edit', compact('karyawan', 'roles', 'lokasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'jabatan' => 'required|string|max:255',
            'id_lokasi' => 'required|exists:master_data_lokasi,id',
            'is_attn' => 'nullable|in:1',
            'roles' => 'required|array'
        ]);

        DB::beginTransaction();
        try {
            $user = User::findOrFail($id);
            
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'jabatan' => $request->jabatan,
                'id_lokasi' => $request->id_lokasi,
                'is_attn' => $request->is_attn ?? false,
                'updated_by' => auth()->id()
            ];

            if ($request->filled('password')) {
                $request->validate([
                    'password' => 'required|string|min:8|confirmed'
                ]);
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            // Get role names from IDs
            $roleNames = Role::whereIn('id', $request->roles)->pluck('name')->toArray();
            $user->syncRoles($roleNames);

            DB::commit();
            return redirect()->route('karyawan.index')
                ->with('success', 'Data karyawan berhasil diperbarui');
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
            $user = User::findOrFail($id);
            $user->deleted_by = auth()->id();
            $user->save();
            $user->delete();
            DB::commit();
            return redirect()->route('karyawan.index')
                ->with('success', 'Data karyawan berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
