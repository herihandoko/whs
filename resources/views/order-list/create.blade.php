@extends('layouts.admin')

@section('title', 'Buat Order List')

@section('content')
<style>
    /* Compact styling for items table */
    #items-table {
        font-size: 0.875rem;
    }

    #items-table th,
    #items-table td {
        vertical-align: middle;
        padding: 0.5rem;
    }

    #items-table .form-control,
    #items-table .form-select {
        font-size: 0.875rem;
        padding: 0.375rem 0.5rem;
    }

    #items-table .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }

    .table-responsive {
        margin-bottom: 0;
    }

    /* Icon styling */
    .feather {
        width: 16px;
        height: 16px;
        vertical-align: middle;
    }

    /* Hide dropdown arrow for Unit Code Select2 */
    #unit_code + .select2-container .select2-selection__arrow {
        display: none !important;
    }

    #unit_code + .select2-container .select2-selection--single {
        padding-right: 0.75rem !important;
    }

    /* Compact table styling */
    #items-table {
        width: 100%;
        table-layout: fixed;
        font-size: 0.8rem;
    }

    #items-table th,
    #items-table td {
        padding: 6px 8px;
        vertical-align: middle;
        border: 1px solid #dee2e6;
    }

    #items-table .form-control,
    #items-table .form-select {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
        height: auto;
        min-height: 32px;
    }

    #items-table .btn-sm {
        padding: 0.2rem 0.4rem;
        font-size: 0.75rem;
        line-height: 1.2;
    }

    #items-table .table-light {
        background-color: #f8f9fa;
    }

    /* Select2 Custom Styling for compact table */
    #items-table .select2-container--bootstrap-5 .select2-selection {
        min-height: 32px;
        border: 1px solid #dce7f1;
    }

    #items-table .select2-container--bootstrap-5 .select2-selection--single {
        padding: 0.25rem 0.5rem;
    }

    #items-table .select2-container--bootstrap-5 .select2-selection__rendered {
        padding-left: 0;
        line-height: 1.4;
        font-size: 0.8rem;
    }

    #items-table .select2-container--bootstrap-5 .select2-selection__arrow {
        height: 30px;
    }

    /* Compact dropdown */
    #items-table .select2-dropdown {
        font-size: 0.8rem;
    }

    #items-table .select2-results__option {
        padding: 0.25rem 0.5rem;
    }

    /* Work Order checkboxes styling */
    .work-order-checkboxes {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6 !important;
    }

    .work-order-checkboxes .form-check {
        border-bottom: 1px solid #e9ecef;
        padding: 10px 0;
        margin-bottom: 0 !important;
    }

    .work-order-checkboxes .form-check:last-child {
        border-bottom: none;
    }

    .work-order-checkboxes .form-check-input {
        margin-top: 0.2rem;
    }

    .work-order-checkboxes .form-check-label {
        cursor: pointer;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .work-order-checkboxes .form-check-input:checked + .form-check-label {
        color: #007bff;
        font-weight: 500;
    }

    /* Work Order items styling */
    .wo-item {
        background-color: #f8f9fa;
    }

    .wo-item td {
        border-color: #dee2e6;
    }

    /* Icon styling */
    .feather {
        width: 16px;
        height: 16px;
        vertical-align: middle;
    }

    /* Searchable sparepart styling */
    .sparepart-dropdown {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .sparepart-item {
        transition: background-color 0.2s;
    }

    .sparepart-item:hover {
        background-color: #f8f9fa !important;
    }

    .sparepart-item:last-child {
        border-bottom: none !important;
    }

    .sparepart-search {
        position: relative;
    }

    .sparepart-search:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* Dropdown search box styling */
    .sparepart-dropdown .form-control-sm {
        font-size: 0.875rem;
        padding: 0.375rem 0.5rem;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
    }

    .sparepart-dropdown .form-control-sm:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    #dropdown-items {
        max-height: 300px;
        overflow-y: auto;
    }

    /* Work Order Checkbox Styling */
    #work-order-checkboxes .form-check {
        margin-bottom: 0.5rem;
        padding: 0.5rem;
        border-radius: 0.375rem;
        transition: background-color 0.15s ease-in-out;
    }

    #work-order-checkboxes .form-check:hover {
        background-color: #f8f9fa;
    }

    #work-order-checkboxes .form-check:last-child {
        margin-bottom: 0;
    }

    /* Search and Filter Styling for Work Orders */
    .work-order-search-section {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .work-order-search-section .input-group-text {
        background-color: #e9ecef;
        border-color: #ced4da;
    }

    .work-order-search-section .form-control:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .work-order-item {
        transition: all 0.2s ease-in-out;
    }

    .work-order-item:hover {
        background-color: #f8f9fa;
        border-radius: 0.375rem;
    }

    .work-order-item[style*="display: none"] {
        display: none !important;
    }

    /* No results styling for Work Orders */
    #no-work-order-results {
        background-color: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 0.375rem;
        color: #856404;
    }

    /* Loading animation */
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .loading-spinner {
        animation: spin 1s linear infinite;
    }

    /* Auto-select category styling */
    .auto-selected-urgent {
        background-color: #fff3cd !important;
        border-color: #ffc107 !important;
        color: #856404 !important;
    }

    .auto-selected-normal {
        background-color: #d1ecf1 !important;
        border-color: #bee5eb !important;
        color: #0c5460 !important;
    }

    .alert-sm {
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }

    /* Sparepart warning styling */
    .sparepart-warning-row {
        background-color: transparent;
    }

    .sparepart-warning-row td {
        border: none;
        padding: 2px 8px;
    }

    .sparepart-warning-row .text-warning {
        color: #ffc107 !important;
        font-size: 0.75rem;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Buat Order List</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('order-list.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                title: 'Perhatian!',
                                html: `
                                    <div class="text-left">
                                        <p>Mohon perbaiki error berikut:</p>
                                        <ul class="text-left">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                `,
                                icon: 'error',
                                confirmButtonColor: '#d33',
                                confirmButtonText: 'OK'
                            });
                        });
                    </script>
                @endif

                @if (session('error'))
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                title: 'Error!',
                                text: '{{ session('error') }}',
                                icon: 'error',
                                confirmButtonColor: '#d33',
                                confirmButtonText: 'OK'
                            });
                        });
                    </script>
                @endif

                <form action="{{ route('order-list.store') }}" method="POST" id="order-list-form">
                    @csrf

                    <!-- Header Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="nomor_ol" class="form-label">Nomor OL <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_ol" name="nomor_ol" value="{{ $olNumber }}" required>
                                @error('nomor_ol')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="tanggal_ol" class="form-label">Tanggal OL <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_ol') is-invalid @enderror"
                                       id="tanggal_ol" name="tanggal_ol" value="{{ old('tanggal_ol', date('Y-m-d')) }}" required>
                                @error('tanggal_ol')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="jenis_barang" class="form-label">Requirement <span class="text-danger">*</span></label>
                                <select class="form-control @error('jenis_barang') is-invalid @enderror select-two" id="jenis_barang" name="jenis_barang" required>
                                    <option value="">Pilih Requirement</option>
                                    @foreach(\App\Models\MasterJenisBarang::orderBy('nama_jenis')->get() as $jenis)
                                        <option value="{{ $jenis->nama_jenis }}" {{ old('jenis_barang') == $jenis->nama_jenis ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
                                    @endforeach
                                </select>
                                @error('jenis_barang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-control @error('category') is-invalid @enderror select-two" id="category" name="category" required>
                                    <option value="">Pilih Category</option>
                                    <option value="normal" {{ old('category', 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="urgent" {{ old('category') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="unit_code" class="form-label">Unit Code</label>
                                <select class="form-control @error('unit_code') is-invalid @enderror" id="unit_code" name="unit_code">
                                    <option value="">Pilih Unit</option>
                                    @foreach($units as $unit)
                                    <option value="{{ $unit->kode_unit }}"
                                            data-unit-name="{{ $unit->nama_unit }}"
                                            data-serial-number="{{ $unit->serial_number }}"
                                            {{ old('unit_code') == $unit->kode_unit ? 'selected' : '' }}>
                                        {{ $unit->kode_unit }} - {{ $unit->nama_unit }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('unit_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="unit_name" class="form-label">Unit Name</label>
                                <input type="text" class="form-control" id="unit_name" name="unit_name" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="serial_number" class="form-label">Serial Number</label>
                                <input type="text" class="form-control" id="serial_number" name="serial_number" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="masa_aktif" class="form-label">Masa Aktif <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('masa_aktif') is-invalid @enderror"
                                       id="masa_aktif" name="masa_aktif" value="{{ old('masa_aktif', $masaAktif) }}" readonly>
                                @error('masa_aktif')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Nilai diambil dari konfigurasi aplikasi ({{ config_app('order_list_masa_aktif_days', 30) }} hari)</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Global Non-Inventory Setting -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i data-feather="settings" class="me-2"></i>
                                        Pengaturan Items
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="global-non-inventory" name="global_non_inventory" value="1">
                                        <label class="form-check-label" for="global-non-inventory">
                                            <strong>Non-Inventory Items</strong>
                                        </label>
                                        <small class="form-text text-muted d-block mt-1">
                                            Jika dicentang, semua items akan menggunakan input manual (tidak dari master sparepart)
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Work Order Selection -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i data-feather="file-text" class="me-2"></i>
                                        Work Order (Opsional)
                                    </h5>
                                    <small class="text-muted">Pilih Work Order yang sudah approved untuk unit yang sama. Items akan otomatis terisi dari WO yang dipilih.</small>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-1">
                                                <label class="form-label">
                                                    <i data-feather="check-square" class="me-1"></i>
                                                    Work Orders
                                                </label>

                                                <!-- Search and Filter Section -->
                                                <div class="row mb-1">
                                                    <div class="col-md-6">
                                                        <div class="input-group">
                                                            <span class="input-group-text">
                                                                <i data-feather="search"></i>
                                                            </span>
                                                            <input type="text" class="form-control" id="work-order-search"
                                                                   placeholder="Cari Work Order (nomor, keperluan, priority)...">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <select class="form-control" id="work-order-priority-filter">
                                                            <option value="">Semua Priority</option>
                                                            <option value="normal">Normal</option>
                                                            <option value="urgent">Urgent</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <button type="button" class="btn btn-outline-secondary" id="clear-work-order-search">
                                                            <i data-feather="refresh-cw"></i> Clear
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="work-order-checkboxes border rounded p-1" id="work-order-checkboxes" style="max-height: 200px; overflow-y: auto;">
                                                    <!-- Will be populated via AJAX based on selected unit -->
                                                    <div class="text-muted text-center py-3">
                                                        <i data-feather="info" class="me-1"></i>
                                                        Pilih unit terlebih dahulu untuk melihat Work Order
                                                    </div>
                                                </div>
                                                <!-- Hidden inputs for form submission -->
                                                <div id="work-order-hidden-inputs">
                                                    <!-- Will be populated dynamically -->
                                                </div>
                                                <small class="form-text text-muted">Work Order akan otomatis terisi berdasarkan unit yang dipilih. Pilih WO untuk auto-fill items.</small>
                                            </div>
                                            <div class="mb-1">
                                                <button type="button" class="btn btn-info btn-sm" onclick="clearItemsFromWorkOrders()">
                                                    <i data-feather="refresh-cw"></i> Clear Items from WO
                                                </button>
                                                <small class="form-text text-muted d-block mt-1">Klik untuk menghapus items yang berasal dari Work Order (items manual tidak terpengaruh)</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Items Section -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Items</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="items-table">
                                            <thead>
                                                <tr>
                                                    <th width="4%">No</th>
                                                    <th width="25%">Sparepart</th>
                                                    <th width="12%">Nomor Part</th>
                                                    <th width="15%">Nama Part</th>
                                                    <th width="8%">Satuan</th>
                                                    <th width="8%">Qty</th>
                                                    <th width="12%">Keterangan</th>
                                                    <th width="8%">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody id="items-tbody">
                                                <!-- Items will be added here -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <button type="button" class="btn btn-success" onclick="addItem()">
                                                <i data-feather="plus"></i> Tambah Item
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex">
                                {{-- <button type="submit" class="btn btn-secondary me-2" name="action_type" value="draft">
                                    <i data-feather="file-text" class="me-1"></i> Simpan sebagai Draft
                                </button> --}}
                                <button type="submit" class="btn btn-primary" name="action_type" value="submit">
                                    <i data-feather="send" class="me-1"></i> Submit to HO
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<link href="{{ asset("assets/offline/select2.min.css") }}" rel="stylesheet" />
<link href="{{ asset("assets/offline/select2-bootstrap-5-theme.min.css") }}" rel="stylesheet" />
<style>
#items-table {
    width: 100%;
    table-layout: fixed;
}

#items-table th,
#items-table td {
    padding: 8px;
    vertical-align: middle;
}

#items-table .form-control,
#items-table .form-select {
    font-size: 0.875rem;
    padding: 0.375rem 0.75rem;
}

#items-table .btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

/* Select2 Custom Styling */
.select2-container--bootstrap-5 .select2-selection {
    min-height: 38px;
    border: 1px solid #dce7f1;
}

.select2-container--bootstrap-5 .select2-selection--single {
    padding: 0.375rem 0.75rem;
}

.select2-container--bootstrap-5 .select2-selection__rendered {
    padding-left: 0;
    line-height: 1.5;
}

.select2-container--bootstrap-5 .select2-selection__arrow {
    height: 36px;
}

/* Work Order checkboxes styling */
.work-order-checkboxes {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6 !important;
}

.work-order-checkboxes .form-check {
    border-bottom: 1px solid #e9ecef;
    padding: 10px 0;
    margin-bottom: 0 !important;
}

.work-order-checkboxes .form-check:last-child {
    border-bottom: none;
}

.work-order-checkboxes .form-check-input {
    margin-top: 0.2rem;
}

.work-order-checkboxes .form-check-label {
    cursor: pointer;
    font-size: 0.9rem;
    line-height: 1.4;
}

.work-order-checkboxes .form-check-input:checked + .form-check-label {
    color: #007bff;
    font-weight: 500;
}

/* Work Order items styling */
.wo-item {
    background-color: #f8f9fa;
}

.wo-item td {
    border-color: #dee2e6;
}

/* Icon styling */
.feather {
    width: 16px;
    height: 16px;
    vertical-align: middle;
}

/* Searchable sparepart styling */
.sparepart-dropdown {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.sparepart-item {
    transition: background-color 0.2s;
}

.sparepart-item:hover {
    background-color: #f8f9fa !important;
}

.sparepart-item:last-child {
    border-bottom: none !important;
}

.sparepart-search {
    position: relative;
}

.sparepart-search:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* Dropdown search box styling */
.sparepart-dropdown .form-control-sm {
    font-size: 0.875rem;
    padding: 0.375rem 0.5rem;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
}

.sparepart-dropdown .form-control-sm:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

#dropdown-items {
    max-height: 300px;
    overflow-y: auto;
}

/* Work Order Checkbox Styling */
#work-order-checkboxes .form-check {
    margin-bottom: 0.5rem;
    padding: 0.5rem;
    border-radius: 0.375rem;
    transition: background-color 0.15s ease-in-out;
}

#work-order-checkboxes .form-check:hover {
    background-color: #f8f9fa;
}

#work-order-checkboxes .form-check:last-child {
    margin-bottom: 0;
}

/* Search and Filter Styling for Work Orders */
.work-order-search-section {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 1rem;
    margin-bottom: 1rem;
}

.work-order-search-section .input-group-text {
    background-color: #e9ecef;
    border-color: #ced4da;
}

.work-order-search-section .form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.work-order-item {
    transition: all 0.2s ease-in-out;
}

.work-order-item:hover {
    background-color: #f8f9fa;
    border-radius: 0.375rem;
}

.work-order-item[style*="display: none"] {
    display: none !important;
}

/* No results styling for Work Orders */
#no-work-order-results {
    background-color: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 0.375rem;
    color: #856404;
}

/* Loading animation */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.loading-spinner {
    animation: spin 1s linear infinite;
}
</style>
@endpush

@push('js')
<script src="{{ asset("assets/offline/select2.min.js") }}"></script>
<script>
// Format configuration from config/format.php
var formatConfig = {
    number: {
        decimal_separator: ',',
        thousands_separator: '.',
        decimal_places: 0
    }
};

// Function to format number with thousands separator
function formatNumber(value) {
    if (!value) return '';

    // Remove existing separators and convert to number
    var num = parseFloat(value.toString().replace(/[.,]/g, ''));
    if (isNaN(num)) return '';

    // Format with thousands separator
    return num.toLocaleString('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

// Function to unformat number (remove separators)
function unformatNumber(value) {
    if (!value) return '';
    return value.toString().replace(/[.,]/g, '');
}

var satuanList = @json($satuan);

// Initialize variables
var itemCounter = 0;
var workOrderItemCounter = 0;
var workOrderItems = {}; // Track items from each work order

// Wait for page to load
document.addEventListener('DOMContentLoaded', function() {
    // Add first item
    addItem();

    // Initialize Select2 for unit selection
    $('#unit_code').select2({
        placeholder: 'Pilih Unit',
        allowClear: true,
        width: '100%'
    });

    // Work Order Search and Filter Event Listeners
    const workOrderSearchInput = document.getElementById('work-order-search');
    const workOrderPriorityFilter = document.getElementById('work-order-priority-filter');
    const clearWorkOrderSearchBtn = document.getElementById('clear-work-order-search');

    // Search input event (with debounce)
    let workOrderSearchTimeout;
    if (workOrderSearchInput) {
        workOrderSearchInput.addEventListener('input', function() {
            clearTimeout(workOrderSearchTimeout);
            workOrderSearchTimeout = setTimeout(() => {
                searchWorkOrders();
            }, 300);
        });
    }

    // Priority filter change
    if (workOrderPriorityFilter) {
        workOrderPriorityFilter.addEventListener('change', function() {
            searchWorkOrders();
        });
    }

    // Clear search button
    if (clearWorkOrderSearchBtn) {
        clearWorkOrderSearchBtn.addEventListener('click', function() {
            clearWorkOrderSearchAndFilters();
        });
    }

    // Unit change handler
    $('#unit_code').on('select2:select', function(e) {
        var selectedOption = e.params.data;
        if (selectedOption) {
            // Get the selected option element to access data attributes
            var optionElement = this.querySelector(`option[value="${selectedOption.id}"]`);
            if (optionElement) {
                var unitName = optionElement.getAttribute('data-unit-name');
                var serialNumber = optionElement.getAttribute('data-serial-number');

                document.getElementById('unit_name').value = unitName || '';
                document.getElementById('serial_number').value = serialNumber || '';

                // Load work orders for this unit
                loadWorkOrders(selectedOption.id);
            }
        }
    });

    $('#unit_code').on('select2:clear', function(e) {
        document.getElementById('unit_name').value = '';
        document.getElementById('serial_number').value = '';
        document.getElementById('work-order-checkboxes').innerHTML = '<div class="text-muted text-center py-3"><i data-feather="info" class="me-1"></i>Pilih unit terlebih dahulu untuk melihat Work Order</div>';
        clearAllWorkOrderItems();
    });

    // Initialize feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }

    // Global non-inventory checkbox event listener
    document.getElementById('global-non-inventory').addEventListener('change', function() {
        toggleGlobalNonInventory();
    });

    // Add event listener for tanggal_ol to calculate masa_aktif
    const tanggalOlInput = document.getElementById('tanggal_ol');
    const masaAktifInput = document.getElementById('masa_aktif');
    const configDays = {{ config_app('order_list_masa_aktif_days', 30) }};

    if (tanggalOlInput && masaAktifInput) {
        tanggalOlInput.addEventListener('change', function() {
            calculateMasaAktif();
        });

        // Calculate masa aktif on page load
        calculateMasaAktif();
    }

    function calculateMasaAktif() {
        const tanggalOl = tanggalOlInput.value;
        if (tanggalOl) {
            const tanggalOlDate = new Date(tanggalOl);
            const masaAktifDate = new Date(tanggalOlDate);
            masaAktifDate.setDate(masaAktifDate.getDate() + configDays);

            // Format date to YYYY-MM-DD
            const year = masaAktifDate.getFullYear();
            const month = String(masaAktifDate.getMonth() + 1).padStart(2, '0');
            const day = String(masaAktifDate.getDate()).padStart(2, '0');
            const masaAktifFormatted = `${year}-${month}-${day}`;

            masaAktifInput.value = masaAktifFormatted;
        }
    }
});

function addItem() {
    var rowNumber = getNextRowNumber();
    var tbody = document.getElementById('items-tbody');
    var row = document.createElement('tr');
    row.id = 'item-row-' + rowNumber;

    // Check global non-inventory setting
    var isGlobalNonInventory = document.getElementById('global-non-inventory').checked;

    row.innerHTML = `
        <td class="text-center">${rowNumber}</td>
        <td>
            <select class="form-select sparepart-select" name="details[${rowNumber}][sparepart_id]" id="sparepart-select-${rowNumber}" ${isGlobalNonInventory ? 'disabled' : 'required'}>
                <option value="">Pilih Sparepart</option>
            </select>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${rowNumber}][nomor_part]" id="nomor-part-${rowNumber}" readonly style="display: ${isGlobalNonInventory ? 'none' : 'block'};">
            <input type="text" class="form-control manual-input" name="details[${rowNumber}][manual_nomor_part]" id="manual-nomor-part-${rowNumber}" placeholder="Nomor Part (optional, akan auto-generate jika kosong)" style="display: ${isGlobalNonInventory ? 'block' : 'none'};" oninput="checkSparepartExists(${rowNumber})">
        </td>
        <td>
            <input type="text" class="form-control" name="details[${rowNumber}][nama_part]" id="nama-part-${rowNumber}" readonly style="display: ${isGlobalNonInventory ? 'none' : 'block'};">
            <input type="text" class="form-control manual-input" name="details[${rowNumber}][manual_nama_part]" id="manual-nama-part-${rowNumber}" placeholder="Nama Part" style="display: ${isGlobalNonInventory ? 'block' : 'none'};" ${isGlobalNonInventory ? 'required' : ''}>
        </td>
        <td>
            <select class="form-select select-two" name="details[${rowNumber}][satuan_id]" required>
                <option value="">Pilih Satuan</option>
                @foreach($satuan as $s)
                    <option value="{{ $s->id }}">{{ $s->kode_satuan }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="text" class="form-control qty-input" name="details[${rowNumber}][jumlah_permintaan]" value="1" required data-original-value="1">
        </td>
        <td>
            <input type="text" class="form-control" name="details[${rowNumber}][keterangan]">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${rowNumber})">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    `;

    tbody.appendChild(row);

    // Handle Sparepart column visibility for new row
    if (isGlobalNonInventory) {
        var sparepartCell = row.querySelector('td:nth-child(2)'); // Sparepart column cell
        sparepartCell.style.display = 'none';
    }

    // Initialize QTY input formatting
    var qtyInput = row.querySelector('.qty-input');
    if (qtyInput) {
        // Format on change (real-time)
        qtyInput.addEventListener('input', function() {
            var value = this.value;
            if (value) {
                // Allow only numbers
                value = value.replace(/[^0-9]/g, '');
                if (value) {
                    var formatted = formatNumber(value);
                    this.value = formatted;
                }
            }
        });

        // Unformat on focus
        qtyInput.addEventListener('focus', function() {
            var value = this.value;
            if (value) {
                var unformatted = unformatNumber(value);
                this.value = unformatted;
            }
        });
    }

    // Initialize Select2 for the new sparepart dropdown
    var newSparepartSelect = row.querySelector('.sparepart-select');
    if (newSparepartSelect && !isGlobalNonInventory) {
        // Destroy any existing Select2 instance
        if ($(newSparepartSelect).hasClass('select2-hidden-accessible')) {
            $(newSparepartSelect).select2('destroy');
        }

        // Initialize new Select2 instance
        $(newSparepartSelect).select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Pilih Sparepart (ketik untuk mencari...)',
            allowClear: true,
            ajax: {
                url: '{{ route("order-list.sparepart.data") }}',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        search: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function(data, params) {
                    params.page = params.page || 1;

                    return {
                        results: data.data.map(function(item) {
                            return {
                                id: item.id,
                                text: item.nomor_part + ' - ' + item.nama_part
                            };
                        }),
                        pagination: {
                            more: data.next_page_url != null
                        }
                    };
                },
                cache: true
            }
        }).on('select2:select', function(e) {
            var data = e.params.data;
            var rowId = this.id.replace('sparepart-select-', '');
            var row = this.closest('tr');

            // Check for duplicate sparepart selection
            var selectedSparepartId = data.id;
            var isDuplicate = false;

            // Check all existing sparepart selections
            $('#items-tbody tr').each(function() {
                var currentRow = $(this);
                var currentSparepartSelect = currentRow.find('.sparepart-select');
                var currentSparepartHidden = currentRow.find('input[name*="[sparepart_id]"]');

                // Skip the current row being edited
                if (currentRow[0] === row[0]) {
                    return;
                }

                // Also skip if it's the same row by ID
                if (currentRow.attr('id') === row.id) {
                    return;
                }

                // Check both sparepart select and hidden input
                var currentSparepartId = currentSparepartSelect.val() || currentSparepartHidden.val();

                // Convert both to string for comparison
                if (currentSparepartId && String(currentSparepartId) === String(selectedSparepartId)) {
                    isDuplicate = true;
                    return false; // Break the loop
                }
            });
            if (isDuplicate) {
                // Show error message
                Swal.fire({
                    title: 'Sparepart Duplikat!',
                    text: 'Sparepart "' + (data.nomor_part || data.text || 'ID: ' + data.id) + '" sudah ada dari Work Order atau dipilih di baris lain. Silakan pilih sparepart yang berbeda.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });

                // Clear the selection
                $(this).val(null).trigger('change');
                return;
            }

            // If not duplicate, proceed with normal flow
            // Fetch sparepart details
            fetch('{{ route("order-list.sparepart.details") }}?id=' + data.id)
                .then(response => response.json())
                .then(sparepart => {
                    document.getElementById('nomor-part-' + rowId).value = sparepart.nomor_part;
                    document.getElementById('nama-part-' + rowId).value = sparepart.nama_part;
                })
                .catch(error => {
                    console.error('Error fetching sparepart details:', error);
                });
        });
    }
    $('select.select-two').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Pilih opsi...',
        allowClear: true
    });
}

// Function to toggle global non-inventory setting for all items
function toggleGlobalNonInventory() {
    var isGlobalNonInventory = document.getElementById('global-non-inventory').checked;
    var rows = document.querySelectorAll('#items-tbody tr');
    var table = document.getElementById('items-table');

    // Toggle Sparepart column visibility
    var sparepartHeader = table.querySelector('thead tr th:nth-child(2)'); // Sparepart column
    if (isGlobalNonInventory) {
        sparepartHeader.style.display = 'none';
    } else {
        sparepartHeader.style.display = 'table-cell';
    }

    rows.forEach(function(row) {
        var rowNumber = row.id.replace('item-row-', '');
        var sparepartSelect = document.getElementById('sparepart-select-' + rowNumber);
        var nomorPartInput = document.getElementById('nomor-part-' + rowNumber);
        var namaPartInput = document.getElementById('nama-part-' + rowNumber);
        var manualNomorPartInput = document.getElementById('manual-nomor-part-' + rowNumber);
        var manualNamaPartInput = document.getElementById('manual-nama-part-' + rowNumber);

        // Toggle Sparepart column cell visibility
        var sparepartCell = row.querySelector('td:nth-child(2)'); // Sparepart column cell
        if (isGlobalNonInventory) {
            sparepartCell.style.display = 'none';
        } else {
            sparepartCell.style.display = 'table-cell';
        }

        if (isGlobalNonInventory) {
            // Non-inventory mode - enable manual input, disable dropdown
            // Destroy Select2 if exists
            if ($(sparepartSelect).hasClass('select2-hidden-accessible')) {
                $(sparepartSelect).select2('destroy');
            }

            sparepartSelect.disabled = true;
            sparepartSelect.required = false;
            $(sparepartSelect).val('').trigger('change');

            // Hide readonly inputs, show manual inputs
            nomorPartInput.style.display = 'none';
            namaPartInput.style.display = 'none';
            manualNomorPartInput.style.display = 'block';
            manualNamaPartInput.style.display = 'block';

            // Enable manual inputs
            manualNomorPartInput.disabled = false;
            manualNamaPartInput.disabled = false;
            // manualNomorPartInput is optional - will be auto-generated if empty
            manualNomorPartInput.required = false;
            manualNamaPartInput.required = true;

            // Add oninput event listener for checking sparepart existence
            manualNomorPartInput.setAttribute('oninput', 'checkSparepartExists(' + rowNumber + ')');

            // Clear values
            nomorPartInput.value = '';
            namaPartInput.value = '';
        } else {
            // Inventory mode - enable dropdown, disable manual input
            sparepartSelect.disabled = false;
            sparepartSelect.required = true;

            // Show readonly inputs, hide manual inputs
            nomorPartInput.style.display = 'block';
            namaPartInput.style.display = 'block';
            manualNomorPartInput.style.display = 'none';
            manualNamaPartInput.style.display = 'none';

            // Disable manual inputs
            manualNomorPartInput.disabled = true;
            manualNamaPartInput.disabled = true;
            manualNomorPartInput.required = false;
            manualNamaPartInput.required = false;

            // Remove oninput event listener
            manualNomorPartInput.removeAttribute('oninput');

            // Remove any existing warning
            removeSparepartExistsWarning(rowNumber);

            // Clear manual values
            manualNomorPartInput.value = '';
            manualNamaPartInput.value = '';

            // Re-initialize Select2 if not already initialized
            if (!$(sparepartSelect).hasClass('select2-hidden-accessible')) {
                $(sparepartSelect).select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: 'Pilih Sparepart (ketik untuk mencari...)',
                    allowClear: true,
                    ajax: {
                        url: '{{ route("order-list.sparepart.data") }}',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                search: params.term,
                                page: params.page || 1
                            };
                        },
                        processResults: function(data, params) {
                            params.page = params.page || 1;

                            return {
                                results: data.data.map(function(item) {
                                    return {
                                        id: item.id,
                                        text: item.nomor_part + ' - ' + item.nama_part
                                    };
                                }),
                                pagination: {
                                    more: data.next_page_url != null
                                }
                            };
                        },
                        cache: true
                    }
                }).on('select2:select', function(e) {
                    var data = e.params.data;
                    var rowId = this.id.replace('sparepart-select-', '');
                    var row = this.closest('tr');

                    // Check for duplicate sparepart selection
                    var selectedSparepartId = data.id;
                    var isDuplicate = false;

                    // Check all existing sparepart selections
                    $('#items-tbody tr').each(function() {
                        var currentRow = $(this);
                        var currentSparepartSelect = currentRow.find('.sparepart-select');
                        var currentSparepartHidden = currentRow.find('input[name*="[sparepart_id]"]');

                        // Skip the current row being edited
                        if (currentRow[0] === row[0]) {
                            return;
                        }

                        // Also skip if it's the same row by ID
                        if (currentRow.attr('id') === row.id) {
                            return;
                        }

                        // Check both sparepart select and hidden input
                        var currentSparepartId = currentSparepartSelect.val() || currentSparepartHidden.val();

                        // Convert both to string for comparison
                        if (currentSparepartId && String(currentSparepartId) === String(selectedSparepartId)) {
                            isDuplicate = true;
                            return false; // Break the loop
                        }
                    });

                    if (isDuplicate) {
                        // Show error message
                        Swal.fire({
                            title: 'Sparepart Duplikat!',
                            text: 'Sparepart "' + (data.nomor_part || data.text || 'ID: ' + data.id) + '" sudah ada dari Work Order atau dipilih di baris lain. Silakan pilih sparepart yang berbeda.',
                            icon: 'warning',
                            confirmButtonText: 'OK'
                        });

                        // Clear the selection
                        $(this).val(null).trigger('change');
                        return;
                    }

                    // If not duplicate, proceed with normal flow
                    // Fetch sparepart details
                    fetch('{{ route("order-list.sparepart.details") }}?id=' + data.id)
                        .then(response => response.json())
                        .then(sparepart => {
                            document.getElementById('nomor-part-' + rowId).value = sparepart.nomor_part;
                            document.getElementById('nama-part-' + rowId).value = sparepart.nama_part;
                        })
                        .catch(error => {
                            console.error('Error fetching sparepart details:', error);
                        });
                });
            }
        }
    });
}

