@extends('layouts.admin')

@section('title', 'Purchase Invoice Detail')

@push('styles')
<style>
    .info-row {
        margin-bottom: 0.5rem;
    }
    .info-label {
        font-weight: 600;
        color: #495057;
        min-width: 150px;
        display: inline-block;
    }
    .info-value {
        color: #212529;
    }
    .amount-text {
        font-weight: 600;
        color: #2c3e50;
    }
    .status-badge {
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
    }
    .priority-badge {
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
    }
    .action-buttons {
        margin-top: 1rem;
    }
    .action-buttons .btn {
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .overdue {
        color: #e74c3c;
        font-weight: bold;
    }
</style>
@endpush

@section('content')
<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-6 col-12 mb-2">
                <h3 class="content-header-title">Purchase Invoice Detail</h3>
            </div>
            <div class="content-header-right col-md-6 col-12">
                <div class="breadcrumbs-top float-md-right">
                    <div class="breadcrumb-wrapper mr-1">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('purchase-invoice.index') }}">Purchase Invoice</a></li>
                            <li class="breadcrumb-item active">Detail</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-body">
            <!-- Invoice Header -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Invoice Information</h4>
                            <div class="heading-elements">
                                @can('purchase-invoice-edit')
                                @if(in_array($purchaseInvoice->status, ['draft', 'rejected']))
                                <a href="{{ route('purchase-invoice.edit', $purchaseInvoice->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                @endif
                                @endcan
                                
                                @can('purchase-invoice-list')
                                <a href="{{ route('purchase-invoice.print-browser', $purchaseInvoice->id) }}" class="btn btn-info" target="_blank">
                                    <i class="fas fa-print"></i> Print
                                </a>
                                @endcan
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <span class="info-label">Nomor Invoice:</span>
                                        <span class="info-value"><strong>{{ $purchaseInvoice->nomor_invoice }}</strong></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Status:</span>
                                        <span class="info-value">
                                            <span class="badge {{ $purchaseInvoice->status_badge_class }} status-badge">
                                                {{ $purchaseInvoice->status_label }}
                                            </span>
                                        </span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Priority:</span>
                                        <span class="info-value">
                                            <span class="badge {{ $purchaseInvoice->priority_badge_class }} priority-badge">
                                                {{ $purchaseInvoice->priority_label }}
                                            </span>
                                        </span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Tanggal Invoice:</span>
                                        <span class="info-value">{{ $purchaseInvoice->tanggal_invoice ? $purchaseInvoice->tanggal_invoice->format('d/m/Y') : '-' }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Tanggal Jatuh Tempo:</span>
                                        <span class="info-value {{ $purchaseInvoice->isOverdue() ? 'overdue' : '' }}">
                                            {{ $purchaseInvoice->tanggal_jatuh_tempo ? $purchaseInvoice->tanggal_jatuh_tempo->format('d/m/Y') : '-' }}
                                        </span>
                                    </div>
                                    @if($purchaseInvoice->tanggal_pembayaran)
                                    <div class="info-row">
                                        <span class="info-label">Tanggal Pembayaran:</span>
                                        <span class="info-value">{{ $purchaseInvoice->tanggal_pembayaran->format('d/m/Y') }}</span>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <span class="info-label">Supplier:</span>
                                        <span class="info-value">{{ $purchaseInvoice->supplier_name }}</span>
                                    </div>
                                    @if($purchaseInvoice->supplier_address)
                                    <div class="info-row">
                                        <span class="info-label">Alamat:</span>
                                        <span class="info-value">{{ $purchaseInvoice->supplier_address }}</span>
                                    </div>
                                    @endif
                                    @if($purchaseInvoice->supplier_phone)
                                    <div class="info-row">
                                        <span class="info-label">Telepon:</span>
                                        <span class="info-value">{{ $purchaseInvoice->supplier_phone }}</span>
                                    </div>
                                    @endif
                                    @if($purchaseInvoice->supplier_email)
                                    <div class="info-row">
                                        <span class="info-label">Email:</span>
                                        <span class="info-value">{{ $purchaseInvoice->supplier_email }}</span>
                                    </div>
                                    @endif
                                    @if($purchaseInvoice->sending_lokasi_id && $purchaseInvoice->receiving_lokasi_id)
                                    <div class="info-row">
                                        <span class="info-label">Route:</span>
                                        <span class="info-value">
                                            <span class="badge bg-info">
                                                {{ $purchaseInvoice->sendingLokasi->lokasi_nama ?? 'Unknown' }} 
                                                <i class="fas fa-arrow-right"></i> 
                                                {{ $purchaseInvoice->receivingLokasi->lokasi_nama ?? 'Unknown' }}
                                            </span>
                                        </span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            
                            @if($purchaseInvoice->keterangan)
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="info-row">
                                        <span class="info-label">Keterangan:</span>
                                        <span class="info-value">{{ $purchaseInvoice->keterangan }}</span>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Documents -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Related Documents</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @if($purchaseInvoice->purchaseOrder)
                                <div class="col-md-4">
                                    <div class="info-row">
                                        <span class="info-label">Purchase Order:</span>
                                        <span class="info-value">
                                            <a href="{{ route('purchase-order.show', $purchaseInvoice->purchaseOrder->id) }}" target="_blank">
                                                {{ $purchaseInvoice->purchaseOrder->nomor_po }}
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                @endif
                                
                                @if($purchaseInvoice->deliveryOrder)
                                <div class="col-md-4">
                                    <div class="info-row">
                                        <span class="info-label">Delivery Order:</span>
                                        <span class="info-value">
                                            <a href="{{ route('delivery-order.show', $purchaseInvoice->deliveryOrder->id) }}" target="_blank">
                                                {{ $purchaseInvoice->deliveryOrder->nomor_do }}
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                @endif
                                
                                @if($purchaseInvoice->goodsReceipt)
                                <div class="col-md-4">
                                    <div class="info-row">
                                        <span class="info-label">Goods Receipt:</span>
                                        <span class="info-value">
                                            <a href="{{ route('goods-receipt.show', $purchaseInvoice->goodsReceipt->id) }}" target="_blank">
                                                {{ $purchaseInvoice->goodsReceipt->nomor_gr }}
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial Information -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Financial Information</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <span class="info-label">Subtotal:</span>
                                        <span class="info-value amount-text">Rp {{ number_format($purchaseInvoice->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                    @if($purchaseInvoice->discount_amount > 0)
                                    <div class="info-row">
                                        <span class="info-label">Discount ({{ $purchaseInvoice->discount_percentage }}%):</span>
                                        <span class="info-value amount-text">- Rp {{ number_format($purchaseInvoice->discount_amount, 0, ',', '.') }}</span>
                                    </div>
                                    @endif
                                    @if($purchaseInvoice->tax_amount > 0)
                                    <div class="info-row">
                                        <span class="info-label">Tax ({{ $purchaseInvoice->tax_percentage }}%):</span>
                                        <span class="info-value amount-text">+ Rp {{ number_format($purchaseInvoice->tax_amount, 0, ',', '.') }}</span>
                                    </div>
                                    @endif
                                    <div class="info-row">
                                        <span class="info-label">Total Amount:</span>
                                        <span class="info-value amount-text"><strong>Rp {{ number_format($purchaseInvoice->total_amount, 0, ',', '.') }}</strong></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <span class="info-label">Paid Amount:</span>
                                        <span class="info-value amount-text">Rp {{ number_format($purchaseInvoice->paid_amount, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Remaining Amount:</span>
                                        <span class="info-value amount-text {{ $purchaseInvoice->remaining_amount > 0 ? 'text-danger' : 'text-success' }}">
                                            Rp {{ number_format($purchaseInvoice->remaining_amount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    @if($purchaseInvoice->payment_method)
                                    <div class="info-row">
                                        <span class="info-label">Payment Method:</span>
                                        <span class="info-value">{{ ucfirst(str_replace('_', ' ', $purchaseInvoice->payment_method)) }}</span>
                                    </div>
                                    @endif
                                    @if($purchaseInvoice->payment_reference)
                                    <div class="info-row">
                                        <span class="info-label">Payment Reference:</span>
                                        <span class="info-value">{{ $purchaseInvoice->payment_reference }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Invoice Details -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Invoice Details</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nomor Part</th>
                                            <th>Nama Part</th>
                                            <th>Merek</th>
                                            <th>Qty Invoiced</th>
                                            <th>Qty Received</th>
                                            <th>Unit Price</th>
                                            <th>Subtotal</th>
                                            <th>Total Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($purchaseInvoice->details as $index => $detail)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $detail->nomor_part ?? '-' }}</td>
                                            <td>{{ $detail->nama_part ?? '-' }}</td>
                                            <td>{{ $detail->nama_merek ?? '-' }}</td>
                                            <td>{{ $detail->qty_invoiced }}</td>
                                            <td>{{ $detail->qty_received }}</td>
                                            <td class="text-right">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                            <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                            <td class="text-right">Rp {{ number_format($detail->total_price, 0, ',', '.') }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="9" class="text-center">No details found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Workflow Actions -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Actions</h4>
                        </div>
                        <div class="card-body">
                            <div class="action-buttons">
                                @can('purchase-invoice-submit')
                                @if($purchaseInvoice->canBeSubmitted())
                                <form action="{{ route('purchase-invoice.submit', $purchaseInvoice->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-primary" onclick="return confirm('Submit invoice for approval?')">
                                        <i class="fas fa-paper-plane"></i> Submit
                                    </button>
                                </form>
                                @endif
                                @endcan
                                
                                @can('purchase-invoice-acknowledge')
                                @if($purchaseInvoice->canBeAcknowledged())
                                <form action="{{ route('purchase-invoice.acknowledge', $purchaseInvoice->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-info" onclick="return confirm('Acknowledge this invoice?')">
                                        <i class="fas fa-check-circle"></i> Acknowledge
                                    </button>
                                </form>
                                @endif
                                @endcan
                                
                                @can('purchase-invoice-approve')
                                @if($purchaseInvoice->canBeApproved())
                                <form action="{{ route('purchase-invoice.approve', $purchaseInvoice->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Approve this invoice?')">
                                        <i class="fas fa-thumbs-up"></i> Approve
                                    </button>
                                </form>
                                @endif
                                @endcan
                                
                                @can('purchase-invoice-pay')
                                @if($purchaseInvoice->canBePaid())
                                <button type="button" class="btn btn-success" onclick="showPaymentModal({{ $purchaseInvoice->id }}, {{ $purchaseInvoice->remaining_amount }})">
                                    <i class="fas fa-money-bill"></i> Pay
                                </button>
                                @endif
                                @endcan
                                
                                @can('purchase-invoice-delete')
                                @if(in_array($purchaseInvoice->status, ['draft', 'rejected']))
                                <form action="{{ route('purchase-invoice.destroy', $purchaseInvoice->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this invoice?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                                @endif
                                @endcan
                                
                                <a href="{{ route('purchase-invoice.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Record Payment</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="paymentForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="paid_amount">Payment Amount</label>
                        <input type="number" name="paid_amount" id="paid_amount" class="form-control" step="0.01" required>
                        <small class="form-text text-muted">Remaining amount: <span id="remainingAmount"></span></small>
                    </div>
                    <div class="form-group">
                        <label for="payment_method">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="form-control">
                            <option value="">Select payment method</option>
                            <option value="cash">Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="check">Check</option>
                            <option value="credit_card">Credit Card</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="payment_reference">Payment Reference</label>
                        <input type="text" name="payment_reference" id="payment_reference" class="form-control" placeholder="Reference number, check number, etc.">
                    </div>
                    <div class="form-group">
                        <label for="tanggal_pembayaran">Payment Date</label>
                        <input type="date" name="tanggal_pembayaran" id="tanggal_pembayaran" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Set default payment date
    $('#tanggal_pembayaran').val(new Date().toISOString().split('T')[0]);
});

function showPaymentModal(invoiceId, remainingAmount) {
    $('#paymentForm').attr('action', `/purchase-invoice/${invoiceId}/pay`);
    $('#paid_amount').val(remainingAmount);
    $('#remainingAmount').text('Rp ' + remainingAmount.toLocaleString('id-ID'));
    $('#paymentModal').modal('show');
}

// Number formatting for payment amount
$('#paid_amount').on('input', function() {
    let value = $(this).val();
    if (value) {
        $(this).val(parseFloat(value).toFixed(2));
    }
});
</script>
@endpush 