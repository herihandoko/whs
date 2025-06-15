@extends('layouts.admin')

@section('title', 'Edit Role')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Role</h4>
                <a href="{{ route('roles.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                    <i data-feather="arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('roles.update', $role->id) }}" class="form form-horizontal">
                    @csrf
                    @method('PUT')
                    <div class="row mb-1">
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
                                        @foreach($permissions->groupBy(function($item) {
                                            $parts = explode('_', $item->name);
                                            return count($parts) > 1 ? $parts[1] : 'other';
                                        }) as $module => $modulePermissions)
                                        <tr>
                                            <td class="text-nowrap fw-bolder">{{ ucfirst($module) }}</td>
                                            <td>
                                                <div class="d-flex flex-wrap">
                                                    @foreach($modulePermissions as $permission)
                                                    <div class="form-check me-3 me-lg-5 mb-2">
                                                        <input class="form-check-input" type="checkbox" 
                                                            name="permissions[]" 
                                                            value="{{ $permission->name }}"
                                                            id="permission_{{ $permission->id }}"
                                                            {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
                                                            {{ $role->name === 'super-admin' ? '' : '' }}
                                                            {{ (old('permissions') && in_array($permission->name, old('permissions'))) ? 'checked' : '' }} />
                                                        <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                            {{ ucfirst(explode('_', $permission->name)[0]) }}
                                                        </label>
                                                    </div>
                                                    @endforeach
                                                </div>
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
                        <div class="col-sm-9 offset-sm-3">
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
