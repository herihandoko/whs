@extends('layouts.admin')

@section('title', 'Edit Purchase Order')

@section('content')
<style>
    /* Standard styling for better UX */
    .form-section {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 0.375rem;
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .form-section-header {
        display: flex;
        align-items: center;
        margin-bottom: 0.75rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e9ecef;
    }

    .form-section-header h5 {
        margin: 0;
        color: #495057;
        font-weight: 600;
        font-size: 1rem;
    }

    .form-section-header .icon {
        background: #6c757d;
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 0.5rem;
        font-size: 0.75rem;
    }

    .form-group-enhanced {
        margin-bottom: 0.75rem;
    }

    .form-label-enhanced {
        font-weight: 500;
        color: #495057;
        margin-bottom: 0.25rem;
        display: flex;
        align-items: center;
        font-size: 0.875rem;
    }

    .form-label-enhanced .required {
        color: #dc3545;
        margin-left: 0.25rem;
    }

    .form-control-enhanced {
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        transition: border-color 0.15s ease-in-out;
        font-size: 0.875rem;
    }

    .form-control-enhanced:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* Revision readonly styling */
    .form-control[readonly], .form-control[disabled] {
        background-color: #f8f9fa;
        color: #6c757d;
        cursor: not-allowed;
    }

    .revision-readonly {
        background-color: #fff3cd !important;
        border-color: #ffeaa7 !important;
        color: #856404 !important;
    }

    .info-badge {
        background: #e9ecef;
        color: #6c757d;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 500;
    }

    #itemsTable {
        font-size: 0.75rem;
        background: white;
        border: 1px solid #dee2e6;
    }

    #itemsTable th {
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        font-weight: 600;
        color: #495057;
        padding: 0.5rem;
        font-size: 0.75rem;
    }

    #itemsTable td {
        vertical-align: middle;
        padding: 0.5rem;
        font-size: 0.75rem;
    }

    #itemsTable .form-control,
    #itemsTable .form-select {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }

    /* Ensure consistent font size for all table elements */
    #itemsTable .select2-container--bootstrap-5 .select2-selection__rendered {
        font-size: 0.75rem !important;
        line-height: 1.2;
    }

    #itemsTable .select2-container--bootstrap-5 .select2-selection--single {
        padding: 0.25rem 0.5rem;
        min-height: 32px;
    }

    #itemsTable .select2-container--bootstrap-5 .select2-results__option {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }

    /* Override Select2 font size for consistency */
    #itemsTable .select2-container {
        font-size: 0.75rem;
    }

    #itemsTable .select2-container .select2-selection--single .select2-selection__rendered {
        font-size: 0.75rem !important;
    }

    #itemsTable .select2-container .select2-results__option {
        font-size: 0.75rem !important;
    }

    .financial-summary-section {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        padding: 1rem;
    }

    .financial-summary-table td {
        padding: 0.25rem 0;
        border-bottom: 1px solid #f8f9fa;
        font-size: 0.875rem;
    }

    .financial-summary-table tr:last-child td {
        border-bottom: none;
        font-size: 1rem;
    }

    .btn-enhanced {
        border-radius: 0.25rem;
        font-weight: 500;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }

    .search-controls {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 0.25rem;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .order-list-checkboxes {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 0.25rem;
        max-height: 200px;
        overflow-y: auto;
    }

    .order-list-item {
        padding: 0.5rem;
        border-bottom: 1px solid #f8f9fa;
        transition: background-color 0.2s ease;
    }

    .order-list-item:hover {
        background-color: #f8f9fa;
    }

    .order-list-item:last-child {
        border-bottom: none;
    }

    .form-check-input:checked {
        background-color: #007bff;
        border-color: #007bff;
    }

    .badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }

    .table-responsive {
        margin-bottom: 0;
        border-radius: 0.25rem;
        overflow: hidden;
    }

    /* Compact form styling */
    .card-body {
        padding: 1rem;
    }

    .row {
        margin-left: -0.5rem;
        margin-right: -0.5rem;
    }

    .col-md-3, .col-md-4, .col-md-6, .col-md-12 {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }

    /* Smaller textarea */
    textarea.form-control {
        font-size: 0.875rem;
    }

    /* Compact table */
    .table-sm td, .table-sm th {
        padding: 0.25rem 0.5rem;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">
                        <i data-feather="edit-3" class="me-2"></i>
                        Edit Purchase Order
                    </h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('purchase-order.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('purchase-order.update', $purchaseOrder->id) }}" id="poForm">
                    @csrf
                    @method('PUT')

                    <!-- Type PO Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="tag"></i>
                            </div>
                            <h5>Type PO</h5>
                        </div>

                        <div class="card" style="opacity: 1; transform: translateY(0px); transition: 0.6s;">
                            <div class="card-body">
                                @php
                                    $hasNonInventoryItems = $purchaseOrder->details()->where('is_non_inventory', true)->exists();
                                @endphp
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="po_type" id="po-type-inventory" value="inventory" {{ !$hasNonInventoryItems ? 'checked' : '' }} {{ $purchaseOrder->isRevision() ? 'disabled' : '' }}>
                                            <label class="form-check-label" for="po-type-inventory">
                                                <strong>Inventory</strong>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="po_type" id="po-type-non-inventory" value="non-inventory" {{ $hasNonInventoryItems ? 'checked' : '' }} {{ $purchaseOrder->isRevision() ? 'disabled' : '' }}>
                                            <label class="form-check-label" for="po-type-non-inventory">
                                                <strong>Non Inventory</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <small class="form-text text-muted d-block mt-2">
                                    Pilih "Inventory" untuk items dari master sparepart, atau "Non Inventory" untuk input manual (tidak dari master sparepart). 
                                    Untuk "Inventory" akan muncul list OL yang type-nya Inventory, untuk "Non Inventory" akan muncul OL yang type-nya Non Inventory.
                                    @if($purchaseOrder->isRevision())
                                    <br><strong class="text-warning">Disabled untuk revisi</strong>
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Order List Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="list"></i>
                            </div>
                            <h5>Order List</h5>
                        </div>

                        <!-- Search and Filter Controls -->
                        <div class="search-controls">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i data-feather="search"></i>
                                        </span>
                                        <input type="text" class="form-control" id="order-list-search"
                                               placeholder="Cari Order List (nomor, unit, kategori)...">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control" id="order-list-category-filter">
                                        <option value="">Semua Kategori</option>
                                        <option value="normal">Normal</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-outline-secondary" id="clear-search">
                                        <i data-feather="refresh-cw"></i> Clear
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="order-list-checkboxes p-1" id="order-list-checkboxes">
                            <!-- Debug: Order Lists count = {{ $orderLists->count() }} -->
                            <!-- Debug: Purchase Order ID = {{ $purchaseOrder->id }} -->
                            <!-- Debug: Purchase Order OLs count = {{ $purchaseOrder->orderLists->count() }} -->
                            @if($orderLists->count() > 0)
                                @foreach($orderLists as $ol)
                                    <!-- Debug: OL {{ $ol->id }} - {{ $ol->nomor_ol }} (Status: {{ $ol->status }}) -->
                                    @php
                                        $categoryClass = $ol->category === 'urgent' ? 'bg-danger' : 'bg-info';
                                        $categoryText = $ol->category === 'urgent' ? 'Urgent' : 'Normal';
                                        $isSelected = in_array($ol->id, $purchaseOrder->orderLists->pluck('id')->toArray());
                                        $orderListType = $ol->getOrderListType();
                                    @endphp
                                    <div class="form-check mb-1 order-list-item"
                                         style="padding-left: 15px;"
                                         data-nomor="{{ $ol->nomor_ol }}"
                                         data-unit="{{ $ol->unit_name }}"
                                         data-category="{{ $ol->category }}"
                                         data-type="{{ $orderListType['type'] }}">
                                        <!-- Debug: Checkbox for OL {{ $ol->id }} - isSelected: {{ $isSelected ? 'true' : 'false' }} -->
                                        <input type="checkbox" class="form-check-input order-list-checkbox"
                                               id="order-list-{{ $ol->id }}" value="{{ $ol->id }}"
                                               {{ $isSelected ? 'checked' : '' }}
                                               onchange="handleOrderListSelection({{ $ol->id }}, this.checked)"
                                               style="display: inline-block !important; visibility: visible !important;">
                                        <label class="form-check-label" for="order-list-{{ $ol->id }}" style="display: inline-block !important; visibility: visible !important;">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <strong>{{ $ol->nomor_ol }}</strong> - {{ $ol->unit_name }}
                                                    <br>
                                                    <small class="text-muted">
                                                        <span class="badge {{ $categoryClass }}">{{ $categoryText }}</span>
                                                        • {{ $ol->tanggal_ol->format('d/m/Y') }} • {{ $ol->details->count() }} items
                                                    </small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-muted text-center py-2">
                                    <i data-feather="info" class="me-1"></i>
                                    Tidak ada Order List yang aktif (Draft) yang tersedia
                                    <br>
                                    <small>Semua Order List sudah diproses atau dalam status lain</small>
                                </div>
                            @endif
                        </div>

                        <div class="mt-2">
                            <button type="button" class="btn btn-info btn-enhanced btn-sm" onclick="clearAllOrderListItems()">
                                <i data-feather="refresh-cw"></i> Clear Items dari OL
                            </button>
                            <small class="form-text text-muted d-block mt-1">
                                <i data-feather="help-circle" class="me-1"></i>
                                Klik untuk menghapus items yang berasal dari Order List
                            </small>
                        </div>

                        <!-- Hidden inputs for form submission -->
                        <div id="order-list-hidden-inputs">
                            @foreach($purchaseOrder->orderLists as $ol)
                                <input type="hidden" name="order_list_ids[]" value="{{ $ol->id }}">
                            @endforeach
                        </div>
                    </div>

                    <!-- Items Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="package"></i>
                            </div>
                            <h5>Detail Items</h5>
                        </div>

                        @if($purchaseOrder->isRevision())
                        <!-- Revision Information -->
                        <div class="alert alert-warning mb-3">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Revisi Purchase Order</h6>
                            <p class="mb-1">Ini adalah revisi ke-{{ $purchaseOrder->revisi_no }} dari PO {{ $purchaseOrder->originalPO ? $purchaseOrder->originalPO->nomor_po : 'Tidak diketahui' }}</p>
                            <p class="mb-1"><strong>Alasan Revisi:</strong> {{ $purchaseOrder->revision_reason }}</p>
                            <p class="mb-0"><strong>Catatan:</strong> Hanya field "Qty Ordered" dan "Unit Price" yang dapat diedit. Field lainnya readonly.</p>
                        </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm" id="itemsTable">
                                <thead>
                                    <tr>
                                        <th width="3%">No</th>
                                        <th width="14%">Sparepart</th>
                                        <th width="7%">Merek</th>
                                        <th width="6%">Satuan</th>
                                        <th width="6%">Qty Req</th>
                                        <th width="6%">Qty Ord</th>
                                        <th width="8%">Unit Price</th>
                                        <th width="6%">PPN %</th>
                                        <th width="6%">PPH %</th>
                                        <th width="8%">Total Price</th>
                                        <th width="6%">Keterangan</th>
                                        <th width="8%">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="itemsBody">
                                    <!-- Baris item akan di-render oleh JS -->
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-2">
                            <button type="button" class="btn btn-success btn-enhanced btn-sm" onclick="addItemRow()">
                                <i data-feather="plus"></i> Tambah Item
                            </button>
                        </div>
                    </div>

                    <!-- Basic Information Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="info"></i>
                            </div>
                            <h5>Informasi Dasar PO</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group-enhanced">
                                    <label for="nomor_po" class="form-label-enhanced">
                                        <i data-feather="hash" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Nomor PO
                                        <span class="required">*</span>
                                    </label>
                                    <input type="text" class="form-control form-control-enhanced @error('nomor_po') is-invalid @enderror"
                                           id="nomor_po" name="nomor_po" value="{{ old('nomor_po', $purchaseOrder->nomor_po) }}"
                                           placeholder="Masukkan nomor PO" required>
                                    @error('nomor_po')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-enhanced">
                                    <label for="supplier_id" class="form-label-enhanced">
                                        <i data-feather="truck" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Supplier
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control form-control-enhanced select2 @error('supplier_id') is-invalid @enderror"
                                            id="supplier_id" name="supplier_id" required>
                                        <option value="">Pilih Supplier</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}"
                                                    {{ old('supplier_id', $purchaseOrder->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                                {{ $supplier->nama_supplier }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-enhanced">
                                    <label for="jenis_barang_id" class="form-label-enhanced">
                                        <i data-feather="package" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Jenis Barang
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control form-control-enhanced @error('jenis_barang_id') is-invalid @enderror" id="jenis_barang_id" name="jenis_barang_id" required>
                                        <option value="">Pilih Jenis Barang</option>
                                        @foreach($jenisBarang as $jenis)
                                            <option value="{{ $jenis->id }}"
                                                    {{ old('jenis_barang_id', $purchaseOrder->jenis_barang_id) == $jenis->id ? 'selected' : '' }}>
                                                {{ $jenis->nama_jenis }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('jenis_barang_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group-enhanced">
                                    <label for="tanggal_po" class="form-label-enhanced">
                                        <i data-feather="calendar" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Tanggal PO
                                        <span class="required">*</span>
                                    </label>
                                    <input type="date" class="form-control form-control-enhanced @error('tanggal_po') is-invalid @enderror"
                                           id="tanggal_po" name="tanggal_po"
                                           value="{{ old('tanggal_po', $purchaseOrder->tanggal_po ? $purchaseOrder->tanggal_po->format('Y-m-d') : '') }}" required>
                                    @error('tanggal_po')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-enhanced">
                                    <label for="tanggal_dibutuhkan" class="form-label-enhanced">
                                        <i data-feather="clock" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Tanggal Dibutuhkan
                                        <span class="required">*</span>
                                    </label>
                                    <input type="date" class="form-control form-control-enhanced @error('tanggal_dibutuhkan') is-invalid @enderror"
                                           id="tanggal_dibutuhkan" name="tanggal_dibutuhkan"
                                           value="{{ old('tanggal_dibutuhkan', $purchaseOrder->tanggal_dibutuhkan ? $purchaseOrder->tanggal_dibutuhkan->format('Y-m-d') : '') }}" required>
                                    @error('tanggal_dibutuhkan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-enhanced">
                                    <label for="priority" class="form-label-enhanced">
                                        <i data-feather="alert-triangle" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Priority
                                        <span class="required">*</span>
                                    </label>
                                    <select class="form-control form-control-enhanced @error('priority') is-invalid @enderror"
                                            id="priority" name="priority" required>
                                        <option value="">Pilih Priority</option>
                                        @foreach($priorities as $key => $label)
                                            <option value="{{ $key }}"
                                                    {{ old('priority', $purchaseOrder->priority) == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('priority')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group-enhanced">
                                    <label for="attendance" class="form-label-enhanced">
                                        <i data-feather="users" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Attendance
                                    </label>
                                    <input type="text" class="form-control form-control-enhanced @error('attendance') is-invalid @enderror"
                                           id="attendance" name="attendance" value="{{ old('attendance', $purchaseOrder->attendance) }}"
                                           placeholder="Informasi attendance terkait PO">
                                    @error('attendance')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-enhanced">
                                    <label for="delivery_location_id" class="form-label-enhanced">
                                        <i data-feather="map-pin" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Lokasi Pengiriman
                                    </label>
                                    <select class="form-control form-control-enhanced @error('delivery_location_id') is-invalid @enderror"
                                            id="delivery_location_id" name="delivery_location_id">
                                        <option value="">Pilih Lokasi Pengiriman (Opsional)</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location->id }}"
                                                    {{ old('delivery_location_id', $purchaseOrder->delivery_location_id) == $location->id ? 'selected' : '' }}
                                                    data-user-location="{{ auth()->user()->id_lokasi == $location->id ? 'true' : 'false' }}">
                                                {{ $location->lokasi_nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('delivery_location_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i> Jika tidak diisi, barang akan dikirim ke lokasi PO
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Information Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="dollar-sign"></i>
                            </div>
                            <h5>Informasi Keuangan</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="remarks" class="form-label-enhanced">
                                        <i data-feather="message-square" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Remarks
                                    </label>
                                    <textarea class="form-control form-control-enhanced @error('remarks') is-invalid @enderror"
                                              id="remarks" name="remarks" rows="2"
                                              placeholder="Catatan tambahan untuk PO">{{ old('remarks', $purchaseOrder->remarks) }}</textarea>
                                    @error('remarks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="payment_remarks" class="form-label-enhanced">
                                        <i data-feather="credit-card" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Payment Remarks
                                    </label>
                                    <textarea class="form-control form-control-enhanced @error('payment_remarks') is-invalid @enderror"
                                              id="payment_remarks" name="payment_remarks" rows="2"
                                              placeholder="Catatan pembayaran">{{ old('payment_remarks', $purchaseOrder->payment_remarks) }}</textarea>
                                    @error('payment_remarks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>



                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group-enhanced">
                                    <label for="ppn_percentage" class="form-label-enhanced">
                                        <i data-feather="percent" class="me-1" style="width: 14px; height: 14px;"></i>
                                        PPN(%)
                                    </label>
                                    <input type="number"
                                           class="form-control form-control-enhanced @error('ppn_percentage') is-invalid @enderror"
                                           id="ppn_percentage"
                                           name="ppn_percentage"
                                           min="0"
                                           max="100"
                                           step="0.01"
                                           value="{{ old('ppn_percentage', $purchaseOrder->ppn_percentage ?? 0) }}"
                                           required
                                           onchange="calculateTotal()"
                                           oninput="calculateTotal()">
                                    @error('ppn_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group-enhanced">
                                    <label for="pph23_percentage" class="form-label-enhanced">
                                        <i data-feather="percent" class="me-1" style="width: 14px; height: 14px;"></i>
                                        PPH (%)
                                    </label>
                                    <input type="number" class="form-control form-control-enhanced @error('pph23_percentage') is-invalid @enderror"
                                           id="pph23_percentage" name="pph23_percentage"
                                           value="{{ old('pph23_percentage', $purchaseOrder->pph23_percentage ?? 0) }}" placeholder="0"
                                           min="0" max="100" step="0.01"
                                           onchange="calculateTotal()">
                                    @error('pph23_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group-enhanced">
                                    <label for="discount_percentage" class="form-label-enhanced">
                                        <i data-feather="tag" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Discount (%)
                                    </label>
                                    <input type="text" class="form-control form-control-enhanced @error('discount_percentage') is-invalid @enderror"
                                           id="discount_percentage" name="discount_percentage"
                                           value="{{ old('discount_percentage', $purchaseOrder->discount_percentage) }}" placeholder="0"
                                           oninput="formatNumberInput(this)">
                                    @error('discount_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group-enhanced">
                                    <label for="discount_amount" class="form-label-enhanced">
                                        <i data-feather="minus" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Discount Amount
                                    </label>
                                    <input type="text" class="form-control form-control-enhanced @error('discount_amount') is-invalid @enderror"
                                           id="discount_amount" name="discount_amount"
                                           value="{{ old('discount_amount', $purchaseOrder->discount_amount) }}" placeholder="0"
                                           oninput="formatNumberInput(this)">
                                    @error('discount_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-enhanced">
                                    <label for="keterangan" class="form-label-enhanced">
                                        <i data-feather="file-text" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Terms and Conditions
                                    </label>
                                    <textarea class="form-control form-control-enhanced @error('keterangan') is-invalid @enderror"
                                              id="keterangan" name="keterangan" rows="2"
                                              placeholder="Keterangan tambahan untuk PO">{{ old('keterangan', $purchaseOrder->keterangan) }}</textarea>
                                    @error('keterangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Biaya Tambahan Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="plus-circle"></i>
                            </div>
                            <h5>Biaya Tambahan</h5>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm" id="biayaTambahanTable" style="font-size: 0.875rem;">
                                <thead>
                                    <tr>
                                        <th style="width: 5%; font-size: 0.75rem;">No</th>
                                        <th style="width: 35%; font-size: 0.75rem;">Jenis Biaya</th>
                                        <th style="width: 25%; font-size: 0.75rem;">Nominal</th>
                                        <th style="width: 25%; font-size: 0.75rem;">Keterangan</th>
                                        <th style="width: 10%; font-size: 0.75rem;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="biayaTambahanTableBody">
                                    <!-- Biaya tambahan rows will be added here -->
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-2">
                            <button type="button" class="btn btn-info btn-enhanced btn-sm" onclick="addBiayaTambahan()">
                                <i data-feather="plus"></i> Tambah Biaya
                            </button>
                        </div>
                    </div>

                    <!-- Financial Summary Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="dollar-sign"></i>
                            </div>
                            <h5>Ringkasan Keuangan</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6 offset-md-6">
                                <div class="financial-summary-section">
                                    <table class="table table-borderless financial-summary-table">
                                        <tr>
                                            <td><strong>Subtotal:</strong></td>
                                            <td class="text-end">
                                                <span id="subtotalDisplay">Rp 0</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Discount:</strong></td>
                                            <td class="text-end">
                                                <span id="discountDisplay">Rp 0</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Subtotal setelah Discount:</strong></td>
                                            <td class="text-end">
                                                <span id="subtotalAfterDiscountDisplay">Rp 0</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>PPN:</strong></td>
                                            <td class="text-end">
                                                <span id="ppnDisplay">Rp 0</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>PPH:</strong></td>
                                            <td class="text-end">
                                                <span id="pph23Display">Rp 0</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Biaya Tambahan:</strong></td>
                                            <td class="text-end">
                                                <span id="biayaTambahanDisplay">Rp 0</span>
                                            </td>
                                        </tr>
                                        <tr class="table-active">
                                            <td><strong>Total:</strong></td>
                                            <td class="text-end">
                                                <strong id="grandTotalDisplay">Rp 0</strong>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Section -->
                    <div class="text-left mt-1">
                        {{-- <button type="submit" class="btn btn-secondary me-2" name="action_type" value="update">
                            <i data-feather="save" class="me-2"></i> Simpan Perubahan
                        </button> --}}
                        <button type="submit" class="btn btn-success" name="action_type" value="submit">
                            <i data-feather="send" class="me-2"></i> Submit Purchase Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Item Template (Hidden) -->
<template id="itemTemplate">
    <tr class="item-row">
        <td class="item-no"></td>
        <td>
            <!-- Sparepart Dropdown (for non-OTHERS) -->
            <select class="form-control sparepart-select" name="details[{index}][sparepart_id]">
                <option value="">Pilih Sparepart</option>
            </select>
            <input type="hidden" name="details[{index}][nomor_part]" class="nomor-part">
            <input type="hidden" name="details[{index}][nama_part]" class="nama-part">
            <input type="hidden" name="details[{index}][nama_merek]" class="nama-merek">

            <!-- Manual Input Fields (for OTHERS) -->
            <div class="manual-input-fields" style="display: none;">
                <input type="text" class="form-control" name="details[{index}][nomor_part]" placeholder="Nomor Part">
                <input type="text" class="form-control mt-1" name="details[{index}][nama_part]" placeholder="Nama Part">
            </div>

            <!-- Non-Inventory Manual Input Fields -->
            <div class="non-inventory-input-fields" style="display: none;">
                <input type="text" class="form-control" name="details[{index}][manual_nomor_part]" placeholder="Nomor Part (optional, akan auto-generate jika kosong)">
                <input type="text" class="form-control mt-1" name="details[{index}][manual_nama_part]" placeholder="Nama Part">
            </div>
        </td>
        <td>
            <!-- Merek Dropdown (for non-OTHERS) -->
            <select class="form-control merek-select" name="details[{index}][merek_id]" required>
                <option value="">Pilih Merek *</option>
                @foreach($merek as $m)
                    <option value="{{ $m->id }}" data-kode="{{ $m->kode_merek }}" data-nama="{{ $m->nama_merek }}">
                        {{ $m->kode_merek }} - {{ $m->nama_merek }}
                    </option>
                @endforeach
            </select>

            <!-- Manual Merek Input (for OTHERS) -->
            <input type="text" class="form-control manual-merek-input" name="details[{index}][nama_merek]" placeholder="Nama Merek" style="display: none;">
        </td>
        <td>
            <select class="form-control satuan-select" name="details[{index}][satuan_id]" required>
                <option value="">Pilih Satuan</option>
                @foreach($satuan as $s)
                    <option value="{{ $s->id }}">{{ $s->kode_satuan }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="text" class="form-control qty-requested"
                   name="details[{index}][qty_requested]" min="1" required readonly
                   oninput="formatNumberInput(this)">
        </td>
        <td>
            <input type="text" class="form-control qty-ordered"
                   name="details[{index}][qty_ordered]" min="1" required
                   oninput="formatNumberInput(this)">
        </td>
        <td>
            <input type="text" class="form-control unit-price"
                   name="details[{index}][unit_price]" min="0" step="0.01" required
                   oninput="formatNumberInput(this)">
        </td>
        <td>
            <input type="number" class="form-control ppn-percentage"
                   name="details[{index}][ppn_percentage]" min="0" max="100" step="0.01"
                   placeholder="0.00" oninput="calculateItemTotal(this)">
        </td>
        <td>
            <input type="number" class="form-control pph23-percentage"
                   name="details[{index}][pph23_percentage]" min="0" max="100" step="0.01"
                   placeholder="0.00" oninput="calculateItemTotal(this)">
        </td>
        <td>
            <input type="text" class="form-control total-price" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[{index}][keterangan]">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this)">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>
</template>

<!-- Biaya Tambahan Template (Hidden) -->
<template id="biayaTambahanTemplate">
    <tr class="biaya-tambahan-row">
        <td class="biaya-no" style="font-size: 0.75rem;"></td>
        <td>
            <select class="form-control form-control-sm biaya-tambahan-select" name="biaya_tambahan[{index}][master_biaya_tambahan_id]" onchange="updateBiayaNama(this)" style="font-size: 0.75rem;">
                <option value="">Pilih Jenis Biaya</option>
                @foreach($biayaTambahan as $bt)
                    <option value="{{ $bt->id }}" data-nama="{{ $bt->nama_biaya }}">{{ $bt->nama_biaya }}</option>
                @endforeach
            </select>
            <input type="hidden" name="biaya_tambahan[{index}][nama_biaya]" class="nama-biaya">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm nominal-biaya"
                   name="biaya_tambahan[{index}][nominal]"
                   placeholder="0"
                   oninput="formatNumberInput(this)"
                   style="font-size: 0.75rem;">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="biaya_tambahan[{index}][keterangan]" placeholder="Keterangan (opsional)" style="font-size: 0.75rem;">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeBiayaTambahan(this)" style="font-size: 0.75rem;">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    </tr>
</template>

@endsection

@push('css')
<link href="{{ asset("assets/offline/select2.min.css") }}" rel="stylesheet" />
<link href="{{ asset("assets/offline/select2-bootstrap-5-theme.min.css") }}" rel="stylesheet" />
<style>
/* Hide dropdown arrow for Select2 */
.select2-container--default .select2-selection--single .select2-selection__arrow {
    display: none;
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

/* Order List items styling */
.ol-item {
    background-color: #f8f9fa;
}

.ol-item td {
    border-color: #dee2e6;
}

/* Order List checkboxes styling */
.order-list-checkboxes {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6 !important;
}

.order-list-checkboxes .form-check {
    border-bottom: 1px solid #e9ecef;
    padding: 10px 0;
    margin-bottom: 0 !important;
}

.order-list-checkboxes .form-check:last-child {
    border-bottom: none;
}

.order-list-checkboxes .form-check-input {
    margin-top: 0.2rem;
}

.order-list-checkboxes .form-check-label {
    cursor: pointer;
    font-size: 0.9rem;
    line-height: 1.4;
}

.order-list-checkboxes .form-check-input:checked + .form-check-label {
    color: #007bff;
    font-weight: 500;
}

/* Search and Filter Styling */
.order-list-search-section {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 1rem;
    margin-bottom: 1rem;
}

.order-list-search-section .input-group-text {
    background-color: #e9ecef;
    border-color: #ced4da;
}

.order-list-search-section .form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.order-list-item {
    transition: all 0.2s ease-in-out;
}

.order-list-item:hover {
    background-color: #f8f9fa;
    border-radius: 0.375rem;
}

.order-list-item[style*="display: none"] {
    display: none !important;
}

/* No results styling */
#no-search-results {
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
.financial-summary-table {
    margin-bottom: 0;
}
.financial-summary-table tr {
    border-bottom: 1px solid #dee2e6;
}
.financial-summary-table tr:last-child {
    border-bottom: none;
}
.financial-summary-table tr.table-active {
    background-color: #e3f2fd;
    font-weight: bold;
}
.financial-summary-table td {
    padding: 0.5rem 0;
    vertical-align: middle;
}
.financial-summary-table td:first-child {
    font-weight: 500;
}
.financial-summary-table td:last-child {
    font-family: 'Courier New', monospace;
    font-weight: 600;
}
</style>
@endpush

@push('js')
<script src="{{ asset("assets/offline/select2.min.js") }}"></script>
<script>
@php
    $details = $purchaseOrder->details->map(function($d) {
        return [
            'id' => $d->id,
            'sparepart_id' => $d->sparepart_id,
            'nomor_part' => $d->nomor_part,
            'nama_part' => $d->nama_part,
            'merek_id' => $d->merek_id ?? null,
            'nama_merek' => $d->nama_merek,
            'satuan_id' => $d->satuan_id ?? null,
            'nama_satuan' => $d->nama_satuan ?? null,
            'qty_requested' => (int)$d->qty_requested,
            'qty_ordered' => (int)$d->qty_ordered,
            'unit_price' => (float)$d->unit_price,
            'ppn_percentage' => (float)($d->ppn_percentage ?? 0),
            'pph23_percentage' => (float)($d->pph23_percentage ?? 0),
            'ppn_amount' => (float)($d->ppn_amount ?? 0),
            'pph23_amount' => (float)($d->pph23_amount ?? 0),
            'keterangan' => $d->keterangan,
            'is_revision' => $d->is_revision,
        ];
    });
@endphp
var spareparts = @json($spareparts);
var satuan = @json($satuan);
var merek = @json($merek);
var existingDetails = @json($details);
// console.log('Raw details from controller:', @json($details));
// console.log('First detail raw:', @json($details[0] ?? null));
// console.log('PPN field check:', @json($details[0]['ppn_percentage'] ?? 'NOT_FOUND'));
// console.log('PPH field check:', @json($details[0]['pph23_percentage'] ?? 'NOT_FOUND'));
var isRevisionPO = @json($purchaseOrder->isRevision());

let itemCounter = 0;
let itemIndex = existingDetails.length;

function renderItems() {
    const tbody = document.getElementById('itemsBody');
    tbody.innerHTML = '';
    // console.log('Existing details:', existingDetails);
    existingDetails.forEach((detail, idx) => {
        // console.log('Detail', idx, ':', detail);
        // console.log('PPN %:', detail.ppn_percentage, 'Type:', typeof detail.ppn_percentage);
        // console.log('PPH %:', detail.pph23_percentage, 'Type:', typeof detail.pph23_percentage);
        // console.log('All keys:', Object.keys(detail));
        addItemRow(detail, idx);
    });
}

function addItemRow(detail = null, idx = null) {
    itemCounter++;
    if (idx === null) idx = itemCounter - 1;
    detail = detail || {
        sparepart_id: '',
        nomor_part: '',
        nama_part: '',
        merek_id: '',
        nama_merek: '',
        satuan_id: '',
        nama_satuan: '',
        qty_requested: 1,
        qty_ordered: 1,
        unit_price: 0,
        ppn_percentage: 0,
        pph23_percentage: 0,
        keterangan: '',
        is_revision: false
    };
    const tr = document.createElement('tr');
    tr.className = 'item-row';
    tr.innerHTML = `
        <td class="item-no">${itemCounter}</td>
        <td>
            <!-- Sparepart Dropdown (for non-OTHERS) -->
            <select class="form-control sparepart-select" name="details[${idx}][sparepart_id]" ${(isRevisionPO || detail.is_revision) ? 'readonly' : ''}>
                <option value="">Pilih Sparepart</option>
                ${spareparts.map(sp => `<option value="${sp.id}" ${detail.sparepart_id == sp.id ? 'selected' : ''}>${sp.nomor_part} - ${sp.nama_part}</option>`).join('')}
            </select>
            <input type="hidden" name="details[${idx}][nomor_part]" class="nomor-part" value="${detail.nomor_part || ''}">
            <input type="hidden" name="details[${idx}][nama_part]" class="nama-part" value="${detail.nama_part || ''}">
            <input type="hidden" name="details[${idx}][nama_merek]" class="nama-merek" value="${detail.nama_merek || ''}">

            <!-- Manual Input Fields (for OTHERS) -->
            <div class="manual-input-fields" style="display: none;">
                <input type="text" class="form-control" name="details[${idx}][nomor_part]" placeholder="Nomor Part" value="${detail.nomor_part || ''}" ${(isRevisionPO || detail.is_revision) ? 'readonly' : ''}>
                <input type="text" class="form-control mt-1" name="details[${idx}][nama_part]" placeholder="Nama Part" value="${detail.nama_part || ''}" ${(isRevisionPO || detail.is_revision) ? 'readonly' : ''}>
            </div>

            <!-- Non-Inventory Manual Input Fields -->
            <div class="non-inventory-input-fields" style="display: none;">
                <input type="text" class="form-control" name="details[${idx}][manual_nomor_part]" placeholder="Nomor Part" value="${detail.nomor_part || ''}" ${(isRevisionPO || detail.is_revision) ? 'readonly' : ''}>
                <input type="text" class="form-control mt-1" name="details[${idx}][manual_nama_part]" placeholder="Nama Part" value="${detail.nama_part || ''}" ${(isRevisionPO || detail.is_revision) ? 'readonly' : ''}>
            </div>
        </td>
        <td>
            <!-- Merek Dropdown (for non-OTHERS) -->
            <select class="form-control merek-select" name="details[${idx}][merek_id]" ${(isRevisionPO || detail.is_revision) ? 'readonly' : ''}>
                <option value="">Pilih Merek</option>
                ${merek.map(m => `<option value="${m.id}" data-kode="${m.kode_merek}" data-nama="${m.nama_merek}" ${(detail.merek_id == m.id || (detail.merek_id == null && detail.nama_merek && detail.nama_merek.toUpperCase() == m.nama_merek.toUpperCase())) ? 'selected' : ''}>${m.kode_merek} - ${m.nama_merek}</option>`).join('')}
            </select>

            <!-- Manual Merek Input (for OTHERS) -->
            <input type="text" class="form-control manual-merek-input" name="details[${idx}][nama_merek]" placeholder="Nama Merek" value="${detail.nama_merek || ''}" style="display: none;" ${(isRevisionPO || detail.is_revision) ? 'readonly' : ''}>
        </td>
        <td>
            <select class="form-control satuan-select" name="details[${idx}][satuan_id]" required ${(isRevisionPO || detail.is_revision) ? 'readonly' : ''}>
                <option value="">Pilih Satuan</option>
                ${satuan.map(s => `<option value="${s.id}" ${(detail.satuan_id == s.id || (detail.satuan_id == null && detail.nama_satuan && detail.nama_satuan.toUpperCase() == s.nama_satuan.toUpperCase())) ? 'selected' : ''}>${s.kode_satuan}</option>`).join('')}
            </select>
        </td>
        <td>
            <input type="text" class="form-control qty-requested" name="details[${idx}][qty_requested]" value="${formatNumber(detail.qty_requested)}" min="1" required oninput="formatNumberInput(this)" ${(isRevisionPO || detail.is_revision) ? 'readonly' : ''}>
        </td>
        <td>
            <input type="text" class="form-control qty-ordered" name="details[${idx}][qty_ordered]" value="${formatNumber(detail.qty_ordered)}" min="1" required oninput="formatNumberInput(this)">
        </td>
        <td>
            <input type="text" class="form-control unit-price" name="details[${idx}][unit_price]" value="${formatNumber(detail.unit_price)}" min="0" step="0.01" required oninput="formatNumberInput(this)">
        </td>
        <td>
            <input type="number" class="form-control ppn-percentage" name="details[${idx}][ppn_percentage]" value="${detail.ppn_percentage || 0}" min="0" max="100" step="0.01" placeholder="0.00" oninput="calculateItemTotal(this)">
        </td>
        <td>
            <input type="number" class="form-control pph23-percentage" name="details[${idx}][pph23_percentage]" value="${detail.pph23_percentage || 0}" min="0" max="100" step="0.01" placeholder="0.00" oninput="calculateItemTotal(this)">
        </td>
        <td>
            <input type="text" class="form-control total-price" value="${((detail.qty_ordered * detail.unit_price) + ((detail.qty_ordered * detail.unit_price) * (detail.ppn_percentage || 0) / 100) + ((detail.qty_ordered * detail.unit_price) * (detail.pph23_percentage || 0) / 100)).toLocaleString('id-ID')}" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${idx}][keterangan]" value="${detail.keterangan || ''}" ${(isRevisionPO || detail.is_revision) ? 'readonly' : ''}>
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItemRow(this)"><i class="fas fa-trash"></i></button>
        </td>
    `;
    document.getElementById('itemsBody').appendChild(tr);

    // Check if non-inventory mode is active and apply it to the new row
    const isGlobalNonInventory = document.getElementById('po-type-non-inventory')?.checked || false;

    if (isGlobalNonInventory) {
        // Apply non-inventory mode to the new row
        const sparepartSelect = tr.querySelector('.sparepart-select');
        const merekSelect = tr.querySelector('.merek-select');
        const manualInputFields = tr.querySelector('.manual-input-fields');
        const manualMerekInput = tr.querySelector('.manual-merek-input');
        const nonInventoryInputFields = tr.querySelector('.non-inventory-input-fields');
        const nonInventoryMerekInput = tr.querySelector('.non-inventory-merek-input');



        // Hide sparepart dropdown, show non-inventory manual inputs
        if (sparepartSelect) {
            sparepartSelect.style.display = 'none';
            sparepartSelect.disabled = true;
            sparepartSelect.required = false;
            // Add hidden input to preserve value when disabled
            if (sparepartSelect.value) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = sparepartSelect.name;
                hiddenInput.value = sparepartSelect.value;
                sparepartSelect.parentNode.appendChild(hiddenInput);
            }
            // Add hidden input to preserve value when disabled
            if (sparepartSelect.value) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = sparepartSelect.name;
                hiddenInput.value = sparepartSelect.value;
                sparepartSelect.parentNode.appendChild(hiddenInput);
            }
        }

        // Keep merek dropdown visible
        if (merekSelect) {
            merekSelect.style.display = 'block';
            merekSelect.disabled = false;
            merekSelect.required = true;
        }

        // Hide manual inputs for OTHERS, show non-inventory inputs
        if (manualInputFields) manualInputFields.style.display = 'none';
        if (manualMerekInput) manualMerekInput.style.display = 'none';
        if (nonInventoryInputFields) nonInventoryInputFields.style.display = 'block';
        if (nonInventoryMerekInput) nonInventoryMerekInput.style.display = 'none';

        // Enable non-inventory inputs
        if (nonInventoryInputFields) {
            nonInventoryInputFields.querySelectorAll('input').forEach(input => {
                input.disabled = false;
                // manual_nomor_part is optional - will be auto-generated if empty
                if (input.name.includes('manual_nomor_part')) {
                    input.required = false;
                } else {
                    input.required = true;
                }
            });
        }
        if (nonInventoryMerekInput) {
            nonInventoryMerekInput.disabled = true;
            nonInventoryMerekInput.required = false;
            // Add hidden input to preserve value when disabled
            if (nonInventoryMerekInput.value) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = nonInventoryMerekInput.name;
                hiddenInput.value = nonInventoryMerekInput.value;
                nonInventoryMerekInput.parentNode.appendChild(hiddenInput);
            }
        }
    }

    // Inisialisasi Select2 untuk baris baru
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $(tr).find('.sparepart-select').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Pilih Sparepart (ketik untuk mencari...)',
            allowClear: true
        });
        $(tr).find('.merek-select').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Pilih Merek (ketik untuk mencari...)',
            allowClear: true,
            language: {
                noResults: function() {
                    return "Tidak ada merek yang ditemukan";
                },
                searching: function() {
                    return "Mencari...";
                }
            },
            templateResult: function(data) {
                if (data.loading) return data.text;
                if (!data.id) return data.text;

                // Get data from option element
                var optionElement = $(data.element);
                if (optionElement.length && typeof $ !== 'undefined') {
                    var kode = optionElement.attr('data-kode') || '';
                    var nama = optionElement.attr('data-nama') || '';
                    return $(`
                        <div>
                            <strong>${kode}</strong><br>
                            <small>${nama}</small>
                        </div>
                    `);
                }
                return data.text;
            },
            templateSelection: function(data) {
                if (!data.id) return data.text;

                // Get data from option element
                var optionElement = $(data.element);
                if (optionElement.length) {
                    var kode = optionElement.attr('data-kode') || '';
                    var nama = optionElement.attr('data-nama') || '';
                    return kode + ' - ' + nama;
                }
                return data.text;
            }
        });
        $(tr).find('.satuan-select').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Pilih Satuan',
            allowClear: true
        });
    }

    // Apply revision readonly styling
    if (isRevisionPO || detail.is_revision) {
        tr.querySelectorAll('input[readonly], select[disabled]').forEach(element => {
            element.classList.add('revision-readonly');
        });
    }

    // Apply global non-inventory setting to the new row
    if (isGlobalNonInventory) {
        // Apply non-inventory mode to the new row directly
        const sparepartSelect = tr.querySelector('.sparepart-select');
        const merekSelect = tr.querySelector('.merek-select');
        const manualInputFields = tr.querySelector('.manual-input-fields');
        const manualMerekInput = tr.querySelector('.manual-merek-input');
        const nonInventoryInputFields = tr.querySelector('.non-inventory-input-fields');
        const nonInventoryMerekInput = tr.querySelector('.non-inventory-merek-input');

        // Hide sparepart dropdown, show non-inventory manual inputs
        if (sparepartSelect) {
            sparepartSelect.style.display = 'none';
            if ($(sparepartSelect).hasClass('select2-hidden-accessible')) {
                $(sparepartSelect).select2('destroy');
            }
            sparepartSelect.disabled = true;
            sparepartSelect.required = false;
            // Add hidden input to preserve value when disabled
            if (sparepartSelect.value) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = sparepartSelect.name;
                hiddenInput.value = sparepartSelect.value;
                sparepartSelect.parentNode.appendChild(hiddenInput);
            }
            $(sparepartSelect).val('').trigger('change');
        }

        // Keep merek dropdown visible
        if (merekSelect) {
            merekSelect.style.display = 'block';
            merekSelect.disabled = false;
            merekSelect.required = true;
        }

        // Hide manual inputs for OTHERS, show non-inventory inputs
        if (manualInputFields) manualInputFields.style.display = 'none';
        if (manualMerekInput) manualMerekInput.style.display = 'none';
        if (nonInventoryInputFields) nonInventoryInputFields.style.display = 'block';
        if (nonInventoryMerekInput) nonInventoryMerekInput.style.display = 'none';

        // Enable non-inventory inputs
        if (nonInventoryInputFields) {
            nonInventoryInputFields.querySelectorAll('input').forEach(input => {
                input.disabled = false;
                // manual_nomor_part is optional - will be auto-generated if empty
                if (input.name.includes('manual_nomor_part')) {
                    input.required = false;
                } else {
                    input.required = true;
                }
            });
        }
        if (nonInventoryMerekInput) {
            nonInventoryMerekInput.disabled = true;
            nonInventoryMerekInput.required = false;
            // Add hidden input to preserve value when disabled
            if (nonInventoryMerekInput.value) {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = nonInventoryMerekInput.name;
                hiddenInput.value = nonInventoryMerekInput.value;
                nonInventoryMerekInput.parentNode.appendChild(hiddenInput);
            }
        }
    }
}

function removeItemRow(btn) {
    btn.closest('tr').remove();
    // Optionally, re-number item-no
}

document.addEventListener('DOMContentLoaded', function() {
    renderItems();

    // Initialize conditional display based on current jenis barang selection
    const jenisBarangSelect = document.getElementById('jenis_barang_id');
    if (jenisBarangSelect && jenisBarangSelect.value) {
        handleJenisBarangChange();
    } else {
        // If no jenis barang selected yet, hide all manual inputs by default
        const itemRows = document.querySelectorAll('.item-row');
        itemRows.forEach(row => {
            const manualInputFields = row.querySelector('.manual-input-fields');
            const manualMerekInput = row.querySelector('.manual-merek-input');

            if (manualInputFields) manualInputFields.style.display = 'none';
            if (manualMerekInput) manualMerekInput.style.display = 'none';
        });
    }
});

// Add item to table
function addItem() {
    const template = document.getElementById('itemTemplate');
    const tbody = document.getElementById('itemsBody');
    const clone = template.content.cloneNode(true);

    // Replace {index} placeholder
    const inputs = clone.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.name = input.name.replace('{index}', itemIndex);
    });

    tbody.appendChild(clone);
    itemIndex++;
    updateItemNumbers();
    attachEventListeners();

    // Check if non-inventory mode is active
    const isGlobalNonInventory = document.getElementById('po-type-non-inventory').checked;

    if (isGlobalNonInventory) {
        // Apply non-inventory mode to the new row
        const lastRow = tbody.lastElementChild;
        if (lastRow) {
            const sparepartSelect = lastRow.querySelector('.sparepart-select');
            const merekSelect = lastRow.querySelector('.merek-select');
            const manualInputFields = lastRow.querySelector('.manual-input-fields');
            const manualMerekInput = lastRow.querySelector('.manual-merek-input');
            var nonInventoryInputFields = lastRow.querySelector('.non-inventory-input-fields');
            var nonInventoryMerekInput = lastRow.querySelector('.non-inventory-merek-input');

            // Hide sparepart dropdown, show non-inventory manual inputs
            if (sparepartSelect) {
                sparepartSelect.style.display = 'none';
                sparepartSelect.disabled = true;
                sparepartSelect.required = false;
            }

            // Keep merek dropdown visible
            if (merekSelect) {
                merekSelect.style.display = 'block';
                merekSelect.disabled = false;
                merekSelect.required = true;
            }

            // Hide manual inputs for OTHERS, show non-inventory inputs
            if (manualInputFields) manualInputFields.style.display = 'none';
            if (manualMerekInput) manualMerekInput.style.display = 'none';
            if (nonInventoryInputFields) nonInventoryInputFields.style.display = 'block';
            if (nonInventoryMerekInput) nonInventoryMerekInput.style.display = 'none';

            // Enable non-inventory inputs
            if (nonInventoryInputFields) {
                nonInventoryInputFields.querySelectorAll('input').forEach(input => {
                    input.disabled = false;
                    input.required = true;
                });
            }
            if (nonInventoryMerekInput) {
                nonInventoryMerekInput.disabled = true;
                nonInventoryMerekInput.required = false;
            }
        }
    } else {
        // Apply conditional display based on current jenis barang selection
        const jenisBarangSelect = document.getElementById('jenis_barang_id');
        if (jenisBarangSelect && jenisBarangSelect.value) {
            handleJenisBarangChange();
        } else {
            // If no jenis barang selected yet, hide manual inputs for the new row
            const lastRow = tbody.lastElementChild;
            if (lastRow) {
                const manualInputFields = lastRow.querySelector('.manual-input-fields');
                const manualMerekInput = lastRow.querySelector('.manual-merek-input');
                const nonInventoryInputFields = lastRow.querySelector('.non-inventory-input-fields');
                const nonInventoryMerekInput = lastRow.querySelector('.non-inventory-merek-input');

                if (manualInputFields) manualInputFields.style.display = 'none';
                if (manualMerekInput) manualMerekInput.style.display = 'none';
                if (nonInventoryInputFields) nonInventoryInputFields.style.display = 'none';
                if (nonInventoryMerekInput) nonInventoryMerekInput.style.display = 'none';
            }
        }
    }
}

// Remove item from table
function removeItem(button) {
    button.closest('tr').remove();
    updateItemNumbers();
    calculateTotal();
}

// Update item numbers
function updateItemNumbers() {
    const rows = document.querySelectorAll('.item-row');
    rows.forEach((row, index) => {
        row.querySelector('.item-no').textContent = index + 1;
    });
}

// Attach event listeners to new items
function attachEventListeners() {
    const rows = document.querySelectorAll('.item-row');
    const lastRow = rows[rows.length - 1];

    if (lastRow) {
        // Initialize Select2 for sparepart dropdown with AJAX
        const sparepartSelect = lastRow.querySelector('.sparepart-select');
        if (sparepartSelect && typeof $ !== 'undefined' && $.fn.select2) {
            $(sparepartSelect).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Pilih Sparepart (ketik untuk mencari...)',
                allowClear: true,
                ajax: {
                    url: '{{ route("purchase-order.sparepart.data") }}',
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

                        var results = [];
                        data.forEach(function(item, index) {
                            results.push({
                                id: item.id,
                                text: item.nomor_part + ' - ' + item.nama_part + ' (Stock: ' + (item.current_stock || 0) + ')',
                                nomor_part: item.nomor_part,
                                nama_part: item.nama_part,
                                nama_merek: item.nama_merek || '-',
                                current_stock: item.current_stock || 0
                            });
                        });

                        return {
                            results: results,
                            pagination: {
                                more: false
                            }
                        };
                    },
                    cache: true
                },
                language: {
                    noResults: function() {
                        return "Tidak ada sparepart yang ditemukan";
                    },
                    searching: function() {
                        return "Mencari...";
                    }
                },
                templateResult: function(data) {
                    if (data.loading) return data.text;
                    if (!data.id) return data.text;

                    if (typeof $ !== 'undefined') {
                        return $(`
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>${data.nomor_part || ''}</strong><br>
                                    <small>${data.nama_part || ''}</small>
                                </div>
                                <span class="badge rounded-pill badge-light-info">Stock: ${data.current_stock || 0}</span>
                            </div>
                        `);
                    }
                    return data.text;
                },
                templateSelection: function(data) {
                    if (!data.id) return data.text;
                    return (data.nomor_part || '') + ' - ' + (data.nama_part || '');
                }
            });

            // Add event handlers directly to this Select2 instance
            if (typeof $ !== 'undefined') {
                $(sparepartSelect).on('select2:select', function(e) {
                var selectedData = e.params.data;
                var row = this.closest('tr');

                if (row && selectedData) {
                    var nomorPart = row.querySelector('.nomor-part');
                    var namaPart = row.querySelector('.nama-part');
                    var namaMerek = row.querySelector('.nama-merek');
                    var merekSelect = row.querySelector('.merek-select');
                    var satuanSelect = row.querySelector('.satuan-select');

                    if (nomorPart) nomorPart.value = selectedData.nomor_part || '';
                    if (namaPart) namaPart.value = selectedData.nama_part || '';
                    if (namaMerek) namaMerek.value = selectedData.nama_merek || '-';

                    // Set satuan if available from sparepart
                    if (satuanSelect && selectedData.satuan_id) {
                        satuanSelect.value = selectedData.satuan_id;
                    }
                }
                });

                $(sparepartSelect).on('select2:clear', function(e) {
                    var row = this.closest('tr');

                    if (row) {
                        var nomorPart = row.querySelector('.nomor-part');
                        var namaPart = row.querySelector('.nama-part');
                        var namaMerek = row.querySelector('.nama-merek');
                        var merekSelect = row.querySelector('.merek-select');
                        var satuanSelect = row.querySelector('.satuan-select');

                        if (nomorPart) nomorPart.value = '';
                        if (namaPart) namaPart.value = '';
                        if (namaMerek) namaMerek.value = '';
                        if (merekSelect) merekSelect.value = '';
                        if (satuanSelect) satuanSelect.value = '';
                    }
                });
            }
        }

        // Quantity and price change with number formatting
        const qtyOrdered = lastRow.querySelector('.qty-ordered');
        const unitPrice = lastRow.querySelector('.unit-price');
        const totalPrice = lastRow.querySelector('.total-price');

        // Format number on input for qty ordered
        if (qtyOrdered) {
            qtyOrdered.addEventListener('input', function() {
                const originalValue = this.value;
                const formattedValue = formatNumber(originalValue);
                if (formattedValue !== originalValue) {
                    this.value = formattedValue;
                }
                calculateItemTotal(this);
            });

            // Format on blur
            qtyOrdered.addEventListener('blur', function() {
                if (this.value) {
                    this.value = formatNumber(this.value);
                }
            });
        }

        // Format number on input for unit price
        if (unitPrice) {
            unitPrice.addEventListener('input', function() {
                const originalValue = this.value;
                const formattedValue = formatNumber(originalValue);
                if (formattedValue !== originalValue) {
                    this.value = formattedValue;
                }
                calculateItemTotal(this);
            });

            // Format on blur
            unitPrice.addEventListener('blur', function() {
                if (this.value) {
                    this.value = formatNumber(this.value);
                }
            });
        }

        // Qty requested change with number formatting
        const qtyRequested = lastRow.querySelector('.qty-requested');
        if (qtyRequested) {
            qtyRequested.addEventListener('input', function() {
                const originalValue = this.value;
                const formattedValue = formatNumber(originalValue);
                if (formattedValue !== originalValue) {
                    this.value = formattedValue;
                }

                const qtyOrdered = this.closest('tr').querySelector('.qty-ordered');
                if (qtyOrdered && !qtyOrdered.value) {
                    qtyOrdered.value = this.value;
                    calculateItemTotal(qtyOrdered);
                }
            });

            // Format on blur
            qtyRequested.addEventListener('blur', function() {
                if (this.value) {
                    this.value = formatNumber(this.value);
                }
            });
        }
    }
}

// Format number with thousands separator
function formatNumber(value) {
    if (!value) return '';

    // Remove existing separators and convert to number
    var num = parseFloat(value.toString().replace(/[.,]/g, ''));
    if (isNaN(num)) return '';

    // Format with thousands separator (US format: 400,000)
    const formatted = num.toLocaleString('en-US', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    });
    return formatted;
}

// Unformat number (remove separators) - REMOVED DUPLICATE

// Calculate item total
function calculateItemTotal(input) {
    const row = input.closest('tr');
    if (!row) return;

    const qtyOrdered = row.querySelector('.qty-ordered');
    const unitPrice = row.querySelector('.unit-price');
    const ppnPercentage = row.querySelector('.ppn-percentage');
    const pph23Percentage = row.querySelector('.pph23-percentage');
    const totalPrice = row.querySelector('.total-price');

    if (!qtyOrdered || !unitPrice || !totalPrice) return;

    const qty = parseFloat(unformatNumber(qtyOrdered.value)) || 0;
    const price = parseFloat(unformatNumber(unitPrice.value)) || 0;
    const ppn = parseFloat(ppnPercentage?.value) || 0;
    const pph23 = parseFloat(pph23Percentage?.value) || 0;

    // Calculate subtotal
    const subtotal = qty * price;

    // Calculate PPN and PPH amounts
    const ppnAmount = (subtotal * ppn) / 100;
    const pph23Amount = (subtotal * pph23) / 100;

    // Calculate total including PPN/PPH
    const total = subtotal + ppnAmount + pph23Amount;

    totalPrice.value = total.toLocaleString('id-ID');
    calculateTotal(); // Recalculate grand total
}

// Calculate total amount
function calculateTotal() {
    let subtotal = 0;
    let totalPPN = 0;
    let totalPPH23 = 0;
    const rows = document.querySelectorAll('.item-row');

    // Calculate subtotal and PPN/PPH from items
    rows.forEach(row => {
        const qtyOrdered = parseFloat(unformatNumber(row.querySelector('.qty-ordered').value)) || 0;
        const unitPrice = parseFloat(unformatNumber(row.querySelector('.unit-price').value)) || 0;
        const ppnPercentage = parseFloat(row.querySelector('.ppn-percentage')?.value) || 0;
        const pph23Percentage = parseFloat(row.querySelector('.pph23-percentage')?.value) || 0;

        const itemSubtotal = qtyOrdered * unitPrice;
        const itemPPN = (itemSubtotal * ppnPercentage) / 100;
        const itemPPH23 = (itemSubtotal * pph23Percentage) / 100;

        subtotal += itemSubtotal;
        totalPPN += itemPPN;
        totalPPH23 += itemPPH23;
    });

    const totalAmountElement = document.getElementById('totalAmount');
    if (totalAmountElement) {
        totalAmountElement.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    }
    // Calculate financial components
    calculateFinancialComponents(subtotal, totalPPN, totalPPH23);
}
function calculateFinancialComponents(subtotal, totalPPN, totalPPH23) {
    const discountPercentageElement = document.getElementById('discount_percentage');
    const discountAmountElement = document.getElementById('discount_amount');
    const discountPercentage = discountPercentageElement ? parseFloat(discountPercentageElement.value) || 0 : 0;
    const discountAmount = discountAmountElement ? parseFloat(unformatNumber(discountAmountElement.value)) || 0 : 0;

    const validatedDiscountPercentage = Math.max(0, Math.min(100, discountPercentage));
    const validatedDiscountAmount = Math.max(0, discountAmount);

    if (discountPercentageElement && discountPercentage !== validatedDiscountPercentage) {
        discountPercentageElement.value = validatedDiscountPercentage;
    }
    if (discountAmountElement && discountAmount !== validatedDiscountAmount) {
        discountAmountElement.value = validatedDiscountAmount;
    }

    const discountFromPercentage = (subtotal * validatedDiscountPercentage) / 100;
    const totalDiscount = discountFromPercentage + validatedDiscountAmount;
    const subtotalAfterDiscount = Math.max(0, subtotal - totalDiscount);

    // Use PPN/PPH per item (already calculated above)
    // Note: PPN/PPH per item is calculated on subtotal, not subtotal after discount
    // This maintains consistency with item-level calculation

    // Calculate Biaya Tambahan total
    let totalBiayaTambahan = 0;
    const biayaTambahanInputs = document.querySelectorAll('.nominal-biaya');
    biayaTambahanInputs.forEach(input => {
        const value = parseFloat(unformatNumber(input.value)) || 0;
        totalBiayaTambahan += value;
    });

    const grandTotal = subtotalAfterDiscount + totalPPN + totalPPH23 + totalBiayaTambahan;

    updateFinancialDisplay(subtotal, totalDiscount, subtotalAfterDiscount, totalPPN, totalPPH23, grandTotal);
}
function updateFinancialDisplay(subtotal, totalDiscount, subtotalAfterDiscount, totalPPN, totalPPH23, grandTotal) {
    // Calculate Biaya Tambahan total
    let totalBiayaTambahan = 0;
    const biayaTambahanInputs = document.querySelectorAll('.nominal-biaya');
    biayaTambahanInputs.forEach(input => {
        const value = parseFloat(unformatNumber(input.value)) || 0;
        totalBiayaTambahan += value;
    });

    const displays = {
        'subtotalDisplay': subtotal,
        'discountDisplay': totalDiscount,
        'subtotalAfterDiscountDisplay': subtotalAfterDiscount,
        'ppnDisplay': totalPPN,
        'pph23Display': totalPPH23,
        'biayaTambahanDisplay': totalBiayaTambahan,
        'grandTotalDisplay': grandTotal
    };
    Object.keys(displays).forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = 'Rp ' + displays[id].toLocaleString('id-ID');
        }
    });
    const totalAmountElement = document.getElementById('totalAmount');
    if (totalAmountElement) {
        totalAmountElement.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    }
    updateHiddenFinancialFields(subtotal, totalDiscount, subtotalAfterDiscount, totalPPN, totalPPH23, totalBiayaTambahan, grandTotal);
}
function updateHiddenFinancialFields(subtotal, totalDiscount, subtotalAfterDiscount, totalPPN, totalPPH23, totalBiayaTambahan, grandTotal) {
    const hiddenFields = [
        { name: 'calculated_subtotal', value: subtotal },
        { name: 'calculated_discount_total', value: totalDiscount },
        { name: 'calculated_subtotal_after_discount', value: subtotalAfterDiscount },
        { name: 'calculated_ppn_amount', value: totalPPN },
        { name: 'calculated_pph23_amount', value: totalPPH23 },
        { name: 'calculated_biaya_tambahan_total', value: totalBiayaTambahan },
        { name: 'calculated_grand_total', value: grandTotal }
    ];
    hiddenFields.forEach(field => {
        let hiddenInput = document.querySelector(`input[name="${field.name}"]`);
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = field.name;
            document.getElementById('poForm').appendChild(hiddenInput);
        }
        hiddenInput.value = field.value;
    });
}
function attachFinancialFieldListeners() {
    const financialFields = [
        'discount_percentage',
        'discount_amount',
        'ppn_percentage',
        'pph23_percentage'
    ];
    financialFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field) {
            field.addEventListener('input', function() {
                calculateTotal();
            });
        }
    });
}
document.addEventListener('DOMContentLoaded', function() {
    // console.log('DOM Content Loaded');

    // Simple debug first
    // console.log('=== SIMPLE DEBUG START ===');
    // console.log('Testing if script runs...');

    attachFinancialFieldListeners();
    calculateTotal();

    // Debug Order List
    try {
        // console.log('=== DEBUG ORDER LIST START ===');
        const orderListCheckboxes = document.getElementById('order-list-checkboxes');
        // console.log('Order List Checkboxes:', orderListCheckboxes);
        if (orderListCheckboxes) {
            // console.log('Order List Checkboxes children:', orderListCheckboxes.children.length);
            // console.log('Order List Checkboxes innerHTML:', orderListCheckboxes.innerHTML.substring(0, 200));

            // Check if any Order List items are visible
            const orderListItems = orderListCheckboxes.querySelectorAll('.order-list-item');
            // console.log('Order List Items found:', orderListItems.length);
            orderListItems.forEach((item, index) => {
                // console.log(`Order List Item ${index}:`, item);
                // console.log(`Order List Item ${index} display:`, window.getComputedStyle(item).display);
                // console.log(`Order List Item ${index} visibility:`, window.getComputedStyle(item).visibility);

                // Check checkbox specifically
                const checkbox = item.querySelector('input[type="checkbox"]');
                if (checkbox) {
                    // console.log(`Order List Item ${index} checkbox:`, checkbox);
                    // console.log(`Order List Item ${index} checkbox display:`, window.getComputedStyle(checkbox).display);
                    // console.log(`Order List Item ${index} checkbox visibility:`, window.getComputedStyle(checkbox).visibility);
                    // console.log(`Order List Item ${index} checkbox checked:`, checkbox.checked);
                } else {
                    // console.log(`Order List Item ${index} checkbox: NOT FOUND`);
                }

                // Check label specifically
                const label = item.querySelector('label');
                if (label) {
                    // console.log(`Order List Item ${index} label:`, label);
                    // console.log(`Order List Item ${index} label display:`, window.getComputedStyle(label).display);
                    // console.log(`Order List Item ${index} label visibility:`, window.getComputedStyle(label).visibility);
                } else {
                    // console.log(`Order List Item ${index} label: NOT FOUND`);
                }
            });
        }
        // console.log('=== DEBUG ORDER LIST END ===');
    } catch (error) {
        // console.error('Error in Order List debug:', error);
    }

    // console.log('=== SIMPLE DEBUG END ===');
});

