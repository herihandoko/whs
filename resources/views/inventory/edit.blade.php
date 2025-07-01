@extends('layouts.admin')

@section('title', 'Edit Stock')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Stock</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('inventory.show', $inventory->id) }}" class="dt-button btn btn-info">
                            <span>
                                <i data-feather="eye"></i> Detail
                            </span>
                        </a>
                        <a href="{{ route('inventory.index') }}" class="dt-button btn btn-warning ms-1">
                            <span>
                                <i data-feather="arrow-left"></i> Kembali
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('inventory.update', $inventory->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label for="sparepart_id">Spare Part <span class="text-danger">*</span></label>
                                <select class="form-control @error('sparepart_id') is-invalid @enderror" 
                                        id="sparepart_id" name="sparepart_id" required>
                                    <option value="">Pilih Spare Part</option>
                                    @foreach($spareparts as $sparepart)
                                        <option value="{{ $sparepart->id }}" 
                                                {{ old('sparepart_id', $inventory->sparepart_id) == $sparepart->id ? 'selected' : '' }}>
                                            {{ $sparepart->nomor_part }} - {{ $sparepart->nama_part }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sparepart_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label for="lokasi_id">Lokasi <span class="text-danger">*</span></label>
                                <select class="form-control @error('lokasi_id') is-invalid @enderror" 
                                        id="lokasi_id" name="lokasi_id" required>
                                    <option value="">Pilih Lokasi</option>
                                    @foreach($lokasi as $loc)
                                        <option value="{{ $loc->id }}" 
                                                {{ old('lokasi_id', $inventory->lokasi_id) == $loc->id ? 'selected' : '' }}>
                                            {{ $loc->lokasi_nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lokasi_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="quantity">Quantity <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" name="quantity" 
                                       value="{{ old('quantity', $inventory->quantity) }}" 
                                       min="0" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label for="min_stock">Min Stock <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('min_stock') is-invalid @enderror" 
                                       id="min_stock" name="min_stock" 
                                       value="{{ old('min_stock', $inventory->min_stock) }}" 
                                       min="0" required>
                                @error('min_stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4 mb-2">
                            <div class="form-group">
                                <label for="max_stock">Max Stock</label>
                                <input type="number" class="form-control @error('max_stock') is-invalid @enderror" 
                                       id="max_stock" name="max_stock" 
                                       value="{{ old('max_stock', $inventory->max_stock) }}" 
                                       min="0">
                                @error('max_stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="unit">Unit <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('unit') is-invalid @enderror" 
                                       id="unit" name="unit" 
                                       value="{{ old('unit', $inventory->unit) }}" 
                                       maxlength="20" required>
                                @error('unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 mb-2">
                            <div class="form-group">
                                <label for="keterangan">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $inventory->keterangan) }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i data-feather="save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 