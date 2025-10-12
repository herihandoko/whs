@extends('layouts.admin')

@section('title', 'Order List')

@section('content')
<div class="row">
    <div class="col-12">
        @include('order-list.filter')
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Order List</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        @can('view_order_list')
                        <a href="{{ route('order-list.dashboard') }}" class="dt-button btn btn-info me-1">
                            <span>
                                <i data-feather="bar-chart-2"></i> Dashboard
                            </span>
                        </a>
                        @endcan
                        @can('create_order_list')
                        <a href="{{ route('order-list.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Buat Order List
                            </span>
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <br/>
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

                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor OL</th>
                                <th>Unit Code</th>
                                <th>Unit Name</th>
                                <th>Serial Number</th>
                                <th>Category</th>
                                <th>Jenis Barang</th>
                                <th>Type</th>
                                <th>Processing Status</th>
                                <th>Status</th>
                                <th>Tanggal OL</th>
                                <th>Masa Aktif</th>
                                <th>Total Items</th>
                                <th>Updated At</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orderLists as $orderList)
                            @php
                                $processingStatus = $orderList->getProcessingStatus();
                                $processingStatusFilter = session('processing_status_filter');

                                // Skip this row if processing status filter is applied and doesn't match
                                if ($processingStatusFilter && $processingStatus['status'] !== $processingStatusFilter) {
                                    continue;
                                }
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration + $orderLists->firstItem() - 1 }}</td>
                                <td>{{ $orderList->nomor_ol }}</td>
                                <td>{{ $orderList->unit_code ?? '-' }}</td>
                                <td>{{ $orderList->unit_name ?? '-' }}</td>
                                <td>{{ $orderList->serial_number ?? '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $orderList->category_badge_class }} me-1">{{ $orderList->category_label }}</span>
                                </td>
                                <td>{{ $orderList->jenis_barang ?? '-' }}</td>
                                <td>
                                    @php
                                        $orderListType = $orderList->getOrderListType();
                                    @endphp
                                    <span class="badge rounded-pill {{ $orderListType['badge_class'] }} me-1" title="{{ $orderListType['title'] }}">{{ $orderListType['type'] }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $processingStatus['badge_class'] }}" title="{{ $processingStatus['title'] }}">{{ $processingStatus['status'] }}</span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $orderList->status_badge_class }} me-1">{{ $orderList->status_label }}</span>
                                </td>
                                <td>{{ $orderList->tanggal_ol ? $orderList->tanggal_ol->format('d/m/Y') : '-' }}</td>
                                <td>{{ $orderList->masa_aktif ? $orderList->masa_aktif->format('d/m/Y') : '-' }}</td>
                                <td>{{ $orderList->details_count ?? 0 }}</td>
                                <td>{{ $orderList->updated_at ? $orderList->updated_at->format('d/m/Y H:i') : '-' }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('view_order_list')
                                            <a class="dropdown-item" href="{{ route('order-list.show', $orderList->id) }}">
                                                <i class="fas fa-eye me-50"></i>
                                                <span>View</span>
                                            </a>
                                            @endcan

                                            <a class="dropdown-item" href="{{ route('order-list.print', $orderList->id) }}" target="_blank">
                                                <i class="fas fa-file-pdf me-50"></i>
                                                <span>Cetak PDF</span>
                                            </a>

                                            <a class="dropdown-item" href="{{ route('order-list.print-browser', $orderList->id) }}" target="_blank">
                                                <i class="fas fa-print me-50"></i>
                                                <span>Print</span>
                                            </a>

                                            @if(in_array($orderList->status, ['draft', 'revision', 'processed_to_po']))
                                                @can('edit_order_list')
                                                @php
                                                    $processingStatus = $orderList->getProcessingStatus();
                                                @endphp
                                                @if($processingStatus['status'] !== 'Expired')
                                                <a class="dropdown-item" href="{{ route('order-list.edit', $orderList->id) }}">
                                                    <i class="fas fa-edit me-50"></i>
                                                    <span>Edit</span>
                                                </a>
                                                @else
                                                <a class="dropdown-item" href="#" onclick="showExpiredAlert()">
                                                    <i class="fas fa-edit me-50"></i>
                                                    <span>Edit</span>
                                                </a>
                                                @endif
                                                @endcan
                                            @endif

                                            @if($orderList->status == 'draft')
                                                @can('submit_order_list')
                                                @php
                                                    $processingStatus = $orderList->getProcessingStatus();
                                                @endphp
                                                @if($processingStatus['status'] !== 'Expired')
                                                <a class="dropdown-item" href="#" onclick="confirmSubmitOrderList({{ $orderList->id }})">
                                                    <i class="fas fa-paper-plane me-50"></i>
                                                    <span>Submit ke HO</span>
                                                </a>
                                                @else
                                                <a class="dropdown-item" href="#" onclick="showExpiredAlert()">
                                                    <i class="fas fa-paper-plane me-50"></i>
                                                    <span>Submit ke HO</span>
                                                </a>
                                                @endif
                                                @endcan
                                                @can('cancel_order_list')
                                                @if($processingStatus['status'] !== 'Expired')
                                                <a class="dropdown-item" href="#" onclick="showCancelModal({{ $orderList->id }})">
                                                    <i class="fas fa-times-circle me-50"></i>
                                                    <span>Cancel</span>
                                                </a>
                                                @else
                                                <a class="dropdown-item" href="#" onclick="showExpiredAlert()">
                                                    <i class="fas fa-times-circle me-50"></i>
                                                    <span>Cancel</span>
                                                </a>
                                                @endif
                                                @endcan
                                            @endif

                                            @if($orderList->status == 'submitted')
                                                @can('edit_order_list')
                                                @php
                                                    $processingStatus = $orderList->getProcessingStatus();
                                                @endphp
                                                @if($processingStatus['status'] !== 'Expired')
                                                <a class="dropdown-item" href="#" onclick="showRevisionModal({{ $orderList->id }}, '{{ $orderList->nomor_ol }}')">
                                                    <i class="fas fa-edit me-50"></i>
                                                    <span>Edit</span>
                                                </a>
                                                @else
                                                <a class="dropdown-item" href="#" onclick="showExpiredAlert()">
                                                    <i class="fas fa-edit me-50"></i>
                                                    <span>Edit</span>
                                                </a>
                                                @endif
                                                @endcan
                                                @can('cancel_order_list')
                                                @if($processingStatus['status'] !== 'Expired')
                                                <a class="dropdown-item" href="#" onclick="showCancelModal({{ $orderList->id }})">
                                                    <i class="fas fa-times-circle me-50"></i>
                                                    <span>Cancel</span>
                                                </a>
                                                @else
                                                <a class="dropdown-item" href="#" onclick="showExpiredAlert()">
                                                    <i class="fas fa-times-circle me-50"></i>
                                                    <span>Cancel</span>
                                                </a>
                                                @endif
                                                @endcan
                                            @endif

                                            @if($orderList->status == 'revision')
                                                @can('edit_order_list')
                                                @php
                                                    $processingStatus = $orderList->getProcessingStatus();
                                                @endphp
                                                @if($processingStatus['status'] !== 'Expired')
                                                <a class="dropdown-item" href="#" onclick="confirmResubmitOrderList({{ $orderList->id }})">
                                                    <i class="fas fa-paper-plane me-50"></i>
                                                    <span>Submit Ulang</span>
                                                </a>
                                                @else
                                                <a class="dropdown-item" href="#" onclick="showExpiredAlert()">
                                                    <i class="fas fa-paper-plane me-50"></i>
                                                    <span>Submit Ulang</span>
                                                </a>
                                                @endif
                                                @endcan
                                            @endif

                                            @if(in_array($orderList->status, ['processed_to_po', 'outstanding_po']))
                                                @can('close_order_list')
                                                <a class="dropdown-item" href="#" onclick="confirmCloseOrderList({{ $orderList->id }})">
                                                    <i fas fa-lock class="me-50"></i>
                                                    <span>Close</span>
                                                </a>
                                                @endcan
                                            @endif

                                            @if($orderList->status == 'draft')
                                                @can('delete_order_list')
                                                <form action="{{ route('order-list.destroy', $orderList->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item" onclick="return confirmDeleteOrderList(event)">
                                                        <i fas fa-trash class="me-50"></i>
                                                        <span>Delete</span>
                                                    </button>
                                                </form>
                                                @endcan
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="13" class="text-center">Data tidak ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $orderLists->appends(request()->query())->links() }}
                    </div>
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
                <h5 class="modal-title" id="cancelModalLabel">Cancel Order List</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="cancelForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="cancelled_reason" class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="cancelled_reason" name="cancelled_reason" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Cancel Order List</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