// Form validation - Removed duplicate event listener (replaced with SweetAlert2 version below)

// Filter Order Lists based on PO type
function filterOrderListsByPOType() {
    const poTypeInventory = document.getElementById('po-type-inventory');
    const poTypeNonInventory = document.getElementById('po-type-non-inventory');
    
    if (!poTypeInventory || !poTypeNonInventory) return;
    
    // Get selected PO type
    const selectedPOType = poTypeInventory.checked ? 'inventory' : 'non-inventory';
    
    // Get all Order List items
    const orderListItems = document.querySelectorAll('.order-list-item');
    
    orderListItems.forEach(item => {
        const olType = item.getAttribute('data-type');
        
        // Show/hide based on PO type
        if (selectedPOType === 'inventory') {
            // Show only Inventory type OL (hide Non-Inventory and Mixed)
            if (olType === 'Inventory') {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
                // Uncheck if hidden
                const checkbox = item.querySelector('.order-list-checkbox');
                if (checkbox && checkbox.checked) {
                    checkbox.checked = false;
                    const olId = checkbox.value;
                    handleOrderListSelection(olId, false);
                }
            }
        } else if (selectedPOType === 'non-inventory') {
            // Show only Non-Inventory type OL (hide Inventory and Mixed)
            if (olType === 'Non-Inventory') {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
                // Uncheck if hidden
                const checkbox = item.querySelector('.order-list-checkbox');
                if (checkbox && checkbox.checked) {
                    checkbox.checked = false;
                    const olId = checkbox.value;
                    handleOrderListSelection(olId, false);
                }
            }
        }
    });
}

