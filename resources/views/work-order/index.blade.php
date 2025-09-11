@extends('layouts.admin')

@section('title', 'Work Order')

@section('content')
<div class="row">
    <div class="col-12">
        @include('work-order.filter')
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">List Work Order</h4>
                </div>
                @can('create_work_order')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('work-order.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Buat Work Order
                            </span>
                        </a>
                    </div>
                </div>
                @endcan
            </div>
            <div class="card-body">
                <br/>
                @if (session('success'))
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: '{{ session('success') }}',
                                icon: 'success',
                                confirmButtonColor: '#28a745',
                                confirmButtonText: 'OK'
                            });
                        });
                    </script>
                @endif

                @if (session('error'))
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Swal.fire({
                                title: 'Error!',
                                text: '{{ session('error') }}',
                                icon: 'error',
                                confirmButtonColor: '#d33',
                                confirmButtonText: 'OK'
                            });
                        });
                    </script>
                @endif

                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor WO</th>
                                <th>Tanggal Periode</th>
                                <th>Unit Info</th>
                                <th>Requested By</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Processing Status</th>
                                <th>Total Items</th>
                                <th>Created At</th>
                                <th>Acknowledged</th>
                                <th>Approved</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($workOrders as $workOrder)
                            <tr>
                                <td>{{ $loop->iteration + $workOrders->firstItem() - 1 }}</td>
                                <td>{{ $workOrder->nomor_permohonan }}</td>
                                <td>{{ $workOrder->tanggal_periode ? \Carbon\Carbon::parse($workOrder->tanggal_periode)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @if($workOrder->unit_code)
                                        <div>
                                            <strong>{{ $workOrder->unit_code }}</strong>
                                            @if($workOrder->unit)
                                                <br><small>{{ $workOrder->unit->nama_unit }}</small>
                                                @if($workOrder->unit->serial_number)
                                                    <br><small class="text-muted">SN: {{ $workOrder->unit->serial_number }}</small>
                                                @endif
                                            @endif
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $workOrder->requested_by ?? '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $workOrder->priority_badge_class }} me-1">{{ $workOrder->priority_label }}</span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $workOrder->status_badge_class }} me-1">{{ $workOrder->status_label }}</span>
                                </td>
                                <td>
                                    @if($workOrder->isProcessedInOrderList())
                                        <span class="badge rounded-pill badge-light-success me-1">
                                            <i data-feather="check-circle" class="me-1" style="width: 12px; height: 12px;"></i>
                                            Processed
                                        </span>
                                    @else
                                        <span class="badge rounded-pill badge-light-secondary me-1">
                                            <i data-feather="clock" class="me-1" style="width: 12px; height: 12px;"></i>
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $workOrder->details_count ?? 0 }}</td>
                                <td>{{ $workOrder->created_at ? \Carbon\Carbon::parse($workOrder->created_at)->format('d/m/Y H:i') : '-' }}</td>
                                <td class="text-center">
                                    @if($workOrder->acknowledged_at)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check text-success font-medium-5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x text-danger font-medium-5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($workOrder->approved_at)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check text-success font-medium-5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x text-danger font-medium-5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('view_work_order')
                                            <a class="dropdown-item" href="{{ route('work-order.show', $workOrder->id) }}">
                                                <i data-feather="eye" class="me-50"></i>
                                                <span>View</span>
                                            </a>
                                            @endcan

                                            <a class="dropdown-item" href="{{ route('work-order.print', $workOrder->id) }}" target="_blank">
                                                <i data-feather="file-text" class="me-50"></i>
                                                <span>Cetak PDF</span>
                                            </a>
                                            
                                            <a class="dropdown-item" href="{{ route('work-order.print-browser', $workOrder->id) }}" target="_blank">
                                                <i data-feather="printer" class="me-50"></i>
                                                <span>Print</span>
                                            </a>

                                            @if($workOrder->status == 'draft')
                                                @can('edit_work_order')
                                                <a class="dropdown-item" href="{{ route('work-order.edit', $workOrder->id) }}">
                                                    <i data-feather="edit-2" class="me-50"></i>
                                                    <span>Edit</span>
                                                </a>
                                                @endcan
                                                @if($workOrder->requested_by_user_id == auth()->id() || $workOrder->created_by == auth()->id())
                                                <a class="dropdown-item" href="#" onclick="confirmSubmit('{{ route('work-order.submit', $workOrder->id) }}', '{{ $workOrder->nomor_permohonan }}')">
                                                    <i data-feather="send" class="me-50"></i>
                                                    <span>Submit</span>
                                                </a>
                                                @endif
                                                <a class="dropdown-item" href="#" onclick="showCancelModal({{ $workOrder->id }})">
                                                    <i data-feather="x-circle" class="me-50"></i>
                                                    <span>Cancel</span>
                                                </a>
                                            @endif

                                            @if($workOrder->status == 'submitted')
                                                @can('approve_work_order')
                                                <a class="dropdown-item" href="#" onclick="confirmApproveSubmitted('{{ route('work-order.approve', $workOrder->id) }}', '{{ $workOrder->nomor_permohonan }}')">
                                                    <i data-feather="check-square" class="me-50"></i>
                                                    <span>Approve</span>
                                                </a>
                                                @endcan
                                                <a class="dropdown-item" href="#" onclick="showCancelModal({{ $workOrder->id }})">
                                                    <i data-feather="x-circle" class="me-50"></i>
                                                    <span>Cancel</span>
                                                </a>
                                            @endif

                                            @if($workOrder->acknowledged_at == null && $workOrder->status != 'draft' && $workOrder->status != 'cancelled')
                                                @can('acknowledge_work_order')
                                                    <a class="dropdown-item" href="#" onclick="confirmAcknowledge('{{ route('work-order.acknowledge', $workOrder->id) }}', '{{ $workOrder->nomor_permohonan }}')">
                                                        <i data-feather="check" class="me-50"></i>
                                                        <span>Acknowledge</span>
                                                    </a>
                                                @endcan
                                            @endif

                                            @if($workOrder->status == 'acknowledged')
                                                @can('approve_work_order')
                                                <a class="dropdown-item" href="#" onclick="confirmApprove('{{ route('work-order.approve', $workOrder->id) }}', '{{ $workOrder->nomor_permohonan }}')">
                                                    <i data-feather="check-square" class="me-50"></i>
                                                    <span>Approve</span>
                                                </a>
                                                @endcan
                                            @endif

                                            @if($workOrder->status == 'approved' && !$workOrder->isProcessedInOrderList())
                                                <a class="dropdown-item" href="#" onclick="confirmClose('{{ route('work-order.close', $workOrder->id) }}', '{{ $workOrder->nomor_permohonan }}')">
                                                    <i data-feather="lock" class="me-50"></i>
                                                    <span>Close</span>
                                                </a>
                                            @endif

                                            @if($workOrder->status == 'draft')
                                                @can('delete_work_order')
                                                <a class="dropdown-item" href="#" onclick="confirmDelete('{{ route('work-order.destroy', $workOrder->id) }}', '{{ $workOrder->nomor_permohonan }}')">
                                                    <i data-feather="trash" class="me-50"></i>
                                                    <span>Delete</span>
                                                </a>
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
                        {{ $workOrders->appends(request()->query())->links() }}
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
                <h5 class="modal-title" id="cancelModalLabel">Cancel Work Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="cancelForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="cancelled_reason" class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="cancelled_reason" name="cancelled_reason" rows="3" required placeholder="Masukkan alasan pembatalan work order..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Cancel Work Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
