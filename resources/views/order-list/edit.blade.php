@extends('layouts.admin')

@section('title', 'Edit Order List')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Order List</h4>
                <div class="card-tools">
                    <a href="{{ route('order-list.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('order-list.update', $orderList->id) }}" method="POST" id="order-list-form">
                    @csrf
                    @method('PUT')
                    
                    <!-- Header Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nomor_ol" class="form-label">Nomor OL</label>
                                <input type="text" class="form-control" id="nomor_ol" value="{{ $orderList->nomor_ol }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_ol" class="form-label">Tanggal OL <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_ol') is-invalid @enderror" 
                                       id="tanggal_ol" name="tanggal_ol" value="{{ old('tanggal_ol', $orderList->tanggal_ol->format('Y-m-d')) }}" required>
                                @error('tanggal_ol')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit_code" class="form-label">Unit Code <span class="text-danger">*</span></label>
                                <select class="form-control @error('unit_code') is-invalid @enderror" id="unit_code" name="unit_code" required>
                                    <option value="">Pilih Unit</option>
                                    @foreach($units as $unit)
                                    <option value="{{ $unit->kode_unit }}" 
                                            data-unit-name="{{ $unit->nama_unit }}"
                                            data-serial-number="{{ $unit->serial_number }}"
                                            {{ old('unit_code', $orderList->unit_code) == $unit->kode_unit ? 'selected' : '' }}>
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
                            <div class="mb-3">
                                <label for="unit_name" class="form-label">Unit Name</label>
                                <input type="text" class="form-control" id="unit_name" name="unit_name" value="{{ old('unit_name', $orderList->unit_name) }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="serial_number" class="form-label">Serial Number</label>
                                <input type="text" class="form-control" id="serial_number" name="serial_number" value="{{ old('serial_number', $orderList->serial_number) }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                                    <option value="">Pilih Category</option>
                                    <option value="normal" {{ old('category', $orderList->category) == 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="urgent" {{ old('category', $orderList->category) == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="masa_aktif" class="form-label">Masa Aktif <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('masa_aktif') is-invalid @enderror" 
                                       id="masa_aktif" name="masa_aktif" value="{{ old('masa_aktif', $orderList->masa_aktif->format('Y-m-d')) }}" required>
                                @error('masa_aktif')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $orderList->keterangan) }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Work Order Selection -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Work Order (Opsional)</h5>
                                    <small class="text-muted">Pilih Work Order yang sudah approved untuk unit yang sama</small>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="work_order_ids" class="form-label">Work Orders</label>
                                                <select class="form-control" id="work_order_ids" name="work_order_ids[]" multiple>
                                                    @foreach($workOrders as $wo)
                                                        <option value="{{ $wo->id }}" 
                                                                {{ in_array($wo->id, $orderList->workOrders->pluck('id')->toArray()) ? 'selected' : '' }}>
                                                            {{ $wo->nomor_permohonan }} - {{ $wo->keperluan }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="form-text text-muted">Work Order akan otomatis terisi berdasarkan unit yang dipilih</small>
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
                                                    <th width="5%">No</th>
                                                    <th width="20%">Sparepart</th>
                                                    <th width="15%">Nomor Part</th>
                                                    <th width="20%">Nama Part</th>
                                                    <th width="10%">Merek</th>
                                                    <th width="10%">Jumlah</th>
                                                    <th width="15%">Keterangan</th>
                                                    <th width="5%">Aksi</th>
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
                                <button type="submit" class="btn btn-primary"><i data-feather="save" class="me-1"></i> Update Order List</button>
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
</style>
@endpush

@push('js')
<script>
// Initialize variables
var itemCounter = 0;
var spareparts = @json($spareparts);
var existingDetails = @json($orderList->details);

// Wait for page to load
document.addEventListener('DOMContentLoaded', function() {
    // Load existing items
    loadExistingItems();
    
    // Unit change handler
    document.getElementById('unit_code').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            document.getElementById('unit_name').value = selectedOption.getAttribute('data-unit-name');
            document.getElementById('serial_number').value = selectedOption.getAttribute('data-serial-number');
            
            // Load work orders for this unit
            loadWorkOrders(selectedOption.value);
        } else {
            document.getElementById('unit_name').value = '';
            document.getElementById('serial_number').value = '';
            document.getElementById('work_order_ids').innerHTML = '';
        }
    });
});

