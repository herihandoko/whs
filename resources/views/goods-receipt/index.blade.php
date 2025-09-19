@extends('layouts.admin')

@section('title', 'Goods Receipt')

@push('styles')
<link href="{{ asset("assets/offline/select2.min.css") }}" rel="stylesheet" />
<link href="{{ asset("assets/offline/select2-bootstrap-5-theme.min.css") }}" rel="stylesheet" />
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
                                    @elseif($goodsReceipt->purchase_order_id)
                                        <span class="badge bg-success">
                                            <i class="fas fa-truck"></i> Direct Supplier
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
                                            @if($goodsReceipt->canBeEdited())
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

                                            @if($goodsReceipt->canBeCancelled())
                                                @can('goods-receipt-delete')
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#" 
                                                       onclick="showCancelModal({{ $goodsReceipt->id }}, '{{ $goodsReceipt->nomor_gr }}')">
                                                        <i class="fas fa-times me-1"></i> Cancel
                                                    </a>
                                                </li>
                                                @endcan
                                            @endif

                                            @if($goodsReceipt->canBeRevised())
                                                @can('goods-receipt-edit')
                                                <li>
                                                    <a class="dropdown-item text-warning" href="{{ route('goods-receipt.revision-form', $goodsReceipt) }}">
                                                        <i class="fas fa-edit me-1"></i> Edit
                                                    </a>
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

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelModalLabel">Cancel Goods Receipt</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="cancelForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="cancellation_reason" class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" rows="3" required placeholder="Masukkan alasan pembatalan..."></textarea>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan. Goods Receipt akan diubah statusnya menjadi "Cancelled".
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset("assets/offline/select2.min.js") }}"></script>
<script>
    // Function to show cancel modal
    function showCancelModal(grId, grNumber) {
        const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
        const form = document.getElementById('cancelForm');
        form.action = `/goods-receipt/${grId}/cancel`;
        document.getElementById('cancelModalLabel').textContent = `Cancel Goods Receipt - ${grNumber}`;
        modal.show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Pastikan jQuery tersedia
        if (typeof jQuery !== 'undefined') {
            // Auto submit filter form when select changes (kecuali yang sudah pakai Select2)
            jQuery('.filter-select:not(.select2-hidden-accessible)').change(function() {
                jQuery('#filter-form').submit();
            });
        }

        // Cancel form submission
        document.getElementById('cancelForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const reason = document.getElementById('cancellation_reason').value.trim();
            
            if (!reason) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Alasan pembatalan harus diisi.',
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Cancel',
                text: 'Apakah Anda yakin ingin membatalkan Goods Receipt ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Cancel!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
</script>
@endpush 