@extends('layouts.admin')

@section('title', 'Edit Work Order')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Permohonan Permintaan Barang</h4>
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
                            <div class="mb-3">
                                <label for="nomor_permohonan" class="form-label">Nomor WO</label>
                                <input type="text" class="form-control" id="nomor_permohonan" value="{{ $permohonan->nomor_permohonan }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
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
                            <div class="mb-3">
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
                            <div class="mb-3">
                                <label for="unit_name" class="form-label">Nama Unit</label>
                                <input type="text" class="form-control" id="unit_name" readonly 
                                       value="{{ $units->firstWhere('kode_unit', $permohonan->unit_code)->nama_unit ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="unit_name" class="form-label">Nama Unit</label>
                                <input type="text" class="form-control" id="unit_name" readonly 
                                       value="{{ $units->firstWhere('kode_unit', $permohonan->unit_code)->nama_unit ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="serial_number" class="form-label">Serial Number</label>
                                <input type="text" class="form-control" id="serial_number" readonly 
                                       value="{{ $units->firstWhere('kode_unit', $permohonan->unit_code)->serial_number ?? '' }}">
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Items Section -->
                    <div class="row">
                        <div class="col-12">
                            <h5>Detail Barang</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="items-table">
                                    <thead>
                                        <tr>
                                            <th width="3%">No</th>
                                            <th width="20%">Sparepart</th>
                                            <th width="12%">Nomor Part</th>
                                            <th width="18%">Nama Part</th>
                                            <th width="8%">Satuan</th>
                                            <th width="8%">Sisa</th>
                                            <th width="8%">Jumlah</th>
                                            <th width="15%">Keterangan</th>
                                            <th width="8%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Items will be added here dynamically -->
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-success btn-sm mt-2" id="add-item">
                                <i data-feather="plus"></i> Tambah Item
                            </button>
                        </div>
                    </div>

                    <hr>

                    <!-- Action Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex">
                                <button type="submit" class="btn btn-primary"><i data-feather="save" class="me-1"></i> Update Permohonan Permintaan Barang</button>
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
</style>
@endpush

@push('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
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
            '<td style="width: 3%;">' + itemCounter + '</td>' +
            '<td style="width: 20%;"><select class="form-select sparepart-select" name="details[' + itemCounter + '][sparepart_id]" required>' +
            (detail ? sparepartOptions : '<option value="">Pilih Sparepart</option>') +
            '</select></td>' +
            '<td style="width: 12%;"><input type="text" class="form-control nomor-part" name="details[' + itemCounter + '][nomor_part]" value="' + (detail ? detail.nomor_part || '' : '') + '" readonly></td>' +
            '<td style="width: 18%;"><input type="text" class="form-control nama-part" name="details[' + itemCounter + '][nama_part]" value="' + (detail ? detail.nama_part || '' : '') + '" readonly></td>' +
            '<td style="width: 8%;"><select class="form-select satuan-select" name="details[' + itemCounter + '][satuan_id]" required>' + getSatuanOptions(detail ? detail.satuan_id : null) + '</select></td>' +
            '<td style="width: 8%;"><input type="number" class="form-control sisa-barang" name="details[' + itemCounter + '][sisa_barang]" value="' + (selectedSparepart ? selectedSparepart.current_stock : 0) + '" min="0" readonly></td>' +
            '<td style="width: 8%;"><input type="number" class="form-control" name="details[' + itemCounter + '][jumlah_permintaan]" value="' + (detail ? detail.jumlah_permintaan || 1 : 1) + '" min="1" required></td>' +
            '<td style="width: 15%;"><input type="text" class="form-control" name="details[' + itemCounter + '][keterangan]" value="' + (detail ? detail.keterangan || '' : '') + '"></td>' +
            '<td style="width: 8%;"><button type="button" class="btn btn-danger btn-sm remove-item" data-item-id="' + itemCounter + '"><i data-feather="trash"></i></button></td>';

        newRow.innerHTML = rowContent;
        tableBody.appendChild(newRow);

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
                if (row) {
                    var nomorPart = row.querySelector('.nomor-part');
                    var namaPart = row.querySelector('.nama-part');
                    var sisaBarang = row.querySelector('.sisa-barang');
                    var satuanSelect = row.querySelector('.satuan-select');
                    
                    if (selectedOption && selectedOption.value) {
                        if (nomorPart) nomorPart.value = selectedOption.getAttribute('data-nomor') || '';
                        if (namaPart) namaPart.value = selectedOption.getAttribute('data-nama') || '';
                        if (sisaBarang) sisaBarang.value = selectedOption.getAttribute('data-stock') || 0;
                        if (satuanSelect) satuanSelect.value = selectedOption.getAttribute('data-satuan') || '';
                    } else {
                        if (nomorPart) nomorPart.value = '';
                        if (namaPart) namaPart.value = '';
                        if (sisaBarang) sisaBarang.value = 0;
                        if (satuanSelect) satuanSelect.value = '';
                    }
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
                if (row) {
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
            var itemCount = tableBody.querySelectorAll('tr').length;
            if (itemCount === 0) {
                e.preventDefault();
                alert('Minimal harus ada satu item!');
                return false;
            }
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
        html += '<option value="' + s.id + '"' + (selectedId && selectedId == s.id ? ' selected' : '') + '>' + s.nama_satuan + '</option>';
    });
    return html;
}
</script>
@endpush 