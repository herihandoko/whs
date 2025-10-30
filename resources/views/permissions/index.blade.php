@extends('layouts.admin')

@section('title', 'Permissions')

@section('content')
<div class="row">
    <div class="col-12">
        @include('permissions.filter')
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Permissions</h4>
                <a href="{{ route('permissions.create') }}" class="btn btn-primary waves-effect waves-float waves-light">
                    <i data-feather="plus"></i> Tambah Permission
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Permission Group</th>
                                <th>Menu Item</th>
                                <th>Actions</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $currentGroup = null;
                                $currentMenuItem = null;
                            @endphp
                            @foreach($permissions as $permission)
                                @php
                                    $parsed = parse_permission_name($permission->name);
                                    $groupName = $permission->group ? $permission->group->display_name : 'Unassigned';
                                @endphp
                                <tr>
                                    <td>
                                        @if($currentGroup !== $groupName)
                                            <strong>
                                                <i data-feather="{{ $permission->group ? $permission->group->icon : 'folder' }}" class="me-1"></i>
                                                {{ $groupName }}
                                            </strong>
                                            @php $currentGroup = $groupName; @endphp
                                        @endif
                                    </td>
                                    <td>
                                        @if($currentMenuItem !== $parsed['menu_item'])
                                            <strong>{{ $parsed['menu_item'] }}</strong>
                                            @php $currentMenuItem = $parsed['menu_item']; @endphp
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill badge-light-primary">{{ $parsed['action'] }}</span>
                                    </td>
                                    <td>{{ $permission->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i data-feather="more-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('permissions.edit', $permission->id) }}">
                                                    <i data-feather="edit-2" class="me-50"></i>
                                                    <span>Edit</span>
                                                </a>
                                                <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item" onclick="return confirm('Are you sure you want to delete this permission?')">
                                                        <i data-feather="trash" class="me-50"></i>
                                                        <span>Delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $permissions->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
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
    var table = $('#permissions-table').DataTable({
        responsive: true,
        order: [[3, 'desc']],
        drawCallback: function() {
            feather.replace();
        }
    });
});
</script>
@endpush
