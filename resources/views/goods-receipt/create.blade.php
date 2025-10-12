@extends('layouts.admin')

@section('title', 'Buat Goods Receipt')

@push('css')
<link href="{{ asset("assets/offline/select2.min.css") }}" rel="stylesheet" />
<link href="{{ asset("assets/offline/select2-bootstrap-5-theme.min.css") }}" rel="stylesheet" />
<style>
    .select2-container--bootstrap-5 .select2-selection {
        height: 38px;
        border: 1px solid #dce7f1;
        border-radius: 0.375rem;
    }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
        padding-left: 12px;
        color: #6e6b7b;
    }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    .select2-dropdown {
        border: 1px solid #dce7f1;
        border-radius: 0.375rem;
        box-shadow: 0 0.5rem 1.5rem 0.5rem rgba(0, 0, 0, 0.075);
    }
    .select2-results__option {
        padding: 8px 12px;
        border-bottom: 1px solid #f8f9fa;
    }
    .select2-results__option:last-child {
        border-bottom: none;
    }
    .select2-results__option--highlighted[aria-selected] {
        background-color: #7367f0;
        color: white;
    }
    .select2-results__option[aria-selected=true] {
        background-color: #f8f9fa;
    }
    .select2-search__field {
        border: 1px solid #dce7f1 !important;
        border-radius: 0.375rem !important;
        padding: 8px 12px !important;
    }
    .select2-search__field:focus {
        border-color: #7367f0 !important;
        box-shadow: 0 0 0 0.2rem rgba(115, 103, 240, 0.25) !important;
    }

    /* Custom styling for PO info card */
    .po-info-card {
        background: #f8f9fa;
        color: #212529;
        border: 1px solid #dce7f1;
        border-radius: 0.5rem;
    }
    .po-info-card .alert-info {
        background: transparent;
        border: none;
        color: #212529;
    }
    .po-info-card strong {
        color: #495057;
    }

    /* Loading indicator */
    .select2-loading {
        position: relative;
    }
    .select2-loading::after {
        content: '';
        position: absolute;
        top: 50%;
        right: 10px;
        width: 16px;
        height: 16px;
        margin-top: -8px;
        border: 2px solid #7367f0;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Priority dropdown styling */
    #priority option.priority-normal {
        background-color: #e3f2fd;
        color: #1976d2;
        font-weight: 500;
    }

    #priority option.priority-urgent {
        background-color: #ffebee;
        color: #d32f2f;
        font-weight: 500;
    }

    #priority:focus {
        border-color: #7367f0;
        box-shadow: 0 0 0 0.2rem rgba(115, 103, 240, 0.25);
    }

    /* Priority badge styling */
    .priority-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .priority-badge.normal {
        background-color: #e3f2fd;
        color: #1976d2;
    }

    .priority-badge.urgent {
        background-color: #ffebee;
        color: #d32f2f;
    }

    /* Auto-priority message styling */
    .auto-priority-message {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
        margin-top: 0.5rem;
    }

    .alert-sm {
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
    }

    /* Priority select styling when auto-selected */
    #priority.auto-selected-urgent {
        background-color: #fff3cd !important;
        border-color: #ffc107 !important;
        color: #856404 !important;
    }

    #priority.auto-selected-normal {
        background-color: #d1ecf1 !important;
        border-color: #bee5eb !important;
        color: #0c5460 !important;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Buat Goods Receipt</h4>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('goods-receipt.index') }}" class="dt-button btn btn-warning">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-triangle"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('goods-receipt.store') }}" method="POST" id="gr-form">
                    @csrf

                    <!-- Workflow Selection -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-3">
                                <i data-feather="settings" class="me-1" style="width: 16px; height: 16px;"></i>
                                Pilih Sumber Goods Receipt
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check p-3 border rounded h-100">
                                        <input class="form-check-input" type="radio" name="gr_source" id="gr_source_po" value="po" checked>
                                        <label class="form-check-label" for="gr_source_po">
                                            <strong>Purchase Order</strong>
                                            <br>
                                            <small class="text-muted">Barang masuk langsung dari supplier</small>
                                        </label>
                                    </div>
                                </div>
                                @if(!auth()->user()->roles->where('name', 'ho')->count())
                                <div class="col-md-6">
                                    <div class="form-check p-3 border rounded h-100">
                                        <input class="form-check-input" type="radio" name="gr_source" id="gr_source_do" value="do">
                                        <label class="form-check-label" for="gr_source_do">
                                            <strong>Delivery Order</strong>
                                            <br>
                                            <small class="text-muted">Barang masuk dari transfer antar lokasi</small>
                                        </label>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- PO Source Section -->
                    <div id="po-source-section" class="gr-source-section">
                        <div class="row mb-3">
                            <div class="col-12">
                                <h6 class="mb-2">
                                    <i data-feather="file-text" class="me-1" style="width: 16px; height: 16px;"></i>
                                    Sumber: Purchase Order
                                </h6>
                                <div class="form-group">
                                    <label for="purchase_order_id" class="form-label">
                                        Purchase Order <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control select2-purchase-order" id="purchase_order_id" name="purchase_order_id" required>
                                        <option value="">Cari Purchase Order...</option>
                                        @foreach($purchaseOrders as $po)
                                            <option value="{{ $po->id }}"
                                                    data-supplier="{{ $po->supplier_name }}"
                                                    data-supplier-id="{{ $po->supplier_id }}"
                                                    data-po-number="{{ $po->nomor_po }}"
                                                    data-supplier-info="{{ $po->supplier_name }} - {{ $po->supplier_address ?? 'Alamat tidak tersedia' }}">
                                                {{ $po->nomor_po }} - {{ $po->supplier_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">
                                        <i class="fas fa-search"></i> Ketik untuk mencari PO berdasarkan nomor PO atau nama supplier
                                        <br><span class="text-info" id="po-counter">Tersedia {{ $purchaseOrders->count() }} PO yang dapat dipilih</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DO Source Section -->
                    <div id="do-source-section" class="gr-source-section" style="display: none;">
                        <div class="row mb-3">
                            <div class="col-12">
                                <h6 class="mb-2">
                                    <i data-feather="truck" class="me-1" style="width: 16px; height: 16px;"></i>
                                    Sumber: Delivery Order
                                </h6>
                                <div class="form-group">
                                    <label for="delivery_order_id" class="form-label">
                                        Delivery Order <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control select2-delivery-order" id="delivery_order_id" name="delivery_order_id">
                                        <option value="">Pilih Delivery Order...</option>
                                        @foreach($deliveryOrders ?? [] as $do)
                                            <option value="{{ $do->id }}"
                                                    data-do-number="{{ $do->nomor_do }}"
                                                    data-sending-lokasi="{{ $do->sendingLokasi->lokasi_nama ?? 'Unknown' }}"
                                                    data-receiving-lokasi="{{ $do->receivingLokasi->lokasi_nama ?? 'Unknown' }}">
                                                {{ $do->nomor_do }} - {{ $do->sendingLokasi->lokasi_nama ?? 'Unknown' }} → {{ $do->receivingLokasi->lokasi_nama ?? 'Unknown' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle"></i> Pilih DO yang sudah dikirim ke lokasi ini
                                        <br><span class="text-info" id="do-counter">Tersedia {{ $deliveryOrders->count() ?? 0 }} DO yang dapat dipilih</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="priority">Priority <span class="text-danger">*</span></label>
                                <select class="form-control" id="priority" name="priority" required>
                                    <option value="">Pilih Priority</option>
                                    <option value="normal" class="priority-normal">📋 Normal</option>
                                    <option value="urgent" class="priority-urgent">🚨 Urgent</option>
                                </select>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Pilih prioritas berdasarkan urgensi kebutuhan
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggal_gr">Tanggal GR <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_gr" name="tanggal_gr" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>

                    <!-- Selected PO Information -->
                    <div class="row mt-2" id="selected-po-info" style="display: none;">
                        <div class="col-12">
                            <div class="alert alert-info po-info-card">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong><i class="fas fa-file-invoice"></i> Nomor PO:</strong>
                                        <span id="selected-po-number"></span><br>
                                        <strong><i class="fas fa-building"></i> Supplier:</strong>
                                        <span id="selected-supplier-name"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong><i class="fas fa-map-marker-alt"></i> Alamat Supplier:</strong><br>
                                        <span id="selected-supplier-address"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-1">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="keterangan">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Keterangan tambahan"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="remarks">Remarks</label>
                                <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Catatan khusus"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Information -->
                    <div class="row mt-1 d-none">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jalur_pengiriman">Jalur Pengiriman</label>
                                <select class="form-control" id="jalur_pengiriman" name="jalur_pengiriman">
                                    <option value="">Pilih Jalur Pengiriman</option>
                                    @foreach($jalurPengirimanOptions as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">
                                    <i class="fas fa-truck"></i> Pilih jalur pengiriman yang digunakan
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jasa_pengiriman">Jasa Pengiriman</label>
                                <input type="text" class="form-control" id="jasa_pengiriman" name="jasa_pengiriman" placeholder="Nama jasa pengiriman (contoh: JNE, TIKI, Pos Indonesia)">
                                <small class="form-text text-muted">
                                    <i class="fas fa-shipping-fast"></i> Nama perusahaan jasa pengiriman
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- PO Details Preview -->
                    <div class="row mt-2" id="po-details-section">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-list"></i> Detail Items dari PO
                                        <span class="badge bg-primary" id="po-items-count" style="display: none;">0 items</span>
                                    </h5>
                                </div>
                                <div class="card-body" id="po-details-container">
                                    <div class="text-center text-muted">
                                        <i class="fas fa-info-circle"></i> Pilih Purchase Order untuk melihat detail items
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DO Details Preview -->
                    <div class="row mt-2" id="do-details-section" style="display: none;">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-list"></i> Detail Items dari DO
                                        <span class="badge bg-primary" id="do-items-count" style="display: none;">0 items</span>
                                    </h5>
                                </div>
                                <div class="card-body" id="do-details-container">
                                    <div class="text-center text-muted">
                                        <i class="fas fa-info-circle"></i> Pilih Delivery Order untuk melihat detail items
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- GR Items Form (Editable) -->
                    <div class="row mt-2" id="gr-items-form-section" style="display: none;">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-edit"></i> Form Penerimaan Barang
                                        <span class="badge bg-success" id="gr-items-count">0 items</span>
                                    </h5>
                                    <small class="text-muted">Isi quantity yang diterima untuk setiap item</small>
                                </div>
                                <div class="card-body">
                                    <div id="gr-items-form-container">
                                        <!-- Dynamic form will be inserted here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="row mt-3">
                        <div class="col-12 text-left">
                            {{-- <button type="submit" name="action_type" value="save" class="btn btn-secondary me-2">
                                <i class="fas fa-save"></i> Simpan sebagai Draft
                            </button> --}}
                            <button type="submit" name="action_type" value="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Submit Goods Receipt
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset("assets/offline/select2.min.js") }}"></script>
<script>
$(document).ready(function() {
    // Check form configuration
    var $form = $('#gr-form');

    // Global error handler
    window.addEventListener('error', function(e) {
        console.error('JavaScript error:', e.error);
        alert('Terjadi error JavaScript: ' + e.error.message);
    });

    // Initialize Select2 for Purchase Order
    try {
        $('.select2-purchase-order').select2({
            theme: 'bootstrap-5',
            placeholder: 'Cari Purchase Order...',
            allowClear: true,
            width: '100%',
            minimumInputLength:0,
            ajax: {
                url: '{{ route("goods-receipt.search-po") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term, // search term
                        page: params.page
                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;

                    // Update counter
                    $('#po-counter').text(`Ditemukan ${data.results.length} PO yang sesuai`);

                    return {
                        results: data.results,
                        pagination: {
                            more: false
                        }
                    };
                },
                cache: true
            },
            language: {
                noResults: function() {
                    $('#po-counter').text('Tidak ada PO yang ditemukan');
                    return "Tidak ada PO yang ditemukan";
                },
                searching: function() {
                    $('#po-counter').text('Mencari...');
                    return "Mencari...";
                },
                inputTooShort: function() {
                    $('#po-counter').text('Ketik minimal 2 karakter untuk mencari');
                    return "Ketik minimal 2 karakter untuk mencari";
                }
            },
            templateResult: formatPOOption,
            templateSelection: formatPOSelection,
            minimumInputLength: 2
        });
        // Check if Select2 is properly initialized
        var $select2 = $('.select2-purchase-order');
    } catch (error) {
        console.error('Error initializing Select2:', error);
    }

    // Initialize Select2 for DO selection
    try {
        $('.select2-delivery-order').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Pilih Delivery Order...',
            allowClear: true
        });
    } catch (error) {
        console.error('Error initializing DO Select2:', error);
    }

    // Auto-select PO for HO role (since DO option is hidden)
    @if(auth()->user()->roles->where('name', 'ho')->count())
        $('#gr_source_po').prop('checked', true).trigger('change');
    @endif

    // Handle workflow switching
    $('input[name="gr_source"]').change(function() {
        var source = $(this).val();

        // Hide all source sections
        $('.gr-source-section').hide();

        // Show selected source section
        if (source === 'po') {
            $('#po-source-section').show();
            $('#purchase_order_id').prop('required', true);
            $('#delivery_order_id').prop('required', false);

            // Show PO details section, hide DO details section
            $('#po-details-section').show();
            $('#do-details-section').hide();
        } else if (source === 'do') {
            $('#do-source-section').show();
            $('#delivery_order_id').prop('required', true);
            $('#purchase_order_id').prop('required', false);

            // Show DO details section, hide PO details section
            $('#do-details-section').show();
            $('#po-details-section').hide();
        }

        // Clear previous selections
        $('#purchase_order_id').val('').trigger('change');
        $('#delivery_order_id').val('').trigger('change');
        $('#po-details-container').empty();
        $('#do-details-container').empty();
        $('#gr-items-form-container').empty(); // Clear GR items form

        // Reset detail containers
        $('#po-details-container').html('<div class="text-center text-muted"><i class="fas fa-info-circle"></i> Pilih Purchase Order untuk melihat detail items</div>');
        $('#do-details-container').html('<div class="text-center text-muted"><i class="fas fa-info-circle"></i> Pilih Delivery Order untuk melihat detail items</div>');
        $('#gr-items-count').text('0 items'); // Reset GR items count
        $('#gr-items-form-section').hide(); // Hide GR items form
    });

    // Load PO details when PO is selected
    $('.select2-purchase-order').on('change', function() {
        var poId = $(this).val();
        var selectedData = $(this).select2('data')[0];

        // Fallback: if selectedData is missing supplier info, fetch details via AJAX
        function updatePOInfo(data) {
            $('#selected-po-number').text(data.nomor_po || 'N/A');
            $('#selected-supplier-name').text(data.supplier_name || 'N/A');
            $('#selected-supplier-address').text(data.supplier_address || 'Alamat tidak tersedia');
            $('#selected-po-info').show();
        }

        if (poId && selectedData) {
            // If all info is present, update directly
            if (selectedData.nomor_po && selectedData.supplier_name && selectedData.supplier_address) {
                updatePOInfo(selectedData);
            } else {
                // Fallback: fetch PO details via AJAX
                $.ajax({
                    url: '{{ route("goods-receipt.po.details", ":id") }}'.replace(':id', poId),
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success && response.data && response.data.purchase_order) {
                            updatePOInfo({
                                nomor_po: response.data.purchase_order.nomor_po,
                                supplier_name: response.data.purchase_order.supplier_name,
                                supplier_address: response.data.purchase_order.supplier_address
                            });
                        }
                    }
                });
            }
            // Load PO details
            loadPODetails(poId);
        } else {
            // Hide selected PO info
            $('#selected-po-info').hide();
            $('#po-details-container').html('<div class="text-center text-muted"><i class="fas fa-info-circle"></i> Pilih Purchase Order untuk melihat detail items</div>');
            $('#po-items-count').hide();
            $('#gr-items-form-section').hide(); // Hide GR items form
            // Reset counter
            $('#po-counter').text('Tersedia {{ $purchaseOrders->count() }} PO yang dapat dipilih');
        }
    });

    // Reset counter when clearing selection
    $('.select2-purchase-order').on('clear', function() {
        $('#po-counter').text('Tersedia {{ $purchaseOrders->count() }} PO yang dapat dipilih');
        $('#gr-items-form-section').hide(); // Hide GR items form
    });

    // Load DO details when DO is selected
    $('.select2-delivery-order').on('change', function() {
        var doId = $(this).val();

        if (doId) {
            // Load DO details
            loadDODetails(doId);
        } else {
            // Hide DO details
            $('#do-details-container').html('<div class="text-center text-muted"><i class="fas fa-info-circle"></i> Pilih Delivery Order untuk melihat detail items</div>');
            $('#do-items-count').hide();
            $('#gr-items-form-section').hide(); // Hide GR items form
        }
    });

    // Form validation with SweetAlert2
    $('#gr-form').submit(function(e) {

        // Get the clicked button
        var actionType = e.submitter ? e.submitter.value : 'save';

        // Debug all form fields
        $('#gr-form').find('input, select, textarea').each(function() {
            var $field = $(this);
        });

        // Get selected workflow
        var grSource = $('input[name="gr_source"]:checked').val();

        // Check source-specific validation
        if (grSource === 'po') {
            // Check if PO is selected
            var poId = $('#purchase_order_id').val();
            if (!poId) {
                Swal.fire({
                    title: 'Perhatian!',
                    text: 'Pilih Purchase Order terlebih dahulu!',
                    icon: 'warning',
                    confirmButtonColor: '#f39c12',
                    confirmButtonText: 'OK'
                });
                $('#purchase_order_id').focus();
                e.preventDefault();
                return false;
            }
        } else if (grSource === 'do') {
            // Check if DO is selected
            var doId = $('#delivery_order_id').val();
            if (!doId) {
                Swal.fire({
                    title: 'Perhatian!',
                    text: 'Pilih Delivery Order terlebih dahulu!',
                    icon: 'warning',
                    confirmButtonColor: '#f39c12',
                    confirmButtonText: 'OK'
                });
                $('#delivery_order_id').focus();
                e.preventDefault();
                return false;
            }
        }

        // Check if priority is selected
        var priority = $('#priority').val();
        if (!priority) {
            Swal.fire({
                title: 'Perhatian!',
                text: 'Pilih Priority terlebih dahulu!',
                icon: 'warning',
                confirmButtonColor: '#f39c12',
                confirmButtonText: 'OK'
            });
            $('#priority').focus();
            e.preventDefault();
            return false;
        }

        // Check dates
        var tanggalGR = $('#tanggal_gr').val();
        if (!tanggalGR) {
            Swal.fire({
                title: 'Perhatian!',
                text: 'Tanggal GR harus diisi!',
                icon: 'warning',
                confirmButtonColor: '#f39c12',
                confirmButtonText: 'OK'
            });
            $('#tanggal_gr').focus();
            e.preventDefault();
            return false;
        }

        // Show confirmation based on action type
        if (actionType === 'submit') {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Submit',
                text: 'Apakah Anda yakin ingin submit Goods Receipt ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Submit!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading state
                    $('button[name="action_type"][value="submit"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Submitting...');
                    // Submit form
                    $('#gr-form')[0].submit();
                }
            });
            return false;
        } else {
            // Show loading state for save
            $('button[name="action_type"][value="save"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
        }

        return true;
    });

    // Fallback submit handler
    $('button[type="submit"]').click(function(e) {

        var $form = $('#gr-form');

        if (!$form.length) {
            console.error('Form not found!');
            return;
        }

        $form.submit();
    });

    // Display SweetAlert2 for backend errors and success messages
    @if($errors->any())
        Swal.fire({
            title: 'Perhatian!',
            html: `
                <div class="text-left">
                    <p>Mohon perbaiki data berikut:</p>
                    <ul class="text-left">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            `,
            icon: 'warning',
            confirmButtonColor: '#f39c12',
            confirmButtonText: 'OK'
        });
    @endif

    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#28a745',
            confirmButtonText: 'OK'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            title: 'Error!',
            text: '{{ session('error') }}',
            icon: 'warning',
            confirmButtonColor: '#f39c12',
            confirmButtonText: 'OK'
        });
    @endif

    // Priority selection handler
    $('#priority').change(function() {
        var selectedPriority = $(this).val();
        var $priorityContainer = $(this).closest('.form-group');

        // Remove existing badge
        $priorityContainer.find('.priority-display').remove();

        if (selectedPriority) {
            var badgeClass = selectedPriority === 'urgent' ? 'urgent' : 'normal';
            var badgeText = selectedPriority === 'urgent' ? '🚨 Urgent' : '📋 Normal';

            var $badge = $('<div class="priority-display mt-2">' +
                '<span class="priority-badge ' + badgeClass + '">' + badgeText + '</span>' +
            '</div>');

            $priorityContainer.append($badge);
        }
    });


});

