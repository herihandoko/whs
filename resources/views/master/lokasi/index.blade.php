@extends('layouts.admin')

@section('title', 'Master Data Lokasi')

@section('content')
<div class="row">
    <div class="col-12">
        @include('master.lokasi.filter')
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Master Data Lokasi</h4>
                </div>
                @can('create_lokasi')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('lokasi.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Tambah Lokasi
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
                                <th style="width: 50px">No</th>
                                <th>Nama Lokasi</th>
                                <th>Initial</th>
                                <th>Kota</th>
                                <th>Provinsi</th>
                                <th>Negara</th>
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
                                    <td>{{ $location->lokasi_provinsi }}</td>
                                    <td>{{ $location->lokasi_negara }}</td>
                                    <td>{{ $location->kode_pos }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                <i data-feather="more-vertical"></i>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item" href="{{ route('lokasi.show', $location->id) }}">
                                                    <i data-feather="eye" class="me-50"></i>
                                                    <span>View</span>
                                                </a>
                                                <a class="dropdown-item" href="{{ route('lokasi.edit', $location->id) }}">
                                                    <i data-feather="edit-2" class="me-50"></i>
                                                    <span>Edit</span>
                                                </a>
                                                <form action="{{ route('lokasi.destroy', $location->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                        <i data-feather="trash" class="me-50"></i>
                                                        <span>Delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $locations->appends(request()->except('page'))->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
