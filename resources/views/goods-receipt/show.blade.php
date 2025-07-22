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
                            <form action="{{ route('goods-receipt.acknowledge', $goodsReceipt) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-primary mr-1">
                                    <i class="fas fa-check"></i> Acknowledge
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeApproved())
                            @can('goods-receipt-approve')
                            <form action="{{ route('goods-receipt.approve', $goodsReceipt) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success mr-1">
                                    <i class="fas fa-check-circle"></i> Approve
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeInspected())
                            @can('goods-receipt-inspect')
                            <form action="{{ route('goods-receipt.inspect', $goodsReceipt) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-warning mr-1">
                                    <i class="fas fa-search"></i> Inspect
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeReceived())
                            @can('goods-receipt-receive')
                            <form action="{{ route('goods-receipt.receive', $goodsReceipt) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-download"></i> Receive
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeClosed())
                            @can('goods-receipt-close')
                            <form action="{{ route('goods-receipt.close', $goodsReceipt) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-dark">
                                    <i class="fas fa-lock"></i> Close
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif

                        @if($goodsReceipt->canBeCancelled())
                            @can('goods-receipt-cancel')
                            <form action="{{ route('goods-receipt.cancel', $goodsReceipt) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger mr-1" onclick="return confirm('Yakin ingin membatalkan GR ini?')">
                                    <i class="fas fa-times"></i> Cancel
                                </button>&nbsp;
                            </form>
                            @endcan
                        @endif
                    </div>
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
                        <div class="alert-body">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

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
                                <td><strong>Nomor DO</strong></td>
                                <td>:</td>
                                <td>
                                    @if($goodsReceipt->deliveryOrder)
                                        <a href="{{ route('delivery-order.show', $goodsReceipt->deliveryOrder) }}" class="text-info">
                                            {{ $goodsReceipt->deliveryOrder->nomor_do }}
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
                                        <td class="text-end">{{ number_format($detail->total_price, 0) }}</td>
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