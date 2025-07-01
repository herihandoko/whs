<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Models\Permission;
use App\Models\PermissionGroup;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_roles|create_roles|edit_roles|delete_roles']);
    }

    public function index(Request $request)
    {
        $roles = Role::withCount('users')->with('permissions');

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
        return view('roles.create', compact('permissionGroups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'required|array'
        ]);

        $role = Role::create(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        $permissionGroups = PermissionGroup::with('permissions')->orderBy('sort_order')->get();
        return view('roles.edit', compact('role', 'permissionGroups'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
            'permissions' => 'required|array'
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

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
}
