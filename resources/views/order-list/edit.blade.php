@extends('layouts.admin')

@section('title', 'Edit Order List')

@section('content')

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

@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var errorMessages = [];
        @foreach ($errors->all() as $error)
            errorMessages.push('{{ $error }}');
        @endforeach

        Swal.fire({
            title: 'Validation Error!',
            html: '<div class="text-left"><ul>' + errorMessages.map(function(msg) {
                return '<li>' + msg + '</li>';
            }).join('') + '</ul></div>',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    });
</script>
@endif
<style>
    /* Hide default select dropdown arrow for Unit Code */
    #unit_code {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: none !important;
    }
    /* Hide dropdown arrow for Unit Code Select2 agar sama dengan create OL */
    #unit_code + .select2-container .select2-selection__arrow {
        display: none !important;
    }
    #unit_code + .select2-container .select2-selection--single {
        padding-right: 0.75rem !important;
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

                    @php
                        $isRevision = session('is_revision', false) || $orderList->status === 'submitted';
                    @endphp

                    @if($isRevision)
                    <!-- Revision Reason Section -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-edit me-2"></i>Revisi Order List</h6>
                                <p class="mb-2">Anda sedang melakukan revisi pada Order List yang sudah disubmit. Silakan isi alasan revisi di bawah ini.</p>
                                <div class="mb-2">
                                    <label for="revision_reason" class="form-label">Alasan Revisi <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('revision_reason') is-invalid @enderror"
                                              id="revision_reason"
                                              name="revision_reason"
                                              rows="3"
                                              placeholder="Masukkan alasan revisi..."
                                              required>{{ old('revision_reason') }}</textarea>
                                    @error('revision_reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Header Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="nomor_ol" class="form-label">Nomor OL <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_ol" name="nomor_ol" value="{{ $orderList->nomor_ol }}" required>
                                @error('nomor_ol')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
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
                            <div class="mb-1">
                                <label for="jenis_barang" class="form-label">Requirement <span class="text-danger">*</span></label>
                                <select class="form-control @error('jenis_barang') is-invalid @enderror select-two" id="jenis_barang" name="jenis_barang" required>
                                    <option value="">Pilih Requirement</option>
                                    @foreach(\App\Models\MasterJenisBarang::orderBy('nama_jenis')->get() as $jenis)
                                        <option value="{{ $jenis->nama_jenis }}" {{ old('jenis_barang', $orderList->jenis_barang) == $jenis->nama_jenis ? 'selected' : '' }}>{{ $jenis->nama_jenis }}</option>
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
                            <div class="mb-1">
                                <label for="unit_code" class="form-label">Unit Code</label>
                                <select class="form-control @error('unit_code') is-invalid @enderror" id="unit_code" name="unit_code">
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
                            <div class="mb-1">
                                <label for="unit_name" class="form-label">Unit Name</label>
                                <input type="text" class="form-control" id="unit_name" name="unit_name" value="{{ old('unit_name', $orderList->unit_name) }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="serial_number" class="form-label">Serial Number</label>
                                <input type="text" class="form-control" id="serial_number" name="serial_number" value="{{ old('serial_number', $orderList->serial_number) }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="masa_aktif" class="form-label">Masa Aktif <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('masa_aktif') is-invalid @enderror"
                                       id="masa_aktif" name="masa_aktif" value="{{ old('masa_aktif', $orderList->masa_aktif->format('Y-m-d')) }}" readonly>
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
                                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $orderList->keterangan) }}</textarea>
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
                                        @php
                                            $hasNonInventoryItems = $orderList->hasNonInventoryItems();
                                        @endphp
                                        <input class="form-check-input" type="checkbox" id="global-non-inventory" name="global_non_inventory" value="1" {{ $hasNonInventoryItems ? 'checked' : '' }}>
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
                                    <h5 class="card-title">Work Order (Opsional)</h5>
                                    <small class="text-muted">Pilih Work Order yang sudah approved untuk unit yang sama</small>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-1">
                                                <label class="form-label">Work Orders</label>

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

                                                <div id="work-orders-container" class="border rounded p-3" style="max-height: 200px; overflow-y: auto;">
                                                    <div class="text-muted text-center py-3">
                                                        <i data-feather="info"></i>
                                                        Pilih unit terlebih dahulu untuk melihat Work Order yang tersedia
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">Work Order akan otomatis terisi berdasarkan unit yang dipilih</small>
                                            </div>
                                            <div class="mb-1">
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
                                {{-- <button type="submit" class="btn btn-secondary me-2" name="action_type" value="update">
                                    <i data-feather="save" class="me-1"></i> Simpan Perubahan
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

.readonly-select {
  pointer-events: none;  /* Tidak bisa diklik */
  background-color: #eee; /* Agar tampak seperti non-editable */
}
</style>
@endpush

@push('js')
<script src="{{ asset("assets/offline/select2.min.js") }}"></script>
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

    // Load existing work orders if unit is already selected
    var unitCode = document.getElementById('unit_code').value;
    if (unitCode) {
        loadWorkOrders(unitCode);
        // Mark existing work orders as selected after a delay
        setTimeout(function() {
            markExistingWorkOrders();
        }, 500);
    }

    // Initialize Select2 for unit selection
    $('#unit_code').select2({
        placeholder: 'Pilih Unit',
        allowClear: true,
        width: '100%'
    });

    // Unit change handler for Select2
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
        document.getElementById('work-orders-container').innerHTML = '<div class="text-muted text-center py-3"><i data-feather="info"></i> Pilih unit terlebih dahulu untuk melihat Work Order yang tersedia</div>';
    });

    // Initialize feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }

    // Global non-inventory checkbox event listener
    document.getElementById('global-non-inventory').addEventListener('change', function() {
        toggleGlobalNonInventory();
    });

    // Initialize form state based on non-inventory checkbox
    var globalNonInventoryCheckbox = document.getElementById('global-non-inventory');
    if (globalNonInventoryCheckbox && globalNonInventoryCheckbox.checked) {
        // If checkbox is checked, apply non-inventory state to existing items
        setTimeout(function() {
            toggleGlobalNonInventory();
        }, 100);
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

        // Check for duplicate sparepart selection
        var selectedSparepartId = data.id;
        var isDuplicate = false;

        // Check all existing sparepart selections
        $('#items-tbody tr').each(function() {
            var currentRow = $(this);
            var currentSparepartSelect = currentRow.find('.sparepart-select');

            // Skip the current row being edited
            if (currentRow[0] === row[0]) {
                return;
            }

            var currentSparepartId = currentSparepartSelect.val();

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
                text: 'Sparepart "' + data.nomor_part + ' - ' + data.nama_part + '" sudah dipilih di baris lain. Silakan pilih sparepart yang berbeda.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });

            // Clear the selection
            $(this).val(null).trigger('change');
            return;
        }

        // If not duplicate, proceed with normal flow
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
    var isNonInventory = false;
    var manualNomorPart = '';
    var manualNamaPart = '';
    var manualNamaMerek = '';

    if (existingDetail) {
        selectedSparepart = existingDetail.sparepart_id ? String(existingDetail.sparepart_id) : '';
        nomorPart = existingDetail.nomor_part;
        namaPart = existingDetail.nama_part;
        satuanId = existingDetail.satuan_id ? String(existingDetail.satuan_id) : '';
        jumlahPermintaan = existingDetail.jumlah_permintaan;
        keterangan = existingDetail.keterangan || '';
        isNonInventory = existingDetail.is_non_inventory || false;
        manualNomorPart = existingDetail.manual_nomor_part || '';
        manualNamaPart = existingDetail.manual_nama_part || '';
        manualNamaMerek = existingDetail.manual_nama_merek || '';

        // If global non-inventory is checked and this is a non-inventory item,
        // copy readonly values to manual fields if manual fields are empty
        if (isGlobalNonInventory && isNonInventory) {
            if (!manualNomorPart && nomorPart) {
                manualNomorPart = nomorPart;
            }
            if (!manualNamaPart && namaPart) {
                manualNamaPart = namaPart;
            }
        }
    }

    // Check global non-inventory setting
    var isGlobalNonInventory = document.getElementById('global-non-inventory').checked;

    // Render select dengan semua option sparepart jika existingDetail (item manual lama)
    var selectHtml = '';
    var sparepartReadonly = '';
    var sparepartReadonlySelect = '';
    if (existingDetail) {
        selectHtml = `<select class="form-control sparepart-select" name="details[${itemCounter}][sparepart_id]" id="sparepart-select-${itemCounter}" ${isGlobalNonInventory ? 'disabled' : 'required'}>
            <option value="">Pilih Sparepart</option>
            ${spareparts.map(function(sp) {
                return `<option value="${String(sp.id)}" data-nomor_part="${sp.nomor_part}" data-nama_part="${sp.nama_part}" data-nama_merek="-" ${String(selectedSparepart) == String(sp.id) ? 'selected' : ''}>${sp.nomor_part} - ${sp.nama_part}</option>`;
            }).join('')}
        </select>`;
        // Only make sparepart fields readonly if it's from Work Order
        if (existingDetail.work_order_id) {
            sparepartReadonly = 'readonly';
            sparepartReadonlySelect = 'readonly-select';
        }
    } else {
        selectHtml = `<select class="form-control sparepart-select" name="details[${itemCounter}][sparepart_id]" id="sparepart-select-${itemCounter}" ${isGlobalNonInventory ? 'disabled' : 'required'}>
            <option value="">Pilih Sparepart</option>
        </select>`;
        sparepartReadonly = '';
        sparepartReadonlySelect = '';
    }

    row.innerHTML = `
        <td>${itemCounter}</td>
        <td>
            ${existingDetail && existingDetail.id ? `<input type="hidden" name="details[${itemCounter}][id]" value="${existingDetail.id}">` : ''}
            ${selectHtml}
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nomor_part]" id="nomor-part-${itemCounter}" value="${nomorPart}" readonly style="display: ${isGlobalNonInventory ? 'none' : 'block'};">
            <input type="text" class="form-control manual-input" name="details[${itemCounter}][manual_nomor_part]" id="manual-nomor-part-${itemCounter}" value="${manualNomorPart}" placeholder="Nomor Part (optional, akan auto-generate jika kosong)" style="display: ${isGlobalNonInventory ? 'block' : 'none'};" oninput="checkSparepartExists(${itemCounter})">
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][nama_part]" id="nama-part-${itemCounter}" value="${namaPart}" readonly style="display: ${isGlobalNonInventory ? 'none' : 'block'};">
            <input type="text" class="form-control manual-input" name="details[${itemCounter}][manual_nama_part]" id="manual-nama-part-${itemCounter}" value="${manualNamaPart}" placeholder="Nama Part" style="display: ${isGlobalNonInventory ? 'block' : 'none'};" ${isGlobalNonInventory ? 'required' : ''}>
        </td>
        <td>
            <select class="form-select select-two" name="details[${itemCounter}][satuan_id]" required>
                <option value="">Pilih Satuan</option>
                @foreach($satuan as $s)
                    <option value="{{ $s->id }}" ${satuanId == '{{ $s->id }}' ? 'selected' : ''}>{{ $s->kode_satuan }}</option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="number" class="form-control" name="details[${itemCounter}][jumlah_permintaan]" min="1" value="${jumlahPermintaan}" required>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][keterangan]" value="${keterangan}" placeholder="Keterangan (opsional)">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${itemCounter})">
                <i data-feather="trash"></i>
            </button>
        </td>
    `;

    tbody.appendChild(row);

    // Handle Sparepart column visibility for new row
    if (isGlobalNonInventory) {
        var sparepartCell = row.querySelector('td:nth-child(2)'); // Sparepart column cell
        sparepartCell.style.display = 'none';
    }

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
                    // params.page = params.page || 1;
                    // var results = [];
                    // data.forEach(function(item, index) {
                    //     console.log('item', item);
                    //     results.push({
                    //         id: item.id,
                    //         text: item.nomor_part + ' - ' + item.nama_part,
                    //         nomor_part: item.nomor_part,
                    //         nama_part: item.nama_part,
                    //         nama_merek: '-'
                    //     });
                    // });
                    // return {
                    //     results: results,
                    //     pagination: {
                    //         more: false
                    //     }
                    // };
                },
                cache: true
            },
            // language: {
            //     noResults: function() {
            //         return "Tidak ada sparepart yang ditemukan";
            //     },
            //     searching: function() {
            //         return "Mencari...";
            //     }
            // },
            // templateResult: function(data) {
            //     if (data.loading) return data.text;
            //     if (!data.id) return data.text;
            //     var nomorPart = data.nomor_part || (data.element && data.element.getAttribute('data-nomor_part')) || '';
            //     var namaPart = data.nama_part || (data.element && data.element.getAttribute('data-nama_part')) || '';
            //     var namaMerek = data.nama_merek || (data.element && data.element.getAttribute('data-nama_merek')) || '-';
            //     return $(`
            //         <div class="d-flex justify-content-between align-items-center">
            //             <div>
            //                 <strong>${nomorPart}</strong><br>
            //                 <small>${namaPart}</small>
            //             </div>
            //             <small class="text-muted">${namaMerek}</small>
            //         </div>
            //     `);
            // },
            // templateSelection: function(data) {
            //     if (!data.id) return data.text;
            //     var nomorPart = data.nomor_part || (data.element && data.element.getAttribute('data-nomor_part')) || '';
            //     var namaPart = data.nama_part || (data.element && data.element.getAttribute('data-nama_part')) || '';
            //     return (nomorPart ? nomorPart : '') + (namaPart ? ' - ' + namaPart : '');
            // }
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

                // Skip the current row being edited
                if (currentRow[0] === row) {
                    return;
                }

                var currentSparepartId = currentSparepartSelect.val();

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
                    text: 'Sparepart "' + data.nomor_part + ' - ' + data.nama_part + '" sudah dipilih di baris lain. Silakan pilih sparepart yang berbeda.',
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

    // Initialize feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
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

            // Don't clear values - preserve existing data
            // Only clear if manual inputs are empty
            if (!manualNomorPartInput.value && nomorPartInput.value) {
                manualNomorPartInput.value = nomorPartInput.value;
            }
            if (!manualNamaPartInput.value && namaPartInput.value) {
                manualNamaPartInput.value = namaPartInput.value;
            }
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

            // Don't clear manual values - preserve existing data
            // Only copy manual values to readonly if readonly are empty
            if (!nomorPartInput.value && manualNomorPartInput.value) {
                nomorPartInput.value = manualNomorPartInput.value;
            }
            if (!namaPartInput.value && manualNamaPartInput.value) {
                namaPartInput.value = manualNamaPartInput.value;
            }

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

                        // Skip the current row being edited
                        if (currentRow[0] === row) {
                            return;
                        }

                        var currentSparepartId = currentSparepartSelect.val();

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
                            text: 'Sparepart "' + data.nomor_part + ' - ' + data.nama_part + '" sudah dipilih di baris lain. Silakan pilih sparepart yang berbeda.',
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

