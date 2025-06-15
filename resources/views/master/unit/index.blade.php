@extends('layouts.admin')

@section('title', 'Master Data Unit')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Filter</h4>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('unit.index') }}">
                    <div class="row">
                        <div class="col-md-3 mb-1">
                            <label class="form-label">Kode Unit</label>
                            <input type="text" class="form-control" name="kode_unit" value="{{ request('kode_unit') }}" placeholder="Cari kode unit...">
                        </div>
                        <div class="col-md-3 mb-1">
                            <label class="form-label">Nama Unit</label>
                            <input type="text" class="form-control" name="nama_unit" value="{{ request('nama_unit') }}" placeholder="Cari nama unit...">
                        </div>
                        <div class="col-md-3 mb-1">
                            <label class="form-label">Merek</label>
                            <select name="kode_merek" class="form-control">
                                <option value="">Semua Merek</option>
                                @foreach($merek as $m)
                                <option value="{{ $m->kode_merek }}" {{ request('kode_merek') == $m->kode_merek ? 'selected' : '' }}>
                                    {{ $m->nama_merek }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <label class="form-label">Jenis Unit</label>
                            <select name="id_jenis_unit" class="form-control">
                                <option value="">Semua Jenis Unit</option>
                                @foreach($jenisUnit as $ju)
                                <option value="{{ $ju->id }}" {{ request('id_jenis_unit') == $ju->id ? 'selected' : '' }}>
                                    {{ $ju->nama }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-1">
                            <label class="form-label">Serial Number</label>
                            <input type="text" class="form-control" name="serial_number" value="{{ request('serial_number') }}" placeholder="Cari serial number...">
                        </div>
                        <div class="col-md-12 mt-1 align-self-end">
                            <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                                <i data-feather="search"></i> Cari
                            </button>
                            <a href="{{ route('unit.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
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
                    <h4 class="mb-0">Master Data Unit</h4>
                </div>
                @can('create_unit')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('unit.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Tambah Unit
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
                                <th>Kode Unit</th>
                                <th>Nama Unit</th>
                                <th>Merek</th>
                                <th>Jenis Unit</th>
                                <th>Serial Number</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($unit as $item)
                            <tr>
                                <td>{{ $loop->iteration + $unit->firstItem() - 1 }}</td>
                                <td>{{ $item->kode_unit }}</td>
                                <td>{{ $item->nama_unit }}</td>
                                <td>{{ $item->merek ? $item->merek->nama_merek : '-' }}</td>
                                <td>{{ $item->jenisUnit ? $item->jenisUnit->nama : '-' }}</td>
                                <td>{{ $item->serial_number }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('edit_unit')
                                            <a class="dropdown-item" href="{{ route('unit.edit', $item->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @can('delete_unit')
                                            <form action="{{ route('unit.destroy', $item->id) }}" method="POST" class="d-inline">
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
                        {{ $unit->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection