@extends('layouts.admin')

@section('title', 'Master Data Sparepart')

@section('content')
<div class="row">
    <div class="col-12">
        @include('sparepart.filter')
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Master Data Sparepart</h4>
                </div>
                @can('create_sparepart')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('sparepart.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Tambah Sparepart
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
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Part</th>
                                <th>Nama Part</th>
                                <th>Ukuran</th>
                                <th>Merek</th>
                                <th>Jenis</th>
                                <th>Kelompok</th>
                                <th>Supplier</th>
                                <th>Satuan</th>
                                <th>Peringatan Stock</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($spareparts as $sparepart)
                            <tr>
                                <td>{{ $loop->iteration + $spareparts->firstItem() - 1 }}</td>
                                <td>{{ $sparepart->nomor_part }}</td>
                                <td>{{ $sparepart->nama_part }}</td>
                                <td>{{ $sparepart->ukuran_sparepart }}</td>
                                <td>{{ $sparepart->merek ? $sparepart->merek->nama_merek : '-' }}</td>
                                <td>{{ $sparepart->jenis ? $sparepart->jenis->nama_jenis : '-' }}</td>
                                <td>{{ $sparepart->kelompok ? $sparepart->kelompok->nama_kelompok : '-' }}</td>
                                <td>{{ $sparepart->supplier ? $sparepart->supplier->nama_supplier : '-' }}</td>
                                <td>{{ $sparepart->satuan ? $sparepart->satuan->nama_satuan : '-' }}</td>
                                <td>{{ $sparepart->peringatan_stock }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('edit_sparepart')
                                            <a class="dropdown-item" href="{{ route('sparepart.edit', $sparepart->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @can('delete_sparepart')
                                            <form action="{{ route('sparepart.destroy', $sparepart->id) }}" method="POST" class="d-inline">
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
                                <td colspan="11" class="text-center">Data tidak ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $spareparts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