function removeItem(counter) {
    var row = document.getElementById('item-row-' + counter);
    if (row) {
        // Clear timer for this row
        if (sparepartCheckTimers[counter]) {
            clearTimeout(sparepartCheckTimers[counter]);
            delete sparepartCheckTimers[counter];
        }

        // Remove any existing warning for this row
        removeSparepartExistsWarning(counter);
        row.remove();
        renumberItems();
    }
}

function renumberItems() {
    var rows = document.querySelectorAll('#items-tbody tr:not(.sparepart-warning-row)');
    var counter = 1;

    rows.forEach(function(row) {
        row.id = 'item-row-' + counter;
        if (row.cells[0]) {
            row.cells[0].textContent = counter;
        }

        // Update form field names
        var inputs = row.querySelectorAll('input, select');
        inputs.forEach(function(input) {
            var name = input.getAttribute('name');
            if (name) {
                input.setAttribute('name', name.replace(/\[\d+\]/, '[' + counter + ']'));
            }
        });

        // Update IDs for manual inputs
        var manualNomorPartInput = row.querySelector('input[id*="manual-nomor-part-"]');
        var manualNamaPartInput = row.querySelector('input[id*="manual-nama-part-"]');
        var nomorPartInput = row.querySelector('input[id*="nomor-part-"]');
        var namaPartInput = row.querySelector('input[id*="nama-part-"]');

        if (manualNomorPartInput) {
            manualNomorPartInput.id = 'manual-nomor-part-' + counter;
            manualNomorPartInput.setAttribute('oninput', 'checkSparepartExists(' + counter + ')');
        }
        if (manualNamaPartInput) {
            manualNamaPartInput.id = 'manual-nama-part-' + counter;
        }
        if (nomorPartInput) {
            nomorPartInput.id = 'nomor-part-' + counter;
        }
        if (namaPartInput) {
            namaPartInput.id = 'nama-part-' + counter;
        }

        counter++;
    });
    itemCounter = rows.length;
}

