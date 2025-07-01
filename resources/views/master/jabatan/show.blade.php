@extends('layouts.admin')

@section('title', 'Detail Jabatan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Detail Jabatan</h4>
                <div class="card-tools">
                    <a href="{{ route('jabatan.index') }}" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-bordered">
                        <tr>
                            <th class="bg-light" style="width: 200px">Kode Jabatan</th>
                            <td><span class="fw-bold">{{ $jabatan->kode_jabatan }}</span></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Nama Jabatan</th>
                            <td>{{ $jabatan->nama_jabatan }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Level</th>
                            <td>
                                <span class="badge bg-info">Level {{ $jabatan->level }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Status</th>
                            <td>
                                @if($jabatan->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Deskripsi</th>
                            <td>{{ $jabatan->deskripsi ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Total User</th>
                            <td>
                                <span class="badge rounded-pill badge-light-primary">{{ $jabatan->users_count ?? 0 }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Created At</th>
                            <td>{{ $jabatan->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Updated At</th>
                            <td>{{ $jabatan->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 