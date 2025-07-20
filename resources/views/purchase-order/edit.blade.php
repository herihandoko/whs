@extends('layouts.admin')

@section('title', 'Edit Purchase Order')

@section('content')
<style>
    #itemsTable {
        font-size: 0.875rem;
    }
    
    #itemsTable th,
    #itemsTable td {
        vertical-align: middle;
        padding: 0.5rem;
    }
    
    #itemsTable .form-control,
    #itemsTable .form-select {
        font-size: 0.875rem;
        padding: 0.375rem 0.5rem;
    }
    
    #itemsTable .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .table-responsive {
        margin-bottom: 0;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Edit Purchase Order</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('documentation.index') }}" class="dt-button create-new btn btn-info me-1" target="_blank">
                            <i data-feather="book-open"></i> Knowledge
                        </a>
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
                    
                    <!-- Header Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="nomor_po" class="form-label">Nomor PO <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nomor_po') is-invalid @enderror" 
                                       id="nomor_po" name="nomor_po" value="{{ old('nomor_po', $purchaseOrder->nomor_po) }}" required>
                                @error('nomor_po')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="supplier_id" class="form-label">Supplier <span class="text-danger">*</span></label>
                                <select class="form-control select2 @error('supplier_id') is-invalid @enderror" 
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
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-1">
                                <label for="tanggal_po" class="form-label">Tanggal PO <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_po') is-invalid @enderror" 
                                       id="tanggal_po" name="tanggal_po" 
                                       value="{{ old('tanggal_po', $purchaseOrder->tanggal_po ? $purchaseOrder->tanggal_po->format('Y-m-d') : '') }}" required>
                                @error('tanggal_po')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-1">
                                <label for="tanggal_dibutuhkan" class="form-label">Tanggal Dibutuhkan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_dibutuhkan') is-invalid @enderror" 
                                       id="tanggal_dibutuhkan" name="tanggal_dibutuhkan" 
                                       value="{{ old('tanggal_dibutuhkan', $purchaseOrder->tanggal_dibutuhkan ? $purchaseOrder->tanggal_dibutuhkan->format('Y-m-d') : '') }}" required>
                                @error('tanggal_dibutuhkan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-1">
                                <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                                <select class="form-control @error('priority') is-invalid @enderror" 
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

                    <!-- Financial Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea class="form-control @error('remarks') is-invalid @enderror" 
                                          id="remarks" name="remarks" rows="3">{{ old('remarks', $purchaseOrder->remarks) }}</textarea>
                                @error('remarks')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="payment_remarks" class="form-label">Payment Remarks</label>
                                <textarea class="form-control @error('payment_remarks') is-invalid @enderror" 
                                          id="payment_remarks" name="payment_remarks" rows="3">{{ old('payment_remarks', $purchaseOrder->payment_remarks) }}</textarea>
                                @error('payment_remarks')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label for="ppn_percentage" class="form-label">PPN (%)</label>
                                <input type="number" class="form-control @error('ppn_percentage') is-invalid @enderror" 
                                       id="ppn_percentage" name="ppn_percentage" min="0" max="100" step="0.01" 
                                       value="{{ old('ppn_percentage', $purchaseOrder->ppn_percentage) }}">
                                @error('ppn_percentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label for="pph23_amount" class="form-label">PPH23</label>
                                <input type="number" class="form-control @error('pph23_amount') is-invalid @enderror" 
                                       id="pph23_amount" name="pph23_amount" min="0" step="0.01" 
                                       value="{{ old('pph23_amount', $purchaseOrder->pph23_amount) }}">
                                @error('pph23_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label for="discount_percentage" class="form-label">Discount (%)</label>
                                <input type="number" class="form-control @error('discount_percentage') is-invalid @enderror" 
                                       id="discount_percentage" name="discount_percentage" min="0" max="100" step="0.01" 
                                       value="{{ old('discount_percentage', $purchaseOrder->discount_percentage) }}">
                                @error('discount_percentage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-1">
                                <label for="discount_amount" class="form-label">Discount Amount</label>
                                <input type="number" class="form-control @error('discount_amount') is-invalid @enderror" 
                                       id="discount_amount" name="discount_amount" min="0" step="0.01" 
                                       value="{{ old('discount_amount', $purchaseOrder->discount_amount) }}">
                                @error('discount_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $purchaseOrder->keterangan) }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label">
                                    <i data-feather="check-square" class="me-1"></i>
                                    Pilih Order List (Opsional)
                                </label>
                                <small class="form-text text-muted d-block mb-2">
                                    <i data-feather="info" class="me-1"></i>
                                    Hanya menampilkan Order List yang aktif (Draft) dan belum diproses
                                </small>
                                
                                <!-- Search and Filter Section -->
                                <div class="row mb-3">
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
                                
                                <div class="order-list-checkboxes border rounded p-3" id="order-list-checkboxes" style="max-height: 300px; overflow-y: auto;">
                                    @if($orderLists->count() > 0)
                                        @foreach($orderLists as $ol)
                                            @php
                                                $categoryClass = $ol->category === 'urgent' ? 'bg-danger' : 'bg-info';
                                                $categoryText = $ol->category === 'urgent' ? 'Urgent' : 'Normal';
                                                $isSelected = in_array($ol->id, $purchaseOrder->orderLists->pluck('id')->toArray());
                                            @endphp
                                            <div class="form-check mb-2 order-list-item" 
                                                 data-nomor="{{ $ol->nomor_ol }}" 
                                                 data-unit="{{ $ol->unit_name }}" 
                                                 data-category="{{ $ol->category }}">
                                                <input type="checkbox" class="form-check-input order-list-checkbox" 
                                                       id="order-list-{{ $ol->id }}" value="{{ $ol->id }}" 
                                                       {{ $isSelected ? 'checked' : '' }}
                                                       onchange="handleOrderListSelection({{ $ol->id }}, this.checked)">
                                                <label class="form-check-label" for="order-list-{{ $ol->id }}">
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
                                        <div class="text-muted text-center py-3">
                                            <i data-feather="info" class="me-1"></i>
                                            Tidak ada Order List yang aktif (Draft) yang tersedia
                                            <br>
                                            <small>Semua Order List sudah diproses atau dalam status lain</small>
                                        </div>
                                    @endif
                                </div>
                                <small class="form-text text-muted">Pilih Order List untuk mengisi item secara otomatis</small>
                                <div class="mt-2">
                                    <button type="button" class="btn btn-info btn-sm" onclick="clearAllOrderListItems()">
                                        <i data-feather="refresh-cw"></i> Clear Items dari OL
                                    </button>
                                    <small class="form-text text-muted d-block mt-1">Klik untuk menghapus items yang berasal dari Order List</small>
                                </div>
                                <!-- Hidden inputs for form submission -->
                                <div id="order-list-hidden-inputs">
                                    @foreach($purchaseOrder->orderLists as $ol)
                                        <input type="hidden" name="order_list_ids[]" value="{{ $ol->id }}">
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Items Section -->
                    <div class="row">
                        <div class="col-12">
                            <h5>Detail Items</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="itemsTable">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="15%">Sparepart</th>
                                            <th width="10%">Merek</th>
                                            <th width="10%">Satuan</th>
                                            <th width="8%">Qty Requested</th>
                                            <th width="8%">Qty Ordered</th>
                                            <th width="12%">Unit Price</th>
                                            <th width="12%">Total Price</th>
                                            <th width="10%">Keterangan</th>
                                            <th width="10%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsBody">
                                        <!-- Baris item akan di-render oleh JS -->
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-success mt-2" onclick="addItemRow()"><i class="fas fa-plus"></i> Tambah Item</button>
                        </div>
                    </div>

                    <hr>

                    <!-- Summary -->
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
                                        <td><strong>PPH 23:</strong></td>
                                        <td class="text-end">
                                            <span id="pph23Display">Rp 0</span>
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

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Update PO
                            </button>
                        </div>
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
            <select class="form-control sparepart-select" name="details[{index}][sparepart_id]" required>
                <option value="">Pilih Sparepart</option>
            </select>
            <input type="hidden" name="details[{index}][nomor_part]" class="nomor-part">
            <input type="hidden" name="details[{index}][nama_part]" class="nama-part">
            <input type="hidden" name="details[{index}][nama_merek]" class="nama-merek">
        </td>
        <td>
            <select class="form-control merek-select" name="details[{index}][merek_id]" required>
                <option value="">Pilih Merek</option>
                @foreach($merek as $m)
                    <option value="{{ $m->id }}">{{ $m->nama_merek }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <select class="form-control satuan-select" name="details[{index}][satuan_id]" required>
                <option value="">Pilih Satuan</option>
                @foreach($satuan as $s)
                    <option value="{{ $s->id }}">{{ $s->nama_satuan }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="number" class="form-control qty-requested" 
                   name="details[{index}][qty_requested]" min="1" required>
        </td>
        <td>
            <input type="number" class="form-control qty-ordered" 
                   name="details[{index}][qty_ordered]" min="1" required>
        </td>
        <td>
            <input type="number" class="form-control unit-price" 
                   name="details[{index}][unit_price]" min="0" step="0.01" required>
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

@endsection

@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
            'qty_requested' => $d->qty_requested,
            'qty_ordered' => $d->qty_ordered,
            'unit_price' => $d->unit_price,
            'keterangan' => $d->keterangan,
        ];
    });
@endphp
var spareparts = @json($spareparts);
var satuan = @json($satuan);
var merek = @json($merek);
var existingDetails = @json($details);

let itemCounter = 0;

function renderItems() {
    const tbody = document.getElementById('itemsBody');
    tbody.innerHTML = '';
    existingDetails.forEach((detail, idx) => {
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
        keterangan: ''
    };
    const tr = document.createElement('tr');
    tr.className = 'item-row';
    tr.innerHTML = `
        <td class="item-no">${itemCounter}</td>
        <td>
            <select class="form-control sparepart-select" name="details[${idx}][sparepart_id]" required>
                <option value="">Pilih Sparepart</option>
                ${spareparts.map(sp => `<option value="${sp.id}" ${detail.sparepart_id == sp.id ? 'selected' : ''}>${sp.nomor_part} - ${sp.nama_part}</option>`).join('')}
            </select>
            <input type="hidden" name="details[${idx}][nomor_part]" class="nomor-part" value="${detail.nomor_part || ''}">
            <input type="hidden" name="details[${idx}][nama_part]" class="nama-part" value="${detail.nama_part || ''}">
            <input type="hidden" name="details[${idx}][nama_merek]" class="nama-merek" value="${detail.nama_merek || ''}">
        </td>
        <td>
            <select class="form-control merek-select" name="details[${idx}][merek_id]" required>
                <option value="">Pilih Merek</option>
                ${merek.map(m => `<option value="${m.id}" ${(detail.merek_id == m.id || (detail.merek_id == null && detail.nama_merek && detail.nama_merek.toUpperCase() == m.nama_merek.toUpperCase())) ? 'selected' : ''}>${m.nama_merek}</option>`).join('')}
            </select>
        </td>
        <td>
            <select class="form-control satuan-select" name="details[${idx}][satuan_id]" required>
                <option value="">Pilih Satuan</option>
                ${satuan.map(s => `<option value="${s.id}" ${(detail.satuan_id == s.id || (detail.satuan_id == null && detail.nama_satuan && detail.nama_satuan.toUpperCase() == s.nama_satuan.toUpperCase())) ? 'selected' : ''}>${s.nama_satuan}</option>`).join('')}
            </select>
        </td>
        <td>
            <input type="number" class="form-control qty-requested" name="details[${idx}][qty_requested]" value="${detail.qty_requested}" min="1" required>
        </td>
        <td>
            <input type="number" class="form-control qty-ordered" name="details[${idx}][qty_ordered]" value="${detail.qty_ordered}" min="1" required>
        </td>
        <td>
            <input type="number" class="form-control unit-price" name="details[${idx}][unit_price]" value="${detail.unit_price}" min="0" step="0.01" required>
        </td>
        <td>
            <input type="text" class="form-control total-price" value="${(detail.qty_ordered * detail.unit_price).toLocaleString('id-ID')}" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${idx}][keterangan]" value="${detail.keterangan || ''}">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItemRow(this)"><i class="fas fa-trash"></i></button>
        </td>
    `;
    document.getElementById('itemsBody').appendChild(tr);
    // Inisialisasi Select2 untuk baris baru
    $(tr).find('.sparepart-select').select2({ theme: 'bootstrap-5', width: '100%' });
    $(tr).find('.merek-select').select2({ theme: 'bootstrap-5', width: '100%' });
    $(tr).find('.satuan-select').select2({ theme: 'bootstrap-5', width: '100%' });
}

function removeItemRow(btn) {
    btn.closest('tr').remove();
    // Optionally, re-number item-no
}

document.addEventListener('DOMContentLoaded', function() {
    renderItems();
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
        if (sparepartSelect) {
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
                    
                    return $(`
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>${data.nomor_part || ''}</strong><br>
                                <small>${data.nama_part || ''}</small>
                            </div>
                            <span class="badge rounded-pill badge-light-info">Stock: ${data.current_stock || 0}</span>
                        </div>
                    `);
                },
                templateSelection: function(data) {
                    if (!data.id) return data.text;
                    return (data.nomor_part || '') + ' - ' + (data.nama_part || '');
                }
            });

            // Add event handlers directly to this Select2 instance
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
        
        // Quantity and price change
        const qtyOrdered = lastRow.querySelector('.qty-ordered');
        const unitPrice = lastRow.querySelector('.unit-price');
        const totalPrice = lastRow.querySelector('.total-price');
        
        [qtyOrdered, unitPrice].forEach(input => {
            input.addEventListener('input', function() {
                calculateItemTotal(this);
            });
        });
        
        // Qty requested change
        const qtyRequested = lastRow.querySelector('.qty-requested');
        qtyRequested.addEventListener('input', function() {
            const qtyOrdered = this.closest('tr').querySelector('.qty-ordered');
            if (!qtyOrdered.value) {
                qtyOrdered.value = this.value;
                calculateItemTotal(qtyOrdered);
            }
        });
    }
}

// Calculate item total
function calculateItemTotal(input) {
    const row = input.closest('tr');
    const qty = parseFloat(row.querySelector('.qty-ordered').value) || 0;
    const price = parseFloat(row.querySelector('.unit-price').value) || 0;
    const total = qty * price;
    
    row.querySelector('.total-price').value = total.toLocaleString('id-ID');
    calculateTotal();
}

// Calculate total amount
function calculateTotal() {
    let subtotal = 0;
    const rows = document.querySelectorAll('.item-row');
    
    rows.forEach(row => {
        const qty = parseFloat(row.querySelector('.qty-ordered').value) || 0;
        const price = parseFloat(row.querySelector('.unit-price').value) || 0;
        subtotal += qty * price;
    });
    
    const totalAmountElement = document.getElementById('totalAmount');
    if (totalAmountElement) {
        totalAmountElement.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    }
    // Calculate financial components
    calculateFinancialComponents(subtotal);
}
function calculateFinancialComponents(subtotal) {
    const discountPercentageElement = document.getElementById('discount_percentage');
    const discountAmountElement = document.getElementById('discount_amount');
    const ppnPercentageElement = document.getElementById('ppn_percentage');
    const pph23AmountElement = document.getElementById('pph23_amount');
    const discountPercentage = discountPercentageElement ? parseFloat(discountPercentageElement.value) || 0 : 0;
    const discountAmount = discountAmountElement ? parseFloat(discountAmountElement.value) || 0 : 0;
    const ppnPercentage = ppnPercentageElement ? parseFloat(ppnPercentageElement.value) || 0 : 0;
    const pph23Amount = pph23AmountElement ? parseFloat(pph23AmountElement.value) || 0 : 0;
    const validatedDiscountPercentage = Math.max(0, Math.min(100, discountPercentage));
    const validatedDiscountAmount = Math.max(0, discountAmount);
    const validatedPpnPercentage = Math.max(0, Math.min(100, ppnPercentage));
    const validatedPph23Amount = Math.max(0, pph23Amount);
    if (discountPercentageElement && discountPercentage !== validatedDiscountPercentage) {
        discountPercentageElement.value = validatedDiscountPercentage;
    }
    if (discountAmountElement && discountAmount !== validatedDiscountAmount) {
        discountAmountElement.value = validatedDiscountAmount;
    }
    if (ppnPercentageElement && ppnPercentage !== validatedPpnPercentage) {
        ppnPercentageElement.value = validatedPpnPercentage;
    }
    if (pph23AmountElement && pph23Amount !== validatedPph23Amount) {
        pph23AmountElement.value = validatedPph23Amount;
    }
    const discountFromPercentage = (subtotal * validatedDiscountPercentage) / 100;
    const totalDiscount = discountFromPercentage + validatedDiscountAmount;
    const subtotalAfterDiscount = Math.max(0, subtotal - totalDiscount);
    const ppnAmount = (subtotalAfterDiscount * validatedPpnPercentage) / 100;
    const grandTotal = subtotalAfterDiscount + ppnAmount;
    updateFinancialDisplay(subtotal, totalDiscount, subtotalAfterDiscount, ppnAmount, validatedPph23Amount, grandTotal);
}
function updateFinancialDisplay(subtotal, totalDiscount, subtotalAfterDiscount, ppnAmount, pph23Amount, grandTotal) {
    const displays = {
        'subtotalDisplay': subtotal,
        'discountDisplay': totalDiscount,
        'subtotalAfterDiscountDisplay': subtotalAfterDiscount,
        'ppnDisplay': ppnAmount,
        'pph23Display': pph23Amount,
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
    updateHiddenFinancialFields(subtotal, totalDiscount, subtotalAfterDiscount, ppnAmount, pph23Amount, grandTotal);
}
function updateHiddenFinancialFields(subtotal, totalDiscount, subtotalAfterDiscount, ppnAmount, pph23Amount, grandTotal) {
    const hiddenFields = [
        { name: 'calculated_subtotal', value: subtotal },
        { name: 'calculated_discount_total', value: totalDiscount },
        { name: 'calculated_subtotal_after_discount', value: subtotalAfterDiscount },
        { name: 'calculated_ppn_amount', value: ppnAmount },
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
        'pph23_amount'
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
    attachFinancialFieldListeners();
    calculateTotal();
});

// Form validation
document.getElementById('poForm').addEventListener('submit', function(e) {
    const items = document.querySelectorAll('.item-row');
    if (items.length === 0) {
        e.preventDefault();
        alert('Minimal harus ada 1 item');
        return false;
    }
    
    // Validate all required fields
    const requiredFields = this.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        alert('Mohon lengkapi semua field yang wajib diisi');
        return false;
    }
});

// Handle Order List selection
function handleOrderListSelection(olId, isChecked) {
    if (isChecked) {
        selectedOrderLists.push(olId);
        addOrderListHiddenInput(olId);
    } else {
        selectedOrderLists = selectedOrderLists.filter(id => id !== olId);
        removeOrderListHiddenInput(olId);
    }

    // Load items from selected Order Lists
    if (selectedOrderLists.length > 0) {
        loadOrderListItems();
    } else {
        // Clear items when no Order List selected
        document.getElementById('itemsBody').innerHTML = '';
        itemIndex = 0;
        calculateTotal();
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

// Load Order List items
function loadOrderListItems() {
    // Clear existing items
    document.getElementById('itemsBody').innerHTML = '';
    itemIndex = 0;
    
    // Show loading indicator
    const loadingDiv = document.createElement('div');
    loadingDiv.id = 'loading-ol-items';
    loadingDiv.innerHTML = '<div class="alert alert-info">Loading items dari Order List...</div>';
    document.querySelector('.card-body').insertBefore(loadingDiv, document.querySelector('.card-body').firstChild);
    
    let totalItems = 0;
    let processedOLs = 0;
    
    // Load items from selected OLs
    selectedOrderLists.forEach(olId => {
        fetch(`/purchase-order/order-list/${olId}/items`)
            .then(response => response.json())
            .then(items => {
                items.forEach(item => {
                    addItemFromOrderList(item, olId);
                    totalItems++;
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
            
            // Reinitialize feather icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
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
    if (item.merek_id) {
        lastRow.querySelector('.merek-select').value = item.merek_id;
    }
    if (item.satuan_id) {
        lastRow.querySelector('.satuan-select').value = item.satuan_id;
    }
    lastRow.querySelector('.qty-requested').value = item.qty_requested;
    lastRow.querySelector('.qty-ordered').value = item.qty_ordered;
    lastRow.querySelector('.unit-price').value = item.unit_price;
    lastRow.querySelector('.total-price').value = (item.qty_ordered * item.unit_price).toLocaleString('id-ID');
    
    // Initialize Select2 for sparepart dropdown with pre-selected value
    const sparepartSelect = lastRow.querySelector('.sparepart-select');
    if (sparepartSelect) {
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
                
                return $(`
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>${data.nomor_part || ''}</strong><br>
                            <small>${data.nama_part || ''}</small>
                        </div>
                        <span class="badge rounded-pill badge-light-info">Stock: ${data.current_stock || 0}</span>
                    </div>
                `);
            },
            templateSelection: function(data) {
                if (!data.id) return data.text;
                return (data.nomor_part || '') + ' - ' + (data.nama_part || '');
            }
        });

        // Set the selected option with the sparepart data from Order List
        const selectedText = item.nomor_part + ' - ' + item.nama_part;
        const newOption = new Option(selectedText, item.sparepart_id, true, true);
        $(sparepartSelect).append(newOption).trigger('change');

        // Add event handlers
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
    
    itemIndex++;
    updateItemNumbers();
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

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Select2 for supplier
    $('#supplier_id').select2({
        placeholder: 'Pilih Supplier',
        allowClear: true,
        width: '100%'
    });
    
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
});
</script>
@endpush 