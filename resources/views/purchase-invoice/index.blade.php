@extends('layouts.admin')

@section('title', 'Purchase Invoice')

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
                                            @if(in_array($invoice->status, ['draft', 'rejected']))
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
                                                <form action="{{ route('purchase-invoice.submit', $invoice->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-paper-plane me-1"></i> Submit
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @endcan
                                            @can('purchase-invoice-acknowledge')
                                            @if($invoice->canBeAcknowledged())
                                            <li>
                                                <form action="{{ route('purchase-invoice.acknowledge', $invoice->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-info-circle me-1"></i> Acknowledge
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @endcan
                                            @can('purchase-invoice-approve')
                                            @if($invoice->canBeApproved())
                                            <li>
                                                <form action="{{ route('purchase-invoice.approve', $invoice->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-check me-1"></i> Approve
                                                    </button>
                                                </form>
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
                                                <form action="{{ route('purchase-invoice.destroy', $invoice->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item" onclick="return confirm('Delete this invoice?')">
                                                        <i class="fas fa-trash me-1"></i> Delete
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @endcan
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
<script>
function showPaymentModal(invoiceId, remainingAmount) {
    $('#paymentForm').attr('action', `/purchase-invoice/${invoiceId}/pay`);
    $('#paid_amount').val(remainingAmount);
    $('#remainingAmount').text('Rp ' + remainingAmount.toLocaleString('id-ID'));
    $('#paymentModal').modal('show');
}
</script>
@endpush 