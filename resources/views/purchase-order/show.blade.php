@extends('layouts.admin')

@section('title', 'Detail Purchase Order')

@section('content')
@php
    // Calculate financial totals from items (per item PPN/PPH)
    // Always calculate from detail items to ensure accuracy
    // Make sure to reload details to get fresh data
    $purchaseOrder->load('details');
    
    $subtotal = 0;
    $totalPPN = 0;
    $totalPPH23 = 0;
    
    // Debug: Log details count
    \Log::info('PO Show - Details count', [
        'po_id' => $purchaseOrder->id,
        'details_count' => $purchaseOrder->details->count(),
        'details' => $purchaseOrder->details->map(function($d) {
            return [
                'id' => $d->id,
                'nomor_part' => $d->nomor_part,
                'qty_ordered' => $d->qty_ordered,
                'unit_price' => $d->unit_price,
                'total_price' => $d->total_price,
                'calculated' => $d->qty_ordered * $d->unit_price
            ];
        })->toArray()
    ]);
    
    foreach($purchaseOrder->details as $detail) {
        // Always calculate from qty_ordered * unit_price to ensure accuracy
        // Don't rely on total_price as it might be outdated or incorrect
        $itemSubtotal = $detail->qty_ordered * $detail->unit_price;
        
        // Use stored ppn_amount and pph23_amount if available, otherwise calculate
        $itemPPN = $detail->ppn_amount ?? (($itemSubtotal * ($detail->ppn_percentage ?? 0)) / 100);
        $itemPPH23 = $detail->pph23_amount ?? (($itemSubtotal * ($detail->pph23_percentage ?? 0)) / 100);

        $subtotal += $itemSubtotal;
        $totalPPN += $itemPPN;
        $totalPPH23 += $itemPPH23;
    }

    // Always use calculated values from detail items (more accurate)
    // Don't rely on calculated_subtotal from PO as it might be outdated or incorrect
    $discountTotal = $purchaseOrder->calculated_discount_total ?? 0;
    $subtotalAfterDiscount = max(0, $subtotal - $discountTotal);
    $biayaTambahanTotal = $purchaseOrder->biayaTambahan->sum('nominal');
    
    // Calculate grand total: subtotalAfterDiscount + totalPPN + totalPPH23 + biayaTambahanTotal
    $grandTotal = $subtotalAfterDiscount + $totalPPN + $totalPPH23 + $biayaTambahanTotal;
    
    // Debug: Log final calculation
    \Log::info('PO Show - Final calculation', [
        'po_id' => $purchaseOrder->id,
        'subtotal' => $subtotal,
        'totalPPN' => $totalPPN,
        'totalPPH23' => $totalPPH23,
        'discountTotal' => $discountTotal,
        'subtotalAfterDiscount' => $subtotalAfterDiscount,
        'biayaTambahanTotal' => $biayaTambahanTotal,
        'grandTotal' => $grandTotal
    ]);
