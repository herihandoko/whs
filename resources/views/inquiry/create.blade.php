@extends('layouts.admin')

@section('title', 'Buat Inquiry')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Buat Inquiry Baru</h4>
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
                    
                    <div class="row">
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
                    <div class="row mt-2">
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
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Order List Items</label>
                                <div id="order-list-container">
                                    <div class="alert alert-info">
                                        <i data-feather="info"></i>
                                        Pilih supplier terlebih dahulu untuk melihat item Order List yang tersedia.
                                    </div>
                                </div>
                                <div id="selected_ols_container" class="mt-2">
                                    <h6>Item Order List Terpilih:</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered" id="selected-ol-table">
                                            <thead>
                                                <tr>
                                                    <th>Nomor OL</th>
                                                    <th>Unit</th>
                                                    <th>Kategori</th>
                                                    <th>Sparepart</th>
                                                    <th>Qty</th>
                                                    <th>Satuan</th>
                                                    <th>Location</th>
                                                    <th>Supplier</th>
                                                    <th>Pilih</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Item OL terpilih akan muncul di sini via JS -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <input type="hidden" name="order_list_ids" id="order_list_ids_input" value="">
                            </div>
                        </div>
                    </div>
                    <div id="ol-items-section" style="display:none;">
                        <div class="row mt-2">
                            <div class="col-12">
                                <h5>Item dari Order List</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="ol-items-table">
                                        <thead>
                                            <tr>
                                                <th>Sparepart</th>
                                                <th>Qty</th>
                                                <th>Satuan</th>
                                                <th>Keterangan</th>
                                                <th>Pilih</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Akan diisi via JS -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="selected-items-section" style="display:none;">
                        <div class="row mt-2">
                            <div class="col-12">
                                <h5>Item Inquiry</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="selected-items-table">
                                        <thead>
                                            <tr>
                                                <th>Sparepart</th>
                                                <th>Qty</th>
                                                <th>Satuan</th>
                                                <th>Keterangan</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Akan diisi via JS -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Simpan Inquiry</button>
                            <a href="{{ route('inquiry.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const satuanList = @json($satuan);
    const suppliers = @json($suppliers);
    let olItems = [];
    let selectedItems = [];
    let selectedSuppliers = [];
    let selectedOLs = [];
    let availableOrderLists = []; // Store available OLs from AJAX response

    // Supplier autocomplete functionality
    $(document).ready(function() {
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
                    label: `${supplier.nama_supplier} (${supplier.kota || 'N/A'})`,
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

        // Hapus item dari tabel terpilih (delegasi event)
        $('#selected-ol-table').on('change', '.select-item-checkbox', function() {
            const itemId = $(this).data('item-id');
            const isChecked = $(this).is(':checked');
            
            if (isChecked) {
                // Add to selected items
                const item = availableOrderLists.find(i => i.order_list_detail_id === itemId);
                if (item && !selectedItems.find(si => si.order_list_detail_id === itemId)) {
                    selectedItems.push(item);
                }
            } else {
                // Remove from selected items
                selectedItems = selectedItems.filter(si => si.order_list_detail_id !== itemId);
            }
            
            updateOLIdsInput();
        });

        // Handle checkbox changes in main table
        $(document).on('change', '#order-list-items-table .select-item-checkbox', function() {
            const itemId = $(this).data('item-id');
            const isChecked = $(this).is(':checked');
            
            if (isChecked) {
                // Add to selected items
                const item = availableOrderLists.find(i => i.order_list_detail_id === itemId);
                if (item && !selectedItems.find(si => si.order_list_detail_id === itemId)) {
                    selectedItems.push(item);
                }
            } else {
                // Remove from selected items
                selectedItems = selectedItems.filter(si => si.order_list_detail_id !== itemId);
            }
            
            renderSelectedOLItems();
            updateOLIdsInput();
        });
    });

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
        
        // Load Order Lists based on selected suppliers
        if (selectedSuppliers.length > 0) {
            loadOrderListsBySupplier();
        } else {
            // Reset Order List container
            $('#order-list-container').html(`
                <div class="alert alert-info">
                    <i data-feather="info"></i>
                    Pilih supplier terlebih dahulu untuk melihat item Order List yang tersedia.
                </div>
            `);
            // Clear selected items
            selectedItems = [];
            renderSelectedOLItems();
            updateOLIdsInput();
        }
    }

    function loadOrderListsBySupplier() {
        const supplierIds = selectedSuppliers.map(s => s.id).join(',');
        
        $.ajax({
            url: '{{ route("inquiry.order-lists-by-supplier") }}',
            method: 'POST',
            data: {
                supplier_ids: supplierIds,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.length > 0) {
                    availableOrderLists = response;
                    renderOrderListItems(response);
                } else {
                    $('#order-list-container').html(`
                        <div class="alert alert-warning">
                            <i data-feather="alert-triangle"></i>
                            Tidak ada item Order List yang tersedia untuk supplier yang dipilih.
                        </div>
                    `);
                }
            },
            error: function() {
                $('#order-list-container').html(`
                    <div class="alert alert-danger">
                        <i data-feather="alert-circle"></i>
                        Terjadi kesalahan saat memuat item Order List.
                    </div>
                `);
            }
        });
    }

    function renderOrderListItems(items) {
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
                            <th>Supplier</th>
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
                    <td>${item.supplier_nama}</td>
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
        
        $('#order-list-container').html(tableHtml);
    }

    function renderSelectedOLItems() {
        const tbody = $('#selected-ol-table tbody');
        tbody.empty();
        
        if (selectedItems.length === 0) {
            tbody.append('<tr><td colspan="9" class="text-center text-muted">Belum ada item yang dipilih</td></tr>');
            return;
        }
        
        selectedItems.forEach((item, index) => {
            const categoryClass = item.category === 'urgent' ? 'bg-danger' : 'bg-info';
            const categoryText = item.category === 'urgent' ? 'Urgent' : 'Normal';
            
            tbody.append(`
                <tr>
                    <td>${item.nomor_ol}</td>
                    <td>${item.unit_name}</td>
                    <td><span class="badge ${categoryClass}">${categoryText}</span></td>
                    <td>${item.nama_part}</td>
                    <td>${item.qty}</td>
                    <td>${item.satuan_nama}</td>
                    <td>${item.lokasi_nama}</td>
                    <td>${item.supplier_nama}</td>
                    <td>
                        <input type="hidden" name="details[${index}][order_list_id]" value="${item.order_list_id}">
                        <input type="hidden" name="details[${index}][order_list_detail_id]" value="${item.order_list_detail_id}">
                        <input type="hidden" name="details[${index}][sparepart_id]" value="${item.sparepart_id}">
                        <input type="hidden" name="details[${index}][qty]" value="${item.qty}">
                        <input type="hidden" name="details[${index}][satuan_id]" value="${item.satuan_id}">
                        <input type="hidden" name="details[${index}][keterangan]" value="${item.keterangan || ''}">
                        <button type="button" class="btn btn-sm btn-danger remove-item-btn" data-item-id="${item.order_list_detail_id}">Hapus</button>
                    </td>
                </tr>
            `);
        });
        
        // Add remove event listeners
        $('.remove-item-btn').click(function() {
            const itemId = $(this).data('item-id');
            selectedItems = selectedItems.filter(item => item.order_list_detail_id !== itemId);
            renderSelectedOLItems();
            updateOLIdsInput();
            
            // Update checkbox in main table
            $(`#order-list-items-table .select-item-checkbox[data-item-id="${itemId}"]`).prop('checked', false);
        });
    }

    function updateOLIdsInput() {
        const olIds = [...new Set(selectedItems.map(item => item.order_list_id))].join(',');
        $('#order_list_ids_input').val(olIds);
    }

    function loadOLItems(olId) {
        fetch(`/order-list/${olId}/items`)
            .then(res => res.json())
            .then(data => {
                // Add order_list_id to each item
                data.forEach(item => {
                    item.order_list_id = olId;
                });
                
                // Merge with existing items
                olItems = [...olItems, ...data];
                renderOlItems();
                document.getElementById('ol-items-section').style.display = '';
            })
            .catch(error => {
                console.error('Error loading OL items:', error);
            });
    }

    // Form validation
    $('#form-inquiry').submit(function(e) {
        console.log('Form submission started');
        console.log('Selected suppliers:', selectedSuppliers);
        console.log('Selected items:', selectedItems);
        
        if (selectedSuppliers.length === 0) {
            e.preventDefault();
            alert('Pilih minimal satu supplier!');
            return false;
        }
        
        if (selectedItems.length === 0) {
            e.preventDefault();
            alert('Pilih minimal satu item dari Order List!');
            return false;
        }
        
        console.log('Form validation passed, submitting...');
        return true;
    });

    function renderOlItems() {
        const tbody = document.querySelector('#ol-items-table tbody');
        tbody.innerHTML = '';
        olItems.forEach((item, idx) => {
            tbody.innerHTML += `
                <tr>
                    <td>
                        <input type="hidden" value="${item.sparepart_id}">
                        <input type="hidden" value="${item.id}">
                        ${item.sparepart.nama_part}
                    </td>
                    <td>${item.qty}</td>
                    <td>${item.satuan ? item.satuan.nama_satuan : ''}</td>
                    <td>${item.keterangan || ''}</td>
                    <td><input type="checkbox" class="select-item-checkbox" data-idx="${idx}"></td>
                </tr>
            `;
        });
        // Add event listeners
        document.querySelectorAll('.select-item-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const idx = this.getAttribute('data-idx');
                if (this.checked) {
                    // Add to selected
                    const item = olItems[idx];
                    if (!selectedItems.find(si => si.id === item.id)) {
                        selectedItems.push(item);
                    }
                } else {
                    // Remove from selected
                    const item = olItems[idx];
                    selectedItems = selectedItems.filter(si => si.id !== item.id);
                }
                renderSelectedItems();
            });
        });
    }

    function renderSelectedItems() {
        const section = document.getElementById('selected-items-section');
        const tbody = document.querySelector('#selected-items-table tbody');
        tbody.innerHTML = '';
        if (selectedItems.length === 0) {
            section.style.display = 'none';
            return;
        }
        section.style.display = '';
        selectedItems.forEach((item, idx) => {
            tbody.innerHTML += `
                <tr>
                    <td>
                        <input type="hidden" name="details[${idx}][sparepart_id]" value="${item.sparepart_id}">
                        <input type="hidden" name="details[${idx}][order_list_id]" value="${item.order_list_id}">
                        <input type="hidden" name="details[${idx}][order_list_detail_id]" value="${item.id}">
                        ${item.sparepart.nama_part}
                    </td>
                    <td><input type="number" name="details[${idx}][qty]" value="${item.qty}" class="form-control" min="1" required></td>
                    <td>
                        <select name="details[${idx}][satuan_id]" class="form-control" required>
                            ${satuanList.map(s => `<option value="${s.id}" ${s.id == item.satuan_id ? 'selected' : ''}>${s.nama_satuan}</option>`).join('')}
                        </select>
                    </td>
                    <td><input type="text" name="details[${idx}][keterangan]" class="form-control" value="${item.keterangan || ''}"></td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-item-btn" data-idx="${idx}">Hapus</button></td>
                </tr>
            `;
        });
        // Remove item event
        document.querySelectorAll('.remove-item-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const idx = this.getAttribute('data-idx');
                selectedItems.splice(idx, 1);
                renderSelectedItems();
            });
        });
    }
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
</style>
@endpush 