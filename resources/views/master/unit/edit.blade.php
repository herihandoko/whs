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
                <br/>
                <form action="{{ route('unit.update', $unit->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="kode_unit">Kode Unit</label>
                                <input type="text" class="form-control @error('kode_unit') is-invalid @enderror" id="kode_unit" name="kode_unit" value="{{ old('kode_unit', $unit->kode_unit) }}" placeholder="Masukkan kode unit" required maxlength="20" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                                @error('kode_unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="nama_unit">Nama Unit</label>
                                <input type="text" class="form-control @error('nama_unit') is-invalid @enderror" id="nama_unit" name="nama_unit" value="{{ old('nama_unit', $unit->nama_unit) }}" placeholder="Masukkan nama unit" required maxlength="100" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                                @error('nama_unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="brand_id">Brand</label>
                                <select class="form-control select2 @error('brand_id') is-invalid @enderror" id="brand_id" name="brand_id" required>
                                    <option value="">Pilih Brand</option>
                                    @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ old('brand_id', $unit->brand_id) == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->nama_brand }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="id_jenis_unit">Jenis Unit</label>
                                <select class="form-control select2 @error('id_jenis_unit') is-invalid @enderror" id="id_jenis_unit" name="id_jenis_unit" required>
                                    <option value="">Pilih Jenis Unit</option>
                                    @foreach($jenisUnit as $ju)
                                    <option value="{{ $ju->id }}" {{ old('id_jenis_unit', $unit->id_jenis_unit) == $ju->id ? 'selected' : '' }}>
                                        {{ $ju->nama }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('id_jenis_unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="serial_number">Serial Number</label>
                                <input type="text" class="form-control @error('serial_number') is-invalid @enderror" id="serial_number" name="serial_number" value="{{ old('serial_number', $unit->serial_number) }}" placeholder="Masukkan serial number" required maxlength="50" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                                @error('serial_number')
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

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize Select2 for Brand
    $('#brand_id').select2({
        placeholder: 'Pilih Brand',
        allowClear: true,
        width: '100%',
        language: {
            noResults: function() {
                return "Tidak ada data ditemukan";
            },
            searching: function() {
                return "Mencari...";
            }
        }
    });

    // Initialize Select2 for Jenis Unit
    $('#id_jenis_unit').select2({
        placeholder: 'Pilih Jenis Unit',
        allowClear: true,
        width: '100%',
        language: {
            noResults: function() {
                return "Tidak ada data ditemukan";
            },
            searching: function() {
                return "Mencari...";
            }
        }
    });
});
</script>
<style>
/* Hide Select2 dropdown arrow */
.select2-container .select2-selection__arrow {
    display: none !important;
}
</style>
@endpush
