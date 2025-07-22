@extends('layouts.admin')

@section('title', 'Buat Purchase Invoice')

@section('content')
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
                                    <label for="goods_receipt_id" class="form-label-enhanced">
                                        <i data-feather="package" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Goods Receipt
                                        <span class="required">*</span>
                                    </label>
                                    <select name="goods_receipt_id" id="goods_receipt_id" class="form-control form-control-enhanced select2 @error('goods_receipt_id') is-invalid @enderror" required>
                                        <option value="">Pilih Goods Receipt</option>
                                        @foreach($goodsReceipts as $gr)
                                            <option value="{{ $gr->id }}" data-supplier-id="{{ $gr->supplier_id }}">
                                                {{ $gr->nomor_gr }} - {{ $gr->supplier->nama_supplier ?? 'N/A' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('goods_receipt_id')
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
                                    <label for="due_date" class="form-label-enhanced">
                                        <i data-feather="clock" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Due Date
                                    </label>
                                    <input type="date" name="due_date" id="due_date" class="form-control form-control-enhanced @error('due_date') is-invalid @enderror" value="{{ date('Y-m-d', strtotime('+30 days')) }}">
                                    @error('due_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="priority" class="form-label-enhanced">
                                        <i data-feather="flag" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Priority
                                    </label>
                                    <select name="priority" id="priority" class="form-control form-control-enhanced select2 @error('priority') is-invalid @enderror">
                                        <option value="low">Low</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="high">High</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                    @error('priority')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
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
                    </div>

                    <!-- GR Details Section -->
                    <div id="grDetailsSection" class="form-section" style="display: none;">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="package"></i>
                            </div>
                            <h5>Detail Goods Receipt</h5>
                        </div>
                        <!-- GR details will be loaded here via AJAX -->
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
                                            <th width="5%">No</th>
                                            <th width="15%">Nomor Part</th>
                                            <th width="25%">Nama Part</th>
                                            <th width="10%">Merek</th>
                                            <th width="10%">Qty</th>
                                            <th width="15%">Unit Price</th>
                                            <th width="15%">Total Price</th>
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
                                            <td><strong>Tax (11%):</strong></td>
                                            <td class="text-end"><span id="tax">Rp 0</span></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Discount:</strong></td>
                                            <td class="text-end"><span id="discount">Rp 0</span></td>
                                        </tr>
                                        <tr class="table-active">
                                            <td><strong>Total:</strong></td>
                                            <td class="text-end"><strong><span id="total">Rp 0</span></strong></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-left mt-3">
                        <button type="submit" class="btn btn-primary btn-enhanced">
                            <i data-feather="save"></i> Simpan Invoice
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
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
<script>
$(document).ready(function() {
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Pilih',
        allowClear: true
    });
    
    $('#goods_receipt_id').on('change', function() {
        const grId = $(this).val();
        if (grId) {
            loadGRDetails(grId);
            const selectedOption = $(this).find('option:selected');
            const supplierId = selectedOption.data('supplier-id');
            if (supplierId) {
                $('#supplier_id').val(supplierId).trigger('change');
            }
        } else {
            $('#grDetailsSection').hide();
            $('#invoiceDetailsBody').empty();
            updateTotals();
        }
    });
});

function loadGRDetails(grId) {
    $.ajax({
        url: `/purchase-invoice/get-gr-details/${grId}`,
        method: 'GET',
        success: function(response) {
            if (response.success) {
                displayGRDetails(response.data);
                populateInvoiceDetails(response.data);
                $('#grDetailsSection').show();
            } else {
                alert('Error loading GR details: ' + response.message);
            }
        },
        error: function(xhr) {
            alert('Error loading GR details. Please try again.');
        }
    });
}

function displayGRDetails(gr) {
    let html = `
        <div class="row">
            <div class="col-md-6">
                <strong>Nomor GR:</strong> ${gr.nomor_gr}<br>
                <strong>Supplier:</strong> ${gr.supplier ? gr.supplier.nama_supplier : 'N/A'}<br>
                <strong>Tanggal GR:</strong> ${gr.tanggal_gr ? new Date(gr.tanggal_gr).toLocaleDateString('id-ID') : 'N/A'}
            </div>
            <div class="col-md-6">
                <strong>Nomor PO:</strong> ${gr.purchase_order ? gr.purchase_order.nomor_po : 'N/A'}<br>
                <strong>Nomor DO:</strong> ${gr.delivery_order ? gr.delivery_order.nomor_do : 'N/A'}<br>
                <strong>Status:</strong> <span class="badge bg-success">${gr.status}</span>
            </div>
        </div>
    `;
    $('#grDetailsSection').html(html);
}

function populateInvoiceDetails(gr) {
    let html = '';
    let subtotal = 0;
    
    if (gr.details && gr.details.length > 0) {
        gr.details.forEach((detail, index) => {
            const totalPrice = detail.qty_accepted * detail.unit_price;
            subtotal += totalPrice;
            
            html += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${detail.nomor_part || '-'}</td>
                    <td>${detail.nama_part || '-'}</td>
                    <td>${detail.nama_merek || '-'}</td>
                    <td>${detail.qty_accepted}</td>
                    <td class="text-end">Rp ${detail.unit_price.toLocaleString('id-ID')}</td>
                    <td class="text-end">Rp ${totalPrice.toLocaleString('id-ID')}</td>
                </tr>
            `;
        });
    } else {
        html = '<tr><td colspan="7" class="text-center">No details found</td></tr>';
    }
    
    $('#invoiceDetailsBody').html(html);
    updateTotals(subtotal);
}

function updateTotals(subtotal = 0) {
    const tax = subtotal * 0.11; // 11% tax
    const discount = 0; // No discount for now
    const total = subtotal + tax - discount;
    
    $('#subtotal').text('Rp ' + subtotal.toLocaleString('id-ID'));
    $('#tax').text('Rp ' + tax.toLocaleString('id-ID'));
    $('#discount').text('Rp ' + discount.toLocaleString('id-ID'));
    $('#total').text('Rp ' + total.toLocaleString('id-ID'));
}
</script>
@endpush 