@extends('layouts.admin')

@section('title', 'Edit Supplier')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Supplier</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('supplier.index') }}" class="dt-button create-new btn btn-warning">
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

                <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="kode_supplier">Kode Supplier <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kode_supplier') is-invalid @enderror" 
                                    id="kode_supplier" name="kode_supplier" value="{{ old('kode_supplier', $supplier->kode_supplier) }}" 
                                    placeholder="Masukkan kode supplier">
                                @error('kode_supplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label" for="nama_supplier">Nama Supplier <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_supplier') is-invalid @enderror" 
                                    id="nama_supplier" name="nama_supplier" value="{{ old('nama_supplier', $supplier->nama_supplier) }}" 
                                    placeholder="Masukkan nama supplier">
                                @error('nama_supplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label" for="alamat">Alamat <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                    id="alamat" name="alamat" rows="3" 
                                    placeholder="Masukkan alamat">{{ old('alamat', $supplier->alamat) }}</textarea>
                                @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="kota">Kota</label>
                                <input type="text" class="form-control @error('kota') is-invalid @enderror" 
                                    id="kota" name="kota" value="{{ old('kota', $supplier->kota) }}" 
                                    placeholder="Masukkan kota">
                                @error('kota')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="propinsi">Propinsi</label>
                                <input type="text" class="form-control @error('propinsi') is-invalid @enderror" 
                                    id="propinsi" name="propinsi" value="{{ old('propinsi', $supplier->propinsi) }}" 
                                    placeholder="Masukkan propinsi">
                                @error('propinsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="negara">Negara</label>
                                <input type="text" class="form-control @error('negara') is-invalid @enderror" 
                                    id="negara" name="negara" value="{{ old('negara', $supplier->negara) }}" 
                                    placeholder="Masukkan negara">
                                @error('negara')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label class="form-label" for="kode_pos">Kode Pos</label>
                                <input type="text" class="form-control @error('kode_pos') is-invalid @enderror" 
                                    id="kode_pos" name="kode_pos" value="{{ old('kode_pos', $supplier->kode_pos) }}" 
                                    placeholder="Masukkan kode pos">
                                @error('kode_pos')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-1">
                                <label class="form-label" for="telepon">Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('telepon') is-invalid @enderror" 
                                    id="telepon" name="telepon" value="{{ old('telepon', $supplier->telepon) }}" 
                                    placeholder="Masukkan telepon">
                                @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-1">
                                <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                    id="email" name="email" value="{{ old('email', $supplier->email) }}" 
                                    placeholder="Masukkan email">
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-1">
                                <label class="form-label" for="kontak_person">Kontak Person <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kontak_person') is-invalid @enderror" 
                                    id="kontak_person" name="kontak_person" value="{{ old('kontak_person', $supplier->kontak_person) }}" 
                                    placeholder="Masukkan kontak person">
                                @error('kontak_person')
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