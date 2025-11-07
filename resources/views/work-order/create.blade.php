@extends('layouts.admin')

@section('title', 'Buat Work Order')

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
                    <h4 class="mb-0">Buat Work Order</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('work-order.index') }}" class="dt-button create-new btn btn-warning">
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

                <form action="{{ route('work-order.store') }}" method="POST" id="work-order-form">
                    @csrf

                    <!-- Header Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="nomor_permohonan" class="form-label">Nomor WO <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_permohonan" name="nomor_permohonan" value="{{ $woNumber }}" required>
                                @error('nomor_permohonan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="tanggal_periode" class="form-label">Tanggal Periode <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_periode') is-invalid @enderror"
                                       id="tanggal_periode" name="tanggal_periode" value="{{ old('tanggal_periode', date('Y-m-d')) }}" required>
                                @error('tanggal_periode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="unit_code" class="form-label">Unit <span class="text-danger">*</span></label>
                                <select class="form-select @error('unit_code') is-invalid @enderror"
                                        id="unit_code" name="unit_code" required
                                        data-placeholder="Pilih Unit (ketik untuk mencari...)"
                                        data-allow-clear="true" autofocus>
                                    <option value="">Pilih Unit</option>
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->kode_unit }}"
                                                data-unit-name="{{ $unit->nama_unit }}"
                                                data-serial-number="{{ $unit->serial_number }}"
                                                {{ old('unit_code') == $unit->kode_unit ? 'selected' : '' }}>
                                            {{ $unit->kode_unit }} - {{ $unit->nama_unit }} ({{ $unit->serial_number }})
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
                                <label for="unit_name" class="form-label">Nama Unit</label>
                                <input type="text" class="form-control" id="unit_name" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="serial_number" class="form-label">Serial Number</label>
                                <input type="text" class="form-control" id="serial_number" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                                <select class="form-select @error('priority') is-invalid @enderror select-two"
                                        id="priority" name="priority" required>
                                    <option value="">Pilih Priority</option>
                                    @foreach(['normal' => 'Normal','urgent' => 'Urgent'] as $key => $value)
                                        <option value="{{ $key }}" {{ old('priority', 'normal') == $key ? 'selected' : '' }}>
                                            {{ $value }}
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
                            <div class="mb-1">
                                <label for="keperluan" class="form-label">Keperluan</label>
                                <textarea class="form-control @error('keperluan') is-invalid @enderror"
                                          id="keperluan" name="keperluan" rows="3"
                                          placeholder="Jelaskan keperluan permintaan barang...">{{ old('keperluan') }}</textarea>
                                @error('keperluan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>


                    <hr>

                    <!-- Items Section -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0">Detail Barang</h5>
                                <button type="button" class="btn btn-success btn-sm" id="add-item">
                                    <i data-feather="plus"></i> Tambah Item
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm" id="items-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="4%" class="text-center">No</th>
                                            <th width="25%">Sparepart</th>
                                            <th width="12%">Nomor Part</th>
                                            <th width="15%">Nama Part</th>
                                            <th width="8%">Satuan</th>
                                            <th width="8%">Stock</th>
                                            <th width="8%">Qty</th>
                                            <th width="12%">Keterangan</th>
                                            <th width="8%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Items will be added here dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Action Buttons -->
                    <div class="row mt-2">
                        <div class="col-12">
                            {{-- <button type="submit" class="btn btn-secondary me-2" name="action_type" value="draft">
                                <i data-feather="file-text" class="me-1"></i> Simpan sebagai Draft
                            </button> --}}
                            <button type="submit" class="btn btn-primary" name="action_type" value="submit">
                                <i data-feather="send" class="me-1"></i> Submit Work Order
                            </button>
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

// Function to update unit info
function updateUnitInfo(selectElement) {
    var selectedOption = selectElement.options[selectElement.selectedIndex];
    var unitNameField = document.getElementById('unit_name');
    var serialNumberField = document.getElementById('serial_number');

    if (selectedOption && selectedOption.value) {
        var unitName = selectedOption.getAttribute('data-unit-name');
        var serialNumber = selectedOption.getAttribute('data-serial-number');

        if (unitNameField) {
            unitNameField.value = unitName || '';
        }
        if (serialNumberField) {
            serialNumberField.value = serialNumber || '';
        }
    } else {
        if (unitNameField) unitNameField.value = '';
        if (serialNumberField) serialNumberField.value = '';
    }
}

// Initialize variables
var itemCounter = 0;
var satuanList = @json($satuan);

// Wait for page to load
document.addEventListener('DOMContentLoaded', function() {
    // Get elements
    var addButton = document.getElementById('add-item');
    var tableBody = document.querySelector('#items-table tbody');
    var form = document.getElementById('work-order-form');
    var unitSelect = document.getElementById('unit_code');
    var unitNameField = document.getElementById('unit_name');
    var serialNumberField = document.getElementById('serial_number');

    // Initialize Select2 for unit dropdown
    if (unitSelect) {
        $(unitSelect).select2({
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
                        <small class="text-muted">${data.text.split('(')[1].replace(')', '')}</small>
                    </div>
                `);
            },
            templateSelection: function(data) {
                if (!data.id) return data.text;
                return data.text;
            }
        });

        // Handle unit selection change
        $(unitSelect).on('select2:select', function(e) {
            var selectedOption = e.params.data;
            var optionElement = unitSelect.querySelector(`option[value="${selectedOption.id}"]`);

            if (optionElement) {
                var unitName = optionElement.getAttribute('data-unit-name');
                var serialNumber = optionElement.getAttribute('data-serial-number');

                if (unitNameField) unitNameField.value = unitName || '';
                if (serialNumberField) serialNumberField.value = serialNumber || '';
            }
        });

        // Handle unit selection clear
        $(unitSelect).on('select2:clear', function(e) {
            if (unitNameField) unitNameField.value = '';
            if (serialNumberField) serialNumberField.value = '';
        });
    }

    // Check if elements exist for items table
    if (!addButton || !tableBody) {
        return;
    }

    // Add item function
    function addItem() {
        itemCounter++;

        // Create row
        var newRow = document.createElement('tr');
        newRow.id = 'item-' + itemCounter;

        // Create row content with empty sparepart select
        var rowContent =
            '<td style="width: 4%;" class="text-center">' + itemCounter + '</td>' +
            '<td style="width: 25%;"><select class="form-select sparepart-select" name="details[' + itemCounter + '][sparepart_id]" required><option value="">Pilih Sparepart</option></select></td>' +
            '<td style="width: 12%;"><input type="text" class="form-control nomor-part" name="details[' + itemCounter + '][nomor_part]" readonly></td>' +
            '<td style="width: 15%;"><input type="text" class="form-control nama-part" name="details[' + itemCounter + '][nama_part]" readonly></td>' +
            '<td style="width: 8%;"><select class="form-select satuan-select select-two" name="details[' + itemCounter + '][satuan_id]" required>' + getSatuanOptions((typeof detail !== 'undefined' && detail && detail.satuan_id) ? detail.satuan_id : null) + '</select></td>' +
            '<td style="width: 8%;"><input type="number" class="form-control sisa-barang" name="details[' + itemCounter + '][sisa_barang]" value="0" min="0" readonly></td>' +
            '<td style="width: 8%;"><input type="text" class="form-control qty-input" name="details[' + itemCounter + '][jumlah_permintaan]" value="1" required data-original-value="1"></td>' +
            '<td style="width: 12%;"><input type="text" class="form-control" name="details[' + itemCounter + '][keterangan]"></td>' +
            '<td style="width: 8%;" class="text-center"><button type="button" class="btn btn-danger btn-sm remove-item" data-item-id="' + itemCounter + '"><i data-feather="trash"></i></button></td>';

        // Add row to table
        newRow.innerHTML = rowContent;
        tableBody.appendChild(newRow);

        // Initialize QTY input formatting
        var qtyInput = newRow.querySelector('.qty-input');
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

        // Initialize Select2 for the new sparepart dropdown with AJAX
        var newSparepartSelect = newRow.querySelector('.sparepart-select');
        if (newSparepartSelect) {
            // Remove any existing event handlers first
            $(newSparepartSelect).off('select2:select');

            $(newSparepartSelect).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Pilih Sparepart (ketik untuk mencari...)',
                allowClear: true,
                ajax: {
                    url: '{{ route("work-order.sparepart.data") }}',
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
                                nama_merek: '-',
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
            $(newSparepartSelect).off('select2:select').on('select2:select', function(e) {
                var selectedData = e.params.data;
                var row = this.closest('tr');

                if (row && selectedData) {
                    // Check for duplicate sparepart selection
                    var selectedSparepartId = selectedData.id;
                    var isDuplicate = false;
                    var duplicateRow = null;

                    // console.log('Checking for duplicate sparepart:', selectedSparepartId);

                    // Check all existing sparepart selections
                    $('#items-table tbody tr').each(function() {
                        var currentRow = $(this);
                        var currentSparepartSelect = currentRow.find('.sparepart-select');

                        // Skip the current row being edited
                        if (currentRow[0] === row) {
                            // console.log('Skipping current row');
                            return;
                        }

                        var currentSparepartId = currentSparepartSelect.val();
                        // console.log('Checking row sparepart ID:', currentSparepartId, 'Type:', typeof currentSparepartId);
                        // console.log('Selected sparepart ID:', selectedSparepartId, 'Type:', typeof selectedSparepartId);

                        // Convert both to string for comparison
                        if (currentSparepartId && String(currentSparepartId) === String(selectedSparepartId)) {
                            // console.log('Duplicate found!');
                            isDuplicate = true;
                            duplicateRow = currentRow;
                            return false; // Break the loop
                        }
                    });

                    if (isDuplicate) {
                        // Show error message
                        Swal.fire({
                            title: 'Sparepart Duplikat!',
                            text: 'Sparepart "' + selectedData.nomor_part + ' - ' + selectedData.nama_part + '" sudah dipilih di baris lain. Silakan pilih sparepart yang berbeda.',
                            icon: 'warning',
                            confirmButtonText: 'OK'
                        });

                        // Clear the selection
                        $(this).val(null).trigger('change');
                        return;
                    }

                    // If not duplicate, proceed with normal flow
                    var nomorPart = row.querySelector('.nomor-part');
                    var namaPart = row.querySelector('.nama-part');
                    var namaMerek = row.querySelector('.nama-merek');
                    var sisaBarang = row.querySelector('.sisa-barang');

                    if (nomorPart) nomorPart.value = selectedData.nomor_part || '';
                    if (namaPart) namaPart.value = selectedData.nama_part || '';
                    if (namaMerek) namaMerek.value = selectedData.nama_merek || '';
                    if (sisaBarang) sisaBarang.value = selectedData.current_stock || 0;
                }
            });

            $(newSparepartSelect).on('select2:clear', function(e) {
                var row = this.closest('tr');

                if (row) {
                    var nomorPart = row.querySelector('.nomor-part');
                    var namaPart = row.querySelector('.nama-part');
                    var namaMerek = row.querySelector('.nama-merek');
                    var sisaBarang = row.querySelector('.sisa-barang');

                    if (nomorPart) nomorPart.value = '';
                    if (namaPart) namaPart.value = '';
                    if (namaMerek) namaMerek.value = '';
                    if (sisaBarang) sisaBarang.value = 0;
                }
            });
        }
        $('select.select-two').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Pilih opsi...',
            allowClear: true
        });

        // Reinitialize feather icons
        if (typeof feather !== 'undefined') {
            try {
                feather.replace();
            } catch (e) {
                // Silent fail
            }
        }
    }

    // Remove item function
    function removeItem(itemId) {
        var row = document.getElementById('item-' + itemId);
        if (row && row.parentNode) {
            row.parentNode.removeChild(row);
            renumberItems();
        }
    }

    // Renumber items
    function renumberItems() {
        var rows = tableBody.querySelectorAll('tr');
        for (var i = 0; i < rows.length; i++) {
            var firstCell = rows[i].querySelector('td:first-child');
            if (firstCell) {
                firstCell.textContent = i + 1;
            }
        }
    }

    // Add button click
    addButton.addEventListener('click', function(e) {
        e.preventDefault();
        addItem();
    });

    // Remove button click (event delegation)
    tableBody.addEventListener('click', function(e) {
        var target = e.target;
        while (target && target !== tableBody) {
            if (target.classList && target.classList.contains('remove-item')) {
                var itemId = target.getAttribute('data-item-id');
                if (itemId) {
                    removeItem(itemId);
                }
                break;
            }
            target = target.parentNode;
        }
    });

    // Handle sparepart selection change
    tableBody.addEventListener('change', function(e) {
        if (e.target.classList && e.target.classList.contains('sparepart-select')) {
            var selectedOption = e.target.options[e.target.selectedIndex];
            var row = e.target.closest('tr');

            if (row) {
                var nomorPart = row.querySelector('.nomor-part');
                var namaPart = row.querySelector('.nama-part');
                var namaMerek = row.querySelector('.nama-merek');
                var sisaBarang = row.querySelector('.sisa-barang');

                if (selectedOption && selectedOption.value) {
                    if (nomorPart) nomorPart.value = selectedOption.getAttribute('data-nomor') || '';
                    if (namaPart) namaPart.value = selectedOption.getAttribute('data-nama') || '';
                    if (namaMerek) namaMerek.value = selectedOption.getAttribute('data-merek') || '';
                    if (sisaBarang) sisaBarang.value = selectedOption.getAttribute('data-stock') || 0;
                } else {
                    if (nomorPart) nomorPart.value = '';
                    if (namaPart) namaPart.value = '';
                    if (namaMerek) namaMerek.value = '';
                    if (sisaBarang) sisaBarang.value = 0;
                }
            }
        }
    });

    // Form validation
    if (form) {
        // console.log('Form found, adding submit listener');
        form.addEventListener('submit', function(e) {
            // console.log('Form submit event triggered');
            e.preventDefault();

            var itemCount = tableBody.querySelectorAll('tr').length;

            if (itemCount === 0) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Minimal harus ada satu item!',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            // Get which button was clicked
            var actionType = e.submitter ? e.submitter.value : 'draft';
            // console.log('Action type:', actionType);
            // console.log('Submitter element:', e.submitter);
            // console.log('All form data before submit:', new FormData(form));

            var title = actionType === 'submit' ? 'Konfirmasi Submit' : 'Konfirmasi Simpan Draft';
            var text = actionType === 'submit' ?
                      'Apakah Anda yakin ingin submit Work Order ini? Work Order akan langsung dikirim untuk approval.' :
                      'Apakah Anda yakin ingin menyimpan Work Order ini sebagai draft?';
            var confirmText = actionType === 'submit' ? 'Ya, Submit!' : 'Ya, Simpan Draft!';
            var confirmColor = actionType === 'submit' ? '#28a745' : '#6c757d';

            // console.log('Showing SweetAlert2 with action:', actionType);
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
                // console.log('SweetAlert2 result:', result);
                if (result.isConfirmed) {
                    // Convert formatted QTY values back to plain numbers before submit
                    var qtyInputs = form.querySelectorAll('.qty-input');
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
                    form.appendChild(actionTypeInput);

                    // console.log('Final form data before submit:', new FormData(form));
                    // console.log('Action type being sent:', actionType);

                    // Submit the form
                    form.submit();
                }
            });
        });
    }

    // Add initial item
    addItem();
});

function getSatuanOptions(selectedId) {
    var html = '<option value="">Pilih Satuan</option>';
    satuanList.forEach(function(s) {
        html += '<option value="' + s.id + '"' + (selectedId && selectedId == s.id ? ' selected' : '') + '>' + s.kode_satuan + '</option>';
    });
    return html;
}

// Global event delegation for sparepart duplicate validation
$(document).on('select2:select', '.sparepart-select', function(e) {
    var selectedData = e.params.data;
    var row = this.closest('tr');

    if (row && selectedData) {
        // console.log('Global validation - Checking for duplicate sparepart:', selectedData.id);

        // Check for duplicate sparepart selection
        var selectedSparepartId = selectedData.id;
        var isDuplicate = false;
        var duplicateRow = null;

        // Check all existing sparepart selections
        $('#items-table tbody tr').each(function() {
            var currentRow = $(this);
            var currentSparepartSelect = currentRow.find('.sparepart-select');

            // Skip the current row being edited
            if (currentRow[0] === row) {
                return;
            }

            var currentSparepartId = currentSparepartSelect.val();

            // Convert both to string for comparison
            if (currentSparepartId && String(currentSparepartId) === String(selectedSparepartId)) {
                // console.log('Global validation - Duplicate found!');
                isDuplicate = true;
                duplicateRow = currentRow;
                return false; // Break the loop
            }
        });

        if (isDuplicate) {
            // Show error message
            Swal.fire({
                title: 'Sparepart Duplikat!',
                text: 'Sparepart "' + selectedData.nomor_part + ' - ' + selectedData.nama_part + '" sudah dipilih di baris lain. Silakan pilih sparepart yang berbeda.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });

            // Clear the selection
            $(this).val(null).trigger('change');
            return false; // Prevent default behavior
        }
    }
});

</script>
@endpush
