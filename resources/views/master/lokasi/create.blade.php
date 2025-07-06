@extends('layouts.admin')

@section('title', 'Tambah Lokasi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Tambah Lokasi</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('lokasi.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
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

                <form action="{{ route('lokasi.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_nama">Nama Lokasi</label>
                                <input type="text" class="form-control @error('lokasi_nama') is-invalid @enderror" id="lokasi_nama" name="lokasi_nama" value="{{ old('lokasi_nama') }}" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                                @error('lokasi_nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_initial">Initial</label>
                                <input type="text" class="form-control @error('lokasi_initial') is-invalid @enderror" id="lokasi_initial" name="lokasi_initial" value="{{ old('lokasi_initial') }}" required>
                                @error('lokasi_initial')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_kota">Kota</label>
                                <input type="text" class="form-control @error('lokasi_kota') is-invalid @enderror" id="lokasi_kota" name="lokasi_kota" value="{{ old('lokasi_kota') }}" required>
                                @error('lokasi_kota')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_provinsi">Provinsi</label>
                                <input type="text" class="form-control @error('lokasi_provinsi') is-invalid @enderror" id="lokasi_provinsi" name="lokasi_provinsi" value="{{ old('lokasi_provinsi') }}" required>
                                @error('lokasi_provinsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_negara">Negara</label>
                                <input type="text" class="form-control @error('lokasi_negara') is-invalid @enderror" id="lokasi_negara" name="lokasi_negara" value="{{ old('lokasi_negara') }}" required>
                                @error('lokasi_negara')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="kode_pos">Kode Pos</label>
                                <input type="text" class="form-control @error('kode_pos') is-invalid @enderror" id="kode_pos" name="kode_pos" value="{{ old('kode_pos') }}" required>
                                @error('kode_pos')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-1">
                                <label class="form-label" for="lokasi_alamat">Alamat</label>
                                <textarea class="form-control @error('lokasi_alamat') is-invalid @enderror" id="lokasi_alamat" name="lokasi_alamat" rows="3" required>{{ old('lokasi_alamat') }}</textarea>
                                @error('lokasi_alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i data-feather="save" class="me-1"></i> Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection