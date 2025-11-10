@extends('layouts.admin')

@section('title', 'Detail Purchase Order - ' . $purchaseOrder->nomor_po)

@section('content')
<div class="row" style="font-size: 12px;">
    <div class="col-12">
        <!-- Info Banner -->
        <div class="alert alert-info mb-3">
            <i class="fas fa-info-circle"></i>
            <strong>View Only:</strong> Halaman ini menampilkan detail Purchase Order dalam mode view-only.
            Anda tidak dapat melakukan edit atau aksi lainnya.
        </div>

        <!-- Progress Bar -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">Progress PO</h6>
                    <span class="badge bg-primary">{{ $purchaseOrder->getProgressPercentage() }}%</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-primary" role="progressbar"
                         style="width: {{ $purchaseOrder->getProgressPercentage() }}%"
                         aria-valuenow="{{ $purchaseOrder->getProgressPercentage() }}"
                         aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="d-flex justify-content-between mt-1">
                    <small class="text-muted">Draft</small>
                    <small class="text-muted">Submitted</small>
                    <small class="text-muted">Approved</small>
                    <small class="text-muted">Processed</small>
                    <small class="text-muted">Closed</small>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Detail Purchase Order</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        {{-- <a href="{{ route('purchase-order.print', $purchaseOrder->id) }}" class="dt-button create-new btn btn-info me-1" target="_blank">
                            <i class="fas fa-file-pdf"></i> Cetak PDF
                        </a>
                        <a href="{{ route('purchase-order.print-browser', $purchaseOrder->id) }}" class="dt-button create-new btn btn-secondary me-1" target="_blank">
                            <i class="fas fa-print"></i> Print
                        </a> --}}
                        <button onclick="window.close()" class="dt-button create-new btn btn-warning me-1">
                            <i class="fas fa-times"></i> Tutup
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Header Information -->
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%"><strong>Nomor PO:</strong></td>
                                <td>{{ $purchaseOrder->nomor_po }}</td>
                            </tr>
                            <tr>
                                <td><strong>Supplier:</strong></td>
                                <td>{{ $purchaseOrder->supplier->nama_supplier }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal PO:</strong></td>
                                <td>{{ $purchaseOrder->tanggal_po->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Dibutuhkan:</strong></td>
                                <td>{{ $purchaseOrder->tanggal_dibutuhkan->format('d/m/Y') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%"><strong>Status:</strong></td>
                                <td>
                                    <span class="badge {{ $purchaseOrder->status_badge_class }}">
                                        {{ $purchaseOrder->status_label }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Priority:</strong></td>
                                <td>
                                    <span class="badge {{ $purchaseOrder->priority_badge_class }}">
                                        {{ $purchaseOrder->priority_label }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Lokasi:</strong></td>
                                <td>{{ $purchaseOrder->lokasi->lokasi_nama ?? '-' }}</td>
                            </tr>
                            {{-- <tr>
                                <td><strong>Total Amount:</strong></td>
                                <td><strong>Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</strong></td>
                            </tr> --}}
                        </table>
                    </div>
                </div>

                <!-- Items Section -->
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="mb-2">Items</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th style="width: 15%;">Nomor Part</th>
                                        <th style="width: 25%;">Nama Part</th>
                                        <th style="width: 10%;">Merek</th>
                                        <th style="width: 8%;">Qty Requested</th>
                                        <th style="width: 8%;">Qty Ordered</th>
                                        {{-- <th style="width: 10%;">Unit Price</th>
                                        <th style="width: 10%;">Total</th> --}}
                                        <th style="width: 9%;">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchaseOrder->details as $index => $detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $detail->nomor_part }}</td>
                                        <td>{{ $detail->nama_part }}</td>
                                        <td>{{ $detail->nama_merek ?? '-' }}</td>
                                        <td class="text-center">{{ number_format($detail->qty_requested, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ number_format($detail->qty_ordered, 0, ',', '.') }}</td>
                                        {{-- <td class="text-end">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($detail->qty_ordered * $detail->unit_price, 0, ',', '.') }}</td> --}}
                                        <td>{{ $detail->keterangan ?: '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                {{-- <tfoot>
                                    <tr>
                                        <td colspan="7" class="text-end"><strong>Total:</strong></td>
                                        <td class="text-end">
                                            <strong>Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot> --}}
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                @if($purchaseOrder->keterangan)
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="mb-2">Keterangan</h6>
                        <div class="card">
                            <div class="card-body">
                                <p class="mb-0">{{ $purchaseOrder->keterangan }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Audit Information -->
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="mb-2">Informasi Audit</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td width="30%"><strong>Dibuat oleh:</strong></td>
                                        <td>{{ $purchaseOrder->creator->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal dibuat:</strong></td>
                                        <td>{{ $purchaseOrder->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td width="30%"><strong>Diupdate oleh:</strong></td>
                                        <td>{{ $purchaseOrder->updater->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal update:</strong></td>
                                        <td>{{ $purchaseOrder->updated_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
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
document.addEventListener('DOMContentLoaded', function() {
    // Show session alerts with SweetAlert2
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}'
        });
    @endif
});
</script>
@endpush
