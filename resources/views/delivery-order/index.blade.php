@extends('layouts.admin')

@section('title', 'Delivery Order')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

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

                                <th width="10%">Status</th>
                                <th width="8%">Priority</th>
                                <th width="12%">Total Items</th>
                                <th width="15%">Cross-Location</th>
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
                                    @if($deliveryOrder->sending_lokasi_id && $deliveryOrder->receiving_lokasi_id)
                                        <span class="badge bg-info">
                                            {{ $deliveryOrder->sendingLokasi->lokasi_nama ?? 'Unknown' }} 
                                            <i class="fas fa-arrow-right"></i> 
                                            {{ $deliveryOrder->receivingLokasi->lokasi_nama ?? 'Unknown' }}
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
                                                <a class="dropdown-item" href="{{ route('delivery-order.show', $deliveryOrder) }}">
                                                    <i data-feather="eye" class="me-50"></i>
                                                    <span>View</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('delivery-order.print', $deliveryOrder->id) }}" target="_blank">
                                                    <i data-feather="file-text" class="me-50"></i>
                                                    <span>Cetak PDF</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('delivery-order.print-browser', $deliveryOrder->id) }}" target="_blank">
                                                    <i data-feather="printer" class="me-50"></i>
                                                    <span>Print</span>
                                                </a>
                                            </li>


                                            @if(in_array($deliveryOrder->status, ['draft', 'rejected']))
                                                @can('delivery-order-edit')
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('delivery-order.edit', $deliveryOrder) }}">
                                                        <i data-feather="edit-2" class="me-50"></i>
                                                        <span>Edit</span>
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
                                                            <i data-feather="trash" class="me-50"></i>
                                                            <span>Delete</span>
                                                        </button>
                                                    </form>
                                                </li>
                                                @endcan
                                            @endif

                                            {{-- Cancel Button --}}
                                            @if($deliveryOrder->canBeCancelled())
                                                @can('delivery-order-submit')
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#" onclick="confirmCancelDO({{ $deliveryOrder->id }}, '{{ $deliveryOrder->nomor_do }}')">
                                                        <i data-feather="x-circle" class="me-50"></i>
                                                        <span>Cancel</span>
                                                    </a>
                                                </li>
                                                @endcan
                                            @endif

                                            {{-- Revisi Button --}}
                                            @if($deliveryOrder->canBeRevised())
                                                @can('delivery-order-edit')
                                                <li>
                                                    <a class="dropdown-item" href="#" onclick="checkDORevisionEligibility({{ $deliveryOrder->id }})">
                                                        <i data-feather="edit-3" class="me-50"></i>
                                                        <span>Revisi</span>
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
                                <td colspan="11" class="text-center">Tidak ada data Delivery Order</td>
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

    // Function to confirm cancel DO with Sweet Alert
    function confirmCancelDO(doId, doNumber) {
        Swal.fire({
            title: 'Konfirmasi Cancel',
            text: `Apakah Anda yakin ingin membatalkan Delivery Order ${doNumber}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Cancel!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Create form and submit
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/delivery-order/${doId}/cancel`;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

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