// Format PO option in dropdown
function formatPOOption(po) {
    try {
        if (!po.id) return po.text;

        // Handle both static options and AJAX results
        var poNumber = po.nomor_po || $(po.element).data('po-number');
        var supplierName = po.supplier_name || $(po.element).data('supplier');
        var totalAmount = po.total_amount || 0;
        var tanggalPO = po.tanggal_po || '';

        var $result = $('<div class="d-flex justify-content-between align-items-center">' +
            '<div class="flex-grow-1">' +
                '<strong>' + poNumber + '</strong><br>' +
                '<small class="text-muted">' + supplierName + '</small><br>' +
                '<small class="text-info">' + (tanggalPO ? new Date(tanggalPO).toLocaleDateString('id-ID') : '') + '</small>' +
            '</div>' +
            '<div class="text-end ms-2">' +
                '<span class="badge bg-success">Approved</span><br>' +
                '<small class="text-muted">' + formatNumber(totalAmount) + '</small>' +
            '</div>' +
        '</div>');

        return $result;
    } catch (error) {
        console.error('Error formatting PO option:', error);
        return po.text || 'Error';
    }
}

// Format selected PO
function formatPOSelection(po) {
    try {
        if (!po.id) return po.text;

        // Handle both static options and AJAX results
        var poNumber = po.nomor_po || $(po.element).data('po-number');
        var supplierName = po.supplier_name || $(po.element).data('supplier');

        return poNumber + ' - ' + supplierName;
    } catch (error) {
        console.error('Error formatting PO selection:', error);
        return po.text || 'Error';
    }
}

