@extends('layouts.admin')

@section('title', 'Buat Purchase Invoice')

@section('content')
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="{{ asset("assets/offline/sweetalert2.min.css") }}">
<style>
    /* Standard styling for better UX */
    .form-section {
        background: #ffffff;
        border: 1px solid #e9ecef;
        border-radius: 0.375rem;
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .form-section-header {
        display: flex;
        align-items: center;
        margin-bottom: 0.75rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e9ecef;
    }

    .form-section-header h5 {
        margin: 0;
        color: #495057;
        font-weight: 600;
        font-size: 1rem;
    }

    .form-section-header .icon {
        background: #6c757d;
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 0.5rem;
        font-size: 0.75rem;
    }

    .form-group-enhanced {
        margin-bottom: 0.75rem;
    }

    .form-label-enhanced {
        font-weight: 500;
        color: #495057;
        margin-bottom: 0.25rem;
        display: flex;
        align-items: center;
        font-size: 0.875rem;
    }

    .form-label-enhanced .required {
        color: #dc3545;
        margin-left: 0.25rem;
    }

    .form-control-enhanced {
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        transition: border-color 0.15s ease-in-out;
        font-size: 0.875rem;
    }

    .form-control-enhanced:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .info-badge {
        background: #e9ecef;
        color: #6c757d;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 500;
    }

    #invoiceDetailsTable {
        font-size: 0.75rem;
        background: white;
        border: 1px solid #dee2e6;
    }

    #invoiceDetailsTable th {
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        font-weight: 600;
        color: #495057;
        padding: 0.5rem;
        font-size: 0.75rem;
    }

    #invoiceDetailsTable td {
        vertical-align: middle;
        padding: 0.5rem;
        font-size: 0.75rem;
    }

    .financial-summary-section {
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        padding: 1rem;
    }

    .financial-summary-table td {
        padding: 0.25rem 0;
        border-bottom: 1px solid #f8f9fa;
        font-size: 0.875rem;
    }

    .financial-summary-table tr:last-child td {
        border-bottom: none;
        font-size: 1rem;
    }

    .btn-enhanced {
        border-radius: 0.25rem;
        font-weight: 500;
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
    }

    .table-responsive {
        margin-bottom: 0;
        border-radius: 0.25rem;
        overflow: hidden;
    }

    /* Compact form styling */
    .card-body {
        padding: 1rem;
    }

    .row {
        margin-left: -0.5rem;
        margin-right: -0.5rem;
    }

    .col-md-3, .col-md-4, .col-md-6, .col-md-12 {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }

    /* Smaller textarea */
    textarea.form-control {
        font-size: 0.875rem;
    }

    /* Compact table */
    .table-sm td, .table-sm th {
        padding: 0.25rem 0.5rem;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">
                        <i data-feather="file-text" class="me-2"></i>
                        Buat Purchase Invoice Baru
                    </h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('purchase-invoice.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('purchase-invoice.store') }}" id="purchaseInvoiceForm">
                    @csrf
                    <input type="hidden" name="nomor_invoice" value="{{ $invoiceNumber }}">
                    <input type="hidden" id="action_type" name="action_type" value="submit">

                    <!-- Basic Information Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="info"></i>
                            </div>
                            <h5>Informasi Dasar Invoice</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="purchase_order_id" class="form-label-enhanced">
                                        <i data-feather="file-text" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Purchase Order
                                        <span class="required">*</span>
                                    </label>
                                    <select name="purchase_order_id" id="purchase_order_id" class="form-control form-control-enhanced select2 @error('purchase_order_id') is-invalid @enderror" required>
                                        <option value="">Pilih Purchase Order</option>
                                        @foreach($purchaseOrders as $po)
                                            <option value="{{ $po->id }}" data-supplier-id="{{ $po->supplier_id }}">
                                                {{ $po->nomor_po }} - {{ $po->supplier->nama_supplier ?? 'N/A' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('purchase_order_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="supplier_id" class="form-label-enhanced">
                                        <i data-feather="truck" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Supplier
                                    </label>
                                    <select name="supplier_id" id="supplier_id" class="form-control form-control-enhanced select2" readonly>
                                        <option value="">Pilih Supplier</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="tanggal_invoice" class="form-label-enhanced">
                                        <i data-feather="calendar" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Tanggal Invoice
                                        <span class="required">*</span>
                                    </label>
                                    <input type="date" name="tanggal_invoice" id="tanggal_invoice" class="form-control form-control-enhanced @error('tanggal_invoice') is-invalid @enderror" value="{{ date('Y-m-d') }}" required>
                                    @error('tanggal_invoice')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="nomor_invoice_supplier" class="form-label-enhanced">
                                        <i data-feather="file-text" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Nomor Invoice Supplier
                                    </label>
                                    <input type="text" name="nomor_invoice_supplier" id="nomor_invoice_supplier" class="form-control form-control-enhanced @error('nomor_invoice_supplier') is-invalid @enderror" placeholder="Masukkan nomor invoice dari supplier">
                                    @error('nomor_invoice_supplier')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-enhanced">
                                    <label for="keterangan" class="form-label-enhanced">
                                        <i data-feather="message-square" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Keterangan
                                    </label>
                                    <textarea name="keterangan" id="keterangan" class="form-control form-control-enhanced @error('keterangan') is-invalid @enderror" rows="3" placeholder="Tambahkan keterangan jika diperlukan"></textarea>
                                    @error('keterangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="discount_percentage" class="form-label-enhanced">
                                        <i data-feather="percent" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Discount Percentage (%)
                                    </label>
                                    <input type="number" name="discount_percentage" id="discount_percentage" class="form-control form-control-enhanced @error('discount_percentage') is-invalid @enderror" value="0" min="0" max="100" step="0.01" oninput="updateTotals()">
                                    @error('discount_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="ppn_percentage" class="form-label-enhanced">
                                        <i data-feather="percent" class="me-1" style="width: 14px; height: 14px;"></i>
                                        PPN Percentage (%)
                                    </label>
                                    <input type="number" name="ppn_percentage" id="ppn_percentage" class="form-control form-control-enhanced @error('ppn_percentage') is-invalid @enderror" value="0" min="0" max="100" step="0.01" oninput="updateTotals()">
                                    @error('ppn_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="pph23_percentage" class="form-label-enhanced">
                                        <i data-feather="percent" class="me-1" style="width: 14px; height: 14px;"></i>
                                        PPH23 Percentage (%)
                                    </label>
                                    <input type="number" name="pph23_percentage" id="pph23_percentage" class="form-control form-control-enhanced @error('pph23_percentage') is-invalid @enderror" value="0" min="0" max="100" step="0.01" oninput="updateTotals()">
                                    @error('pph23_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="biaya_tambahan_total" class="form-label-enhanced">
                                        <i data-feather="dollar-sign" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Biaya Tambahan (Rp)
                                    </label>
                                    <input type="number" name="biaya_tambahan_total" id="biaya_tambahan_total" class="form-control form-control-enhanced @error('biaya_tambahan_total') is-invalid @enderror" value="0" min="0" step="0.01" oninput="updateTotals()">
                                    @error('biaya_tambahan_total')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PO Details Section -->
                    <div id="poDetailsSection" class="form-section" style="display: none;">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="file-text"></i>
                            </div>
                            <h5>Detail Purchase Order</h5>
                        </div>
                        <!-- PO details will be loaded here via AJAX -->
                    </div>

                    <!-- Invoice Details Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="list"></i>
                            </div>
                            <h5>Detail Invoice</h5>
                        </div>
                        <div id="invoiceDetailsSection">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="invoiceDetailsTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="4%">No</th>
                                            <th width="12%">Nomor Part</th>
                                            <th width="18%">Nama Part</th>
                                            <th width="8%">Merek</th>
                                            <th width="8%">Qty to Invoice</th>
                                            <th width="10%">Unit Price</th>
                                            <th width="6%">PPN %</th>
                                            <th width="6%">PPH %</th>
                                            <th width="10%">Total Price</th>
                                            <th width="5%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="invoiceDetailsBody">
                                        <!-- Invoice details will be populated here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Summary Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="dollar-sign"></i>
                            </div>
                            <h5>Ringkasan Keuangan</h5>
                        </div>
                        <div class="financial-summary-section">
                            <div class="row">
                                <div class="col-md-6 offset-md-6">
                                    <table class="table table-borderless financial-summary-table">
                                        <tr>
                                            <td><strong>Subtotal:</strong></td>
                                            <td class="text-end"><span id="subtotal">Rp 0</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Discount (<span id="discount_percentage_display">0.00</span>%):</strong></td>
                                            <td class="text-end"><span id="discount">Rp 0</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Subtotal setelah Discount:</strong></td>
                                            <td class="text-end"><span id="subtotal_after_discount">Rp 0</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>PPN (<span id="ppn_percentage_display">0.00</span>%):</strong></td>
                                            <td class="text-end"><span id="ppn_amount">Rp 0</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>PPH23 (<span id="pph23_percentage_display">0.00</span>%):</strong></td>
                                            <td class="text-end"><span id="pph23_amount">Rp 0</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Biaya Tambahan:</strong></td>
                                            <td class="text-end"><span id="biaya_tambahan_display">Rp 0</span></td>
                                        </tr>
                                        <tr class="table-active">
                                            <td><strong>Grand Total:</strong></td>
                                            <td class="text-end"><strong><span id="total">Rp 0</span></strong></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-left mt-3">
                        <button type="submit" class="btn btn-primary btn-enhanced" name="action_type" value="submit">
                            <i data-feather="send"></i> Submit PI
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<link href="{{ asset("assets/offline/select2.min.css") }}" rel="stylesheet" />
<link href="{{ asset("assets/offline/select2-bootstrap-5-theme.min.css") }}" rel="stylesheet" />
@endpush

@push('styles')
<style>
.select2-container--default .select2-selection--single .select2-selection__arrow {
    display: none;
}
.select2-container--bootstrap-5 .select2-selection {
    min-height: 38px;
    border: 1px solid #dce7f1;
}
.select2-container--bootstrap-5 .select2-selection--single {
    padding: 0.375rem 0.75rem;
}
.select2-container--bootstrap-5 .select2-selection__rendered {
    padding-left: 0;
    line-height: 1.5;
}
.select2-container--bootstrap-5 .select2-selection__arrow {
    height: 36px;
    display: none;
}
</style>
@endpush

@push('scripts')
<!-- SweetAlert2 JS -->
<script src="{{ asset("assets/offline/sweetalert2.min.js") }}"></script>
<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Pilih',
        allowClear: true
    });

            $('#purchase_order_id').on('change', function() {
        const poId = $(this).val();
        if (poId) {
            loadPODetails(poId);
            const selectedOption = $(this).find('option:selected');
            const supplierId = selectedOption.data('supplier-id');
            if (supplierId) {
                $('#supplier_id').val(supplierId).trigger('change');
            }
        } else {
            $('#poDetailsSection').hide();
            $('#invoiceDetailsBody').empty();
            updateTotals();
        }
    });

    // Add event listeners for financial fields
    $(document).on('input', '#discount_percentage, #ppn_percentage, #pph23_percentage, #biaya_tambahan_total', function() {
        console.log('Financial field input changed:', $(this).attr('id'), $(this).val());
        updateTotals();
    });

    // Handle button clicks to store action_type
    let currentActionType = 'submit';

    $('#purchaseInvoiceForm button[type="submit"]').on('click', function(e) {
        e.preventDefault(); // Prevent default form submission

        currentActionType = $(this).val();
        console.log('PI Button clicked - Button:', $(this));
        console.log('PI Button clicked - Name:', $(this).attr('name'));
        console.log('PI Button clicked - Value:', $(this).val());
        console.log('PI Button clicked - Action type:', currentActionType);

        // Clean up form data before submission
        cleanUpFormData();

        // Show SweetAlert confirmation
        Swal.fire({
            title: 'Konfirmasi Submit PI',
            text: 'Apakah Anda yakin ingin submit Purchase Invoice ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Submit PI!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // User confirmed, proceed with form submission
                // Trigger the form submit event which will handle AJAX
                $('#purchaseInvoiceForm').trigger('submit');
            }
        });
    });

    // Form submit handler with SweetAlert error handling
    $('#purchaseInvoiceForm').on('submit', function(e) {
        e.preventDefault();

        console.log('PI Submit - Action type:', currentActionType);

        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Submitting...').prop('disabled', true);

        // Submit form via AJAX
        const formData = $(this).serialize();
        const dataWithAction = formData + '&action_type=' + currentActionType;

        console.log('PI Submit - Form data:', formData);
        console.log('PI Submit - Data with action:', dataWithAction);

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: dataWithAction,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Purchase Invoice berhasil di-submit.',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        window.location.href = response.redirect || '/purchase-invoice';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Terjadi kesalahan saat submit.',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr) {
                let errorMessage = 'Terjadi kesalahan saat menyimpan.';

                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON.errors) {
                        // Handle validation errors
                        const errors = xhr.responseJSON.errors;
                        const errorList = Object.keys(errors).map(key => errors[key].join(', ')).join('\n');
                        errorMessage = 'Validation Error:\n' + errorList;
                    }
                } else if (xhr.responseText) {
                    // Try to extract error from response text
                    try {
                        const response = JSON.parse(xhr.responseText);
                        errorMessage = response.message || errorMessage;
                    } catch (e) {
                        errorMessage = xhr.responseText || errorMessage;
                    }
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: errorMessage,
                    confirmButtonText: 'OK'
                });
            },
            complete: function() {
                // Restore button state
                submitBtn.html(originalText).prop('disabled', false);
            }
        });
    });
});

