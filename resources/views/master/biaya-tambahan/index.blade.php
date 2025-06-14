@extends('layouts.admin')

@section('title', 'Master Data Biaya Tambahan')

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
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Filter</h4>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('biaya-tambahan.index') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="kode_biaya">Kode Biaya</label>
                                <input type="text" 
                                    class="form-control" 
                                    id="kode_biaya" 
                                    name="kode_biaya" 
                                    value="{{ request('kode_biaya') }}"
                                    placeholder="Cari kode biaya...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="nama_biaya">Nama Biaya</label>
                                <input type="text" 
                                    class="form-control" 
                                    id="nama_biaya" 
                                    name="nama_biaya" 
                                    value="{{ request('nama_biaya') }}"
                                    placeholder="Cari nama biaya...">
                            </div>
                        </div>
                        <div class="col-md-3 mt-2">
                            <button type="submit" class="btn btn-primary">
                                <i data-feather="search" class="me-1"></i> Cari
                            </button>
                            <a href="{{ route('biaya-tambahan.index') }}" class="btn btn-warning">
                                <i data-feather="refresh-ccw" class="me-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Master Data Biaya Tambahan</h4>
                </div>
                @can('create_biaya_tambahan')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('biaya-tambahan.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Tambah Biaya Tambahan
                            </span>
                        </a>
                    </div>
                </div>
                @endcan
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        <div class="alert-body">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Biaya</th>
                                <th>Nama Biaya</th>
                                <th>Nominal</th>
                                <th>Satuan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($biayaTambahan as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item->kode_biaya }}</td>
                                <td>{{ $item->nama_biaya }}</td>
                                <td>{{ number_format($item->nominal, 2) }}</td>
                                <td>{{ $item->satuan }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->aktif ? 'success' : 'danger' }}">
                                        {{ $item->aktif ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            @can('edit_biaya_tambahan')
                                            <li>
                                                <a class="dropdown-item" href="{{ route('biaya-tambahan.edit', $item->id) }}">
                                                    <i data-feather="edit-2" class="me-50"></i>
                                                    <span>Edit</span>
                                                </a>
                                            </li>
                                            @endcan
                                            @can('delete_biaya_tambahan')
                                            <li>
                                                <form action="{{ route('biaya-tambahan.destroy', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                        <i data-feather="trash" class="me-50"></i>
                                                        <span>Delete</span>
                                                    </button>
                                                </form>
                                            </li>
                                            @endcan
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Data tidak ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 