function loadPODetails(poId) {
    $.ajax({
        url: '{{ route("goods-receipt.po.details", ":id") }}'.replace(':id', poId),
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                showPODetails(response.data);
                createGRItemsForm(response.data, 'po');
            } else {
                $('#po-details-container').html('<div class="alert alert-danger">Error loading PO details</div>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading PO details:', error);
            $('#po-details-container').html('<div class="alert alert-danger">Error loading PO details: ' + error + '</div>');
        }
    });
}

function loadDODetails(doId) {
    $.ajax({
        url: '{{ route("goods-receipt.do.details", ":id") }}'.replace(':id', doId),
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                showDODetails(response.data);
                createGRItemsForm(response.data, 'do');
            } else {
                $('#do-details-container').html('<div class="alert alert-danger">Error loading DO details</div>');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading DO details:', error);
            $('#do-details-container').html('<div class="alert alert-danger">Error loading DO details: ' + error + '</div>');
        }
    });
}

function createGRItemsForm(data, source) {
    let items = [];
    let sourceType = '';
    let sourceId = '';

    if (source === 'po') {
        items = data.details || [];
        sourceType = 'purchase_order';
        sourceId = data.purchase_order.id;
    } else if (source === 'do') {
        items = data.details || [];
        sourceType = 'delivery_order';
        sourceId = data.delivery_order.id;
    }

    if (items.length === 0) {
        $('#gr-items-form-container').html('<div class="alert alert-warning">Tidak ada items yang dapat diproses</div>');
        $('#gr-items-form-section').hide();
        return;
    }

    // Check if user has site role to hide price columns
    const isSiteRole = {{ auth()->user()->roles->where('name', 'site')->count() > 0 ? 'true' : 'false' }};

    let html = `
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Nomor Part</th>
                        <th width="20%">Nama Part</th>
                        <th width="10%">Merek</th>
                        <th width="8%">Satuan</th>
                        <th width="10%">Qty Ordered</th>
                        <th width="10%">Qty Remaining</th>
                        <th width="10%">Qty Received</th>
                        <!-- HIDDEN: Unit Price and Total Price columns -->
                    </tr>
                </thead>
                <tbody>
    `;

    items.forEach(function(item, index) {
        // Calculate default qty_received (remaining qty for PO, or qty_ordered for DO)
        let defaultQtyReceived = 0;
        if (source === 'po') {
            defaultQtyReceived = item.qty_remaining || 0;
        } else if (source === 'do') {
            defaultQtyReceived = item.qty_ordered || 0;
        }

        // Ensure satuan_id is valid (use available satuan IDs: 11, 12, 13, 14, 15)
        let satuanId = item.satuan_id || 11;
        if (![11, 12, 13, 14, 15].includes(satuanId)) {
            satuanId = 11; // Default to 11 if invalid
        }

        html += `
            <tr>
                <td class="text-center">${index + 1}</td>
                <td>${item.nomor_part || '-'}</td>
                <td>${item.nama_part || '-'}</td>
                <td>${item.nama_merek || '-'}</td>
                <td>${item.satuan_nama || 'PCS'}</td>
                <td class="text-center">${item.qty_ordered || 0}</td>
                <td class="text-center">
                    <span class="badge ${source === 'po' && (item.qty_remaining || 0) > 0 ? 'bg-success' : 'bg-secondary'}">
                        ${source === 'po' ? (item.qty_remaining || 0) : '-'}
                    </span>
                </td>
                <td class="text-center">
                    <input type="hidden" name="details[${index}][source_type]" value="${sourceType}">
                    <input type="hidden" name="details[${index}][source_id]" value="${sourceId}">
                    <input type="hidden" name="details[${index}][item_id]" value="${item.id}">
                    <input type="hidden" name="details[${index}][sparepart_id]" value="${item.sparepart_id}">
                    <input type="hidden" name="details[${index}][nomor_part]" value="${item.nomor_part}">
                    <input type="hidden" name="details[${index}][nama_part]" value="${item.nama_part}">
                    <input type="hidden" name="details[${index}][nama_merek]" value="${item.nama_merek}">
                    <input type="hidden" name="details[${index}][satuan_id]" value="${satuanId}">
                    <input type="hidden" name="details[${index}][qty_ordered]" value="${item.qty_ordered}">
                    <input type="hidden" name="details[${index}][unit_price]" value="${item.unit_price}">
                    <input type="number"
                           class="form-control form-control-sm text-center qty-received-input"
                           name="details[${index}][qty_received]"
                           value="${defaultQtyReceived}"
                           min="0"
                           max="${source === 'po' ? (item.qty_remaining || 0) : (item.qty_ordered || 999999)}"
                           step="1"
                           data-item-index="${index}"
                           data-unit-price="${item.unit_price}"
                           required>
                </td>
                <!-- HIDDEN: Unit Price and Total Price data -->
            </tr>
        `;
    });

    html += `
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="8" class="text-end"><strong>Total Amount:</strong></td>
                        <!-- HIDDEN: Total Amount display -->
                    </tr>
                </tfoot>
            </table>
        </div>
    `;

    $('#gr-items-form-container').html(html);
    $('#gr-items-count').text(items.length + ' items');
    $('#gr-items-form-section').show();

    // Add event listeners for qty_received inputs
    $('.qty-received-input').on('input', function() {
        updateItemTotalPrice($(this));
        updateGRTotalAmount();
        validateQuantityInput($(this));
    });

    // Add form validation before submit
    $('#gr-form').on('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            return false;
        }
    });
}

function updateItemTotalPrice($input) {
    const itemIndex = $input.data('item-index');
    const qtyReceived = parseInt($input.val()) || 0;
    const unitPrice = parseFloat($input.data('unit-price')) || 0;
    const totalPrice = qtyReceived * unitPrice;

    $(`.item-total-price[data-item-index="${itemIndex}"]`).text(formatNumber(totalPrice));
}

function calculateGRTotal() {
    let total = 0;
    $('.qty-received-input').each(function() {
        const qtyReceived = parseInt($(this).val()) || 0;
        const unitPrice = parseFloat($(this).data('unit-price')) || 0;
        total += qtyReceived * unitPrice;
    });
    return total;
}

function updateGRTotalAmount() {
    const total = calculateGRTotal();
    $('#gr-total-amount').text(formatNumber(total));
}

function validateQuantityInput($input) {
    const qtyReceived = parseInt($input.val()) || 0;
    const maxQty = parseInt($input.attr('max')) || 0;
    const itemIndex = $input.data('item-index');

    // Remove previous validation classes
    $input.removeClass('is-invalid is-valid');

    if (qtyReceived > maxQty) {
        $input.addClass('is-invalid');
        // Show error message
        let errorMsg = `Quantity cannot exceed ${maxQty}`;
        if (maxQty === 0) {
            errorMsg = 'No remaining quantity available for this item';
        }

        // Remove existing error message
        $(`.quantity-error-${itemIndex}`).remove();

        // Add error message below input
        $input.after(`<div class="invalid-feedback quantity-error-${itemIndex}">${errorMsg}</div>`);
    } else if (qtyReceived > 0) {
        $input.addClass('is-valid');
        // Remove error message
        $(`.quantity-error-${itemIndex}`).remove();
    }
}

