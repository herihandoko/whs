@extends('layouts.admin')

@section('title', 'Buat Inquiry')

@section('content')
@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
/* Select2 Custom Styling */
.select2-container--bootstrap-5 .select2-selection {
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
}

.select2-container--bootstrap-5 .select2-selection--single {
    height: 38px;
    padding: 0.375rem 0.75rem;
}

.select2-container--bootstrap-5 .select2-selection__rendered {
    line-height: 1.5;
    padding-left: 0;
}

.select2-container--bootstrap-5 .select2-selection__arrow {
    height: 36px;
    right: 8px;
}

.select2-container--bootstrap-5 .select2-dropdown {
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
}

/* Compact styling for items tables */
#selected-items-table,
#order-list-items-table {
    font-size: 0.875rem;
}

#selected-items-table th,
#selected-items-table td,
#order-list-items-table th,
#order-list-items-table td {
    vertical-align: middle;
    padding: 0.5rem;
}

#selected-items-table .form-control,
#selected-items-table .form-select,
#order-list-items-table .form-control,
#order-list-items-table .form-select {
    font-size: 0.875rem;
    padding: 0.375rem 0.5rem;
}

#selected-items-table .btn-sm,
#order-list-items-table .btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

/* Compact table styling */
#selected-items-table,
#order-list-items-table {
    width: 100%;
    table-layout: fixed;
    font-size: 0.8rem;
}

#selected-items-table th,
#selected-items-table td,
#order-list-items-table th,
#order-list-items-table td {
    padding: 6px 8px;
    vertical-align: middle;
    border: 1px solid #dee2e6;
}

#selected-items-table .form-control,
#selected-items-table .form-select,
#order-list-items-table .form-control,
#order-list-items-table .form-select {
    font-size: 0.8rem;
    padding: 0.25rem 0.5rem;
    height: auto;
    min-height: 32px;
}

#selected-items-table .btn-sm,
#order-list-items-table .btn-sm {
    padding: 0.2rem 0.4rem;
    font-size: 0.75rem;
    line-height: 1.2;
}

#selected-items-table .table-light,
#order-list-items-table .table-light {
    background-color: #f8f9fa;
}

/* Select2 Custom Styling for compact table */
#selected-items-table .select2-container--bootstrap-5 .select2-selection,
#order-list-items-table .select2-container--bootstrap-5 .select2-selection {
    min-height: 32px;
    border: 1px solid #dce7f1;
}

#selected-items-table .select2-container--bootstrap-5 .select2-selection--single,
#order-list-items-table .select2-container--bootstrap-5 .select2-selection--single {
    padding: 0.25rem 0.5rem;
}

#selected-items-table .select2-container--bootstrap-5 .select2-selection__rendered,
#order-list-items-table .select2-container--bootstrap-5 .select2-selection__rendered {
    padding-left: 0;
    line-height: 1.4;
    font-size: 0.8rem;
}

#selected-items-table .select2-container--bootstrap-5 .select2-selection__arrow,
#order-list-items-table .select2-container--bootstrap-5 .select2-selection__arrow {
    height: 30px;
}

/* Compact dropdown */
#selected-items-table .select2-dropdown,
#order-list-items-table .select2-dropdown {
    font-size: 0.8rem;
}