function loadPODetails(poId) {
    $.ajax({
        url: `/purchase-invoice/get-po-details/${poId}`,
        method: 'GET',
        success: function(response) {
            if (response.success) {
                displayPODetails(response.po_info);
                populateInvoiceDetails(response.data);
                populateFinancialData(response.po_info);
                $('#poDetailsSection').show();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Error loading PO details: ' + response.message,
                    confirmButtonText: 'OK'
                });
            }
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Error loading PO details. Please try again.',
                confirmButtonText: 'OK'
            });
        }
    });
}

function populateFinancialData(poInfo) {
    // Populate financial fields from PO data
    $('#discount_percentage').val(poInfo.discount_percentage || 0);
    $('#ppn_percentage').val(poInfo.ppn_percentage || 0);
    $('#pph23_percentage').val(poInfo.pph23_percentage || 0);
    $('#biaya_tambahan_total').val(poInfo.biaya_tambahan_total || 0);

    // Update totals after populating fields
    updateTotals();
}

function displayPODetails(poInfo) {
    let html = `
        <div class="row">
            <div class="col-md-6">
                <strong>Nomor PO:</strong> ${poInfo.nomor_po}<br>
                <strong>Supplier:</strong> ${poInfo.supplier}<br>
                <strong>Tanggal PO:</strong> ${poInfo.tanggal_po ? new Date(poInfo.tanggal_po).toLocaleDateString('id-ID') : 'N/A'}
            </div>
            <div class="col-md-6">
                <strong>Delivery Location:</strong> ${poInfo.delivery_location_name || 'Belum ditentukan (akan dikirim ke lokasi PO)'}<br>
                <strong>Status:</strong> <span class="badge bg-success">${poInfo.status}</span>
            </div>
        </div>
    `;
    $('#poDetailsSection').html(html);
}

