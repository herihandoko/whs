@extends('layouts.admin')

@section('title', 'Master Data Supplier')

@section('content')
<div class="row">
    <div class="col-12">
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
                <!-- Filter Form -->
                <div class="row mb-2">
                    <div class="col-12">
                        <form method="GET" action="{{ route('supplier.index') }}">
                            <div class="row">
                                <div class="col-md-4 mb-1">
                                    <label class="form-label">Kode Supplier</label>
                                    <input type="text" class="form-control" name="kode_supplier" value="{{ request('kode_supplier') }}" placeholder="Cari kode supplier...">
                                </div>
                                <div class="col-md-4 mb-1">
                                    <label class="form-label">Nama Supplier</label>
                                    <input type="text" class="form-control" name="nama_supplier" value="{{ request('nama_supplier') }}" placeholder="Cari nama supplier...">
                                </div>
                                <div class="col-md-4 mb-1 align-self-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i data-feather="search"></i> Cari
                                    </button>
                                    <a href="{{ route('supplier.index') }}" class="btn btn-warning">
                                        <i data-feather="refresh-ccw"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Kota</th>
                                <th>Propinsi</th>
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
                                <td>{{ $item->alamat }}</td>
                                <td>{{ $item->kota }}</td>
                                <td>{{ $item->propinsi }}</td>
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
                                <td colspan="10" class="text-center">Data tidak ditemukan</td>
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