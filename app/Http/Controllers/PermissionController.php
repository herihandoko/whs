<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;
use App\Models\PermissionGroup;
use Yajra\DataTables\Facades\DataTables;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:view_permissions|create_permissions|edit_permissions|delete_permissions']);
    }

    public function index(Request $request)
    {
        $query = Permission::with('group');

        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('group') && !empty($request->group)) {
            $group = PermissionGroup::where('name', $request->group)->first();
            if ($group) {
                $query->where('group_id', $group->id);
            }
        }

        $permissions = $query->paginate(10);
        $permissionGroups = PermissionGroup::orderBy('sort_order')->get();
        
        return view('permissions.index', compact('permissions', 'permissionGroups'));
    }

    public function data()
    {
        $permissions = Permission::query();

        return DataTables::of($permissions)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $btn = '<div class="dropdown">
                    <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i data-feather="more-vertical"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item edit-permission" href="javascript:void(0)" data-id="'.$row->id.'">
                            <i data-feather="edit-2" class="me-50"></i>
                            <span>Edit</span>
                        </a>
                        <a class="dropdown-item delete-permission" href="javascript:void(0)" data-id="'.$row->id.'">
                            <i data-feather="trash" class="me-50"></i>
                            <span>Delete</span>
                        </a>
                    </div>
                </div>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        return view('permissions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name',
            'guard_name' => 'required'
        ]);

        Permission::create([
            'name' => $request->name,
            'guard_name' => $request->guard_name
        ]);

        return redirect()->route('permissions.index')
            ->with('success', 'Permission created successfully.');
    }

    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name,'.$permission->id,
            'guard_name' => 'required'
        ]);

        $permission->update([
            'name' => $request->name,
            'guard_name' => $request->guard_name
        ]);

        return redirect()->route('permissions.index')
            ->with('success', 'Permission updated successfully.');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()->route('permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }
} 