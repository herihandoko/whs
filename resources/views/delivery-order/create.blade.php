@extends('layouts.admin')

@section('title', 'Buat Delivery Order')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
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
                            
                            <!-- Header Information -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nomor_do">Nomor DO <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="nomor_do" name="nomor_do" value="{{ $doNumber }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="purchase_order_id">Purchase Order <span class="text-danger">*</span></label>
                                        <select class="form-control select2" id="purchase_order_id" name="purchase_order_id" required>
                                            <option value="">Pilih Purchase Order</option>
                                            @foreach($purchaseOrders as $po)
                                                <option value="{{ $po->id }}" data-supplier-id="{{ $po->supplier_id }}" data-supplier-name="{{ $po->supplier_name }}">
                                                    {{ $po->nomor_po }} - {{ $po->supplier_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-1">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                                        <select class="form-control select2" id="supplier_id" name="supplier_id" required>
                                            <option value="">Pilih Supplier</option>
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="priority">Priority <span class="text-danger">*</span></label>
                                        <select class="form-control" id="priority" name="priority" required>
                                            <option value="">Pilih Priority</option>
                                            @foreach($priorities as $key => $priority)
                                                <option value="{{ $key }}">{{ $priority }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-1">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tanggal_do">Tanggal DO <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="tanggal_do" name="tanggal_do" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tanggal_estimasi_tiba">Estimasi Tiba <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="tanggal_estimasi_tiba" name="tanggal_estimasi_tiba" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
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

                            <!-- PO Details Preview -->
                            <div class="row mt-2">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title">Detail Items (akan diisi otomatis dari PO)</h5>
                                        </div>
                                        <div class="card-body">
                                            <div id="po-details-preview">
                                                <p class="text-muted">Pilih Purchase Order untuk melihat detail items</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan DO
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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

    // Auto-fill supplier when PO is selected (compatible with Select2)
    $('#purchase_order_id').on('select2:select', function(e) {
        var data = e.params.data;
        var supplierId = $(this).find('option[value="' + data.id + '"]').data('supplier-id');
        var supplierName = $(this).find('option[value="' + data.id + '"]').data('supplier-name');
        
        console.log('PO selected:', data.id, 'Supplier ID:', supplierId);
        
        if (supplierId) {
            $('#supplier_id').val(supplierId).trigger('change');
            loadPODetails(data.id);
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
                
                if (response.po && response.details && response.details.length > 0) {
                    var html = '<div class="table-responsive">';
                    html += '<table class="table table-striped">';
                    html += '<thead><tr><th>No</th><th>Part Number</th><th>Nama Part</th><th>Merek</th><th>Satuan</th><th>Qty Ordered</th><th>Unit Price</th><th>Total Price</th></tr></thead>';
                    html += '<tbody>';
                    
                    response.details.forEach(function(detail, index) {
                        html += '<tr>';
                        html += '<td>' + (index + 1) + '</td>';
                        html += '<td>' + (detail.nomor_part || '-') + '</td>';
                        html += '<td>' + (detail.nama_part || '-') + '</td>';
                        html += '<td>' + (detail.nama_merek || '-') + '</td>';
                        html += '<td>' + (detail.satuan_name || '-') + '</td>';
                        html += '<td>' + detail.qty_ordered + '</td>';
                        html += '<td>' + formatCurrency(detail.unit_price) + '</td>';
                        html += '<td>' + formatCurrency(detail.total_price) + '</td>';
                        html += '</tr>';
                    });
                    
                    html += '</tbody></table>';
                    html += '<div class="mt-2"><strong>Total Amount: ' + formatCurrency(response.po.total_amount) + '</strong></div>';
                    html += '</div>';
                    
                    $('#po-details-preview').html(html);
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

    // Debug form submission
    $('#do-form').on('submit', function(e) {
        console.log('Form submitting...');
        console.log('Form data:', $(this).serialize());
        
        // Check if all required fields are filled
        var requiredFields = $(this).find('[required]');
        var missingFields = [];
        
        requiredFields.each(function() {
            if (!$(this).val()) {
                missingFields.push($(this).attr('name'));
            }
        });
        
        if (missingFields.length > 0) {
            console.error('Missing required fields:', missingFields);
            alert('Please fill all required fields: ' + missingFields.join(', '));
            e.preventDefault();
            return false;
        }
        
        console.log('Form validation passed, submitting...');
    });
});
</script>
@endpush 