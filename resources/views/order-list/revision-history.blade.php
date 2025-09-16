@extends('layouts.admin')

@section('title', 'History Revisi Order List')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        History Revisi Order List
                    </h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <a href="{{ route('order-list.show', $orderList->id) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke OL
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- OL Information -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="alert alert-primary">
                            <h6><i class="fas fa-info-circle me-2"></i>Informasi Order List</h6>
                            <div class="row">
                                <div class="col-md-3">
                                    <strong>Nomor OL:</strong> {{ $orderList->nomor_ol }}
                                </div>
                                <div class="col-md-3">
                                    <strong>Unit:</strong> {{ $orderList->unit_name }}
                                </div>
                                <div class="col-md-3">
                                    <strong>Status:</strong> 
                                    <span class="badge rounded-pill {{ $orderList->status_badge_class }}">
                                        {{ $orderList->status_label }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Total Items:</strong> {{ $orderList->details_count ?? 0 }}
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-3">
                                    <strong>Revisi Saat Ini:</strong> 
                                    <span class="badge rounded-pill bg-info">
                                        {{ $orderList->revision_number == 0 ? 'Original' : "Revisi ke-{$orderList->revision_number}" }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Processing Status:</strong>
                                    @php
                                        $processingStatus = $orderList->getProcessingStatus();
                                    @endphp
                                    <span class="badge {{ $processingStatus['badge_class'] }}">
                                        {{ $processingStatus['status'] }}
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
                        
                        @if($orderList->revisionHistory->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Item</th>
                                            <th>Revisi Ke</th>
                                            <th>Perubahan Qty</th>
                                            <th>Alasan Revisi</th>
                                            <th>Dibuat Oleh</th>
                                            <th>Tanggal Revisi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orderList->revisionHistory as $index => $revision)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <span class="text-primary fw-bold">
                                                    {{ $revision->nomor_part }} - {{ $revision->nama_part }}
                                                </span>
                                                @if($revision->nama_merek)
                                                    <br><small class="text-muted">{{ $revision->nama_merek }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill bg-info">
                                                    Rev. {{ $revision->revision_number }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="small">
                                                    <strong>Sebelum:</strong> {{ $revision->qty_requested_before }}<br>
                                                    <strong>Sesudah:</strong> {{ $revision->qty_requested_after }}<br>
                                                    <strong>Perubahan:</strong> 
                                                    <span class="badge {{ $revision->quantity_change > 0 ? 'bg-success' : ($revision->quantity_change < 0 ? 'bg-danger' : 'bg-secondary') }}">
                                                        {{ $revision->quantity_change_display }}
                                                    </span>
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
                                <p class="text-muted">Order List ini belum pernah direvisi.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- All Revisions Timeline -->
                @if($allRevisions->count() > 1)
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h5>Timeline Revisi</h5>
                        <div class="timeline">
                            @foreach($allRevisions as $index => $revision)
                            <div class="timeline-item {{ $revision->id == $orderList->id ? 'active' : '' }}">
                                <div class="timeline-marker">
                                    <i class="fas fa-circle"></i>
                                </div>
                                <div class="timeline-content">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                {{ $revision->revision_number == 0 ? 'Original' : "Revisi ke-{$revision->revision_number}" }}
                                                @if($revision->id == $orderList->id)
                                                    <span class="badge bg-primary">Current</span>
                                                @endif
                                            </h6>
                                            <p class="card-text">
                                                <strong>Status:</strong> 
                                                <span class="badge {{ $revision->status_badge_class }}">{{ $revision->status_label }}</span><br>
                                                <strong>Tanggal:</strong> {{ $revision->created_at->format('d/m/Y H:i') }}<br>
                                                @if($revision->revision_reason)
                                                    <strong>Alasan:</strong> {{ Str::limit($revision->revision_reason, 100) }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Create New Revision Button -->
                @if($orderList->canBeRevised() && !$orderList->isExpired())
                <div class="row mt-4">
                    <div class="col-md-12 text-center">
                        <a href="{{ route('order-list.revision-form', $orderList->id) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Buat Revisi Baru
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-item.active .timeline-marker {
    background: #007bff;
    border-color: #007bff;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 10px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #dee2e6;
    border: 2px solid #fff;
    z-index: 1;
}

.timeline-content {
    margin-left: 20px;
}
</style>
@endsection
