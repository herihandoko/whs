@extends('layouts.admin')

@section('title', 'Buat Goods Receipt')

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
                    
                    <!-- Header Information -->
                    <div class="row mt-1">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="delivery_order_id">Delivery Order <span class="text-danger">*</span></label>
                                <select class="form-control" id="delivery_order_id" name="delivery_order_id" required>
                                    <option value="">Pilih Delivery Order</option>
                                    @foreach($deliveryOrders as $do)
                                        <option value="{{ $do->id }}" 
                                                data-po="{{ $do->purchaseOrder->nomor_po ?? '-' }}"
                                                data-supplier="{{ $do->supplier_name }}"
                                                data-supplier-id="{{ $do->supplier_id }}">
                                            {{ $do->nomor_do }} - {{ $do->supplier_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Pilih DO yang sudah delivered dan belum memiliki GR</small>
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
                                <label for="tanggal_gr">Tanggal GR <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_gr" name="tanggal_gr" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggal_penerimaan">Tanggal Penerimaan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_penerimaan" name="tanggal_penerimaan" value="{{ date('Y-m-d') }}" required>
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

                    <!-- DO Details Preview -->
                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Detail Items dari DO (akan otomatis terisi)</h5>
                                </div>
                                <div class="card-body">
                                    <div id="do-details-container">
                                        <div class="text-center text-muted">
                                            <i class="fas fa-info-circle"></i> Pilih Delivery Order untuk melihat detail items
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-2">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan GR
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
<script>
$(document).ready(function() {
    // Load DO details when DO is selected
    $('#delivery_order_id').change(function() {
        var doId = $(this).val();
        if (doId) {
            loadDODetails(doId);
        } else {
            $('#do-details-container').html('<div class="text-center text-muted"><i class="fas fa-info-circle"></i> Pilih Delivery Order untuk melihat detail items</div>');
        }
    });

    // Form validation
    $('#gr-form').submit(function() {
        var tanggalGR = $('#tanggal_gr').val();
        var tanggalPenerimaan = $('#tanggal_penerimaan').val();
        
        if (tanggalGR && tanggalPenerimaan && tanggalPenerimaan < tanggalGR) {
            alert('Tanggal penerimaan tidak boleh lebih awal dari tanggal GR');
            return false;
        }
        
        return true;
    });
});

function loadDODetails(doId) {
    $.ajax({
        url: '{{ route("goods-receipt.do.details", ":id") }}'.replace(':id', doId),
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                displayDODetails(response.data);
            }
        },
        error: function() {
            $('#do-details-container').html('<div class="text-center text-danger"><i class="fas fa-exclamation-triangle"></i> Error loading DO details</div>');
        }
    });
}

function displayDODetails(doData) {
    var html = '<div class="table-responsive">';
    html += '<table class="table table-striped">';
    html += '<thead><tr>';
    html += '<th>No</th>';
    html += '<th>Part Number</th>';
    html += '<th>Nama Part</th>';
    html += '<th>Merek</th>';
    html += '<th>Satuan</th>';
    html += '<th>Qty Ordered</th>';
    html += '<th>Qty Delivered</th>';
    html += '<th>Qty Received</th>';
    html += '<th>Unit Price</th>';
    html += '<th>Total Price</th>';
    html += '</tr></thead>';
    html += '<tbody>';
    
    if (doData.details && doData.details.length > 0) {
        doData.details.forEach(function(detail, index) {
            html += '<tr>';
            html += '<td>' + (index + 1) + '</td>';
            html += '<td>' + (detail.nomor_part || '-') + '</td>';
            html += '<td>' + (detail.nama_part || '-') + '</td>';
            html += '<td>' + (detail.nama_merek || '-') + '</td>';
            html += '<td>' + (detail.satuan ? detail.satuan.nama_satuan : '-') + '</td>';
            html += '<td>' + (detail.qty_ordered || 0) + '</td>';
            html += '<td>' + (detail.qty_delivered || 0) + '</td>';
            html += '<td>' + (detail.qty_received || 0) + '</td>';
            html += '<td>Rp ' + (detail.unit_price ? detail.unit_price.toLocaleString('id-ID') : '0') + '</td>';
            html += '<td>Rp ' + (detail.total_price ? detail.total_price.toLocaleString('id-ID') : '0') + '</td>';
            html += '</tr>';
        });
    } else {
        html += '<tr><td colspan="10" class="text-center">Tidak ada detail items</td></tr>';
    }
    
    html += '</tbody></table></div>';
    
    $('#do-details-container').html(html);
}
</script>
@endpush 