<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MasterJabatan;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_users|create_users|edit_users|delete_users'])->except(['impersonate', 'leaveImpersonate']);
    }

    public function index(Request $request)
    {
        $query = User::with(['roles', 'lokasi', 'jabatan']);

        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('email') && !empty($request->email)) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }
        $query->orderBy('created_at', 'desc');
        $users = $query->paginate(10);
        $roles = Role::all();
        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::all();
        $lokasi = \App\Models\MasterDataLokasi::all();
        $jabatan = MasterJabatan::where('is_active', true)->orderBy('level', 'asc')->orderBy('nama_jabatan', 'asc')->get();
        return view('users.create', compact('roles', 'lokasi', 'jabatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required',
            'jabatan_id' => 'required|exists:master_jabatan,id',
            'id_lokasi' => 'required|exists:master_data_lokasi,id',
            'is_attn' => 'nullable|in:1',
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'jabatan_id' => $request->jabatan_id,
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
        $jabatan = MasterJabatan::where('is_active', true)->orderBy('level', 'asc')->orderBy('nama_jabatan', 'asc')->get();
        return view('users.edit', compact('user', 'roles', 'lokasi', 'jabatan'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required',
            'jabatan_id' => 'required|exists:master_jabatan,id',
            'id_lokasi' => 'required|exists:master_data_lokasi,id',
            'is_attn' => 'nullable|in:1',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'delete_avatar' => 'nullable|boolean',
            'delete_signature' => 'nullable|boolean'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'jabatan_id' => $request->jabatan_id,
            'id_lokasi' => $request->id_lokasi,
            'is_attn' => $request->is_attn ?? false,
            'updated_by' => auth()->id()
        ];

        if ($request->password) {
            $data['password'] = bcrypt($request->password);
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatarFile = $request->file('avatar');
            $avatarData = base64_encode(file_get_contents($avatarFile->getRealPath()));
            $data['avatar'] = $avatarData;
        }

        // Handle signature upload
        if ($request->hasFile('signature')) {
            $signatureFile = $request->file('signature');
            $signatureData = base64_encode(file_get_contents($signatureFile->getRealPath()));
            $data['signature'] = $signatureData;
        }

        // Handle delete avatar
        if ($request->delete_avatar) {
            $data['avatar'] = null;
        }

        // Handle delete signature
        if ($request->delete_signature) {
            $data['signature'] = null;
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

    // Impersonate (Login as User)
    public function impersonate(User $user)
    {
        // Only allow if not already impersonating
        if (!session()->has('impersonate')) {
            session(['impersonate' => Auth::id()]);
        }
        Auth::login($user);
        return redirect('/')->with('success', 'Anda sekarang login sebagai ' . $user->name);
    }

    // Leave impersonate (Switch back to admin)
    public function leaveImpersonate()
    {
        // Add logging for debugging
        Log::info('leaveImpersonate method called', [
            'user_id' => auth()->id(),
            'user_name' => auth()->user()->name,
            'session_impersonate' => session('impersonate'),
            'has_impersonate_session' => session()->has('impersonate')
        ]);

        // Check if user is currently impersonating
        if (!session()->has('impersonate')) {
            return redirect('/')->with('error', 'Tidak ada sesi impersonate.');
        }

        $adminId = session('impersonate');

        // Direct login by ID - much simpler!
        Auth::loginUsingId($adminId);

        // Clear impersonate session
        session()->forget('impersonate');

        Log::info('Successfully switched back to admin', [
            'admin_id' => $adminId,
            'admin_name' => auth()->user()->name
        ]);

        return redirect('/users')->with('success', 'Kembali ke akun admin.');
    }

    // Test method to bypass all middleware
    public function leaveImpersonateTest()
    {
        // This method bypasses all middleware
        if (!session()->has('impersonate')) {
            return response()->json(['error' => 'No impersonate session']);
        }

        $adminId = session('impersonate');
        Auth::loginUsingId($adminId);
        session()->forget('impersonate');

        return response()->json([
            'success' => true,
            'admin_id' => $adminId
        ]);
    }
}