function updateSparepartInfo(select, counter) {
    var selectedOption = select.options[select.selectedIndex];
    if (selectedOption.value) {
        document.getElementById('nomor-part-' + counter).value = selectedOption.getAttribute('data-nomor-part');
        document.getElementById('nama-part-' + counter).value = selectedOption.getAttribute('data-nama-part');
        document.getElementById('nama-merek-' + counter).value = selectedOption.getAttribute('data-merek');
    } else {
        document.getElementById('nomor-part-' + counter).value = '';
        document.getElementById('nama-part-' + counter).value = '';
        document.getElementById('nama-merek-' + counter).value = '';
    }
}

function loadWorkOrders(unitCode) {
    fetch(`{{ route('order-list.work-orders-by-unit') }}?unit_code=${unitCode}`)
        .then(response => response.json())
        .then(data => {
            var container = document.getElementById('work-order-checkboxes');
            container.innerHTML = '';

            if (data.length === 0) {
                container.innerHTML = '<div class="text-muted text-center py-3">Tidak ada Work Order yang tersedia</div>';
            } else {
                data.forEach(function(wo) {
                    var div = document.createElement('div');
                    div.className = 'form-check work-order-item';
                    div.setAttribute('data-nomor', wo.nomor_permohonan);
                    div.setAttribute('data-keperluan', wo.keperluan);
                    div.setAttribute('data-priority', wo.priority);
                    div.innerHTML = `
                        <input type="checkbox" class="form-check-input work-order-checkbox" id="work-order-${wo.id}" value="${wo.id}" onchange="handleWorkOrderSelection(${wo.id}, this.checked)" style="margin-left: 1px;">
                        <label class="form-check-label" for="work-order-${wo.id}">
                            <i data-feather="file-text" class="me-2"></i>
                            ${wo.nomor_permohonan} - ${wo.keperluan}
                            <br>
                            <small class="text-muted">
                                <span class="badge ${wo.priority === 'urgent' ? 'bg-danger' : wo.priority === 'high' ? 'bg-warning' : wo.priority === 'low' ? 'bg-secondary' : 'bg-info'}">${wo.priority.charAt(0).toUpperCase() + wo.priority.slice(1)}</span>
                                • ${wo.tanggal_periode ? new Date(wo.tanggal_periode).toLocaleDateString('id-ID') : '-'} • ${wo.details ? wo.details.length : 0} items
                            </small>
                        </label>
                    `;
                    container.appendChild(div);
                });

                // Initialize feather icons
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            }
        })
        .catch(error => {
            console.error('Error loading work orders:', error);
        });
}

