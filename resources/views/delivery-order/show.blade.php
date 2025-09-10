@extends('layouts.admin')

@section('title', 'Detail Delivery Order')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Detail Delivery Order - {{ $deliveryOrder->nomor_do }}</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <a href="{{ route('delivery-order.print', $deliveryOrder->id) }}" class="btn btn-info" target="_blank">
                        <i data-feather="file-text"></i> Cetak PDF
                    </a>
                    <a href="{{ route('delivery-order.print-browser', $deliveryOrder->id) }}" class="btn btn-secondary" target="_blank">
                        <i data-feather="printer"></i> Print
                    </a>
                    <div class="dt-buttons d-inline-flex">
                        @if($deliveryOrder->canBeSubmitted())
                            @can('delivery-order-submit')
                            <form action="{{ route('delivery-order.submit', $deliveryOrder) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-info mr-1">
                                    <i class="fas fa-paper-plane"></i> Submit
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif





                        @if($deliveryOrder->canBeDelivered())
                            @can('delivery-order-process')
                            <form action="{{ route('delivery-order.deliver', $deliveryOrder) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-info mr-1">
                                    <i class="fas fa-box"></i> Delivered
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($deliveryOrder->canBeReceived())
                            @can('delivery-order-process')
                            <form action="{{ route('delivery-order.receive', $deliveryOrder) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-download"></i> Receive
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($deliveryOrder->canBeClosed())
                            @can('delivery-order-process')
                            <form action="{{ route('delivery-order.close', $deliveryOrder) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-dark">
                                    <i class="fas fa-lock"></i> Close
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($deliveryOrder->canBeCancelled())
                            @can('delivery-order-submit')
                            <form action="{{ route('delivery-order.cancel', $deliveryOrder) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger mr-1" onclick="return confirm('Yakin ingin membatalkan DO ini?')">
                                    <i class="fas fa-times"></i> Cancel
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($deliveryOrder->canBeRevised())
                            @can('delivery-order-edit')
                            <a href="#" onclick="checkDORevisionEligibility({{ $deliveryOrder->id }})" class="btn btn-warning mr-1">
                                <i class="fas fa-edit"></i> Revisi
                            </a>&nbsp;
                            @endcan
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="content-body">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <div class="alert-body">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    <div class="alert-body">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Header Information -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Informasi Delivery Order</h4>
                        </div>
                        <div class="card-content collapse show">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="150"><strong>Nomor DO</strong></td>
                                                <td>: {{ $deliveryOrder->nomor_do }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Sumber DO</strong></td>
                                                <td>: 
                                                    @if($deliveryOrder->order_list_id)
                                                        <span class="badge bg-info">Order List</span>
                                                        @if($deliveryOrder->orderList)
                                                            <a href="{{ route('order-list.show', $deliveryOrder->orderList) }}" class="text-info">
                                                                {{ $deliveryOrder->orderList->nomor_ol }}
                                                            </a>
                                                        @endif
                                                    @elseif($deliveryOrder->purchase_order_id)
                                                        <span class="badge bg-warning">Purchase Order</span>
                                                        @if($deliveryOrder->purchaseOrder)
                                                            <a href="{{ route('purchase-order.show', $deliveryOrder->purchaseOrder) }}" class="text-info">
                                                                {{ $deliveryOrder->purchaseOrder->nomor_po }}
                                                            </a>
                                                        @endif
                                                    @elseif(!$deliveryOrder->order_list_id && !$deliveryOrder->purchase_order_id)
                                                        <span class="badge bg-success">Manual Input</span>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nomor PO</strong></td>
                                                <td>: 
                                                    @if($deliveryOrder->purchaseOrder)
                                                        <a href="{{ route('purchase-order.show', $deliveryOrder->purchaseOrder) }}" class="text-info">
                                                            {{ $deliveryOrder->purchaseOrder->nomor_po }}
                                                        </a>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nomor OL</strong></td>
                                                <td>: 
                                                    @if($deliveryOrder->orderList)
                                                        <a href="{{ route('order-list.show', $deliveryOrder->orderList) }}" class="text-info">
                                                            {{ $deliveryOrder->orderList->nomor_ol }}
                                                        </a>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Supplier</strong></td>
                                                <td>: {{ $deliveryOrder->supplier_name }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Status</strong></td>
                                                <td>: 
                                                    <span class="badge rounded-pill {{ $deliveryOrder->status_badge_class }}">
                                                        {{ $deliveryOrder->status_label }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Priority</strong></td>
                                                <td>: 
                                                    <span class="badge rounded-pill {{ $deliveryOrder->priority_badge_class }}">
                                                        {{ $deliveryOrder->priority_label }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="150"><strong>Tanggal DO</strong></td>
                                                <td>: {{ $deliveryOrder->tanggal_do ? $deliveryOrder->tanggal_do->format('d/m/Y') : '-' }}</td>
                                            </tr>

                                            <tr>
                                                <td><strong>Aktual Tiba</strong></td>
                                                <td>: {{ $deliveryOrder->tanggal_aktual_tiba ? $deliveryOrder->tanggal_aktual_tiba->format('d/m/Y') : '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total Amount</strong></td>
                                                <td>: {{ number_format($deliveryOrder->total_amount, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Currency</strong></td>
                                                <td>: {{ $deliveryOrder->currency }}</td>
                                            </tr>
                                            @if($deliveryOrder->sending_lokasi_id && $deliveryOrder->receiving_lokasi_id)
                                            <tr>
                                                <td><strong>Cross-Location</strong></td>
                                                <td>: 
                                                    <span class="badge bg-info">
                                                        {{ $deliveryOrder->sendingLokasi->lokasi_nama ?? 'Unknown' }} 
                                                        <i class="fas fa-arrow-right"></i> 
                                                        {{ $deliveryOrder->receivingLokasi->lokasi_nama ?? 'Unknown' }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($deliveryOrder->jalur_pengiriman)
                                            <tr>
                                                <td><strong>Jalur Pengiriman</strong></td>
                                                <td>: 
                                                    <span class="badge bg-secondary">
                                                        {{ \App\Models\DeliveryOrder::getJalurPengirimanLabels()[$deliveryOrder->jalur_pengiriman] ?? $deliveryOrder->jalur_pengiriman }}
                                                    </span>
                                                </td>
                                            </tr>
                                            @endif
                                            @if($deliveryOrder->jasa_pengiriman)
                                            <tr>
                                                <td><strong>Jasa Pengiriman</strong></td>
                                                <td>: {{ $deliveryOrder->jasa_pengiriman }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>

                                @if($deliveryOrder->keterangan || $deliveryOrder->remarks)
                                <div class="row mt-2">
                                    @if($deliveryOrder->keterangan)
                                    <div class="col-md-6">
                                        <strong>Keterangan:</strong>
                                        <p>{{ $deliveryOrder->keterangan }}</p>
                                    </div>
                                    @endif
                                    @if($deliveryOrder->remarks)
                                    <div class="col-md-6">
                                        <strong>Remarks:</strong>
                                        <p>{{ $deliveryOrder->remarks }}</p>
                                    </div>
                                    @endif
                                </div>
                                @endif

                                @if($deliveryOrder->rejection_reason)
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <strong class="text-danger">Rejection Reason:</strong>
                                        <p class="text-danger">{{ $deliveryOrder->rejection_reason }}</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Details -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Detail Items</h4>
                        </div>
                        <div class="card-content collapse show">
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
                                                <th>Qty Delivered</th>
                                                <th>Qty Received</th>
                                                <th>Unit Price</th>
                                                <th>Total Price</th>
                                                <th>Keterangan</th>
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
                                                <td>{{ $detail->qty_delivered }}</td>
                                                <td>{{ $detail->qty_received }}</td>
                                                <td>{{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                                <td>{{ number_format($detail->total_price, 0, ',', '.') }}</td>
                                                <td>{{ $detail->keterangan ?? '-' }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="11" class="text-center">Tidak ada detail items</td>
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

            <!-- Workflow History -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Workflow History</h4>
                        </div>
                        <div class="card-content collapse show">
                            <div class="card-body">
                                <div class="timeline-wrapper">
                                    <div class="timeline-item">
                                        <div class="timeline-badge">
                                            <i class="feather icon-user"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Created</h6>
                                            <p class="timeline-text">
                                                Created by: {{ $deliveryOrder->creator->name ?? 'System' }}<br>
                                                Date: {{ $deliveryOrder->created_at ? $deliveryOrder->created_at->format('d/m/Y H:i') : '-' }}
                                            </p>
                                        </div>
                                    </div>

                                    @if($deliveryOrder->acknowledged_by)
                                    <div class="timeline-item">
                                        <div class="timeline-badge">
                                            <i class="feather icon-check"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Acknowledged</h6>
                                            <p class="timeline-text">
                                                By: {{ $deliveryOrder->acknowledger->name ?? 'System' }}<br>
                                                Date: {{ $deliveryOrder->acknowledged_at ? $deliveryOrder->acknowledged_at->format('d/m/Y H:i') : '-' }}
                                            </p>
                                        </div>
                                    </div>
                                    @endif

                                    @if($deliveryOrder->approved_by)
                                    <div class="timeline-item">
                                        <div class="timeline-badge">
                                            <i class="feather icon-check-circle"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Approved</h6>
                                            <p class="timeline-text">
                                                By: {{ $deliveryOrder->approver->name ?? 'System' }}<br>
                                                Date: {{ $deliveryOrder->approved_at ? $deliveryOrder->approved_at->format('d/m/Y H:i') : '-' }}
                                            </p>
                                        </div>
                                    </div>
                                    @endif

                                    @if($deliveryOrder->rejected_by)
                                    <div class="timeline-item">
                                        <div class="timeline-badge">
                                            <i class="feather icon-x-circle"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Rejected</h6>
                                            <p class="timeline-text">
                                                By: {{ $deliveryOrder->rejector->name ?? 'System' }}<br>
                                                Date: {{ $deliveryOrder->rejected_at ? $deliveryOrder->rejected_at->format('d/m/Y H:i') : '-' }}<br>
                                                Reason: {{ $deliveryOrder->rejection_reason }}
                                            </p>
                                        </div>
                                    </div>
                                    @endif

                                    @if($deliveryOrder->delivered_by)
                                    <div class="timeline-item">
                                        <div class="timeline-badge">
                                            <i class="feather icon-package"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Delivered</h6>
                                            <p class="timeline-text">
                                                By: {{ $deliveryOrder->deliverer->name ?? 'System' }}<br>
                                                Date: {{ $deliveryOrder->delivered_at ? $deliveryOrder->delivered_at->format('d/m/Y H:i') : '-' }}
                                            </p>
                                        </div>
                                    </div>
                                    @endif

                                    @if($deliveryOrder->received_by)
                                    <div class="timeline-item">
                                        <div class="timeline-badge">
                                            <i class="feather icon-download"></i>
                                        </div>
                                        <div class="timeline-content">
                                            <h6 class="timeline-title">Received</h6>
                                            <p class="timeline-text">
                                                By: {{ $deliveryOrder->receiver->name ?? 'System' }}<br>
                                                Date: {{ $deliveryOrder->received_at ? $deliveryOrder->received_at->format('d/m/Y H:i') : '-' }}
                                            </p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="row mt-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <a href="{{ route('delivery-order.index') }}" class="btn btn-warning">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            @if(in_array($deliveryOrder->status, ['draft', 'rejected']))
                                @can('delivery-order-edit')
                                <a href="{{ route('delivery-order.edit', $deliveryOrder) }}" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                @endcan
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.timeline-wrapper {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    position: relative;
    padding-left: 50px;
    margin-bottom: 30px;
}

.timeline-badge {
    position: absolute;
    left: 0;
    top: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #007bff;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 5px;
    border-left: 3px solid #007bff;
}

.timeline-title {
    margin: 0 0 10px 0;
    font-weight: bold;
}

.timeline-text {
    margin: 0;
    color: #666;
}
</style>

@push('scripts')
<script>
// Function to check DO revision eligibility
function checkDORevisionEligibility(doId) {
    // Check revision eligibility first
    fetch('{{ url("delivery-order") }}/' + doId + '/check-revision-eligibility')
        .then(response => response.json())
        .then(data => {
            if (data.can_revise) {
                // Redirect to edit page
                window.location.href = '{{ url("delivery-order") }}/' + doId + '/edit';
            } else {
                // Show SweetAlert with error message
                Swal.fire({
                    title: 'Tidak Dapat Direvisi',
                    text: data.message,
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                title: 'Error',
                text: 'Terjadi kesalahan saat mengecek kelayakan revisi.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
}
</script>
@endpush 