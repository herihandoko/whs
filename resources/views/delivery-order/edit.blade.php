@extends('layouts.admin')

@section('title', 'Edit Delivery Order')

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
                    
                    <!-- Header Information -->
                    <div class="row mt-1">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nomor_do">Nomor DO <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nomor_do" name="nomor_do" value="{{ $deliveryOrder->nomor_do }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="purchase_order_id">Purchase Order</label>
                                <input type="text" class="form-control" value="{{ $deliveryOrder->purchaseOrder->nomor_po ?? '-' }}" readonly>
                                <small class="form-text text-muted">PO tidak dapat diubah setelah DO dibuat</small>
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
                                        <option value="{{ $supplier->id }}" {{ $deliveryOrder->supplier_id == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->nama_supplier }}
                                        </option>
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
                                        <option value="{{ $key }}" {{ $deliveryOrder->priority == $key ? 'selected' : '' }}>
                                            {{ $priority }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-1">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggal_do">Tanggal DO <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_do" name="tanggal_do" value="{{ $deliveryOrder->tanggal_do ? $deliveryOrder->tanggal_do->format('Y-m-d') : '' }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggal_estimasi_tiba">Estimasi Tiba <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_estimasi_tiba" name="tanggal_estimasi_tiba" value="{{ $deliveryOrder->tanggal_estimasi_tiba ? $deliveryOrder->tanggal_estimasi_tiba->format('Y-m-d') : '' }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-1">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="keterangan">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Keterangan tambahan">{{ $deliveryOrder->keterangan }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="remarks">Remarks</label>
                                <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Catatan khusus">{{ $deliveryOrder->remarks }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Items Details Preview -->
                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Detail Items (tidak dapat diubah)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Part Number</th>
                                                    <th>Nama Part</th>
                                                    <th>Merek</th>
                                                    <th>Satuan</th>
                                                    <th>Qty Ordered</th>
                                                    <th>Unit Price</th>
                                                    <th>Total Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($deliveryOrder->details as $detail)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $detail->nomor_part }}</td>
                                                    <td>{{ $detail->nama_part }}</td>
                                                    <td>{{ $detail->nama_merek }}</td>
                                                    <td>{{ $detail->satuan->nama_satuan ?? '-' }}</td>
                                                    <td>{{ $detail->qty_ordered }}</td>
                                                    <td>{{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                                    <td>{{ number_format($detail->total_price, 0, ',', '.') }}</td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="8" class="text-center">Tidak ada detail items</td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update DO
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
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: function() {
            return $(this).data('placeholder') || 'Pilih opsi...';
        }
    });

    // Form validation
    $('#do-form').submit(function() {
        var tanggalDO = $('#tanggal_do').val();
        var tanggalEstimasi = $('#tanggal_estimasi_tiba').val();
        
        if (tanggalDO && tanggalEstimasi && tanggalEstimasi < tanggalDO) {
            alert('Estimasi tiba tidak boleh lebih awal dari tanggal DO');
            return false;
        }
        
        return true;
    });
});
</script>
@endpush 