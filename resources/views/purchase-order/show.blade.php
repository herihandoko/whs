@extends('layouts.admin')

@section('title', 'Detail Purchase Order')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Detail Purchase Order</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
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
                        <a href="{{ route('purchase-order.edit', $purchaseOrder->id) }}" class="dt-button create-new btn btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        @endcan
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
                                <td><strong>Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Created:</strong></td>
                                <td>{{ $purchaseOrder->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($purchaseOrder->keterangan)
                <div class="row">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label"><strong>Keterangan:</strong></label>
                            <p class="mb-0">{{ $purchaseOrder->keterangan }}</p>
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
                                        <th width="5%">No</th>
                                        <th width="15%">Nomor Part</th>
                                        <th width="20%">Nama Part</th>
                                        <th width="10%">Merek</th>
                                        <th width="10%">Qty Requested</th>
                                        <th width="10%">Qty Ordered</th>
                                        <th width="15%">Unit Price</th>
                                        <th width="15%">Total Price</th>
                                        <th width="10%">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchaseOrder->details as $index => $detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $detail->nomor_part }}</td>
                                        <td>{{ $detail->nama_part }}</td>
                                        <td>{{ $detail->nama_merek ?? '-' }}</td>
                                        <td class="text-center">{{ $detail->qty_requested }}</td>
                                        <td class="text-center">{{ $detail->qty_ordered }}</td>
                                        <td class="text-end">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($detail->qty_ordered * $detail->unit_price, 0, ',', '.') }}</td>
                                        <td>{{ $detail->keterangan ?: '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="7" class="text-end"><strong>Total:</strong></td>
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
                                      style="display: inline;" onsubmit="return confirm('Yakin ingin submit PO ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-paper-plane me-1"></i> Submit PO
                                    </button>
                                </form>
                                
                                <form method="POST" action="{{ route('purchase-order.cancel', $purchaseOrder->id) }}" 
                                      style="display: inline;" onsubmit="return confirm('Yakin ingin cancel PO ini?')">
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
                                      style="display: inline;" onsubmit="return confirm('Yakin ingin mengakui PO ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-info-circle me-1"></i> Di Ketahui
                                    </button>
                                </form>
                                
                                <form method="POST" action="{{ route('purchase-order.approve', $purchaseOrder->id) }}" 
                                      style="display: inline;" onsubmit="return confirm('Yakin ingin approve PO ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check me-1"></i> Approve PO
                                    </button>
                                </form>
                                
                                <form method="POST" action="{{ route('purchase-order.reject', $purchaseOrder->id) }}" 
                                      style="display: inline;" onsubmit="return confirm('Yakin ingin reject PO ini?')">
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
                                      style="display: inline;" onsubmit="return confirm('Yakin ingin process PO ini?')">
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
                                      style="display: inline;" onsubmit="return confirm('Yakin ingin close PO ini?')">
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
            </div>
        </div>
    </div>
</div>
@endsection 