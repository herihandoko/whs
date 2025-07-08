@extends('layouts.admin')

@section('title', 'Edit Lokasi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Lokasi</h4>
                <div class="card-tools">
                    <a href="{{ route('lokasi.index') }}" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <br/>
                @if ($errors->any())
                    <div class="alert alert-danger mt-1" role="alert">
                        <h4 class="alert-heading">Error!</h4>
                        <div class="alert-body">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form action="{{ route('lokasi.update', $lokasi->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_nama">Nama Lokasi</label>
                                <input type="text" class="form-control @error('lokasi_nama') is-invalid @enderror" id="lokasi_nama" name="lokasi_nama" value="{{ old('lokasi_nama', $lokasi->lokasi_nama) }}" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_initial">Initial</label>
                                <input type="text" class="form-control @error('lokasi_initial') is-invalid @enderror" id="lokasi_initial" name="lokasi_initial" value="{{ old('lokasi_initial', $lokasi->lokasi_initial) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_kota">Kota</label>
                                <input type="text" class="form-control @error('lokasi_kota') is-invalid @enderror" id="lokasi_kota" name="lokasi_kota" value="{{ old('lokasi_kota', $lokasi->lokasi_kota) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_provinsi">Provinsi</label>
                                <input type="text" class="form-control @error('lokasi_provinsi') is-invalid @enderror" id="lokasi_provinsi" name="lokasi_provinsi" value="{{ old('lokasi_provinsi', $lokasi->lokasi_provinsi) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_negara">Negara</label>
                                <input type="text" class="form-control @error('lokasi_negara') is-invalid @enderror" id="lokasi_negara" name="lokasi_negara" value="{{ old('lokasi_negara', $lokasi->lokasi_negara) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="kode_pos">Kode Pos</label>
                                <input type="text" class="form-control @error('kode_pos') is-invalid @enderror" id="kode_pos" name="kode_pos" value="{{ old('kode_pos', $lokasi->kode_pos) }}" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_alamat">Alamat</label>
                                <textarea class="form-control @error('lokasi_alamat') is-invalid @enderror" id="lokasi_alamat" name="lokasi_alamat" rows="3" required>{{ old('lokasi_alamat', $lokasi->lokasi_alamat) }}</textarea>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light mt-2">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection