@extends('layouts.admin')

@section('title', 'Edit Inquiry')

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
</style>
@endpush
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Edit Inquiry</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('inquiry.index') }}" class="dt-button btn btn-warning">
                            <span>
                                <i data-feather="arrow-left"></i> Kembali
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('inquiry.update', $inquiry->id) }}" method="POST" id="form-inquiry">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="tanggal_inquiry" class="form-label">Tanggal Inquiry</label>
                                <input type="date" name="tanggal_inquiry" id="tanggal_inquiry" class="form-control" value="{{ old('tanggal_inquiry', $inquiry->tanggal_inquiry) }}" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="category" class="form-label">Kategori</label>
                                <select name="category" id="category" class="form-control" required>
                                    <option value="urgent" {{ old('category', $inquiry->category) == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                    <option value="normal" {{ old('category', $inquiry->category) == 'normal' ? 'selected' : '' }}>Normal</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <input type="text" name="keterangan" id="keterangan" class="form-control" value="{{ old('keterangan', $inquiry->keterangan) }}">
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
                                            {{ old('unit_code', $inquiry->unit_code) == $unit->kode_unit ? 'selected' : '' }}>
                                        {{ $unit->kode_unit }} - {{ $unit->nama_unit }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="unit_name" class="form-label">Unit Name</label>
                                <input type="text" class="form-control" id="unit_name" name="unit_name" value="{{ old('unit_name', $inquiry->unit_name) }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="serial_number" class="form-label">Serial Number</label>
                                <input type="text" class="form-control" id="serial_number" name="serial_number" value="{{ old('serial_number', $inquiry->serial_number) }}" readonly>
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
                                <div class="order-list-checkboxes border rounded p-3" id="order-list-checkboxes" style="max-height: 300px; overflow-y: auto;">
                                    <!-- Will be populated via AJAX -->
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
                                                    <input type="number" id="manual_qty" class="form-control" min="1" value="1">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="manual_satuan" class="form-label">Satuan</label>
                                                    <select id="manual_satuan" class="form-control">
                                                        <option value="">Pilih Satuan</option>
                                                        @foreach($satuan as $s)
                                                            <option value="{{ $s->id }}">{{ $s->nama_satuan }}</option>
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
                                                <th>Nomor OL</th>
                                                <th>Unit</th>
                                                <th>Kategori</th>
                                                <th>Sparepart</th>
                                                <th>Qty</th>
                                                <th>Satuan</th>
                                                <th>Location</th>
                                                <th>Pilih</th>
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
                            <button type="submit" class="btn btn-success">Update Inquiry</button>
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
    const satuanList = @json($satuan);
    const suppliers = @json($suppliers);
    const inquiry = @json($inquiry);
    const userLokasi = @json($user->lokasi);
    const serializedDetails = @json($details);
    let selectedItems = [];
    let selectedSuppliers = [];
    let selectedOrderLists = [];
    let availableOrderListItems = []; // Store available items from selected Order Lists
    let manualItemCounter = 0; // Counter for manual items

    // Debug: Log data to console
    console.log('User Lokasi:', userLokasi);
    console.log('Serialized Details:', serializedDetails);

    // Initialize with existing data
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

        // Load existing suppliers
        inquiry.suppliers.forEach(supplier => {
            selectedSuppliers.push(supplier);
        });
        renderSelectedSuppliers();
        updateSupplierIdsInput();

        // Load existing items
        serializedDetails.forEach(detail => {
            selectedItems.push(detail);
        });

        // Get unique Order List IDs from existing items
        const existingOrderListIds = [...new Set(serializedDetails.map(detail => detail.order_list_id).filter(id => id))];
        selectedOrderLists = existingOrderListIds;

        // Render selected items immediately
        renderSelectedItems();
        updateOrderListIdsInput();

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
    });

        function loadAvailableOrderLists() {
        $.ajax({
            url: '{{ route("inquiry.available-order-lists") }}',
            method: 'GET',
            success: function(response) {
                renderOrderListCheckboxes(response);

                // Mark existing Order Lists as selected
                selectedOrderLists.forEach(olId => {
                    $(`#order-list-${olId}`).prop('checked', true);
                    addOrderListHiddenInput(olId);
                });

                // Load items from selected Order Lists
                if (selectedOrderLists.length > 0) {
                    loadOrderListItems();
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading Order Lists:', error);
                $('#order-list-checkboxes').html(`
                    <div class="alert alert-danger">
                        <i data-feather="alert-circle"></i>
                        Terjadi kesalahan saat memuat Order List: ${error}
                    </div>
                `);
            }
        });
    }

    function renderOrderListCheckboxes(orderLists) {
        const container = $('#order-list-checkboxes');
        container.empty();

        if (orderLists.length === 0) {
            container.html(`
                <div class="text-muted text-center py-3">
                    <i data-feather="info" class="me-1"></i>
                    Tidak ada Order List yang tersedia untuk inquiry
                </div>
            `);
        } else {
            orderLists.forEach(function(ol) {
                const categoryClass = ol.category === 'urgent' ? 'bg-danger' : 'bg-info';
                const categoryText = ol.category === 'urgent' ? 'Urgent' : 'Normal';
                const isSelected = selectedOrderLists.includes(ol.id);

                const checkboxDiv = document.createElement('div');
                checkboxDiv.className = 'form-check mb-2';
                checkboxDiv.innerHTML = `
                    <input type="checkbox" class="form-check-input order-list-checkbox" id="order-list-${ol.id}" value="${ol.id}" onchange="handleOrderListSelection(${ol.id}, this.checked)" ${isSelected ? 'checked' : ''}>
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
        }

        // Initialize feather icons
        if (typeof feather !== 'undefined') {
            feather.replace();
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

                // Mark existing items as selected and ensure they're in selectedItems array
                selectedItems.forEach(item => {
                    const checkbox = $(`#order-list-items-table .select-item-checkbox[data-item-id="${item.order_list_detail_id}"]`);
                    if (checkbox.length > 0) {
                        checkbox.prop('checked', true);
                    }
                });

                // Re-render selected items to ensure they appear in the table
                renderSelectedItems();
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
                            <th>Nomor OL</th>
                            <th>Unit</th>
                            <th>Kategori</th>
                            <th>Sparepart</th>
                            <th>Qty</th>
                            <th>Satuan</th>
                            <th>Location</th>
                            <th>Pilih</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        items.forEach((item, index) => {
            const categoryClass = item.category === 'urgent' ? 'bg-danger' : 'bg-info';
            const categoryText = item.category === 'urgent' ? 'Urgent' : 'Normal';
            const isSelected = selectedItems.find(si => si.order_list_detail_id === item.order_list_detail_id);

            tableHtml += `
                <tr>
                    <td>${item.nomor_ol}</td>
                    <td>${item.unit_name}</td>
                    <td><span class="badge ${categoryClass}">${categoryText}</span></td>
                    <td>${item.nama_part}</td>
                    <td>${item.qty}</td>
                    <td>${item.satuan_nama}</td>
                    <td>${item.lokasi_nama}</td>
                    <td>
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
            tbody.append('<tr><td colspan="8" class="text-center text-muted">Belum ada item yang dipilih</td></tr>');
            return;
        }

        selectedItems.forEach((item, index) => {
            const categoryClass = item.category === 'urgent' ? 'bg-danger' : 
                                 item.category === 'normal' ? 'bg-info' : 'bg-secondary';
            const categoryText = item.category === 'urgent' ? 'Urgent' : 
                                item.category === 'normal' ? 'Normal' : 'Manual';

            tbody.append(`
                <tr>
                    <td>${item.order_list && item.order_list.nomor_ol ? item.order_list.nomor_ol : (item.nomor_ol || 'N/A')}</td>
                    <td>${item.order_list && item.order_list.unit_name ? item.order_list.unit_name : (item.unit_name || 'N/A')}</td>
                    <td><span class="badge ${categoryClass}">${categoryText}</span></td>
                    <td>${item.sparepart ? item.sparepart.nama_part : item.nama_part}</td>
                    <td>${item.qty}</td>
                    <td>${item.satuan ? item.satuan.nama_satuan : item.satuan_nama}</td>
                    <td>${item.lokasi_nama || (item.order_list && item.order_list.lokasi ? item.order_list.lokasi.lokasi_nama : 'N/A')}</td>
                    <td>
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
        const qty = $('#manual_qty').val();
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

        // Get satuan name from satuanList
        const satuan = satuanList.find(s => s.id == satuanId);
        const satuanNama = satuan ? satuan.nama_satuan : 'N/A';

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
        $('#manual_qty').val(1);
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