// Search and Filter Work Orders
function searchWorkOrders() {
    const searchTerm = document.getElementById('work-order-search').value.toLowerCase();
    const priorityFilter = document.getElementById('work-order-priority-filter').value;
    const workOrderItems = document.querySelectorAll('.work-order-item');

    workOrderItems.forEach(item => {
        const nomor = item.getAttribute('data-nomor').toLowerCase();
        const keperluan = item.getAttribute('data-keperluan').toLowerCase();
        const priority = item.getAttribute('data-priority');

        let matchesSearch = true;
        let matchesPriority = true;

        // Check search term
        if (searchTerm) {
            matchesSearch = nomor.includes(searchTerm) ||
                           keperluan.includes(searchTerm) ||
                           priority.includes(searchTerm);
        }

        // Check priority filter
        if (priorityFilter) {
            matchesPriority = priority === priorityFilter;
        }

        // Show/hide item
        if (matchesSearch && matchesPriority) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });

    // Show message if no results
    const visibleItems = document.querySelectorAll('.work-order-item[style="display: block"], .work-order-item:not([style*="display: none"])');
    const noResultsDiv = document.getElementById('no-work-order-results');

    if (visibleItems.length === 0 && (searchTerm || priorityFilter)) {
        if (!noResultsDiv) {
            const div = document.createElement('div');
            div.id = 'no-work-order-results';
            div.className = 'text-muted text-center py-3';
            div.innerHTML = '<i data-feather="search" class="me-1"></i> Tidak ada Work Order yang sesuai dengan pencarian';
            document.getElementById('work-order-checkboxes').appendChild(div);
        }
    } else if (noResultsDiv) {
        noResultsDiv.remove();
    }
}