#selected-items-table .select2-results__option,
#order-list-items-table .select2-results__option {
    padding: 0.25rem 0.5rem;
}
</style>
@endpush
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Buat Inquiry Baru</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('inquiry.index') }}" class="dt-button btn btn-warning">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('inquiry.store') }}" method="POST" id="form-inquiry">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row mt-1">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tanggal_inquiry" class="form-label">Tanggal Inquiry</label>
                                <input type="date" name="tanggal_inquiry" id="tanggal_inquiry" class="form-control" value="{{ old('tanggal_inquiry', date('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="category" class="form-label">Kategori</label>
                                <select name="category" id="category" class="form-control" required>
                                    <option value="urgent" {{ old('category') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                    <option value="normal" {{ old('category') == 'normal' ? 'selected' : '' }}>Normal</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <input type="text" name="keterangan" id="keterangan" class="form-control" value="{{ old('keterangan') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row mt-1">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="unit_code" class="form-label">Unit Code</label>
                                <select class="form-control" id="unit_code" name="unit_code">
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
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="unit_name" class="form-label">Unit Name</label>
                                <input type="text" class="form-control" id="unit_name" name="unit_name" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="serial_number" class="form-label">Serial Number</label>
                                <input type="text" class="form-control" id="serial_number" name="serial_number" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Supplier Selection Section -->
                    <div class="row mt-1">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="supplier_search" class="form-label">Pilih Supplier</label>
                                <div class="input-group">
                                    <input type="text" id="supplier_search" class="form-control" placeholder="Ketik nama supplier untuk mencari..." autocomplete="off">
                                    <button type="button" class="btn btn-outline-secondary" id="add_supplier_btn">
                                        <i data-feather="plus"></i> Tambah
                                    </button>
                                </div>
                                <div id="selected_suppliers_container" class="mt-2">
                                    <!-- Selected suppliers will be displayed here -->
                                </div>
                                <input type="hidden" name="supplier_ids" id="supplier_ids_input" value="">
                            </div>
                        </div>
                    </div>

                    <!-- Order List Selection Section -->
                    <div class="row mt-1">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">
                                    <i data-feather="check-square" class="me-1"></i>
                                    Pilih Order List
                                </label>
                                
                                <!-- Search and Filter Controls -->
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <input type="text" id="order-list-search" class="form-control" placeholder="Cari Order List (nomor OL, unit, kategori)..." autocomplete="off">
                                    </div>
                                    <div class="col-md-3">
                                        <select id="order-list-category-filter" class="form-control">
                                            <option value="">Semua Kategori</option>
                                            <option value="normal">Normal</option>
                                            <option value="urgent">Urgent</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="button" id="clear-search" class="btn btn-outline-secondary">
                                            <i data-feather="x"></i> Clear
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Order List Checkboxes Container -->
                                <div class="order-list-checkboxes border rounded p-3" id="order-list-checkboxes" style="max-height: 300px; overflow-y: auto;">
                                    <div class="text-muted text-center py-3">
                                        <i data-feather="info" class="me-1"></i>
                                        Loading Order List yang tersedia...
                                    </div>
                                </div>
                                
                                <!-- Hidden inputs for form submission -->
                                <div id="order-list-hidden-inputs">
                                    <!-- Will be populated dynamically -->
                                </div>
                                <small class="form-text text-muted">Pilih Order List untuk memuat item yang akan di-inquiry.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Order List Items Section -->
                    <div class="row mt-1">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Item dari Order List Terpilih</label>
                                <div id="order-list-items-container">
                                    <div class="alert alert-info">
                                        <i data-feather="info"></i>
                                        Pilih Order List terlebih dahulu untuk melihat item yang tersedia.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Manual Item Input Section -->
                    <div class="row mt-1">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">
                                    <i data-feather="plus-circle" class="me-1"></i>
                                    Tambah Item Manual
                                </label>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="sparepart_search" class="form-label">Cari Sparepart</label>
                                                    <input type="text" id="sparepart_search" class="form-control" placeholder="Ketik nomor atau nama sparepart..." autocomplete="off">
                                                    <div id="sparepart_search_results" class="mt-2" style="display: none;">
                                                        <!-- Search results will appear here -->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="manual_qty" class="form-label">Qty</label>
                                                    <input type="text" id="manual_qty" class="form-control qty-input" value="1">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="manual_satuan" class="form-label">Satuan</label>
                                                    <select id="manual_satuan" class="form-control">
                                                        <option value="">Pilih Satuan</option>
                                                        @foreach($satuan as $s)
                                                            <option value="{{ $s->id }}">{{ $s->kode_satuan }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="manual_keterangan" class="form-label">Keterangan</label>
                                                    <input type="text" id="manual_keterangan" class="form-control" placeholder="Keterangan (opsional)">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <button type="button" class="btn btn-primary" id="add_manual_item_btn">
                                                    <i data-feather="plus"></i> Tambah Item
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-1">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Item Inquiry Terpilih:</label>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered" id="selected-items-table">
                                        <thead>
                                            <tr>
                                                <th width="12%">Nomor OL</th>
                                                <th width="10%">Unit</th>
                                                <th width="8%">Kategori</th>
                                                <th width="25%">Sparepart</th>
                                                <th width="8%">Qty</th>
                                                <th width="8%">Satuan</th>
                                                <th width="15%">Location</th>
                                                <th width="14%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Item terpilih akan muncul di sini via JS -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <input type="hidden" name="order_list_ids" id="order_list_ids_input" value="">
                        </div>
                    </div>

                    <div class="row mt-1">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Inquiry
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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

    const satuanList = @json($satuan);
    const suppliers = @json($suppliers);
    const userLokasi = @json($user->lokasi);
    let selectedItems = [];
    let selectedSuppliers = [];
    let selectedOrderLists = [];
    let availableOrderListItems = []; // Store available items from selected Order Lists
    let manualItemCounter = 0; // Counter for manual items

    // Initialize page
    $(document).ready(function() {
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
            }
        });

        // Handle unit selection clear
        $('#unit_code').on('select2:clear', function(e) {
            document.getElementById('unit_name').value = '';
            document.getElementById('serial_number').value = '';
        });

        // Load available Order Lists
        loadAvailableOrderLists();

        // Search and Filter Event Listeners
        const searchInput = document.getElementById('order-list-search');
        const categoryFilter = document.getElementById('order-list-category-filter');
        
        // Search input event (with debounce)
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchOrderLists();
            }, 300);
        });
        
        // Category filter change
        categoryFilter.addEventListener('change', function() {
            searchOrderLists();
        });

        // Clear search and filters button
        $('#clear-search').click(function() {
            clearSearchAndFilters();
        });

        // Handle checkbox changes for Order Lists
        $(document).on('change', '.order-list-checkbox', function() {
            const olId = parseInt($(this).val());
            const isChecked = $(this).is(':checked');
            handleOrderListSelection(olId, isChecked);
        });

        // Supplier autocomplete functionality
        $('#supplier_search').autocomplete({
            source: function(request, response) {
                const term = request.term.toLowerCase();
                if (term.length < 2) {
                    response([]);
                    return;
                }

                const matches = suppliers.filter(supplier =>
                    supplier.nama_supplier.toLowerCase().includes(term)
                ).map(supplier => ({
                    label: supplier.nama_supplier,
                    value: supplier.nama_supplier,
                    supplier: supplier
                }));

                response(matches.slice(0, 10));
            },
            minLength: 2,
            delay: 300,
            autoFocus: true,
            classes: {
                "ui-autocomplete": "autocomplete-dropdown"
            },
            select: function(event, ui) {
                addSupplier(ui.item.supplier);
                $(this).val('');
                return false;
            }
        });

        // Add supplier button
        $('#add_supplier_btn').click(function() {
            const searchTerm = $('#supplier_search').val().trim();
            if (searchTerm.length < 2) {
                alert('Ketik minimal 2 karakter untuk mencari supplier');
                return;
            }

            const matchingSupplier = suppliers.find(s =>
                s.nama_supplier.toLowerCase().includes(searchTerm.toLowerCase())
            );

            if (matchingSupplier) {
                addSupplier(matchingSupplier);
                $('#supplier_search').val('');
            } else {
                alert('Supplier tidak ditemukan. Silakan cari dengan nama yang lebih spesifik.');
            }
        });

        // Handle checkbox changes in items table
        $(document).on('change', '#order-list-items-table .select-item-checkbox', function() {
            const itemId = $(this).data('item-id');
            const isChecked = $(this).is(':checked');

            if (isChecked) {
                // Add to selected items
                const item = availableOrderListItems.find(i => i.order_list_detail_id === itemId);
                if (item && !selectedItems.find(si => si.order_list_detail_id === itemId)) {
                    selectedItems.push(item);
                }
            } else {
                // Remove from selected items
                selectedItems = selectedItems.filter(si => si.order_list_detail_id !== itemId);
            }

            renderSelectedItems();
            updateOrderListIdsInput();
        });

        // Sparepart search functionality
        $('#sparepart_search').on('input', function() {
            const searchTerm = $(this).val().trim();
            if (searchTerm.length >= 2) {
                searchSpareparts(searchTerm);
            } else {
                $('#sparepart_search_results').hide();
            }
        });

        // Add manual item button
        $('#add_manual_item_btn').click(function() {
            addManualItem();
        });

        // Format number on manual qty input
        $('#manual_qty').on('input', function() {
            const value = $(this).val();
            const formatted = formatNumber(value);
            if (formatted !== value) {
                $(this).val(formatted);
            }
        });

        // Unformat number on focus for editing
        $('#manual_qty').on('focus', function() {
            const value = $(this).val();
            const unformatted = unformatNumber(value);
            $(this).val(unformatted);
        });

        // Format number on blur
        $('#manual_qty').on('blur', function() {
            const value = $(this).val();
            const formatted = formatNumber(value);
            $(this).val(formatted);
        });

        // Form submission handler to convert formatted numbers back to raw numbers
        $('#form-inquiry').on('submit', function(e) {
            // Convert manual qty from formatted to raw number
            const manualQty = $('#manual_qty').val();
            if (manualQty) {
                $('#manual_qty').val(unformatNumber(manualQty));
            }
        });

        // Clear search and filters button
        $('#clear-search').click(function() {
            clearSearchAndFilters();
        });

        // Initialize selected items table with empty state
        renderSelectedItems();
    });

    function loadAvailableOrderLists() {
        $.ajax({
            url: '{{ route("inquiry.available-order-lists") }}',
            method: 'GET',
            success: function(response) {
                renderOrderListSelect(response);
            },
            error: function(xhr, status, error) {
                console.error('Error loading Order Lists:', error);
                $('#order-list-checkboxes').html(`
                    <div class="text-muted text-center py-3">
                        <i data-feather="alert-circle" class="me-1"></i>
                        Tidak ada Order List yang tersedia: ${error}
                    </div>
                `);
            }
        });
    }

    function renderOrderListSelect(orderLists) {
        const container = $('#order-list-checkboxes');
        container.empty();

        if (orderLists.length === 0) {
            container.html(`
                <div class="text-muted text-center py-3">
                    <i data-feather="info" class="me-1"></i>
                    Tidak ada Order List yang tersedia.
                </div>
            `);
            return;
        }

        orderLists.forEach(function(ol) {
            const categoryClass = ol.category === 'urgent' ? 'bg-danger' : 'bg-info';
            const categoryText = ol.category === 'urgent' ? 'Urgent' : 'Normal';

            const checkboxDiv = document.createElement('div');
            checkboxDiv.className = 'form-check mb-2 order-list-item';
            checkboxDiv.setAttribute('data-nomor', ol.nomor_ol);
            checkboxDiv.setAttribute('data-unit', ol.unit_name);
            checkboxDiv.setAttribute('data-category', ol.category);
            
            checkboxDiv.innerHTML = `
                <input type="checkbox" class="form-check-input order-list-checkbox" 
                       id="order-list-${ol.id}" value="${ol.id}">
                <label class="form-check-label" for="order-list-${ol.id}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong>${ol.nomor_ol}</strong> - ${ol.unit_name}
                            <br>
                            <small class="text-muted">
                                <span class="badge ${categoryClass}">${categoryText}</span>
                                • ${ol.tanggal_ol} • ${ol.total_items} items
                            </small>
                        </div>
                    </div>
                </label>
            `;
            container.append(checkboxDiv);
        });

        // Initialize feather icons
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    }

    // Search and filter Order Lists
    function searchOrderLists() {
        const searchTerm = document.getElementById('order-list-search').value.toLowerCase();
        const categoryFilter = document.getElementById('order-list-category-filter').value;
        const orderListItems = document.querySelectorAll('.order-list-checkbox');
        
        orderListItems.forEach(item => {
            const label = item.nextElementSibling;
            const nomor = label.textContent.toLowerCase();
            const category = label.querySelector('.badge').textContent.toLowerCase();
            
            let matchesSearch = true;
            let matchesCategory = true;
            
            // Check search term
            if (searchTerm) {
                matchesSearch = nomor.includes(searchTerm);
            }
            
            // Check category filter
            if (categoryFilter) {
                matchesCategory = category === categoryFilter;
            }
            
            // Show/hide item
            const container = item.closest('.form-check');
            if (matchesSearch && matchesCategory) {
                container.style.display = 'block';
            } else {
                container.style.display = 'none';
            }
        });
        
        // Show message if no results
        const visibleItems = document.querySelectorAll('.order-list-checkbox:not([style*="display: none"])');
        const noResultsDiv = document.getElementById('no-search-results');
        
        if (visibleItems.length === 0 && (searchTerm || categoryFilter)) {
            if (!noResultsDiv) {
                const div = document.createElement('div');
                div.id = 'no-search-results';
                div.className = 'text-muted text-center py-3';
                div.innerHTML = '<i data-feather="search" class="me-1"></i> Tidak ada Order List yang sesuai dengan pencarian';
                document.getElementById('order-list-checkboxes').appendChild(div);
            }
        } else if (noResultsDiv) {
            noResultsDiv.remove();
        }
    }

    // Clear search and filters
    function clearSearchAndFilters() {
        document.getElementById('order-list-search').value = '';
        document.getElementById('order-list-category-filter').value = '';
        
        // Show all items
        const orderListItems = document.querySelectorAll('.order-list-checkbox');
        orderListItems.forEach(item => {
            item.closest('.form-check').style.display = 'block';
        });
        
        // Remove no results message
        const noResultsDiv = document.getElementById('no-search-results');
        if (noResultsDiv) {
            noResultsDiv.remove();
        }
    }

    function handleOrderListSelection(olId, isChecked) {
        if (isChecked) {
            selectedOrderLists.push(olId);
            addOrderListHiddenInput(olId);
        } else {
            selectedOrderLists = selectedOrderLists.filter(id => id !== olId);
            removeOrderListHiddenInput(olId);
        }

        // Load items from selected Order Lists
        if (selectedOrderLists.length > 0) {
            loadOrderListItems();
        } else {
            // Clear items when no Order List selected
            availableOrderListItems = [];
            selectedItems = [];
            renderOrderListItems([]);
            renderSelectedItems();
            updateOrderListIdsInput();
        }
    }

        function loadOrderListItems() {
        const orderListIds = selectedOrderLists.join(',');

        $.ajax({
            url: '{{ route("inquiry.order-list-items") }}',
            method: 'POST',
            data: {
                order_list_ids: orderListIds,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                availableOrderListItems = response;
                renderOrderListItems(response);
            },
            error: function(xhr, status, error) {
                console.error('Error loading Order List items:', error);
                $('#order-list-items-container').html(`
                    <div class="alert alert-danger">
                        <i data-feather="alert-circle"></i>
                        Terjadi kesalahan saat memuat item Order List: ${error}
                    </div>
                `);
            }
        });
    }

    function renderOrderListItems(items) {
        if (items.length === 0) {
            $('#order-list-items-container').html(`
                <div class="alert alert-warning">
                    <i data-feather="alert-triangle"></i>
                    Tidak ada item yang tersedia dari Order List yang dipilih.
                </div>
            `);
            return;
        }

        let tableHtml = `
            <div class="table-responsive">
                <table class="table table-bordered" id="order-list-items-table">
                    <thead>
                        <tr>
                            <th width="12%">Nomor OL</th>
                            <th width="10%">Unit</th>
                            <th width="8%">Kategori</th>
                            <th width="25%">Sparepart</th>
                            <th width="8%">Qty</th>
                            <th width="8%">Satuan</th>
                            <th width="15%">Location</th>
                            <th width="14%">Pilih</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        items.forEach((item, index) => {
            const categoryClass = item.category === 'urgent' ? 'bg-danger' : 'bg-info';
            const categoryText = item.category === 'urgent' ? 'Urgent' : 'Normal';
            const isSelected = selectedItems.find(si => si.order_list_detail_id === item.order_list_detail_id);
            
            // Get kode satuan from satuanList
            const satuan = satuanList.find(s => s.id == item.satuan_id);
            const satuanKode = satuan ? satuan.kode_satuan : item.satuan_nama;

            tableHtml += `
                <tr>
                    <td>${item.nomor_ol}</td>
                    <td>${item.unit_name}</td>
                    <td><span class="badge ${categoryClass}">${categoryText}</span></td>
                    <td>${item.nama_part}</td>
                    <td class="text-center">${formatNumber(item.qty)}</td>
                    <td class="text-center">${satuanKode}</td>
                    <td>${item.lokasi_nama}</td>
                    <td class="text-center">
                        <input type="checkbox" class="select-item-checkbox"
                               data-item-id="${item.order_list_detail_id}"
                               ${isSelected ? 'checked' : ''}>
                    </td>
                </tr>
            `;
        });

        tableHtml += `
                    </tbody>
                </table>
            </div>
        `;

        $('#order-list-items-container').html(tableHtml);
    }

    function renderSelectedItems() {
        const tbody = $('#selected-items-table tbody');
        tbody.empty();

        if (selectedItems.length === 0) {
            tbody.append(`
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <div class="text-muted">
                            <i data-feather="shopping-cart" class="me-2" style="width: 24px; height: 24px;"></i>
                            <div class="mt-2">
                                <strong>Belum ada item yang dipilih</strong>
                            </div>
                            <div class="small mt-1">
                                Pilih Order List di atas untuk memuat item yang tersedia,<br>
                                atau tambah item manual menggunakan form di bawah ini.
                            </div>
                        </div>
                    </td>
                </tr>
            `);
            
            // Initialize feather icons for the empty state
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
            return;
        }

        selectedItems.forEach((item, index) => {
            const categoryClass = item.category === 'urgent' ? 'bg-danger' : 
                                 item.category === 'normal' ? 'bg-info' : 'bg-secondary';
            const categoryText = item.category === 'urgent' ? 'Urgent' : 
                                item.category === 'normal' ? 'Normal' : 'Manual';
            
            // Get kode satuan from satuanList or use satuan_kode for manual items
            let satuanKode;
            if (item.is_manual && item.satuan_kode) {
                satuanKode = item.satuan_kode;
            } else {
                const satuan = satuanList.find(s => s.id == item.satuan_id);
                satuanKode = satuan ? satuan.kode_satuan : item.satuan_nama;
            }

            tbody.append(`
                <tr>
                    <td>${item.nomor_ol}</td>
                    <td>${item.unit_name}</td>
                    <td><span class="badge ${categoryClass}">${categoryText}</span></td>
                    <td>${item.nama_part}</td>
                    <td class="text-center">${formatNumber(item.qty)}</td>
                    <td class="text-center">${satuanKode}</td>
                    <td>${item.lokasi_nama}</td>
                    <td class="text-center">
                        <input type="hidden" name="details[${index}][order_list_id]" value="${item.order_list_id || ''}">
                        <input type="hidden" name="details[${index}][order_list_detail_id]" value="${item.order_list_detail_id || ''}">
                        <input type="hidden" name="details[${index}][sparepart_id]" value="${item.sparepart_id}">
                        <input type="hidden" name="details[${index}][qty]" value="${item.qty}">
                        <input type="hidden" name="details[${index}][satuan_id]" value="${item.satuan_id}">
                        <input type="hidden" name="details[${index}][keterangan]" value="${item.keterangan || ''}">
                        <button type="button" class="btn btn-sm btn-danger remove-item-btn" data-item-id="${item.id || item.order_list_detail_id}">Hapus</button>
                    </td>
                </tr>
            `);
        });

        // Add remove event listeners
        $('.remove-item-btn').click(function() {
            const itemId = $(this).data('item-id');
            selectedItems = selectedItems.filter(item => (item.id || item.order_list_detail_id) !== itemId);
            renderSelectedItems();
            updateOrderListIdsInput();

            // Update checkbox in main table if it's an OL item
            if (itemId && !itemId.toString().startsWith('manual_')) {
                $(`#order-list-items-table .select-item-checkbox[data-item-id="${itemId}"]`).prop('checked', false);
            }
        });
    }

    function addSupplier(supplier) {
        // Check if supplier already selected
        if (selectedSuppliers.find(s => s.id === supplier.id)) {
            alert('Supplier ini sudah dipilih!');
            return;
        }

        selectedSuppliers.push(supplier);
        renderSelectedSuppliers();
        updateSupplierIdsInput();
    }

    function removeSupplier(supplierId) {
        selectedSuppliers = selectedSuppliers.filter(s => s.id !== supplierId);
        renderSelectedSuppliers();
        updateSupplierIdsInput();
    }

    function renderSelectedSuppliers() {
        const container = $('#selected_suppliers_container');
        container.empty();

        if (selectedSuppliers.length === 0) {
            container.html('<small class="text-muted">Belum ada supplier yang dipilih</small>');
            return;
        }

        selectedSuppliers.forEach(supplier => {
            container.append(`
                <div class="badge bg-primary me-2 mb-2 p-2" style="font-size: 0.9em;">
                    ${supplier.nama_supplier}
                    <button type="button" class="btn btn-sm btn-outline-light ms-2"
                            onclick="removeSupplier(${supplier.id})" style="padding: 0 4px; font-size: 0.8em;">
                        <i data-feather="x" style="width: 12px; height: 12px;"></i>
                    </button>
                </div>
            `);
        });

        // Reinitialize Feather icons
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    }

    function updateSupplierIdsInput() {
        const supplierIds = selectedSuppliers.map(s => s.id).join(',');
        $('#supplier_ids_input').val(supplierIds);
    }

    function addOrderListHiddenInput(olId) {
        const container = $('#order-list-hidden-inputs');
        const existingInput = container.find(`input[value="${olId}"]`);
        if (existingInput.length === 0) {
            container.append(`<input type="hidden" name="order_list_ids[]" value="${olId}">`);
        }
    }

    function removeOrderListHiddenInput(olId) {
        const container = $('#order-list-hidden-inputs');
        container.find(`input[value="${olId}"]`).remove();
    }

    function updateOrderListIdsInput() {
        const olIds = [...new Set(selectedItems.map(item => item.order_list_id))].join(',');
        $('#order_list_ids_input').val(olIds);
    }

    function searchSpareparts(searchTerm) {
        $.ajax({
            url: '{{ route("inquiry.available-spareparts") }}',
            method: 'GET',
            data: { search: searchTerm },
            success: function(response) {
                renderSparepartSearchResults(response);
            },
            error: function(xhr, status, error) {
                console.error('Error searching spareparts:', error);
            }
        });
    }

    function renderSparepartSearchResults(spareparts) {
        const container = $('#sparepart_search_results');
        container.empty();

        if (spareparts.length === 0) {
            container.html('<div class="alert alert-warning">Tidak ada sparepart yang ditemukan</div>');
        } else {
            const list = $('<div class="list-group"></div>');
            spareparts.forEach(function(sparepart) {
                const item = $(`
                    <div class="list-group-item list-group-item-action sparepart-item" 
                         data-sparepart='${JSON.stringify(sparepart)}'>
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>${sparepart.nomor_part}</strong><br>
                                <small>${sparepart.nama_part}</small>
                            </div>
                            <div class="text-end">
                                <small>${sparepart.jenis_barang}</small><br>
                                <small>${sparepart.satuan_nama}</small>
                            </div>
                        </div>
                    </div>
                `);
                list.append(item);
            });
            container.html(list);
        }
        container.show();
    }

    function addManualItem() {
        const sparepartData = $('#sparepart_search').data('selected-sparepart');
        const qty = unformatNumber($('#manual_qty').val());
        const satuanId = $('#manual_satuan').val();
        const keterangan = $('#manual_keterangan').val();

        if (!sparepartData) {
            alert('Pilih sparepart terlebih dahulu!');
            return;
        }

        if (!qty || qty < 1) {
            alert('Masukkan quantity yang valid!');
            return;
        }

        if (!satuanId) {
            alert('Pilih satuan!');
            return;
        }

        // Get satuan info from satuanList
        const satuan = satuanList.find(s => s.id == satuanId);
        const satuanNama = satuan ? satuan.nama_satuan : 'N/A';
        const satuanKode = satuan ? satuan.kode_satuan : 'N/A';

        // Create manual item object
        const manualItem = {
            id: 'manual_' + (++manualItemCounter),
            order_list_id: null,
            order_list_detail_id: null,
            sparepart_id: sparepartData.id,
            nomor_part: sparepartData.nomor_part,
            nama_part: sparepartData.nama_part,
            qty: parseInt(qty),
            satuan_id: parseInt(satuanId),
            satuan_nama: satuanNama,
            satuan_kode: satuanKode,
            keterangan: keterangan,
            nomor_ol: 'Manual',
            unit_name: 'Manual',
            category: 'manual',
            lokasi_nama: userLokasi ? userLokasi.lokasi_nama : 'N/A',
            is_manual: true
        };

        // Add to selected items
        selectedItems.push(manualItem);
        renderSelectedItems();
        updateOrderListIdsInput();

        // Clear form
        $('#sparepart_search').val('').removeData('selected-sparepart');
        $('#manual_qty').val('1');
        $('#manual_satuan').val('');
        $('#manual_keterangan').val('');
        $('#sparepart_search_results').hide();
    }

    // Handle sparepart selection from search results
    $(document).on('click', '.sparepart-item', function() {
        const sparepartData = $(this).data('sparepart');
        $('#sparepart_search').val(sparepartData.nomor_part + ' - ' + sparepartData.nama_part);
        $('#sparepart_search').data('selected-sparepart', sparepartData);
        $('#manual_satuan').val(sparepartData.satuan_id);
        $('#sparepart_search_results').hide();
    });



    // Form validation
    $('#form-inquiry').submit(function(e) {
        if (selectedSuppliers.length === 0) {
            e.preventDefault();
            alert('Pilih minimal satu supplier!');
            return false;
        }

        if (selectedItems.length === 0) {
            e.preventDefault();
            alert('Pilih minimal satu item (dari Order List atau tambah manual)!');
            return false;
        }

        return true;
    });
