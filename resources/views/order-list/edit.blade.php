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
                                       id="masa_aktif" name="masa_aktif" value="{{ old('masa_aktif', $orderList->masa_aktif->format('Y-m-d')) }}" readonly>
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
                                                <label class="form-label">Work Orders</label>
                                                <div id="work-orders-container" class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                                    <div class="text-muted text-center py-3">
                                                        <i data-feather="info"></i>
                                                        Pilih unit terlebih dahulu untuk melihat Work Order yang tersedia
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">Work Order akan otomatis terisi berdasarkan unit yang dipilih</small>
                                            </div>
                                            <div class="mb-3">
                                                <button type="button" class="btn btn-info btn-sm" onclick="clearItemsFromWorkOrders()">
                                                    <i data-feather="refresh-cw"></i> Clear Items from WO
                                                </button>
                                            </div>
                                            <!-- Hidden inputs for selected work order IDs -->
                                            <div id="selected-work-orders-inputs">
                                                @foreach($orderList->workOrders as $wo)
                                                    <input type="hidden" name="work_order_ids[]" value="{{ $wo->id }}">
                                                @endforeach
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
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    min-height: 38px;
}

.select2-container--bootstrap-5 .select2-selection--single {
    padding: 0.375rem 0.75rem;
}

.select2-container--bootstrap-5 .select2-selection__rendered {
    padding: 0;
    line-height: 1.5;
}

.select2-container--bootstrap-5 .select2-selection__arrow {
    height: 36px;
}

.select2-container--bootstrap-5 .select2-dropdown {
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.select2-container--bootstrap-5 .select2-results__option {
    padding: 0.5rem 0.75rem;
}

.select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
    background-color: #0d6efd;
}

/* Work Order Checkbox Styling */
#work-orders-container .form-check {
    margin-bottom: 0.5rem;
    padding: 0.5rem;
    border-radius: 0.375rem;
    transition: background-color 0.15s ease-in-out;
}

#work-orders-container .form-check:hover {
    background-color: #f8f9fa;
}

#work-orders-container .form-check:last-child {
    margin-bottom: 0;
}
</style>
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
// Initialize variables
var itemCounter = 0;
var spareparts = @json($spareparts);
var existingDetails = @json($details);
var selectedWorkOrders = new Set();

// Wait for page to load
document.addEventListener('DOMContentLoaded', function() {
    // Load existing items
    loadExistingItems();
    
    // Initialize Select2 for existing sparepart selects
    initializeSelect2();
    
    // Load existing work orders if unit is already selected
    var unitCode = document.getElementById('unit_code').value;
    if (unitCode) {
        loadWorkOrders(unitCode);
        // Mark existing work orders as selected after a delay
        setTimeout(function() {
            markExistingWorkOrders();
        }, 500);
    }
    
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
            document.getElementById('work-orders-container').innerHTML = '<div class="text-muted text-center py-3"><i data-feather="info"></i> Pilih unit terlebih dahulu untuk melihat Work Order yang tersedia</div>';
        }
    });
    
    // Initialize feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
});

