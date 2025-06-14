@extends('layouts.admin')

@section('title', 'Tambah Satuan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Tambah Satuan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('satuan.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kode_satuan">Kode Satuan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('kode_satuan') is-invalid @enderror" id="kode_satuan" name="kode_satuan" value="{{ old('kode_satuan') }}" required>
                                    @error('kode_satuan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama_satuan">Nama Satuan <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nama_satuan') is-invalid @enderror" id="nama_satuan" name="nama_satuan" value="{{ old('nama_satuan') }}" required>
                                    @error('nama_satuan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary me-1">
                                    <i data-feather="save" class="me-1"></i> Simpan
                                </button>
                                <a href="{{ route('satuan.index') }}" class="btn btn-outline-secondary">
                                    <i data-feather="x" class="me-1"></i> Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 