</script>

<style>
.autocomplete-dropdown {
    max-height: 200px;
    overflow-y: auto;
    overflow-x: hidden;
    border: 1px solid #ddd;
    border-radius: 4px;
    background: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    z-index: 9999;
}

.autocomplete-dropdown .ui-menu-item {
    padding: 8px 12px;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
}

.autocomplete-dropdown .ui-menu-item:hover,
.autocomplete-dropdown .ui-menu-item.ui-state-focus {
    background-color: #f8f9fa;
    color: #495057;
}

.autocomplete-dropdown .ui-menu-item:last-child {
    border-bottom: none;
}

/* Order List checkboxes styling */
.order-list-checkboxes {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6 !important;
}

.order-list-checkboxes .form-check {
    border-bottom: 1px solid #e9ecef;
    padding: 10px 0;
    margin-bottom: 0 !important;
}

.order-list-checkboxes .form-check:last-child {
    border-bottom: none;
}

.order-list-checkboxes .form-check-input {
    margin-top: 0.2rem;
}

.order-list-checkboxes .form-check-label {
    cursor: pointer;
    font-size: 0.9rem;
    line-height: 1.4;
    width: 100%;
}

.order-list-checkboxes .form-check-input:checked + .form-check-label {
    color: #007bff;
    font-weight: 500;
}

/* Sparepart search results styling */
#sparepart_search_results {
    position: absolute;
    z-index: 1000;
    width: 100%;
    max-height: 300px;
    overflow-y: auto;
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.sparepart-item {
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
    padding: 10px;
}

.sparepart-item:hover {
    background-color: #f8f9fa;
}

.sparepart-item:last-child {
    border-bottom: none;
}

/* Manual input section styling */
.card {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
}

.card-body {
    padding: 1rem;
}
</style>
@endpush
