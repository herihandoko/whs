@extends('layouts.admin')

@section('title', 'Edit Satuan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Satuan</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('satuan.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('satuan.update', $satuan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="kode_satuan">Kode Satuan</label>
                                <input type="text" class="form-control @error('kode_satuan') is-invalid @enderror" 
                                    id="kode_satuan" name="kode_satuan" 
                                    value="{{ old('kode_satuan', $satuan->kode_satuan) }}" 
                                    placeholder="Masukkan kode satuan">
                                @error('kode_satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="nama_satuan">Nama Satuan</label>
                                <input type="text" class="form-control @error('nama_satuan') is-invalid @enderror" 
                                    id="nama_satuan" name="nama_satuan" 
                                    value="{{ old('nama_satuan', $satuan->nama_satuan) }}" 
                                    placeholder="Masukkan nama satuan">
                                @error('nama_satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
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
@endsection 