// Handle Order List selection
function handleOrderListSelection(olId, isChecked) {
    // console.log('handleOrderListSelection called:', { olId, isChecked });

    if (isChecked) {
        selectedOrderLists.push(olId);
        addOrderListHiddenInput(olId);

        // Load items from the newly selected Order List only
        // console.log('Loading items for Order List ID:', olId);
        loadOrderListItemsForSingleOL(olId);
    } else {
        selectedOrderLists = selectedOrderLists.filter(id => id !== olId);
        removeOrderListHiddenInput(olId);

        // Remove items from the deselected Order List
        // console.log('Removing items for Order List ID:', olId);
        removeOrderListItems(olId);
    }
}

// Add hidden input for selected Order List
function addOrderListHiddenInput(olId) {
    const container = document.getElementById('order-list-hidden-inputs');
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'order_list_ids[]';
    input.value = olId;
    input.id = `order-list-input-${olId}`;
    container.appendChild(input);
}

// Remove hidden input for deselected Order List
function removeOrderListHiddenInput(olId) {
    const input = document.getElementById(`order-list-input-${olId}`);
    if (input) {
        input.remove();
    }
}

// Load items from a single Order List
function loadOrderListItemsForSingleOL(olId) {
    // console.log('loadOrderListItemsForSingleOL called for OL ID:', olId);

    // Show loading indicator
    const loadingDiv = document.createElement('div');
    loadingDiv.id = `loading-ol-items-${olId}`;
    loadingDiv.innerHTML = '<div class="alert alert-info">Loading items dari Order List...</div>';
    document.querySelector('.card-body').insertBefore(loadingDiv, document.querySelector('.card-body').firstChild);

    // console.log('Fetching from URL:', `/purchase-order/order-list/${olId}/items`);

    fetch(`/purchase-order/order-list/${olId}/items`)
        .then(response => {
            // console.log('API Response status:', response.status);
            return response.json();
        })
        .then(items => {
            // console.log('API Response items:', items);
            let totalItems = 0;
            items.forEach(item => {
                // console.log('Processing item:', item);
                // Check if this item already exists from the same Order List
                const existingOlItem = document.querySelector(`tr.ol-item[data-ol-id="${olId}"] .sparepart-select option[value="${item.sparepart_id}"]`);

                // console.log('Existing OL item check:', existingOlItem);

                // Only skip if the item already exists from the same Order List
                if (!existingOlItem) {
                    // console.log('Adding item from Order List:', item);
                    addItemFromOrderList(item, olId);
                    totalItems++;
                } else {
                    // console.log('Item already exists from this Order List, skipping:', item);
                }
            });

            // Remove loading indicator
            const loadingElement = document.getElementById(`loading-ol-items-${olId}`);
            if (loadingElement) {
                loadingElement.remove();
            }

            // Show success message
            if (totalItems > 0) {
                showAlert(totalItems + ' items berhasil ditambahkan dari Order List!', 'success');
            } else {
                showAlert('Tidak ada items ditemukan dari Order List.', 'warning');
            }

            calculateTotal();
        })
        .catch(error => {
            console.error('Error loading Order List items:', error);

            // Remove loading indicator
            const loadingElement = document.getElementById(`loading-ol-items-${olId}`);
            if (loadingElement) {
                loadingElement.remove();
            }
            showAlert('Terjadi kesalahan saat memuat items dari Order List.', 'error');
        });
}

