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
                        <a href="{{ route('supplier.index') }}" class="dt-button btn btn-secondary">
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

                <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="kode_supplier" class="form-label">Kode Supplier <span class="text-danger">*</span></label>
                                <input type="text" 
                                    class="form-control @error('kode_supplier') is-invalid @enderror" 
                                    id="kode_supplier" 
                                    name="kode_supplier" 
                                    value="{{ old('kode_supplier', $supplier->kode_supplier) }}"
                                    placeholder="Masukkan kode supplier"
                                    required>
                                @error('kode_supplier')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nama_supplier" class="form-label">Nama Supplier <span class="text-danger">*</span></label>
                                <input type="text" 
                                    class="form-control @error('nama_supplier') is-invalid @enderror" 
                                    id="nama_supplier" 
                                    name="nama_supplier" 
                                    value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
                                    placeholder="Masukkan nama supplier"
                                    required>
                                @error('nama_supplier')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea 
                                    class="form-control @error('alamat') is-invalid @enderror" 
                                    id="alamat" 
                                    name="alamat" 
                                    rows="3"
                                    placeholder="Masukkan alamat">{{ old('alamat', $supplier->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label for="telepon" class="form-label">Telepon</label>
                                <input type="text" 
                                    class="form-control @error('telepon') is-invalid @enderror" 
                                    id="telepon" 
                                    name="telepon" 
                                    value="{{ old('telepon', $supplier->telepon) }}"
                                    placeholder="Masukkan nomor telepon">
                                @error('telepon')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" 
                                    class="form-control @error('email') is-invalid @enderror" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email', $supplier->email) }}"
                                    placeholder="Masukkan email">
                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kontak_person" class="form-label">Kontak Person</label>
                                <input type="text" 
                                    class="form-control @error('kontak_person') is-invalid @enderror" 
                                    id="kontak_person" 
                                    name="kontak_person" 
                                    value="{{ old('kontak_person', $supplier->kontak_person) }}"
                                    placeholder="Masukkan nama kontak person">
                                @error('kontak_person')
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
                            <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">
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