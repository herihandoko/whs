@extends('layouts.admin')

@section('title', 'Users')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/tables/datatable/dataTables.bootstrap5.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/tables/datatable/responsive.bootstrap5.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/tables/datatable/buttons.bootstrap5.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/tables/datatable/rowGroup.bootstrap5.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/select/select2.min.css') }}">
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        @include('users.filter')
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Users</h4>
                <a href="{{ route('users.create') }}" class="btn btn-primary waves-effect waves-float waves-light">
                    <i data-feather="plus"></i> Tambah User
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Jabatan</th>
                                <th>Lokasi</th>
                                <th>Signature</th>
                                <th>Attendance</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->jabatan_name }}</td>
                                <td>{{ $user->lokasi->lokasi_nama ?? '-' }}</td>
                                <td>
                                    @if($user->signature)
                                        <img src="{{ route('test.signature', $user->id) . '?t=' . time() }}" class="img-fluid" style="max-height: 40px; cursor: pointer;" alt="Signature" data-bs-toggle="modal" data-bs-target="#signatureModal{{ $user->id }}">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->is_attn)
                                    <span class="badge bg-success">Aktif</span>
                                    @else
                                    <span class="badge bg-danger">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    @foreach($user->roles as $role)
                                        <span class="badge rounded-pill badge-light-success">{{ $role->name }}</span>
                                    @endforeach
                                </td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('users.edit', $user->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @if($user->id !== auth()->id())
                                            <button type="button" class="dropdown-item" onclick="confirmDelete({{ $user->id }}, '{{ $user->name }}')">
                                                <i data-feather="trash" class="me-50"></i>
                                                <span>Delete</span>
                                            </button>
                                            @endif
                                            @if(auth()->user() && auth()->user()->hasRole('super-admin') && $user->id !== auth()->id())
                                                <button type="button" class="dropdown-item" onclick="confirmImpersonate({{ $user->id }}, '{{ $user->name }}')">
                                                    <i data-feather="log-in" class="me-50"></i>
                                                    <span>Login as</span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $users->appends(request()->query())->links() }}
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
    $('#users-table').DataTable({
        responsive: true,
        order: [[3, 'desc']]
    });

    // Show session alerts with SweetAlert2
    @if (session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#28a745',
            confirmButtonText: 'OK'
        });
    @endif

    @if (session('error'))
        Swal.fire({
            title: 'Error!',
            text: '{{ session('error') }}',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    @endif
});

// Confirm Delete User
function confirmDelete(userId, userName) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Apakah Anda yakin ingin menghapus user "${userName}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create and submit form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `{{ url('users') }}/${userId}`;

            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';

            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';

            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Confirm Impersonate User
function confirmImpersonate(userId, userName) {
    Swal.fire({
        title: 'Konfirmasi Login',
        text: `Login sebagai "${userName}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Login!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `{{ url('impersonate') }}/${userId}`;
        }
    });
}
</script>

<!-- Signature Modals -->
@foreach($users as $user)
    @if($user->signature)
    <div class="modal fade" id="signatureModal{{ $user->id }}" tabindex="-1" aria-labelledby="signatureModalLabel{{ $user->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="signatureModalLabel{{ $user->id }}">Signature - {{ $user->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ route('test.signature', $user->id) . '?t=' . time() }}" class="img-fluid" alt="Signature">
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach
@endpush
