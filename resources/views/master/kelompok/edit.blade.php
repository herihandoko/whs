@extends('layouts.admin')

@section('title', 'Edit Master Kelompok')

@section('content')
<div class="content-wrapper">
    <div class="content-header row">
        <div class="content-header-left col-md-9 col-12 mb-2">
            <div class="row breadcrumbs-top">
                <div class="col-12">
                    <h2 class="content-header-title float-start mb-0">Edit Master Kelompok</h2>
                    <div class="breadcrumb-wrapper">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('kelompok.index') }}">Master Kelompok</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Edit Kelompok</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('kelompok.update', $kelompok->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-1">
                                        <label class="form-label" for="kode_kelompok">Kode Kelompok <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('kode_kelompok') is-invalid @enderror" id="kode_kelompok" name="kode_kelompok" value="{{ old('kode_kelompok', $kelompok->kode_kelompok) }}" required />
                                        @error('kode_kelompok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-1">
                                        <label class="form-label" for="nama_kelompok">Nama Kelompok <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('nama_kelompok') is-invalid @enderror" id="nama_kelompok" name="nama_kelompok" value="{{ old('nama_kelompok', $kelompok->nama_kelompok) }}" required />
                                        @error('nama_kelompok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-1">
                                        <label class="form-label" for="deskripsi">Deskripsi</label>
                                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $kelompok->deskripsi) }}</textarea>
                                        @error('deskripsi')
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
                                    <a href="{{ route('kelompok.index') }}" class="btn btn-outline-secondary">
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
</div>
@endsection 