@extends('layouts.admin')

@section('title', 'Purchase Order Dashboard')

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card card-statistics">
            <div class="card-body">
                <div class="d-flex flex-row">
                    <div class="avatar bg-light-primary me-2">
                        <div class="avatar-content">
                            <i class="fas fa-file-invoice text-primary"></i>
                        </div>
                    </div>
                    <div class="my-auto">
                        <h4 class="fw-bolder mb-0">{{ number_format($totalPO) }}</h4>
                        <p class="card-text font-small-3 mb-0">Total PO</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-12">
        <div class="card card-statistics">
            <div class="card-body">
                <div class="d-flex flex-row">
                    <div class="avatar bg-light-warning me-2">
                        <div class="avatar-content">
                            <i class="fas fa-clock text-warning"></i>
                        </div>
                    </div>
                    <div class="my-auto">
                        <h4 class="fw-bolder mb-0">{{ number_format($draftPO) }}</h4>
                        <p class="card-text font-small-3 mb-0">Draft</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-12">
        <div class="card card-statistics">
            <div class="card-body">
                <div class="d-flex flex-row">
                    <div class="avatar bg-light-info me-2">
                        <div class="avatar-content">
                            <i class="fas fa-paper-plane text-info"></i>
                        </div>
                    </div>
                    <div class="my-auto">
                        <h4 class="fw-bolder mb-0">{{ number_format($submittedPO) }}</h4>
                        <p class="card-text font-small-3 mb-0">Submitted</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-12">
        <div class="card card-statistics">
            <div class="card-body">
                <div class="d-flex flex-row">
                    <div class="avatar bg-light-success me-2">
                        <div class="avatar-content">
                            <i class="fas fa-check text-success"></i>
                        </div>
                    </div>
                    <div class="my-auto">
                        <h4 class="fw-bolder mb-0">{{ number_format($approvedPO) }}</h4>
                        <p class="card-text font-small-3 mb-0">Approved</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Summary -->
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card card-statistics">
            <div class="card-body">
                <div class="d-flex flex-row">
                    <div class="avatar bg-light-primary me-2">
                        <div class="avatar-content">
                            <i class="fas fa-money-bill text-primary"></i>
                        </div>
                    </div>
                    <div class="my-auto">
                        <h4 class="fw-bolder mb-0">Rp {{ number_format($totalPOValue, 0, ',', '.') }}</h4>
                        <p class="card-text font-small-3 mb-0">Total Value</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-12">
        <div class="card card-statistics">
            <div class="card-body">
                <div class="d-flex flex-row">
                    <div class="avatar bg-light-success me-2">
                        <div class="avatar-content">
                            <i class="fas fa-calendar text-success"></i>
                        </div>
                    </div>
                    <div class="my-auto">
                        <h4 class="fw-bolder mb-0">{{ number_format($monthlyPO) }}</h4>
                        <p class="card-text font-small-3 mb-0">This Month</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-12">
        <div class="card card-statistics">
            <div class="card-body">
                <div class="d-flex flex-row">
                    <div class="avatar bg-light-success me-2">
                        <div class="avatar-content">
                            <i class="fas fa-dollar-sign text-success"></i>
                        </div>
                    </div>
                    <div class="my-auto">
                        <h4 class="fw-bolder mb-0">Rp {{ number_format($monthlyPOValue, 0, ',', '.') }}</h4>
                        <p class="card-text font-small-3 mb-0">Monthly Value</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 col-12">
        <div class="card card-statistics">
            <div class="card-body">
                <div class="d-flex flex-row">
                    <div class="avatar bg-light-danger me-2">
                        <div class="avatar-content">
                            <i class="fas fa-exclamation-triangle text-danger"></i>
                        </div>
                    </div>
                    <div class="my-auto">
                        <h4 class="fw-bolder mb-0">{{ number_format($urgentPO) }}</h4>
                        <p class="card-text font-small-3 mb-0">Urgent PO</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Charts -->
    <div class="col-xl-6 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">PO by Status</h4>
            </div>
            <div class="card-body">
                <canvas id="poStatusChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">PO by Priority</h4>
            </div>
            <div class="card-body">
                <canvas id="poPriorityChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Monthly Trend -->
    <div class="col-xl-8 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Monthly PO Trend</h4>
            </div>
            <div class="card-body">
                <canvas id="monthlyTrendChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Suppliers -->
    <div class="col-xl-4 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Top Suppliers</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Supplier</th>
                                <th>PO Count</th>
                                <th>Total Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topSuppliers as $supplier)
                            <tr>
                                <td>{{ $supplier->supplier->nama_supplier ?? 'N/A' }}</td>
                                <td>{{ $supplier->po_count }}</td>
                                <td>Rp {{ number_format($supplier->total_value, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent PO -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Recent Purchase Orders</h4>
                <a href="{{ route('purchase-order.index') }}" class="btn btn-primary btn-sm">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor PO</th>
                                <th>Supplier</th>
                                <th>Tanggal PO</th>
                                <th>Status</th>
                                <th>Priority</th>
                                <th>Total Amount</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPO as $index => $po)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <a href="{{ route('purchase-order.show', $po->id) }}" class="text-primary fw-bold">
                                        {{ $po->nomor_po }}
                                    </a>
                                </td>
                                <td>{{ $po->supplier->nama_supplier }}</td>
                                <td>{{ $po->tanggal_po->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $po->status_badge_class }}">
                                        {{ $po->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $po->priority_badge_class }}">
                                        {{ $po->priority_label }}
                                    </span>
                                </td>
                                <td class="text-end">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                                <td>{{ $po->creator->name ?? 'N/A' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data Purchase Order</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset("assets/offline/chart.min.js") }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // PO Status Chart
    const statusCtx = document.getElementById('poStatusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($poByStatus)) !!},
            datasets: [{
                data: {!! json_encode(array_values($poByStatus)) !!},
                backgroundColor: [
                    '#ffc107', // Draft
                    '#17a2b8', // Submitted
                    '#28a745', // Approved
                    '#dc3545', // Rejected
                    '#007bff', // Processed
                    '#6c757d'  // Closed
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // PO Priority Chart
    const priorityCtx = document.getElementById('poPriorityChart').getContext('2d');
    new Chart(priorityCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($poByPriority)) !!},
            datasets: [{
                label: 'PO Count',
                data: {!! json_encode(array_values($poByPriority)) !!},
                backgroundColor: [
                    '#17a2b8', // Low
                    '#007bff', // Normal
                    '#ffc107', // High
                    '#dc3545'  // Urgent
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Monthly Trend Chart
    const trendCtx = document.getElementById('monthlyTrendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($monthlyTrend, 'month')) !!},
            datasets: [{
                label: 'PO Count',
                data: {!! json_encode(array_column($monthlyTrend, 'count')) !!},
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endpush 