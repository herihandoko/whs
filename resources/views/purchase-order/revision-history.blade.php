@extends('layouts.admin')

@section('title', 'History Revisi Purchase Order')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        History Revisi Purchase Order
                    </h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <a href="{{ route('purchase-order.show', $purchaseOrder->id) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke PO
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- PO Information -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="alert alert-primary">
                            <h6><i class="fas fa-info-circle me-2"></i>Informasi PO</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <strong>Nomor PO:</strong> {{ $purchaseOrder->nomor_po }}
                                </div>
                                <div class="col-md-3">
                                    <strong>Supplier:</strong> {{ $purchaseOrder->supplier->nama_supplier }}
                                </div>
                                <div class="col-md-3">
                                    <strong>Status:</strong> 
                                    <span class="badge rounded-pill {{ $purchaseOrder->status_badge_class }}">
                                        {{ $purchaseOrder->status_label }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Total Amount:</strong> Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-3">
                                    <strong>Revisi Saat Ini:</strong> 
                                    <span class="badge rounded-pill bg-info">
                                        {{ $purchaseOrder->revisi_no == 0 ? 'Original' : "Revisi ke-{$purchaseOrder->revisi_no}" }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Revision History -->
                <div class="row">
                    <div class="col-md-12">
                        <h5>History Revisi</h5>
                        
                        @if($revisions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Item</th>
                                            <th>Revisi Ke</th>
                                            <th>Status</th>
                                            <th>Perubahan</th>
                                            <th>Alasan Revisi</th>
                                            <th>Dibuat Oleh</th>
                                            <th>Tanggal Revisi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($revisions as $index => $revision)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <span class="text-primary fw-bold">
                                                    {{ $revision->nomor_part }} - {{ $revision->nama_part }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill bg-info">
                                                    Rev. {{ $revision->revisi_no }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill bg-success">
                                                    {{ $revision->revision_display }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="small">
                                                    <strong>Perubahan:</strong><br>
                                                    {{ $revision->changes_summary }}
                                                </div>
                                            </td>
                                            <td>
                                                @if($revision->revision_reason)
                                                    <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{ $revision->revision_reason }}">
                                                        {{ Str::limit($revision->revision_reason, 50) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $revision->reviser->name ?? '-' }}
                                            </td>
                                            <td>
                                                {{ $revision->revised_at ? $revision->revised_at->format('d/m/Y H:i') : '-' }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum ada revisi</h5>
                                <p class="text-muted">Purchase Order ini belum pernah direvisi.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Create New Revision Button -->
                @if($purchaseOrder->canBeRevised())
                <div class="row mt-4">
                    <div class="col-md-12 text-center">
                        <a href="{{ route('purchase-order.revision-form', $purchaseOrder->id) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Buat Revisi Baru
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
