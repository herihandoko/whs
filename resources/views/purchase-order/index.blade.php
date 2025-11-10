@extends('layouts.admin')

@section('title', 'Purchase Order')

@section('content')
<div class="row">
    <div class="col-12">
        @include('purchase-order.filter')

        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Purchase Order</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        @can('purchase-order-list')
                        <a href="{{ route('purchase-order.dashboard') }}" class="dt-button btn btn-info me-2">
                            <i class="fas fa-chart-bar"></i> Dashboard
                        </a>
                        @endcan
                        @can('purchase-order-create')
                        <a href="{{ route('purchase-order.create') }}" class="dt-button create-new btn btn-primary">
                            <i class="fas fa-plus"></i> Buat PO
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Quick Stats -->
                <div class="row mb-3">
                    <div class="col-md-2 col-6">
                        <div class="card bg-light-warning">
                            <div class="card-body p-2 text-center">
                                <h6 class="mb-0">{{ $purchaseOrders->where('status', 'draft')->count() }}</h6>
                                <small class="text-muted">Draft</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="card bg-light-info">
                            <div class="card-body p-2 text-center">
                                <h6 class="mb-0">{{ $purchaseOrders->where('status', 'submitted')->count() }}</h6>
                                <small class="text-muted">Submitted</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="card bg-light-success">
                            <div class="card-body p-2 text-center">
                                <h6 class="mb-0">{{ $purchaseOrders->where('status', 'approved')->count() }}</h6>
                                <small class="text-muted">Approved</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="card bg-light-danger">
                            <div class="card-body p-2 text-center">
                                <h6 class="mb-0">{{ $purchaseOrders->where('status', 'rejected')->count() }}</h6>
                                <small class="text-muted">Rejected</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="card bg-light-primary">
                            <div class="card-body p-2 text-center">
                                <h6 class="mb-0">{{ $purchaseOrders->where('status', 'processed')->count() }}</h6>
                                <small class="text-muted">Processed</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <div class="card bg-light-dark">
                            <div class="card-body p-2 text-center">
                                <h6 class="mb-0">{{ $purchaseOrders->where('status', 'closed')->count() }}</h6>
                                <small class="text-muted">Closed</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bulk Actions -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary btn-sm" id="selectAll">
                                <i class="fas fa-check-square"></i> Select All
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="deselectAll">
                                <i class="fas fa-square"></i> Deselect All
                            </button>
                        </div>
                        <span class="ms-2 text-muted" id="selectedCount">0 selected</span>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-success btn-sm" id="bulkSubmit" disabled>
                                <i class="fas fa-paper-plane"></i> Bulk Submit
                            </button>
                            <button type="button" class="btn btn-primary btn-sm" id="bulkApprove" disabled>
                                <i class="fas fa-check"></i> Bulk Approve
                            </button>
                            <button type="button" class="btn btn-warning btn-sm" id="bulkProcess" disabled>
                                <i class="fas fa-cogs"></i> Bulk Process
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead class="table-light">
                            <tr>
                                <th width="3%">
                                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox">
                                </th>
                                <th width="5%">No</th>
                                <th width="12%">
                                    @php
                                        $currentSort = request('sort_by');
                                        $currentDirection = request('sort_direction', 'desc');
                                        $newDirection = ($currentSort === 'nomor_po' && $currentDirection === 'asc') ? 'desc' : 'asc';
                                        $sortUrl = request()->fullUrlWithQuery(['sort_by' => 'nomor_po', 'sort_direction' => $newDirection, 'page' => 1]);
                                    @endphp
                                    <a href="{{ $sortUrl }}" class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                                        <span>Nomor PO</span>
                                        @if($currentSort === 'nomor_po')
                                            <i class="fas fa-sort-{{ $currentDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-muted"></i>
                                        @endif
                                    </a>
                                </th>
                                <th width="12%">
                                    @php
                                        $newDirection = ($currentSort === 'supplier' && $currentDirection === 'asc') ? 'desc' : 'asc';
                                        $sortUrl = request()->fullUrlWithQuery(['sort_by' => 'supplier', 'sort_direction' => $newDirection, 'page' => 1]);
                                    @endphp
                                    <a href="{{ $sortUrl }}" class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                                        <span>Supplier</span>
                                        @if($currentSort === 'supplier')
                                            <i class="fas fa-sort-{{ $currentDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-muted"></i>
                                        @endif
                                    </a>
                                </th>
                                <th width="8%">
                                    @php
                                        $newDirection = ($currentSort === 'tanggal_po' && $currentDirection === 'asc') ? 'desc' : 'asc';
                                        $sortUrl = request()->fullUrlWithQuery(['sort_by' => 'tanggal_po', 'sort_direction' => $newDirection, 'page' => 1]);
                                    @endphp
                                    <a href="{{ $sortUrl }}" class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                                        <span>Tanggal PO</span>
                                        @if($currentSort === 'tanggal_po')
                                            <i class="fas fa-sort-{{ $currentDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-muted"></i>
                                        @endif
                                    </a>
                                </th>
                                <th width="8%">
                                    @php
                                        $newDirection = ($currentSort === 'status' && $currentDirection === 'asc') ? 'desc' : 'asc';
                                        $sortUrl = request()->fullUrlWithQuery(['sort_by' => 'status', 'sort_direction' => $newDirection, 'page' => 1]);
                                    @endphp
                                    <a href="{{ $sortUrl }}" class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                                        <span>Status</span>
                                        @if($currentSort === 'status')
                                            <i class="fas fa-sort-{{ $currentDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-muted"></i>
                                        @endif
                                    </a>
                                </th>
                                <th width="6%">
                                    @php
                                        $newDirection = ($currentSort === 'priority' && $currentDirection === 'asc') ? 'desc' : 'asc';
                                        $sortUrl = request()->fullUrlWithQuery(['sort_by' => 'priority', 'sort_direction' => $newDirection, 'page' => 1]);
                                    @endphp
                                    <a href="{{ $sortUrl }}" class="text-decoration-none text-dark d-flex align-items-center justify-content-between">
                                        <span>Priority</span>
                                        @if($currentSort === 'priority')
                                            <i class="fas fa-sort-{{ $currentDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-muted"></i>
                                        @endif
                                    </a>
                                </th>
                                <th width="8%">Type</th>
                                <th width="10%">
                                    @php
                                        $newDirection = ($currentSort === 'total_amount' && $currentDirection === 'asc') ? 'desc' : 'asc';
                                        $sortUrl = request()->fullUrlWithQuery(['sort_by' => 'total_amount', 'sort_direction' => $newDirection, 'page' => 1]);
                                    @endphp
                                    <a href="{{ $sortUrl }}" class="text-decoration-none text-dark d-flex align-items-center justify-content-end">
                                        <span>Total Amount</span>
                                        @if($currentSort === 'total_amount')
                                            <i class="fas fa-sort-{{ $currentDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-muted"></i>
                                        @endif
                                    </a>
                                </th>
                                <th width="12%">Attendance</th>
                                <th width="12%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchaseOrders as $index => $po)
                            <tr class="{{ $po->isOverdue() ? 'table-danger' : ($po->getDaysUntilDue() <= 3 && $po->getDaysUntilDue() > 0 ? 'table-warning' : '') }}">
                                <td>
                                    <input type="checkbox" class="form-check-input po-checkbox" value="{{ $po->id }}"
                                           data-status="{{ $po->status }}" data-priority="{{ $po->priority }}">
                                </td>
                                <td>{{ $index + 1 + ($purchaseOrders->currentPage() - 1) * $purchaseOrders->perPage() }}</td>
                                <td>
                                    <a href="{{ route('purchase-order.show', $po->id) }}" class="text-primary fw-bold">
                                        {{ $po->nomor_po }}
                                    </a>
                                    @if($po->isOverdue())
                                    <br><small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Overdue</small>
                                    @elseif($po->getDaysUntilDue() <= 3 && $po->getDaysUntilDue() > 0)
                                    <br><small class="text-warning"><i class="fas fa-clock"></i> Due in {{ $po->getDaysUntilDue() }} days</small>
                                    @endif
                                </td>
                                <td>
                                    {{ $po->supplier->nama_supplier ?? '-' }}
                                    @if($po->isRevision())
                                    <br><small class="text-warning"><i class="fas fa-edit"></i> Rev.{{ $po->revisi_no }}</small>
                                    @endif
                                </td>
                                <td>
                                    {{ $po->tanggal_po->format('d/m/Y') }}
                                    <br><small class="text-muted">Due: {{ $po->tanggal_dibutuhkan->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $po->status_badge_class }}">
                                        {{ $po->status_label }}
                                    </span>
                                    @if($po->hasActiveDeliveryOrders())
                                    <br><small class="text-info"><i class="fas fa-truck"></i> Has DO</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $po->priority_badge_class }}">
                                        {{ $po->priority_label }}
                                    </span>
                                </td>
                                <td>
                                    @php
                                        $hasNonInventoryItems = $po->details()->where('is_non_inventory', true)->exists();
                                        $hasInventoryItems = $po->details()->where('is_non_inventory', false)->exists();
                                    @endphp
                                    @if($hasNonInventoryItems && $hasInventoryItems)
                                        <span class="badge rounded-pill bg-warning">
                                            <i class="fas fa-layer-group me-1"></i>Mixed
                                        </span>
                                    @elseif($hasNonInventoryItems)
                                        <span class="badge rounded-pill bg-info">
                                            <i class="fas fa-box-open me-1"></i>Non-Inventory
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-success">
                                            <i class="fas fa-boxes me-1"></i>Inventory
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @php
                                        // Calculate total amount with per-item PPN/PPH
                                        $subtotal = 0;
                                        $totalPPN = 0;
                                        $totalPPH23 = 0;
                                        foreach($po->details as $detail) {
                                            $itemSubtotal = $detail->qty_ordered * $detail->unit_price;
                                            $itemPPN = ($itemSubtotal * ($detail->ppn_percentage ?? 0)) / 100;
                                            $itemPPH23 = ($itemSubtotal * ($detail->pph23_percentage ?? 0)) / 100;

                                            $subtotal += $itemSubtotal;
                                            $totalPPN += $itemPPN;
                                            $totalPPH23 += $itemPPH23;
                                        }

                                        $discountTotal = $po->calculated_discount_total ?? 0;
                                        $subtotalAfterDiscount = max(0, $subtotal - $discountTotal);
                                        $biayaTambahanTotal = $po->biayaTambahan->sum('nominal');
                                        $grandTotal = $subtotalAfterDiscount + $totalPPN + $totalPPH23 + $biayaTambahanTotal;
                                    @endphp
                                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                    @if($po->getCompletionPercentage() > 0)
                                    <br><small class="text-success">{{ $po->getCompletionPercentage() }}% complete</small>
                                    @endif
                                </td>
                                <td>
                                    @if($po->attendance)
                                        <span class="text-truncate d-inline-block" style="max-width: 150px;" title="{{ $po->attendance }}">
                                            {{ Str::limit($po->attendance, 50) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm dropdown-toggle" type="button"
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                style="background: none; border: none; color: #6c757d;">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('purchase-order.show', $po->id) }}">
                                                    <i class="fas fa-eye me-1"></i> Detail
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('purchase-order.print', $po->id) }}" target="_blank">
                                                    <i class="fas fa-file-pdf me-1"></i> Cetak PDF
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ route('purchase-order.print-browser', $po->id) }}" target="_blank">
                                                    <i class="fas fa-print me-1"></i> Print
                                                </a>
                                            </li>
                                            @can('purchase-order-edit')
                                            @if(in_array($po->status, ['draft', 'rejected','acknowledged','pending_approval','processed','approved']))
                                            <li>
                                                <a class="dropdown-item" href="#" onclick="checkPORevisionEligibility({{ $po->id }})">
                                                    <i class="fas fa-edit me-1"></i> Edit
                                                </a>
                                            </li>
                                            @endif
                                            @endcan
                                            @if($po->status == 'draft')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.submit', $po->id) }}"
                                                      style="display: inline;" class="submit-po-form">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-paper-plane me-1"></i> Submit
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @if(in_array($po->status, ['submitted', 'acknowledged']))
                                            @can('purchase-order-approve')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.approve', $po->id) }}"
                                                      style="display: inline;" class="approve-po-form">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-check me-1"></i> Approve
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.reject', $po->id) }}"
                                                      style="display: inline;" class="reject-po-form">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-times-circle me-1"></i> Reject
                                                    </button>
                                                </form>
                                            </li>
                                            @endcan
                                            @can('purchase-order-acknowledge')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.acknowledge', $po->id) }}"
                                                      style="display: inline;" class="acknowledge-po-form">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-info-circle me-1"></i> Acknowledge
                                                    </button>
                                                </form>
                                            </li>
                                            @endcan
                                            @endif
                                            @if($po->status == 'approved')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.process', $po->id) }}"
                                                      style="display: inline;" class="process-po-form">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-play me-1"></i> Process
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @if($po->status == 'processing')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.close', $po->id) }}"
                                                      style="display: inline;" class="close-po-form">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="fas fa-check-circle me-1"></i> Close
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            @if(in_array($po->status, ['draft', 'submitted', 'processed']))
                                            @can('purchase-order-submit')
                                            <li>
                                                <form method="POST" action="{{ route('purchase-order.cancel', $po->id) }}"
                                                      style="display: inline;" class="cancel-po-form">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="fas fa-times me-1"></i> Cancel
                                                    </button>
                                                </form>
                                            </li>
                                            @endcan
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="text-center">Tidak ada data Purchase Order</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($purchaseOrders->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $purchaseOrders->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Bulk Actions Forms -->
<form id="bulkSubmitForm" method="POST" action="{{ route('purchase-order.bulk-submit') }}" style="display: none;">
    @csrf
    <input type="hidden" name="po_ids" id="bulkSubmitIds">
</form>

<form id="bulkApproveForm" method="POST" action="{{ route('purchase-order.bulk-approve') }}" style="display: none;">
    @csrf
    <input type="hidden" name="po_ids" id="bulkApproveIds">
</form>

<form id="bulkProcessForm" method="POST" action="{{ route('purchase-order.bulk-process') }}" style="display: none;">
    @csrf
    <input type="hidden" name="po_ids" id="bulkProcessIds">
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show session alerts with SweetAlert2
    @if (session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonColor: '#28a745',
            confirmButtonText: 'OK'
        });
    @endif

    @if (session('error'))
        Swal.fire({
            title: 'Error!',
            text: '{{ session('error') }}',
            icon: 'error',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    @endif

    // Individual form confirmations with SweetAlert2
    document.querySelectorAll('.submit-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Submit PO',
                text: 'Yakin ingin submit PO ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Submit!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    document.querySelectorAll('.approve-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Approve PO',
                text: 'Yakin ingin approve PO ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Approve!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    document.querySelectorAll('.reject-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Reject PO',
                text: 'Yakin ingin reject PO ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Reject!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    document.querySelectorAll('.acknowledge-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Acknowledge PO',
                text: 'Yakin ingin menandai PO ini sebagai Di Ketahui?',
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#17a2b8',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Acknowledge!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    document.querySelectorAll('.process-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Process PO',
                text: 'Yakin ingin process PO ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Process!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    document.querySelectorAll('.close-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Close PO',
                text: 'Yakin ingin close PO ini?',
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Close!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    document.querySelectorAll('.cancel-po-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Cancel PO',
                text: 'Yakin ingin cancel PO ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Cancel!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });

    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const poCheckboxes = document.querySelectorAll('.po-checkbox');
    const selectAllBtn = document.getElementById('selectAll');
    const deselectAllBtn = document.getElementById('deselectAll');
    const selectedCountSpan = document.getElementById('selectedCount');
    const bulkSubmitBtn = document.getElementById('bulkSubmit');
    const bulkApproveBtn = document.getElementById('bulkApprove');
    const bulkProcessBtn = document.getElementById('bulkProcess');
    const bulkSubmitForm = document.getElementById('bulkSubmitForm');
    const bulkApproveForm = document.getElementById('bulkApproveForm');
    const bulkProcessForm = document.getElementById('bulkProcessForm');

    // Select All Checkbox
    selectAllCheckbox.addEventListener('change', function() {
        poCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
        updateBulkButtons();
    });

    // Individual Checkboxes
    poCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectAllCheckbox();
            updateSelectedCount();
            updateBulkButtons();
        });
    });

    // Select All Button
    selectAllBtn.addEventListener('click', function() {
        poCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });
        selectAllCheckbox.checked = true;
        updateSelectedCount();
        updateBulkButtons();
    });

    // Deselect All Button
    deselectAllBtn.addEventListener('click', function() {
        poCheckboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        selectAllCheckbox.checked = false;
        updateSelectedCount();
        updateBulkButtons();
    });

    // Bulk Submit Button
    bulkSubmitBtn.addEventListener('click', function() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) return;

        Swal.fire({
            title: 'Konfirmasi Submit PO',
            text: `Yakin ingin submit ${selectedIds.length} PO yang dipilih?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Submit!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('bulkSubmitIds').value = JSON.stringify(selectedIds);
                bulkSubmitForm.submit();
            }
        });
    });

    // Bulk Approve Button
    bulkApproveBtn.addEventListener('click', function() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) return;

        Swal.fire({
            title: 'Konfirmasi Approve PO',
            text: `Yakin ingin approve ${selectedIds.length} PO yang dipilih?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Approve!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('bulkApproveIds').value = JSON.stringify(selectedIds);
                bulkApproveForm.submit();
            }
        });
    });

    // Bulk Process Button
    bulkProcessBtn.addEventListener('click', function() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) return;

        Swal.fire({
            title: 'Konfirmasi Process PO',
            text: `Yakin ingin memproses ${selectedIds.length} PO yang dipilih?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Process!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('bulkProcessIds').value = JSON.stringify(selectedIds);
                bulkProcessForm.submit();
            }
        });
    });

    function updateSelectAllCheckbox() {
        const checkedCount = document.querySelectorAll('.po-checkbox:checked').length;
        const totalCount = poCheckboxes.length;

        if (checkedCount === 0) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = false;
        } else if (checkedCount === totalCount) {
            selectAllCheckbox.checked = true;
            selectAllCheckbox.indeterminate = false;
        } else {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.indeterminate = true;
        }
    }

    function updateSelectedCount() {
        const selectedCount = document.querySelectorAll('.po-checkbox:checked').length;
        selectedCountSpan.textContent = `${selectedCount} selected`;
    }

    function updateBulkButtons() {
        const selectedCheckboxes = document.querySelectorAll('.po-checkbox:checked');
        const canSubmit = Array.from(selectedCheckboxes).some(cb => cb.dataset.status === 'draft');
        const canApprove = Array.from(selectedCheckboxes).some(cb =>
            ['submitted', 'acknowledged'].includes(cb.dataset.status)
        );
        const canProcess = Array.from(selectedCheckboxes).some(cb => cb.dataset.status === 'approved');

        bulkSubmitBtn.disabled = !canSubmit || selectedCheckboxes.length === 0;
        bulkApproveBtn.disabled = !canApprove || selectedCheckboxes.length === 0;
        bulkProcessBtn.disabled = !canProcess || selectedCheckboxes.length === 0;
    }

    function getSelectedIds() {
        return Array.from(document.querySelectorAll('.po-checkbox:checked')).map(cb => cb.value);
    }

    // Initialize
    updateSelectedCount();
    updateBulkButtons();
});

// Function to check PO revision eligibility
function checkPORevisionEligibility(poId) {
    // Check revision eligibility first
    fetch('{{ url("purchase-order") }}/' + poId + '/check-revision-eligibility')
        .then(response => response.json())
        .then(data => {
            if (data.can_revise) {
                // Redirect to edit page
                window.location.href = '{{ url("purchase-order") }}/' + poId + '/edit';
            } else {
                // Show SweetAlert with error message
                Swal.fire({
                    title: 'Tidak Dapat Direvisi',
                    text: data.message,
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                title: 'Error',
                text: 'Terjadi kesalahan saat mengecek kelayakan revisi.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
}
</script>
@endpush