// Remove items from a specific Order List
function removeOrderListItems(olId) {
    // Remove items that are marked as ol-item from this specific Order List
    const olItems = document.querySelectorAll(`#itemsBody tr.ol-item[data-ol-id="${olId}"]`);
    olItems.forEach(item => {
        item.remove();
    });

    // Also remove existing items that might be from this Order List
    // We need to identify them by checking if they have the same sparepart_id
    // This is a workaround since existing items don't have order_list_id
    fetch(`/purchase-order/order-list/${olId}/items`)
        .then(response => response.json())
        .then(items => {
            items.forEach(item => {
                // Find existing items with the same sparepart_id
                const existingItems = document.querySelectorAll(`#itemsBody tr.item-row:not(.ol-item) .sparepart-select option[value="${item.sparepart_id}"]`);
                existingItems.forEach(option => {
                    const row = option.closest('tr');
                    if (row && !row.classList.contains('ol-item')) {
                        // Check if this item was likely added from Order List
                        // by checking if it has the same sparepart details
                        const nomorPart = row.querySelector('.nomor-part');
                        const namaPart = row.querySelector('.nama-part');
                        if (nomorPart && namaPart &&
                            nomorPart.value === item.nomor_part &&
                            namaPart.value === item.nama_part) {
                            row.remove();
                        }
                    }
                });
            });
            updateItemNumbers();
            calculateTotal();
        })
        .catch(error => {
            console.error('Error loading Order List items for removal:', error);
            updateItemNumbers();
            calculateTotal();
        });
}

