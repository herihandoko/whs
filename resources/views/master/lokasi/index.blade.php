@extends('layouts.admin')

@section('title', 'Master Data Lokasi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Filter</h4>
                <div class="card-tools">
                    <a href="{{ route('lokasi.create') }}" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="plus"></i> Tambah Lokasi
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('lokasi.index') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_nama">Nama Lokasi</label>
                                <input type="text" class="form-control" id="lokasi_nama" name="lokasi_nama" value="{{ request('lokasi_nama') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_kota">Kota</label>
                                <input type="text" class="form-control" id="lokasi_kota" name="lokasi_kota" value="{{ request('lokasi_kota') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="country_supplier">Negara Supplier</label>
                                <input type="text" class="form-control" id="country_supplier" name="country_supplier" value="{{ request('country_supplier') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="province_supplier">Provinsi Supplier</label>
                                <input type="text" class="form-control" id="province_supplier" name="province_supplier" value="{{ request('province_supplier') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                                <i data-feather="search"></i> Cari
                            </button>
                            <a href="{{ route('lokasi.index') }}" class="btn btn-secondary waves-effect waves-float waves-light">
                                <i data-feather="refresh-ccw"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Master Data Lokasi</h4>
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
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 50px">No</th>
                                <th>Nama Lokasi</th>
                                <th>Initial</th>
                                <th>Kota</th>
                                <th>Negara Supplier</th>
                                <th>Kota Supplier</th>
                                <th>Provinsi Supplier</th>
                                <th>Kode Pos</th>
                                <th style="width: 150px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($locations as $location)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $location->lokasi_nama }}</td>
                                    <td>{{ $location->lokasi_initial }}</td>
                                    <td>{{ $location->lokasi_kota }}</td>
                                    <td>{{ $location->country_supplier }}</td>
                                    <td>{{ $location->city_supplier }}</td>
                                    <td>{{ $location->province_supplier }}</td>
                                    <td>{{ $location->kode_pos }}</td>
                                    <td>
                                        <form action="{{ route('lokasi.destroy', $location->id) }}" method="POST">
                                            <a href="{{ route('lokasi.show', $location->id) }}" class="btn btn-icon btn-info waves-effect waves-float waves-light">
                                                <i data-feather="eye"></i>
                                            </a>
                                            <a href="{{ route('lokasi.edit', $location->id) }}" class="btn btn-icon btn-primary waves-effect waves-float waves-light">
                                                <i data-feather="edit-2"></i>
                                            </a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-icon btn-danger waves-effect waves-float waves-light" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                <i data-feather="trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-2">
                    {{ $locations->appends(request()->except('page'))->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 