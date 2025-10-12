@extends('layouts.admin')

@section('title', 'Edit Goods Receipt')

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

    /* Custom styling for PO/DO info card */
    .source-info-card {
        background: #f8f9fa;
        color: #212529;
        border: 1px solid #dce7f1;
        border-radius: 0.5rem;
    }
    .source-info-card .alert-info {
        background: transparent;
        border: none;
        color: #212529;
    }
    .source-info-card strong {
        color: #495057;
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
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Edit Goods Receipt - {{ $goodsReceipt->nomor_gr }}</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <a href="{{ route('goods-receipt.show', $goodsReceipt) }}" class="btn btn-warning">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        <div class="alert-body">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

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

                <form action="{{ route('goods-receipt.update', $goodsReceipt) }}" method="POST" id="gr-form">
                    @csrf
                    @method('PUT')

                    <!-- Source Information (Read-only) -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="info" class="me-1" style="width: 16px; height: 16px;"></i>
                                Informasi Sumber Goods Receipt
                            </h6>
                            <div class="alert alert-info source-info-card">
                                @if($goodsReceipt->delivery_order_id)
                                    <strong>Sumber: Delivery Order</strong><br>
                                    <small>Delivery Order: {{ $goodsReceipt->deliveryOrder->nomor_do ?? 'N/A' }} - {{ $goodsReceipt->deliveryOrder->sendingLokasi->lokasi_nama ?? 'N/A' }} → {{ $goodsReceipt->deliveryOrder->receivingLokasi->lokasi_nama ?? 'N/A' }}</small>
                                @elseif($goodsReceipt->purchase_order_id)
                                    <strong>Sumber: Purchase Order</strong><br>
                                    <small>Purchase Order: {{ $goodsReceipt->purchaseOrder->nomor_po ?? 'N/A' }} - {{ $goodsReceipt->purchaseOrder->supplier_name ?? 'N/A' }}</small>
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
                                Informasi Goods Receipt
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nomor_gr" class="form-label">
                                            Nomor GR <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="nomor_gr" name="nomor_gr" value="{{ old('nomor_gr', $goodsReceipt->nomor_gr) }}" required readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tanggal_gr" class="form-label">
                                            Tanggal GR <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" class="form-control" id="tanggal_gr" name="tanggal_gr" value="{{ old('tanggal_gr', $goodsReceipt->tanggal_gr ? $goodsReceipt->tanggal_gr->format('Y-m-d') : '') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Source Information -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="database" class="me-1" style="width: 16px; height: 16px;"></i>
                                Informasi Sumber
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">
                                            @if($goodsReceipt->delivery_order_id)
                                                Delivery Order
                                            @else
                                                Purchase Order
                                            @endif
                                        </label>
                                        <input type="text" class="form-control" value="{{ $goodsReceipt->deliveryOrder->nomor_do ?? $goodsReceipt->purchaseOrder->nomor_po ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="supplier_id" class="form-label">
                                            Supplier <span class="text-danger" id="supplier_required">{{ $goodsReceipt->purchase_order_id ? '*' : '' }}</span>
                                        </label>
                                        <select class="form-control select2" id="supplier_id" name="supplier_id" {{ $goodsReceipt->purchase_order_id ? 'required' : '' }}>
                                            <option value="">Pilih Supplier</option>
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}" {{ old('supplier_id', $goodsReceipt->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                                    {{ $supplier->nama_supplier }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted" id="supplier_note">
                                            @if($goodsReceipt->delivery_order_id)
                                                *Tidak diperlukan untuk GR dari Delivery Order
                                            @else
                                                *Hanya diperlukan untuk GR dari Purchase Order
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tanggal & Priority -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="calendar" class="me-1" style="width: 16px; height: 16px;"></i>
                                Tanggal & Priority
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="priority" class="form-label">
                                            Priority <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control" id="priority" name="priority" required>
                                            <option value="">Pilih Priority</option>
                                            <option value="normal" class="priority-normal" {{ old('priority', $goodsReceipt->priority) == 'normal' ? 'selected' : '' }}>
                                                📋 Normal
                                            </option>
                                            <option value="urgent" class="priority-urgent" {{ old('priority', $goodsReceipt->priority) == 'urgent' ? 'selected' : '' }}>
                                                🚨 Urgent
                                            </option>
                                        </select>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> Pilih prioritas berdasarkan urgensi kebutuhan
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tanggal_gr" class="form-label">
                                            Tanggal GR <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" class="form-control" id="tanggal_gr" name="tanggal_gr" value="{{ old('tanggal_gr', $goodsReceipt->tanggal_gr ? $goodsReceipt->tanggal_gr->format('Y-m-d') : '') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan & Remarks -->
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
                                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Keterangan tambahan">{{ old('keterangan', $goodsReceipt->keterangan) }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="remarks" class="form-label">
                                            Remarks
                                        </label>
                                        <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Catatan khusus">{{ old('remarks', $goodsReceipt->remarks) }}</textarea>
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
                                        <select class="form-control" id="jalur_pengiriman" name="jalur_pengiriman">
                                            <option value="">Pilih Jalur Pengiriman</option>
                                            @foreach($jalurPengirimanOptions as $value => $label)
                                                <option value="{{ $value }}" {{ old('jalur_pengiriman', $goodsReceipt->jalur_pengiriman) == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-truck"></i> Pilih jalur pengiriman yang digunakan
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="jasa_pengiriman" class="form-label">
                                            Jasa Pengiriman
                                        </label>
                                        <input type="text" class="form-control" id="jasa_pengiriman" name="jasa_pengiriman"
                                               value="{{ old('jasa_pengiriman', $goodsReceipt->jasa_pengiriman) }}"
                                               placeholder="Nama jasa pengiriman (contoh: JNE, TIKI, Pos Indonesia)">
                                        <small class="form-text text-muted">
                                            <i class="fas fa-shipping-fast"></i> Nama perusahaan jasa pengiriman
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Source Details Preview -->
                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-list"></i> Detail Items dari {{ $goodsReceipt->delivery_order_id ? 'Delivery Order' : 'Purchase Order' }}
                                        <span class="badge bg-primary">{{ $goodsReceipt->details->count() }} items</span>
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if($goodsReceipt->delivery_order_id)
                                        <!-- DO Details -->
                                        <div class="row mb-2">
                                            <div class="col-md-6">
                                                <strong>Nomor DO:</strong> {{ $goodsReceipt->deliveryOrder->nomor_do ?? 'N/A' }}<br>
                                                <strong>Status:</strong> <span class="badge bg-success">{{ $goodsReceipt->deliveryOrder->status ?? 'N/A' }}</span><br>
                                                <strong>Priority:</strong> <span class="badge bg-info">{{ $goodsReceipt->deliveryOrder->priority ?? 'N/A' }}</span>
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Tanggal DO:</strong> {{ $goodsReceipt->deliveryOrder->tanggal_do ? \Carbon\Carbon::parse($goodsReceipt->deliveryOrder->tanggal_do)->format('d/m/Y') : 'N/A' }}<br>
                                                <strong>Total Items:</strong> {{ $goodsReceipt->details->count() }} item(s)
                                            </div>
                                        </div>

                                        <!-- DO Items Table -->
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
                                                    @foreach($goodsReceipt->details as $index => $detail)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $detail->nomor_part }}</td>
                                                        <td>{{ $detail->nama_part }}</td>
                                                        <td>{{ $detail->nama_merek ?: '-' }}</td>
                                                        <td>{{ $detail->qty_ordered }}</td>
                                                        <td>{{ $detail->qty_delivered ?: 0 }}</td>
                                                        <td>{{ ($detail->qty_ordered - ($detail->qty_delivered ?: 0)) }}</td>
                                                        <td>{{ $detail->satuan ? $detail->satuan->nama_satuan : 'PCS' }}</td>
                                                        <!-- HIDDEN: Unit Price and Total Price columns -->
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @elseif($goodsReceipt->purchase_order_id)
                                        <!-- PO Details -->
                                        <div class="row mb-2">
                                            <div class="col-md-6">
                                                <strong>Nomor PO:</strong> {{ $goodsReceipt->purchaseOrder->nomor_po ?? 'N/A' }}<br>
                                                <strong>Status:</strong> <span class="badge bg-success">{{ $goodsReceipt->purchaseOrder->status ?? 'N/A' }}</span><br>
                                                <strong>Supplier:</strong> {{ $goodsReceipt->purchaseOrder->supplier_name ?? 'N/A' }}
                                            </div>
                                            <div class="col-md-6">
                                                <strong>Tanggal PO:</strong> {{ $goodsReceipt->purchaseOrder->tanggal_po ? \Carbon\Carbon::parse($goodsReceipt->purchaseOrder->tanggal_po)->format('d/m/Y') : 'N/A' }}<br>
                                                <strong>Total Items:</strong> {{ $goodsReceipt->details->count() }} item(s)
                                            </div>
                                        </div>

                                        <!-- PO Items Table -->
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
                                                    @foreach($goodsReceipt->details as $index => $detail)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $detail->nomor_part }}</td>
                                                        <td>{{ $detail->nama_part }}</td>
                                                        <td>{{ $detail->nama_merek ?: '-' }}</td>
                                                        <td>{{ $detail->qty_ordered }}</td>
                                                        <td>{{ $detail->qty_received }}</td>
                                                        <td>{{ ($detail->qty_ordered - $detail->qty_received) }}</td>
                                                        <td>{{ $detail->satuan ? $detail->satuan->nama_satuan : 'PCS' }}</td>
                                                        <!-- HIDDEN: Unit Price and Total Price columns -->
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- GR Items Form (Editable) -->
                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">
                                        <i class="fas fa-edit"></i> Form Penerimaan Barang
                                        <span class="badge bg-success">{{ $goodsReceipt->details->count() }} items</span>
                                    </h5>
                                    <small class="text-muted">Edit quantity yang diterima untuk setiap item</small>
                                </div>
                                <div class="card-body">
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
                                                    <th width="10%">Qty Received</th>
                                                    <!-- HIDDEN: Unit Price and Total Price columns -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if($goodsReceipt->details->count() > 0)
                                                    @foreach($goodsReceipt->details as $index => $detail)
                                                    <tr>
                                                        <td class="text-center">{{ $index + 1 }}</td>
                                                        <td>{{ $detail->nomor_part }}</td>
                                                        <td>{{ $detail->nama_part }}</td>
                                                        <td>{{ $detail->nama_merek }}</td>
                                                        <td>{{ $detail->satuan ? $detail->satuan->nama_satuan : 'PCS' }}</td>
                                                        <td class="text-center">{{ number_format($detail->qty_ordered, 0) }}</td>
                                                        <td class="text-center">
                                                            <input type="number"
                                                                   class="form-control form-control-sm text-center qty-received-input"
                                                                   name="details[{{ $detail->id }}][qty_received]"
                                                                   value="{{ old('details.' . $detail->id . '.qty_received', $detail->qty_received) }}"
                                                                   min="0"
                                                                   max="{{ $detail->qty_ordered }}"
                                                                   step="1"
                                                                   data-item-id="{{ $detail->id }}"
                                                                   data-unit-price="{{ $detail->unit_price }}"
                                                                   required>
                                                            <input type="hidden" name="details[{{ $detail->id }}][unit_price]" value="{{ $detail->unit_price }}">
                                                        </td>
                                                        <!-- HIDDEN: Unit Price and Total Price data -->
                                                    </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="9" class="text-center text-muted">
                                                            <i class="fas fa-info-circle"></i> Tidak ada detail items yang ditemukan
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                            <tfoot class="table-light">
                                                <tr>
                                                    <td colspan="7" class="text-end"><strong>Total Amount:</strong></td>
                                                    <!-- HIDDEN: Total Amount display -->
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="row mt-3">
                        <div class="col-12 text-left">
                            {{-- <button type="submit" name="action_type" value="update" class="btn btn-secondary me-2">
                                <i class="fas fa-save"></i> Simpan Perubahan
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
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: function() {
            return $(this).data('placeholder');
        }
    });

    // Number formatting function
    function formatNumber(number) {
        try {
            return new Intl.NumberFormat('id-ID').format(number);
        } catch (error) {
            return number || '0';
        }
    }

    // Real-time total calculation for items
    $(document).on('input', '.qty-received-input', function() {
        var itemId = $(this).data('item-id');
        var unitPrice = parseFloat($(this).data('unit-price')) || 0;
        var qtyReceived = parseInt($(this).val()) || 0;

        var totalPrice = qtyReceived * unitPrice;
        var $itemTotalPrice = $('.item-total-price[data-item-id="' + itemId + '"]');
        $itemTotalPrice.text(formatNumber(totalPrice));

        // Recalculate grand total
        var grandTotal = 0;
        $('.item-total-price').each(function() {
            var itemTotal = $(this).text().replace(/[^\d]/g, '');
            grandTotal += parseInt(itemTotal) || 0;
        });
        $('#gr-total-amount').text(formatNumber(grandTotal));
    });

    // Form validation
    $('#gr-form').submit(function(e) {
        var hasValidInput = false;
        $('.qty-received-input').each(function() {
            if (parseInt($(this).val()) > 0) {
                hasValidInput = true;
            }
        });

        if (!hasValidInput) {
            e.preventDefault();
            alert('Minimal harus ada 1 item dengan Qty Received yang diisi!');
            return false;
        }
    });
});
</script>
@endpush