// Load Order List items (legacy function - kept for compatibility)
function loadOrderListItems() {
    // In edit mode, don't clear existing items - only clear OL items
    const existingOlItems = document.querySelectorAll('#itemsBody tr.ol-item');
    existingOlItems.forEach(item => {
        item.remove();
    });

    // Reset itemIndex to current count of non-OL items
    const nonOlItems = document.querySelectorAll('#itemsBody tr.item-row:not(.ol-item)');
    itemIndex = nonOlItems.length;

    // Show loading indicator
    const loadingDiv = document.createElement('div');
    loadingDiv.id = 'loading-ol-items';
    loadingDiv.innerHTML = '<div class="alert alert-info">Loading items dari Order List...</div>';
    document.querySelector('.card-body').insertBefore(loadingDiv, document.querySelector('.card-body').firstChild);

    let totalItems = 0;
    let processedOLs = 0;

    // Load items from ALL selected OLs (not just the newly selected one)
    selectedOrderLists.forEach(olId => {
        fetch(`/purchase-order/order-list/${olId}/items`)
            .then(response => response.json())
            .then(items => {
                items.forEach(item => {
                    // Check if this item already exists from the same Order List
                    const existingItem = document.querySelector(`tr.ol-item[data-ol-id="${olId}"] .sparepart-select option[value="${item.sparepart_id}"]`);
                    if (!existingItem) {
                        addItemFromOrderList(item, olId);
                        totalItems++;
                    }
                });

                processedOLs++;

                // Check if all OLs have been processed
                if (processedOLs === selectedOrderLists.length) {
                    // Remove loading indicator
                    const loadingElement = document.getElementById('loading-ol-items');
                    if (loadingElement) {
                        loadingElement.remove();
                    }

                    // Show success message
                    if (totalItems > 0) {
                        showAlert(totalItems + ' items berhasil ditambahkan dari Order List yang dipilih!', 'success');
                    } else {
                        showAlert('Tidak ada items ditemukan dari Order List yang dipilih.', 'warning');
                    }

                    calculateTotal();
                }
            })
            .catch(error => {
                console.error('Error loading Order List items:', error);
                processedOLs++;

                if (processedOLs === selectedOrderLists.length) {
                    const loadingElement = document.getElementById('loading-ol-items');
                    if (loadingElement) {
                        loadingElement.remove();
                    }
                    showAlert('Terjadi kesalahan saat memuat items dari Order List.', 'error');
                }
            });
    });
}

// Search and Filter Order Lists
function searchOrderLists() {
    const searchTerm = document.getElementById('order-list-search').value.toLowerCase();
    const categoryFilter = document.getElementById('order-list-category-filter').value;
    const orderListItems = document.querySelectorAll('.order-list-item');

    orderListItems.forEach(item => {
        const nomor = item.getAttribute('data-nomor').toLowerCase();
        const unit = item.getAttribute('data-unit').toLowerCase();
        const category = item.getAttribute('data-category');

        let matchesSearch = true;
        let matchesCategory = true;

        // Check search term
        if (searchTerm) {
            matchesSearch = nomor.includes(searchTerm) ||
                           unit.includes(searchTerm) ||
                           category.includes(searchTerm);
        }

        // Check category filter
        if (categoryFilter) {
            matchesCategory = category === categoryFilter;
        }

        // Show/hide item
        if (matchesSearch && matchesCategory) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });

    // Show message if no results
    const visibleItems = document.querySelectorAll('.order-list-item[style="display: block"], .order-list-item:not([style*="display: none"])');
    const noResultsDiv = document.getElementById('no-search-results');

    if (visibleItems.length === 0 && (searchTerm || categoryFilter)) {
        if (!noResultsDiv) {
            const div = document.createElement('div');
            div.id = 'no-search-results';
            div.className = 'text-muted text-center py-3';
            div.innerHTML = '<i data-feather="search" class="me-1"></i> Tidak ada Order List yang sesuai dengan pencarian';
            document.getElementById('order-list-checkboxes').appendChild(div);
        }
    } else if (noResultsDiv) {
        noResultsDiv.remove();
    }
}

