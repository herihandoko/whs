@extends('layouts.admin')

@section('title', 'Goods Receipt')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        @include('goods-receipt.filter')
        
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Goods Receipt</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        @can('goods-receipt-create')
                        <a href="{{ route('goods-receipt.create') }}" class="dt-button create-new btn btn-primary">
                            <i class="fas fa-plus"></i> Buat GR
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
                                <th width="15%">Nomor GR</th>
                                <th width="15%">Nomor DO</th>
                                <th width="15%">Supplier</th>
                                <th width="10%">Tanggal GR</th>
                                <th width="10%">Tanggal Penerimaan</th>
                                <th width="10%">Status</th>
                                <th width="8%">Priority</th>
                                <th width="12%">Total Items</th>
                                <th width="15%">Cross-Location</th>
                                <th width="15%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($goodsReceipts as $index => $goodsReceipt)
                            <tr>
                                <td>{{ $index + 1 + ($goodsReceipts->currentPage() - 1) * $goodsReceipts->perPage() }}</td>
                                <td>
                                    <a href="{{ route('goods-receipt.show', $goodsReceipt) }}" class="text-primary fw-bold">
                                        {{ $goodsReceipt->nomor_gr }}
                                    </a>
                                </td>
                                <td>
                                    @if($goodsReceipt->deliveryOrder)
                                        <a href="{{ route('delivery-order.show', $goodsReceipt->deliveryOrder) }}" class="text-info">
                                            {{ $goodsReceipt->deliveryOrder->nomor_do }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $goodsReceipt->supplier_name }}</td>
                                <td>{{ $goodsReceipt->tanggal_gr ? $goodsReceipt->tanggal_gr->format('d/m/Y') : '-' }}</td>
                                <td>{{ $goodsReceipt->tanggal_penerimaan ? $goodsReceipt->tanggal_penerimaan->format('d/m/Y') : '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $goodsReceipt->status_badge_class }}">
                                        {{ $goodsReceipt->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $goodsReceipt->priority_badge_class }}">
                                        {{ $goodsReceipt->priority_label }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $goodsReceipt->details_count ?? 0 }}</td>
                                <td>
                                    @if($goodsReceipt->sending_lokasi_id && $goodsReceipt->receiving_lokasi_id)
                                        <span class="badge bg-info">
                                            {{ $goodsReceipt->sendingLokasi->lokasi_nama ?? 'Unknown' }} 
                                            <i class="fas fa-arrow-right"></i> 
                                            {{ $goodsReceipt->receivingLokasi->lokasi_nama ?? 'Unknown' }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">Same Location</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm dropdown-toggle" type="button" 
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                style="background: none; border: none; color: #6c757d;">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('goods-receipt.show', $goodsReceipt) }}">
                                                    <i class="fas fa-eye me-1"></i> Detail
                                                </a>
                                            </li>
                                            @if(in_array($goodsReceipt->status, ['draft', 'rejected']))
                                                @can('goods-receipt-edit')
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('goods-receipt.edit', $goodsReceipt) }}">
                                                        <i class="fas fa-edit me-1"></i> Edit
                                                    </a>
                                                </li>
                                                @endcan
                                                @can('goods-receipt-delete')
                                                <li>
                                                    <form method="POST" action="{{ route('goods-receipt.destroy', $goodsReceipt) }}" 
                                                          style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus GR ini?')">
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
                                <td colspan="11" class="text-center">Tidak ada data Goods Receipt</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-2">
                    {{ $goodsReceipts->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Pastikan jQuery tersedia
        if (typeof jQuery !== 'undefined') {
            // Auto submit filter form when select changes (kecuali yang sudah pakai Select2)
            jQuery('.filter-select:not(.select2-hidden-accessible)').change(function() {
                jQuery('#filter-form').submit();
            });
        }
    });
</script>
@endpush 