function showCancelModal(orderListId) {
    document.getElementById('cancelForm').action = '{{ url("order-list") }}/' + orderListId + '/cancel';
    document.getElementById('cancelled_reason').value = '';
    new bootstrap.Modal(document.getElementById('cancelModal')).show();
}

function showRevisionModal(orderListId, olNumber) {
    // Check revision eligibility first
    fetch('{{ url("order-list") }}/' + orderListId + '/check-revision-eligibility')
        .then(response => response.json())
        .then(data => {
            if (data.can_revise) {
                // Show confirmation dialog for editing
                Swal.fire({
                    title: 'Konfirmasi Edit',
                    text: 'Anda yakin ingin edit OL Number ' + olNumber + '?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Edit!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect to revision form like PO does
                        window.location.href = '{{ url("order-list") }}/' + orderListId + '/revision-form';
                    }
                });
            } else {
                // Show SweetAlert with error message for related PO/DO
                Swal.fire({
                    title: 'Tidak Dapat Diedit',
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
                text: 'Terjadi kesalahan saat mengecek kelayakan edit.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
}

function confirmSubmitOrderList(orderListId) {
    Swal.fire({
        title: 'Konfirmasi Submit',
        text: 'Apakah Anda yakin ingin submit Order List ini ke HO?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Submit!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '{{ url("order-list") }}/' + orderListId + '/submit';
        }
    });
}

function showExpiredAlert() {
    Swal.fire({
        title: 'Tidak Dapat Diproses',
        text: 'Order List tidak bisa di edit atau di cancel karena OL sudah expired',
        icon: 'warning',
        confirmButtonText: 'OK'
    });
}

function confirmCloseOrderList(orderListId) {
    Swal.fire({
        title: 'Konfirmasi Close',
        text: 'Apakah Anda yakin ingin close Order List ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Close!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '{{ url("order-list") }}/' + orderListId + '/close';
        }
    });
}

function confirmResubmitOrderList(orderListId) {
    Swal.fire({
        title: 'Konfirmasi Submit Ulang',
        text: 'Apakah Anda yakin ingin submit ulang Order List ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Submit Ulang!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '{{ url("order-list") }}/' + orderListId + '/submit';
        }
    });
}

function confirmDeleteOrderList(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'Apakah Anda yakin ingin menghapus Order List ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit the form
            event.target.closest('form').submit();
        }
    });
}


</script>
@endpush