@endphp
<div class="row" style="font-size: 12px;">
    <div class="col-12">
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
                        @if($purchaseOrder->canCreateDeliveryOrder())
                        <a href="{{ route('delivery-order.create', ['po_id' => $purchaseOrder->id]) }}" class="dt-button btn btn-success me-1">
                            <i class="fas fa-truck"></i> Buat DO
                        </a>
                        @endif
                        <a href="{{ route('purchase-order.print', $purchaseOrder->id) }}" class="dt-button create-new btn btn-info me-1" target="_blank">
                            <i class="fas fa-file-pdf"></i> Cetak PDF
                        </a>
                        <a href="{{ route('purchase-order.print-browser', $purchaseOrder->id) }}" class="dt-button create-new btn btn-secondary me-1" target="_blank">
                            <i class="fas fa-print"></i> Print
                        </a>
                        <a href="{{ route('purchase-order.index') }}" class="dt-button create-new btn btn-warning me-1">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        @can('purchase-order-edit')
                        @if(in_array($purchaseOrder->status, ['draft', 'rejected']))
                        <a href="{{ route('purchase-order.edit', $purchaseOrder->id) }}" class="dt-button create-new btn btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        @endif
                        @endcan
                        @if($purchaseOrder->canBeRevised())
                        <a href="#" onclick="checkPORevisionEligibility({{ $purchaseOrder->id }})" class="dt-button btn btn-warning me-1">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        @endif
                        @if($purchaseOrder->revisi_no > 0)
                        <a href="{{ route('purchase-order.revision-history', $purchaseOrder->id) }}" class="dt-button btn btn-info me-1">
                            <i class="fas fa-history"></i> History Revisi
                        </a>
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
                                    <span class="badge bg-{{ $purchaseOrder->status_color }}">
                                        {{ $purchaseOrder->status_label }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Priority:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $purchaseOrder->priority_color }}">
                                        {{ $purchaseOrder->priority_label }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Total Amount:</strong></td>
                                <td><strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Created:</strong></td>
                                <td>{{ $purchaseOrder->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Attendance:</strong></td>
                                <td>{{ $purchaseOrder->attendance ?? '-' }}</td>
                            </tr>
                            @if($purchaseOrder->isRevision())
                            <tr>
                                <td><strong>Revisi:</strong></td>
                                <td>
                                    <span class="badge bg-warning">Revisi ke-{{ $purchaseOrder->revisi_no }}</span>
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>

                @if($purchaseOrder->isRevision())
                <div class="row mt-2">
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Informasi Revisi</h6>
                            <p class="mb-1">Ini adalah revisi ke-{{ $purchaseOrder->revisi_no }} dari PO yang sama</p>
                            <p class="mb-0">History revisi dapat dilihat di menu "History Revisi"</p>
                        </div>
                    </div>
                </div>
                @endif

                @if($purchaseOrder->orderLists->count() > 0)
                <div class="row">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label"><strong>Order List Terkait:</strong></label>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nomor OL</th>
                                            <th>Unit</th>
                                            <th>Category</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($purchaseOrder->orderLists as $index => $ol)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <a href="{{ route('order-list.show', $ol->id) }}" target="_blank">
                                                    {{ $ol->nomor_ol }}
                                                </a>
                                            </td>
                                            <td>{{ $ol->unit_code }} - {{ $ol->unit_name }}</td>
                                            <td>
                                                <span class="badge bg-{{ $ol->category == 'urgent' ? 'danger' : 'info' }}">
                                                    {{ ucfirst($ol->category) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $ol->status_color }}">
                                                    {{ $ol->status_label }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <hr>

                <!-- Items Section -->
                <div class="row">
                    <div class="col-12">
                        <h5>Detail Items</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th width="4%">No</th>
                                        <th width="12%">Nomor Part</th>
                                        <th width="18%">Nama Part</th>
                                        <th width="8%">Merek</th>
                                        <th width="8%">Qty Requested</th>
                                        <th width="8%">Qty Ordered</th>
                                        <th width="10%">Unit Price</th>
                                        <th width="6%">PPN %</th>
                                        <th width="6%">PPH %</th>
                                        <th width="12%">Total Price</th>
                                        <th width="8%">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchaseOrder->details as $index => $detail)
                                    @php
                                        // Use different variable name to avoid conflict with main $subtotal
                                        $itemSubtotal = $detail->qty_ordered * $detail->unit_price;
                                        $ppnAmount = ($itemSubtotal * ($detail->ppn_percentage ?? 0)) / 100;
                                        $pph23Amount = ($itemSubtotal * ($detail->pph23_percentage ?? 0)) / 100;
                                        $totalPrice = $itemSubtotal + $ppnAmount + $pph23Amount;
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $detail->nomor_part }}</td>
                                        <td>{{ $detail->nama_part }}</td>
                                        <td>{{ $detail->nama_merek ?? '-' }}</td>
                                        <td class="text-center">{{ number_format($detail->qty_requested, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ number_format($detail->qty_ordered, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ number_format($detail->ppn_percentage ?? 0, 2, ',', '.') }}%</td>
                                        <td class="text-center">{{ number_format($detail->pph23_percentage ?? 0, 2, ',', '.') }}%</td>
                                        <td class="text-end">Rp {{ number_format($totalPrice, 0, ',', '.') }}</td>
                                        <td>{{ $detail->keterangan ?: '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="9" class="text-end"><strong>Total:</strong></td>
                                        <td class="text-end">
                                            <strong>Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Biaya Tambahan Section -->
                @if($purchaseOrder->biayaTambahan->count() > 0)
                <div class="row mt-1">
                    <div class="col-12">
                        <h5>Biaya Tambahan</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="40%">Jenis Biaya</th>
                                        <th width="20%">Nominal</th>
                                        <th width="35%">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchaseOrder->biayaTambahan as $index => $biaya)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $biaya->nama_biaya }}</td>
                                        <td class="text-end">Rp {{ number_format($biaya->nominal, 0, ',', '.') }}</td>
                                        <td>{{ $biaya->keterangan ?: '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2" class="text-end"><strong>Total Biaya Tambahan:</strong></td>
                                        <td class="text-end">
                                            <strong>Rp {{ number_format($purchaseOrder->biayaTambahan->sum('nominal'), 0, ',', '.') }}</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Financial Information -->
                @if($subtotal > 0 || $totalPPN > 0 || $totalPPH23 > 0 || $discountTotal > 0)
                <div class="row mt-1">
                    <div class="col-12">
                        <h5>Informasi Financial</h5>
                        <div class="row">
                            <div class="col-md-6">
                                @if($purchaseOrder->remarks)
                                <div class="mb-3">
                                    <label class="form-label"><strong>Remarks:</strong></label>
                                    <p class="mb-0">{{ $purchaseOrder->remarks }}</p>
                                </div>
                                @endif
                                @if($purchaseOrder->payment_remarks)
                                <div class="mb-3">
                                    <label class="form-label"><strong>Payment Remarks:</strong></label>
                                    <p class="mb-0">{{ $purchaseOrder->payment_remarks }}</p>
                                </div>
                                @endif
                                @if($purchaseOrder->attendance)
                                <div class="mb-3">
                                    <label class="form-label"><strong>Attendance:</strong></label>
                                    <p class="mb-0">{{ $purchaseOrder->attendance }}</p>
                                </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="financial-summary-section">
                                    <table class="table table-borderless financial-summary-table">
                                        <tr>
                                            <td><strong>Subtotal:</strong></td>
                                            <td class="text-end">
                                                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                                {{-- Debug: {{ $purchaseOrder->details->count() }} items, Subtotal calculated: {{ $subtotal }} --}}
                                            </td>
                                        </tr>
                                        @if($discountTotal > 0)
                                        <tr>
                                            <td><strong>Discount:</strong></td>
                                            <td class="text-end">
                                                <span>Rp {{ number_format($discountTotal, 0, ',', '.') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Subtotal setelah Discount:</strong></td>
                                            <td class="text-end">
                                                <span>Rp {{ number_format($subtotalAfterDiscount, 0, ',', '.') }}</span>
                                            </td>
                                        </tr>
                                        @endif
                                        @if($totalPPN > 0)
                                        <tr>
                                            <td><strong>PPN (per item):</strong></td>
                                            <td class="text-end">
                                                <span>Rp {{ number_format($totalPPN, 0, ',', '.') }}</span>
                                            </td>
                                        </tr>
                                        @endif
                                        @if($totalPPH23 > 0)
                                        <tr>
                                            <td><strong>PPH (per item):</strong></td>
                                            <td class="text-end">
                                                <span>Rp {{ number_format($totalPPH23, 0, ',', '.') }}</span>
                                            </td>
                                        </tr>
                                        @endif
                                        @if($biayaTambahanTotal > 0)
                                        <tr>
                                            <td><strong>Biaya Tambahan:</strong></td>
                                            <td class="text-end">
                                                <span>Rp {{ number_format($biayaTambahanTotal, 0, ',', '.') }}</span>
                                            </td>
                                        </tr>
                                        @endif
                                        <tr class="table-active">
                                            <td><strong>Grand Total:</strong></td>
                                            <td class="text-end">
                                                <strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                                <!-- Keterangan Section -->
                @if($purchaseOrder->keterangan)
                    <div class="row mt-1">
                        <div class="col-12">
                            <h6>Terms and Conditions</h6>
                            <div class="card">
                                <div class="card-body" style="padding: 5px !important;">
                                    <div class="keterangan-content">
                                        {!! $purchaseOrder->keterangan !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Status Actions -->
                @if($purchaseOrder->status == 'draft')
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Status Actions</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('purchase-order.submit', $purchaseOrder->id) }}"
                                      style="display: inline;" class="submit-po-form">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-paper-plane me-1"></i> Submit PO
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('purchase-order.cancel', $purchaseOrder->id) }}"
                                      style="display: inline;" class="cancel-po-form">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-times me-1"></i> Cancel PO
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($purchaseOrder->status == 'submitted')
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Status Actions</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('purchase-order.acknowledge', $purchaseOrder->id) }}"
                                      style="display: inline;" class="acknowledge-po-form">
                                    @csrf
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-info-circle me-1"></i> Di Ketahui
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('purchase-order.approve', $purchaseOrder->id) }}"
                                      style="display: inline;" class="approve-po-form">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check me-1"></i> Approve PO
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('purchase-order.reject', $purchaseOrder->id) }}"
                                      style="display: inline;" class="reject-po-form">
                                    @csrf
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-times-circle me-1"></i> Reject PO
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($purchaseOrder->status == 'acknowledged')
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Status Actions</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('purchase-order.approve', $purchaseOrder->id) }}"
                                      style="display: inline;" class="approve-po-form">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check me-1"></i> Approve PO
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('purchase-order.reject', $purchaseOrder->id) }}"
                                      style="display: inline;" class="reject-po-form">
                                    @csrf
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-times-circle me-1"></i> Reject PO
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($purchaseOrder->status == 'approved')
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Process Actions</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('purchase-order.process', $purchaseOrder->id) }}"
                                      style="display: inline;" class="process-po-form">
                                    @csrf
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-play me-1"></i> Process PO
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($purchaseOrder->status == 'processing')
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Complete Actions</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('purchase-order.close', $purchaseOrder->id) }}"
                                      style="display: inline;" class="close-po-form">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check-circle me-1"></i> Close PO
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Delivery Tracking Section -->
                @if($purchaseOrder->deliveryOrders->count() > 0)
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Delivery Tracking</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="mb-0">Completion Progress</h6>
                                            <span class="badge bg-success">{{ $purchaseOrder->getCompletionPercentage() }}%</span>
                                        </div>
                                        <div class="progress mb-3" style="height: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                 style="width: {{ $purchaseOrder->getCompletionPercentage() }}%"
                                                 aria-valuenow="{{ $purchaseOrder->getCompletionPercentage() }}"
                                                 aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <div class="border rounded p-2">
                                                    <h6 class="mb-0 text-primary">{{ number_format($purchaseOrder->details->sum('qty_ordered'), 0, ',', '.') }}</h6>
                                                    <small class="text-muted">Ordered</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="border rounded p-2">
                                                    <h6 class="mb-0 text-success">{{ number_format($purchaseOrder->getTotalDeliveredQuantity(), 0, ',', '.') }}</h6>
                                                    <small class="text-muted">Delivered</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="border rounded p-2">
                                                    <h6 class="mb-0 text-warning">{{ number_format($purchaseOrder->getRemainingQuantity(), 0, ',', '.') }}</h6>
                                                    <small class="text-muted">Remaining</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Delivery Orders</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>No DO</th>
                                                        <th>Status</th>
                                                        <th>Est. Arrival</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($purchaseOrder->deliveryOrders as $do)
                                                    <tr>
                                                        <td>
                                                            <a href="{{ route('delivery-order.show', $do->id) }}" class="text-primary">
                                                                {{ $do->nomor_do }}
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <span class="badge rounded-pill {{ $do->status_badge_class }}">
                                                                {{ $do->status_label }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $do->tanggal_estimasi_tiba ? $do->tanggal_estimasi_tiba->format('d/m/Y') : 'N/A' }}</td>
                                                        <td>
                                                            <a href="{{ route('delivery-order.show', $do->id) }}" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Due Date Alert -->
                @if($purchaseOrder->isOverdue())
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Overdue!</strong> PO ini sudah melewati tanggal dibutuhkan sebanyak {{ abs($purchaseOrder->getDaysUntilDue()) }} hari.
                        </div>
                    </div>
                </div>
                @elseif($purchaseOrder->getDaysUntilDue() <= 3 && $purchaseOrder->getDaysUntilDue() > 0)
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <i class="fas fa-clock me-2"></i>
                            <strong>Due Soon!</strong> PO ini akan jatuh tempo dalam {{ $purchaseOrder->getDaysUntilDue() }} hari.
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
/* Financial Summary Styling */
.financial-summary-section {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 1rem;
}

