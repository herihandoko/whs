@extends('layouts.admin')

@section('title', 'Purchase Invoice')

@push('css')
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        @includeIf('purchase-invoice.filter')
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Purchase Invoice</h4>
                </div>
                @can('purchase-invoice-create')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('purchase-invoice.create') }}" class="dt-button create-new btn btn-primary">
                            <i data-feather="plus"></i> Tambah Invoice
                        </a>
                    </div>
                </div>
                @endcan
            </div>
            <div class="card-body" style="overflow-y: auto;">
                <div class="table-responsive mt-2" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Invoice</th>
                                <th>Nomor PO</th>
                                <th>Supplier</th>
                                <th>Tanggal Invoice</th>
                                <th>Total Amount</th>
                                <th>Paid Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchaseInvoices as $index => $invoice)
                            <tr>
                                <td>{{ $index + 1 + ($purchaseInvoices->currentPage() - 1) * $purchaseInvoices->perPage() }}</td>
                                <td>
                                    <strong>{{ $invoice->nomor_invoice }}</strong>
                                    @if($invoice->sending_lokasi_id && $invoice->receiving_lokasi_id)
                                        <br><small class="text-info">
                                            {{ $invoice->sendingLokasi->lokasi_nama ?? 'Unknown' }} 
                                            <i data-feather="arrow-right"></i> 
                                            {{ $invoice->receivingLokasi->lokasi_nama ?? 'Unknown' }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($invoice->purchaseOrder)
                                        <a href="{{ route('purchase-order.show', $invoice->purchaseOrder->id) }}" target="_blank">
                                            {{ $invoice->purchaseOrder->nomor_po }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $invoice->supplier_name }}</td>
                                <td>{{ $invoice->tanggal_invoice ? $invoice->tanggal_invoice->format('d/m/Y') : '-' }}</td>
                                <td class="fw-bold text-end">
                                    Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="fw-bold text-end">
                                    Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}
                                    @if($invoice->remaining_amount > 0)
                                        <br><small class="text-danger">
                                            Sisa: Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $invoice->status_badge_class }}">
                                        {{ $invoice->status_label }}
                                    </span>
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
                                                <a class="dropdown-item" href="{{ route('purchase-invoice.show', $invoice->id) }}">
                                                    <i class="fas fa-eye me-1"></i> Detail
                                                </a>
                                            </li>
                                            @can('purchase-invoice-edit')
                                            @if(in_array($invoice->status, ['draft', 'rejected','acknowledged','pending_approval','processed','approved','submitted']))
                                            <li>
                                                <a class="dropdown-item" href="{{ route('purchase-invoice.edit', $invoice->id) }}">
                                                    <i class="fas fa-edit me-1"></i> Edit
                                                </a>
                                            </li>
                                            @endif
                                            @endcan
                                            @can('purchase-invoice-submit')
                                            @if($invoice->canBeSubmitted())
                                            <li>
                                                <button type="button" class="dropdown-item" onclick="confirmSubmit({{ $invoice->id }})">
                                                    <i class="fas fa-paper-plane me-1"></i> Submit
                                                </button>
                                            </li>
                                            @endif
                                            @endcan
                                            @can('purchase-invoice-acknowledge')
                                            @if($invoice->canBeAcknowledged())
                                            <li>
                                                <button type="button" class="dropdown-item" onclick="confirmAcknowledge({{ $invoice->id }})">
                                                    <i class="fas fa-info-circle me-1"></i> Acknowledge
                                                </button>
                                            </li>
                                            @endif
                                            @endcan
                                            @can('purchase-invoice-approve')
                                            @if($invoice->canBeApproved())
                                            <li>
                                                <button type="button" class="dropdown-item" onclick="confirmApprove({{ $invoice->id }})">
                                                    <i class="fas fa-check me-1"></i> Approve
                                                </button>
                                            </li>
                                            @endif
                                            @endcan
                                            @can('purchase-invoice-pay')
                                            @if($invoice->canBePaid())
                                            <li>
                                                <button type="button" class="dropdown-item" onclick="showPaymentModal({{ $invoice->id }}, {{ $invoice->remaining_amount }})">
                                                    <i class="fas fa-dollar-sign me-1"></i> Pay
                                                </button>
                                            </li>
                                            @endif
                                            @endcan
                                            @can('purchase-invoice-delete')
                                            @if(in_array($invoice->status, ['draft', 'rejected']))
                                            <li>
                                                <button type="button" class="dropdown-item" onclick="confirmDelete({{ $invoice->id }})">
                                                    <i class="fas fa-trash me-1"></i> Delete
                                                </button>
                                            </li>
                                            @endif
                                            @endcan

                                            {{-- Cancel Button --}}
                                            @if($invoice->canBeCancelled())
                                                @can('purchase-invoice-submit')
                                                <li>
                                                    <button type="button" class="dropdown-item text-danger" onclick="confirmCancel({{ $invoice->id }}, '{{ $invoice->nomor_invoice }}')">
                                                        <i class="fas fa-times-circle me-1"></i> Cancel
                                                    </button>
                                                </li>
                                                @endcan
                                            @endif

                                            {{-- Revisi Button --}}
                                            @if(in_array($invoice->status, ['submitted', 'acknowledged', 'approved']))
                                                @can('purchase-invoice-edit')
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('purchase-invoice.edit', $invoice->id) }}">
                                                        <i class="fas fa-edit me-1"></i> Revisi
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
                                <td colspan="11" class="text-center">No purchase invoices found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-2">
                    {{ $purchaseInvoices->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@include('purchase-invoice.payment-modal')
@endsection

@push('scripts')
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script>
// Payment Modal
function showPaymentModal(invoiceId, remainingAmount) {
    $('#paymentForm').attr('action', `/purchase-invoice/${invoiceId}/pay`);
    $('#paid_amount').val(remainingAmount);
    $('#remainingAmount').text('Rp ' + remainingAmount.toLocaleString('id-ID'));
    $('#paymentModal').modal('show');
}

// Submit Confirmation
function confirmSubmit(invoiceId) {
    Swal.fire({
        title: 'Konfirmasi Submit',
        text: 'Apakah Anda yakin ingin submit invoice ini untuk approval?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Submit!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/purchase-invoice/${invoiceId}/submit`;
            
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

// Acknowledge Confirmation
function confirmAcknowledge(invoiceId) {
    Swal.fire({
        title: 'Konfirmasi Acknowledge',
        text: 'Apakah Anda yakin ingin acknowledge invoice ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Acknowledge!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/purchase-invoice/${invoiceId}/acknowledge`;
            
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

// Approve Confirmation
function confirmApprove(invoiceId) {
    Swal.fire({
        title: 'Konfirmasi Approve',
        text: 'Apakah Anda yakin ingin approve invoice ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Approve!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/purchase-invoice/${invoiceId}/approve`;
            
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

// Delete Confirmation
function confirmDelete(invoiceId) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'Apakah Anda yakin ingin menghapus invoice ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/purchase-invoice/${invoiceId}`;
            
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

// Cancel Confirmation
function confirmCancel(invoiceId, invoiceNumber) {
    Swal.fire({
        title: 'Konfirmasi Cancel',
        text: `Apakah Anda yakin ingin membatalkan Purchase Invoice ${invoiceNumber}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Cancel!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/purchase-invoice/${invoiceId}/cancel`;
            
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
</script>
@endpush 