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
                            <div class="mb-3">
                                <label for="masa_aktif" class="form-label">Masa Aktif <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('masa_aktif') is-invalid @enderror" 
                                       id="masa_aktif" name="masa_aktif" value="{{ old('masa_aktif', $masaAktif) }}" readonly>
                                @error('masa_aktif')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Nilai diambil dari konfigurasi aplikasi ({{ config_app('order_list_masa_aktif_days', 30) }} hari)</small>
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
                                    <h5 class="card-title">
                                        <i data-feather="file-text" class="me-2"></i>
                                        Work Order (Opsional)
                                    </h5>
                                    <small class="text-muted">Pilih Work Order yang sudah approved untuk unit yang sama. Items akan otomatis terisi dari WO yang dipilih.</small>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    <i data-feather="check-square" class="me-1"></i>
                                                    Work Orders
                                                </label>
                                                <div class="work-order-checkboxes border rounded p-3" id="work-order-checkboxes" style="max-height: 200px; overflow-y: auto;">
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
                                            <div class="mb-3">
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
                                                    <th width="5%">No</th>
                                                    <th width="20%">Sparepart</th>
                                                    <th width="15%">Nomor Part</th>
                                                    <th width="20%">Nama Part</th>
                                                    <th width="10%">Satuan</th>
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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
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
</style>
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
var satuanList = @json($satuan);

