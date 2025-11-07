@extends('layouts.admin')

@section('title', 'Edit Work Order')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Work Order</h4>
                <div class="card-tools">
                    <a href="{{ route('work-order.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('work-order.update', $permohonan->id) }}" method="POST" id="work-order-form">
                    @csrf
                    @method('PUT')

                    <!-- Header Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="nomor_permohonan" class="form-label">Nomor WO <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_permohonan" name="nomor_permohonan" value="{{ $permohonan->nomor_permohonan }}" required>
                                @error('nomor_permohonan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="tanggal_periode" class="form-label">Tanggal Periode <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_periode') is-invalid @enderror"
                                       id="tanggal_periode" name="tanggal_periode"
                                       value="{{ old('tanggal_periode', $permohonan->tanggal_periode ? $permohonan->tanggal_periode->format('Y-m-d') : '') }}" required>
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
                                        data-allow-clear="true">
                                    <option value="">Pilih Unit</option>
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->kode_unit }}"
                                                data-unit-name="{{ $unit->nama_unit }}"
                                                data-serial-number="{{ $unit->serial_number }}"
                                                {{ old('unit_code', $permohonan->unit_code) == $unit->kode_unit ? 'selected' : '' }}>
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
                                <input type="text" class="form-control" id="unit_name" readonly
                                       value="{{ $units->firstWhere('kode_unit', $permohonan->unit_code)->nama_unit ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="unit_name" class="form-label">Nama Unit</label>
                                <input type="text" class="form-control" id="unit_name" readonly
                                       value="{{ $units->firstWhere('kode_unit', $permohonan->unit_code)->nama_unit ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="serial_number" class="form-label">Serial Number</label>
                                <input type="text" class="form-control" id="serial_number" readonly
                                       value="{{ $units->firstWhere('kode_unit', $permohonan->unit_code)->serial_number ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                                <select class="form-select @error('priority') is-invalid @enderror select-two"
                                        id="priority" name="priority" required>
                                    <option value="">Pilih Priority</option>
                                    @foreach(['normal' => 'Normal', 'urgent' => 'Urgent'] as $key => $value)
                                        <option value="{{ $key }}" {{ old('priority', $permohonan->priority ?? 'normal') == $key ? 'selected' : '' }}>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="keperluan" class="form-label">Keperluan</label>
                                <textarea class="form-control @error('keperluan') is-invalid @enderror"
                                          id="keperluan" name="keperluan" rows="3"
                                          placeholder="Jelaskan keperluan permintaan barang...">{{ old('keperluan', $permohonan->keperluan) }}</textarea>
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
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex">
                                {{-- <button type="submit" class="btn btn-secondary me-2" name="action_type" value="update">
                                    <i data-feather="save" class="me-1"></i> Simpan Perubahan
                                </button> --}}
                                <button type="submit" class="btn btn-primary" name="action_type" value="submit">
                                    <i data-feather="send" class="me-1"></i> Submit Work Order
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
<script src="{{ asset("assets/offline/jquery-3.6.0.min.js") }}"></script>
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
var spareparts = @json($spareparts);
var existingDetails = @json($permohonan->details);
var satuanOptions = @json($satuan);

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
    function addItem(detail = null) {
        itemCounter++;
        var tableBody = document.querySelector('#items-table tbody');
        var newRow = document.createElement('tr');
        newRow.id = 'item-' + itemCounter;

        // Find selected sparepart if editing
        var selectedSparepart = null;
        if (detail && detail.sparepart_id) {
            selectedSparepart = spareparts.find(function(sp) {
                return sp.id == detail.sparepart_id;
            });
            if (!selectedSparepart) {
                selectedSparepart = {
                    id: detail.sparepart_id,
                    nomor_part: detail.nomor_part,
                    nama_part: detail.nama_part,
                    nama_merek: detail.nama_merek,
                    current_stock: detail.sisa_barang || 0,
                    merek: { nama_merek: detail.nama_merek }
                };
            }
        }

        // Create sparepart options for existing detail
        var sparepartOptions = '<option value="">Pilih Sparepart</option>';
        if (spareparts && spareparts.length > 0) {
            for (var i = 0; i < spareparts.length; i++) {
                var sp = spareparts[i];
                var merekName = '-';
                var currentStock = sp.current_stock || 0;
                var selected = selectedSparepart && sp.id == selectedSparepart.id ? 'selected' : '';
                sparepartOptions += '<option value="' + sp.id + '" data-nomor="' + (sp.nomor_part || '') + '" data-nama="' + (sp.nama_part || '') + '" data-merek="' + merekName + '" data-stock="' + currentStock + '" ' + selected + '>' + (sp.nomor_part || '') + ' - ' + (sp.nama_part || '') + ' (Stock: ' + currentStock + ')</option>';
            }
        }

        // Build row content
        var rowContent =
            '<td style="width: 4%;" class="text-center">' + itemCounter + '</td>' +
            '<td style="width: 25%;"><select class="form-select sparepart-select" name="details[' + itemCounter + '][sparepart_id]" required>' +
            (detail ? sparepartOptions : '<option value="">Pilih Sparepart</option>') +
            '</select></td>' +
            '<td style="width: 12%;"><input type="text" class="form-control nomor-part" name="details[' + itemCounter + '][nomor_part]" value="' + (detail ? detail.nomor_part || '' : '') + '" readonly></td>' +
            '<td style="width: 15%;"><input type="text" class="form-control nama-part" name="details[' + itemCounter + '][nama_part]" value="' + (detail ? detail.nama_part || '' : '') + '" readonly></td>' +
            '<td style="width: 8%;"><select class="form-select satuan-select select-two" name="details[' + itemCounter + '][satuan_id]" required>' + getSatuanOptions(detail ? detail.satuan_id : null) + '</select></td>' +
            '<td style="width: 8%;"><input type="number" class="form-control sisa-barang" name="details[' + itemCounter + '][sisa_barang]" value="' + (selectedSparepart ? selectedSparepart.current_stock : 0) + '" min="0" readonly></td>' +
            '<td style="width: 8%;"><input type="text" class="form-control qty-input" name="details[' + itemCounter + '][jumlah_permintaan]" value="' + (detail ? formatNumber(detail.jumlah_permintaan || 1) : '1') + '" required data-original-value="' + (detail ? detail.jumlah_permintaan || 1 : 1) + '"></td>' +
            '<td style="width: 12%;"><input type="text" class="form-control" name="details[' + itemCounter + '][keterangan]" value="' + (detail ? detail.keterangan || '' : '') + '"></td>' +
            '<td style="width: 8%;"><button type="button" class="btn btn-danger btn-sm remove-item" data-item-id="' + itemCounter + '"><i data-feather="trash"></i></button></td>';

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
        // Initialize Select2
        var sparepartSelect = newRow.querySelector('.sparepart-select');
        if (detail) {
            $(sparepartSelect).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Pilih Sparepart (ketik untuk mencari...)',
                allowClear: true,
                templateResult: function(data) {
                    if (data.loading) return data.text;
                    if (!data.id) return data.text;

                    // Extract stock from the option text
                    var stockMatch = data.text.match(/\(Stock: (\d+)\)/);
                    var stock = stockMatch ? stockMatch[1] : 0;

                    return $(
                        '<div class="d-flex justify-content-between align-items-center">' +
                        '<div><strong>' + (data.text.split(' - ')[0] || '') + '</strong><br><small>' + (data.text.split(' - ')[1] || '') + '</small></div>' +
                        '<span class="badge rounded-pill badge-light-info">Stock: ' + stock + '</span>' +
                        '</div>'
                    );
                },
                templateSelection: function(data) {
                    if (!data.id) return data.text;
                    return data.text.split(' (Stock:')[0]; // Remove stock info from selection
                }
            });

            // Add event handler for existing dropdown
            $(sparepartSelect).on('select2:select', function(e) {
                var selectedOption = this.options[this.selectedIndex];
                var row = this.closest('tr');

                if (row && selectedOption && selectedOption.value) {
                    // Check for duplicate sparepart selection
                    var selectedSparepartId = selectedOption.value;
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
                        if (currentSparepartId && currentSparepartId === selectedSparepartId) {
                            isDuplicate = true;
                            duplicateRow = currentRow;
                            return false; // Break the loop
                        }
                    });

                    if (isDuplicate) {
                        // Show error message
                        Swal.fire({
                            title: 'Sparepart Duplikat!',
                            text: 'Sparepart "' + selectedOption.getAttribute('data-nomor') + ' - ' + selectedOption.getAttribute('data-nama') + '" sudah dipilih di baris lain. Silakan pilih sparepart yang berbeda.',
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
                    var sisaBarang = row.querySelector('.sisa-barang');
                    var satuanSelect = row.querySelector('.satuan-select');

                    if (nomorPart) nomorPart.value = selectedOption.getAttribute('data-nomor') || '';
                    if (namaPart) namaPart.value = selectedOption.getAttribute('data-nama') || '';
                    if (sisaBarang) sisaBarang.value = selectedOption.getAttribute('data-stock') || 0;
                    if (satuanSelect) satuanSelect.value = selectedOption.getAttribute('data-satuan') || '';
                } else if (row) {
                    var nomorPart = row.querySelector('.nomor-part');
                    var namaPart = row.querySelector('.nama-part');
                    var sisaBarang = row.querySelector('.sisa-barang');
                    var satuanSelect = row.querySelector('.satuan-select');

                    if (nomorPart) nomorPart.value = '';
                    if (namaPart) namaPart.value = '';
                    if (sisaBarang) sisaBarang.value = 0;
                    if (satuanSelect) satuanSelect.value = '';
                }
            });

            $(sparepartSelect).on('select2:clear', function(e) {
                var row = this.closest('tr');
                if (row) {
                    var nomorPart = row.querySelector('.nomor-part');
                    var namaPart = row.querySelector('.nama-part');
                    var sisaBarang = row.querySelector('.sisa-barang');
                    var satuanSelect = row.querySelector('.satuan-select');

                    if (nomorPart) nomorPart.value = '';
                    if (namaPart) namaPart.value = '';
                    if (sisaBarang) sisaBarang.value = 0;
                    if (satuanSelect) satuanSelect.value = '';
                }
            });
        } else {
            $(sparepartSelect).select2({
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
                            pagination: { more: false }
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
                    return $(
                        '<div class="d-flex justify-content-between align-items-center">' +
                        '<div><strong>' + (data.nomor_part || '') + '</strong><br><small>' + (data.nama_part || '') + '</small></div>' +
                        '<span class="badge rounded-pill badge-light-info">Stock: ' + (data.current_stock || 0) + '</span>' +
                        '</div>'
                    );
                },
                templateSelection: function(data) {
                    if (!data.id) return data.text;
                    return (data.nomor_part || '') + ' - ' + (data.nama_part || '');
                }
            });

            // Add event handler for new dropdown
            $(sparepartSelect).on('select2:select', function(e) {
                var data = e.params.data;
                var row = this.closest('tr');

                if (row && data) {
                    // Check for duplicate sparepart selection
                    var selectedSparepartId = data.id;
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
                        if (currentSparepartId && currentSparepartId === selectedSparepartId) {
                            isDuplicate = true;
                            duplicateRow = currentRow;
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
                    var nomorPart = row.querySelector('.nomor-part');
                    var namaPart = row.querySelector('.nama-part');
                    var sisaBarang = row.querySelector('.sisa-barang');
                    var satuanSelect = row.querySelector('.satuan-select');
                    if (nomorPart) nomorPart.value = data.nomor_part || '';
                    if (namaPart) namaPart.value = data.nama_part || '';
                    if (sisaBarang) sisaBarang.value = data.current_stock || 0;
                    if (satuanSelect) satuanSelect.value = data.satuan_id || '';
                }
            });

            $(sparepartSelect).on('select2:clear', function(e) {
                var row = this.closest('tr');
                if (row) {
                    var nomorPart = row.querySelector('.nomor-part');
                    var namaPart = row.querySelector('.nama-part');
                    var sisaBarang = row.querySelector('.sisa-barang');
                    var satuanSelect = row.querySelector('.satuan-select');

                    if (nomorPart) nomorPart.value = '';
                    if (namaPart) namaPart.value = '';
                    if (sisaBarang) sisaBarang.value = 0;
                    if (satuanSelect) satuanSelect.value = '';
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

    // Form validation
    if (form) {
        form.addEventListener('submit', function(e) {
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
            var actionType = e.submitter ? e.submitter.value : 'update';
            // console.log('Edit form action type:', actionType);

            var title = actionType === 'submit' ? 'Konfirmasi Submit' : 'Konfirmasi Simpan Perubahan';
            var text = actionType === 'submit' ?
                      'Apakah Anda yakin ingin submit Work Order ini? Work Order akan langsung dikirim untuk approval.' :
                      'Apakah Anda yakin ingin menyimpan perubahan Work Order ini?';
            var confirmText = actionType === 'submit' ? 'Ya, Submit!' : 'Ya, Simpan!';
            var confirmColor = actionType === 'submit' ? '#28a745' : '#6c757d';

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

                    // console.log('Edit form submitting with action:', actionType);

                    // Submit the form
                    form.submit();
                }
            });
        });
    }

    // Load existing details
    if (existingDetails && existingDetails.length > 0) {
        existingDetails.forEach(function(detail) {
            addItem(detail);
        });
    } else {
        // Add initial item if no existing details
        addItem();
    }
});

// Buat HTML option untuk dropdown satuan
function getSatuanOptions(selectedId) {
    var satuanList = @json($satuan);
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