// Clear search and filters for Work Orders
function clearWorkOrderSearchAndFilters() {
    document.getElementById('work-order-search').value = '';
    document.getElementById('work-order-priority-filter').value = '';

    // Show all items
    const workOrderItems = document.querySelectorAll('.work-order-item');
    workOrderItems.forEach(item => {
        item.style.display = 'block';
    });

    // Remove no results message
    const noResultsDiv = document.getElementById('no-work-order-results');
    if (noResultsDiv) {
        noResultsDiv.remove();
    }
}

// Advanced search using AJAX (for large datasets)
function advancedSearchWorkOrders() {
    const unitCode = document.getElementById('unit_code').value;
    const searchTerm = document.getElementById('work-order-search').value;
    const priorityFilter = document.getElementById('work-order-priority-filter').value;

    if (!unitCode) {
        return;
    }

    // Show loading
    const checkboxesContainer = document.getElementById('work-order-checkboxes');
    checkboxesContainer.innerHTML = '<div class="text-muted text-center py-3"><i data-feather="loader" class="me-1"></i> Mencari Work Order...</div>';

    // Build query parameters
    const params = new URLSearchParams();
    params.append('unit_code', unitCode);
    if (searchTerm) params.append('search', searchTerm);
    if (priorityFilter) params.append('priority', priorityFilter);

    fetch(`{{ route('order-list.search-work-orders') }}?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            checkboxesContainer.innerHTML = '';

            if (data.length === 0) {
                checkboxesContainer.innerHTML = '<div class="text-muted text-center py-3"><i data-feather="search" class="me-1"></i> Tidak ada Work Order yang sesuai dengan pencarian</div>';
                return;
            }

            data.forEach(wo => {
                const div = document.createElement('div');
                div.className = 'form-check work-order-item';
                div.setAttribute('data-nomor', wo.nomor_permohonan);
                div.setAttribute('data-keperluan', wo.keperluan);
                div.setAttribute('data-priority', wo.priority);

                div.innerHTML = `
                    <input type="checkbox" class="form-check-input work-order-checkbox"
                           id="work-order-${wo.id}" value="${wo.id}"
                           onchange="handleWorkOrderSelection(${wo.id}, this.checked)"
                           style="margin-left: 1px;">
                    <label class="form-check-label" for="work-order-${wo.id}">
                        <i data-feather="file-text" class="me-2"></i>
                        ${wo.nomor_permohonan} - ${wo.keperluan}
                        <br>
                        <small class="text-muted">
                            <span class="badge ${wo.priority_class}">${wo.priority_text}</span>
                            • ${wo.tanggal_periode} • ${wo.item_count} items
                        </small>
                    </label>
                `;

                checkboxesContainer.appendChild(div);
            });

            // Reinitialize feather icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        })
        .catch(error => {
            console.error('Error searching Work Orders:', error);
            checkboxesContainer.innerHTML = '<div class="text-danger text-center py-3"><i data-feather="alert-circle" class="me-1"></i> Terjadi kesalahan saat mencari Work Order</div>';
        });
}

function updateHiddenInputs() {
    var selectedWOs = Array.from(document.querySelectorAll('#work-order-checkboxes input[type="checkbox"]:checked')).map(checkbox => checkbox.value);
    var hiddenInputsDiv = document.getElementById('work-order-hidden-inputs');
    hiddenInputsDiv.innerHTML = '';

    selectedWOs.forEach(function(woId) {
        var hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'work_order_ids[]';
        hiddenInput.value = woId;
        hiddenInputsDiv.appendChild(hiddenInput);
    });
}

function autoSelectCategoryBasedOnWorkOrders(selectedWOs) {
    if (selectedWOs.length === 0) {
        // If no WO selected, set to normal
        setCategoryToNormal();
        return;
    }

    // Check if any selected WO has urgent priority
    var hasUrgentWO = false;
    selectedWOs.forEach(function(woId) {
        var woCheckbox = document.getElementById('work-order-' + woId);
        if (woCheckbox) {
            var woElement = woCheckbox.closest('.work-order-item');
            if (woElement) {
                var woPriority = woElement.getAttribute('data-priority');
                // Consider WO as urgent if priority is urgent or high
                if (woPriority === 'urgent' || woPriority === 'high') {
                    hasUrgentWO = true;
                }
            }
        }
    });

    if (hasUrgentWO) {
        setCategoryToUrgent();
    } else {
        setCategoryToNormal();
    }
}

function setCategoryToUrgent() {
    var categorySelect = document.getElementById('category');
    if (categorySelect) {
        categorySelect.value = 'urgent';
        categorySelect.classList.add('auto-selected-urgent');
        categorySelect.classList.remove('auto-selected-normal');

        // Show auto-select message
        showAutoSelectMessage('Category set to Urgent based on selected Work Orders');
    }
}

function setCategoryToNormal() {
    var categorySelect = document.getElementById('category');
    if (categorySelect) {
        categorySelect.value = 'normal';
        categorySelect.classList.add('auto-selected-normal');
        categorySelect.classList.remove('auto-selected-urgent');

        // Clear auto-select message
        clearAutoSelectMessage();
    }
}

function showAutoSelectMessage(message) {
    // Remove existing message
    clearAutoSelectMessage();

    // Create message element
    var messageDiv = document.createElement('div');
    messageDiv.id = 'auto-select-message';
    messageDiv.className = 'alert alert-info alert-sm mt-2';
    messageDiv.innerHTML = '<i data-feather="info" class="me-1"></i>' + message;

    // Insert after category select
    var categorySelect = document.getElementById('category');
    if (categorySelect && categorySelect.parentNode) {
        categorySelect.parentNode.appendChild(messageDiv);
    }

    // Reinitialize feather icons
    if (window.feather) {
        window.feather.replace();
    }
}

function clearAutoSelectMessage() {
    var existingMessage = document.getElementById('auto-select-message');
    if (existingMessage) {
        existingMessage.remove();
    }
}

// Add event listener for category select to allow manual override
document.addEventListener('DOMContentLoaded', function() {
    var categorySelect = document.getElementById('category');
    if (categorySelect) {
        categorySelect.addEventListener('change', function() {
            // Remove auto-select styling when user manually changes
            this.classList.remove('auto-selected-urgent', 'auto-selected-normal');
            clearAutoSelectMessage();
        });
    }
});

function handleWorkOrderSelection() {
    var selectedWOs = Array.from(document.querySelectorAll('#work-order-checkboxes input[type="checkbox"]:checked')).map(checkbox => checkbox.value);
    var allWOs = Array.from(document.querySelectorAll('#work-order-checkboxes input[type="checkbox"]')).map(checkbox => checkbox.value);

    // Update hidden inputs for form submission
    updateHiddenInputs();

    // Auto-select category based on selected work orders
    autoSelectCategoryBasedOnWorkOrders(selectedWOs);

    if (selectedWOs.length === 0) {
        // If no WO selected, clear all WO items
        clearAllWorkOrderItems();
        return;
    }

    // Show loading indicator
    var loadingDiv = document.createElement('div');
    loadingDiv.id = 'loading-wo-items';
    loadingDiv.innerHTML = '<div class="alert alert-info">Loading items from Work Order...</div>';
    document.querySelector('.card-body').insertBefore(loadingDiv, document.querySelector('.card-body').firstChild);

    // Fetch items from all work orders for this unit
    fetch(`{{ route('order-list.work-orders-by-unit') }}?unit_code=${document.getElementById('unit_code').value}&get_items=true&wo_ids=${allWOs.join(',')}`)
        .then(response => response.json())
        .then(data => {
            // Remove loading indicator
            document.getElementById('loading-wo-items').remove();

            if (data.items && data.items.length > 0) {
                // Clear all existing work order items
                clearAllWorkOrderItems();

                // Group items by work order
                var itemsByWO = {};
                data.items.forEach(function(item) {
                    if (!itemsByWO[item.work_order_id]) {
                        itemsByWO[item.work_order_id] = [];
                    }
                    itemsByWO[item.work_order_id].push(item);
                });

                // Add items only from selected work orders
                selectedWOs.forEach(function(woId) {
                    if (itemsByWO[woId]) {
                        itemsByWO[woId].forEach(function(item) {
                            addItemFromWorkOrder(item);
                        });
                    }
                });

                // Show success message
                var totalItems = selectedWOs.reduce(function(total, woId) {
                    return total + (itemsByWO[woId] ? itemsByWO[woId].length : 0);
                }, 0);

                if (totalItems > 0) {
                    showAlert(totalItems + ' items berhasil ditambahkan dari Work Order yang dipilih!', 'success');
                } else {
                    showAlert('Tidak ada items ditemukan dari Work Order yang dipilih.', 'warning');
                }
            } else {
                clearAllWorkOrderItems();
                showAlert('Tidak ada items ditemukan dari Work Order yang dipilih.', 'warning');
            }
        })
        .catch(error => {
            document.getElementById('loading-wo-items').remove();
            console.error('Error loading work order items:', error);
            showAlert('Terjadi kesalahan saat memuat items dari Work Order.', 'danger');
        });
    $('select.select-two').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Pilih opsi...',
        allowClear: true
    });
}

function addItemFromWorkOrder(item) {
    var tbody = document.getElementById('items-tbody');

    // Cek apakah ada row kosong di awal (row yang belum diisi)
    var existingRows = tbody.querySelectorAll('tr');
    var firstEmptyRow = null;

    // Cari row pertama yang kosong (belum ada data)
    for (var i = 0; i < existingRows.length; i++) {
        var row = existingRows[i];
        var firstInput = row.querySelector('input[name*="[sparepart_id]"]');
        if (!firstInput || !firstInput.value) {
            firstEmptyRow = row;
            break;
        }
    }

    if (firstEmptyRow) {
        // Isi row kosong yang sudah ada
        // console.log('Found empty row, filling with item:', item.nomor_part);
        fillEmptyRow(firstEmptyRow, item);
    } else {
        // Buat row baru
        // console.log('No empty row found, creating new row for item:', item.nomor_part);
        createNewWorkOrderRow(item);
    }
}

function fillEmptyRow(emptyRow, item) {
    // Cek nomor urut yang tepat untuk row ini
    var rowNumber = getRowNumberForEmptyRow(emptyRow);

    // Satuan dropdown options
    var satuanOptions = '<option value="">Pilih Satuan</option>';
    satuanList.forEach(function(s) {
        satuanOptions += `<option value="${s.id}" ${(parseInt(item.satuan_id) === parseInt(s.id)) ? 'selected' : ''}>${s.kode_satuan}</option>`;
    });

    // Update row content
    emptyRow.id = 'item-row-' + rowNumber;
    emptyRow.className = 'wo-item'; // Mark as WO item for easy identification
    emptyRow.setAttribute('data-wo-id', item.work_order_id); // Track which WO this item came from

    emptyRow.innerHTML = `
        <td class="text-center">${rowNumber}</td>
        <td>
            <input type="text" class="form-control" value="${item.nomor_part} - ${item.nama_part}" readonly>
            <input type="hidden" name="details[${rowNumber}][sparepart_id]" value="${item.sparepart_id}" required>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${rowNumber}][nomor_part]" id="nomor-part-${rowNumber}" value="${item.nomor_part}" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${rowNumber}][nama_part]" id="nama-part-${rowNumber}" value="${item.nama_part}" readonly>
        </td>
        <td>
            <select class="form-select select-two" name="details[${rowNumber}][satuan_id]" required>
                ${satuanOptions}
            </select>
        </td>
        <td>
            <input type="text" class="form-control qty-input" name="details[${rowNumber}][jumlah_permintaan]" value="${formatNumber(item.jumlah_permintaan)}" required data-original-value="${item.jumlah_permintaan}">
        </td>
        <td>
            <input type="text" class="form-control" name="details[${rowNumber}][keterangan]" value="${item.keterangan || ''}">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${rowNumber})">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    `;

    // Initialize QTY input formatting for WO items
    initializeQtyInput(emptyRow);

    // console.log('Filled empty row with item:', item.nomor_part);
}

