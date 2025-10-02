@extends('layouts.admin')

@section('title', 'Edit Purchase Invoice')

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
                        <i data-feather="edit" class="me-2"></i>
                        Edit Purchase Invoice
                    </h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('purchase-invoice.show', $purchaseInvoice->id) }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('purchase-invoice.update', $purchaseInvoice->id) }}" id="purchaseInvoiceForm">
                    @csrf
                    @method('PUT')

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
                                    <label for="nomor_invoice" class="form-label-enhanced">
                                        <i data-feather="hash" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Nomor Invoice
                                    </label>
                                    <input type="text" name="nomor_invoice" id="nomor_invoice" class="form-control form-control-enhanced" value="{{ $purchaseInvoice->nomor_invoice }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="status" class="form-label-enhanced">
                                        <i data-feather="activity" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Status
                                    </label>
                                    <input type="text" class="form-control form-control-enhanced" value="{{ $purchaseInvoice->status_label }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="revisi_no" class="form-label-enhanced">
                                        <i data-feather="refresh-cw" class="me-1" style="width: 14px; height: 14px;"></i>
                                        No Revisi
                                    </label>
                                    <input type="text" class="form-control form-control-enhanced" value="{{ $purchaseInvoice->revision_display }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="revision_reason" class="form-label-enhanced">
                                        <i data-feather="message-square" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Alasan Revisi
                                    </label>
                                    <input type="text" name="revision_reason" id="revision_reason" class="form-control form-control-enhanced @error('revision_reason') is-invalid @enderror" value="{{ old('revision_reason', 'PI updated via edit form') }}" placeholder="Masukkan alasan revisi">
                                    @error('revision_reason')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="supplier_id" class="form-label-enhanced">
                                        <i data-feather="truck" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Supplier
                                        <span class="required">*</span>
                                    </label>
                                    <select name="supplier_id" id="supplier_id" class="form-control form-control-enhanced select2 @error('supplier_id') is-invalid @enderror" required>
                                        <option value="">Pilih Supplier</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" {{ $purchaseInvoice->supplier_id == $supplier->id ? 'selected' : '' }}>
                                                {{ $supplier->nama_supplier }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                                    <input type="date" name="tanggal_invoice" id="tanggal_invoice" class="form-control form-control-enhanced @error('tanggal_invoice') is-invalid @enderror" value="{{ $purchaseInvoice->tanggal_invoice ? $purchaseInvoice->tanggal_invoice->format('Y-m-d') : '' }}" required>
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
                                    <input type="text" name="nomor_invoice_supplier" id="nomor_invoice_supplier" class="form-control form-control-enhanced @error('nomor_invoice_supplier') is-invalid @enderror" value="{{ $purchaseInvoice->nomor_invoice_supplier }}" placeholder="Masukkan nomor invoice dari supplier">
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
                                    <textarea name="keterangan" id="keterangan" class="form-control form-control-enhanced @error('keterangan') is-invalid @enderror" rows="3" placeholder="Tambahkan keterangan jika diperlukan">{{ $purchaseInvoice->keterangan }}</textarea>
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
                                    <input type="number" name="discount_percentage" id="discount_percentage" class="form-control form-control-enhanced @error('discount_percentage') is-invalid @enderror" value="{{ $purchaseInvoice->discount_percentage }}" min="0" max="100" step="0.01">
                                    @error('discount_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            {{-- PPN/PPH now handled per item in the items table --}}
                            {{-- <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="ppn_percentage" class="form-label-enhanced">
                                        <i data-feather="percent" class="me-1" style="width: 14px; height: 14px;"></i>
                                        PPN Percentage (%)
                                    </label>
                                    <input type="number" name="ppn_percentage" id="ppn_percentage" class="form-control form-control-enhanced @error('ppn_percentage') is-invalid @enderror" value="{{ $purchaseInvoice->ppn_percentage }}" min="0" max="100" step="0.01">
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
                                    <input type="number" name="pph23_percentage" id="pph23_percentage" class="form-control form-control-enhanced @error('pph23_percentage') is-invalid @enderror" value="{{ $purchaseInvoice->pph23_percentage }}" min="0" max="100" step="0.01">
                                    @error('pph23_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <div class="form-group-enhanced">
                                    <label for="biaya_tambahan_total" class="form-label-enhanced">
                                        <i data-feather="dollar-sign" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Biaya Tambahan (Rp)
                                    </label>
                                    <input type="number" name="biaya_tambahan_total" id="biaya_tambahan_total" class="form-control form-control-enhanced @error('biaya_tambahan_total') is-invalid @enderror" value="{{ $purchaseInvoice->biaya_tambahan_total }}" min="0" step="0.01">
                                    @error('biaya_tambahan_total')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>


                    </div>

                    <!-- Related Documents Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="file-text"></i>
                            </div>
                            <h5>Dokumen Terkait</h5>
                        </div>
                        <div class="row">
                            @if($purchaseInvoice->purchaseOrder)
                            <div class="col-md-4">
                                <div class="form-group-enhanced">
                                    <label class="form-label-enhanced">
                                        <i data-feather="file" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Purchase Order
                                    </label>
                                    <input type="text" class="form-control form-control-enhanced" value="{{ $purchaseInvoice->purchaseOrder->nomor_po }}" readonly>
                                </div>
                            </div>
                            @endif

                            @if($purchaseInvoice->deliveryOrder)
                            <div class="col-md-4">
                                <div class="form-group-enhanced">
                                    <label class="form-label-enhanced">
                                        <i data-feather="truck" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Delivery Order
                                    </label>
                                    <input type="text" class="form-control form-control-enhanced" value="{{ $purchaseInvoice->deliveryOrder->nomor_do }}" readonly>
                                </div>
                            </div>
                            @endif

                            @if($purchaseInvoice->goodsReceipt)
                            <div class="col-md-4">
                                <div class="form-group-enhanced">
                                    <label class="form-label-enhanced">
                                        <i data-feather="package" class="me-1" style="width: 14px; height: 14px;"></i>
                                        Goods Receipt
                                    </label>
                                    <input type="text" class="form-control form-control-enhanced" value="{{ $purchaseInvoice->goodsReceipt->nomor_gr }}" readonly>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Invoice Details Section -->
                    <div class="form-section">
                        <div class="form-section-header">
                            <div class="icon">
                                <i data-feather="list"></i>
                            </div>
                            <h5>Detail Invoice</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered" id="invoiceDetailsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="4%">No</th>
                                        <th width="12%">Nomor Part</th>
                                        <th width="18%">Nama Part</th>
                                        <th width="8%">Merek</th>
                                        <th width="8%">Qty Ordered</th>
                                        <th width="8%">Qty Invoiced</th>
                                        <th width="10%">Unit Price</th>
                                        <th width="6%">PPN %</th>
                                        <th width="6%">PPH %</th>
                                        <th width="10%">Total Price</th>
                                        <th width="5%">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="invoiceDetailsBody">
                                    @forelse($purchaseInvoice->details as $index => $detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $detail->nomor_part ?? '-' }}</td>
                                        <td>{{ $detail->nama_part ?? '-' }}</td>
                                        <td>{{ $detail->nama_merek ?? '-' }}</td>
                                        <td>{{ $detail->purchaseOrderDetail->qty_ordered ?? '-' }}</td>
                                        <td>
                                            <input type="number" name="invoice_items[{{ $index }}][qty_invoiced]"
                                                   class="form-control form-control-sm"
                                                   value="{{ $detail->qty_invoiced }}"
                                                   min="0"
                                                   step="0.01"
                                                   onchange="updateTotals()">
                                            <input type="hidden" name="invoice_items[{{ $index }}][purchase_order_detail_id]"
                                                   value="{{ $detail->purchase_order_detail_id }}">
                                        </td>
                                        <td class="text-end">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                        <td>
                                            @php
                                                $poDetail = $detail->purchaseOrderDetail;
                                                $ppnPercentage = $poDetail ? ($poDetail->ppn_percentage ?? 0) : ($detail->ppn_percentage ?? 0);
                                                $pph23Percentage = $poDetail ? ($poDetail->pph23_percentage ?? 0) : ($detail->pph23_percentage ?? 0);
                                            @endphp
                                            <input type="number" name="invoice_items[{{ $index }}][ppn_percentage]"
                                                   class="form-control form-control-sm ppn-percentage"
                                                   value="{{ $ppnPercentage }}"
                                                   min="0" max="100" step="0.01"
                                                   placeholder="0.00"
                                                   onchange="updateRowTotal(this)">
                                        </td>
                                        <td>
                                            <input type="number" name="invoice_items[{{ $index }}][pph23_percentage]"
                                                   class="form-control form-control-sm pph23-percentage"
                                                   value="{{ $pph23Percentage }}"
                                                   min="0" max="100" step="0.01"
                                                   placeholder="0.00"
                                                   onchange="updateRowTotal(this)">
                                        </td>
                                        <td class="text-end row-total" data-index="{{ $index }}">Rp {{ number_format($detail->total_price, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-danger btn-sm" onclick="removeInvoiceItem(this)" title="Remove item from invoice">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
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
                                    @php
                                        // Calculate financial totals from items (per item PPN/PPH)
                                        $subtotal = 0;
                                        $totalPPN = 0;
                                        $totalPPH23 = 0;
                                        
                                        \Log::info('=== PI Edit Form PHP Calculation Debug ===');
                                        
                                        foreach($purchaseInvoice->details as $detail) {
                                            $itemSubtotal = $detail->qty_invoiced * $detail->unit_price;
                                            
                                            // Use PPN/PPH from PO detail, not from PI detail
                                            $poDetail = $detail->purchaseOrderDetail;
                                            $ppnPercentage = $poDetail ? ($poDetail->ppn_percentage ?? 0) : ($detail->ppn_percentage ?? 0);
                                            $pph23Percentage = $poDetail ? ($poDetail->pph23_percentage ?? 0) : ($detail->pph23_percentage ?? 0);
                                            
                                            $itemPPN = ($itemSubtotal * $ppnPercentage) / 100;
                                            $itemPPH23 = ($itemSubtotal * $pph23Percentage) / 100;
                                            
                                            \Log::info('PI Detail Item:', [
                                                'qty_invoiced' => $detail->qty_invoiced,
                                                'unit_price' => $detail->unit_price,
                                                'itemSubtotal' => $itemSubtotal,
                                                'ppnPercentage' => $ppnPercentage,
                                                'pph23Percentage' => $pph23Percentage,
                                                'itemPPN' => $itemPPN,
                                                'itemPPH23' => $itemPPH23,
                                                'poDetail_id' => $poDetail ? $poDetail->id : 'null'
                                            ]);
                                            
                                            $subtotal += $itemSubtotal;
                                            $totalPPN += $itemPPN;
                                            $totalPPH23 += $itemPPH23;
                                        }
                                        
                                        $discountTotal = $purchaseInvoice->discount_amount ?? 0;
                                        $subtotalAfterDiscount = max(0, $subtotal - $discountTotal);
                                        $biayaTambahanTotal = $purchaseInvoice->biaya_tambahan_total ?? 0;
                                        $grandTotal = $subtotalAfterDiscount + $totalPPN + $totalPPH23 + $biayaTambahanTotal;
                                        
                                        \Log::info('PI Final PHP Calculation:', [
                                            'subtotal' => $subtotal,
                                            'totalPPN' => $totalPPN,
                                            'totalPPH23' => $totalPPH23,
                                            'discountTotal' => $discountTotal,
                                            'subtotalAfterDiscount' => $subtotalAfterDiscount,
                                            'biayaTambahanTotal' => $biayaTambahanTotal,
                                            'grandTotal' => $grandTotal
                                        ]);
                                    @endphp
                                    <table class="table table-borderless financial-summary-table">
                                        <tr>
                                            <td><strong>Subtotal:</strong></td>
                                            <td class="text-end" id="subtotal_display">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Discount:</strong></td>
                                            <td class="text-end" id="discount_amount_display">Rp {{ number_format($discountTotal, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>PPN (per item):</strong></td>
                                            <td class="text-end" id="ppn_amount_display">Rp {{ number_format($totalPPN, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>PPH (per item):</strong></td>
                                            <td class="text-end" id="pph23_amount_display">Rp {{ number_format($totalPPH23, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Biaya Tambahan:</strong></td>
                                            <td class="text-end" id="biaya_tambahan_display">Rp {{ number_format($biayaTambahanTotal, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr class="table-active">
                                            <td><strong>Total:</strong></td>
                                            <td class="text-end"><strong id="total_amount_display">Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Paid:</strong></td>
                                            <td class="text-end">Rp {{ number_format($purchaseInvoice->paid_amount, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr class="table-warning">
                                            <td><strong>Remaining:</strong></td>
                                            <td class="text-end"><strong id="remaining_amount_display">Rp {{ number_format($purchaseInvoice->remaining_amount, 0, ',', '.') }}</strong></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('purchase-invoice.show', $purchaseInvoice->id) }}" class="btn btn-secondary btn-enhanced">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                        <div>
                            <button type="submit" class="btn btn-primary btn-enhanced" name="action_type" value="submit">
                                <i data-feather="send"></i> Submit PI
                            </button>
                        </div>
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
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="{{ asset("assets/offline/sweetalert2.min.css") }}">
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

    // Handle button clicks to store action_type
    let currentActionType = 'submit';

    $('#purchaseInvoiceForm button[type="submit"]').on('click', function(e) {
        e.preventDefault(); // Prevent default form submission

        currentActionType = $(this).val();
        console.log('PI Edit Button clicked - Action type:', currentActionType);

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
                $('#purchaseInvoiceForm').trigger('submit');
            }
        });
    });

    // Form submit handler with SweetAlert error handling
    $('#purchaseInvoiceForm').on('submit', function(e) {
        e.preventDefault();

        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Submitting...').prop('disabled', true);

        // Submit form via AJAX
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Purchase Invoice berhasil diperbarui.',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        window.location.href = response.redirect || '/purchase-invoice';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Terjadi kesalahan saat memperbarui.',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr) {
                let errorMessage = 'Terjadi kesalahan saat memperbarui.';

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

// Auto calculate totals when financial fields change
$('#discount_percentage, #ppn_percentage, #pph23_percentage, #biaya_tambahan_total').on('input', function() {
    let value = parseFloat($(this).val());
    if (value < 0) $(this).val(0);
    if ($(this).attr('id') !== 'biaya_tambahan_total' && value > 100) $(this).val(100);

    // Auto calculate totals
    calculateTotals();
});

// Update row total when PPN/PPH changes
function updateRowTotal(input) {
    const row = $(input).closest('tr');
    const qty = parseFloat(row.find('input[name*="qty_invoiced"]').val()) || 0;
    const unitPriceText = row.find('td:eq(6)').text().replace(/[^\d]/g, '');
    const unitPrice = parseFloat(unitPriceText) || 0;
    const ppnPercentage = parseFloat(row.find('.ppn-percentage').val()) || 0;
    const pph23Percentage = parseFloat(row.find('.pph23-percentage').val()) || 0;
    const index = row.find('input[name*="qty_invoiced"]').attr('name').match(/\[(\d+)\]/)[1];

    // Calculate subtotal
    const subtotal = qty * unitPrice;

    // Calculate PPN and PPH amounts
    const ppnAmount = (subtotal * ppnPercentage) / 100;
    const pph23Amount = (subtotal * pph23Percentage) / 100;

    // Calculate total including PPN/PPH
    const total = subtotal + ppnAmount + pph23Amount;

    row.find('.row-total').text('Rp ' + parseFloat(total).toLocaleString('id-ID'));
    calculateTotals();
}

// Update totals when qty_invoiced changes
function updateTotals() {
    calculateTotals();
}

// Remove invoice item function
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
            $('#invoiceDetailsBody').html('<tr><td colspan="9" class="text-center">No items available for invoicing</td></tr>');
        }
    }
}

// Calculate totals function
function calculateTotals() {
    // Calculate subtotal and PPN/PPH from items (per item calculation)
    let newSubtotal = 0;
    let totalPPN = 0;
    let totalPPH23 = 0;

    console.log('=== PI Edit Form Calculation Debug ===');
    
    $('#invoiceDetailsBody tr').each(function() {
        const qtyInvoiced = parseFloat($(this).find('input[name*="qty_invoiced"]').val()) || 0;
        const unitPriceText = $(this).find('td:eq(6)').text().replace(/[^\d]/g, '');
        const unitPrice = parseFloat(unitPriceText) || 0;
        const ppnPercentage = parseFloat($(this).find('.ppn-percentage').val()) || 0;
        const pph23Percentage = parseFloat($(this).find('.pph23-percentage').val()) || 0;
        
        const itemSubtotal = qtyInvoiced * unitPrice;
        const itemPPN = (itemSubtotal * ppnPercentage) / 100;
        const itemPPH23 = (itemSubtotal * pph23Percentage) / 100;
        
        console.log('Item:', {
            qty: qtyInvoiced,
            unitPrice: unitPrice,
            subtotal: itemSubtotal,
            ppnPercentage: ppnPercentage,
            pph23Percentage: pph23Percentage,
            itemPPN: itemPPN,
            itemPPH23: itemPPH23
        });
        
        newSubtotal += itemSubtotal;
        totalPPN += itemPPN;
        totalPPH23 += itemPPH23;
    });

    const discountPercentage = parseFloat($('#discount_percentage').val()) || 0;
    const biayaTambahan = parseFloat($('#biaya_tambahan_total').val()) || 0;

    const discountAmount = (newSubtotal * discountPercentage) / 100;
    const subtotalAfterDiscount = Math.max(0, newSubtotal - discountAmount);
    
    // Use PPN/PPH per item (already calculated above)
    const totalAmount = subtotalAfterDiscount + totalPPN + totalPPH23 + biayaTambahan;
    
    console.log('Final Calculation:', {
        newSubtotal: newSubtotal,
        totalPPN: totalPPN,
        totalPPH23: totalPPH23,
        discountPercentage: discountPercentage,
        discountAmount: discountAmount,
        subtotalAfterDiscount: subtotalAfterDiscount,
        biayaTambahan: biayaTambahan,
        totalAmount: totalAmount
    });

    // Update display
    $('#subtotal_display').text('Rp ' + newSubtotal.toLocaleString('id-ID'));
    $('#discount_amount_display').text('Rp ' + discountAmount.toLocaleString('id-ID'));
    $('#ppn_amount_display').text('Rp ' + totalPPN.toLocaleString('id-ID'));
    $('#pph23_amount_display').text('Rp ' + totalPPH23.toLocaleString('id-ID'));
    $('#biaya_tambahan_display').text('Rp ' + biayaTambahan.toLocaleString('id-ID'));
    $('#total_amount_display').text('Rp ' + totalAmount.toLocaleString('id-ID'));
    $('#remaining_amount_display').text('Rp ' + totalAmount.toLocaleString('id-ID'));
}
</script>
@endpush
