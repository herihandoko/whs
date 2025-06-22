<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_users|create_users|edit_users|delete_users']);
    }

    public function index(Request $request)
    {
        $query = User::with(['roles', 'lokasi']);

        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('email') && !empty($request->email)) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        $users = $query->paginate(10);
        $roles = Role::all();
        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        $lokasi = \App\Models\MasterDataLokasi::all();
        return view('users.create', compact('roles', 'lokasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required',
            'jabatan' => 'required',
            'id_lokasi' => 'required|exists:master_data_lokasi,id',
            'is_attn' => 'nullable|in:1',
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'jabatan' => $request->jabatan,
            'id_lokasi' => $request->id_lokasi,
            'is_attn' => $request->is_attn ?? false,
            'created_by' => auth()->id()
        ];

        // Handle signature upload
        if ($request->hasFile('signature')) {
            $signature = $request->file('signature');
            $signatureName = time() . '_' . $request->name . '.' . $signature->getClientOriginalExtension();
            $signature->storeAs('public/signatures', $signatureName);
            $data['signature'] = 'signatures/' . $signatureName;
        }

        $user = User::create($data);
        $user->assignRole($request->role);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $lokasi = \App\Models\MasterDataLokasi::all();
        return view('users.edit', compact('user', 'roles', 'lokasi'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required',
            'jabatan' => 'required',
            'id_lokasi' => 'required|exists:master_data_lokasi,id',
            'is_attn' => 'nullable|in:1',
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'jabatan' => $request->jabatan,
            'id_lokasi' => $request->id_lokasi,
            'is_attn' => $request->is_attn ?? false,
            'updated_by' => auth()->id()
        ];

        if ($request->password) {
            $data['password'] = bcrypt($request->password);
        }

        // Handle signature upload
        if ($request->hasFile('signature')) {
            // Delete old signature if exists
            if ($user->signature && \Storage::disk('public')->exists($user->signature)) {
                \Storage::disk('public')->delete($user->signature);
            }
            
            $signature = $request->file('signature');
            $signatureName = time() . '_' . $request->name . '.' . $signature->getClientOriginalExtension();
            $signature->storeAs('public/signatures', $signatureName);
            $data['signature'] = 'signatures/' . $signatureName;
        }

        $user->update($data);
        $user->syncRoles([$request->role]);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->deleted_by = auth()->id();
        $user->save();
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}
