{{-- Modal Pilih Supplier untuk Print/Download --}}
<div class="modal fade" id="modalSupplierPrint" tabindex="-1" aria-labelledby="modalSupplierPrintLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalSupplierPrintLabel">Pilih Supplier</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="form-check mb-2">
          <input class="form-check-input" type="checkbox" id="selectAllSupplier">
          <label class="form-check-label" for="selectAllSupplier">Select All</label>
        </div>
        <div id="supplier-list-modal"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="processSelectedSupplier">Proses</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    let selectedInquiryId = null;
    let suppliers = [];
    let actionType = '';

    // Show modal on Print Browser click
    $('.btn-print-browser').on('click', function(e) {
        e.preventDefault();
        selectedInquiryId = $(this).data('inquiry-id');
        suppliers = $(this).data('suppliers');
        actionType = 'print-browser';
        showSupplierModal();
    });

    // Show modal on Download PDF click
    $('.btn-download-pdf').on('click', function(e) {
        e.preventDefault();
        selectedInquiryId = $(this).data('inquiry-id');
        suppliers = $(this).data('suppliers');
        actionType = 'download-pdf';
        showSupplierModal();
    });

    // Show modal on Print Feedback click
    $('.btn-print-feedback').on('click', function(e) {
        e.preventDefault();

        // Show loading state on main button
        var $btn = $(this);
        var $btnText = $btn.find('.btn-text');
        var originalText = $btnText.text();
        $btn.prop('disabled', true);
        $btnText.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...');

        selectedInquiryId = $(this).data('inquiry-id');
        suppliers = $(this).data('suppliers');
        actionType = 'print-feedback';
        showSupplierModal();

        // Reset button after modal shows
        setTimeout(function() {
            $btn.prop('disabled', false);
            $btnText.text(originalText);
        }, 500);
    });

    function showSupplierModal() {
        let html = '';
        suppliers.forEach(function(supplier) {
            html += `<div class="form-check">
                <input class="form-check-input supplier-checkbox" type="checkbox" value="${supplier.id}" id="supplier_${supplier.id}" checked>
                <label class="form-check-label" for="supplier_${supplier.id}">${supplier.nama_supplier}</label>
            </div>`;
        });
        $('#supplier-list-modal').html(html);
        $('#selectAllSupplier').prop('checked', true);

        // Update modal title and button text based on action type
        if (actionType === 'print-browser') {
            $('#modalSupplierPrintLabel').text('Pilih Supplier untuk Print');
            $('#processSelectedSupplier').text('Print');
        } else if (actionType === 'download-pdf') {
            $('#modalSupplierPrintLabel').text('Pilih Supplier untuk Download PDF');
            $('#processSelectedSupplier').text('Download PDF');
        } else if (actionType === 'print-feedback') {
            $('#modalSupplierPrintLabel').text('Pilih Supplier untuk Print Feedback');
            $('#processSelectedSupplier').text('Print Feedback');
        }

        $('#modalSupplierPrint').modal('show');
    }

    // Select All
    $('#selectAllSupplier').on('change', function() {
        $('.supplier-checkbox').prop('checked', $(this).is(':checked'));
    });

    // Uncheck Select All if any supplier unchecked
    $(document).on('change', '.supplier-checkbox', function() {
        if ($('.supplier-checkbox:checked').length === $('.supplier-checkbox').length) {
            $('#selectAllSupplier').prop('checked', true);
        } else {
            $('#selectAllSupplier').prop('checked', false);
        }
    });

    // Process sesuai pilihan
    $('#processSelectedSupplier').on('click', function() {
        var selected = $('.supplier-checkbox:checked').map(function(){ return this.value; }).get();
        if(selected.length === 0) {
            alert('Pilih minimal satu supplier!');
            return;
        }

        // Show loading state
        var $btn = $(this);
        var originalText = $btn.text();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...');

        if (actionType === 'print-browser') {
            window.open('/inquiry/' + selectedInquiryId + '/print-browser?suppliers=' + selected.join(','), '_blank');
        } else if (actionType === 'download-pdf') {
            window.open('/inquiry/' + selectedInquiryId + '/print?suppliers=' + selected.join(','), '_blank');
        } else if (actionType === 'print-feedback') {
            window.open('/inquiry/' + selectedInquiryId + '/print-feedback?suppliers=' + selected.join(','), '_blank');
        }

        // Reset button after a short delay
        setTimeout(function() {
            $btn.prop('disabled', false).text(originalText);
            $('#modalSupplierPrint').modal('hide');
        }, 1000);
    });
});
</script>
@endpush
