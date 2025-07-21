@extends('layouts.admin')

@section('title', 'Buat Delivery Order')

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
                                        <select class="form-control" id="purchase_order_id" name="purchase_order_id" required>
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

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                                        <select class="form-control" id="supplier_id" name="supplier_id" required>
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

                            <div class="row">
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

                            <div class="row">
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
<script>
$(document).ready(function() {
    // Auto-fill supplier when PO is selected
    $('#purchase_order_id').change(function() {
        var selectedOption = $(this).find('option:selected');
        var supplierId = selectedOption.data('supplier-id');
        var supplierName = selectedOption.data('supplier-name');
        
        if (supplierId) {
            $('#supplier_id').val(supplierId);
            loadPODetails($(this).val());
        } else {
            $('#supplier_id').val('');
            $('#po-details-preview').html('<p class="text-muted">Pilih Purchase Order untuk melihat detail items</p>');
        }
    });

    function loadPODetails(poId) {
        if (!poId) return;
        
        $.ajax({
            url: '{{ route("delivery-order.po.details", ":id") }}'.replace(':id', poId),
            type: 'GET',
            success: function(response) {
                if (response.po && response.details) {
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
                    $('#po-details-preview').html('<p class="text-muted">Tidak ada detail items</p>');
                }
            },
            error: function() {
                $('#po-details-preview').html('<p class="text-danger">Error loading PO details</p>');
            }
        });
    }

    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(amount);
    }
});
</script>
@endpush 