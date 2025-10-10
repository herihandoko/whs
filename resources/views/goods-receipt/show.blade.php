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
                            <form action="{{ route('goods-receipt.submit', $goodsReceipt) }}" method="POST" style="display: inline;" class="submit-gr-form">
                                @csrf
                                <button type="submit" class="btn btn-success mr-1">
                                    <i class="fas fa-check"></i> Submit
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeCancelled())
                            @can('goods-receipt-delete')
                            <button type="button" class="btn btn-danger mr-1" data-bs-toggle="modal" data-bs-target="#cancelModal">
                                <i class="fas fa-times"></i> Cancel
                            </button>&nbsp;
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeRevised())
                            @can('goods-receipt-edit')
                            <a href="{{ route('goods-receipt.revision-form', $goodsReceipt) }}" class="btn btn-warning mr-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>&nbsp;
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeEdited())
                            @can('goods-receipt-edit')
                            <a href="{{ route('goods-receipt.edit', $goodsReceipt) }}" class="btn btn-primary mr-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>&nbsp;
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
                            @elseif($goodsReceipt->purchase_order_id)
                            <tr>
                                <td><strong>Delivery Type</strong></td>
                                <td>:</td>
                                <td>
                                    <span class="badge bg-success">
                                        <i class="fas fa-truck"></i> Direct Supplier → {{ $goodsReceipt->lokasi->lokasi_nama ?? 'Current Location' }}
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
                                <td><strong>Jalur Pengiriman</strong></td>
                                <td>:</td>
                                <td>
                                    @if($goodsReceipt->jalur_pengiriman)
                                        <span class="badge bg-info">
                                            <i class="fas fa-truck"></i> {{ $goodsReceipt->getJalurPengirimanLabels()[$goodsReceipt->jalur_pengiriman] ?? $goodsReceipt->jalur_pengiriman }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Jasa Pengiriman</strong></td>
                                <td>:</td>
                                <td>{{ $goodsReceipt->jasa_pengiriman ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Created By</strong></td>
                                <td>:</td>
                                <td>{{ $goodsReceipt->creator ? $goodsReceipt->creator->name : '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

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
                                        <!-- HIDDEN: Unit Price and Total Price columns -->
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
                                        <!-- HIDDEN: Unit Price and Total Price data -->
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data item</td>
                                    </tr>
                                    @endforelse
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

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelModalLabel">Cancel Goods Receipt</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('goods-receipt.cancel', $goodsReceipt) }}" method="POST" id="cancelForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="cancellation_reason" class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" rows="3" required placeholder="Masukkan alasan pembatalan..."></textarea>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan. Goods Receipt akan diubah statusnya menjadi "Cancelled".
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Cancel</button>
                </div>
            </form>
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
    // Submit GR
    document.querySelectorAll('.submit-gr-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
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
                    this.submit();
                }
            });
        });
    });

    // Cancel GR
    document.getElementById('cancelForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const reason = document.getElementById('cancellation_reason').value.trim();

        if (!reason) {
            Swal.fire({
                title: 'Error!',
                text: 'Alasan pembatalan harus diisi.',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            title: 'Konfirmasi Cancel',
            text: 'Apakah Anda yakin ingin membatalkan Goods Receipt ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Cancel!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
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
