@extends('layouts.admin')

@section('title', 'Master Data Kelompok')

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
                <form method="GET" action="{{ route('kelompok.index') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="kode_kelompok">Kode Kelompok</label>
                                <input type="text" 
                                    class="form-control" 
                                    id="kode_kelompok" 
                                    name="kode_kelompok" 
                                    value="{{ request('kode_kelompok') }}"
                                    placeholder="Cari kode kelompok...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="nama_kelompok">Nama Kelompok</label>
                                <input type="text" 
                                    class="form-control" 
                                    id="nama_kelompok" 
                                    name="nama_kelompok" 
                                    value="{{ request('nama_kelompok') }}"
                                    placeholder="Cari nama kelompok...">
                            </div>
                        </div>
                        <div class="col-md-3 mt-2">
                            <button type="submit" class="btn btn-primary">
                                <i data-feather="search" class="me-1"></i> Cari
                            </button>
                            <a href="{{ route('kelompok.index') }}" class="btn btn-warning">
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
                    <h4 class="mb-0">Master Data Kelompok</h4>
                </div>
                @can('create_kelompok')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('kelompok.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Tambah Kelompok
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
                                <th>Kode Kelompok</th>
                                <th>Nama Kelompok</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kelompok as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->kode_kelompok }}</td>
                                <td>{{ $item->nama_kelompok }}</td>
                                <td>{{ $item->deskripsi }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            @can('edit_kelompok')
                                            <li>
                                                <a class="dropdown-item" href="{{ route('kelompok.edit', $item->id) }}">
                                                    <i data-feather="edit-2" class="me-50"></i>
                                                    <span>Edit</span>
                                                </a>
                                            </li>
                                            @endcan
                                            @can('delete_kelompok')
                                            <li>
                                                <form action="{{ route('kelompok.destroy', $item->id) }}" method="POST" class="d-inline">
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
                                <td colspan="5" class="text-center">Data tidak ditemukan</td>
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