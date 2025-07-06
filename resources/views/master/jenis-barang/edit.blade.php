@extends('layouts.admin')

@section('title', 'Edit Jenis Barang')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Jenis Barang</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('jenis-barang.index') }}" class="dt-button create-new btn btn-warning">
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

                <form action="{{ route('jenis-barang.update', $jenis_barang->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="nama_jenis" class="form-label">Nama Jenis</label>
                                <input type="text"
                                    class="form-control @error('nama_jenis') is-invalid @enderror"
                                    id="nama_jenis"
                                    name="nama_jenis"
                                    value="{{ old('nama_jenis', $jenis_barang->nama_jenis) }}"
                                    placeholder="Masukkan nama jenis"
                                    required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                                @error('nama_jenis')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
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