@extends('layouts.admin')

@section('title', 'Master Data Supplier')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Filter</h4>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('supplier.index') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="kode_supplier">Kode Supplier</label>
                                <input type="text" 
                                    class="form-control" 
                                    id="kode_supplier" 
                                    name="kode_supplier" 
                                    value="{{ request('kode_supplier') }}"
                                    placeholder="Cari kode supplier...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="nama_supplier">Nama Supplier</label>
                                <input type="text" 
                                    class="form-control" 
                                    id="nama_supplier" 
                                    name="nama_supplier" 
                                    value="{{ request('nama_supplier') }}"
                                    placeholder="Cari nama supplier...">
                            </div>
                        </div>
                        <div class="col-md-3 mt-2">
                            <button type="submit" class="btn btn-primary">
                                <i data-feather="search" class="me-1"></i> Cari
                            </button>
                            <a href="{{ route('supplier.index') }}" class="btn btn-warning">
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
                    <h4 class="mb-0">Master Data Supplier</h4>
                </div>
                @can('create_supplier')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('supplier.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Tambah Supplier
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
                                <th>Kode Supplier</th>
                                <th>Nama Supplier</th>
                                <th>Telepon</th>
                                <th>Email</th>
                                <th>Kontak Person</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($supplier as $item)
                            <tr>
                                <td>{{ $loop->iteration + $supplier->firstItem() - 1 }}</td>
                                <td>{{ $item->kode_supplier }}</td>
                                <td>{{ $item->nama_supplier }}</td>
                                <td>{{ $item->telepon }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->kontak_person }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('edit_supplier')
                                            <a class="dropdown-item" href="{{ route('supplier.edit', $item->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @can('delete_supplier')
                                            <form action="{{ route('supplier.destroy', $item->id) }}" method="POST" class="d-inline">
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
                                <td colspan="7" class="text-center">Data tidak ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center mt-2">
                        {{ $supplier->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 