function validateForm() {
    let isValid = true;
    let errorMessage = '';

    // Check all quantity inputs
    $('.qty-received-input').each(function() {
        const $input = $(this);
        const qtyReceived = parseInt($input.val()) || 0;
        const maxQty = parseInt($input.attr('max')) || 0;

        if (qtyReceived > maxQty) {
            isValid = false;
            errorMessage = `Quantity validation failed. Please check all items.`;
            return false; // Exit the each loop early
        }
    });

    if (!isValid) {
        alert(errorMessage);
        // Scroll to first invalid input
        $('.is-invalid').first().focus();
    }

    return isValid;
}

function showPODetails(data) {
    // Auto-set priority based on PO priority
    if (data.purchase_order && data.purchase_order.priority) {
        var poPriority = data.purchase_order.priority;

        // Set priority dropdown
        $('#priority').val(poPriority).trigger('change');

        // Show auto-selection message
        showAutoPriorityMessage('PO', poPriority);
    }

    // Update items count badge
    $('#po-items-count').text(data.details.length + ' items').show();

    let html = `
        <div class="row mb-2">
            <div class="col-md-6">
                <strong>Nomor PO:</strong> ${data.purchase_order.nomor_po}<br>
                <strong>Supplier:</strong> ${data.purchase_order.supplier_name}<br>
                <strong>Status:</strong> <span class="badge bg-success">${data.purchase_order.status}</span>
            </div>
            <div class="col-md-6">
                <strong>Tanggal PO:</strong> ${new Date(data.purchase_order.tanggal_po).toLocaleDateString('id-ID')}<br>
                <strong>Total Items:</strong> ${data.details.length} item(s)
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Part</th>
                        <th>Nama Part</th>
                        <th>Merek</th>
                        <th>Qty Ordered</th>
                        <th>Qty Received</th>
                        <th>Qty Remaining</th>
                        <th>Satuan</th>
                        <!-- HIDDEN: Unit Price and Total Price columns -->
                    </tr>
                </thead>
                <tbody>
    `;

    data.details.forEach(function(detail, index) {
        // Highlight remaining qty if there's remaining
        const remainingClass = detail.qty_remaining > 0 ? 'table-warning' : '';
        const remainingText = detail.qty_remaining > 0 ? `<strong class="text-primary">${detail.qty_remaining}</strong>` : '0';

        html += `
            <tr class="${remainingClass}">
                <td>${index + 1}</td>
                <td>${detail.nomor_part}</td>
                <td>${detail.nama_part}</td>
                <td>${detail.nama_merek || '-'}</td>
                <td>${detail.qty_ordered}</td>
                <td>${detail.qty_received || 0}</td>
                <td>${remainingText}</td>
                <td>${detail.satuan_nama}</td>
                <!-- HIDDEN: Unit Price and Total Price data -->
            </tr>
        `;
    });

    html += `
                </tbody>
            </table>
        </div>
    `;

    $('#po-details-container').html(html);
}