function showCancelModal(workOrderId) {
    document.getElementById('cancelForm').action = '{{ url("work-order") }}/' + workOrderId + '/cancel';
    document.getElementById('cancelled_reason').value = '';
    new bootstrap.Modal(document.getElementById('cancelModal')).show();
}

// SweetAlert2 Confirmation Functions
function confirmSubmit(url, nomorWO) {
    Swal.fire({
        title: 'Konfirmasi Submit',
        text: `Apakah Anda yakin ingin submit Work Order "${nomorWO}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#17a2b8',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Submit!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

function confirmAcknowledge(url, nomorWO) {
    Swal.fire({
        title: 'Konfirmasi Acknowledge',
        text: `Apakah Anda yakin ingin mengakui Work Order "${nomorWO}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Acknowledge!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

function confirmApproveSubmitted(url, nomorWO) {
    Swal.fire({
        title: 'Konfirmasi Approve',
        text: `Apakah Anda yakin ingin approve Work Order "${nomorWO}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Approve!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

function confirmApprove(url, nomorWO) {
    Swal.fire({
        title: 'Konfirmasi Approve',
        text: `Apakah Anda yakin ingin approve Work Order "${nomorWO}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Approve!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

function confirmClose(url, nomorWO) {
    Swal.fire({
        title: 'Konfirmasi Close',
        text: `Apakah Anda yakin ingin close Work Order "${nomorWO}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Close!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

function confirmDelete(url, nomorWO) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Apakah Anda yakin ingin menghapus Work Order "${nomorWO}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Create form and submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Initialize Feather icons
if (typeof feather !== 'undefined') {
    feather.replace();
}
</script>
@endpush