function loadExistingItems() {
    existingDetails.forEach(function(detail) {
        addItem(detail);
    });
}

function addItem(existingDetail = null) {
    itemCounter++;
    var tbody = document.getElementById('items-tbody');
    var row = document.createElement('tr');
    row.id = 'item-row-' + itemCounter;
    
    var selectedSparepart = '';
    var nomorPart = '';
    var namaPart = '';
    var namaMerek = '';
    var jumlahPermintaan = '';
    var keterangan = '';
    
    if (existingDetail) {
        selectedSparepart = existingDetail.sparepart_id;
        nomorPart = existingDetail.nomor_part;
        namaPart = existingDetail.nama_part;
        namaMerek = existingDetail.nama_merek;
        jumlahPermintaan = existingDetail.jumlah_permintaan;
        keterangan = existingDetail.keterangan || '';
    }
    
    row.innerHTML = `
        <td>${itemCounter}</td>
        <td>
            <select class="form-control sparepart-select" name="details[${itemCounter}][sparepart_id]" required onchange="updateSparepartInfo(this, ${itemCounter})">
                <option value="">Pilih Sparepart</option>
                ${spareparts.map(function(sparepart) {
                    return `<option value="${sparepart.id}" data-nomor-part="${sparepart.nomor_part}" data-nama-part="${sparepart.nama_part}" data-merek="${sparepart.merek ? sparepart.merek.nama_merek : '-'}" ${selectedSparepart == sparepart.id ? 'selected' : ''}>${sparepart.nomor_part} - ${sparepart.nama_part}</option>`;
                }).join('')}
            </select>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nomor_part]" id="nomor-part-${itemCounter}" value="${nomorPart}" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nama_part]" id="nama-part-${itemCounter}" value="${namaPart}" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nama_merek]" id="nama-merek-${itemCounter}" value="${namaMerek}" readonly>
        </td>
        <td>
            <input type="number" class="form-control" name="details[${itemCounter}][jumlah_permintaan]" min="1" value="${jumlahPermintaan}" required>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][keterangan]" value="${keterangan}">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${itemCounter})">
                <i data-feather="trash"></i>
            </button>
        </td>
    `;
    
    tbody.appendChild(row);
    
    // Initialize feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
}

function removeItem(counter) {
    var row = document.getElementById('item-row-' + counter);
    if (row) {
        row.remove();
        renumberItems();
    }
}

function renumberItems() {
    var rows = document.querySelectorAll('#items-tbody tr');
    rows.forEach(function(row, index) {
        var counter = index + 1;
        row.id = 'item-row-' + counter;
        row.cells[0].textContent = counter;
        
        // Update form field names
        var inputs = row.querySelectorAll('input, select');
        inputs.forEach(function(input) {
            var name = input.getAttribute('name');
            if (name) {
                input.setAttribute('name', name.replace(/\[\d+\]/, '[' + counter + ']'));
            }
        });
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
            var select = document.getElementById('work_order_ids');
            select.innerHTML = '';
            
            data.forEach(function(wo) {
                var option = document.createElement('option');
                option.value = wo.id;
                option.textContent = wo.nomor_permohonan + ' - ' + wo.keperluan;
                select.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error loading work orders:', error);
        });
}

// Form validation
document.getElementById('order-list-form').addEventListener('submit', function(e) {
    var items = document.querySelectorAll('#items-tbody tr');
    if (items.length === 0) {
        e.preventDefault();
        alert('Minimal harus ada 1 item!');
        return false;
    }
    
    // Check if all required fields are filled
    var requiredFields = document.querySelectorAll('#order-list-form [required]');
    var isValid = true;
    
    requiredFields.forEach(function(field) {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    if (!isValid) {
        e.preventDefault();
        alert('Mohon lengkapi semua field yang wajib diisi!');
        return false;
    }
});
</script>
@endpush 