function showDODetails(data) {
    // Extract DO info from nested structure
    const doInfo = data.delivery_order || {};
    const details = data.details || [];

    // Check if user has site role to hide price columns
    const isSiteRole = {{ auth()->user()->roles->where('name', 'site')->count() > 0 ? 'true' : 'false' }};

    // Auto-set priority based on DO priority
    if (doInfo.priority) {
        var doPriority = doInfo.priority;

        // Set priority dropdown
        $('#priority').val(doPriority).trigger('change');

        // Show auto-selection message
        showAutoPriorityMessage('DO', doPriority);
    }

    // Update items count badge
    $('#do-items-count').text(details.length + ' items').show();

    let html = `
        <div class="row mb-2">
            <div class="col-md-6">
                <strong>Nomor DO:</strong> ${doInfo.nomor_do || 'N/A'}<br>
                <strong>Status:</strong> <span class="badge bg-success">${doInfo.status || 'N/A'}</span><br>
                <strong>Priority:</strong> <span class="badge bg-info">${doInfo.priority || 'N/A'}</span>
            </div>
            <div class="col-md-6">
                <strong>Tanggal DO:</strong> ${doInfo.tanggal_do ? new Date(doInfo.tanggal_do).toLocaleDateString('id-ID') : 'N/A'}<br>
                <strong>Total Items:</strong> ${details.length} item(s)
            </div>
        </div>
        ${doInfo.jalur_pengiriman || doInfo.jasa_pengiriman ? `
        <div class="row mb-2">
            <div class="col-12">
                <div class="alert alert-info">
                    <h6 class="mb-2"><i class="fas fa-truck"></i> Informasi Pengiriman</h6>
                    ${doInfo.jalur_pengiriman ? `<strong>Jalur Pengiriman:</strong> ${getJalurPengirimanLabel(doInfo.jalur_pengiriman)}<br>` : ''}
                    ${doInfo.jasa_pengiriman ? `<strong>Jasa Pengiriman:</strong> ${doInfo.jasa_pengiriman}` : ''}
                </div>
            </div>
        </div>
        ` : ''}
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Part</th>
                        <th>Nama Part</th>
                        <th>Merek</th>
                        <th>Qty Ordered</th>
                        <th>Qty Delivered</th>
                        <th>Qty Remaining</th>
                        <th>Satuan</th>
                        <!-- HIDDEN: Unit Price and Total Price columns -->
                    </tr>
                </thead>
                <tbody>
    `;

    details.forEach(function(detail, index) {
        html += `
            <tr>
                <td>${index + 1}</td>
                <td>${detail.nomor_part || '-'}</td>
                <td>${detail.nama_part || '-'}</td>
                <td>${detail.nama_merek || '-'}</td>
                <td>${detail.qty_ordered || 0}</td>
                <td>${detail.qty_delivered || 0}</td>
                <td>${detail.qty_remaining || 0}</td>
                <td>${detail.satuan_nama || 'PCS'}</td>
                <!-- HIDDEN: Unit Price and Total Price data -->
            </tr>
        `;
    });

    html += `
                </tbody>
            </table>
        </div>
    `;

    $('#do-details-container').html(html);
}

