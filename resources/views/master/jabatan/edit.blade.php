@extends('layouts.admin')

@section('title', 'Edit Jabatan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Jabatan</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('jabatan.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <br/>
                <form action="{{ route('jabatan.update', $jabatan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="kode_jabatan">Kode Jabatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kode_jabatan') is-invalid @enderror" id="kode_jabatan" name="kode_jabatan" value="{{ old('kode_jabatan', $jabatan->kode_jabatan) }}" required />
                                @error('kode_jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="nama_jabatan">Nama Jabatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_jabatan') is-invalid @enderror" id="nama_jabatan" name="nama_jabatan" value="{{ old('nama_jabatan', $jabatan->nama_jabatan) }}" required />
                                @error('nama_jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="level">Level <span class="text-danger">*</span></label>
                                <select class="form-control @error('level') is-invalid @enderror" id="level" name="level" required>
                                    <option value="">Pilih Level</option>
                                    <option value="1" {{ old('level', $jabatan->level) == '1' ? 'selected' : '' }}>Level 1 (Terendah)</option>
                                    <option value="2" {{ old('level', $jabatan->level) == '2' ? 'selected' : '' }}>Level 2</option>
                                    <option value="3" {{ old('level', $jabatan->level) == '3' ? 'selected' : '' }}>Level 3</option>
                                    <option value="4" {{ old('level', $jabatan->level) == '4' ? 'selected' : '' }}>Level 4</option>
                                    <option value="5" {{ old('level', $jabatan->level) == '5' ? 'selected' : '' }}>Level 5 (Tertinggi)</option>
                                </select>
                                @error('level')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="is_active">Status</label>
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $jabatan->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">Aktif</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label" for="deskripsi">Deskripsi</label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" placeholder="Deskripsi jabatan...">{{ old('deskripsi', $jabatan->deskripsi) }}</textarea>
                                @error('deskripsi')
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

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/select/select2.min.css') }}">
@endpush

@push('js')
<script src="{{ asset('app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
<script>
$(document).ready(function() {
    // Auto-generate kode jabatan if empty
    $('#nama_jabatan').on('input', function() {
        const nama = $(this).val();
        const kode = $('#kode_jabatan');
        
        if (nama && !kode.val()) {
            // Generate kode from nama (first 3 letters, uppercase)
            const generatedKode = nama.substring(0, 3).toUpperCase();
            kode.val(generatedKode);
        }
    });
});
</script>
@endpush 