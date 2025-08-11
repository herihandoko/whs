@extends('layouts.admin')

@section('title', 'Edit Role')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Role: {{ $role->name }}</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('roles.index') }}" class="dt-button btn btn-warning">
                            <span>
                                <i data-feather="arrow-left"></i> Kembali
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('roles.update', $role->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="row mb-1 mt-2">
                        <div class="col-sm-3">
                            <label class="col-form-label" for="name">Role Name</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="name"
                                name="name"
                                value="{{ old('name', $role->name) }}"
                                {{ $role->name === 'super-admin' ? 'readonly' : '' }}
                                required />
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-1">
                        <div class="col-sm-3">
                            <label class="col-form-label" for="display_name">Display Name</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('display_name') is-invalid @enderror"
                                id="display_name" name="display_name" placeholder="Enter display name" 
                                value="{{ old('display_name', $role->display_name) }}" required />
                            @error('display_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-1">
                        <div class="col-sm-3">
                            <label class="col-form-label" for="description">Description</label>
                        </div>
                        <div class="col-sm-9">
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                id="description" name="description" rows="3" placeholder="Enter role description">{{ old('description', $role->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-1">
                        <div class="col-12">
                            <h4 class="mt-2 pt-50">Role Locations</h4>
                            <p class="text-muted">Select locations that this role can access:</p>
                            <div class="row">
                                @foreach($locations as $location)
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                            name="locations[]" 
                                            value="{{ $location->id }}" 
                                            id="location_{{ $location->id }}"
                                            {{ $role->locations->contains($location->id) ? 'checked' : '' }}
                                            {{ (old('locations') && in_array($location->id, old('locations'))) ? 'checked' : '' }} />
                                        <label class="form-check-label" for="location_{{ $location->id }}">
                                            <strong>{{ $location->lokasi_nama }}</strong>
                                            @if($location->lokasi_kota)
                                                <br><small class="text-muted">{{ $location->lokasi_kota }}</small>
                                            @endif
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @error('locations')
                                <div class="text-danger mt-1">
                                    <strong>{{ $message }}</strong>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-1">
                        <div class="col-12">
                            <h4 class="mt-2 pt-50">Role Permissions</h4>
                            <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                                <table class="table table-flush-spacing">
                                    <tbody>
                                        <tr>
                                            <td class="text-nowrap fw-bolder">
                                                Administrator Access
                                                <span data-bs-toggle="tooltip" data-bs-placement="top" title="Allows a full access to the system">
                                                    <i data-feather="info"></i>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="select-all" />
                                                    <label class="form-check-label" for="select-all">Select All</label>
                                                </div>
                                            </td>
                                        </tr>
                                        @foreach($permissionGroups as $group)
                                        <tr>
                                            <td class="text-nowrap fw-bolder">
                                                <i data-feather="{{ $group->icon }}" class="me-1"></i>
                                                {{ $group->display_name }}
                                                @if($group->description)
                                                <span data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $group->description }}">
                                                    <i data-feather="info"></i>
                                                </span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $menuItems = group_permissions_by_menu($group->permissions);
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
                                                                        <input class="form-check-input" type="checkbox"
                                                                            name="permissions[]"
                                                                            value="{{ $permission->name }}"
                                                                            id="permission_{{ $permission->id }}"
                                                                            {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
                                                                            {{ $role->name === 'super-admin' ? '' : '' }}
                                                                            {{ (old('permissions') && in_array($permission->name, old('permissions'))) ? 'checked' : '' }} />
                                                                        <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                                            <span class="badge rounded-pill badge-light-primary">{{ $parsed['action'] }}</span>
                                                                        </label>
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
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @error('permissions')
                                <div class="text-danger mt-1">
                                    <strong>{{ $message }}</strong>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary me-1">
                                <i data-feather="save" class="me-1"></i> Update
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
$(document).ready(function() {
    // Select All checkbox click
    $('#select-all').on('click', function() {
        if (!$('input[name="permissions[]"]').is(':disabled')) {
            $('input[name="permissions[]"]:not(:disabled)').prop('checked', this.checked);
        }
    });

    // Update select all if all checkboxes are selected
    $('input[name="permissions[]"]').on('change', function() {
        var allChecked = $('input[name="permissions[]"]:not(:disabled):not(:checked)').length === 0;
        $('#select-all').prop('checked', allChecked);
    });

    // Set initial state of select all checkbox
    var allChecked = $('input[name="permissions[]"]:not(:disabled):not(:checked)').length === 0;
    $('#select-all').prop('checked', allChecked);
});
</script>
@endpush
