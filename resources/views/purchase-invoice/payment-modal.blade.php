<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Record Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="paymentForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-2">
                        <label for="paid_amount" class="form-label">Payment Amount</label>
                        <input type="number" name="paid_amount" id="paid_amount" class="form-control" step="0.01" required>
                        <small class="form-text text-muted">Remaining amount: <span id="remainingAmount"></span></small>
                    </div>
                    <div class="mb-2">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="form-control">
                            <option value="">Pilih metode pembayaran</option>
                            <option value="cash">Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="check">Check</option>
                            <option value="credit_card">Credit Card</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="payment_reference" class="form-label">Payment Reference</label>
                        <input type="text" name="payment_reference" id="payment_reference" class="form-control" placeholder="Reference number, check number, etc.">
                    </div>
                    <div class="mb-2">
                        <label for="tanggal_pembayaran" class="form-label">Payment Date</label>
                        <input type="date" name="tanggal_pembayaran" id="tanggal_pembayaran" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i data-feather="x"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i data-feather="save"></i> Record Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
$(document).ready(function() {
    $('#tanggal_pembayaran').val(new Date().toISOString().split('T')[0]);
});
$('#paid_amount').on('input', function() {
    let value = $(this).val();
    if (value) {
        $(this).val(parseFloat(value).toFixed(2));
    }
});
</script>
@endpush 