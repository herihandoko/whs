@extends('layouts.admin')

@section('title', 'Edit Merek')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Merek</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('merek.index') }}" class="dt-button btn btn-secondary">
                            <span>
                                <i data-feather="arrow-left"></i> Kembali
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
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

                <form action="{{ route('merek.update', $merek->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="kode_merek" class="form-label">Kode Merek</label>
                                <input type="text" 
                                    class="form-control @error('kode_merek') is-invalid @enderror" 
                                    id="kode_merek" 
                                    name="kode_merek" 
                                    value="{{ old('kode_merek', $merek->kode_merek) }}"
                                    placeholder="Masukkan kode merek"
                                    required>
                                @error('kode_merek')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="nama_merek" class="form-label">Nama Merek</label>
                                <input type="text" 
                                    class="form-control @error('nama_merek') is-invalid @enderror" 
                                    id="nama_merek" 
                                    name="nama_merek" 
                                    value="{{ old('nama_merek', $merek->nama_merek) }}"
                                    placeholder="Masukkan nama merek"
                                    required>
                                @error('nama_merek')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary me-1">
                                <i data-feather="save" class="me-1"></i> Simpan
                            </button>
                            <a href="{{ route('merek.index') }}" class="btn btn-outline-secondary">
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