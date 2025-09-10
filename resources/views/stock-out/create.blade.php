@extends('layouts.admin')

@section('title', 'Buat GI (Goods Issue)')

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

    /* Fix Select2 height to match other form controls */
    .select2-container--bootstrap-5 .select2-selection {
        height: 38px !important;
        line-height: 1.5;
        padding: 0.375rem 0.75rem;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 1.5;
        padding-left: 0;
        padding-right: 0;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }

    /* Ensure consistent spacing */
    .mb-1 {
        margin-bottom: 0.25rem !important;
    }

    .mb-3 {
        margin-bottom: 1rem !important;
    }

    /* Control Select2 dropdown width */
    .select2-container--bootstrap-5 .select2-dropdown {
        min-width: 300px;
        max-width: 500px;
    }

    /* For table Select2, make it narrower */
    #items-table .select2-container--bootstrap-5 .select2-dropdown {
        min-width: 250px;
        max-width: 400px;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Buat GI (Goods Issue)</h4>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('stock-outs.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form id="stockOutForm" action="{{ route('stock-outs.store') }}" method="POST">
                    @csrf
                    
                    <!-- Workflow Selection -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-3">
                                <i data-feather="settings" class="me-1" style="width: 16px; height: 16px;"></i>
                                Pilih Sumber Barang Keluar
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check p-3 border rounded h-100">
                                        <input class="form-check-input" type="radio" name="stock_out_source" id="stock_out_source_wo" value="wo">
                                        <label class="form-check-label" for="stock_out_source_wo">
                                            <strong>Work Order (Auto-fill dari WO Approved)</strong>
                                            <br>
                                            <small class="text-muted">WO Approved → Cek Stok → Auto-fill Items → Barang Keluar</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check p-3 border rounded h-100">
                                        <input class="form-check-input" type="radio" name="stock_out_source" id="stock_out_source_manual" value="manual" checked>
                                        <label class="form-check-label" for="stock_out_source_manual">
                                            <strong>Input Manual (Seperti Sekarang)</strong>
                                            <br>
                                            <small class="text-muted">Pilih sparepart manual → Input quantity → Barang Keluar</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- WO Source Section -->
                    <div id="wo-source-section" class="stock-out-source-section" style="display: none;">
                        <div class="row mb-3">
                            <div class="col-12">
                                <h6 class="mb-3">
                                    <i data-feather="file-text" class="me-1" style="width: 16px; height: 16px;"></i>
                                    Sumber: Work Order
                                </h6>
                                <div class="form-group">
                                    <label for="work_order_id" class="form-label">
                                        Work Order <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control select2" id="work_order_id" name="work_order_id">
                                        <option value="">Pilih Work Order</option>
                                        @foreach($workOrders ?? [] as $wo)
                                            <option value="{{ $wo->id }}" 
                                                    data-wo-number="{{ $wo->nomor_permohonan }}"
                                                    data-unit-info="{{ $wo->unit_name }}"
                                                    data-keperluan="{{ $wo->keperluan }}">
                                                {{ $wo->nomor_permohonan }} - {{ $wo->unit_name }} ({{ $wo->keperluan }})
                                            </option>
                                        @endforeach
                                    </select>
                                    
                                    <!-- Debug Info -->
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <strong>Debug:</strong> 
                                            @if(isset($workOrders))
                                                Work Orders count: {{ $workOrders->count() }}
                                                @if($workOrders->count() > 0)
                                                    <br>Available WOs: 
                                                    @foreach($workOrders->take(3) as $wo)
                                                        {{ $wo->nomor_permohonan }}{{ !$loop->last ? ', ' : '' }}
                                                    @endforeach
                                                    @if($workOrders->count() > 3)
                                                        ... dan {{ $workOrders->count() - 3 }} lainnya
                                                    @endif
                                                @else
                                                    <br><span class="text-warning">Tidak ada Work Order yang tersedia!</span>
                                                @endif
                                            @else
                                                <br><span class="text-warning">Variable $workOrders tidak terdefinisi!</span>
                                            @endif
                                        </small>
                                    </div>
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i> Pilih WO yang sudah approved dan memiliki stok tersedia
                                        <br><span class="text-info" id="wo-counter">Tersedia {{ $workOrders->count() ?? 0 }} WO yang dapat dipilih</span>
                                        <br><span class="text-success"><i data-feather="check-circle" class="me-1"></i>Items akan otomatis dimuat ke tabel di bawah</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Manual Source Section -->
                    <div id="manual-source-section" class="stock-out-source-section">
                        <div class="row mb-3">
                            <div class="col-12">
                                <h6 class="mb-3">
                                    <i data-feather="edit" class="me-1" style="width: 16px; height: 16px;"></i>
                                    Sumber: Input Manual
                                </h6>
                                <p class="text-muted mb-0">Input barang keluar secara manual seperti sebelumnya</p>
                            </div>
                        </div>
                    </div>

                    <!-- Header Information -->
                    <!-- Unit Information -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-3">
                                <i data-feather="settings" class="me-1" style="width: 16px; height: 16px;"></i>
                                Informasi Unit
                            </h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="unit_id" class="form-label">Unit <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="unit_id" name="unit_id" required>
                                    <option value="">Pilih Unit</option>
                                    @if(isset($units) && $units->count() > 0)
                                        @foreach($units as $unit)
                                            <option value="{{ $unit->kode_unit }}" 
                                                    data-nama-unit="{{ $unit->nama_unit }}"
                                                    data-serial-number="{{ $unit->serial_number }}"
                                                    data-brand="{{ $unit->brand ? $unit->brand->nama_brand : '' }}"
                                                    data-jenis-unit="{{ $unit->jenisUnit ? $unit->jenisUnit->nama_jenis_unit : '' }}">
                                                {{ $unit->kode_unit }} - {{ $unit->nama_unit }} ({{ $unit->serial_number }})
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="" disabled>No units available</option>
                                    @endif
                                </select>
                                @if(!isset($units) || $units->count() == 0)
                                    <small class="text-danger">No units found for this location</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Nama Unit</label>
                                <input type="text" id="nama_unit_display" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Serial Number</label>
                                <input type="text" id="serial_number_display" class="form-control" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Site/Lokasi</label>
                                <input type="text" class="form-control" value="{{ $lokasi ? $lokasi->lokasi_nama : 'N/A' }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nomor GI <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_barang_keluar" class="form-control" value="{{ old('nomor_barang_keluar', $nomorBarangKeluar) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Items Section -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0">
                                    <span id="details-title-wo" class="details-title" style="display: none;">Detail Barang (Auto-fill dari WO)</span>
                                    <span id="details-title-manual" class="details-title">Detail Barang (Input Manual)</span>
                                </h5>
                                <div id="manual-controls">
                                    <button type="button" class="btn btn-success btn-sm" id="add-item">
                                        <i data-feather="plus"></i> Tambah Item
                                    </button>
                                </div>
                            </div>
                            

                            
                            <!-- Manual Items Table -->
                            <div id="manual-items-table">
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
                    </div>

                    <hr>

                    <!-- Action Buttons -->
                    <div class="row mt-2">
                        <div class="col-12">
                            {{-- <button type="submit" name="action_type" value="save" class="btn btn-secondary me-2">
                                <i data-feather="file-text" class="me-1"></i> Simpan sebagai Draft
                            </button> --}}
                            <button type="submit" name="action_type" value="submit" class="btn btn-primary">
                                <i data-feather="send" class="me-1"></i> Submit Barang Keluar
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
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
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
    padding: 4px 6px;
    height: auto;
}

