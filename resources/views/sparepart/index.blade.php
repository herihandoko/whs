@extends('layouts.admin')

@section('title', 'Master Data Sparepart')

@section('content')
<div class="row">
    <div class="col-12">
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
                <!-- Filter Form -->
                <div class="row mb-2">
                    <div class="col-12">
                        <form method="GET" action="{{ route('sparepart.index') }}">
                            <div class="row">
                                <div class="col-md-3 mb-1">
                                    <label class="form-label">Nomor Part</label>
                                    <input type="text" class="form-control" name="nomor_part" value="{{ request('nomor_part') }}" placeholder="Cari nomor part...">
                                </div>
                                <div class="col-md-3 mb-1">
                                    <label class="form-label">Nama Part</label>
                                    <input type="text" class="form-control" name="nama_part" value="{{ request('nama_part') }}" placeholder="Cari nama part...">
                                </div>
                                <div class="col-md-3 mb-1">
                                    <label class="form-label">Merek</label>
                                    <select name="merek_id" class="form-control">
                                        <option value="">Semua Merek</option>
                                        @foreach($mereks as $merek)
                                        <option value="{{ $merek->id }}" {{ request('merek_id') == $merek->id ? 'selected' : '' }}>
                                            {{ $merek->nama_merek }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-1">
                                    <label class="form-label">Jenis</label>
                                    <select name="jenis_id" class="form-control">
                                        <option value="">Semua Jenis</option>
                                        @foreach($jenisBarangs as $jenis)
                                        <option value="{{ $jenis->id }}" {{ request('jenis_id') == $jenis->id ? 'selected' : '' }}>
                                            {{ $jenis->nama_jenis }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-1">
                                    <label class="form-label">Kelompok</label>
                                    <select name="kelompok_id" class="form-control">
                                        <option value="">Semua Kelompok</option>
                                        @foreach($kelompoks as $kelompok)
                                        <option value="{{ $kelompok->id }}" {{ request('kelompok_id') == $kelompok->id ? 'selected' : '' }}>
                                            {{ $kelompok->nama_kelompok }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-1">
                                    <label class="form-label">Supplier</label>
                                    <select name="supplier_id" class="form-control">
                                        <option value="">Semua Supplier</option>
                                        @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->nama_supplier }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-1">
                                    <label class="form-label">Satuan</label>
                                    <select name="satuan_id" class="form-control">
                                        <option value="">Semua Satuan</option>
                                        @foreach($satuans as $satuan)
                                        <option value="{{ $satuan->id }}" {{ request('satuan_id') == $satuan->id ? 'selected' : '' }}>
                                            {{ $satuan->nama_satuan }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12 mb-1 align-self-end text-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i data-feather="search"></i> Cari
                                    </button>
                                    <a href="{{ route('sparepart.index') }}" class="btn btn-warning">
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
                    <div class="d-flex justify-content-center mt-2">
                        {{ $spareparts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 