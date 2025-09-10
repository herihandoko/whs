@extends('layouts.admin')

@section('title', 'Edit GI (Goods Issue)')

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
                <h4 class="card-title">Edit GI (Goods Issue)</h4>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('stock-outs.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form id="stockOutForm" action="{{ route('stock-outs.update', $stockOut->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Header Information -->
                    <!-- Unit Information -->
                    <div class="row mb-1">
                        <div class="col-12">
                            <h6 class="mb-1">
                                <i data-feather="settings" class="me-1" style="width: 16px; height: 16px;"></i>
                                Informasi Unit
                            </h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-1">
                                <label for="unit_id" class="form-label">Unit <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="unit_id" name="unit_id" required>
                                    <option value="">Pilih Unit</option>
                                    @foreach($units ?? [] as $unit)
                                        <option value="{{ $unit->kode_unit }}" 
                                                data-nama-unit="{{ $unit->nama_unit }}"
                                                data-serial-number="{{ $unit->serial_number }}"
                                                data-brand="{{ $unit->brand ? $unit->brand->nama_brand : '' }}"
                                                data-jenis-unit="{{ $unit->jenisUnit ? $unit->jenisUnit->nama_jenis_unit : '' }}"
                                                {{ $stockOut->unit && $stockOut->unit->kode_unit == $unit->kode_unit ? 'selected' : '' }}>
                                            {{ $unit->kode_unit }} - {{ $unit->nama_unit }} ({{ $unit->serial_number }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-1">
                                <label class="form-label">Nama Unit</label>
                                <input type="text" id="nama_unit_display" class="form-control" value="{{ $stockOut->unit ? $stockOut->unit->nama_unit : '' }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-1">
                                <label class="form-label">Serial Number</label>
                                <input type="text" id="serial_number_display" class="form-control" value="{{ $stockOut->unit ? $stockOut->unit->serial_number : '' }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $stockOut->tanggal ? $stockOut->tanggal->format('Y-m-d') : date('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label">Site/Lokasi</label>
                                <input type="text" class="form-control" value="{{ $lokasi ? $lokasi->lokasi_nama : 'N/A' }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label">Nomor GI <span class="text-danger">*</span></label>
                                <input type="text" name="nomor_barang_keluar" class="form-control" value="{{ old('nomor_barang_keluar', $stockOut->nomor_barang_keluar) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label class="form-label">Status</label>
                                <input type="text" class="form-control" value="{{ ucfirst($stockOut->status) }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-1">
                                <label class="form-label">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $stockOut->keterangan) }}</textarea>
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
                                        <!-- Items will be loaded here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Action Buttons -->
                    <div class="row mt-2">
                        <div class="col-12">
                            {{-- <button type="submit" name="action_type" value="update" class="btn btn-secondary me-2">
                                <i data-feather="file-text" class="me-1"></i> Simpan Perubahan
                            </button> --}}
                            @if($stockOut->status === 'draft')
                            <button type="submit" name="action_type" value="submit" class="btn btn-primary">
                                <i data-feather="send" class="me-1"></i> Submit Barang Keluar
                            </button>
                            @endif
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
var existingItems = @json($stockOut->items);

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
    
    // Check if elements exist for items table
    if (!addButton || !tableBody) {
        return;
    }

    // Load existing items
    existingItems.forEach(function(item) {
        addItemWithData(item);
    });

    // If no existing items, add one empty row
    if (existingItems.length === 0) {
        addItem();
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
        initializeSelect2(newRow.querySelector('.sparepart-select'));

        // Auto-focus search box when this Select2 dropdown opens
        $(newRow.querySelector('.sparepart-select')).on('select2:open', function() {
            setTimeout(function() {
                $('.select2-search__field').focus();
            }, 50);
        });

        // Initialize Feather icons
        feather.replace();
    }

    // Add item with existing data
    function addItemWithData(item) {
        itemCounter++;

        // Create row
        var newRow = document.createElement('tr');
        newRow.id = 'item-' + itemCounter;

        // Create row content with existing data
        var rowContent =
            '<td style="width: 4%;" class="text-center">' + itemCounter + '</td>' +
            '<td style="width: 25%;"><select class="form-select sparepart-select" name="items[' + itemCounter + '][sparepart_id]" required><option value="">Pilih Sparepart</option></select></td>' +
            '<td style="width: 12%;"><input type="text" class="form-control nomor-part" name="items[' + itemCounter + '][nomor_part]" readonly value="' + (item.sparepart ? item.sparepart.nomor_part : '') + '"></td>' +
            '<td style="width: 15%;"><input type="text" class="form-control nama-part" name="items[' + itemCounter + '][nama_part]" readonly value="' + (item.sparepart ? item.sparepart.nama_part : '') + '"></td>' +
            '<td style="width: 8%;"><select class="form-select satuan-select" name="items[' + itemCounter + '][satuan_id]" required>' + getSatuanOptions(item.satuan_id) + '</select></td>' +
            '<td style="width: 8%;"><input type="number" class="form-control stock-available" value="0" min="0" readonly></td>' +
            '<td style="width: 8%;"><input type="number" class="form-control qty-input" name="items[' + itemCounter + '][qty]" value="' + item.qty + '" min="1" required></td>' +
            '<td style="width: 12%;"><input type="text" class="form-control" name="items[' + itemCounter + '][keterangan]" value="' + (item.keterangan || '') + '"></td>' +
            '<td style="width: 8%;" class="text-center"><button type="button" class="btn btn-danger btn-sm remove-item" data-item-id="' + itemCounter + '"><i data-feather="trash"></i></button></td>';

        // Add row to table
        newRow.innerHTML = rowContent;
        tableBody.appendChild(newRow);

        // Initialize Select2 for sparepart dropdown
        var select = newRow.querySelector('.sparepart-select');
        initializeSelect2(select);

        // Auto-focus search box when this Select2 dropdown opens
        $(select).on('select2:open', function() {
            setTimeout(function() {
                $('.select2-search__field').focus();
            }, 50);
        });

        // Set selected sparepart if exists
        if (item.sparepart_id) {
            $(select).val(item.sparepart_id).trigger('change');
            
            // Update stock for existing item
            var sparepart = spareparts.find(function(s) { return s.id == item.sparepart_id; });
            console.log('Found sparepart for item:', item.sparepart_id, sparepart);
            if (sparepart) {
                var stock = 0;
                if (sparepart.inventory && sparepart.inventory.length > 0) {
                    stock = sparepart.inventory[0].quantity || 0;
                }
                console.log('Setting stock to:', stock);
                newRow.querySelector('.stock-available').value = stock;
                
                // Set max qty
                var qtyInput = newRow.querySelector('.qty-input');
                qtyInput.setAttribute('max', stock);
            }
        }

        // Initialize Feather icons
        feather.replace();
    }

    // Initialize Select2
    function initializeSelect2(selectElement) {
        $(selectElement).select2({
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

        // Handle sparepart selection change
        $(selectElement).on('select2:select', function(e) {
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
        $(selectElement).on('select2:clear', function(e) {
            var row = $(this).closest('tr');
            row.find('.nomor-part').val('');
            row.find('.nama-part').val('');
            row.find('.satuan-select').val('').trigger('change');
            row.find('.stock-available').val(0);
            row.find('.qty-input').val(1).attr('max', 0);
        });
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
                            text: response.message || 'Transaksi barang keluar berhasil diperbarui.',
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