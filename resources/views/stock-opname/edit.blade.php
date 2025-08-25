@extends('layouts.admin')

@section('title', 'Edit Stock Opname')

@section('content')
<div class="row">
    <div class="col-12">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Form Edit Stock Opname</h4>
                            <div class="dt-action-buttons text-end">
                                <div class="dt-buttons d-inline-flex">
                                    <a href="{{ route('stock-opname.show', $stockOpname->id) }}" class="dt-button create-new btn btn-warning">
                                        <i data-feather="arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <form method="POST" action="{{ route('stock-opname.update', $stockOpname->id) }}" id="stockOpnameForm">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="row">
                                        <!-- Basic Information -->
                                        <div class="col-md-6">
                                            <h5 class="mb-2">Informasi Dasar</h5>
                                            
                                            <div class="form-group">
                                                <label for="title">Title <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                                       id="title" name="title" value="{{ old('title', $stockOpname->title) }}" 
                                                       placeholder="Masukkan title Stock Opname" required>
                                                @error('title')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="description">Description</label>
                                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                                          id="description" name="description" rows="3" 
                                                          placeholder="Masukkan deskripsi Stock Opname">{{ old('description', $stockOpname->description) }}</textarea>
                                                @error('description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="lokasi_id">Lokasi <span class="text-danger">*</span></label>
                                                <select class="form-control @error('lokasi_id') is-invalid @enderror" 
                                                        id="lokasi_id" name="lokasi_id" required>
                                                    <option value="">Pilih Lokasi</option>
                                                    @foreach($lokasi as $lokasiItem)
                                                        <option value="{{ $lokasiItem->id }}" 
                                                                {{ old('lokasi_id', $stockOpname->lokasi_id) == $lokasiItem->id ? 'selected' : '' }}>
                                                            {{ $lokasiItem->lokasi_nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('lokasi_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="jenis_barang_id">Jenis Barang</label>
                                                <select class="form-control @error('jenis_barang_id') is-invalid @enderror" 
                                                        id="jenis_barang_id" name="jenis_barang_id">
                                                    <option value="">Semua Jenis Barang</option>
                                                    @foreach($jenisBarang as $jenis)
                                                        <option value="{{ $jenis->id }}" 
                                                                {{ old('jenis_barang_id', $stockOpname->jenis_barang_id) == $jenis->id ? 'selected' : '' }}>
                                                            {{ $jenis->nama_jenis }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="text-muted">
                                                    <i data-feather="info" class="me-1" style="width: 12px; height: 12px;"></i>
                                                    Jika dipilih, hanya item dengan jenis barang tersebut yang akan di-opname
                                                </small>
                                                @error('jenis_barang_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Date and Type Information -->
                                        <div class="col-md-6">
                                            <h5 class="mb-2">Tanggal dan Type</h5>
                                            
                                            <div class="form-group">
                                                <label for="tanggal_opname">Tanggal Opname <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control @error('tanggal_opname') is-invalid @enderror" 
                                                       id="tanggal_opname" name="tanggal_opname" 
                                                       value="{{ old('tanggal_opname', $stockOpname->tanggal_opname ? $stockOpname->tanggal_opname->format('Y-m-d') : '') }}" required>
                                                @error('tanggal_opname')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="type">Type <span class="text-danger">*</span></label>
                                                <select class="form-control @error('type') is-invalid @enderror" 
                                                        id="type" name="type" required>
                                                    <option value="">Pilih Type</option>
                                                    <option value="monthly" {{ old('type', $stockOpname->type) === 'monthly' ? 'selected' : '' }}>Monthly</option>
                                                    <option value="quarterly" {{ old('type', $stockOpname->type) === 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                                    <option value="yearly" {{ old('type', $stockOpname->type) === 'yearly' ? 'selected' : '' }}>Yearly</option>
                                                    <option value="special" {{ old('type', $stockOpname->type) === 'special' ? 'selected' : '' }}>Special</option>
                                                </select>
                                                @error('type')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="notes">Notes</label>
                                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                                          id="notes" name="notes" rows="3" 
                                                          placeholder="Masukkan catatan tambahan">{{ old('notes', $stockOpname->notes) }}</textarea>
                                                @error('notes')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <!-- Status Information (Read-only) -->
                                            <div class="form-group">
                                                <label>Status Saat Ini</label>
                                                <div class="form-control-plaintext">
                                                    <span class="badge {{ $stockOpname->status_badge_class }}">
                                                        {{ $stockOpname->status_label }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>

                                    <!-- Action Buttons -->
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="btn-group float-end" role="group">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fa fa-save"></i> Update
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Show SweetAlert for session messages
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif
    
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}'
        });
    @endif
    
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validasi Error',
            text: 'Mohon periksa kembali form yang diisi!',
            footer: '<ul class="text-left">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>'
        });
    @endif
    // Form validation
    $('#stockOpnameForm').on('submit', function(e) {
        let isValid = true;
        
        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        
        // Validate required fields
        const requiredFields = ['title', 'lokasi_id', 'tanggal_opname', 'type'];
        requiredFields.forEach(function(field) {
            const value = $('#' + field).val();
            if (!value || value.trim() === '') {
                $('#' + field).addClass('is-invalid');
                isValid = false;
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Validasi Error',
                text: 'Mohon lengkapi semua field yang wajib diisi!'
            });
        }
    });
    
    // Auto-generate title based on type and date (only if title is empty)
    $('#type, #tanggal_opname').on('change', function() {
        const type = $('#type').val();
        const date = $('#tanggal_opname').val();
        const currentTitle = $('#title').val();
        
        // Only auto-generate if current title is empty or matches the old pattern
        if (type && date && (!currentTitle || currentTitle.includes('Stock Opname'))) {
            const dateObj = new Date(date);
            const month = dateObj.toLocaleString('id-ID', { month: 'long' });
            const year = dateObj.getFullYear();
            
            let generatedTitle = '';
            switch(type) {
                case 'monthly':
                    generatedTitle = `Stock Opname Bulanan - ${month} ${year}`;
                    break;
                case 'quarterly':
                    const quarter = Math.ceil((dateObj.getMonth() + 1) / 3);
                    generatedTitle = `Stock Opname Triwulan ${quarter} - ${year}`;
                    break;
                case 'yearly':
                    generatedTitle = `Stock Opname Tahunan - ${year}`;
                    break;
                case 'special':
                    generatedTitle = `Stock Opname Khusus - ${month} ${year}`;
                    break;
            }
            
            $('#title').val(generatedTitle);
        }
    });
});
</script>
@endpush
