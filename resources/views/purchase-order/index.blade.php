@extends('layouts.admin')

@section('title', 'Purchase Order')

@section('content')
<div class="row">
    <div class="col-12">
        @include('purchase-order.filter')
        
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Purchase Order</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        @can('purchase-order-create')
                        <a href="{{ route('purchase-order.create') }}" class="dt-button create-new btn btn-primary">
                            <i class="fas fa-plus"></i> Buat PO
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Data Table -->
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Nomor PO</th>
                                <th width="15%">Supplier</th>
                                <th width="10%">Tanggal PO</th>
                                <th width="10%">Status</th>
                                <th width="8%">Priority</th>
                                <th width="12%">Total Amount</th>
                                <th width="15%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchaseOrders as $index => $po)
                            <tr>
                                <td>{{ $index + 1 + ($purchaseOrders->currentPage() - 1) * $purchaseOrders->perPage() }}</td>
                                <td>
                                    <a href="{{ route('purchase-order.show', $po->id) }}" class="text-primary fw-bold">
                                        {{ $po->nomor_po }}
                                    </a>
                                </td>
                                <td>{{ $po->supplier->nama_supplier }}</td>
                                <td>{{ $po->tanggal_po->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $po->status_badge_class }}">
                                        {{ $po->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $po->priority_badge_class }}">
                                        {{ $po->priority_label }}
                                    </span>
                                </td>
                                <td class="text-end">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm dropdown-toggle" type="button" 
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                style="background: none; border: none; color: #6c757d;">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('purchase-order.show', $po->id) }}">
                                                    <i class="fas fa-eye me-1"></i> Detail
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('purchase-order.print', $po->id) }}" target="_blank">
                                                    <i class="fas fa-file-pdf me-1"></i> Cetak PDF
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('purchase-order.print-browser', $po->id) }}" target="_blank">
                                                    <i class="fas fa-print me-1"></i> Print
                                                </a>
                                            </li>
                                            @can('purchase-order-edit')
                                            @if(in_array($po->status, ['draft', 'rejected']))
                                            <li>
                                                <a class="dropdown-item" href="{{ route('purchase-order.edit', $po->id) }}">
                                                    <i class="fas fa-edit me-1"></i> Edit
                                                </a>
                                            </li>
                                            @endif
                                            @endcan
                                            @if($po->status == 'draft')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.submit', $po->id) }}" 
                                                      style="display: inline;" onsubmit="return confirm('Yakin ingin submit PO ini?')">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-paper-plane me-1"></i> Submit
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @if(in_array($po->status, ['submitted', 'acknowledged']))
                                            @can('purchase-order-approve')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.approve', $po->id) }}" 
                                                      style="display: inline;" onsubmit="return confirm('Yakin ingin approve PO ini?')">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-check me-1"></i> Approve
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.reject', $po->id) }}" 
                                                      style="display: inline;" onsubmit="return confirm('Yakin ingin reject PO ini?')">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-times-circle me-1"></i> Reject
                                                    </button>
                                                </form>
                                            </li>
                                            @endcan
                                            @can('purchase-order-acknowledge')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.acknowledge', $po->id) }}" 
                                                      style="display: inline;" onsubmit="return confirm('Yakin ingin menandai PO ini sebagai Di Ketahui?')">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-info-circle me-1"></i> Acknowledge
                                                    </button>
                                                </form>
                                            </li>
                                            @endcan
                                            @endif
                                            @if($po->status == 'approved')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.process', $po->id) }}" 
                                                      style="display: inline;" onsubmit="return confirm('Yakin ingin process PO ini?')">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-play me-1"></i> Process
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @if($po->status == 'processing')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.close', $po->id) }}" 
                                                      style="display: inline;" onsubmit="return confirm('Yakin ingin close PO ini?')">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-check-circle me-1"></i> Close
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @if(in_array($po->status, ['draft', 'submitted']))
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.cancel', $po->id) }}" 
                                                      style="display: inline;" onsubmit="return confirm('Yakin ingin cancel PO ini?')">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="fas fa-times me-1"></i> Cancel
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data Purchase Order</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($purchaseOrders->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $purchaseOrders->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 