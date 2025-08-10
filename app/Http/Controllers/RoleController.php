<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use App\Models\PermissionGroup;
use App\Models\MasterDataLokasi;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_roles|create_roles|edit_roles|delete_roles']);
    }

    public function index(Request $request)
    {
        $roles = Role::withCount('users')->with(['permissions', 'locations']);

        if ($request->has('name') && !empty($request->name)) {
            $roles->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('group') && !empty($request->group)) {
            $group = PermissionGroup::where('name', $request->group)->first();
            if ($group) {
                $permissionIds = Permission::where('group_id', $group->id)->pluck('id');
                $roles->whereHas('permissions', function($query) use ($permissionIds) {
                    $query->whereIn('permissions.id', $permissionIds);
                });
            }
        }

        $roles = $roles->paginate(10);  
        $permissionGroups = PermissionGroup::with('permissions')->orderBy('sort_order')->get();
        return view('roles.index', compact('roles', 'permissionGroups'));
    }

    public function create()
    {
        $permissionGroups = PermissionGroup::with('permissions')->orderBy('sort_order')->get();
        $locations = MasterDataLokasi::orderBy('lokasi_nama')->get();
        return view('roles.create', compact('permissionGroups', 'locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'required|array',
            'locations' => 'nullable|array',
            'locations.*' => 'exists:master_data_lokasi,id'
        ]);

        $role = Role::create([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description,
            'guard_name' => 'web'
        ]);
        
        $role->syncPermissions($request->permissions);
        
        // Assign locations if provided
        if ($request->has('locations')) {
            $role->assignLocations($request->locations);
        }

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        $permissionGroups = PermissionGroup::with('permissions')->orderBy('sort_order')->get();
        $locations = MasterDataLokasi::orderBy('lokasi_nama')->get();
        return view('roles.edit', compact('role', 'permissionGroups', 'locations'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'permissions' => 'required|array',
            'locations' => 'nullable|array',
            'locations.*' => 'exists:master_data_lokasi,id'
        ]);

        $role->update([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description
        ]);
        
        $role->syncPermissions($request->permissions);
        
        // Sync locations
        $role->assignLocations($request->locations ?? []);

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        if ($role->name === 'super-admin') {
            return redirect()->route('roles.index')
                ->with('error', 'Cannot delete super-admin role.');
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }

    /**
     * Assign locations to a role
     */
    public function assignLocations(Request $request, Role $role)
    {
        $request->validate([
            'locations' => 'required|array',
            'locations.*' => 'exists:master_data_lokasi,id'
        ]);

        $role->assignLocations($request->locations);

        return response()->json([
            'success' => true,
            'message' => 'Locations assigned successfully'
        ]);
    }

    /**
     * Remove locations from a role
     */
    public function removeLocations(Request $request, Role $role)
    {
        $request->validate([
            'locations' => 'required|array',
            'locations.*' => 'exists:master_data_lokasi,id'
        ]);

        $role->removeLocations($request->locations);

        return response()->json([
            'success' => true,
            'message' => 'Locations removed successfully'
        ]);
    }
}