.financial-summary-table {
    margin-bottom: 0;
}

.financial-summary-table tr {
    border-bottom: 1px solid #dee2e6;
}

.financial-summary-table tr:last-child {
    border-bottom: none;
}

.financial-summary-table tr.table-active {
    background-color: #e3f2fd;
    font-weight: bold;
}

.financial-summary-table td {
    padding: 0.5rem 0;
    vertical-align: middle;
}

.financial-summary-table td:first-child {
    font-weight: 500;
}

.financial-summary-table td:last-child {
    font-family: 'Courier New', monospace;
    font-weight: 600;
}

/* Keterangan content styling */
.keterangan-content {
    font-size: 12px;
    line-height: 1.4;
}

.keterangan-content p {
    margin-bottom: 0.5rem;
}

.keterangan-content ul, .keterangan-content ol {
    margin-bottom: 0.5rem;
    padding-left: 1.5rem;
}

.keterangan-content strong {
    font-weight: 600;
}

.keterangan-content em {
    font-style: italic;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show session alerts with SweetAlert2
    @if (session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#28a745',
            confirmButtonText: 'OK'
        });
    @endif

    @if (session('error'))
        Swal.fire({
            title: 'Error!',
            text: '{{ session('error') }}',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    @endif

    // Individual form confirmations with SweetAlert2
    document.querySelectorAll('.submit-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Submit PO',
                text: 'Yakin ingin submit PO ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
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

    document.querySelectorAll('.approve-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Approve PO',
                text: 'Yakin ingin approve PO ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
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

    document.querySelectorAll('.reject-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Reject PO',
                text: 'Yakin ingin reject PO ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Reject!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    document.querySelectorAll('.acknowledge-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Acknowledge PO',
                text: 'Yakin ingin mengakui PO ini?',
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#17a2b8',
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

    document.querySelectorAll('.process-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Process PO',
                text: 'Yakin ingin process PO ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Process!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    document.querySelectorAll('.close-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Close PO',
                text: 'Yakin ingin close PO ini?',
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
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

    document.querySelectorAll('.cancel-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Cancel PO',
                text: 'Yakin ingin cancel PO ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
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

// Function to check PO revision eligibility
function checkPORevisionEligibility(poId) {
    // Check revision eligibility first
    fetch('{{ url("purchase-order") }}/' + poId + '/check-revision-eligibility')
        .then(response => response.json())
        .then(data => {
            if (data.can_revise) {
                // Redirect to edit page
                window.location.href = '{{ url("purchase-order") }}/' + poId + '/edit';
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
