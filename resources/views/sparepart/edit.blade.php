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
                <br/>
                @if ($errors->any())
                    <div class="alert alert-danger mt-1" role="alert">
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
                                       id="nomor_part" name="nomor_part" value="{{ old('nomor_part', $sparepart->nomor_part) }}" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                                @error('nomor_part')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="nama_part">Nama Part <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_part') is-invalid @enderror"
                                       id="nama_part" name="nama_part" value="{{ old('nama_part', $sparepart->nama_part) }}" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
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
                                <label class="form-label" for="jenis_barang_id">Jenis Barang <span class="text-danger">*</span></label>
                                <select class="form-select @error('jenis_barang_id') is-invalid @enderror"
                                        id="jenis_barang_id" name="jenis_barang_id" required>
                                    <option value="">Pilih Jenis Barang</option>
                                    @foreach($jenisBarangs as $jenisBarang)
                                        <option value="{{ $jenisBarang->id }}" {{ old('jenis_barang_id', $sparepart->jenis_barang_id) == $jenisBarang->id ? 'selected' : '' }}>
                                            {{ $jenisBarang->nama_jenis }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jenis_barang_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="peringatan_stock">Peringatan Stock</label>
                                <input type="number" class="form-control @error('peringatan_stock') is-invalid @enderror"
                                       id="peringatan_stock" name="peringatan_stock" value="{{ old('peringatan_stock', $sparepart->peringatan_stock) }}" min="0">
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