function createNewWorkOrderRow(item) {
    var rowNumber = getNextRowNumber();
    var tbody = document.getElementById('items-tbody');
    var row = document.createElement('tr');
    row.id = 'item-row-' + rowNumber;
    row.className = 'wo-item'; // Mark as WO item for easy identification
    row.setAttribute('data-wo-id', item.work_order_id); // Track which WO this item came from

    // Satuan dropdown options
    var satuanOptions = '<option value="">Pilih Satuan</option>';
    satuanList.forEach(function(s) {
        satuanOptions += `<option value="${s.id}" ${(parseInt(item.satuan_id) === parseInt(s.id)) ? 'selected' : ''}>${s.kode_satuan}</option>`;
    });

    row.innerHTML = `
        <td class="text-center">${rowNumber}</td>
        <td>
            <input type="text" class="form-control" value="${item.nomor_part} - ${item.nama_part}" readonly>
            <input type="hidden" name="details[${rowNumber}][sparepart_id]" value="${item.sparepart_id}" required>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${rowNumber}][nomor_part]" id="nomor-part-${rowNumber}" value="${item.nomor_part}" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${rowNumber}][nama_part]" id="nama-part-${rowNumber}" value="${item.nama_part}" readonly>
        </td>
        <td>
            <select class="form-select select-two" name="details[${rowNumber}][satuan_id]" required>
                ${satuanOptions}
            </select>
        </td>
        <td>
            <input type="text" class="form-control qty-input" name="details[${rowNumber}][jumlah_permintaan]" value="${formatNumber(item.jumlah_permintaan)}" required data-original-value="${item.jumlah_permintaan}">
        </td>
        <td>
            <input type="text" class="form-control" name="details[${rowNumber}][keterangan]" value="${item.keterangan || ''}">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${rowNumber})">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    `;

    tbody.appendChild(row);

    // Initialize QTY input formatting for WO items
    initializeQtyInput(row);
}

