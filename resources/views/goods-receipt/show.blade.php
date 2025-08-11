@extends('layouts.admin')

@section('title', 'Detail Goods Receipt')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Detail Goods Receipt - {{ $goodsReceipt->nomor_gr }}</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <a href="{{ route('goods-receipt.index') }}" class="dt-button create-new btn btn-warning">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                    <div class="dt-buttons d-inline-flex">
                        @if($goodsReceipt->canBeSubmitted())
                            @can('goods-receipt-submit')
                            <form action="{{ route('goods-receipt.submit', $goodsReceipt) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-info mr-1">
                                    <i class="fas fa-paper-plane"></i> Submit
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeAcknowledged())
                            @can('goods-receipt-acknowledge')
                            <form action="{{ route('goods-receipt.acknowledge', $goodsReceipt) }}" method="POST" style="display: inline;" class="acknowledge-gr-form">
                                @csrf
                                <button type="submit" class="btn btn-primary mr-1">
                                    <i class="fas fa-check"></i> Acknowledge
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeApproved())
                            @can('goods-receipt-approve')
                            <form action="{{ route('goods-receipt.approve', $goodsReceipt) }}" method="POST" style="display: inline;" class="approve-gr-form">
                                @csrf
                                <button type="submit" class="btn btn-success mr-1">
                                    <i class="fas fa-check-circle"></i> Approve
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeInspected())
                            @can('goods-receipt-inspect')
                            <form action="{{ route('goods-receipt.inspect', $goodsReceipt) }}" method="POST" style="display: inline;" class="inspect-gr-form">
                                @csrf
                                <button type="submit" class="btn btn-warning mr-1">
                                    <i class="fas fa-search"></i> Inspect
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeReceived())
                            @can('goods-receipt-receive')
                            <form action="{{ route('goods-receipt.receive', $goodsReceipt) }}" method="POST" style="display: inline;" class="receive-gr-form">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-download"></i> Receive
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeClosed())
                            @can('goods-receipt-close')
                            <form action="{{ route('goods-receipt.close', $goodsReceipt) }}" method="POST" style="display: inline;" class="close-gr-form">
                                @csrf
                                <button type="submit" class="btn btn-dark">
                                    <i class="fas fa-lock"></i> Close
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeCancelled())
                            @can('goods-receipt-cancel')
                            <form action="{{ route('goods-receipt.cancel', $goodsReceipt) }}" method="POST" style="display: inline;" class="cancel-gr-form">
                                @csrf
                                <button type="submit" class="btn btn-danger mr-1">
                                    <i class="fas fa-times"></i> Cancel
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">

                <!-- Header Information -->
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%"><strong>Nomor GR</strong></td>
                                <td width="5%">:</td>
                                <td>{{ $goodsReceipt->nomor_gr }}</td>
                            </tr>
                            <tr>
                                <td><strong>Nomor PO</strong></td>
                                <td>:</td>
                                <td>
                                    @if($goodsReceipt->purchaseOrder)
                                        <a href="{{ route('purchase-order.show', $goodsReceipt->purchaseOrder) }}" class="text-info">
                                            {{ $goodsReceipt->purchaseOrder->nomor_po }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Supplier</strong></td>
                                <td>:</td>
                                <td>{{ $goodsReceipt->supplier_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>:</td>
                                <td>
                                    <span class="badge rounded-pill {{ $goodsReceipt->status_badge_class }}">
                                        {{ $goodsReceipt->status_label }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Priority</strong></td>
                                <td>:</td>
                                <td>
                                    <span class="badge rounded-pill {{ $goodsReceipt->priority_badge_class }}">
                                        {{ $goodsReceipt->priority_label }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%"><strong>Tanggal GR</strong></td>
                                <td width="5%">:</td>
                                <td>{{ $goodsReceipt->tanggal_gr ? $goodsReceipt->tanggal_gr->format('d/m/Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Penerimaan</strong></td>
                                <td>:</td>
                                <td>{{ $goodsReceipt->tanggal_penerimaan ? $goodsReceipt->tanggal_penerimaan->format('d/m/Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Lokasi</strong></td>
                                <td>:</td>
                                <td>{{ $goodsReceipt->lokasi ? $goodsReceipt->lokasi->lokasi_nama : '-' }}</td>
                            </tr>
                            @if($goodsReceipt->sending_lokasi_id && $goodsReceipt->receiving_lokasi_id)
                            <tr>
                                <td><strong>Cross-Location</strong></td>
                                <td>:</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $goodsReceipt->sendingLokasi->lokasi_nama ?? 'Unknown' }} 
                                        <i class="fas fa-arrow-right"></i> 
                                        {{ $goodsReceipt->receivingLokasi->lokasi_nama ?? 'Unknown' }}
                                    </span>
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td><strong>Keterangan</strong></td>
                                <td>:</td>
                                <td>{{ $goodsReceipt->keterangan ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Created By</strong></td>
                                <td>:</td>
                                <td>{{ $goodsReceipt->creator ? $goodsReceipt->creator->name : '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Inline Inspect Form -->
                @if($goodsReceipt->canBeInspected())
                    <form action="{{ route('goods-receipt.inspect', $goodsReceipt) }}" method="POST" class="mb-4 save-inspection-form">
                        @csrf
                        <div class="alert alert-warning mb-2">
                            <i class="fas fa-search"></i> <strong>Proses Inspeksi Barang:</strong> Silakan isi Qty Accepted untuk setiap item. Qty Rejected akan dihitung otomatis.
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nomor Part</th>
                                        <th>Nama Part</th>
                                        <th>Merek</th>
                                        <th>Satuan</th>
                                        <th>Qty Ordered</th>
                                        <th>Qty Accepted</th>
                                        <th>Qty Rejected</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($goodsReceipt->details as $index => $detail)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $detail->nomor_part }}</td>
                                        <td>{{ $detail->nama_part }}</td>
                                        <td>{{ $detail->nama_merek }}</td>
                                        <td>{{ $detail->satuan ? $detail->satuan->nama_satuan : '-' }}</td>
                                        <td class="text-center">{{ number_format($detail->qty_ordered, 0) }}</td>
                                        <td class="text-center">
                                            <input type="hidden" name="details[{{ $detail->id }}][id]" value="{{ $detail->id }}">
                                            <input type="number" class="form-control form-control-sm text-center qty-accepted-input" name="details[{{ $detail->id }}][qty_accepted]" value="{{ $detail->qty_accepted ?: '' }}" min="0" max="{{ $detail->qty_ordered }}" step="1" required placeholder="Qty Accepted" data-qty-ordered="{{ $detail->qty_ordered }}">
                                        </td>
                                        <td class="text-center">
                                            <input type="number" class="form-control form-control-sm text-center qty-rejected-display" name="details[{{ $detail->id }}][qty_rejected]" value="{{ $detail->qty_rejected ?: '' }}" min="0" max="{{ $detail->qty_ordered }}" step="1" readonly placeholder="Auto-calculated">
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-end mt-1">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-search"></i> Simpan Inspeksi
                            </button>
                        </div>
                    </form>
                    
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Wait for jQuery to be available
                        if (typeof $ !== 'undefined') {
                            // Auto-calculate qty_rejected when qty_accepted changes
                            $('.qty-accepted-input').on('input', function() {
                                var $row = $(this).closest('tr');
                                var qtyOrdered = parseInt($(this).data('qty-ordered'));
                                var qtyAccepted = parseInt($(this).val()) || 0;
                                var qtyRejected = Math.max(0, qtyOrdered - qtyAccepted);
                                
                                // Update qty_rejected field
                                $row.find('.qty-rejected-display').val(qtyRejected);
                                
                                console.log('Qty Accepted:', qtyAccepted, 'Qty Rejected:', qtyRejected);
                            });
                            
                            // Initialize calculation on page load
                            $('.qty-accepted-input').each(function() {
                                $(this).trigger('input');
                            });
                        } else {
                            // Fallback to vanilla JavaScript if jQuery is not available
                            document.querySelectorAll('.qty-accepted-input').forEach(function(input) {
                                input.addEventListener('input', function() {
                                    var row = this.closest('tr');
                                    var qtyOrdered = parseInt(this.dataset.qtyOrdered);
                                    var qtyAccepted = parseInt(this.value) || 0;
                                    var qtyRejected = Math.max(0, qtyOrdered - qtyAccepted);
                                    
                                    // Update qty_rejected field
                                    var rejectedInput = row.querySelector('.qty-rejected-display');
                                    if (rejectedInput) {
                                        rejectedInput.value = qtyRejected;
                                    }
                                    
                                    console.log('Qty Accepted:', qtyAccepted, 'Qty Rejected:', qtyRejected);
                                });
                                
                                // Initialize calculation on page load
                                input.dispatchEvent(new Event('input'));
                            });
                        }
                    });
                    </script>
                @endif
                <!-- End Inline Inspect Form -->

                <!-- Items Table -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Detail Items</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">Nomor Part</th>
                                        <th width="25%">Nama Part</th>
                                        <th width="10%">Merek</th>
                                        <th width="8%">Satuan</th>
                                        <th width="10%">Qty Ordered</th>
                                        <th width="10%">Qty Received</th>
                                        <th width="10%">Qty Accepted</th>
                                        <th width="7%">Unit Price</th>
                                        <th width="10%">Total Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($goodsReceipt->details as $index => $detail)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $detail->nomor_part }}</td>
                                        <td>{{ $detail->nama_part }}</td>
                                        <td>{{ $detail->nama_merek }}</td>
                                        <td>{{ $detail->satuan ? $detail->satuan->nama_satuan : '-' }}</td>
                                        <td class="text-center">{{ number_format($detail->qty_ordered, 0) }}</td>
                                        <td class="text-center">{{ number_format($detail->qty_received, 0) }}</td>
                                        <td class="text-center">{{ number_format($detail->qty_accepted, 0) }}</td>
                                        <td class="text-end">{{ number_format($detail->unit_price, 0) }}</td>
                                        <td class="text-end">{{ number_format($detail->total_price, 0) }} <!-- debug: total_price from DB --></td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="10" class="text-center">Tidak ada data item</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="8" class="text-end"><strong>Total Amount:</strong></td>
                                        <td colspan="2" class="text-end"><strong>{{ number_format($goodsReceipt->total_amount, 0) }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Remarks -->
                @if($goodsReceipt->remarks)
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Remarks</h5>
                        <div class="alert alert-info">
                            {{ $goodsReceipt->remarks }}
                        </div>
                    </div>
                </div>
                @endif

                <!-- Activity Log -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Activity Log</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>User</th>
                                        <th>Action</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($goodsReceipt->activities as $activity)
                                    <tr>
                                        <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $activity->causer ? $activity->causer->name : 'System' }}</td>
                                        <td>{{ ucfirst($activity->event) }}</td>
                                        <td>{{ $activity->description }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada activity log</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 

@push('scripts')
<script>
// Display SweetAlert2 for backend errors and success messages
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
        icon: 'error',
        confirmButtonColor: '#d33',
        confirmButtonText: 'OK'
    });
@endif

// SweetAlert2 confirmations for GR actions
document.addEventListener('DOMContentLoaded', function() {
    // Acknowledge GR
    document.querySelectorAll('.acknowledge-gr-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Acknowledge',
                text: 'Apakah Anda yakin ingin acknowledge Goods Receipt ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Acknowledge!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    // Approve GR
    document.querySelectorAll('.approve-gr-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Approve',
                text: 'Apakah Anda yakin ingin approve Goods Receipt ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Approve!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    // Inspect GR
    document.querySelectorAll('.inspect-gr-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Inspect',
                text: 'Apakah Anda yakin ingin inspect Goods Receipt ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Inspect!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    // Save Inspection Form
    document.querySelectorAll('.save-inspection-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate that at least one item has qty_accepted filled
            var qtyAcceptedInputs = form.querySelectorAll('.qty-accepted-input');
            var hasValidInput = false;
            
            qtyAcceptedInputs.forEach(function(input) {
                if (input.value && parseInt(input.value) > 0) {
                    hasValidInput = true;
                }
            });
            
            if (!hasValidInput) {
                Swal.fire({
                    title: 'Error Validasi!',
                    text: 'Minimal harus ada 1 item dengan Qty Accepted yang diisi!',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            Swal.fire({
                title: 'Konfirmasi Simpan Inspeksi',
                text: 'Apakah Anda yakin ingin menyimpan hasil inspeksi ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    // Receive GR
    document.querySelectorAll('.receive-gr-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Receive',
                text: 'Apakah Anda yakin ingin receive Goods Receipt ini? Inventory akan diupdate.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Receive!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    // Close GR
    document.querySelectorAll('.close-gr-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Close',
                text: 'Apakah Anda yakin ingin close Goods Receipt ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Close!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    // Cancel GR
    document.querySelectorAll('.cancel-gr-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Cancel',
                text: 'Apakah Anda yakin ingin membatalkan Goods Receipt ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Cancel!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
});

// Quantity input handling
document.querySelectorAll('.qty-input').forEach(function(input) {
    input.addEventListener('input', function(e) {
        // Remove leading zero
        if (this.value.length > 1 && this.value.startsWith('0')) {
            this.value = this.value.replace(/^0+/, '');
        }
        // Prevent negative
        if (parseInt(this.value) < 0) {
            this.value = 0;
        }
    });
    // On blur, if empty, set to 0
    input.addEventListener('blur', function(e) {
        if (this.value === '') {
            this.value = 0;
        }
    });
});
</script>
@endpush 