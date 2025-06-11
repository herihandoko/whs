@extends('layouts.admin')

@section('title', 'Edit Unit')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Unit</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('unit.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('unit.update', $unit->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="kode_unit">Kode Unit</label>
                                <input type="text" class="form-control @error('kode_unit') is-invalid @enderror" 
                                    id="kode_unit" name="kode_unit" 
                                    value="{{ old('kode_unit', $unit->kode_unit) }}" 
                                    placeholder="Masukkan kode unit">
                                @error('kode_unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="nama_unit">Nama Unit</label>
                                <input type="text" class="form-control @error('nama_unit') is-invalid @enderror" 
                                    id="nama_unit" name="nama_unit" 
                                    value="{{ old('nama_unit', $unit->nama_unit) }}" 
                                    placeholder="Masukkan nama unit">
                                @error('nama_unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="merek">Merek</label>
                                <input type="text" class="form-control @error('merek') is-invalid @enderror" 
                                    id="merek" name="merek" 
                                    value="{{ old('merek', $unit->merek) }}" 
                                    placeholder="Masukkan merek">
                                @error('merek')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="serial_number">Serial Number</label>
                                <input type="text" class="form-control @error('serial_number') is-invalid @enderror" 
                                    id="serial_number" name="serial_number" 
                                    value="{{ old('serial_number', $unit->serial_number) }}" 
                                    placeholder="Masukkan serial number">
                                @error('serial_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">
                        <i data-feather="save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 