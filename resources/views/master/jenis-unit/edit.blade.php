@extends('layouts.admin')

@section('title', 'Edit Jenis Unit')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Jenis Unit</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('jenis-unit.index') }}" class="dt-button btn btn-secondary">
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

                <form action="{{ route('jenis-unit.update', $jenis_unit->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Jenis Unit</label>
                                <input type="text" 
                                    class="form-control @error('nama') is-invalid @enderror" 
                                    id="nama" 
                                    name="nama" 
                                    value="{{ old('nama', $jenis_unit->nama) }}"
                                    placeholder="Masukkan nama jenis unit"
                                    required>
                                @error('nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea 
                                    class="form-control @error('keterangan') is-invalid @enderror" 
                                    id="keterangan" 
                                    name="keterangan" 
                                    rows="3" 
                                    placeholder="Masukkan keterangan">{{ old('keterangan', $jenis_unit->keterangan) }}</textarea>
                                @error('keterangan')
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
                            <a href="{{ route('jenis-unit.index') }}" class="btn btn-outline-secondary">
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