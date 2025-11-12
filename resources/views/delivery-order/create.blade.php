@extends('layouts.admin')

@section('title', 'Buat Delivery Order')

@push('styles')
<link href="{{ asset("assets/offline/select2.min.css") }}" rel="stylesheet" />
<link href="{{ asset("assets/offline/select2-bootstrap-5-theme.min.css") }}" rel="stylesheet" />
<style>
/* Hide dropdown arrow for Select2 */
.select2-container--default .select2-selection--single .select2-selection__arrow {
    display: none;
}
.select2-container--default .select2-selection--single {
    padding-right: 0.75rem !important;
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
                <h4 class="card-title">Buat Delivery Order</h4>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('delivery-order.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('delivery-order.store') }}" method="POST" id="do-form">
                    @csrf
                    <input type="hidden" name="_debug" value="1">

                            <!-- Workflow Selection -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h6 class="mb-3">
                                        <i data-feather="settings" class="me-1" style="width: 16px; height: 16px;"></i>
                                        Pilih Sumber Delivery Order
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-check p-3 border rounded h-100">
                                                <input class="form-check-input" type="radio" name="do_source" id="do_source_ol" value="ol" checked>
                                                <label class="form-check-label" for="do_source_ol">
                                                    <strong>Order List (Stok HO Tersedia)</strong>
                                                    <br>
                                                    <small class="text-muted">Site buat OL → Submit ke HO → HO cek stok → ADA → Buat DO</small>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check p-3 border rounded h-100">
                                                <input class="form-check-input" type="radio" name="do_source" id="do_source_po" value="po">
                                                <label class="form-check-label" for="do_source_po">
                                                    <strong>Purchase Order (Stok HO Tidak Ada)</strong>
                                                    <br>
                                                    <small class="text-muted">Site buat OL → Submit ke HO → HO cek stok → TIDAK ADA → Buat PO → GR (Barang Masuk) → Buat DO</small>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check p-3 border rounded h-100">
                                                <input class="form-check-input" type="radio" name="do_source" id="do_source_manual" value="manual">
                                                <label class="form-check-label" for="do_source_manual">
                                                    <strong>Manual Input (Input Manual)</strong>
                                                    <br>
                                                    <small class="text-muted">Pilih item secara manual tanpa tergantung OL/PO</small>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- OL Source Section -->
                            <div id="ol-source-section" class="do-source-section">
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <h6 class="mb-2">
                                            <i data-feather="list" class="me-1" style="width: 16px; height: 16px;"></i>
                                            Sumber: Order List
                                        </h6>
                                        <div class="form-group">
                                            <label for="order_list_id" class="form-label">
                                                Order List <span class="text-danger">*</span>
                                            </label>
                                            <select class="form-control select2" id="order_list_id" name="order_list_id" required>
                                                <option value="">Pilih Order List</option>
                                                @foreach($orderLists ?? [] as $ol)
                                                    <option value="{{ $ol->id }}"
                                                            data-site-lokasi-id="{{ $ol->lokasi_id }}"
                                                            data-site-lokasi-nama="{{ $ol->lokasi->lokasi_nama ?? 'Unknown' }}"
                                                            data-category="{{ $ol->category }}">
                                                        {{ $ol->nomor_ol }} - {{ $ol->unit_name }} ({{ $ol->lokasi->lokasi_nama ?? 'Unknown' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- PO Source Section -->
                            <div id="po-source-section" class="do-source-section" style="display: none;">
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
                                            <select class="form-control select2" id="purchase_order_id" name="purchase_order_id" required>
                                                <option value="">Pilih Purchase Order</option>
                                                @foreach($purchaseOrders as $po)
                                                    <option value="{{ $po->id }}"
                                                            data-supplier-id="{{ $po->supplier_id }}"
                                                            data-supplier-name="{{ $po->supplier_name }}"
                                                            data-po-lokasi-id="{{ $po->lokasi_id }}"
                                                            data-priority="{{ $po->priority }}">
                                                        {{ $po->nomor_po }} - {{ $po->supplier_name }} ({{ $po->lokasi->lokasi_nama ?? 'Unknown' }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Manual Input Source Section -->
                            <div id="manual-source-section" class="do-source-section" style="display: none;">
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <h6 class="mb-2">
                                            <i data-feather="edit" class="me-1" style="width: 16px; height: 16px;"></i>
                                            Sumber: Manual Input
                                        </h6>
                                        <div class="alert alert-info">
                                            <i data-feather="info" class="me-1" style="width: 16px; height: 16px;"></i>
                                            <strong>Manual Input:</strong> Anda dapat menambahkan item secara manual tanpa tergantung Order List atau Purchase Order.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Header Information -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h6 class="mb-2">
                                        <i data-feather="file" class="me-1" style="width: 16px; height: 16px;"></i>
                                        Informasi Delivery Order
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="nomor_do" class="form-label">
                                                    Nomor DO <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" class="form-control" id="nomor_do" name="nomor_do" value="{{ $doNumber }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="supplier_id" class="form-label">
                                                    Supplier <span class="text-danger" id="supplier_required">*</span>
                                                </label>
                                                <select class="form-control select2" id="supplier_id" name="supplier_id" required>
                                                    <option value="">Pilih Supplier</option>
                                                    @foreach($suppliers as $supplier)
                                                        <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                                                    @endforeach
                                                </select>
                                                <small class="text-muted" id="supplier_note">*Hanya diperlukan untuk DO dari Purchase Order</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Priority and Dates -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h6 class="mb-2">
                                        <i data-feather="calendar" class="me-1" style="width: 16px; height: 16px;"></i>
                                        Priority & Tanggal
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="priority" class="form-label">
                                                    Priority <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-control" id="priority" name="priority" required>
                                                    <option value="">Pilih Priority</option>
                                                    @foreach($priorities as $key => $priority)
                                                        <option value="{{ $key }}">{{ $priority }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="tanggal_do" class="form-label">
                                                    Tanggal DO <span class="text-danger">*</span>
                                                </label>
                                                <input type="date" class="form-control" id="tanggal_do" name="tanggal_do" value="{{ date('Y-m-d') }}" required>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Keterangan and Remarks -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h6 class="mb-2">
                                        <i data-feather="edit-3" class="me-1" style="width: 16px; height: 16px;"></i>
                                        Keterangan & Remarks
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="keterangan" class="form-label">
                                                    Keterangan
                                                </label>
                                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Keterangan tambahan"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="remarks" class="form-label">
                                                    Remarks
                                                </label>
                                                <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Catatan khusus"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Details Preview -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h6 class="mb-2">
                                        <i data-feather="list" class="me-1" style="width: 16px; height: 16px;"></i>
                                        <span id="details-title-ol" class="details-title">Detail Items (akan diisi otomatis dari OL)</span>
                                        <span id="details-title-po" class="details-title" style="display: none;">Detail Items (akan diisi otomatis dari PO)</span>
                                        <span id="details-title-manual" class="details-title" style="display: none;">Detail Items (Input Manual)</span>
                                    </h6>
                                    <div id="ol-details-preview">
                                        <p class="text-muted">Pilih Order List untuk melihat detail items</p>
                                    </div>
                                    <div id="po-details-preview" style="display: none;">
                                        <p class="text-muted">Pilih Purchase Order untuk melihat detail items</p>
                                    </div>
                                    <div id="manual-details-preview" style="display: none;">
                                        <div class="alert alert-info mb-3">
                                            <i data-feather="info" class="me-1" style="width: 16px; height: 16px;"></i>
                                            <strong>Manual Input:</strong> Klik tombol "Tambah Item" di bawah untuk menambahkan item secara manual.
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-sm" id="manual-items-table">
                                                <thead>
                                                    <tr>
                                                        <th width="5%">No</th>
                                                        <th width="25%">Part Number</th>
                                                        <th width="30%">Nama Part</th>
                                                        <th width="15%">Merek</th>
                                                        <th width="15%">Satuan</th>
                                                        <th width="10%">Qty</th>
                                                        <th width="5%">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="manual-items-tbody">
                                                    <!-- Manual items will be added here -->
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="mt-3">
                                            <button type="button" class="btn btn-success btn-sm" id="add-manual-item-btn">
                                                <i data-feather="plus" class="me-1" style="width: 14px; height: 14px;"></i>
                                                Tambah Item
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Location Information -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h6 class="mb-2">
                                        <i data-feather="map" class="me-1" style="width: 16px; height: 16px;"></i>
                                        Informasi Lokasi
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sending_lokasi_id" class="form-label">
                                                    Lokasi Pengirim <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-control select2" id="sending_lokasi_id" name="sending_lokasi_id" required>
                                                    <option value="">Pilih Lokasi Pengirim</option>
                                                    @foreach($locations as $location)
                                                        <option value="{{ $location->id }}"
                                                                {{ old('sending_lokasi_id') == $location->id ? 'selected' : '' }}>
                                                            {{ $location->lokasi_nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="receiving_lokasi_id" class="form-label">
                                                    Lokasi Tujuan <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-control select2" id="receiving_lokasi_id" name="receiving_lokasi_id" required>
                                                    <option value="">Pilih Lokasi Tujuan</option>
                                                    @foreach($locations as $location)
                                                        <option value="{{ $location->id }}"
                                                                {{ old('receiving_lokasi_id') == $location->id ? 'selected' : '' }}>
                                                            {{ $location->lokasi_nama }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <small class="text-muted" id="location-filter-info">
                                                    <i data-feather="info" class="me-1" style="width: 12px; height: 12px;"></i>
                                                    Lokasi tujuan akan difilter otomatis berdasarkan lokasi pengirim yang dipilih
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Shipping Information -->
                            <div class="row mb-3">
                                <div class="col-12">
                                    <h6 class="mb-2">
                                        <i data-feather="truck" class="me-1" style="width: 16px; height: 16px;"></i>
                                        Informasi Pengiriman
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="jalur_pengiriman" class="form-label">
                                                    Jalur Pengiriman
                                                </label>
                                                <select class="form-control select2" id="jalur_pengiriman" name="jalur_pengiriman">
                                                    <option value="">Pilih Jalur Pengiriman</option>
                                                    @foreach(\App\Models\DeliveryOrder::getJalurPengirimanLabels() as $value => $label)
                                                        <option value="{{ $value }}" {{ old('jalur_pengiriman') == $value ? 'selected' : '' }}>
                                                            {{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="jasa_pengiriman" class="form-label">
                                                    Jasa Pengiriman
                                                </label>
                                                <input type="text" class="form-control" id="jasa_pengiriman" name="jasa_pengiriman"
                                                       value="{{ old('jasa_pengiriman') }}" placeholder="Contoh: JNE, TIKI, SiCepat, dll">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="row mb-3">
                                <div class="col-12 text-left">
                                    {{-- <button type="submit" class="btn btn-secondary me-2" name="action_type" value="save">
                                        <i data-feather="save" class="me-1" style="width: 16px; height: 16px;"></i>
                                        Simpan DO
                                    </button> --}}
                                    <button type="submit" class="btn btn-primary me-2" name="action_type" value="submit">
                                        <i data-feather="send" class="me-1" style="width: 16px; height: 16px;"></i>
                                        Submit Delivery Order
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@push('scripts')
<script src="{{ asset("assets/offline/select2.min.js") }}"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: function() {
            return $(this).data('placeholder') || 'Pilih opsi...';
        }
    });

    // Location validation: Lokasi pengirim tidak boleh sama dengan lokasi tujuan
    function validateLocations() {
        var sendingLocation = $('#sending_lokasi_id').val();
        var receivingLocation = $('#receiving_lokasi_id').val();
        var totalLocations = @json($locations->count());

        // Remove existing error styling
        $('#sending_lokasi_id, #receiving_lokasi_id').removeClass('is-invalid');
        $('.location-error-message').remove();

        // If only one location available, allow same location for sending and receiving
        if (totalLocations === 1) {
            return true;
        }

        if (sendingLocation && receivingLocation && sendingLocation === receivingLocation) {
            // Add error styling
            $('#receiving_lokasi_id').addClass('is-invalid');

            // Add error message
            $('#receiving_lokasi_id').after('<div class="invalid-feedback location-error-message">Lokasi tujuan tidak boleh sama dengan lokasi pengirim</div>');

            return false;
        }

        return true;
    }

    // Dynamic location filtering: Filter receiving location based on sending location
    $('#sending_lokasi_id').on('change', function() {
        var selectedSendingLocation = $(this).val();
        var receivingLocationSelect = $('#receiving_lokasi_id');
        var currentReceivingLocation = receivingLocationSelect.val();

        // Reset receiving location select
        receivingLocationSelect.empty();
        receivingLocationSelect.append('<option value="">Pilih Lokasi Tujuan</option>');

        // Count total available locations
        var totalLocations = @json($locations->count());
        var availableLocations = 0;

        // Add all locations except the selected sending location
        @foreach($locations as $location)
            if ('{{ $location->id }}' !== selectedSendingLocation) {
                receivingLocationSelect.append('<option value="{{ $location->id }}">{{ $location->lokasi_nama }}</option>');
                availableLocations++;
            }
        @endforeach

        // If only one location available and user selected it as sending location,
        // allow the same location as receiving location to prevent empty dropdown
        if (totalLocations === 1 && availableLocations === 0) {
            @foreach($locations as $location)
                receivingLocationSelect.append('<option value="{{ $location->id }}">{{ $location->lokasi_nama }}</option>');
            @endforeach
            // Show warning message
            $('#location-filter-info').html('<i data-feather="alert-triangle" class="me-1" style="width: 12px; height: 12px;"></i>Peringatan: Lokasi pengirim dan tujuan sama karena hanya ada 1 lokasi yang dapat diakses');
        }

        // If current receiving location is the same as sending location, clear it
        if (currentReceivingLocation === selectedSendingLocation) {
            receivingLocationSelect.val('');
        } else if (currentReceivingLocation) {
            // Try to maintain current selection if it's still valid
            receivingLocationSelect.val(currentReceivingLocation);
        }

        // Trigger change event to update Select2
        receivingLocationSelect.trigger('change');

        // Validate locations
        validateLocations();
    });

    // Validate locations on change
    $('#receiving_lokasi_id').on('change', function() {
        validateLocations();
    });

    // Initial filtering on page load (if sending location is already selected)
    $(document).ready(function() {
        var initialSendingLocation = $('#sending_lokasi_id').val();
        if (initialSendingLocation) {
            $('#sending_lokasi_id').trigger('change');
        }
    });

    // Handle workflow selection
    $('input[name="do_source"]').on('change', function() {
        var source = $(this).val();

        // Hide all source sections
        $('.do-source-section').hide();

        // Show selected source section
        if (source === 'ol') {
            $('#ol-source-section').show();
            $('#order_list_id').prop('required', true);
            $('#purchase_order_id').prop('required', false);



            // Update details preview
            $('#details-title-ol').show();
            $('#details-title-po').hide();
            $('#ol-details-preview').show();
            $('#po-details-preview').hide();

            // Update supplier field
            $('#supplier_id').prop('required', false);
            $('#supplier_required').hide();
            $('#supplier_note').text('*Tidak diperlukan untuk DO dari Order List');

        } else if (source === 'po') {
            $('#po-source-section').show();
            $('#purchase_order_id').prop('required', true);
            $('#order_list_id').prop('required', false);



            // Update details preview
            $('#details-title-po').show();
            $('#details-title-ol').hide();
            $('#po-details-preview').show();
            $('#ol-details-preview').hide();

            // Update supplier field
            $('#supplier_id').prop('required', true);
            $('#supplier_required').show();
            $('#supplier_note').text('*Hanya diperlukan untuk DO dari Purchase Order');
        } else if (source === 'manual') {
            $('#manual-source-section').show();
            $('#purchase_order_id').prop('required', false);
            $('#order_list_id').prop('required', false);

            // Update details preview
            $('#details-title-manual').show();
            $('#details-title-ol').hide();
            $('#details-title-po').hide();
            $('#manual-details-preview').show();
            $('#ol-details-preview').hide();
            $('#po-details-preview').hide();

            // Update supplier field
            $('#supplier_id').prop('required', false);
            $('#supplier_required').hide();
            $('#supplier_note').text('*Tidak diperlukan untuk DO Manual Input');
        }

        // Clear selections when switching
        $('#order_list_id, #purchase_order_id').val('').trigger('change');
        $('#ol-details-preview').html('<p class="text-muted">Pilih Order List untuk melihat detail items</p>');
        $('#po-details-preview').html('<p class="text-muted">Pilih Purchase Order untuk melihat detail items</p>');
        $('#manual-details-preview').html(`
            <div class="alert alert-info mb-3">
                <i data-feather="info" class="me-1" style="width: 16px; height: 16px;"></i>
                <strong>Manual Input:</strong> Klik tombol "Tambah Item" di bawah untuk menambahkan item secara manual.
            </div>
            <div class="table-responsive">
                <table class="table table-sm" id="manual-items-table">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Part Number</th>
                            <th width="30%">Nama Part</th>
                            <th width="15%">Merek</th>
                            <th width="15%">Satuan</th>
                            <th width="10%">Qty</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody id="manual-items-tbody">
                        <!-- Manual items will be added here -->
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <button type="button" class="btn btn-success btn-sm" id="add-manual-item-btn">
                    <i data-feather="plus" class="me-1" style="width: 14px; height: 14px;"></i>
                    Tambah Item
                </button>
            </div>
        `);
    });

    // Auto-fill supplier and location when PO is selected (compatible with Select2)
    $('#purchase_order_id').on('select2:select', function(e) {
        var data = e.params.data;
        var supplierId = $(this).find('option[value="' + data.id + '"]').data('supplier-id');
        var supplierName = $(this).find('option[value="' + data.id + '"]').data('supplier-name');
        var poPriority = $(this).find('option[value="' + data.id + '"]').data('priority');

        console.log('PO selected:', data.id, 'Supplier ID:', supplierId, 'Priority:', poPriority);

        if (supplierId) {
            $('#supplier_id').val(supplierId).trigger('change');
            loadPODetails(data.id);

            // Auto-fill sending location based on PO location
            var poLocationId = $(this).find('option[value="' + data.id + '"]').data('po-lokasi-id');
            if (poLocationId) {
                $('#sending_lokasi_id').val(poLocationId).trigger('change');
            }

            // Auto-fill receiving location as current user location
            var currentUserLocationId = '{{ Auth::user()->id_lokasi }}';
            if (currentUserLocationId) {
                $('#receiving_lokasi_id').val(currentUserLocationId).trigger('change');
            }

            // Auto-set priority from PO
            if (poPriority) {
                $('#priority').val(poPriority);
                $('#priority').removeClass('auto-selected-urgent auto-selected-normal');
                if (poPriority === 'urgent') {
                    $('#priority').addClass('auto-selected-urgent');
                } else {
                    $('#priority').addClass('auto-selected-normal');
                }
                showAutoPriorityMessage('Priority set to ' + poPriority + ' based on selected Purchase Order');
            }
        } else {
            $('#supplier_id').val('').trigger('change');
            $('#po-details-preview').html('<p class="text-muted">Pilih Purchase Order untuk melihat detail items</p>');
        }
    });

    // Handle PO clear selection
    $('#purchase_order_id').on('select2:clear', function(e) {
        $('#supplier_id').val('').trigger('change');
        $('#po-details-preview').html('<p class="text-muted">Pilih Purchase Order untuk melihat detail items</p>');
    });

    // Handle OL selection
    $('#order_list_id').on('select2:select', function(e) {
        var data = e.params.data;
        var siteLokasiId = $(this).find('option[value="' + data.id + '"]').data('site-lokasi-id');
        var siteLokasiNama = $(this).find('option[value="' + data.id + '"]').data('site-lokasi-nama');
        var olCategory = $(this).find('option[value="' + data.id + '"]').data('category');

        console.log('OL selected:', data.id, 'Site Lokasi:', siteLokasiNama, 'Category:', olCategory);

        // Auto-fill receiving location as site location
        if (siteLokasiId) {
            $('#receiving_lokasi_id').val(siteLokasiId).trigger('change');
        }

        // Auto-fill sending location as HO location
        var hoLokasiId = '{{ Auth::user()->id_lokasi }}';
        if (hoLokasiId) {
            $('#sending_lokasi_id').val(hoLokasiId).trigger('change');
        }

        // Auto-set priority from OL category
        if (olCategory) {
            var priority = (olCategory === 'urgent') ? 'urgent' : 'normal';
            $('#priority').val(priority);
            $('#priority').removeClass('auto-selected-urgent auto-selected-normal');
            if (priority === 'urgent') {
                $('#priority').addClass('auto-selected-urgent');
            } else {
                $('#priority').addClass('auto-selected-normal');
            }
            showAutoPriorityMessage('Priority set to ' + priority + ' based on selected Order List category');
        }

        loadOLDetails(data.id);
    });

    // Handle OL clear selection
    $('#order_list_id').on('select2:clear', function(e) {
        $('#ol-details-preview').html('<p class="text-muted">Pilih Order List untuk melihat detail items</p>');
    });

    function loadOLDetails(olId) {
        if (!olId) {
            $('#ol-details-preview').html('<p class="text-muted">Pilih Order List untuk melihat detail items</p>');
            return;
        }

        console.log('Loading OL details for ID:', olId);

        // Show loading indicator
        $('#ol-details-preview').html('<p class="text-muted"><i class="fas fa-spinner fa-spin"></i> Loading OL details...</p>');

        $.ajax({
            url: '{{ route("delivery-order.ol.details", ":id") }}'.replace(':id', olId),
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                console.log('OL details response:', response);

                if (response.ol && response.details && response.details.length > 0) {
                    var html = '<div class="table-responsive">';
                    html += '<table class="table table-sm" id="ol-items-table">';
                    html += '<thead><tr><th>No</th><th>Part Number</th><th>Nama Part</th><th>Satuan</th><th>Qty Requested</th><th>Qty Remaining</th><th>Qty to Deliver</th><th width="5%">Action</th></tr></thead>';
                    html += '<tbody id="ol-items-tbody">';

                    response.details.forEach(function(detail, index) {
                        var qtyRemaining = detail.qty_remaining || detail.jumlah_permintaan;
                        var defaultValue = qtyRemaining; // Default to remaining qty

                        html += '<tr data-detail-id="' + detail.id + '" data-index="' + index + '">';
                        html += '<td class="row-number">' + (index + 1) + '</td>';
                        html += '<td>' + (detail.nomor_part || '-') + '</td>';
                        html += '<td>' + (detail.nama_part || '-') + '</td>';
                        html += '<td>' + (detail.satuan_name || '-') + '</td>';
                        html += '<td>' + detail.jumlah_permintaan + '</td>';
                        html += '<td>' + qtyRemaining + '</td>';
                        html += '<td><input type="number" class="form-control form-control-sm ol-qty-deliver" name="ol_items[' + index + '][qty_deliver]" value="' + defaultValue + '" min="1" max="' + qtyRemaining + '" style="width: 80px;" data-original-qty="' + qtyRemaining + '">';
                        html += '<input type="hidden" name="ol_items[' + index + '][detail_id]" value="' + detail.id + '"></td>';
                        html += '<td><button type="button" class="btn btn-danger btn-sm remove-ol-item" title="Hapus item"><i data-feather="trash-2" style="width: 14px; height: 14px;"></i></button></td>';
                        html += '</tr>';
                    });

                    html += '</tbody></table>';
                    html += '<div class="mt-2"><small class="text-muted">*Qty to Deliver dapat diubah sesuai kebutuhan (maksimal sesuai Qty Remaining). Klik tombol hapus untuk mengeluarkan item dari DO.</small></div>';
                    html += '</div>';

                    $('#ol-details-preview').html(html);
                    feather.replace(); // Reinitialize feather icons
                } else {
                    $('#ol-details-preview').html('<p class="text-muted">Tidak ada detail items untuk OL ini atau semua item sudah terpenuhi</p>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading OL details:', error);
                $('#ol-details-preview').html('<p class="text-danger">Error loading OL details: ' + error + '</p>');
            }
        });
    }

    function loadPODetails(poId) {
        if (!poId) {
            $('#po-details-preview').html('<p class="text-muted">Pilih Purchase Order untuk melihat detail items</p>');
            return;
        }

        console.log('Loading PO details for ID:', poId);

        // Show loading indicator
        $('#po-details-preview').html('<p class="text-muted"><i class="fas fa-spinner fa-spin"></i> Loading PO details...</p>');

        $.ajax({
            url: '{{ route("delivery-order.po.details", ":id") }}'.replace(':id', poId),
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                console.log('PO details response:', response);
                console.log('PO details response type:', typeof response);
                console.log('PO details response.po:', response.po);
                console.log('PO details response.details:', response.details);
                console.log('PO details response.details type:', typeof response.details);
                console.log('PO details response.details length:', response.details ? response.details.length : 'N/A');
                console.log('PO details response.details isArray:', Array.isArray(response.details));

                if (response && response.po && response.details && Array.isArray(response.details) && response.details.length > 0) {
                    var html = '<div class="table-responsive">';
                    html += '<table class="table table-striped" id="po-items-table">';
                    html += '<thead><tr><th>No</th><th>Part Number</th><th>Nama Part</th><th>Merek</th><th>Satuan</th><th>Qty Ordered</th><th>Qty Remaining</th><th>Qty to Deliver</th><th>Unit Price</th><th>Total Price</th><th width="5%">Action</th></tr></thead>';
                    html += '<tbody id="po-items-tbody">';

                    response.details.forEach(function(detail, index) {
                        html += '<tr data-detail-id="' + detail.id + '" data-index="' + index + '">';
                        html += '<td class="row-number">' + (index + 1) + '</td>';
                        html += '<td>' + (detail.nomor_part || '-') + '</td>';
                        html += '<td>' + (detail.nama_part || '-') + '</td>';
                        html += '<td>' + (detail.nama_merek || '-') + '</td>';
                        html += '<td>' + (detail.satuan_name || '-') + '</td>';
                        html += '<td>' + detail.qty_ordered + '</td>';
                        html += '<td>' + detail.qty_remaining + '</td>';
                        html += '<td><input type="number" class="form-control form-control-sm po-qty-deliver" name="po_items[' + index + '][qty_deliver]" value="' + detail.qty_remaining + '" min="1" max="' + detail.qty_remaining + '" style="width: 80px;" data-original-qty="' + detail.qty_remaining + '">';
                        html += '<input type="hidden" name="po_items[' + index + '][detail_id]" value="' + detail.id + '"></td>';
                        html += '<td>' + formatCurrency(detail.unit_price) + '</td>';
                        html += '<td>' + formatCurrency(detail.total_price) + '</td>';
                        html += '<td><button type="button" class="btn btn-danger btn-sm remove-po-item" title="Hapus item"><i data-feather="trash-2" style="width: 14px; height: 14px;"></i></button></td>';
                        html += '</tr>';
                    });

                    html += '</tbody></table>';
                    html += '<div class="mt-2"><small class="text-muted">*Qty to Deliver dapat diubah sesuai kebutuhan (maksimal sesuai Qty Remaining). Klik tombol hapus untuk mengeluarkan item dari DO.</small></div>';
                    html += '<div class="mt-2"><strong>Total Amount: ' + formatCurrency(response.po.total_amount) + '</strong></div>';
                    html += '</div>';

                    $('#po-details-preview').html(html);
                    feather.replace(); // Reinitialize feather icons
                } else {
                    $('#po-details-preview').html('<p class="text-muted">Tidak ada detail items untuk PO ini</p>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading PO details:', error);
                $('#po-details-preview').html('<p class="text-danger">Error loading PO details: ' + error + '</p>');
            }
        });
    }

    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(amount);
    }

    // Auto-priority message functions
    function showAutoPriorityMessage(message) {
        // Remove existing message
        $('.auto-priority-message').remove();

        // Create new message
        var messageDiv = $('<div class="alert alert-info alert-sm auto-priority-message mt-2">' +
            '<i data-feather="info" class="me-1" style="width: 14px; height: 14px;"></i>' +
            message +
            '</div>');

        // Insert after priority select
        var prioritySelect = $('#priority');
        if (prioritySelect && prioritySelect.parentNode) {
            prioritySelect.parent().append(messageDiv);
        }

        // Auto-hide message after 5 seconds
        setTimeout(function() {
            $('.auto-priority-message').fadeOut();
        }, 5000);
    }

    // Add event listener for priority select to allow manual override
    $('#priority').on('change', function() {
        // Remove auto-priority message and styling when user manually changes priority
        $('.auto-priority-message').remove();
        $(this).removeClass('auto-selected-urgent auto-selected-normal');
    });

    // Handle form submission with confirmation for submit button
    $('#do-form').on('submit', function(e) {
        var submitter = e.submitter;
        if (submitter && submitter.name === 'action_type' && submitter.value === 'submit') {
            // This is the submit button, show confirmation
            e.preventDefault();

            // Validate form first
            var selectedSource = $('input[name="do_source"]:checked').val();
            var missingFields = [];

            // Common required fields
            var commonRequiredFields = ['nomor_do', 'priority', 'tanggal_do', 'sending_lokasi_id', 'receiving_lokasi_id'];

            commonRequiredFields.forEach(function(fieldName) {
                var field = $('#' + fieldName);
                if (field.length && field.prop('required') && !field.val()) {
                    missingFields.push(fieldName);
                }
            });

            // Workflow-specific validation
            if (selectedSource === 'ol') {
                if (!$('#order_list_id').val()) {
                    missingFields.push('order_list_id');
                }
            } else if (selectedSource === 'po') {
                if (!$('#purchase_order_id').val()) {
                    missingFields.push('purchase_order_id');
                }
                if (!$('#supplier_id').val()) {
                    missingFields.push('supplier_id');
                }
            } else if (selectedSource === 'manual') {
                // Check if at least one manual item is added
                if ($('#manual-items-tbody tr').length === 0) {
                    missingFields.push('manual_items');
                } else {
                    // Validate each manual item
                    $('#manual-items-tbody tr').each(function(index) {
                        var sparepart = $(this).find('.manual-sparepart-select').val();
                        var merek = $(this).find('.manual-merek-select').val();
                        var satuan = $(this).find('.manual-satuan-select').val();
                        var qty = $(this).find('.manual-qty').val();

                        if (!sparepart) {
                            missingFields.push('manual_items[' + index + '][sparepart_id]');
                        }
                        if (!merek) {
                            missingFields.push('manual_items[' + index + '][merek_id]');
                        }
                        if (!satuan) {
                            missingFields.push('manual_items[' + index + '][satuan_id]');
                        }
                        if (!qty || qty <= 0) {
                            missingFields.push('manual_items[' + index + '][qty]');
                        }
                    });
                }
            }

            if (missingFields.length > 0) {
                console.error('Missing required fields:', missingFields);
                Swal.fire({
                    title: 'Perhatian!',
                    html: `
                        <div class="text-left">
                            <p>Mohon lengkapi field berikut:</p>
                            <ul class="text-left">
                                ${missingFields.map(field => `<li>${field}</li>`).join('')}
                            </ul>
                        </div>
                    `,
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            // Validate locations
            if (!validateLocations()) {
                var totalLocations = @json($locations->count());
                var errorMessage = totalLocations === 1 ?
                    'Tidak ada lokasi tujuan yang tersedia. Silakan hubungi administrator untuk menambahkan akses lokasi.' :
                    'Lokasi tujuan tidak boleh sama dengan lokasi pengirim';

                Swal.fire({
                    title: 'Perhatian!',
                    text: errorMessage,
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            // Show confirmation for submit
            Swal.fire({
                title: 'Konfirmasi Submit Delivery Order',
                text: 'Apakah Anda yakin ingin submit Delivery Order ini? DO akan langsung berstatus Delivered.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Submit!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit the form
                    $('#do-form')[0].submit();
                }
            });
        }
        // For save button, let it submit normally
    });

    // Handle manual item addition
    $(document).on('click', '#add-manual-item-btn', function() {
        var itemIndex = $('#manual-items-tbody tr').length;

        // Create hidden form fields for the item
        var hiddenFields = `
            <input type="hidden" name="manual_items[${itemIndex}][sparepart_id]" class="manual-sparepart-id">
            <input type="hidden" name="manual_items[${itemIndex}][qty]" class="manual-qty-input">
            <input type="hidden" name="manual_items[${itemIndex}][merek_id]" class="manual-merek-id">
            <input type="hidden" name="manual_items[${itemIndex}][satuan_id]" class="manual-satuan-id">
        `;

        // Add hidden fields to form
        $('#do-form').append(hiddenFields);

        // Create table row
        var rowHtml = `
            <tr data-index="${itemIndex}">
                <td>${itemIndex + 1}</td>
                <td>
                    <select class="form-control form-control-sm manual-sparepart-select" style="width: 100%;">
                        <option value="">Pilih Sparepart</option>
                        @foreach(\App\Models\Sparepart::orderBy('nomor_part')->get() as $sparepart)
                            <option value="{{ $sparepart->id }}"
                                    data-part-number="{{ $sparepart->nomor_part }}"
                                    data-name="{{ $sparepart->nama_part }}">
                                {{ $sparepart->nomor_part }} - {{ $sparepart->nama_part }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td class="manual-part-name">-</td>
                <td>
                    <select class="form-control form-control-sm manual-merek-select" style="width: 100%;" required>
                        <option value="">Pilih Merek</option>
                        @foreach(\App\Models\MasterMerek::orderBy('nama_merek')->get() as $merek)
                            <option value="{{ $merek->id }}">{{ $merek->nama_merek }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select class="form-control form-control-sm manual-satuan-select" style="width: 100%;" required>
                        <option value="">Pilih Satuan</option>
                        @foreach(\App\Models\MasterSatuan::orderBy('nama_satuan')->get() as $satuan)
                            <option value="{{ $satuan->id }}">{{ $satuan->nama_satuan }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm manual-qty" min="1" style="width: 80px;" required>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-manual-item">
                        <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                    </button>
                </td>
            </tr>
        `;

        $('#manual-items-tbody').append(rowHtml);

        // Initialize Select2 for new item
        $('#manual-items-tbody tr:last-child .manual-sparepart-select').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });

        // Initialize Feather icons
        feather.replace();
    });

    // Handle manual item removal
    $(document).on('click', '.remove-manual-item', function() {
        var row = $(this).closest('tr');
        var index = row.data('index');

        // Remove hidden fields
        $('input[name="manual_items[' + index + '][sparepart_id]"]').remove();
        $('input[name="manual_items[' + index + '][qty]"]').remove();
        $('input[name="manual_items[' + index + '][merek_id]"]').remove();
        $('input[name="manual_items[' + index + '][satuan_id]"]').remove();

        // Remove table row
        row.remove();

        // Reindex remaining rows
        $('#manual-items-tbody tr').each(function(newIndex) {
            $(this).attr('data-index', newIndex);
            $(this).find('td:first').text(newIndex + 1);

            // Update hidden field names
            var oldIndex = $(this).data('index');
            if (oldIndex !== newIndex) {
                $('input[name="manual_items[' + oldIndex + '][sparepart_id]"]').attr('name', 'manual_items[' + newIndex + '][sparepart_id]');
                $('input[name="manual_items[' + oldIndex + '][qty]"]').attr('name', 'manual_items[' + newIndex + '][qty]');
                $('input[name="manual_items[' + oldIndex + '][merek_id]"]').attr('name', 'manual_items[' + newIndex + '][merek_id]');
                $('input[name="manual_items[' + oldIndex + '][satuan_id]"]').attr('name', 'manual_items[' + newIndex + '][satuan_id]');
            }
        });


    });

    // Handle sparepart selection for manual items
    $(document).on('change', '.manual-sparepart-select', function() {
        var selectedOption = $(this).find('option:selected');
        var row = $(this).closest('tr');
        var index = row.data('index');

        if (selectedOption.val()) {
            var partNumber = selectedOption.data('part-number');
            var partName = selectedOption.data('name');

            // Update table cell
            row.find('.manual-part-name').text(partName);

            // Update hidden field
            $('input[name="manual_items[' + index + '][sparepart_id]"]').val(selectedOption.val());
        } else {
            // Clear table cell
            row.find('.manual-part-name').text('-');

            // Clear hidden field
            $('input[name="manual_items[' + index + '][sparepart_id]"]').val('');
        }
    });

    // Handle merek selection for manual items
    $(document).on('change', '.manual-merek-select', function() {
        var row = $(this).closest('tr');
        var index = row.data('index');
        var merekId = $(this).val();

        // Update hidden field
        $('input[name="manual_items[' + index + '][merek_id]"]').val(merekId);
    });

    // Handle satuan selection for manual items
    $(document).on('change', '.manual-satuan-select', function() {
        var row = $(this).closest('tr');
        var index = row.data('index');
        var satuanId = $(this).val();

        // Update hidden field
        $('input[name="manual_items[' + index + '][satuan_id]"]').val(satuanId);
    });

    // Handle quantity input for manual items
    $(document).on('input', '.manual-qty', function() {
        var row = $(this).closest('tr');
        var index = row.data('index');
        var qty = parseFloat($(this).val()) || 0;

        // Update hidden field
        $('input[name="manual_items[' + index + '][qty]"]').val(qty);
    });

    // Handle remove OL item
    $(document).on('click', '.remove-ol-item', function() {
        var row = $(this).closest('tr');
        var table = $('#ol-items-table');
        var tbody = $('#ol-items-tbody');

        // Remove the row
        row.remove();

        // Reindex remaining rows
        reindexOLItems();

        // Check if no items left
        if (tbody.find('tr').length === 0) {
            $('#ol-details-preview').html('<p class="text-muted">Tidak ada item yang dipilih untuk DO. Silakan pilih Order List lagi.</p>');
        }

        // Reinitialize feather icons
        feather.replace();
    });

    // Handle remove PO item
    $(document).on('click', '.remove-po-item', function() {
        var row = $(this).closest('tr');
        var table = $('#po-items-table');
        var tbody = $('#po-items-tbody');

        // Remove the row
        row.remove();

        // Reindex remaining rows
        reindexPOItems();

        // Check if no items left
        if (tbody.find('tr').length === 0) {
            $('#po-details-preview').html('<p class="text-muted">Tidak ada item yang dipilih untuk DO. Silakan pilih Purchase Order lagi.</p>');
        }

        // Reinitialize feather icons
        feather.replace();
    });

    // Function to reindex OL items
    function reindexOLItems() {
        $('#ol-items-tbody tr').each(function(newIndex) {
            var row = $(this);
            var oldIndex = row.data('index');

            // Update row number
            row.find('.row-number').text(newIndex + 1);

            // Update data-index
            row.attr('data-index', newIndex);

            // Update input names
            row.find('input[name^="ol_items[' + oldIndex + ']"]').each(function() {
                var input = $(this);
                var name = input.attr('name');
                var newName = name.replace('ol_items[' + oldIndex + ']', 'ol_items[' + newIndex + ']');
                input.attr('name', newName);
            });
        });
    }

    // Function to reindex PO items
    function reindexPOItems() {
        $('#po-items-tbody tr').each(function(newIndex) {
            var row = $(this);
            var oldIndex = row.data('index');

            // Update row number
            row.find('.row-number').text(newIndex + 1);

            // Update data-index
            row.attr('data-index', newIndex);

            // Update input names
            row.find('input[name^="po_items[' + oldIndex + ']"]').each(function() {
                var input = $(this);
                var name = input.attr('name');
                var newName = name.replace('po_items[' + oldIndex + ']', 'po_items[' + newIndex + ']');
                input.attr('name', newName);
            });
        });
    }

    // Initialize supplier field based on default selection (OL)
    $('#supplier_id').prop('required', false);
    $('#supplier_required').hide();

    // Initialize required fields based on default selection (OL)
    $('#purchase_order_id').prop('required', false);
});
</script>
@endpush
