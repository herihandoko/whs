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
                            <i data-feather="plus"></i> Buat PO
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Data Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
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
                                    <span class="badge bg-{{ $po->status_color }}">
                                        {{ $po->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $po->priority_color }}">
                                        {{ $po->priority_label }}
                                    </span>
                                </td>
                                <td class="text-end">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('purchase-order.show', $po->id) }}">
                                                    <i data-feather="eye" class="me-1"></i> Detail
                                                </a>
                                            </li>
                                            @can('edit purchase-order')
                                            @if(in_array($po->status, ['draft', 'rejected']))
                                            <li>
                                                <a class="dropdown-item" href="{{ route('purchase-order.edit', $po->id) }}">
                                                    <i data-feather="edit" class="me-1"></i> Edit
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
                                                        <i data-feather="send" class="me-1"></i> Submit
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @if($po->status == 'submitted')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.approve', $po->id) }}" 
                                                      style="display: inline;" onsubmit="return confirm('Yakin ingin approve PO ini?')">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i data-feather="check" class="me-1"></i> Approve
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.reject', $po->id) }}" 
                                                      style="display: inline;" onsubmit="return confirm('Yakin ingin reject PO ini?')">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i data-feather="x-circle" class="me-1"></i> Reject
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @if($po->status == 'approved')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.process', $po->id) }}" 
                                                      style="display: inline;" onsubmit="return confirm('Yakin ingin process PO ini?')">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i data-feather="play" class="me-1"></i> Process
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
                                                        <i data-feather="check-circle" class="me-1"></i> Close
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
                                                        <i data-feather="x" class="me-1"></i> Cancel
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