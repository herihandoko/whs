@extends('layouts.admin')

@section('title', 'Master Data Satuan')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Filter Form -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Filter</h4>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('satuan.index') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label">Kode Satuan</label>
                                <input type="text" class="form-control" name="kode_satuan" value="{{ request('kode_satuan') }}" placeholder="Cari kode satuan...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label">Nama Satuan</label>
                                    <input type="text" class="form-control" name="nama_satuan" value="{{ request('nama_satuan') }}" placeholder="Cari nama satuan...">
                            </div>
                        </div>
                        <div class="col-md-12 mt-1 align-self-end">
                            <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                                <i data-feather="search"></i> Cari
                            </button>
                            <a href="{{ route('satuan.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                                <i data-feather="refresh-ccw"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Master Data Satuan</h4>
                </div>
                @can('create_satuan')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('satuan.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Tambah Satuan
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
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Satuan</th>
                                <th>Nama Satuan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($satuan as $item)
                            <tr>
                                <td>{{ $loop->iteration + $satuan->firstItem() - 1 }}</td>
                                <td>{{ $item->kode_satuan }}</td>
                                <td>{{ $item->nama_satuan }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('edit_satuan')
                                            <a class="dropdown-item" href="{{ route('satuan.edit', $item->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @can('delete_satuan')
                                            <form action="{{ route('satuan.destroy', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i data-feather="trash" class="me-50"></i>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Data tidak ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-2">
                        {{ $satuan->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection