@extends('layouts.admin')

@section('title', 'Edit Sparepart')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Sparepart</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('sparepart.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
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

                <form action="{{ route('sparepart.update', $sparepart->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="nomor_part">Nomor Part <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nomor_part') is-invalid @enderror" 
                                       id="nomor_part" name="nomor_part" value="{{ old('nomor_part', $sparepart->nomor_part) }}" required>
                                @error('nomor_part')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="nama_part">Nama Part <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_part') is-invalid @enderror" 
                                       id="nama_part" name="nama_part" value="{{ old('nama_part', $sparepart->nama_part) }}" required>
                                @error('nama_part')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="ukuran_sparepart">Ukuran Sparepart</label>
                                <input type="text" class="form-control @error('ukuran_sparepart') is-invalid @enderror" 
                                       id="ukuran_sparepart" name="ukuran_sparepart" value="{{ old('ukuran_sparepart', $sparepart->ukuran_sparepart) }}">
                                @error('ukuran_sparepart')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="merek_id">Merek <span class="text-danger">*</span></label>
                                <select class="form-select @error('merek_id') is-invalid @enderror" 
                                        id="merek_id" name="merek_id" required>
                                    <option value="">Pilih Merek</option>
                                    @foreach($mereks as $merek)
                                        <option value="{{ $merek->id }}" {{ old('merek_id', $sparepart->merek_id) == $merek->id ? 'selected' : '' }}>
                                            {{ $merek->nama_merek }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('merek_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="jenis_id">Jenis <span class="text-danger">*</span></label>
                                <select class="form-select @error('jenis_id') is-invalid @enderror" 
                                        id="jenis_id" name="jenis_id" required>
                                    <option value="">Pilih Jenis</option>
                                    @foreach($jenisBarangs as $jenis)
                                        <option value="{{ $jenis->id }}" {{ old('jenis_id', $sparepart->jenis_id) == $jenis->id ? 'selected' : '' }}>
                                            {{ $jenis->nama_jenis }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jenis_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="kelompok_id">Kelompok <span class="text-danger">*</span></label>
                                <select class="form-select @error('kelompok_id') is-invalid @enderror" 
                                        id="kelompok_id" name="kelompok_id" required>
                                    <option value="">Pilih Kelompok</option>
                                    @foreach($kelompoks as $kelompok)
                                        <option value="{{ $kelompok->id }}" {{ old('kelompok_id', $sparepart->kelompok_id) == $kelompok->id ? 'selected' : '' }}>
                                            {{ $kelompok->nama_kelompok }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kelompok_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="supplier_id">Supplier <span class="text-danger">*</span></label>
                                <select class="form-select @error('supplier_id') is-invalid @enderror" 
                                        id="supplier_id" name="supplier_id" required>
                                    <option value="">Pilih Supplier</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $sparepart->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->nama_supplier }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="satuan_id">Satuan <span class="text-danger">*</span></label>
                                <select class="form-select @error('satuan_id') is-invalid @enderror" 
                                        id="satuan_id" name="satuan_id" required>
                                    <option value="">Pilih Satuan</option>
                                    @foreach($satuans as $satuan)
                                        <option value="{{ $satuan->id }}" {{ old('satuan_id', $sparepart->satuan_id) == $satuan->id ? 'selected' : '' }}>
                                            {{ $satuan->nama_satuan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('satuan_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="peringatan_stock">Peringatan Stock <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('peringatan_stock') is-invalid @enderror" 
                                       id="peringatan_stock" name="peringatan_stock" value="{{ old('peringatan_stock', $sparepart->peringatan_stock) }}" required min="0">
                                @error('peringatan_stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label" for="description_sparepart">Deskripsi</label>
                                <textarea class="form-control @error('description_sparepart') is-invalid @enderror" 
                                          id="description_sparepart" name="description_sparepart" rows="3">{{ old('description_sparepart', $sparepart->description_sparepart) }}</textarea>
                                @error('description_sparepart')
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
                            <a href="{{ route('sparepart.index') }}" class="btn btn-outline-secondary">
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