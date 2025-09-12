@extends('layouts.admin')

@section('title', 'Purchase Invoice Detail')

@push('styles')
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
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
<div class="row">
    <div class="col-12">
        <div class="content-body">
            <!-- Invoice Header -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Invoice Information</h4>
                            <div class="heading-elements">
                                @can('purchase-invoice-edit')
                                @if(in_array($purchaseInvoice->status, ['draft', 'rejected','acknowledged','pending_approval','processed','approved','submitted']))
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
                            <!-- Header Information -->
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="30%"><strong>Nomor Invoice:</strong></td>
                                            <td><strong>{{ $purchaseInvoice->nomor_invoice }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge {{ $purchaseInvoice->status_badge_class }} status-badge">
                                                    {{ $purchaseInvoice->status_label }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal Invoice:</strong></td>
                                            <td>{{ $purchaseInvoice->tanggal_invoice ? $purchaseInvoice->tanggal_invoice->format('d/m/Y') : '-' }}</td>
                                        </tr>
                                        @if($purchaseInvoice->tanggal_pembayaran)
                                        <tr>
                                            <td><strong>Tanggal Pembayaran:</strong></td>
                                            <td>{{ $purchaseInvoice->tanggal_pembayaran->format('d/m/Y') }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Supplier:</strong></td>
                                            <td>{{ $purchaseInvoice->supplier_name }}</td>
                                        </tr>
                                        @if($purchaseInvoice->supplier_address)
                                        <tr>
                                            <td><strong>Alamat:</strong></td>
                                            <td>{{ $purchaseInvoice->supplier_address }}</td>
                                        </tr>
                                        @endif
                                        @if($purchaseInvoice->supplier_phone)
                                        <tr>
                                            <td><strong>Telepon:</strong></td>
                                            <td>{{ $purchaseInvoice->supplier_phone }}</td>
                                        </tr>
                                        @endif
                                        @if($purchaseInvoice->supplier_email)
                                        <tr>
                                            <td><strong>Email:</strong></td>
                                            <td>{{ $purchaseInvoice->supplier_email }}</td>
                                        </tr>
                                        @endif
                                        @if($purchaseInvoice->sending_lokasi_id && $purchaseInvoice->receiving_lokasi_id)
                                        <tr>
                                            <td><strong>Route:</strong></td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $purchaseInvoice->sendingLokasi->lokasi_nama ?? 'Unknown' }} 
                                                    <i class="fas fa-arrow-right"></i> 
                                                    {{ $purchaseInvoice->receivingLokasi->lokasi_nama ?? 'Unknown' }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="30%"><strong>Priority:</strong></td>
                                            <td>
                                                <span class="badge {{ $purchaseInvoice->priority_badge_class }} priority-badge">
                                                    {{ $purchaseInvoice->priority_label }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tanggal Jatuh Tempo:</strong></td>
                                            <td>{{ $purchaseInvoice->tanggal_jatuh_tempo ? $purchaseInvoice->tanggal_jatuh_tempo->format('d/m/Y') : '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Subtotal:</strong></td>
                                            <td><strong>Rp {{ number_format($purchaseInvoice->subtotal, 0, ',', '.') }}</strong></td>
                                        </tr>
                                        @if($purchaseInvoice->discount_percentage > 0 || $purchaseInvoice->discount_amount > 0)
                                        <tr>
                                            <td><strong>Discount:</strong></td>
                                            <td>
                                                {{ $purchaseInvoice->discount_percentage }}% 
                                                (Rp {{ number_format($purchaseInvoice->discount_amount, 0, ',', '.') }})
                                            </td>
                                        </tr>
                                        @endif
                                        @if($purchaseInvoice->subtotal_after_discount > 0)
                                        <tr>
                                            <td><strong>Subtotal setelah Discount:</strong></td>
                                            <td><strong>Rp {{ number_format($purchaseInvoice->subtotal_after_discount, 0, ',', '.') }}</strong></td>
                                        </tr>
                                        @endif
                                        @if($purchaseInvoice->ppn_percentage > 0)
                                        <tr>
                                            <td><strong>PPN ({{ $purchaseInvoice->ppn_percentage }}%):</strong></td>
                                            <td>
                                                Rp {{ number_format($purchaseInvoice->ppn_amount, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        @endif
                                        @if($purchaseInvoice->pph23_percentage > 0)
                                        <tr>
                                            <td><strong>PPH23 ({{ $purchaseInvoice->pph23_percentage }}%):</strong></td>
                                            <td>
                                                Rp {{ number_format($purchaseInvoice->pph23_amount, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        @endif
                                        @if($purchaseInvoice->biaya_tambahan_total > 0)
                                        <tr>
                                            <td><strong>Biaya Tambahan:</strong></td>
                                            <td>
                                                Rp {{ number_format($purchaseInvoice->biaya_tambahan_total, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Grand Total:</strong></td>
                                            <td><strong>Rp {{ number_format($purchaseInvoice->total_amount, 0, ',', '.') }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Paid Amount:</strong></td>
                                            <td><strong>Rp {{ number_format($purchaseInvoice->paid_amount, 0, ',', '.') }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Remaining Amount:</strong></td>
                                            <td><strong>Rp {{ number_format($purchaseInvoice->remaining_amount, 0, ',', '.') }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Created By:</strong></td>
                                            <td>{{ $purchaseInvoice->creator ? $purchaseInvoice->creator->name : '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Created At:</strong></td>
                                            <td>{{ $purchaseInvoice->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                        @if($purchaseInvoice->keterangan)
                                        <tr>
                                            <td><strong>Keterangan:</strong></td>
                                            <td>{{ $purchaseInvoice->keterangan }}</td>
                                        </tr>
                                        @endif
                                        @if($purchaseInvoice->remarks)
                                        <tr>
                                            <td><strong>Remarks:</strong></td>
                                            <td>{{ $purchaseInvoice->remarks }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                            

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
                            <table class="table table-borderless">
                                @if($purchaseInvoice->purchaseOrder)
                                <tr>
                                    <td width="20%"><strong>Purchase Order:</strong></td>
                                    <td>
                                        <a href="{{ route('purchase-order.show', $purchaseInvoice->purchaseOrder->id) }}" target="_blank" class="text-info">
                                            {{ $purchaseInvoice->purchaseOrder->nomor_po }}
                                        </a>
                                    </td>
                                </tr>
                                @endif
                                
                                @if($purchaseInvoice->deliveryOrder)
                                <tr>
                                    <td><strong>Delivery Order:</strong></td>
                                    <td>
                                        <a href="{{ route('delivery-order.show', $purchaseInvoice->deliveryOrder->id) }}" target="_blank" class="text-info">
                                            {{ $purchaseInvoice->deliveryOrder->nomor_do }}
                                        </a>
                                    </td>
                                </tr>
                                @endif
                                
                                @if($purchaseInvoice->goodsReceipt)
                                <tr>
                                    <td><strong>Goods Receipt:</strong></td>
                                    <td>
                                        <a href="{{ route('goods-receipt.show', $purchaseInvoice->goodsReceipt->id) }}" target="_blank" class="text-info">
                                            {{ $purchaseInvoice->goodsReceipt->nomor_gr }}
                                        </a>
                                    </td>
                                </tr>
                                @endif
                            </table>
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
                            <table class="table table-borderless">
                                <tr>
                                    <td width="20%"><strong>Subtotal:</strong></td>
                                    <td><strong>Rp {{ number_format($purchaseInvoice->subtotal, 0, ',', '.') }}</strong></td>
                                </tr>
                                @if($purchaseInvoice->discount_percentage > 0 || $purchaseInvoice->discount_amount > 0)
                                <tr>
                                    <td><strong>Discount ({{ $purchaseInvoice->discount_percentage }}%):</strong></td>
                                    <td class="text-danger">- Rp {{ number_format($purchaseInvoice->discount_amount, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                @if($purchaseInvoice->subtotal_after_discount > 0)
                                <tr>
                                    <td><strong>Subtotal setelah Discount:</strong></td>
                                    <td><strong>Rp {{ number_format($purchaseInvoice->subtotal_after_discount, 0, ',', '.') }}</strong></td>
                                </tr>
                                @endif
                                @if($purchaseInvoice->ppn_percentage > 0)
                                <tr>
                                    <td><strong>PPN ({{ $purchaseInvoice->ppn_percentage }}%):</strong></td>
                                    <td class="text-success">+ Rp {{ number_format($purchaseInvoice->ppn_amount, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                @if($purchaseInvoice->pph23_percentage > 0)
                                <tr>
                                    <td><strong>PPH23 ({{ $purchaseInvoice->pph23_percentage }}%):</strong></td>
                                    <td class="text-success">+ Rp {{ number_format($purchaseInvoice->pph23_amount, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                @if($purchaseInvoice->biaya_tambahan_total > 0)
                                <tr>
                                    <td><strong>Biaya Tambahan:</strong></td>
                                    <td class="text-success">+ Rp {{ number_format($purchaseInvoice->biaya_tambahan_total, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td><strong>Grand Total:</strong></td>
                                    <td><strong>Rp {{ number_format($purchaseInvoice->total_amount, 0, ',', '.') }}</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Paid Amount:</strong></td>
                                    <td>Rp {{ number_format($purchaseInvoice->paid_amount, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Remaining Amount:</strong></td>
                                    <td class="{{ $purchaseInvoice->remaining_amount > 0 ? 'text-danger' : 'text-success' }}">
                                        <strong>Rp {{ number_format($purchaseInvoice->remaining_amount, 0, ',', '.') }}</strong>
                                    </td>
                                </tr>
                                @if($purchaseInvoice->payment_method)
                                <tr>
                                    <td><strong>Payment Method:</strong></td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $purchaseInvoice->payment_method)) }}</td>
                                </tr>
                                @endif
                                @if($purchaseInvoice->payment_reference)
                                <tr>
                                    <td><strong>Payment Reference:</strong></td>
                                    <td>{{ $purchaseInvoice->payment_reference }}</td>
                                </tr>
                                @endif
                            </table>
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
                                <button type="button" class="btn btn-primary" onclick="confirmSubmit({{ $purchaseInvoice->id }})">
                                    <i class="fas fa-paper-plane"></i> Submit
                                </button>
                                @endif
                                @endcan
                                
                                @can('purchase-invoice-acknowledge')
                                @if($purchaseInvoice->canBeAcknowledged())
                                <button type="button" class="btn btn-info" onclick="confirmAcknowledge({{ $purchaseInvoice->id }})">
                                    <i class="fas fa-check-circle"></i> Acknowledge
                                </button>
                                @endif
                                @endcan
                                
                                @can('purchase-invoice-approve')
                                @if($purchaseInvoice->canBeApproved())
                                <button type="button" class="btn btn-success" onclick="confirmApprove({{ $purchaseInvoice->id }})">
                                    <i class="fas fa-thumbs-up"></i> Approve
                                </button>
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
                                <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $purchaseInvoice->id }})">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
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
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script>
$(document).ready(function() {
    // Set default payment date
    $('#tanggal_pembayaran').val(new Date().toISOString().split('T')[0]);
});

// Payment Modal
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
</script>
@endpush 