// Clear search and filters
function clearSearchAndFilters() {
    document.getElementById('order-list-search').value = '';
    document.getElementById('order-list-category-filter').value = '';

    // Show all items
    const orderListItems = document.querySelectorAll('.order-list-item');
    orderListItems.forEach(item => {
        item.style.display = 'block';
    });

    // Remove no results message
    const noResultsDiv = document.getElementById('no-search-results');
    if (noResultsDiv) {
        noResultsDiv.remove();
    }
}

// Advanced search using AJAX (for large datasets)
function advancedSearchOrderLists() {
    const searchTerm = document.getElementById('order-list-search').value;
    const categoryFilter = document.getElementById('order-list-category-filter').value;

    // Show loading
    const checkboxesContainer = document.getElementById('order-list-checkboxes');
    checkboxesContainer.innerHTML = '<div class="text-muted text-center py-3"><i data-feather="loader" class="me-1"></i> Mencari Order List...</div>';

    // Build query parameters
    const params = new URLSearchParams();
    if (searchTerm) params.append('search', searchTerm);
    if (categoryFilter) params.append('category', categoryFilter);

    fetch(`/purchase-order/search-order-lists?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            checkboxesContainer.innerHTML = '';

            if (data.length === 0) {
                checkboxesContainer.innerHTML = '<div class="text-muted text-center py-3"><i data-feather="search" class="me-1"></i> Tidak ada Order List yang sesuai dengan pencarian</div>';
                return;
            }

            data.forEach(ol => {
                const div = document.createElement('div');
                div.className = 'form-check mb-2 order-list-item';
                div.setAttribute('data-nomor', ol.nomor_ol);
                div.setAttribute('data-unit', ol.unit_name);
                div.setAttribute('data-category', ol.category);
                div.setAttribute('data-type', ol.type || 'Inventory');

                div.innerHTML = `
                    <input type="checkbox" class="form-check-input order-list-checkbox"
                           id="order-list-${ol.id}" value="${ol.id}"
                           onchange="handleOrderListSelection(${ol.id}, this.checked)">
                    <label class="form-check-label" for="order-list-${ol.id}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>${ol.nomor_ol}</strong> - ${ol.unit_name}
                                <br>
                                <small class="text-muted">
                                    <span class="badge ${ol.category_class}">${ol.category_text}</span>
                                    • ${ol.tanggal_ol} • ${ol.item_count} items
                                </small>
                            </div>
                        </div>
                    </label>
                `;

                checkboxesContainer.appendChild(div);
            });
            
            // Apply filter based on PO type after rendering
            filterOrderListsByPOType();

            // Initialize Feather icons for new dynamic content
            if (typeof window.feather !== 'undefined' && window.feather.replace) {
                try {
                    window.feather.replace({ width: 14, height: 14 });
                } catch (error) {
                    // Silent error handling
                }
            }

            // Additional initialization for specific sections
            setTimeout(() => {
                initializeSectionIcons();
            }, 50);
        })
        .catch(error => {
            console.error('Error searching Order Lists:', error);
            checkboxesContainer.innerHTML = '<div class="text-danger text-center py-3"><i data-feather="alert-circle" class="me-1"></i> Terjadi kesalahan saat mencari Order List</div>';
        });
}

// Add item from Order List
function addItemFromOrderList(item, olId) {
    const template = document.getElementById('itemTemplate');
    const tbody = document.getElementById('itemsBody');
    const clone = template.content.cloneNode(true);

    // Replace {index} placeholder
    const inputs = clone.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.name = input.name.replace('{index}', itemIndex);
    });

    // Mark as OL item for easy identification
    const row = clone.querySelector('tr');
    row.classList.add('ol-item');
    row.setAttribute('data-ol-id', olId);

    tbody.appendChild(clone);

    // Set values
    const lastRow = document.querySelector('.item-row:last-child');
    lastRow.querySelector('.nomor-part').value = item.nomor_part;
    lastRow.querySelector('.nama-part').value = item.nama_part;
    lastRow.querySelector('.nama-merek').value = item.nama_merek || '-';
    
    // Set manual fields for non-inventory items
    const manualNomorPartInput = lastRow.querySelector('input[name*="[manual_nomor_part]"]');
    const manualNamaPartInput = lastRow.querySelector('input[name*="[manual_nama_part]"]');
    if (manualNomorPartInput) {
        manualNomorPartInput.value = item.manual_nomor_part || item.nomor_part || '';
    }
    if (manualNamaPartInput) {
        manualNamaPartInput.value = item.manual_nama_part || item.nama_part || '';
    }
    
    if (item.merek_id) {
        lastRow.querySelector('.merek-select').value = item.merek_id;
    }
    if (item.satuan_id) {
        lastRow.querySelector('.satuan-select').value = item.satuan_id;
    }
    lastRow.querySelector('.qty-requested').value = formatNumber(item.qty_requested);
    lastRow.querySelector('.qty-requested').setAttribute('readonly', true);
    lastRow.querySelector('.qty-ordered').value = formatNumber(item.qty_ordered);
    lastRow.querySelector('.unit-price').value = formatNumber(item.unit_price);
    // Calculate total with PPN/PPH
    const subtotal = item.qty_ordered * item.unit_price;
    const ppnAmount = (subtotal * (item.ppn_percentage || 0)) / 100;
    const pph23Amount = (subtotal * (item.pph23_percentage || 0)) / 100;
    const total = subtotal + ppnAmount + pph23Amount;
    lastRow.querySelector('.total-price').value = total.toLocaleString('id-ID');

    // Set keterangan field
    const keteranganInput = lastRow.querySelector('input[name*="[keterangan]"]');
    if (keteranganInput && item.keterangan) {
        keteranganInput.value = item.keterangan;
    }

    // Initialize Select2 for merek dropdown AFTER setting values
    const merekSelect = lastRow.querySelector('.merek-select');
    if (merekSelect && typeof $ !== 'undefined' && $.fn.select2) {
        $(merekSelect).select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Pilih Merek (ketik untuk mencari...)',
            allowClear: true,
            language: {
                noResults: function() {
                    return "Tidak ada merek yang ditemukan";
                },
                searching: function() {
                    return "Mencari...";
                }
            },
            templateResult: function(data) {
                if (data.loading) return data.text;
                if (!data.id) return data.text;

                // Get data from option element
                var optionElement = merekSelect.querySelector(`option[value="${data.id}"]`);
                if (optionElement && typeof $ !== 'undefined') {
                    var kode = optionElement.getAttribute('data-kode') || '';
                    var nama = optionElement.getAttribute('data-nama') || '';
                    return $(`
                        <div>
                            <strong>${kode}</strong><br>
                            <small>${nama}</small>
                        </div>
                    `);
                }
                return data.text;
            },
            templateSelection: function(data) {
                if (!data.id) return data.text;

                // Get data from option element
                var optionElement = merekSelect.querySelector(`option[value="${data.id}"]`);
                if (optionElement) {
                    var kode = optionElement.getAttribute('data-kode') || '';
                    var nama = optionElement.getAttribute('data-nama') || '';
                    return kode + ' - ' + nama;
                }
                return data.text;
            }
        });
    }

    // Initialize Select2 for satuan dropdown AFTER setting values
    const satuanSelect = lastRow.querySelector('.satuan-select');
    if (satuanSelect && typeof $ !== 'undefined' && $.fn.select2) {
        $(satuanSelect).select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Pilih Satuan...',
            allowClear: true
        });
    }

    // Add event listeners to the new row (same as create page)
    const qtyOrdered = lastRow.querySelector('.qty-ordered');
    const unitPrice = lastRow.querySelector('.unit-price');
    const qtyRequested = lastRow.querySelector('.qty-requested');

    // Quantity and price change with number formatting
    if (qtyOrdered) {
        qtyOrdered.addEventListener('input', function() {
            const originalValue = this.value;
            const formattedValue = formatNumber(originalValue);
            if (formattedValue !== originalValue) {
                this.value = formattedValue;
            }
            calculateItemTotal(this);
        });

        // Format on blur
        qtyOrdered.addEventListener('blur', function() {
            if (this.value) {
                this.value = formatNumber(this.value);
            }
        });
    }

    if (unitPrice) {
        unitPrice.addEventListener('input', function() {
            const originalValue = this.value;
            const formattedValue = formatNumber(originalValue);
            if (formattedValue !== originalValue) {
                this.value = formattedValue;
            }
            calculateItemTotal(this);
        });

        // Format on blur
        unitPrice.addEventListener('blur', function() {
            if (this.value) {
                this.value = formatNumber(this.value);
            }
        });
    }

    // Qty requested change with number formatting
    if (qtyRequested) {
        qtyRequested.addEventListener('input', function() {
            const originalValue = this.value;
            const formattedValue = formatNumber(originalValue);
            if (formattedValue !== originalValue) {
                this.value = formattedValue;
            }

            const qtyOrdered = this.closest('tr').querySelector('.qty-ordered');
            if (qtyOrdered && !qtyOrdered.value) {
                qtyOrdered.value = this.value;
                calculateItemTotal(qtyOrdered);
            }
        });

        // Format on blur
        qtyRequested.addEventListener('blur', function() {
            if (this.value) {
                this.value = formatNumber(this.value);
            }
        });
    }

    // Initialize sparepart dropdown with static option (same as create page)
    const sparepartSelect = lastRow.querySelector('.sparepart-select');
    if (sparepartSelect) {
        sparepartSelect.innerHTML = '';
        const opt = document.createElement('option');
        opt.value = item.sparepart_id;
        opt.textContent = item.nomor_part + ' - ' + item.nama_part;
        opt.selected = true;
        sparepartSelect.appendChild(opt);

        // Initialize Select2 with simple config (same as create page)
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $(sparepartSelect).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Pilih Sparepart (ketik untuk mencari...)',
                allowClear: true,
                minimumResultsForSearch: 10 // hide search box if only 1 option
            });
        }
    }

    // Apply non-inventory mode if active
    const isGlobalNonInventory = document.getElementById('po-type-non-inventory')?.checked || false;
    if (isGlobalNonInventory && typeof toggleGlobalNonInventory === 'function') {
        // Apply toggle to the newly added row
        toggleGlobalNonInventory();
    }

    itemIndex++;
    updateItemNumbers();

    // Initialize Select2 for other dropdowns (same as create page)
    $('select.select-two').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Pilih opsi...',
        allowClear: true
    });
}

// Clear all Order List items
function clearAllOrderListItems() {
    const olItems = document.querySelectorAll('#itemsBody tr.ol-item');
    olItems.forEach(item => {
        item.remove();
    });
    updateItemNumbers();
    calculateTotal();
}

// Show alert message
function showAlert(message, type) {
    // Remove existing alerts
    const existingAlerts = document.querySelectorAll('.alert-auto');
    existingAlerts.forEach(alert => {
        alert.remove();
    });

    // Create new alert
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-auto alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    // Insert at the top of the form
    const form = document.getElementById('poForm');
    form.insertBefore(alertDiv, form.firstChild);

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Enhanced Feather Icons Initialization
function initializeFeatherIcons() {
    if (typeof window.feather !== 'undefined' && window.feather.replace) {
        try {
            window.feather.replace({ width: 14, height: 14 });
        } catch (error) {
            // Silent error handling
        }
    }
}

// Re-initialization strategy for existing content
function reinitializeFeatherIcons() {
    setTimeout(() => {
        if (typeof window.feather !== 'undefined' && window.feather.replace) {
            try {
                window.feather.replace({ width: 14, height: 14 });
            } catch (error) {
                // Silent error handling
            }
        }
    }, 100);
}

// Aggressive re-initialization with multiple delays
function aggressiveFeatherInitialization() {
    const delays = [50, 200, 500, 1000, 2000];

    delays.forEach(delay => {
        setTimeout(() => {
            if (typeof window.feather !== 'undefined' && window.feather.replace) {
                try {
                    window.feather.replace({ width: 14, height: 14 });
                } catch (error) {
                    // Silent error handling
                }
            }

            // Also initialize Ringkasan Keuangan icon specifically
            initializeRingkasanKeuanganIcon();
        }, delay);
    });
}

// Specific section targeting for problematic areas
function initializeSectionIcons() {
    const financialSection = document.querySelector('.financial-summary-section');
    const formSections = document.querySelectorAll('.form-section');
    const submitSection = document.querySelector('.text-center.mt-3');
    const allFeatherIcons = document.querySelectorAll('[data-feather]');

    if (typeof window.feather !== 'undefined' && window.feather.replace) {
        try {
            // Initialize icons in specific sections
            if (financialSection) {
                const icons = financialSection.querySelectorAll('[data-feather]');
                icons.forEach(icon => {
                    if (icon.getAttribute('data-feather')) {
                        const featherIcon = window.feather.icons[icon.getAttribute('data-feather')];
                        if (featherIcon) {
                            icon.innerHTML = featherIcon.toSvg({ width: 14, height: 14 });
                        }
                    }
                });
            }

            // Initialize icons in all form sections
            formSections.forEach(section => {
                const icons = section.querySelectorAll('[data-feather]');
                icons.forEach(icon => {
                    if (icon.getAttribute('data-feather')) {
                        const featherIcon = window.feather.icons[icon.getAttribute('data-feather')];
                        if (featherIcon) {
                            icon.innerHTML = featherIcon.toSvg({ width: 14, height: 14 });
                        }
                    }
                });
            });

            // Initialize icons in submit section
            if (submitSection) {
                const icons = submitSection.querySelectorAll('[data-feather]');
                icons.forEach(icon => {
                    if (icon.getAttribute('data-feather')) {
                        const featherIcon = window.feather.icons[icon.getAttribute('data-feather')];
                        if (featherIcon) {
                            icon.innerHTML = featherIcon.toSvg({ width: 14, height: 14 });
                        }
                    }
                });
            }

            // Initialize ALL feather icons in the document
            allFeatherIcons.forEach(icon => {
                if (icon.getAttribute('data-feather')) {
                    const featherIcon = window.feather.icons[icon.getAttribute('data-feather')];
                    if (featherIcon) {
                        icon.innerHTML = featherIcon.toSvg({ width: 14, height: 14 });
                    }
                }
            });

            // Section icons initialized
        } catch (error) {
            // Silent error handling
        }
    }
}

// Specific function for Ringkasan Keuangan icon
function initializeRingkasanKeuanganIcon() {
    if (typeof window.feather !== 'undefined' && window.feather.icons) {
        try {
            // Target the specific calculator icon in Ringkasan Keuangan
            const calculatorIcon = document.querySelector('.form-section-header .icon i[data-feather="calculator"]');
            if (calculatorIcon) {
                const featherIcon = window.feather.icons['calculator'];
                if (featherIcon) {
                    calculatorIcon.innerHTML = featherIcon.toSvg({ width: 14, height: 14 });
                }
            }

            // Also try targeting by section
            const ringkasanSection = document.querySelector('.form-section:has(.financial-summary-section)');
            if (ringkasanSection) {
                const icons = ringkasanSection.querySelectorAll('[data-feather]');
                icons.forEach(icon => {
                    if (icon.getAttribute('data-feather')) {
                        const featherIcon = window.feather.icons[icon.getAttribute('data-feather')];
                        if (featherIcon) {
                            icon.innerHTML = featherIcon.toSvg({ width: 14, height: 14 });
                        }
                    }
                });
            }

            // Alternative: target by heading text
            const ringkasanHeading = Array.from(document.querySelectorAll('h5')).find(h5 => h5.textContent.includes('Ringkasan Keuangan'));
            if (ringkasanHeading) {
                const section = ringkasanHeading.closest('.form-section');
                if (section) {
                    const icons = section.querySelectorAll('[data-feather]');
                    icons.forEach(icon => {
                        if (icon.getAttribute('data-feather')) {
                            const featherIcon = window.feather.icons[icon.getAttribute('data-feather')];
                            if (featherIcon) {
                                icon.innerHTML = featherIcon.toSvg({ width: 14, height: 14 });
                            }
                        }
                    });
                }
            }
        } catch (error) {
            // Silent error handling
        }
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Feather icons for existing content
    initializeFeatherIcons();

    // Re-initialize after a short delay to ensure all content is loaded
    reinitializeFeatherIcons();

    // Initialize section-specific icons
    initializeSectionIcons();

    // Initialize Ringkasan Keuangan icon specifically
    initializeRingkasanKeuanganIcon();

    // Aggressive initialization with multiple delays
    aggressiveFeatherInitialization();

    // Initialize Select2 for supplier
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#supplier_id').select2({
            placeholder: 'Pilih Supplier',
            allowClear: true,
            width: '100%'
        });
    }

    // Initialize selected Order Lists from existing data
    selectedOrderLists = Array.from(document.querySelectorAll('.order-list-checkbox:checked')).map(cb => parseInt(cb.value));

    // Search and Filter Event Listeners
    const searchInput = document.getElementById('order-list-search');
    const categoryFilter = document.getElementById('order-list-category-filter');
    const clearSearchBtn = document.getElementById('clear-search');

    // Search input event (with debounce)
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            searchOrderLists();
        }, 300);
    });

    // Category filter change
    categoryFilter.addEventListener('change', function() {
        searchOrderLists();
    });

    // Clear search button
    clearSearchBtn.addEventListener('click', function() {
        clearSearchAndFilters();
    });

    // Attach event listeners to existing items
    const existingRows = document.querySelectorAll('.item-row');
    existingRows.forEach(row => {
        const sparepartSelect = row.querySelector('.sparepart-select');
        const qtyOrdered = row.querySelector('.qty-ordered');
        const unitPrice = row.querySelector('.unit-price');
        const qtyRequested = row.querySelector('.qty-requested');

        // Sparepart select change
        sparepartSelect.addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            if (option.value) {
                row.querySelector('.nomor-part').value = option.dataset.nomor;
                row.querySelector('.nama-part').value = option.dataset.nama;
                row.querySelector('.nama-merek').value = option.dataset.merek;
            }
        });

        // Quantity and price change
        [qtyOrdered, unitPrice].forEach(input => {
            input.addEventListener('input', function() {
                calculateItemTotal(this);
            });
        });

        // Qty requested change
        qtyRequested.addEventListener('input', function() {
            if (!qtyOrdered.value) {
                qtyOrdered.value = this.value;
                calculateItemTotal(qtyOrdered);
            }
        });
    });

    // Additional initialization on window load to ensure all content is loaded
    window.addEventListener('load', function() {
        // Re-initialize Feather icons after all resources are loaded
        reinitializeFeatherIcons();

        // Initialize section-specific icons again
        initializeSectionIcons();

        // Initialize Ringkasan Keuangan icon specifically
        initializeRingkasanKeuanganIcon();

        // Aggressive initialization with multiple delays
        aggressiveFeatherInitialization();

        // Final check for any remaining uninitialized icons
        setTimeout(() => {
            const uninitializedIcons = document.querySelectorAll('[data-feather]:not([data-feather-initialized])');
            if (uninitializedIcons.length > 0 && typeof window.feather !== 'undefined' && window.feather.replace) {
                try {
                    window.feather.replace({ width: 14, height: 14 });
                } catch (error) {
                    // Silent error handling
                }
            }
        }, 200);

        // Additional aggressive initialization after window load
        setTimeout(() => {
            aggressiveFeatherInitialization();
        }, 1000);
    });

    // Initialize biaya tambahan
    initializeBiayaTambahan();

    // Load existing biaya tambahan data after a short delay
    setTimeout(() => {
        loadExistingBiayaTambahan();
    }, 100);
});

// Number formatting functions
function formatNumber(value) {
    if (!value) return '';

    // Remove existing separators and convert to number
    var num = parseFloat(value.toString().replace(/[.,]/g, ''));
    if (isNaN(num)) return '';

    // Format with thousands separator (US format: 400,000)
    const formatted = num.toLocaleString('en-US', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    });
    return formatted;
}

function unformatNumber(value) {
    if (!value) return '';

    // Convert to string
    let result = value.toString().trim();

    // Handle US format: 400,000 -> 400000
    // Remove ALL commas (thousands separator)
    result = result.replace(/,/g, ''); // Remove all commas

    // Ensure it's a valid number
    if (result === '' || isNaN(result)) {
        return '0';
    }

    return result;
}

// Input formatting functions for real-time formatting
function formatNumberInput(input) {
    var value = input.value;

    if (value) {
        // Remove all non-numeric characters except decimal point and comma
        value = value.replace(/[^0-9.,]/g, '');

        if (value) {
            var formatted = formatNumber(value);
            input.value = formatted;
        }
    }
    calculateTotal();
}

function unformatNumberInput(input) {
    var value = input.value;

    if (value) {
        var unformatted = unformatNumber(value);
        input.value = unformatted;
    }
}

// Biaya Tambahan Functions
let biayaTambahanIndex = 0;

function addBiayaTambahan() {
    const template = document.getElementById('biayaTambahanTemplate');
    const tbody = document.getElementById('biayaTambahanTableBody');
    const clone = template.content.cloneNode(true);

    // Replace {index} placeholder
    const inputs = clone.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.name = input.name.replace('{index}', biayaTambahanIndex);
    });

    tbody.appendChild(clone);
    biayaTambahanIndex++;
    updateBiayaTambahanNumbers();

    // Add event listener to nominal input
    const lastRow = tbody.lastElementChild;
    const nominalInput = lastRow.querySelector('.nominal-biaya');
    if (nominalInput) {
        nominalInput.addEventListener('input', function() {
            calculateTotal();
        });
    }

    calculateTotal();
}

function removeBiayaTambahan(button) {
    button.closest('tr').remove();
    updateBiayaTambahanNumbers();
    calculateTotal();
}

function updateBiayaTambahanNumbers() {
    const rows = document.querySelectorAll('.biaya-tambahan-row');
    rows.forEach((row, index) => {
        row.querySelector('.biaya-no').textContent = index + 1;
    });
}

function updateBiayaNama(select) {
    const row = select.closest('tr');
    const option = select.options[select.selectedIndex];
    const namaBiayaInput = row.querySelector('.nama-biaya');

    if (option.value && option.dataset.nama) {
        namaBiayaInput.value = option.dataset.nama;
    } else {
        namaBiayaInput.value = '';
    }
}

function initializeBiayaTambahan() {
    // console.log('initializeBiayaTambahan called');
    // Add first biaya tambahan row if table is empty
    const tbody = document.getElementById('biayaTambahanTableBody');
    // console.log('Tbody children length:', tbody ? tbody.children.length : 'tbody not found');
    if (tbody && tbody.children.length === 0) {
        // console.log('Adding empty biaya tambahan row');
        addBiayaTambahan();
    } else {
        // console.log('Table not empty, skipping empty row addition');
    }
}

// Handle Jenis Barang Change
function handleJenisBarangChange() {
    const jenisBarangSelect = document.getElementById('jenis_barang_id');
    if (!jenisBarangSelect) {
        return;
    }

    const selectedOption = jenisBarangSelect.options[jenisBarangSelect.selectedIndex];
    const isOthers = selectedOption && selectedOption.text.toLowerCase().includes('others');

    const itemRows = document.querySelectorAll('.item-row');

    itemRows.forEach((row, index) => {
        const sparepartSelect = row.querySelector('.sparepart-select');
        const manualInputFields = row.querySelector('.manual-input-fields');
        const merekSelect = row.querySelector('.merek-select');
        const manualMerekInput = row.querySelector('.manual-merek-input');

        if (isOthers) {
            // Show manual input fields for OTHERS
            if (sparepartSelect) sparepartSelect.style.display = 'none';
            if (manualInputFields) manualInputFields.style.display = 'block';

            if (merekSelect) merekSelect.style.display = 'none';
            if (manualMerekInput) manualMerekInput.style.display = 'block';
        } else {
            // Show dropdown fields for non-OTHERS
            if (sparepartSelect) sparepartSelect.style.display = 'block';
            if (manualInputFields) manualInputFields.style.display = 'none';

            if (merekSelect) merekSelect.style.display = 'block';
            if (manualMerekInput) manualMerekInput.style.display = 'none';
        }
    });
}

function loadExistingBiayaTambahan() {
    // console.log('loadExistingBiayaTambahan called');

    // Clear existing empty rows first
    const tbody = document.getElementById('biayaTambahanTableBody');
    if (tbody) {
        // console.log('Clearing existing rows. Current rows:', tbody.children.length);
        tbody.innerHTML = '';
        biayaTambahanIndex = 0; // Reset index
    }

    // Load existing biaya tambahan data from PHP
    @if($purchaseOrder->biayaTambahan->count() > 0)
        // console.log('Found {{ $purchaseOrder->biayaTambahan->count() }} biaya tambahan');
        @foreach($purchaseOrder->biayaTambahan as $biaya)
            // console.log('Loading biaya: {{ $biaya->nama_biaya }} (ID: {{ $biaya->id }}, Nominal: {{ $biaya->nominal }})');
            addBiayaTambahanWithData({
                master_biaya_tambahan_id: '{{ $biaya->master_biaya_tambahan_id }}',
                nama_biaya: '{{ $biaya->nama_biaya }}',
                nominal: {{ (float)$biaya->nominal }},
                keterangan: '{{ $biaya->keterangan ?? '' }}'
            });
        @endforeach
    @else
        // console.log('No biaya tambahan found');
    @endif

    // Debug: Check if data was loaded correctly
    setTimeout(() => {
        const tbody = document.getElementById('biayaTambahanTableBody');
        if (tbody) {
            // console.log('Final tbody children length:', tbody.children.length);
            const rows = tbody.querySelectorAll('.biaya-tambahan-row');
            rows.forEach((row, index) => {
                const select = row.querySelector('.biaya-tambahan-select');
                const nominalInput = row.querySelector('.nominal-biaya');
                const namaBiayaInput = row.querySelector('.nama-biaya');
                // console.log(`Row ${index}:`, {
                //     selectValue: select ? select.value : 'N/A',
                //     nominalValue: nominalInput ? nominalInput.value : 'N/A',
                //     namaBiayaValue: namaBiayaInput ? namaBiayaInput.value : 'N/A'
                // });
            });
        }
    }, 500);
}

function addBiayaTambahanWithData(data) {
    // console.log('addBiayaTambahanWithData called with:', data);
    const template = document.getElementById('biayaTambahanTemplate');
    const tbody = document.getElementById('biayaTambahanTableBody');
    // console.log('Template found:', !!template);
    // console.log('Tbody found:', !!tbody);
    const clone = template.content.cloneNode(true);

    // Replace {index} placeholder
    const inputs = clone.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.name = input.name.replace('{index}', biayaTambahanIndex);
    });

    tbody.appendChild(clone);

    // Set values
    const lastRow = tbody.lastElementChild;
    const select = lastRow.querySelector('.biaya-tambahan-select');
    const nominalInput = lastRow.querySelector('.nominal-biaya');
    const namaBiayaInput = lastRow.querySelector('.nama-biaya');
    const keteranganInput = lastRow.querySelector('input[name*="[keterangan]"]');

    // console.log('Elements found:', {
    //     select: !!select,
    //     nominalInput: !!nominalInput,
    //     namaBiayaInput: !!namaBiayaInput,
    //     keteranganInput: !!keteranganInput
    // });

    if (select) {
        select.value = data.master_biaya_tambahan_id;
        // console.log('Select value set to:', data.master_biaya_tambahan_id);
    }
    if (nominalInput) {
        nominalInput.value = formatNumber(data.nominal);
        // console.log('Nominal value set to:', formatNumber(data.nominal));
    }
    if (namaBiayaInput) {
        namaBiayaInput.value = data.nama_biaya;
        // console.log('Nama biaya value set to:', data.nama_biaya);
    }
    if (keteranganInput) {
        keteranganInput.value = data.keterangan;
        // console.log('Keterangan value set to:', data.keterangan);
    }

    biayaTambahanIndex++;
    updateBiayaTambahanNumbers();

    // Add event listener to nominal input
    if (nominalInput) {
        nominalInput.addEventListener('input', function() {
            calculateTotal();
        });
    }

    calculateTotal();
}

// Show validation errors and session alerts with SweetAlert2
document.addEventListener('DOMContentLoaded', function() {
    // Show validation errors with SweetAlert2
    @if ($errors->any())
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
    @endif

    // Show session alerts with SweetAlert2
    @if (session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#28a745',
            confirmButtonText: 'OK'
        });
    @endif

    @if (session('error'))
        Swal.fire({
            title: 'Error!',
            text: '{{ session('error') }}',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    @endif

// Form validation and submission with SweetAlert2
    const form = document.getElementById('poForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Get which button was clicked
            const actionType = e.submitter ? e.submitter.value : 'update';
            // console.log('PO Edit action type:', actionType);

            // Client-side validation
            const jenisBarangSelect = document.getElementById('jenis_barang_id');
            const isOthers = jenisBarangSelect && jenisBarangSelect.options[jenisBarangSelect.selectedIndex] &&
                            jenisBarangSelect.options[jenisBarangSelect.selectedIndex].text === 'OTHERS';

            // Check if there's at least 1 item
            const itemRows = document.querySelectorAll('.item-row');
            if (itemRows.length === 0) {
                Swal.fire({
                    title: 'Perhatian!',
                    text: 'Minimal harus ada 1 item',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
                return;
            }

            let validationErrors = [];

            // Check if non-inventory mode is active
            const isGlobalNonInventory = document.getElementById('po-type-non-inventory')?.checked || false;

            itemRows.forEach((row, index) => {
                const sparepartSelect = row.querySelector('.sparepart-select');
                const merekSelect = row.querySelector('.merek-select');
                const manualMerekInput = row.querySelector('.manual-merek-input');
                const nomorPartInput = row.querySelector('input[name*="[nomor_part]"]');
                const namaPartInput = row.querySelector('input[name*="[nama_part]"]');
                const nonInventoryInputFields = row.querySelector('.non-inventory-input-fields');
                const manualNomorPartInput = row.querySelector('input[name*="[manual_nomor_part]"]');
                const manualNamaPartInput = row.querySelector('input[name*="[manual_nama_part]"]');
                
                // Check if non-inventory fields are visible
                const isNonInventoryVisible = nonInventoryInputFields && 
                    window.getComputedStyle(nonInventoryInputFields).display !== 'none';
                
                // Check if sparepart select is visible (inventory mode)
                const isSparepartVisible = sparepartSelect && 
                    window.getComputedStyle(sparepartSelect).display !== 'none';

                if (isOthers) {
                    // For OTHERS, check manual inputs
                    if (!nomorPartInput || !nomorPartInput.value.trim()) {
                        validationErrors.push(`Baris ${index + 1}: Nomor Part wajib diisi`);
                    }
                    if (!namaPartInput || !namaPartInput.value.trim()) {
                        validationErrors.push(`Baris ${index + 1}: Nama Part wajib diisi`);
                    }
                    if (!manualMerekInput || !manualMerekInput.value.trim()) {
                        validationErrors.push(`Baris ${index + 1}: Nama Merek wajib diisi`);
                    }
                } else if (isGlobalNonInventory) {
                    // For non-inventory mode, check non-inventory manual inputs
                    // Only validate if non-inventory fields are visible (meaning this row is in non-inventory mode)
                    if (isNonInventoryVisible && manualNamaPartInput) {
                        // manual_nomor_part is optional - will be auto-generated if empty
                        // if (!manualNomorPartInput || !manualNomorPartInput.value.trim()) {
                        //     validationErrors.push(`Baris ${index + 1}: Nomor Part wajib diisi`);
                        // }
                        if (!manualNamaPartInput.value || !manualNamaPartInput.value.trim()) {
                            validationErrors.push(`Baris ${index + 1}: Nama Part wajib diisi`);
                        }
                        if (!merekSelect || !merekSelect.value) {
                            validationErrors.push(`Baris ${index + 1}: Merek wajib dipilih`);
                        }
                    }
                    // Skip validation for rows that are not yet in non-inventory mode
                } else if (!isGlobalNonInventory && isSparepartVisible) {
                    // For inventory mode, check dropdowns (only if sparepart select is visible)
                    if (!sparepartSelect || !sparepartSelect.value) {
                        validationErrors.push(`Baris ${index + 1}: Sparepart wajib dipilih`);
                    }
                    if (!merekSelect || !merekSelect.value) {
                        validationErrors.push(`Baris ${index + 1}: Merek wajib dipilih`);
                    }
                }
            });

            // If there are validation errors, show them and stop
            if (validationErrors.length > 0) {
                Swal.fire({
                    title: 'Perhatian!',
                    html: `
                        <div class="text-left">
                            <p>Mohon perbaiki error berikut:</p>
                            <ul class="text-left">
                                ${validationErrors.map(error => `<li>${error}</li>`).join('')}
                            </ul>
                        </div>
                    `,
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
                return;
            }

            var title = actionType === 'submit' ? 'Konfirmasi Submit PO' : 'Konfirmasi Simpan Perubahan';
            var text = actionType === 'submit' ?
                      'Apakah Anda yakin ingin submit Purchase Order ini? PO akan langsung dikirim untuk approval.' :
                      'Apakah Anda yakin ingin menyimpan perubahan Purchase Order ini?';
            var confirmText = actionType === 'submit' ? 'Ya, Submit PO!' : 'Ya, Simpan!';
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
                    // console.log('Form submission confirmed');
                    try {
                        // Unformat all number inputs before submission
                        const numberInputs = form.querySelectorAll('.qty-requested, .qty-ordered, .unit-price, .nominal-biaya, #discount_amount');
                        // console.log('Found number inputs:', numberInputs.length);
                        numberInputs.forEach(input => {
                            if (input.value) {
                                const unformatted = unformatNumber(input.value);
                                input.value = unformatted;
                                // console.log('Unformatted input:', input.name, 'from', input.value, 'to', unformatted);
                            }
                        });

                        // Ensure all biaya tambahan inputs are valid numbers
                        const biayaInputs = form.querySelectorAll('.nominal-biaya');
                        biayaInputs.forEach((input, index) => {
                            const value = input.value.trim();
                            if (value === '' || isNaN(value) || value.includes(',') || value.includes('.')) {
                                input.value = '0';
                            }
                        });

                        // Add action_type to form before submit
                        const actionTypeInput = document.createElement('input');
                        actionTypeInput.type = 'hidden';
                        actionTypeInput.name = 'action_type';
                        actionTypeInput.value = actionType;
                        this.appendChild(actionTypeInput);

                        // console.log('PO Edit submitting with action:', actionType);

                        // Submit the form
                        this.submit();

                    } catch (error) {
                        console.error('Error during form submit:', error);
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan saat memproses form: ' + error.message,
                            icon: 'error',
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'OK'
                        });
                    }
                }
            });
        });
    }

    // Toggle global non-inventory setting for all items
    function toggleGlobalNonInventory() {
        var isGlobalNonInventory = document.getElementById('po-type-non-inventory').checked;
        var rows = document.querySelectorAll('.item-row');
        var table = document.getElementById('itemsTable');

        // Keep Sparepart column header visible
        var sparepartHeader = table.querySelector('thead tr th:nth-child(2)'); // Sparepart column
        sparepartHeader.style.display = 'table-cell';

        rows.forEach(function(row) {
            var sparepartSelect = row.querySelector('.sparepart-select');
            var merekSelect = row.querySelector('.merek-select');
            var manualInputFields = row.querySelector('.manual-input-fields');
            var manualMerekInput = row.querySelector('.manual-merek-input');
            var nonInventoryInputFields = row.querySelector('.non-inventory-input-fields');
            var nonInventoryMerekInput = row.querySelector('.non-inventory-merek-input');

            // Keep Sparepart column cell visible
            var sparepartCell = row.querySelector('td:nth-child(2)'); // Sparepart column cell
            sparepartCell.style.display = 'table-cell';

            if (isGlobalNonInventory) {
                // Non-inventory mode - enable manual input for sparepart, keep dropdown for merek
                // Hide sparepart dropdown, show non-inventory manual inputs
                sparepartSelect.style.display = 'none';
                if ($(sparepartSelect).hasClass('select2-hidden-accessible')) {
                    $(sparepartSelect).select2('destroy');
                }
                sparepartSelect.disabled = true;
                sparepartSelect.required = false;
                $(sparepartSelect).val('').trigger('change');

                // Keep original merek dropdown visible and enabled
                merekSelect.style.display = 'block';
                merekSelect.disabled = false;
                merekSelect.required = true;

                // Hide manual inputs for OTHERS, show non-inventory inputs
                if (manualInputFields) manualInputFields.style.display = 'none';
                if (manualMerekInput) manualMerekInput.style.display = 'none';
                if (nonInventoryInputFields) nonInventoryInputFields.style.display = 'block';
                if (nonInventoryMerekInput) nonInventoryMerekInput.style.display = 'none';

                // Enable non-inventory inputs
                if (nonInventoryInputFields) {
                    nonInventoryInputFields.querySelectorAll('input').forEach(input => {
                        input.disabled = false;
                        input.required = true;
                    });
                }
                if (nonInventoryMerekInput) {
                    nonInventoryMerekInput.disabled = true;
                    nonInventoryMerekInput.required = false;
                }

                // Preserve existing data - copy from readonly to manual fields
                var nomorPartInput = row.querySelector('input[name*="[nomor_part]"]');
                var namaPartInput = row.querySelector('input[name*="[nama_part]"]');
                var manualNomorPartInput = row.querySelector('input[name*="[manual_nomor_part]"]');
                var manualNamaPartInput = row.querySelector('input[name*="[manual_nama_part]"]');

                if (!manualNomorPartInput.value && nomorPartInput.value) {
                    manualNomorPartInput.value = nomorPartInput.value;
                }
                if (!manualNamaPartInput.value && namaPartInput.value) {
                    manualNamaPartInput.value = namaPartInput.value;
                }
            } else {
                // Inventory mode - enable dropdown, disable manual input
                sparepartSelect.style.display = 'block';
                sparepartSelect.disabled = false;
                sparepartSelect.required = true;

                // Show original merek dropdown, hide non-inventory merek dropdown
                merekSelect.style.display = 'block';
                merekSelect.disabled = false;
                merekSelect.required = true;

                // Show manual inputs for OTHERS, hide non-inventory inputs
                if (manualInputFields) manualInputFields.style.display = 'none';
                if (manualMerekInput) manualMerekInput.style.display = 'none';
                if (nonInventoryInputFields) nonInventoryInputFields.style.display = 'none';
                if (nonInventoryMerekInput) nonInventoryMerekInput.style.display = 'none';

                // Hide non-inventory merek dropdown and clear its value
                var nonInventoryMerekSelect = row.querySelector('.non-inventory-merek-select');
                if (nonInventoryMerekSelect) {
                    nonInventoryMerekSelect.style.display = 'none';
                    nonInventoryMerekSelect.disabled = true;
                    nonInventoryMerekSelect.required = false;
                    // Add hidden input to preserve value when disabled
                    if (nonInventoryMerekSelect.value) {
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = nonInventoryMerekSelect.name;
                        hiddenInput.value = nonInventoryMerekSelect.value;
                        nonInventoryMerekSelect.parentNode.appendChild(hiddenInput);
                    }
                    nonInventoryMerekSelect.value = '';
                }

                // Disable non-inventory inputs
                if (nonInventoryInputFields) {
                    nonInventoryInputFields.querySelectorAll('input').forEach(input => {
                        input.disabled = true;
                        input.required = false;
                        // Add hidden input to preserve value when disabled
                        if (input.value) {
                            const hiddenInput = document.createElement('input');
                            hiddenInput.type = 'hidden';
                            hiddenInput.name = input.name;
                            hiddenInput.value = input.value;
                            input.parentNode.appendChild(hiddenInput);
                        }
                        input.value = '';
                    });
                }
                if (nonInventoryMerekInput) {
                    nonInventoryMerekInput.disabled = true;
                    nonInventoryMerekInput.required = false;
                    // Add hidden input to preserve value when disabled
                    if (nonInventoryMerekInput.value) {
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = nonInventoryMerekInput.name;
                        hiddenInput.value = nonInventoryMerekInput.value;
                        nonInventoryMerekInput.parentNode.appendChild(hiddenInput);
                    }
                    nonInventoryMerekInput.value = '';
                }

                // Preserve existing data - copy from manual to readonly fields
                var nomorPartInput = row.querySelector('input[name*="[nomor_part]"]');
                var namaPartInput = row.querySelector('input[name*="[nama_part]"]');
                var manualNomorPartInput = row.querySelector('input[name*="[manual_nomor_part]"]');
                var manualNamaPartInput = row.querySelector('input[name*="[manual_nama_part]"]');

                if (!nomorPartInput.value && manualNomorPartInput.value) {
                    nomorPartInput.value = manualNomorPartInput.value;
                }
                if (!namaPartInput.value && manualNamaPartInput.value) {
                    namaPartInput.value = manualNamaPartInput.value;
                }

                // Re-initialize Select2 for sparepart if not already initialized
                if (!$(sparepartSelect).hasClass('select2-hidden-accessible')) {
                    $(sparepartSelect).select2({
                        theme: 'bootstrap-5',
                        width: '100%',
                        placeholder: 'Pilih Sparepart (ketik untuk mencari...)',
                        allowClear: true,
                        ajax: {
                            url: '{{ route("purchase-order.sparepart.data") }}',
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

                                var results = [];
                                data.forEach(function(item, index) {
                                    results.push({
                                        id: item.id,
                                        text: item.nomor_part + ' - ' + item.nama_part + ' (Stock: ' + (item.current_stock || 0) + ')',
                                        nomor_part: item.nomor_part,
                                        nama_part: item.nama_part,
                                        nama_merek: item.nama_merek || '-',
                                        current_stock: item.current_stock || 0
                                    });
                                });

                                return {
                                    results: results,
                                    pagination: {
                                        more: false
                                    }
                                };
                            },
                            cache: true
                        },
                        language: {
                            noResults: function() {
                                return "Tidak ada sparepart yang ditemukan";
                            },
                            searching: function() {
                                return "Mencari...";
                            }
                        }
                    });
                }
            }
        });
    }

    // Add event listener for PO type radio buttons
    var poTypeInventory = document.getElementById('po-type-inventory');
    var poTypeNonInventory = document.getElementById('po-type-non-inventory');
    if (poTypeInventory) {
        poTypeInventory.addEventListener('change', function() {
            toggleGlobalNonInventory();
            filterOrderListsByPOType();
        });
    }
    if (poTypeNonInventory) {
        poTypeNonInventory.addEventListener('change', function() {
            toggleGlobalNonInventory();
            filterOrderListsByPOType();
        });
    }
    
    // Initial call to apply non-inventory mode if needed
    if (poTypeNonInventory && poTypeNonInventory.checked) {
        setTimeout(function() {
            toggleGlobalNonInventory();
        }, 100);
    }
    
    // Initial filter on page load
    filterOrderListsByPOType();
});
</script>

<!-- TinyMCE Script -->
<script src="https://cdn.tiny.cloud/1/zoo0mb0tzvr9siud3p0gbx7ze5qwj7r71s4g4n2apbeirxgz/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
// Initialize TinyMCE for keterangan field
document.addEventListener('DOMContentLoaded', function() {
    tinymce.init({
        selector: '#keterangan',
        height: 200,
        menubar: false,
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | ' +
            'bold italic backcolor | alignleft aligncenter ' +
            'alignright alignjustify | bullist numlist outdent indent | ' +
            'removeformat | help',
        // content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif; font-size: 8px; }',
        setup: function (editor) {
            editor.on('change', function () {
                editor.save();
            });
        }
    });
});
</script>
@endpush