function populateInvoiceDetails(details) {
    let html = '';
    let subtotal = 0;

    if (details && details.length > 0) {
        details.forEach((detail, index) => {
            // Skip if item is fully invoiced
            if (!detail.can_be_invoiced) {
                return;
            }

            const maxQty = detail.qty_remaining;
            const defaultQty = Math.min(maxQty, detail.qty_ordered);
            const totalPrice = defaultQty * (detail.unit_price || 0);
            subtotal += totalPrice;

            html += `
                <tr data-item-id="${detail.id}">
                    <td>${index + 1}</td>
                    <td>${detail.nomor_part || '-'}</td>
                    <td>${detail.nama_part || '-'}</td>
                    <td>${detail.nama_merek || '-'}</td>
                    <td>
                        <input type="number"
                               class="form-control form-control-sm qty-input"
                               name="invoice_items[${index}][qty_invoiced]"
                               value="${defaultQty}"
                               min="0"
                               max="${maxQty}"
                               step="0.01"
                               data-purchase-order-detail-id="${detail.id}"
                               data-unit-price="${detail.unit_price || 0}"
                               data-index="${index}"
                               onchange="updateRowTotal(this)">
                        <small class="text-muted">
                            Remaining: ${maxQty} | Ordered: ${detail.qty_ordered} | Invoiced: ${detail.qty_invoiced}
                        </small>
                        <input type="hidden" name="invoice_items[${index}][purchase_order_detail_id]" value="${detail.id}">
                    </td>
                    <td class="text-end">Rp ${parseFloat(detail.unit_price || 0).toLocaleString('id-ID')}</td>
                    <td>
                        <input type="number"
                               class="form-control form-control-sm ppn-percentage"
                               name="invoice_items[${index}][ppn_percentage]"
                               value="${detail.ppn_percentage || 0}"
                               min="0"
                               max="100"
                               step="0.01"
                               placeholder="0.00"
                               onchange="updateRowTotal(this)">
                    </td>
                    <td>
                        <input type="number"
                               class="form-control form-control-sm pph23-percentage"
                               name="invoice_items[${index}][pph23_percentage]"
                               value="${detail.pph23_percentage || 0}"
                               min="0"
                               max="100"
                               step="0.01"
                               placeholder="0.00"
                               onchange="updateRowTotal(this)">
                    </td>
                    <td class="text-end row-total" data-index="${index}">Rp ${parseFloat(totalPrice).toLocaleString('id-ID')}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeInvoiceItem(this)" title="Remove item from invoice">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
    } else {
        html = '<tr><td colspan="8" class="text-center">No items available for invoicing</td></tr>';
    }

    $('#invoiceDetailsBody').html(html);
    updateTotals();
}

function updateRowTotal(input) {
    const row = $(input).closest('tr');
    const qty = parseFloat($(row).find('.qty-input').val()) || 0;
    const unitPrice = parseFloat($(row).find('.qty-input').data('unit-price')) || 0;
    const ppnPercentage = parseFloat($(row).find('.ppn-percentage').val()) || 0;
    const pph23Percentage = parseFloat($(row).find('.pph23-percentage').val()) || 0;
    const index = $(input).data('index');
    
    // Calculate subtotal
    const subtotal = qty * unitPrice;
    
    // Calculate PPN and PPH amounts
    const ppnAmount = (subtotal * ppnPercentage) / 100;
    const pph23Amount = (subtotal * pph23Percentage) / 100;
    
    // Calculate total including PPN/PPH
    const total = subtotal + ppnAmount + pph23Amount;

    $(`.row-total[data-index="${index}"]`).text('Rp ' + parseFloat(total).toLocaleString('id-ID'));
    updateTotals();
}

function updateTotals() {
    let subtotal = 0;
    let totalPPN = 0;
    let totalPPH23 = 0;

    // Calculate subtotal and PPN/PPH from items (per item calculation)
    $('tr[data-item-id]').each(function() {
        const qty = parseFloat($(this).find('.qty-input').val()) || 0;
        const unitPrice = parseFloat($(this).find('.qty-input').data('unit-price')) || 0;
        const ppnPercentage = parseFloat($(this).find('.ppn-percentage').val()) || 0;
        const pph23Percentage = parseFloat($(this).find('.pph23-percentage').val()) || 0;
        
        const itemSubtotal = qty * unitPrice;
        const itemPPN = (itemSubtotal * ppnPercentage) / 100;
        const itemPPH23 = (itemSubtotal * pph23Percentage) / 100;
        
        subtotal += itemSubtotal;
        totalPPN += itemPPN;
        totalPPH23 += itemPPH23;
    });

    // Get financial percentages and amounts
    const discountPercentage = parseFloat($('#discount_percentage').val()) || 0;
    const biayaTambahan = parseFloat($('#biaya_tambahan_total').val()) || 0;

    console.log('Subtotal:', subtotal);
    console.log('Total PPN (per item):', totalPPN);
    console.log('Total PPH23 (per item):', totalPPH23);
    console.log('Discount Percentage:', discountPercentage);
    console.log('Biaya Tambahan:', biayaTambahan);

    // Calculate discount amount
    const discountAmount = subtotal * (discountPercentage / 100);

    // Calculate subtotal after discount
    const subtotalAfterDiscount = Math.max(0, subtotal - discountAmount);

    // Use PPN/PPH per item (already calculated above)
    // Note: PPN/PPH per item is calculated on subtotal, not subtotal after discount
    // This maintains consistency with item-level calculation

    // Calculate grand total
    const total = subtotalAfterDiscount + totalPPN + totalPPH23 + biayaTambahan;

    console.log('Discount Amount:', discountAmount);
    console.log('Subtotal After Discount:', subtotalAfterDiscount);
    console.log('Grand Total:', total);

    // Update display
    $('#subtotal').text('Rp ' + subtotal.toLocaleString('id-ID'));
    $('#discount_percentage_display').text(discountPercentage.toFixed(2));
    $('#discount').text('Rp ' + discountAmount.toLocaleString('id-ID'));
    $('#subtotal_after_discount').text('Rp ' + subtotalAfterDiscount.toLocaleString('id-ID'));
    $('#ppn_percentage_display').text('Per Item');
    $('#ppn_amount').text('Rp ' + totalPPN.toLocaleString('id-ID'));
    $('#pph23_percentage_display').text('Per Item');
    $('#pph23_amount').text('Rp ' + totalPPH23.toLocaleString('id-ID'));
    $('#biaya_tambahan_display').text('Rp ' + biayaTambahan.toLocaleString('id-ID'));
    $('#total').text('Rp ' + total.toLocaleString('id-ID'));
}

function removeInvoiceItem(button) {
    if (confirm('Are you sure you want to remove this item from the invoice?')) {
        const row = $(button).closest('tr');
        row.remove();

        // Renumber the remaining rows and clean up form data
        $('#invoiceDetailsBody tr').each(function(index) {
            $(this).find('td:first').text(index + 1);

            // Update all input names to be sequential (0, 1, 2, ...)
            $(this).find('input[name*="invoice_items"]').each(function() {
                const name = $(this).attr('name');
                if (name) {
                    // Replace any number in brackets with the current index
                    const newName = name.replace(/\[\d+\]/, `[${index}]`);
                    $(this).attr('name', newName);
                }
            });
        });

        // Clean up any orphaned form inputs that might still exist
        $('input[name*="invoice_items"]').each(function() {
            const name = $(this).attr('name');
            if (name && name.includes('invoice_items[')) {
                const match = name.match(/invoice_items\[(\d+)\]/);
                if (match) {
                    const index = parseInt(match[1]);
                    // If this input is not in a visible row, remove it
                    if (!$(`tr:has(input[name="${name}"])`).length) {
                        $(this).remove();
                    }
                }
            }
        });

        // Update totals after removal
        updateTotals();

        // Check if no items left
        if ($('#invoiceDetailsBody tr').length === 0) {
            $('#invoiceDetailsBody').html('<tr><td colspan="8" class="text-center">No items available for invoicing</td></tr>');
        }
    }
}

function cleanUpFormData() {
    console.log('Cleaning up form data before submission...');

    // Remove any orphaned form inputs that are not in visible rows
    $('input[name*="invoice_items"]').each(function() {
        const name = $(this).attr('name');
        if (name && name.includes('invoice_items[')) {
            const match = name.match(/invoice_items\[(\d+)\]/);
            if (match) {
                const index = parseInt(match[1]);
                // Check if this input is in a visible row
                if (!$(`tr:has(input[name="${name}"])`).length) {
                    console.log('Removing orphaned input:', name);
                    $(this).remove();
                }
            }
        }
    });

    // Ensure all remaining inputs have sequential indices
    let validIndex = 0;
    $('#invoiceDetailsBody tr').each(function() {
        $(this).find('input[name*="invoice_items"]').each(function() {
            const name = $(this).attr('name');
            if (name) {
                const newName = name.replace(/\[\d+\]/, `[${validIndex}]`);
                $(this).attr('name', newName);
            }
        });
        validIndex++;
    });

    console.log('Form data cleanup completed');
}
</script>
@endpush
