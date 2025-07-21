@extends('layouts.admin')

@section('title', 'Delivery Order')

@section('content')
<div class="row">
    <div class="col-12">
        @include('delivery-order.filter')
        
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Delivery Order</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        @can('delivery-order-create')
                        <a href="{{ route('delivery-order.create') }}" class="dt-button create-new btn btn-primary">
                            <i class="fas fa-plus"></i> Buat DO
                        </a>
                        @endcan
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

                <!-- Data Table -->
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Nomor DO</th>
                                <th width="15%">Nomor PO</th>
                                <th width="15%">Supplier</th>
                                <th width="10%">Tanggal DO</th>
                                <th width="10%">Estimasi Tiba</th>
                                <th width="10%">Status</th>
                                <th width="8%">Priority</th>
                                <th width="12%">Total Items</th>
                                <th width="15%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deliveryOrders as $index => $deliveryOrder)
                            <tr>
                                <td>{{ $index + 1 + ($deliveryOrders->currentPage() - 1) * $deliveryOrders->perPage() }}</td>
                                <td>
                                    <a href="{{ route('delivery-order.show', $deliveryOrder) }}" class="text-primary fw-bold">
                                        {{ $deliveryOrder->nomor_do }}
                                    </a>
                                </td>
                                <td>
                                    @if($deliveryOrder->purchaseOrder)
                                        <a href="{{ route('purchase-order.show', $deliveryOrder->purchaseOrder) }}" class="text-info">
                                            {{ $deliveryOrder->purchaseOrder->nomor_po }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $deliveryOrder->supplier_name }}</td>
                                <td>{{ $deliveryOrder->tanggal_do ? $deliveryOrder->tanggal_do->format('d/m/Y') : '-' }}</td>
                                <td>{{ $deliveryOrder->tanggal_estimasi_tiba ? $deliveryOrder->tanggal_estimasi_tiba->format('d/m/Y') : '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $deliveryOrder->status_badge_class }}">
                                        {{ $deliveryOrder->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $deliveryOrder->priority_badge_class }}">
                                        {{ $deliveryOrder->priority_label }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $deliveryOrder->details_count ?? 0 }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm dropdown-toggle" type="button" 
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                style="background: none; border: none; color: #6c757d;">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('delivery-order.show', $deliveryOrder) }}">
                                                    <i class="fas fa-eye me-1"></i> Detail
                                                </a>
                                            </li>
                                            @if(in_array($deliveryOrder->status, [DeliveryOrder::STATUS_DRAFT, DeliveryOrder::STATUS_REJECTED]))
                                                @can('delivery-order-edit')
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('delivery-order.edit', $deliveryOrder) }}">
                                                        <i class="fas fa-edit me-1"></i> Edit
                                                    </a>
                                                </li>
                                                @endcan
                                                @can('delivery-order-delete')
                                                <li>
                                                    <form method="POST" action="{{ route('delivery-order.destroy', $deliveryOrder) }}" 
                                                          style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus DO ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item">
                                                            <i class="fas fa-trash me-1"></i> Hapus
                                                        </button>
                                                    </form>
                                                </li>
                                                @endcan
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center">Tidak ada data Delivery Order</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-2">
                    {{ $deliveryOrders->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Auto submit filter form when select changes
        $('.filter-select').change(function() {
            $('#filter-form').submit();
        });
    });
</script>
@endpush 