function getRowNumberForEmptyRow(emptyRow) {
    // Cari posisi row kosong dalam tbody
    var tbody = document.getElementById('items-tbody');
    var allRows = tbody.querySelectorAll('tr');

    for (var i = 0; i < allRows.length; i++) {
        if (allRows[i] === emptyRow) {
            // Row kosong berada di posisi i+1
            return i + 1;
        }
    }

    // Fallback jika tidak ditemukan
    return getNextRowNumber();
}

function getNextRowNumber() {
    // Hitung jumlah row yang sudah ada (termasuk kosong)
    var tbody = document.getElementById('items-tbody');
    var allRows = tbody.querySelectorAll('tr');

    // Jika tidak ada row sama sekali, mulai dari 1
    if (allRows.length === 0) {
        return 1;
    }

    // Cari nomor terbesar yang sudah ada
    var maxNumber = 0;
    for (var i = 0; i < allRows.length; i++) {
        var row = allRows[i];
        var numberCell = row.querySelector('td:first-child');
        if (numberCell) {
            var numberText = numberCell.textContent.trim();
            var number = parseInt(numberText);
            if (!isNaN(number) && number > maxNumber) {
                maxNumber = number;
            }
        }
    }

    // Jika maxNumber masih 0, berarti semua row kosong, mulai dari 1
    if (maxNumber === 0) {
        return 1;
    }

    return maxNumber + 1;
}

function initializeQtyInput(row) {
    var qtyInput = row.querySelector('.qty-input');
    if (qtyInput) {
        // Format on change (real-time)
        qtyInput.addEventListener('input', function() {
            var value = this.value;
            if (value) {
                // Allow only numbers
                value = value.replace(/[^0-9]/g, '');
                if (value) {
                    var formatted = formatNumber(value);
                    this.value = formatted;
                }
            }
        });

        // Unformat on focus
        qtyInput.addEventListener('focus', function() {
            var value = this.value;
            if (value) {
                var unformatted = unformatNumber(value);
                this.value = unformatted;
            }
        });
    }

    if (typeof feather !== 'undefined') {
        feather.replace();
    }

    $('select.select-two').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Pilih opsi...',
        allowClear: true
    });
}

function clearAllWorkOrderItems() {
    var woItems = document.querySelectorAll('#items-tbody tr.wo-item');
    woItems.forEach(function(item) {
        // Clear timer and remove warning for this row
        var rowNumber = item.id.replace('item-row-', '');
        if (sparepartCheckTimers[rowNumber]) {
            clearTimeout(sparepartCheckTimers[rowNumber]);
            delete sparepartCheckTimers[rowNumber];
        }
        removeSparepartExistsWarning(rowNumber);
        item.remove();
    });

    // Also remove any warning rows
    var warningRows = document.querySelectorAll('#items-tbody tr.sparepart-warning-row');
    warningRows.forEach(function(warningRow) {
        warningRow.remove();
    });

    renumberItems();
    updateHiddenInputs();

    // Reset work order item counter
    workOrderItemCounter = 0;
}

