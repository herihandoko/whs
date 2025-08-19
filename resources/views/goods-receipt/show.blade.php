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
                                        @if(!auth()->user()->roles->where('name', 'site')->count())
                                            <th width="7%">Unit Price</th>
                                            <th width="10%">Total Price</th>
                                        @endif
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
                                        @if(!auth()->user()->roles->where('name', 'site')->count())
                                            <td class="text-end">{{ number_format($detail->unit_price, 0) }}</td>
                                            <td class="text-end">{{ number_format($detail->total_price, 0) }}</td>
                                        @endif
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->roles->where('name', 'site')->count() ? '7' : '9' }}" class="text-center">Tidak ada data item</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="{{ auth()->user()->roles->where('name', 'site')->count() ? '7' : '7' }}" class="text-end"><strong>Total Amount:</strong></td>
                                        @if(!auth()->user()->roles->where('name', 'site')->count())
                                            <td colspan="2" class="text-end"><strong>{{ number_format($goodsReceipt->total_amount, 0) }}</strong></td>
                                        @endif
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