function loadWorkOrders(unitCode) {
    fetch(`{{ route('order-list.work-orders-by-unit') }}?unit_code=${unitCode}&order_list_id={{ $orderList->id }}`)
        .then(response => response.json())
        .then(data => {
            var container = document.getElementById('work-orders-container');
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
                        <input type="checkbox" class="form-check-input work-order-checkbox" id="work-order-${wo.id}" value="${wo.id}" onchange="handleWorkOrderSelection(${wo.id}, this.checked)">
                        <label class="form-check-label" for="work-order-${wo.id}">
                            <i data-feather="file-text" class="me-2"></i>
                            ${wo.nomor_permohonan} - ${wo.keperluan}
                            <br>
                            <small class="text-muted">
                                <span class="badge ${wo.priority === 'urgent' ? 'bg-danger' : 'bg-info'}">${wo.priority === 'urgent' ? 'Urgent' : 'Normal'}</span>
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
            document.getElementById('work-orders-container').appendChild(div);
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
    const checkboxesContainer = document.getElementById('work-orders-container');
    checkboxesContainer.innerHTML = '<div class="text-muted text-center py-3"><i data-feather="loader" class="me-1"></i> Mencari Work Order...</div>';

    // Build query parameters
    const params = new URLSearchParams();
    params.append('unit_code', unitCode);
    params.append('order_list_id', '{{ $orderList->id }}');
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
                           onchange="handleWorkOrderSelection(${wo.id}, this.checked)">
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
    // console.log('addItemFromWorkOrder', item);
    itemCounter++;
    var tbody = document.getElementById('items-tbody');
    var row = document.createElement('tr');
    row.id = 'item-row-' + itemCounter;
    row.className = 'wo-item'; // Mark as WO item for easy identification
    row.setAttribute('data-wo-id', item.work_order_id);
    row.innerHTML = `
        <td>${itemCounter}</td>
        <td>
            ${item.id ? `<input type="hidden" name="details[${itemCounter}][id]" value="${item.id}">` : ''}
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
            <input type="text" class="form-control" name="details[${itemCounter}][nama_satuan]" id="nama-satuan-${itemCounter}" value="${item.nama_satuan}" readonly>
            <input type="hidden" name="details[${itemCounter}][satuan_id]" value="${item.satuan_id}" required>
        </td>
        <td>
            <input type="number" class="form-control" name="details[${itemCounter}][jumlah_permintaan]" value="${item.jumlah_permintaan}" min="1" required>
        </td>
        <td>
            <input type="text" class="form-control" name="details[${itemCounter}][keterangan]" value="${item.keterangan || ''}" placeholder="Keterangan (opsional)">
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
// console.log('Setting up form submit listener...');
document.getElementById('order-list-form').addEventListener('submit', function(e) {
    // console.log('Form submit event triggered');
    e.preventDefault();

    var form = this;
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
    var actionType = e.submitter ? e.submitter.value : 'update';
    // console.log('Order List Edit action type:', actionType);

    var title = actionType === 'submit' ? 'Konfirmasi Submit to HO' : 'Konfirmasi Simpan Perubahan';
    var text = actionType === 'submit' ?
              'Apakah Anda yakin ingin submit Order List ini ke HO? Order List akan langsung dikirim untuk approval.' :
              'Apakah Anda yakin ingin menyimpan perubahan Order List ini?';
    var confirmText = actionType === 'submit' ? 'Ya, Submit to HO!' : 'Ya, Simpan!';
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
            // Add action_type to form before submit
            var actionTypeInput = document.createElement('input');
            actionTypeInput.type = 'hidden';
            actionTypeInput.name = 'action_type';
            actionTypeInput.value = actionType;
            form.appendChild(actionTypeInput);

            // console.log('Order List Edit submitting with action:', actionType);

            // Submit the form
            form.submit();
        }
    });
});
</script>
@endpush
