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
                <div class="table-responsive">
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
                            <th class="bg-light">Negara Supplier</th>
                            <td>{{ $lokasi->country_supplier }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Kota Supplier</th>
                            <td>{{ $lokasi->city_supplier }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Provinsi Supplier</th>
                            <td>{{ $lokasi->province_supplier }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Kode Pos</th>
                            <td>{{ $lokasi->kode_pos }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Alamat</th>
                            <td>{{ $lokasi->lokasi_alamat }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 