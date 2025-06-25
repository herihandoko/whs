@extends('layouts.admin')

@section('title', 'Buat Order List')

@section('content')
<style>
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
                <form action="{{ route('order-list.store') }}" method="POST" id="order-list-form">
                    @csrf
                    
                    <!-- Header Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nomor_ol" class="form-label">Nomor OL</label>
                                <input type="text" class="form-control" id="nomor_ol" value="{{ $olNumber }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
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
                            <div class="mb-3">
                                <label for="unit_code" class="form-label">Unit Code <span class="text-danger">*</span></label>
                                <select class="form-control @error('unit_code') is-invalid @enderror" id="unit_code" name="unit_code" required>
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
                            <div class="mb-3">
                                <label for="unit_name" class="form-label">Unit Name</label>
                                <input type="text" class="form-control" id="unit_name" name="unit_name" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="serial_number" class="form-label">Serial Number</label>
                                <input type="text" class="form-control" id="serial_number" name="serial_number" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                                    <option value="">Pilih Category</option>
                                    <option value="normal" {{ old('category') == 'normal' ? 'selected' : '' }}>Normal</option>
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
                            <div class="mb-3">
                                <label for="masa_aktif" class="form-label">Masa Aktif <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('masa_aktif') is-invalid @enderror" 
                                       id="masa_aktif" name="masa_aktif" value="{{ old('masa_aktif', date('Y-m-d', strtotime('+1 month'))) }}" required>
                                @error('masa_aktif')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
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
                                                    <!-- Will be populated via AJAX based on selected unit -->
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
                                <button type="submit" class="btn btn-primary"><i data-feather="save" class="me-1"></i> Simpan Order List</button>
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

// Wait for page to load
document.addEventListener('DOMContentLoaded', function() {
    // Add first item
    addItem();
    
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

function addItem() {
    itemCounter++;
    var tbody = document.getElementById('items-tbody');
    var row = document.createElement('tr');
    row.id = 'item-row-' + itemCounter;
    
    row.innerHTML = `
        <td>${itemCounter}</td>
        <td>
            <select class="form-control sparepart-select" name="details[${itemCounter}][sparepart_id]" required onchange="updateSparepartInfo(this, ${itemCounter})">
                <option value="">Pilih Sparepart</option>
                ${spareparts.map(function(sparepart) {
                    return `<option value="${sparepart.id}" data-nomor-part="${sparepart.nomor_part}" data-nama-part="${sparepart.nama_part}" data-merek="${sparepart.merek ? sparepart.merek.nama_merek : '-'}">${sparepart.nomor_part} - ${sparepart.nama_part}</option>`;
                }).join('')}
            </select>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nomor_part]" id="nomor-part-${itemCounter}" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nama_part]" id="nama-part-${itemCounter}" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nama_merek]" id="nama-merek-${itemCounter}" readonly>
        </td>
        <td>
            <input type="number" class="form-control" name="details[${itemCounter}][jumlah_permintaan]" min="1" required>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][keterangan]">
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