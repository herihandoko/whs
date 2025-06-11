@extends('layouts.admin')

@section('title', 'Tambah Satuan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Tambah Satuan</h4>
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
                <form action="{{ route('satuan.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="nama_satuan">Nama Satuan</label>
                                <input type="text" class="form-control @error('nama_satuan') is-invalid @enderror" 
                                    id="nama_satuan" name="nama_satuan" value="{{ old('nama_satuan') }}" 
                                    placeholder="Masukkan nama satuan">
                                @error('nama_satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">
                        <i data-feather="save"></i> Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 