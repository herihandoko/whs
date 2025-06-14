@extends('layouts.admin')

@section('title', 'Edit Biaya Tambahan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Biaya Tambahan</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('biaya-tambahan.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('biaya-tambahan.update', $biayaTambahan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="kode_biaya">Kode Biaya</label>
                                <input type="text" class="form-control @error('kode_biaya') is-invalid @enderror" id="kode_biaya" name="kode_biaya" value="{{ old('kode_biaya', $biayaTambahan->kode_biaya) }}" placeholder="Masukkan kode biaya" required maxlength="50">
                                @error('kode_biaya')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="nama_biaya">Nama Biaya</label>
                                <input type="text" class="form-control @error('nama_biaya') is-invalid @enderror" id="nama_biaya" name="nama_biaya" value="{{ old('nama_biaya', $biayaTambahan->nama_biaya) }}" placeholder="Masukkan nama biaya" required maxlength="150">
                                @error('nama_biaya')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="nominal">Nominal</label>
                                <input type="number" step="0.01" class="form-control @error('nominal') is-invalid @enderror" id="nominal" name="nominal" value="{{ old('nominal', $biayaTambahan->nominal) }}" placeholder="Masukkan nominal" required min="0">
                                @error('nominal')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="satuan">Satuan</label>
                                <input type="text" class="form-control @error('satuan') is-invalid @enderror" id="satuan" name="satuan" value="{{ old('satuan', $biayaTambahan->satuan) }}" placeholder="Masukkan satuan" maxlength="50">
                                @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label" for="deskripsi">Deskripsi</label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3" placeholder="Masukkan deskripsi">{{ old('deskripsi', $biayaTambahan->deskripsi) }}</textarea>
                                @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="aktif">Status</label>
                                <select class="form-control @error('aktif') is-invalid @enderror" id="aktif" name="aktif" required>
                                    <option value="1" {{ old('aktif', $biayaTambahan->aktif) == 1 ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('aktif', $biayaTambahan->aktif) == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                @error('aktif')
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
                            <a href="{{ route('biaya-tambahan.index') }}" class="btn btn-outline-secondary">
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