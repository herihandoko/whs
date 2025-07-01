@extends('layouts.admin')

@section('title', 'Detail Lokasi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Detail Lokasi</h4>
                <div class="card-tools">
                    <a href="{{ route('lokasi.index') }}" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-bordered">
                        <tr>
                            <th class="bg-light" style="width: 200px">Nama Lokasi</th>
                            <td>{{ $lokasi->lokasi_nama }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Initial</th>
                            <td>{{ $lokasi->lokasi_initial }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Kota</th>
                            <td>{{ $lokasi->lokasi_kota }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Kode Pos</th>
                            <td>{{ $lokasi->kode_pos }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Alamat</th>
                            <td>{{ $lokasi->lokasi_alamat }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Provinsi</th>
                            <td>{{ $lokasi->lokasi_provinsi }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Negara</th>
                            <td>{{ $lokasi->lokasi_negara }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Telepon</th>
                            <td>{{ $lokasi->lokasi_telepon }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Email</th>
                            <td>{{ $lokasi->lokasi_email }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 