// Helper function to get jalur pengiriman label
function getJalurPengirimanLabel(jalur) {
    const labels = {
        'darat': 'Via Darat',
        'laut': 'Via Laut',
        'udara': 'Via Udara'
    };
    return labels[jalur] || jalur;
}

function showAutoPriorityMessage(source, priority) {
    // Remove existing auto-priority message
    $('.auto-priority-message').remove();

    // Create message
    var sourceText = source === 'PO' ? 'Purchase Order' : 'Delivery Order';
    var priorityText = priority === 'urgent' ? '🚨 Urgent' : '📋 Normal';
    var priorityClass = priority === 'urgent' ? 'warning' : 'info';

    var message = `
        <div class="alert alert-${priorityClass} auto-priority-message alert-sm">
            <i class="fas fa-magic me-1"></i>
            <strong>Auto-selection:</strong> Priority diatur otomatis berdasarkan ${sourceText} (${priorityText})
        </div>
    `;

    // Add message after priority field
    $('#priority').closest('.form-group').append(message);

    // Add visual styling to priority select
    $('#priority').removeClass('auto-selected-urgent auto-selected-normal');
    if (priority === 'urgent') {
        $('#priority').addClass('auto-selected-urgent');
    } else {
        $('#priority').addClass('auto-selected-normal');
    }
}

function formatNumber(num) {
    try {
        return new Intl.NumberFormat('id-ID').format(num);
    } catch (error) {
        console.error('Error formatting number:', error, 'Value:', num);
        return num || '0';
    }
}
</script>
@endpush
