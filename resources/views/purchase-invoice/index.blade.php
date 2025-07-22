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
            <div class="card-body">
                <div class="table-responsive mt-2">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Invoice</th>
                                <th>Nomor PO</th>
                                <th>Supplier</th>
                                <th>Tanggal Invoice</th>
                                <th>Jatuh Tempo</th>
                                <th>Total Amount</th>
                                <th>Paid Amount</th>
                                <th>Status</th>
                                <th>Priority</th>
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
                                <td>
                                    @if($invoice->tanggal_jatuh_tempo)
                                        <span class="{{ $invoice->isOverdue() ? 'text-danger fw-bold' : '' }}">
                                            {{ $invoice->tanggal_jatuh_tempo->format('d/m/Y') }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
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
                                    <span class="badge {{ $invoice->priority_badge_class }}">
                                        {{ $invoice->priority_label }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        @can('purchase-invoice-list')
                                        <a href="{{ route('purchase-invoice.show', $invoice->id) }}" class="btn btn-sm btn-info" title="View">
                                            <i data-feather="eye"></i>
                                        </a>
                                        @endcan
                                        @can('purchase-invoice-edit')
                                        @if(in_array($invoice->status, ['draft', 'rejected']))
                                        <a href="{{ route('purchase-invoice.edit', $invoice->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i data-feather="edit"></i>
                                        </a>
                                        @endif
                                        @endcan
                                        @can('purchase-invoice-submit')
                                        @if($invoice->canBeSubmitted())
                                        <form action="{{ route('purchase-invoice.submit', $invoice->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary" title="Submit" onclick="return confirm('Submit invoice for approval?')">
                                                <i data-feather="send"></i>
                                            </button>
                                        </form>
                                        @endif
                                        @endcan
                                        @can('purchase-invoice-acknowledge')
                                        @if($invoice->canBeAcknowledged())
                                        <form action="{{ route('purchase-invoice.acknowledge', $invoice->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-info" title="Acknowledge" onclick="return confirm('Acknowledge this invoice?')">
                                                <i data-feather="check-circle"></i>
                                            </button>
                                        </form>
                                        @endif
                                        @endcan
                                        @can('purchase-invoice-approve')
                                        @if($invoice->canBeApproved())
                                        <form action="{{ route('purchase-invoice.approve', $invoice->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Approve" onclick="return confirm('Approve this invoice?')">
                                                <i data-feather="thumbs-up"></i>
                                            </button>
                                        </form>
                                        @endif
                                        @endcan
                                        @can('purchase-invoice-pay')
                                        @if($invoice->canBePaid())
                                        <button type="button" class="btn btn-sm btn-success" title="Pay" onclick="showPaymentModal({{ $invoice->id }}, {{ $invoice->remaining_amount }})">
                                            <i data-feather="dollar-sign"></i>
                                        </button>
                                        @endif
                                        @endcan
                                        @can('purchase-invoice-delete')
                                        @if(in_array($invoice->status, ['draft', 'rejected']))
                                        <form action="{{ route('purchase-invoice.destroy', $invoice->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Delete this invoice?')">
                                                <i data-feather="trash"></i>
                                            </button>
                                        </form>
                                        @endif
                                        @endcan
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