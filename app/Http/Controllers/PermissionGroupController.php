<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PermissionGroup;
use App\Models\Permission;

class PermissionGroupController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_roles|create_roles|edit_roles|delete_roles']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permissionGroups = PermissionGroup::withCount('permissions')->orderBy('sort_order')->get();
        return view('permission-groups.index', compact('permissionGroups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('permission-groups.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permission_groups,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        PermissionGroup::create($request->all());

        return redirect()->route('permission-groups.index')
            ->with('success', 'Permission group created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PermissionGroup $permissionGroup)
    {
        $permissions = $permissionGroup->permissions;
        return view('permission-groups.show', compact('permissionGroup', 'permissions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PermissionGroup $permissionGroup)
    {
        return view('permission-groups.edit', compact('permissionGroup'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PermissionGroup $permissionGroup)
    {
        $request->validate([
            'name' => 'required|unique:permission_groups,name,' . $permissionGroup->id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        $permissionGroup->update($request->all());

        return redirect()->route('permission-groups.index')
            ->with('success', 'Permission group updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PermissionGroup $permissionGroup)
    {
        // Check if group has permissions
        if ($permissionGroup->permissions()->count() > 0) {
            return redirect()->route('permission-groups.index')
                ->with('error', 'Cannot delete group that has permissions. Please reassign permissions first.');
        }

        $permissionGroup->delete();

        return redirect()->route('permission-groups.index')
            ->with('success', 'Permission group deleted successfully.');
    }

    public function managePermissions(PermissionGroup $permissionGroup)
    {
        $allPermissions = Permission::whereNull('group_id')->get();
        $groupPermissions = $permissionGroup->permissions;
        
        return view('permission-groups.manage-permissions', compact('permissionGroup', 'allPermissions', 'groupPermissions'));
    }

    public function updatePermissions(Request $request, PermissionGroup $permissionGroup)
    {
        $request->validate([
            'permissions' => 'array'
        ]);

        // Remove all permissions from this group
        Permission::where('group_id', $permissionGroup->id)->update(['group_id' => null]);

        // Assign selected permissions to this group
        if ($request->has('permissions')) {
            Permission::whereIn('id', $request->permissions)->update(['group_id' => $permissionGroup->id]);
        }

        return redirect()->route('permission-groups.show', $permissionGroup)
            ->with('success', 'Permissions updated successfully.');
    }
}
