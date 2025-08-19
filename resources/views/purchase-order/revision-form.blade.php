@extends('layouts.admin')

@section('title', 'Buat Revisi Purchase Order')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Buat Revisi Purchase Order
                    </h4>
                </div>
            </div>
            <div class="card-body">
                <!-- PO Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Informasi PO Asli</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Nomor PO:</strong></td>
                                <td>{{ $purchaseOrder->nomor_po }}</td>
                            </tr>
                            <tr>
                                <td><strong>Supplier:</strong></td>
                                <td>{{ $purchaseOrder->supplier->nama_supplier }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge rounded-pill {{ $purchaseOrder->status_badge_class }}">
                                        {{ $purchaseOrder->status_label }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal PO:</strong></td>
                                <td>{{ $purchaseOrder->tanggal_po->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Total Amount:</strong></td>
                                <td>Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Detail Items</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Qty Ordered</th>
                                        <th>Unit Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchaseOrder->details as $detail)
                                    <tr>
                                        <td>{{ $detail->nama_part }}</td>
                                        <td>{{ $detail->qty_ordered }}</td>
                                        <td>Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($detail->total_price, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Revision Form -->
                <form action="{{ route('purchase-order.create-revision', $purchaseOrder->id) }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="revision_reason" class="form-label">
                                    <strong>Alasan Revisi *</strong>
                                </label>
                                <textarea 
                                    name="revision_reason" 
                                    id="revision_reason" 
                                    class="form-control @error('revision_reason') is-invalid @enderror" 
                                    rows="4" 
                                    placeholder="Jelaskan alasan revisi Purchase Order ini..."
                                    required
                                >{{ old('revision_reason') }}</textarea>
                                @error('revision_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    Alasan revisi akan dicatat dalam history dan dapat dilihat oleh semua pihak terkait.
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Items to be revised -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>Items yang akan direvisi</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Qty Requested</th>
                                            <th>Qty Ordered (Saat Ini)</th>
                                            <th>Qty Ordered (Baru)</th>
                                            <th>Unit Price (Saat Ini)</th>
                                            <th>Unit Price (Baru)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($purchaseOrder->details as $detail)
                                        <tr>
                                            <td>
                                                <strong>{{ $detail->nama_part }}</strong><br>
                                                <small class="text-muted">{{ $detail->nomor_part }}</small>
                                            </td>
                                            <td>{{ $detail->qty_requested }}</td>
                                            <td>{{ $detail->qty_ordered }}</td>
                                            <td>
                                                <input type="number" 
                                                       name="details[{{ $detail->id }}][qty_ordered]" 
                                                       value="{{ $detail->qty_ordered }}" 
                                                       min="1" 
                                                       class="form-control form-control-sm">
                                            </td>
                                            <td>Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                            <td>
                                                <input type="number" 
                                                       name="details[{{ $detail->id }}][unit_price]" 
                                                       value="{{ $detail->unit_price }}" 
                                                       min="0" 
                                                       step="0.01" 
                                                       class="form-control form-control-sm">
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i>Informasi Revisi</h6>
                                <ul class="mb-0">
                                    <li>Revisi akan mengupdate PO yang sama (ID dan nomor PO tetap sama)</li>
                                    <li>Hanya field <strong>Qty Ordered</strong> dan <strong>Unit Price</strong> yang dapat diubah</li>
                                    <li>Revisi ke-<strong>{{ $purchaseOrder->revisi_no + 1 }}</strong> akan dibuat</li>
                                    <li>History perubahan akan tersimpan dan dapat dilihat</li>
                                    <li>Total PO akan dihitung ulang otomatis</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('purchase-order.show', $purchaseOrder->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Buat Revisi
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
