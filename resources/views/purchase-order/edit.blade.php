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
                            <div class="mb-3">
                                <label for="nomor_po" class="form-label">Nomor PO <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nomor_po') is-invalid @enderror" 
                                       id="nomor_po" name="nomor_po" value="{{ old('nomor_po', $purchaseOrder->nomor_po) }}" required>
                                @error('nomor_po')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="supplier_id" class="form-label">Supplier <span class="text-danger">*</span></label>
                                <select class="form-control @error('supplier_id') is-invalid @enderror" 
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
                            <div class="mb-3">
                                <label for="tanggal_po" class="form-label">Tanggal PO <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_po') is-invalid @enderror" 
                                       id="tanggal_po" name="tanggal_po" 
                                       value="{{ old('tanggal_po', $purchaseOrder->tanggal_po) }}" required>
                                @error('tanggal_po')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="tanggal_dibutuhkan" class="form-label">Tanggal Dibutuhkan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_dibutuhkan') is-invalid @enderror" 
                                       id="tanggal_dibutuhkan" name="tanggal_dibutuhkan" 
                                       value="{{ old('tanggal_dibutuhkan', $purchaseOrder->tanggal_dibutuhkan) }}" required>
                                @error('tanggal_dibutuhkan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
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

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="order_list_ids" class="form-label">Order List (Opsional)</label>
                                <select class="form-control" id="order_list_ids" name="order_list_ids[]" multiple>
                                    @foreach($orderLists as $ol)
                                        <option value="{{ $ol->id }}" 
                                                {{ in_array($ol->id, $purchaseOrder->orderLists->pluck('id')->toArray()) ? 'selected' : '' }}>
                                            {{ $ol->nomor_ol }} - {{ $ol->keterangan }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Pilih Order List untuk mengisi item secara otomatis</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $purchaseOrder->keterangan) }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                                            <th width="20%">Sparepart</th>
                                            <th width="10%">Qty Requested</th>
                                            <th width="10%">Qty Ordered</th>
                                            <th width="15%">Unit Price</th>
                                            <th width="15%">Total Price</th>
                                            <th width="15%">Keterangan</th>
                                            <th width="10%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsBody">
                                        @foreach($purchaseOrder->details as $index => $detail)
                                        <tr class="item-row">
                                            <td class="item-no">{{ $index + 1 }}</td>
                                            <td>
                                                <select class="form-control sparepart-select" name="details[{{ $index }}][sparepart_id]" required>
                                                    <option value="">Pilih Sparepart</option>
                                                    @foreach($spareparts as $sparepart)
                                                        <option value="{{ $sparepart->id }}" 
                                                                data-nomor="{{ $sparepart->nomor_part }}"
                                                                data-nama="{{ $sparepart->nama_part }}"
                                                                data-merek="{{ $sparepart->merek->nama_merek ?? '' }}"
                                                                {{ $detail->sparepart_id == $sparepart->id ? 'selected' : '' }}>
                                                            {{ $sparepart->nomor_part }} - {{ $sparepart->nama_part }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <input type="hidden" name="details[{{ $index }}][nomor_part]" 
                                                       class="nomor-part" value="{{ $detail->nomor_part }}">
                                                <input type="hidden" name="details[{{ $index }}][nama_part]" 
                                                       class="nama-part" value="{{ $detail->nama_part }}">
                                                <input type="hidden" name="details[{{ $index }}][nama_merek]" 
                                                       class="nama-merek" value="{{ $detail->nama_merek }}">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control qty-requested" 
                                                       name="details[{{ $index }}][qty_requested]" 
                                                       value="{{ $detail->qty_requested }}" min="1" required>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control qty-ordered" 
                                                       name="details[{{ $index }}][qty_ordered]" 
                                                       value="{{ $detail->qty_ordered }}" min="1" required>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control unit-price" 
                                                       name="details[{{ $index }}][unit_price]" 
                                                       value="{{ $detail->unit_price }}" min="0" step="0.01" required>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control total-price" 
                                                       value="{{ number_format($detail->qty_ordered * $detail->unit_price, 0, ',', '.') }}" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" 
                                                       name="details[{{ $index }}][keterangan]" 
                                                       value="{{ $detail->keterangan }}">
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this)">
                                                    <i data-feather="trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-success mt-2" onclick="addItem()">
                                <i data-feather="plus"></i> Tambah Item
                            </button>
                        </div>
                    </div>

                    <hr>

                    <!-- Summary -->
                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Total Amount:</strong></td>
                                    <td class="text-end">
                                        <strong id="totalAmount">Rp {{ number_format($purchaseOrder->details->sum(function($detail) { return $detail->qty_ordered * $detail->unit_price; }), 0, ',', '.') }}</strong>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i data-feather="save" class="me-1"></i> Update PO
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
                @foreach($spareparts as $sparepart)
                    <option value="{{ $sparepart->id }}" 
                            data-nomor="{{ $sparepart->nomor_part }}"
                            data-nama="{{ $sparepart->nama_part }}"
                            data-merek="{{ $sparepart->merek->nama_merek ?? '' }}">
                        {{ $sparepart->nomor_part }} - {{ $sparepart->nama_part }}
                    </option>
                @endforeach
            </select>
            <input type="hidden" name="details[{index}][nomor_part]" class="nomor-part">
            <input type="hidden" name="details[{index}][nama_part]" class="nama-part">
            <input type="hidden" name="details[{index}][nama_merek]" class="nama-merek">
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
                <i data-feather="trash"></i>
            </button>
        </td>
    </tr>
</template>

@endsection

@push('js')
<script>
let itemIndex = {{ count($purchaseOrder->details) }};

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
        // Sparepart select change
        const sparepartSelect = lastRow.querySelector('.sparepart-select');
        sparepartSelect.addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            const row = this.closest('tr');
            
            if (option.value) {
                row.querySelector('.nomor-part').value = option.dataset.nomor;
                row.querySelector('.nama-part').value = option.dataset.nama;
                row.querySelector('.nama-merek').value = option.dataset.merek;
            }
        });
        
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
    let total = 0;
    const rows = document.querySelectorAll('.item-row');
    
    rows.forEach(row => {
        const qty = parseFloat(row.querySelector('.qty-ordered').value) || 0;
        const price = parseFloat(row.querySelector('.unit-price').value) || 0;
        total += qty * price;
    });
    
    document.getElementById('totalAmount').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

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

// Initialize
document.addEventListener('DOMContentLoaded', function() {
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