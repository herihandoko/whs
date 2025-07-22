@extends('layouts.admin')

@section('title', 'Cross-Location Analytics Dashboard')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.css">
<style>
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .stat-card.success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    .stat-card.warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .stat-card.info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .stat-label {
        font-size: 0.875rem;
        opacity: 0.9;
    }
    .route-badge {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        padding: 0.375rem 0.75rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        margin: 0.125rem;
        display: inline-block;
    }
    .activity-item {
        border-left: 3px solid #667eea;
        padding: 0.75rem 1rem;
        margin-bottom: 0.75rem;
        background: #f8f9fa;
        border-radius: 0 0.375rem 0.375rem 0;
    }
</style>
@endpush

@section('content')
<div class="content-wrapper">
    <div class="content-header row">
        <div class="content-header-left col-md-6 col-12 mb-2">
            <h3 class="content-header-title">Cross-Location Analytics Dashboard</h3>
            <div class="row breadcrumbs-top">
                <div class="breadcrumb-wrapper col-12">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Analytics</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content-body">
            <!-- Date Filter -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Filter Periode</h4>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('dashboard-analytics.index') }}" class="row align-items-end">
                                <div class="col-md-3">
                                    <label for="start_date">Start Date</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
                                </div>
                                <div class="col-md-3">
                                    <label for="end_date">End Date</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i data-feather="filter"></i> Filter
                                    </button>
                                    <a href="{{ route('dashboard-analytics.index') }}" class="btn btn-warning btn-block">
                                        <i data-feather="refresh-cw"></i> Reset
                                    </a>
                                </div>
                                    
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="stat-card">
                        <div class="stat-number">{{ number_format($crossLocationStats['total_transfers']) }}</div>
                        <div class="stat-label">Total Cross-Location Transfers</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="stat-card success">
                        <div class="stat-number">{{ number_format($crossLocationStats['completed_transfers']) }}</div>
                        <div class="stat-label">Completed Transfers</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="stat-card warning">
                        <div class="stat-number">{{ $crossLocationStats['completion_rate'] }}%</div>
                        <div class="stat-label">Completion Rate</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="stat-card info">
                        <div class="stat-number">Rp {{ number_format($crossLocationStats['total_value']) }}</div>
                        <div class="stat-label">Total Transfer Value</div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row">
                <div class="col-xl-8 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Monthly Transfer Trends ({{ date('Y') }})</h4>
                        </div>
                        <div class="card-body">
                            <canvas id="monthlyTrendsChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Transfer Status Distribution</h4>
                        </div>
                        <div class="card-body">
                            <canvas id="statusDistributionChart" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Routes and Location Performance -->
            <div class="row">
                <div class="col-xl-6 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Top Transfer Routes</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Route</th>
                                            <th>Transfers</th>
                                            <th>Total Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($topRoutes as $route)
                                        <tr>
                                            <td>
                                                <span class="route-badge">
                                                    {{ $route->sendingLokasi->lokasi_nama ?? 'Unknown' }} 
                                                    <i class="fas fa-arrow-right"></i> 
                                                    {{ $route->receivingLokasi->lokasi_nama ?? 'Unknown' }}
                                                </span>
                                            </td>
                                            <td>{{ $route->transfer_count }}</td>
                                            <td>Rp {{ number_format($route->total_value) }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="3" class="text-center">No cross-location transfers found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Location Performance</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Location</th>
                                            <th>Sent</th>
                                            <th>Received</th>
                                            <th>Completed</th>
                                            <th>Rate</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($locationPerformance as $perf)
                                        <tr>
                                            <td>{{ $perf['location']->lokasi_nama }}</td>
                                            <td>{{ $perf['sent_count'] }}</td>
                                            <td>{{ $perf['received_count'] }}</td>
                                            <td>{{ $perf['completed_count'] }}</td>
                                            <td>
                                                <span class="badge badge-{{ $perf['completion_rate'] >= 80 ? 'success' : ($perf['completion_rate'] >= 60 ? 'warning' : 'danger') }}">
                                                    {{ $perf['completion_rate'] }}%
                                                </span>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No location performance data</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Recent Cross-Location Activities</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @forelse($recentActivities as $activity)
                                <div class="col-md-6">
                                    <div class="activity-item">
                                        <div class="d-flex justify-content-between">
                                            <strong>{{ $activity->nomor_do }}</strong>
                                            <span class="badge badge-{{ $activity->status == 'received' ? 'success' : ($activity->status == 'delivered' ? 'info' : 'warning') }}">
                                                {{ ucfirst($activity->status) }}
                                            </span>
                                        </div>
                                        <div class="text-muted">
                                            <small>
                                                {{ $activity->sendingLokasi->lokasi_nama ?? 'Unknown' }} 
                                                <i class="fas fa-arrow-right"></i> 
                                                {{ $activity->receivingLokasi->lokasi_nama ?? 'Unknown' }}
                                            </small>
                                        </div>
                                        <div class="text-muted">
                                            <small>
                                                Supplier: {{ $activity->supplier_name }} | 
                                                Value: Rp {{ number_format($activity->total_amount) }} |
                                                {{ $activity->created_at->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12">
                                    <p class="text-center text-muted">No recent cross-location activities</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Trends Chart
    const monthlyTrendsCtx = document.getElementById('monthlyTrendsChart').getContext('2d');
    const monthlyTrendsChart = new Chart(monthlyTrendsCtx, {
        type: 'line',
        data: {
            labels: @json(collect($monthlyTrends)->pluck('month')),
            datasets: [{
                label: 'Cross-Location Transfers',
                data: @json(collect($monthlyTrends)->pluck('count')),
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Status Distribution Chart
    const statusDistributionCtx = document.getElementById('statusDistributionChart').getContext('2d');
    const statusDistributionChart = new Chart(statusDistributionCtx, {
        type: 'doughnut',
        data: {
            labels: @json($statusDistribution->keys()),
            datasets: [{
                data: @json($statusDistribution->values()),
                backgroundColor: [
                    '#667eea',
                    '#11998e',
                    '#f093fb',
                    '#4facfe',
                    '#ff9a9e',
                    '#a8edea'
                ],
                borderWidth: 0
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
});
</script>
@endpush 