#items-table .btn-sm {
    padding: 2px 6px;
    font-size: 0.75rem;
}

.select2-container--bootstrap-5 .select2-selection {
    font-size: 0.8rem;
    padding: 4px 6px;
    height: auto;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
// Initialize variables
var itemCounter = 0;
var spareparts = @json($spareparts);
var satuanList = @json($satuan);

// Wait for page to load
document.addEventListener('DOMContentLoaded', function() {
    // Get elements
    var addButton = document.getElementById('add-item');
    var tableBody = document.querySelector('#items-table tbody');
    var form = document.getElementById('stockOutForm');
    
    // Initialize Select2 for all select elements
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: function() {
            return $(this).data('placeholder') || 'Pilih opsi...';
        }
    });

    // Auto-focus search box when Select2 dropdown opens
    $(document).on('select2:open', function() {
        console.log('Select2 opened, attempting to focus search field...');
        setTimeout(function() {
            var searchField = $('.select2-search__field');
            if (searchField.length > 0) {
                searchField.focus();
                console.log('Search field focused successfully');
            } else {
                console.log('Search field not found');
            }
        }, 50);
    });

    // Alternative approach for auto-focus
    $(document).on('select2:opening', function() {
        console.log('Select2 opening, attempting to focus search field...');
        setTimeout(function() {
            var searchField = $('.select2-search__field');
            if (searchField.length > 0) {
                searchField.focus();
                console.log('Search field focused successfully (opening event)');
            } else {
                console.log('Search field not found (opening event)');
            }
        }, 100);
    });
    
    console.log('Select2 initialized for all .select2 elements');
    console.log('Work Orders available:', @json($workOrders ?? []));
    
    // Check if elements exist for items table
    if (!addButton || !tableBody) {
        return;
    }

    // Handle workflow selection
    $('input[name="stock_out_source"]').on('change', function() {
        var source = $(this).val();
        
        // Hide all source sections
        $('.stock-out-source-section').hide();
        
        // Show selected source section
        if (source === 'wo') {
            $('#wo-source-section').show();
            $('#work_order_id').prop('required', true);
            
            // Show items table for WO mode too
            $('#manual-items-table').show();
            $('#manual-controls').show();
            
        } else if (source === 'manual') {
            $('#manual-source-section').show();
            $('#work_order_id').prop('required', false);
            
            // Show items table for manual mode
            $('#manual-items-table').show();
            $('#manual-controls').show();
        }
        
        // Clear selections when switching
        $('#work_order_id').val('').trigger('change');
        // Clear items table when switching
        $('#items-table tbody').empty();
        itemCounter = 0;
    });

    // Handle WO selection
    $('#work_order_id').on('select2:select', function(e) {
        var data = e.params.data;
        console.log('WO selected:', data);
        console.log('WO ID:', data.id);
        console.log('Event triggered successfully');
        
        // Auto-load WO items to form immediately
        loadWOItemsToForm(data.id);
    });

    // Handle Unit selection
    $('#unit_id').on('select2:select', function(e) {
        var selectedOption = $(this).find('option:selected');
        var namaUnit = selectedOption.data('nama-unit');
        var serialNumber = selectedOption.data('serial-number');
        
        // Update display fields
        $('#nama_unit_display').val(namaUnit);
        $('#serial_number_display').val(serialNumber);
    });

    // Handle Unit clear selection
    $('#unit_id').on('select2:clear', function(e) {
        // Clear display fields
        $('#nama_unit_display').val('');
        $('#serial_number_display').val('');
    });

    // Handle WO clear selection
    $('#work_order_id').on('select2:clear', function(e) {
        // Clear items table when WO is cleared
        $('#items-table tbody').empty();
        itemCounter = 0;
    });

    // Add initial item for manual mode
    addItem();

    // Add item function
    function addItem() {
        itemCounter++;

        // Create row
        var newRow = document.createElement('tr');
        newRow.id = 'item-' + itemCounter;

        // Create row content with empty sparepart select
        var rowContent =
            '<td style="width: 4%;" class="text-center">' + itemCounter + '</td>' +
            '<td style="width: 25%;"><select class="form-select sparepart-select" name="items[' + itemCounter + '][sparepart_id]" required><option value="">Pilih Sparepart</option></select></td>' +
            '<td style="width: 12%;"><input type="text" class="form-control nomor-part" name="items[' + itemCounter + '][nomor_part]" readonly></td>' +
            '<td style="width: 15%;"><input type="text" class="form-control nama-part" name="items[' + itemCounter + '][nama_part]" readonly></td>' +
            '<td style="width: 8%;"><select class="form-select satuan-select" name="items[' + itemCounter + '][satuan_id]" required>' + getSatuanOptions() + '</select></td>' +
            '<td style="width: 8%;"><input type="number" class="form-control stock-available" value="0" min="0" readonly></td>' +
            '<td style="width: 8%;"><input type="number" class="form-control qty-input" name="items[' + itemCounter + '][qty]" value="1" min="1" required></td>' +
            '<td style="width: 12%;"><input type="text" class="form-control" name="items[' + itemCounter + '][keterangan]"></td>' +
            '<td style="width: 8%;" class="text-center"><button type="button" class="btn btn-danger btn-sm remove-item" data-item-id="' + itemCounter + '"><i data-feather="trash"></i></button></td>';

        // Add row to table
        newRow.innerHTML = rowContent;
        tableBody.appendChild(newRow);

        // Initialize Select2 for sparepart dropdown
        var sparepartSelect = newRow.querySelector('.sparepart-select');
        $(sparepartSelect).select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Pilih Sparepart (ketik untuk mencari...)',
            allowClear: true,
            data: spareparts.map(function(sparepart) {
                return {
                    id: sparepart.id,
                    text: sparepart.nomor_part + ' - ' + sparepart.nama_part,
                    sparepart: sparepart
                };
            }),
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
                            <strong>${data.sparepart.nomor_part}</strong> - ${data.sparepart.nama_part}
                        </div>
                        <small class="text-muted">${data.sparepart.jenis_barang ? data.sparepart.jenis_barang.nama_jenis : ''}</small>
                    </div>
                `);
            },
            templateSelection: function(data) {
                if (!data.id) return data.text;
                return data.sparepart.nomor_part + ' - ' + data.sparepart.nama_part;
            }
        });

        // Auto-focus search box when this Select2 dropdown opens
        $(sparepartSelect).on('select2:open', function() {
            setTimeout(function() {
                $('.select2-search__field').focus();
            }, 50);
        });

        // Handle sparepart selection change
        $(sparepartSelect).on('select2:select', function(e) {
            var selectedData = e.params.data;
            var row = $(this).closest('tr');
            
            if (selectedData.sparepart) {
                var sparepart = selectedData.sparepart;
                
                // Fill in the details
                row.find('.nomor-part').val(sparepart.nomor_part);
                row.find('.nama-part').val(sparepart.nama_part);
                if (sparepart.satuan) {
                    row.find('.satuan-select').val(sparepart.satuan.id).trigger('change');
                }
                
                // Get stock from inventory
                var stock = 0;
                if (sparepart.inventory && sparepart.inventory.length > 0) {
                    stock = sparepart.inventory[0].quantity || 0;
                }
                row.find('.stock-available').val(stock);
                
                // Set max qty
                var qtyInput = row.find('.qty-input');
                qtyInput.attr('max', stock);
                if (parseInt(qtyInput.val()) > stock) {
                    qtyInput.val(stock);
                }
            }
        });

        // Handle sparepart selection clear
        $(sparepartSelect).on('select2:clear', function(e) {
            var row = $(this).closest('tr');
            row.find('.nomor-part').val('');
            row.find('.nama-part').val('');
            row.find('.satuan-select').val('').trigger('change');
            row.find('.stock-available').val(0);
            row.find('.qty-input').val(1).attr('max', 0);
        });

        // Initialize Feather icons
        feather.replace();
    }

    // Add item button click
    addButton.addEventListener('click', function() {
        addItem();
    });

    // Remove item function
    function removeItem(itemId) {
        var row = document.getElementById('item-' + itemId);
        if (row) {
            // Destroy Select2 before removing
            var select = row.querySelector('.sparepart-select');
            if (select) {
                $(select).select2('destroy');
            }
            row.remove();
            renumberRows();
        }
    }

    // Load WO Details function (simplified - just for reference)
    function loadWODetails(woId) {
        // This function is kept for reference but not used anymore
        // Items are now loaded directly when WO is selected
    }

    // Load WO Items to Form function
    function loadWOItemsToForm(woId) {
        console.log('loadWOItemsToForm called with ID:', woId);
        // Fetch WO details and populate form
        $.ajax({
            url: '/stock-outs/work-order/' + woId + '/details',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    populateFormWithWOItems(response.data);
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Error loading Work Order details', 'error');
            }
        });
    }

    // Populate Form with WO Items function
    function populateFormWithWOItems(woData) {
        console.log('populateFormWithWOItems called with data:', woData);
        // Clear existing items
        $('#items-table tbody').empty();
        itemCounter = 0;

        // Add items from WO
        woData.details.forEach(function(detail) {
            itemCounter++;

            var newRow = document.createElement('tr');
            newRow.id = 'item-' + itemCounter;

            var rowContent =
                '<td style="width: 4%;" class="text-center">' + itemCounter + '</td>' +
                '<td style="width: 25%;"><select class="form-select sparepart-select" name="items[' + itemCounter + '][sparepart_id]" required><option value="' + detail.sparepart_id + '">' + detail.sparepart.nomor_part + ' - ' + detail.sparepart.nama_part + '</option></select></td>' +
                '<td style="width: 12%;"><input type="text" class="form-control nomor-part" name="items[' + itemCounter + '][nomor_part]" value="' + detail.nomor_part + '" readonly></td>' +
                '<td style="width: 15%;"><input type="text" class="form-control nama-part" name="items[' + itemCounter + '][nama_part]" value="' + detail.nama_part + '" readonly></td>' +
                '<td style="width: 8%;"><select class="form-select satuan-select" name="items[' + itemCounter + '][satuan_id]" required>' + getSatuanOptions(detail.satuan_id) + '</select></td>' +
                '<td style="width: 8%;"><input type="number" class="form-control stock-available" value="' + detail.stock_available + '" min="0" readonly></td>' +
                '<td style="width: 8%;"><input type="number" class="form-control qty-input" name="items[' + itemCounter + '][qty]" value="' + detail.jumlah_permintaan + '" min="1" required></td>' +
                '<td style="width: 12%;"><input type="text" class="form-control" name="items[' + itemCounter + '][keterangan]" value="' + (detail.keterangan || '') + '"></td>' +
                '<td style="width: 8%;" class="text-center"><button type="button" class="btn btn-danger btn-sm remove-item" data-item-id="' + itemCounter + '"><i data-feather="trash"></i></button></td>';

            newRow.innerHTML = rowContent;
            $('#items-table tbody').append(newRow);

            // Initialize Select2 for sparepart dropdown (for WO items)
            var sparepartSelect = newRow.querySelector('.sparepart-select');
            $(sparepartSelect).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Pilih Sparepart (ketik untuk mencari...)',
                allowClear: true,
                data: spareparts.map(function(sparepart) {
                    return {
                        id: sparepart.id,
                        text: sparepart.nomor_part + ' - ' + sparepart.nama_part,
                        sparepart: sparepart
                    };
                }),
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
                                <strong>${data.sparepart.nomor_part}</strong> - ${data.sparepart.nama_part}
                            </div>
                            <small class="text-muted">${data.sparepart.jenis_barang ? data.sparepart.jenis_barang.nama_jenis : ''}</small>
                        </div>
                    `);
                },
                templateSelection: function(data) {
                    if (!data.id) return data.text;
                    return data.sparepart.nomor_part + ' - ' + data.sparepart.nama_part;
                }
            });

            // Auto-focus search box when this Select2 dropdown opens
            $(sparepartSelect).on('select2:open', function() {
                setTimeout(function() {
                    $('.select2-search__field').focus();
                }, 50);
            });

            // Set selected values
            newRow.querySelector('.satuan-select').value = detail.satuan_id;
        });

        // Show success message
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: woData.details.length + ' items berhasil dimuat dari Work Order: ' + woData.nomor_permohonan,
            confirmButtonText: 'OK'
        });
    }

    // Make functions globally accessible
    window.loadWOItemsToForm = loadWOItemsToForm;
    window.populateFormWithWOItems = populateFormWithWOItems;

    // Remove item button click
    tableBody.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            var button = e.target.closest('.remove-item');
            var itemId = button.getAttribute('data-item-id');
            
            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin menghapus item ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    removeItem(itemId);
                }
            });
        }
    });

    // Renumber rows
    function renumberRows() {
        var rows = tableBody.querySelectorAll('tr');
        rows.forEach(function(row, index) {
            var numberCell = row.querySelector('td:first-child');
            if (numberCell) {
                numberCell.textContent = index + 1;
            }
        });
        itemCounter = rows.length;
    }

    // Form submission with SweetAlert2
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const submitter = e.submitter;
        const actionType = submitter.value;
        const actionText = actionType === 'submit' ? 'Submit' : 'Simpan';
        
        // Validation
        if (tableBody.querySelectorAll('tr').length === 0) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Minimal harus ada 1 item sparepart.',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Check if all sparepart selects are filled
        let isValid = true;
        let emptyRows = [];
        tableBody.querySelectorAll('.sparepart-select').forEach(function(select, index) {
            if (!select.value) {
                isValid = false;
                emptyRows.push(index + 1);
            }
        });

        if (!isValid) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Semua sparepart harus dipilih. Baris yang kosong: ' + emptyRows.join(', '),
                confirmButtonText: 'OK'
            });
            return;
        }

        // Check if all qty inputs are filled and valid
        isValid = true;
        let invalidRows = [];
        tableBody.querySelectorAll('.qty-input').forEach(function(input, index) {
            if (!input.value || parseInt(input.value) < 1) {
                isValid = false;
                invalidRows.push(index + 1);
            }
        });

        if (!isValid) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Semua quantity harus diisi dengan nilai minimal 1. Baris yang invalid: ' + invalidRows.join(', '),
                confirmButtonText: 'OK'
            });
            return;
        }

        // Confirmation
        Swal.fire({
            title: 'Konfirmasi',
            text: `Apakah Anda yakin ingin ${actionText.toLowerCase()} transaksi barang keluar ini?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, ' + actionText,
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit form
                const formData = new FormData(form);
                formData.append('action_type', actionType);
                
                $.ajax({
                    url: form.action,
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message || 'Transaksi barang keluar berhasil disimpan.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = '{{ route("stock-outs.index") }}';
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
                        
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            errorMessage = Object.values(errors).flat().join('\n');
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: errorMessage,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });

    // Display backend errors
    @if ($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonText: 'OK'
        });
    @endif

    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session("error") }}',
            confirmButtonText: 'OK'
        });
    @endif

    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            confirmButtonText: 'OK'
        });
    @endif
});

function getSatuanOptions(selectedId) {
    var html = '<option value="">Pilih Satuan</option>';
    satuanList.forEach(function(s) {
        html += '<option value="' + s.id + '"' + (selectedId && selectedId == s.id ? ' selected' : '') + '>' + s.nama_satuan + '</option>';
    });
    return html;
}
</script>
@endpush 