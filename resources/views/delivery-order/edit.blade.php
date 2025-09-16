@extends('layouts.admin')

@section('title', 'Edit Delivery Order')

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
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Delivery Order - {{ $deliveryOrder->nomor_do }}</h4>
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

                <form action="{{ route('delivery-order.update', $deliveryOrder) }}" method="POST" id="do-form">
                    @csrf
                    @method('PUT')
                    
                    <!-- Workflow Information (Read-only) -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="info" class="me-1" style="width: 16px; height: 16px;"></i>
                                Informasi Sumber Delivery Order
                            </h6>
                            <div class="alert alert-info">
                                @if($deliveryOrder->order_list_id)
                                    <strong>Sumber: Order List</strong><br>
                                    <small>Order List: {{ $deliveryOrder->orderList->nomor_ol ?? 'N/A' }} - {{ $deliveryOrder->orderList->unit_name ?? 'N/A' }}</small>
                                @elseif($deliveryOrder->purchase_order_id)
                                    <strong>Sumber: Purchase Order</strong><br>
                                    <small>Purchase Order: {{ $deliveryOrder->purchaseOrder->nomor_po ?? 'N/A' }} - {{ $deliveryOrder->purchaseOrder->supplier_name ?? 'N/A' }}</small>
                                @elseif(!$deliveryOrder->order_list_id && !$deliveryOrder->purchase_order_id)
                                    <strong>Sumber: Manual Input</strong><br>
                                    <small>Item ditambahkan secara manual</small>
                                @else
                                    <strong>Sumber: Tidak diketahui</strong>
                                @endif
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
                                        <input type="text" class="form-control" id="nomor_do" name="nomor_do" value="{{ $deliveryOrder->nomor_do }}" required>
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
                                                <option value="{{ $supplier->id }}" {{ $deliveryOrder->supplier_id == $supplier->id ? 'selected' : '' }}>
                                                    {{ $supplier->nama_supplier }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted" id="supplier_note">
                                            @if($deliveryOrder->order_list_id)
                                                *Tidak diperlukan untuk DO dari Order List
                                            @elseif(!$deliveryOrder->order_list_id && !$deliveryOrder->purchase_order_id)
                                                *Tidak diperlukan untuk DO Manual Input
                                            @else
                                                *Hanya diperlukan untuk DO dari Purchase Order
                                            @endif
                                        </small>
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
                                                <option value="{{ $key }}" {{ $deliveryOrder->priority == $key ? 'selected' : '' }}>
                                                    {{ $priority }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="tanggal_do" class="form-label">
                                            Tanggal DO <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" class="form-control" id="tanggal_do" name="tanggal_do" value="{{ $deliveryOrder->tanggal_do ? $deliveryOrder->tanggal_do->format('Y-m-d') : '' }}" required>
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
                                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Keterangan tambahan">{{ $deliveryOrder->keterangan }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="remarks" class="form-label">
                                            Remarks
                                        </label>
                                        <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Catatan khusus">{{ $deliveryOrder->remarks }}</textarea>
                                    </div>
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
                                            @foreach($locations ?? [] as $location)
                                                <option value="{{ $location->id }}" {{ $deliveryOrder->sending_lokasi_id == $location->id ? 'selected' : '' }}>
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
                                            @foreach($locations ?? [] as $location)
                                                <option value="{{ $location->id }}" {{ $deliveryOrder->receiving_lokasi_id == $location->id ? 'selected' : '' }}>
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
                                                <option value="{{ $value }}" {{ $deliveryOrder->jalur_pengiriman == $value ? 'selected' : '' }}>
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
                                               value="{{ $deliveryOrder->jasa_pengiriman }}" placeholder="Contoh: JNE, TIKI, SiCepat, dll">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Items Details Editable -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="list" class="me-1" style="width: 16px; height: 16px;"></i>
                                Detail Items
                            </h6>
                            <div class="alert alert-info mb-3">
                                <i data-feather="info" class="me-1" style="width: 16px; height: 16px;"></i>
                                <strong>Catatan:</strong> Anda dapat mengubah quantity yang akan di-deliver. Informasi harga tersedia di Purchase Order terkait.
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped" id="do-items-table">
                                    <thead>
                                        <tr>
                                            <th width="8%">No</th>
                                            <th width="20%">Part Number</th>
                                            <th width="25%">Nama Part</th>
                                            <th width="15%">Merek</th>
                                            <th width="12%">Satuan</th>
                                            <th width="15%">Qty Ordered</th>
                                            <th width="5%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($deliveryOrder->details as $index => $detail)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="details[{{ $index }}][nomor_part]" value="{{ $detail->nomor_part }}" required>
                                                <input type="hidden" name="details[{{ $index }}][id]" value="{{ $detail->id }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="details[{{ $index }}][nama_part]" value="{{ $detail->nama_part }}" required>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="details[{{ $index }}][nama_merek]" value="{{ $detail->nama_merek }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="details[{{ $index }}][satuan_name]" value="{{ $detail->satuan->nama_satuan ?? '-' }}" readonly>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm qty-ordered" name="details[{{ $index }}][qty_ordered]" value="{{ $detail->qty_ordered }}" min="1" required>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm" onclick="removeItemRow(this)">
                                                    <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada detail items</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">
                                <button type="button" class="btn btn-primary btn-sm" onclick="addNewItem()">
                                    <i data-feather="plus" style="width: 14px; height: 14px;"></i> Tambah Item
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            {{-- <button type="submit" class="btn btn-secondary me-2" name="action_type" value="update">
                                <i data-feather="save"></i> Simpan DO
                            </button> --}}
                            <button type="submit" class="btn btn-primary" name="action_type" value="submit">
                                <i data-feather="send"></i> Submit DO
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

    // Set supplier field based on DO source
    var doSource = '{{ $deliveryOrder->order_list_id ? "ol" : ($deliveryOrder->purchase_order_id ? "po" : "manual") }}';
    if (doSource === 'ol') {
        $('#supplier_id').prop('required', false);
        $('#supplier_required').hide();
        $('#supplier_note').text('*Tidak diperlukan untuk DO dari Order List');
    } else if (doSource === 'manual') {
        $('#supplier_id').prop('required', false);
        $('#supplier_required').hide();
        $('#supplier_note').text('*Tidak diperlukan untuk DO Manual Input');
    } else {
        $('#supplier_id').prop('required', true);
        $('#supplier_required').show();
        $('#supplier_note').text('*Hanya diperlukan untuk DO dari Purchase Order');
    }

    // Location validation: Lokasi pengirim tidak boleh sama dengan lokasi tujuan
    function validateLocations() {
        var sendingLocation = $('#sending_lokasi_id').val();
        var receivingLocation = $('#receiving_lokasi_id').val();
        
        // Remove existing error styling
        $('#sending_lokasi_id, #receiving_lokasi_id').removeClass('is-invalid');
        $('.location-error-message').remove();
        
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
        
        // Add all locations except the selected sending location
        @foreach($locations ?? [] as $location)
            if ('{{ $location->id }}' !== selectedSendingLocation) {
                receivingLocationSelect.append('<option value="{{ $location->id }}">{{ $location->lokasi_nama }}</option>');
            }
        @endforeach
        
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

    // Form validation
    $('#do-form').submit(function() {
        // Validate locations before submit
        if (!validateLocations()) {
            alert('Lokasi tujuan tidak boleh sama dengan lokasi pengirim');
            return false;
        }
        return true;
    });

    // Initialize row numbers
    updateRowNumbers();
});

// No pricing calculation needed for DO

// Add new item row
function addNewItem() {
    const tableBody = document.querySelector('#do-items-table tbody');
    const rowCount = tableBody.querySelectorAll('tr').length;
    const newIndex = rowCount;
    
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td>${rowCount + 1}</td>
        <td>
            <input type="text" class="form-control form-control-sm" name="details[${newIndex}][nomor_part]" required>
            <input type="hidden" name="details[${newIndex}][id]" value="">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="details[${newIndex}][nama_part]" required>
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="details[${newIndex}][nama_merek]">
        </td>
        <td>
            <input type="text" class="form-control form-control-sm" name="details[${newIndex}][satuan_name]" value="PCS" readonly>
        </td>
        <td>
            <input type="number" class="form-control form-control-sm qty-ordered" name="details[${newIndex}][qty_ordered]" value="1" min="1" required>
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItemRow(this)">
                <i data-feather="trash-2" style="width: 14px; height: 14px;"></i>
            </button>
        </td>
    `;
    
    tableBody.appendChild(newRow);
    updateRowNumbers();
    
    // Reinitialize feather icons for the new row
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
}

// Remove item row
function removeItemRow(button) {
    const row = button.closest('tr');
    const tableBody = document.querySelector('#do-items-table tbody');
    
    if (tableBody.querySelectorAll('tr').length > 1) {
        row.remove();
        updateRowNumbers();
    } else {
        alert('Minimal harus ada 1 item');
    }
}

// Update row numbers
function updateRowNumbers() {
    const tableBody = document.querySelector('#do-items-table tbody');
    const rows = tableBody.querySelectorAll('tr');
    
    rows.forEach((row, index) => {
        row.querySelector('td:first-child').textContent = index + 1;
    });
}
</script>
@endpush 