function initializeSelect2() {
    $('.sparepart-select').select2({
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
    
    // Handle sparepart selection
    $(document).on('select2:select', '.sparepart-select', function(e) {
        var data = e.params.data;
        var row = $(this).closest('tr');
        var counter = row.find('td:first').text();
        
        row.find('[name*="[nomor_part]"]').val(data.nomor_part || '');
        row.find('[name*="[nama_part]"]').val(data.nama_part || '');
        row.find('[name*="[nama_merek]"]').val(data.nama_merek || '');
    });
}

function loadExistingItems() {
    existingDetails.forEach(function(detail) {
        // Jika ada work_order_id, render readonly (WO)
        if (detail.work_order_id) {
            addItemFromWorkOrder(detail);
        } else {
            addItem(detail);
        }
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
    var satuanId = '';
    var jumlahPermintaan = '';
    var keterangan = '';
    
    if (existingDetail) {
        selectedSparepart = existingDetail.sparepart_id ? String(existingDetail.sparepart_id) : '';
        nomorPart = existingDetail.nomor_part;
        namaPart = existingDetail.nama_part;
        satuanId = existingDetail.satuan_id ? String(existingDetail.satuan_id) : '';
        jumlahPermintaan = existingDetail.jumlah_permintaan;
        keterangan = existingDetail.keterangan || '';
    }
    
    // Render select dengan semua option sparepart jika existingDetail (item manual lama)
    var selectHtml = '';
    if (existingDetail) {
        selectHtml = `<select class="form-control sparepart-select" name="details[${itemCounter}][sparepart_id]" required>
            <option value="">Pilih Sparepart</option>
            ${spareparts.map(function(sp) {
                return `<option value="${String(sp.id)}" data-nomor_part="${sp.nomor_part}" data-nama_part="${sp.nama_part}" data-nama_merek="-" ${String(selectedSparepart) == String(sp.id) ? 'selected' : ''}>${sp.nomor_part} - ${sp.nama_part}</option>`;
            }).join('')}
        </select>`;
    } else {
        selectHtml = `<select class="form-control sparepart-select" name="details[${itemCounter}][sparepart_id]" required>
            <option value="">Pilih Sparepart</option>
        </select>`;
    }
    
    row.innerHTML = `
        <td>${itemCounter}</td>
        <td>
            ${selectHtml}
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nomor_part]" id="nomor-part-${itemCounter}" value="${nomorPart}" readonly>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nama_part]" id="nama-part-${itemCounter}" value="${namaPart}" readonly>
        </td>
        <td>
            <select class="form-select" name="details[${itemCounter}][satuan_id]" required>
                <option value="">Pilih Satuan</option>
                @foreach($satuan as $s)
                    <option value="{{ $s->id }}" ${satuanId == '{{ $s->id }}' ? 'selected' : ''}>{{ $s->nama_satuan }}</option>
                @endforeach
            </select>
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
    
    var newSparepartSelect = row.querySelector('.sparepart-select');
    if (existingDetail) {
        setTimeout(function() {
            $(newSparepartSelect).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Pilih Sparepart (ketik untuk mencari...)',
                allowClear: true
            });
        }, 0);
    } else {
        // Inisialisasi Select2 AJAX untuk item baru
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
                var nomorPart = data.nomor_part || (data.element && data.element.getAttribute('data-nomor_part')) || '';
                var namaPart = data.nama_part || (data.element && data.element.getAttribute('data-nama_part')) || '';
                var namaMerek = data.nama_merek || (data.element && data.element.getAttribute('data-nama_merek')) || '-';
                return $(`
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>${nomorPart}</strong><br>
                            <small>${namaPart}</small>
                        </div>
                        <small class="text-muted">${namaMerek}</small>
                    </div>
                `);
            },
            templateSelection: function(data) {
                if (!data.id) return data.text;
                var nomorPart = data.nomor_part || (data.element && data.element.getAttribute('data-nomor_part')) || '';
                var namaPart = data.nama_part || (data.element && data.element.getAttribute('data-nama_part')) || '';
                return (nomorPart ? nomorPart : '') + (namaPart ? ' - ' + namaPart : '');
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

function loadWorkOrders(unitCode) {
    fetch(`{{ route('order-list.work-orders-by-unit') }}?unit_code=${unitCode}`)
        .then(response => response.json())
        .then(data => {
            var container = document.getElementById('work-orders-container');
            container.innerHTML = '';
            
            if (data.length === 0) {
                container.innerHTML = '<div class="text-muted text-center py-3">Tidak ada Work Order yang tersedia</div>';
            } else {
                data.forEach(function(wo) {
                    var div = document.createElement('div');
                    div.className = 'form-check';
                    div.innerHTML = `
                        <input type="checkbox" class="form-check-input work-order-checkbox" id="work-order-${wo.id}" value="${wo.id}" onchange="handleWorkOrderSelection(${wo.id}, this.checked)">
                        <label class="form-check-label" for="work-order-${wo.id}">
                            <i data-feather="file-text" class="me-2"></i>
                            ${wo.nomor_permohonan} - ${wo.keperluan}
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

function handleWorkOrderSelection(woId, isChecked) {
    if (isChecked) {
        selectedWorkOrders.add(woId);
        loadWorkOrderItems(woId);
        addWorkOrderHiddenInput(woId);
    } else {
        selectedWorkOrders.delete(woId);
        removeWorkOrderItems(woId);
        removeWorkOrderHiddenInput(woId);
    }
}

function loadWorkOrderItems(woId) {
    fetch(`{{ route('order-list.work-order-items') }}?work_order_id=${woId}`)
        .then(response => response.json())
        .then(data => {
            data.forEach(function(item) {
                addItemFromWorkOrder(item);
            });
        })
        .catch(error => {
            console.error('Error loading work order items:', error);
        });
}

function removeWorkOrderItems(woId) {
    var woItems = document.querySelectorAll(`[data-wo-id="${woId}"]`);
    woItems.forEach(function(item) {
        item.remove();
    });
    renumberItems();
}

function addItemFromWorkOrder(item) {
    itemCounter++;
    var tbody = document.getElementById('items-tbody');
    var row = document.createElement('tr');
    row.id = 'item-row-' + itemCounter;
    row.className = 'wo-item'; // Mark as WO item for easy identification
    row.setAttribute('data-wo-id', item.work_order_id);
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
            <input type="text" class="form-control" name="details[${itemCounter}][nama_merek]" id="nama-merek-${itemCounter}" value="${item.nama_merek}" readonly>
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
    
    // Clear work order checkboxes
    var checkboxes = document.querySelectorAll('#work-orders-container input[type="checkbox"]');
    checkboxes.forEach(function(checkbox) {
        checkbox.checked = false;
    });
    
    // Clear selected work orders
    selectedWorkOrders.clear();
    
    // Clear hidden inputs
    var container = document.getElementById('selected-work-orders-inputs');
    container.innerHTML = '';
}

function addWorkOrderHiddenInput(woId) {
    var container = document.getElementById('selected-work-orders-inputs');
    var existingInput = container.querySelector(`input[value="${woId}"]`);
    if (!existingInput) {
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'work_order_ids[]';
        input.value = woId;
        container.appendChild(input);
    }
}

function removeWorkOrderHiddenInput(woId) {
    var container = document.getElementById('selected-work-orders-inputs');
    var input = container.querySelector(`input[value="${woId}"]`);
    if (input) {
        input.remove();
    }
}

function markExistingWorkOrders() {
    var existingWorkOrderIds = [];
    var hiddenInputs = document.querySelectorAll('#selected-work-orders-inputs input[value]');
    hiddenInputs.forEach(function(input) {
        existingWorkOrderIds.push(input.value);
    });
    
    existingWorkOrderIds.forEach(function(woId) {
        var checkbox = document.getElementById('work-order-' + woId);
        if (checkbox) {
            checkbox.checked = true;
            selectedWorkOrders.add(parseInt(woId));
            // Tidak perlu loadWorkOrderItems di sini!
        }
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