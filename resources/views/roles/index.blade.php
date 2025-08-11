@extends('layouts.admin')

@section('title', 'Roles')

@section('content')
<div class="row">
    <div class="col-12">
        @include('roles.filter', ['permissionGroups' => $permissionGroups])
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Roles</h4>
                </div>
                @can('create_roles')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('roles.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Tambah Role
                            </span>
                        </a>
                    </div>
                </div>
                @endcan
            </div>
            <div class="card-body">
                <br/>
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        <div class="alert-body">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        <div class="alert-body">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 50px">No</th>
                                <th>Role</th>
                                <th>Display Name</th>
                                <th>Users</th>
                                <th>Permissions</th>
                                <th>Locations</th>
                                <th>Created Date</th>
                                <th style="width: 150px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($roles as $role)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ ucfirst($role->name) }}</td>
                                <td>{{ $role->display_name ?? '-' }}</td>
                                <td>{{ $role->users_count }}</td>
                                <td>
                                    <span class="badge rounded-pill badge-light-success">
                                        {{ $role->permissions->count() }} Permissions
                                    </span>
                                    <button type="button" class="btn btn-sm btn-outline-primary ms-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#permissionsModal{{ $role->id }}">
                                        <i data-feather="eye"></i>
                                    </button>
                                </td>
                                <td>
                                    @if($role->locations->count() > 0)
                                        <span class="badge rounded-pill badge-light-info">
                                            {{ $role->locations->count() }} Locations
                                        </span>
                                        <button type="button" class="btn btn-sm btn-outline-info ms-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#locationsModal{{ $role->id }}">
                                            <i data-feather="map-pin"></i>
                                        </button>
                                    @else
                                        <span class="badge rounded-pill badge-light-warning">No Locations</span>
                                    @endif
                                </td>
                                <td>{{ $role->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('edit_roles')
                                            <a class="dropdown-item" href="{{ route('roles.edit', $role->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @if($role->name !== 'super-admin' && auth()->user()->can('delete_roles'))
                                            <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item" onclick="return confirm('Are you sure you want to delete this role?')">
                                                    <i data-feather="trash" class="me-50"></i>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $roles->appends(request()->except('page'))->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Permissions Modals -->
@foreach($roles as $role)
<div class="modal fade" id="permissionsModal{{ $role->id }}" tabindex="-1" aria-labelledby="permissionsModalLabel{{ $role->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="permissionsModalLabel{{ $role->id }}">
                    Permissions for Role: {{ ucfirst($role->name) }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Group</th>
                                <th>Menu Items & Permissions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($permissionGroups as $group)
                            @php
                                $groupPermissions = $role->permissions->where('group_id', $group->id);
                            @endphp
                            @if($groupPermissions->count() > 0)
                            <tr>
                                <td>
                                    <strong>
                                        <i data-feather="{{ $group->icon }}" class="me-1"></i>
                                        {{ $group->display_name }}
                                    </strong>
                                </td>
                                <td>
                                    @php
                                        $menuItems = group_permissions_by_menu($groupPermissions);
                                    @endphp

                                    @foreach($menuItems as $menuItem => $permissions)
                                    <div class="mb-1">
                                        <div class="fw-bold text-primary mb-1">{{ $menuItem }}</div>
                                        <div class="row">
                                            @foreach($permissions as $permission)
                                            @php
                                                $parsed = parse_permission_name($permission->name);
                                            @endphp
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <span class="badge rounded-pill badge-light-primary me-1 mb-1">
                                                                {{ $parsed['action'] }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endforeach
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Locations Modals -->
@foreach($roles as $role)
@if($role->locations->count() > 0)
<div class="modal fade" id="locationsModal{{ $role->id }}" tabindex="-1" aria-labelledby="locationsModalLabel{{ $role->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="locationsModalLabel{{ $role->id }}">
                    Locations for Role: {{ ucfirst($role->name) }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Location Name</th>
                                <th>City</th>
                                <th>Province</th>
                                <th>Country</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($role->locations as $location)
                            <tr>
                                <td><strong>{{ $location->lokasi_nama }}</strong></td>
                                <td>{{ $location->lokasi_kota ?? '-' }}</td>
                                <td>{{ $location->lokasi_provinsi ?? '-' }}</td>
                                <td>{{ $location->lokasi_negara ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach
@endsection

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/tables/datatable/dataTables.bootstrap5.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/tables/datatable/responsive.bootstrap5.min.css') }}">
@endpush

@push('js')
<script src="{{ asset('app-assets/vendors/js/tables/datatable/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/tables/datatable/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/tables/datatable/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/tables/datatable/responsive.bootstrap5.min.js') }}"></script>

<script>
$(document).ready(function() {
    $('#roles-table').DataTable({
        responsive: true,
        order: [[6, 'desc']]
    });
});
</script>
@endpush