// Initialize variables
var itemCounter = 0;
var workOrderItemCounter = 0;
var workOrderItems = {}; // Track items from each work order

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
            
            // Clear work order items when unit changes
            clearAllWorkOrderItems();
        } else {
            document.getElementById('unit_name').value = '';
            document.getElementById('serial_number').value = '';
            document.getElementById('work-order-checkboxes').innerHTML = '<div class="text-muted text-center py-3"><i data-feather="info" class="me-1"></i>Pilih unit terlebih dahulu untuk melihat Work Order</div>';
            clearAllWorkOrderItems();
        }
    });
    
    // Initialize Select2 for unit_code
    $('#unit_code').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Pilih Unit (ketik untuk mencari...)',
        allowClear: true,
        language: {
            noResults: function() {
                return "Tidak ada unit yang ditemukan";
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
                        <strong>${data.text.split(' - ')[0]}</strong> - ${data.text.split(' - ')[1]}
                    </div>
                    <small class="text-muted">${data.text.split('(')[1] ? data.text.split('(')[1].replace(')', '') : ''}</small>
                </div>
            `);
        },
        templateSelection: function(data) {
            if (!data.id) return data.text;
            return data.text;
        }
    });
    
    // Handle unit selection change
    $('#unit_code').on('select2:select', function(e) {
        var selectedOption = e.params.data;
        var optionElement = this.querySelector(`option[value="${selectedOption.id}"]`);
        
        if (optionElement) {
            var unitName = optionElement.getAttribute('data-unit-name');
            var serialNumber = optionElement.getAttribute('data-serial-number');
            
            document.getElementById('unit_name').value = unitName || '';
            document.getElementById('serial_number').value = serialNumber || '';
            
            // Load work orders for this unit
            loadWorkOrders(selectedOption.id);
            
            // Clear work order items when unit changes
            clearAllWorkOrderItems();
        }
    });
    
    // Handle unit selection clear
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
});

function addItem() {
    itemCounter++;
    var tbody = document.getElementById('items-tbody');
    var row = document.createElement('tr');
    row.id = 'item-row-' + itemCounter;
    
    row.innerHTML = `
        <td>${itemCounter}</td>
        <td>
            <select class="form-select sparepart-select" name="details[${itemCounter}][sparepart_id]" required>
                <option value="">Pilih Sparepart</option>
            </select>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nomor_part]" id="nomor-part-${itemCounter}" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nama_part]" id="nama-part-${itemCounter}" readonly>
        </td>
        <td>
            <select class="form-select" name="details[${itemCounter}][satuan_id]" required>
                <option value="">Pilih Satuan</option>
                @foreach($satuan as $s)
                    <option value="{{ $s->id }}">{{ $s->nama_satuan }}</option>
                @endforeach
            </select>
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
    
    // Initialize Select2 for the new sparepart dropdown with AJAX
    var newSparepartSelect = row.querySelector('.sparepart-select');
    if (newSparepartSelect) {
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
                    
                    var results = [];
                    data.forEach(function(item, index) {
                        results.push({
                            id: item.id,
                            text: item.nomor_part + ' - ' + item.nama_part,
                            nomor_part: item.nomor_part,
                            nama_part: item.nama_part,
                            nama_merek: '-'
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
                        <small class="text-muted">${data.nama_merek || '-'}</small>
                    </div>
                `);
            },
            templateSelection: function(data) {
                if (!data.id) return data.text;
                return (data.nomor_part || '') + ' - ' + (data.nama_part || '');
            }
        });

        // Add event handlers directly to this Select2 instance
        $(newSparepartSelect).on('select2:select', function(e) {
            var selectedData = e.params.data;
            var row = this.closest('tr');

            if (row && selectedData) {
                var nomorPart = row.querySelector('[name*="[nomor_part]"]');
                var namaPart = row.querySelector('[name*="[nama_part]"]');
                var namaMerek = row.querySelector('[name*="[nama_merek]"]');

                if (nomorPart) nomorPart.value = selectedData.nomor_part || '';
                if (namaPart) namaPart.value = selectedData.nama_part || '';
                if (namaMerek) namaMerek.value = selectedData.nama_merek || '';
            }
        });

        $(newSparepartSelect).on('select2:clear', function(e) {
            var row = this.closest('tr');

            if (row) {
                var nomorPart = row.querySelector('[name*="[nomor_part]"]');
                var namaPart = row.querySelector('[name*="[nama_part]"]');
                var namaMerek = row.querySelector('[name*="[nama_merek]"]');

                if (nomorPart) nomorPart.value = '';
                if (namaPart) namaPart.value = '';
                if (namaMerek) namaMerek.value = '';
            }
        });
    }
    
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
            var checkboxes = document.getElementById('work-order-checkboxes');
            checkboxes.innerHTML = '';
            
            if (data.length === 0) {
                checkboxes.innerHTML = '<div class="text-muted text-center py-3"><i data-feather="info" class="me-1"></i>Tidak ada Work Order approved untuk unit ini</div>';
            } else {
                data.forEach(function(wo) {
                    var checkboxDiv = document.createElement('div');
                    checkboxDiv.className = 'form-check mb-2';
                    checkboxDiv.innerHTML = `
                        <input type="checkbox" class="form-check-input work-order-checkbox" id="work-order-${wo.id}" value="${wo.id}" onchange="handleWorkOrderSelection()">
                        <label class="form-check-label" for="work-order-${wo.id}">
                            <strong>${wo.nomor_permohonan}</strong> - ${wo.keperluan}
                        </label>
                    `;
                    checkboxes.appendChild(checkboxDiv);
                });
            }
            
            // Initialize feather icons
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        })
        .catch(error => {
            console.error('Error loading work orders:', error);
            var checkboxes = document.getElementById('work-order-checkboxes');
            checkboxes.innerHTML = '<div class="text-danger text-center py-3"><i data-feather="alert-circle" class="me-1"></i>Error loading Work Orders</div>';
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

function handleWorkOrderSelection() {
    var selectedWOs = Array.from(document.querySelectorAll('#work-order-checkboxes input[type="checkbox"]:checked')).map(checkbox => checkbox.value);
    var allWOs = Array.from(document.querySelectorAll('#work-order-checkboxes input[type="checkbox"]')).map(checkbox => checkbox.value);
    
    // Update hidden inputs for form submission
    updateHiddenInputs();
    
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
}

function addItemFromWorkOrder(item) {
    itemCounter++;
    var tbody = document.getElementById('items-tbody');
    var row = document.createElement('tr');
    row.id = 'item-row-' + itemCounter;
    row.className = 'wo-item'; // Mark as WO item for easy identification
    row.setAttribute('data-wo-id', item.work_order_id); // Track which WO this item came from

    // Satuan dropdown options
    var satuanOptions = '<option value="">Pilih Satuan</option>';
    satuanList.forEach(function(s) {
        satuanOptions += `<option value="${s.id}" ${(parseInt(item.satuan_id) === parseInt(s.id)) ? 'selected' : ''}>${s.nama_satuan}</option>`;
    });

    row.innerHTML = `
        <td>${itemCounter}</td>
        <td>
            <input type="text" class="form-control" value="${item.nomor_part} - ${item.nama_part}" readonly>
            <input type="hidden" name="details[${itemCounter}][sparepart_id]" value="${item.sparepart_id}" required>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nomor_part]" id="nomor-part-${itemCounter}" value="${item.nomor_part}" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nama_part]" id="nama-part-${itemCounter}" value="${item.nama_part}" readonly>
        </td>
        <td>
            <select class="form-select" name="details[${itemCounter}][satuan_id]" required>
                ${satuanOptions}
            </select>
        </td>
        <td>
            <input type="number" class="form-control" name="details[${itemCounter}][jumlah_permintaan]" value="${item.jumlah_permintaan}" min="1" required>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][keterangan]" value="${item.keterangan || ''}">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${itemCounter})">
                <i data-feather="trash"></i>
            </button>
        </td>
    `;
    tbody.appendChild(row);
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
}

function clearAllWorkOrderItems() {
    var woItems = document.querySelectorAll('#items-tbody tr.wo-item');
    woItems.forEach(function(item) {
        item.remove();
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
        item.remove();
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

function searchSparepart(counter) {
    var searchInput = document.getElementById('sparepart-search-' + counter);
    var dropdown = document.getElementById('sparepart-dropdown-' + counter);
    var searchTerm = searchInput.value.trim();
    
    // Show loading
    dropdown.innerHTML = '<div class="p-2 text-muted">Loading...</div>';
    dropdown.style.display = 'block';
    
    // Fetch spareparts from API
    fetch(`{{ route('order-list.sparepart.data') }}?search=${encodeURIComponent(searchTerm)}`)
        .then(response => response.json())
        .then(data => {
            dropdown.innerHTML = '';
            
            // Add search box inside dropdown
            var searchBoxDiv = document.createElement('div');
            searchBoxDiv.className = 'p-2 border-bottom';
            searchBoxDiv.innerHTML = `
                <input type="text" class="form-control form-control-sm" 
                       placeholder="Cari sparepart..." 
                       id="dropdown-search-${counter}"
                       onkeyup="filterDropdownItems(${counter})">
            `;
            dropdown.appendChild(searchBoxDiv);
            
            // Add items container
            var itemsContainer = document.createElement('div');
            itemsContainer.id = 'dropdown-items-' + counter;
            dropdown.appendChild(itemsContainer);
            
            // Populate items
            populateDropdownItems(counter, data);
        })
        .catch(error => {
            console.error('Error searching spareparts:', error);
            dropdown.innerHTML = '<div class="p-2 text-danger">Error loading spareparts</div>';
        });
}

function populateDropdownItems(counter, data) {
    var itemsContainer = document.getElementById('dropdown-items-' + counter);
    itemsContainer.innerHTML = '';
    
    if (data.length === 0) {
        itemsContainer.innerHTML = '<div class="p-2 text-muted">Tidak ada sparepart ditemukan</div>';
    } else {
        data.forEach(function(sparepart) {
            var item = document.createElement('div');
            item.className = 'sparepart-item p-2 border-bottom';
            item.style.cursor = 'pointer';
            item.setAttribute('data-search-text', (sparepart.nomor_part + ' ' + sparepart.nama_part).toLowerCase());
            item.innerHTML = `
                <div class="fw-bold">${sparepart.nomor_part}</div>
                <div class="small text-muted">${sparepart.nama_part}</div>
            `;
            
            item.addEventListener('click', function() {
                selectSparepart(counter, sparepart);
            });
            
            item.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f8f9fa';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.backgroundColor = 'white';
            });
            
            itemsContainer.appendChild(item);
        });
    }
}

function filterDropdownItems(counter) {
    var searchBox = document.getElementById('dropdown-search-' + counter);
    var itemsContainer = document.getElementById('dropdown-items-' + counter);
    var searchTerm = searchBox.value.toLowerCase();
    var items = itemsContainer.querySelectorAll('.sparepart-item');
    
    items.forEach(function(item) {
        var searchText = item.getAttribute('data-search-text');
        if (searchText.includes(searchTerm)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
    
    // Show "no results" message if all items are hidden
    var visibleItems = itemsContainer.querySelectorAll('.sparepart-item[style*="display: block"]');
    var noResultsMsg = itemsContainer.querySelector('.no-results-msg');
    
    if (visibleItems.length === 0 && searchTerm.length > 0) {
        if (!noResultsMsg) {
            noResultsMsg = document.createElement('div');
            noResultsMsg.className = 'no-results-msg p-2 text-muted';
            noResultsMsg.textContent = 'Tidak ada sparepart ditemukan';
            itemsContainer.appendChild(noResultsMsg);
        }
        noResultsMsg.style.display = 'block';
    } else if (noResultsMsg) {
        noResultsMsg.style.display = 'none';
    }
}

function selectSparepart(counter, sparepart) {
    var searchInput = document.getElementById('sparepart-search-' + counter);
    var hiddenInput = document.getElementById('sparepart-id-' + counter);
    var dropdown = document.getElementById('sparepart-dropdown-' + counter);
    
    // Set values
    searchInput.value = sparepart.nomor_part + ' - ' + sparepart.nama_part;
    hiddenInput.value = sparepart.id;
    
    // Update other fields
    document.getElementById('nomor-part-' + counter).value = sparepart.nomor_part;
    document.getElementById('nama-part-' + counter).value = sparepart.nama_part;
    document.getElementById('nama-merek-' + counter).value = '-';
    
    // Hide dropdown
    dropdown.style.display = 'none';
}

function showSparepartDropdown(counter) {
    var searchInput = document.getElementById('sparepart-search-' + counter);
    var dropdown = document.getElementById('sparepart-dropdown-' + counter);
    
    // Always show dropdown on focus, regardless of input value
    searchSparepart(counter);
}

function hideSparepartDropdown(counter) {
    // Delay to allow click on dropdown items
    setTimeout(function() {
        var dropdown = document.getElementById('sparepart-dropdown-' + counter);
        dropdown.style.display = 'none';
    }, 200);
}
</script>
@endpush 