function clearItemsFromWorkOrders() {
    // Remove all items that came from Work Orders
    var woItems = document.querySelectorAll('.wo-item');
    woItems.forEach(function(item) {
        // Clear timer and remove warning for this row
        var rowNumber = item.id.replace('item-row-', '');
        if (sparepartCheckTimers[rowNumber]) {
            clearTimeout(sparepartCheckTimers[rowNumber]);
            delete sparepartCheckTimers[rowNumber];
        }
        removeSparepartExistsWarning(rowNumber);
        item.remove();
    });

    // Also remove any warning rows
    var warningRows = document.querySelectorAll('#items-tbody tr.sparepart-warning-row');
    warningRows.forEach(function(warningRow) {
        warningRow.remove();
    });

    // Reset item counter to the last manual item
    var remainingItems = document.querySelectorAll('#items-tbody tr:not(.wo-item)');
    itemCounter = remainingItems.length;

    // Re-number the remaining items
    remainingItems.forEach(function(item, index) {
        var numberCell = item.querySelector('td:first-child');
        if (numberCell) {
            numberCell.textContent = index + 1;
        }
    });

    // Update work order selection
    updateWorkOrderSelection();
}

function showAlert(message, type) {
    // Remove existing alerts
    var existingAlerts = document.querySelectorAll('.alert-auto');
    existingAlerts.forEach(function(alert) {
        alert.remove();
    });

    // Create new alert
    var alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-auto alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    // Insert at the top of the form
    var form = document.getElementById('order-list-form');
    form.insertBefore(alertDiv, form.firstChild);

    // Auto remove after 5 seconds
    setTimeout(function() {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Debounce timer for sparepart checking
var sparepartCheckTimers = {};

// Function to check if sparepart exists by nomor_part
function checkSparepartExists(rowNumber) {
    var nomorPartInput = document.getElementById('manual-nomor-part-' + rowNumber);
    var namaPartInput = document.getElementById('manual-nama-part-' + rowNumber);
    var nomorPart = nomorPartInput.value.trim();

    if (!nomorPart) {
        // Clear styling and warning if empty
        nomorPartInput.style.borderColor = '';
        nomorPartInput.style.backgroundColor = '';
        namaPartInput.style.borderColor = '';
        namaPartInput.style.backgroundColor = '';
        removeSparepartExistsWarning(rowNumber);
        return;
    }

    // Clear existing timer for this row
    if (sparepartCheckTimers[rowNumber]) {
        clearTimeout(sparepartCheckTimers[rowNumber]);
    }

    // Set new timer with debounce (500ms delay)
    sparepartCheckTimers[rowNumber] = setTimeout(function() {
        performSparepartCheck(rowNumber, nomorPart);
    }, 500);
}

// Function to perform the actual sparepart check
function performSparepartCheck(rowNumber, nomorPart) {
    var nomorPartInput = document.getElementById('manual-nomor-part-' + rowNumber);
    var namaPartInput = document.getElementById('manual-nama-part-' + rowNumber);

    // Show loading indicator
    nomorPartInput.style.borderColor = '#ffc107';
    nomorPartInput.style.backgroundColor = '#fff3cd';

    // Make AJAX request to check if sparepart exists
    fetch('{{ route("order-list.sparepart.check-exists") }}?nomor_part=' + encodeURIComponent(nomorPart))
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                // Sparepart exists - auto-fill nama_part and show warning
                namaPartInput.value = data.sparepart.nama_part;
                namaPartInput.style.borderColor = '#28a745';
                namaPartInput.style.backgroundColor = '#d4edda';

                // Show warning message
                showSparepartExistsWarning(rowNumber, data.sparepart);
            } else {
                // Sparepart doesn't exist - clear styling
                nomorPartInput.style.borderColor = '';
                nomorPartInput.style.backgroundColor = '';
                namaPartInput.style.borderColor = '';
                namaPartInput.style.backgroundColor = '';

                // Remove any existing warning
                removeSparepartExistsWarning(rowNumber);
            }
        })
        .catch(error => {
            console.error('Error checking sparepart:', error);
            // Reset styling on error
            nomorPartInput.style.borderColor = '';
            nomorPartInput.style.backgroundColor = '';
        });
}

// Function to show warning when sparepart exists
function showSparepartExistsWarning(rowNumber, sparepart) {
    // Remove existing warning if any
    removeSparepartExistsWarning(rowNumber);

    // Create warning row
    var warningRow = document.createElement('tr');
    warningRow.id = 'sparepart-warning-' + rowNumber;
    warningRow.className = 'sparepart-warning-row';
    warningRow.innerHTML = `
        <td colspan="7" class="text-center">
            <small class="text-warning" style="font-style: italic;">
                <i data-feather="alert-triangle" class="me-1" style="width: 12px; height: 12px;"></i>
                Sparepart sudah ada! Nomor Part "${sparepart.nomor_part}" sudah terdaftar dengan nama "${sparepart.nama_part}". Nama Part telah diisi otomatis.
            </small>
        </td>
    `;

    // Insert warning after the row
    var row = document.getElementById('item-row-' + rowNumber);
    if (row && row.parentNode) {
        row.parentNode.insertBefore(warningRow, row.nextSibling);
    }

    // Reinitialize feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
}

// Function to remove warning
function removeSparepartExistsWarning(rowNumber) {
    var existingWarning = document.getElementById('sparepart-warning-' + rowNumber);
    if (existingWarning) {
        existingWarning.remove();
    }
}

// Form validation with SweetAlert2
document.getElementById('order-list-form').addEventListener('submit', function(e) {
    e.preventDefault();

    var items = document.querySelectorAll('#items-tbody tr');
    if (items.length === 0) {
        Swal.fire({
            title: 'Error!',
            text: 'Minimal harus ada 1 item!',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
        return false;
    }

    // Check if all required fields are filled
    var requiredFields = document.querySelectorAll('#order-list-form [required]');
    var isValid = true;
    var emptyFields = [];

    requiredFields.forEach(function(field) {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
            var label = field.previousElementSibling ? field.previousElementSibling.textContent : field.name;
            emptyFields.push(label.replace('*', '').trim());
        } else {
            field.classList.remove('is-invalid');
        }
    });

    if (!isValid) {
        Swal.fire({
            title: 'Perhatian!',
            html: `
                <div class="text-left">
                    <p>Mohon lengkapi field berikut:</p>
                    <ul class="text-left">
                        ${emptyFields.map(field => `<li>${field}</li>`).join('')}
                    </ul>
                </div>
            `,
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
        return false;
    }

    // Get which button was clicked
    var actionType = e.submitter ? e.submitter.value : 'draft';
    // console.log('Order List action type:', actionType);

    var title = actionType === 'submit' ? 'Konfirmasi Submit to HO' : 'Konfirmasi Simpan Draft';
    var text = actionType === 'submit' ?
              'Apakah Anda yakin ingin submit Order List ini ke HO? Order List akan langsung dikirim untuk approval.' :
              'Apakah Anda yakin ingin menyimpan Order List ini sebagai draft?';
    var confirmText = actionType === 'submit' ? 'Ya, Submit to HO!' : 'Ya, Simpan Draft!';
    var confirmColor = actionType === 'submit' ? '#28a745' : '#6c757d';

    // Show confirmation dialog
    Swal.fire({
        title: title,
        text: text,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: confirmColor,
        cancelButtonColor: '#d33',
        confirmButtonText: confirmText,
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Convert formatted QTY values back to plain numbers before submit
            var qtyInputs = this.querySelectorAll('.qty-input');
            qtyInputs.forEach(function(input) {
                if (input.value) {
                    input.value = unformatNumber(input.value);
                }
            });

            // Add action_type to form before submit
            var actionTypeInput = document.createElement('input');
            actionTypeInput.type = 'hidden';
            actionTypeInput.name = 'action_type';
            actionTypeInput.value = actionType;
            this.appendChild(actionTypeInput);

            // console.log('Order List submitting with action:', actionType);

            // Submit the form
            this.submit();
        }
    });
});

</script>
@endpush
