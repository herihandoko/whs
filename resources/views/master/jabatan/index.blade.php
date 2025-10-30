@extends('layouts.admin')

@section('title', 'Master Jabatan')

@section('content')
<div class="row">
    <div class="col-12">
        @include('master.jabatan.filter')
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Master Jabatan</h4>
                @can('create_jabatan')
                <a href="{{ route('jabatan.create') }}" class="btn btn-primary waves-effect waves-float waves-light">
                    <i data-feather="plus"></i> Tambah Jabatan
                </a>
                @endcan
            </div>
            <div class="card-body">
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Jabatan</th>
                                <th>Level</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Total User</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jabatan as $item)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $item->kode_jabatan }}</span>
                                </td>
                                <td>{{ $item->nama_jabatan }}</td>
                                <td>
                                    <span class="badge bg-info">Level {{ $item->level }}</span>
                                </td>
                                <td>{{ Str::limit($item->deskripsi, 50) }}</td>
                                <td>
                                    @if($item->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge rounded-pill badge-light-primary">{{ $item->users_count ?? 0 }}</span>
                                </td>
                                <td>{{ $item->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('view_jabatan')
                                            <a class="dropdown-item" href="{{ route('jabatan.show', $item->id) }}">
                                                <i data-feather="eye" class="me-50"></i>
                                                <span>Detail</span>
                                            </a>
                                            @endcan
                                            @can('edit_jabatan')
                                            <a class="dropdown-item" href="{{ route('jabatan.edit', $item->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @can('delete_jabatan')
                                            @if($item->users_count == 0)
                                            <form action="{{ route('jabatan.destroy', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin menghapus jabatan ini?')">
                                                    <i data-feather="trash" class="me-50"></i>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                            @else
                                            <div class="dropdown-item text-muted">
                                                <i data-feather="lock" class="me-50"></i>
                                                <span>Cannot Delete (Has Users)</span>
                                            </div>
                                            @endif
                                            @endcan
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $jabatan->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
