@extends('layouts.admin')

@section('title', 'Daftar Karyawan')

@section('content')
<style>
    .dropdown-menu {
        position: absolute;
        transform: translate3d(0px, -38px, 0px) !important;
        top: 0px;
        left: 0px;
        will-change: transform;
    }
</style>
<div class="row">
    <div class="col-12">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="alert-body">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="alert-body">
                {{ session('error') }}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Daftar Karyawan</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        @can('create_karyawan')
                        <a href="{{ route('karyawan.create') }}" class="dt-button create-new btn btn-primary">
                            <i data-feather="plus"></i> Tambah Karyawan
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Jabatan</th>
                                <th>Lokasi</th>
                                <th>Role</th>
                                <th>Attendance</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($karyawan as $k)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $k->name }}</td>
                                <td>{{ $k->email }}</td>
                                <td>{{ $k->jabatan }}</td>
                                <td>{{ $k->lokasi->lokasi_nama ?? '-' }}</td>
                                <td>
                                    @foreach($k->roles as $role)
                                    <span class="badge bg-primary">{{ $role->name }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if($k->is_attn)
                                    <span class="badge bg-success">Aktif</span>
                                    @else
                                    <span class="badge bg-danger">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical" class="font-medium-3"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('edit_karyawan')
                                            <a class="dropdown-item" href="{{ route('karyawan.edit', $k->id) }}">
                                                <i data-feather="edit-2" class="font-medium-3 me-1"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @can('delete_karyawan')
                                            <form action="{{ route('karyawan.destroy', $k->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i data-feather="trash-2" class="font-medium-3 me-1"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                            @endcan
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
                </div>
                <div class="mt-2">
                    {{ $karyawan->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
