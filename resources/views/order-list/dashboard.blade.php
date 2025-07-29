@extends('layouts.admin')

@section('title', 'Order List Dashboard')

@push('css')
<link rel="stylesheet" href="{{ asset('app-assets/vendors/css/charts/apexcharts.css') }}">
<style>
.dashboard-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.15);
}

.dashboard-card .card-body {
    padding: 2rem;
}

.dashboard-card .card-title {
    color: rgba(255,255,255,0.9);
    font-size: 0.9rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.dashboard-card .card-value {
    color: white;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    line-height: 1;
}

.dashboard-card .card-subtitle {
    color: rgba(255,255,255,0.8);
    font-size: 0.85rem;
    margin-bottom: 0;
}

.dashboard-card .card-icon {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

/* Card variations */
.card-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.card-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.card-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.card-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.card-danger {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
}

.card-dark {
    background: linear-gradient(135deg, #434343 0%, #000000 100%);
}

/* Chart containers */
.chart-container {
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.chart-container .chart-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #f0f0f0;
}

.chart-container .chart-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #333;
    margin: 0;
}

.chart-container .chart-subtitle {
    color: #666;
    font-size: 0.9rem;
    margin: 0;
}

/* Activity cards */
.activity-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    padding: 1.5rem;
    margin-bottom: 1rem;
    border-left: 4px solid #667eea;
    transition: all 0.3s ease;
}

.activity-card:hover {
    transform: translateX(5px);
    box-shadow: 0 4px 25px rgba(0,0,0,0.12);
}

.activity-card .activity-header {
    display: flex;
    justify-content: between;
    align-items: flex-start;
    margin-bottom: 0.5rem;
}

.activity-card .activity-title {
    font-weight: 600;
    color: #333;
    margin: 0;
    font-size: 1rem;
}

.activity-card .activity-badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-weight: 500;
}

.activity-card .activity-meta {
    color: #666;
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
}

.activity-card .activity-description {
    color: #555;
    font-size: 0.9rem;
    margin: 0;
}

/* Alert cards */
.alert-card {
    background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
    border: none;
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    border-left: 4px solid #ff6b35;
}

.alert-card .alert-title {
    color: #d63384;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.alert-card .alert-content {
    color: #6c757d;
    margin: 0;
}

/* Stats grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .dashboard-card .card-value {
        font-size: 2rem;
    }
    
    .dashboard-card .card-body {
        padding: 1.5rem;
    }
}

/* Loading animation */
.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid rgba(255,255,255,.3);
    border-radius: 50%;
    border-top-color: #fff;
    animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}

/* Custom scrollbar */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="page-title">
                    <i data-feather="bar-chart-2" class="me-2"></i>
                    Order List Dashboard
                </h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Order List Dashboard</li>
                </ul>
            </div>
            <div class="col-auto">
                <a href="{{ route('order-list.index') }}" class="btn btn-primary">
                    <i data-feather="list" class="me-1"></i>
                    View All Order Lists
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <!-- Total Order Lists -->
        <div class="card dashboard-card card-primary">
            <div class="card-body">
                <div class="card-icon">
                    <i data-feather="file-text"></i>
                </div>
                <div class="card-title">Total Order Lists</div>
                <div class="card-value">{{ number_format($totalOrderLists) }}</div>
                <div class="card-subtitle">All time order lists</div>
            </div>
        </div>

        <!-- Total Items -->
        <div class="card dashboard-card card-success">
            <div class="card-body">
                <div class="card-icon">
                    <i data-feather="package"></i>
                </div>
                <div class="card-title">Total Items</div>
                <div class="card-value">{{ number_format($totalItems) }}</div>
                <div class="card-subtitle">Total items requested</div>
            </div>
        </div>

        <!-- Total Value -->
        <div class="card dashboard-card card-warning">
            <div class="card-body">
                <div class="card-icon">
                    <i data-feather="dollar-sign"></i>
                </div>
                <div class="card-title">Total Value</div>
                <div class="card-value">
                    @if($totalValue > 0)
                        Rp {{ number_format($totalValue) }}
                    @else
                        N/A
                    @endif
                </div>
                <div class="card-subtitle">
                    @if($totalValue > 0)
                        Estimated total value
                    @else
                        Price data not available
                    @endif
                </div>
            </div>
        </div>

        <!-- This Month -->
        <div class="card dashboard-card card-info">
            <div class="card-body">
                <div class="card-icon">
                    <i data-feather="calendar"></i>
                </div>
                <div class="card-title">This Month</div>
                <div class="card-value">{{ number_format($thisMonthOrderLists) }}</div>
                <div class="card-subtitle">
                    @if($monthlyGrowth > 0)
                        <i data-feather="trending-up" class="me-1"></i> +{{ number_format($monthlyGrowth, 1) }}%
                    @elseif($monthlyGrowth < 0)
                        <i data-feather="trending-down" class="me-1"></i> {{ number_format($monthlyGrowth, 1) }}%
                    @else
                        <i data-feather="minus" class="me-1"></i> No change
                    @endif
                    vs last month
                </div>
            </div>
        </div>

        <!-- This Week -->
        <div class="card dashboard-card card-danger">
            <div class="card-body">
                <div class="card-icon">
                    <i data-feather="clock"></i>
                </div>
                <div class="card-title">This Week</div>
                <div class="card-value">{{ number_format($thisWeekOrderLists) }}</div>
                <div class="card-subtitle">
                    @if($weeklyGrowth > 0)
                        <i data-feather="trending-up" class="me-1"></i> +{{ number_format($weeklyGrowth, 1) }}%
                    @elseif($weeklyGrowth < 0)
                        <i data-feather="trending-down" class="me-1"></i> {{ number_format($weeklyGrowth, 1) }}%
                    @else
                        <i data-feather="minus" class="me-1"></i> No change
                    @endif
                    vs last week
                </div>
            </div>
        </div>

        <!-- Expiring Soon -->
        <div class="card dashboard-card card-dark">
            <div class="card-body">
                <div class="card-icon">
                    <i data-feather="alert-triangle"></i>
                </div>
                <div class="card-title">Expiring Soon</div>
                <div class="card-value">{{ $expiringSoon->count() }}</div>
                <div class="card-subtitle">Next 7 days</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Charts Column -->
        <div class="col-lg-8">
            <!-- Status Distribution Chart -->
            <div class="chart-container">
                <div class="chart-header">
                    <div>
                        <h5 class="chart-title">Status Distribution</h5>
                        <p class="chart-subtitle">Distribution of order lists by status</p>
                    </div>
                </div>
                <div id="statusChart" style="height: 300px;"></div>
            </div>

            <!-- Monthly Trend Chart -->
            <div class="chart-container">
                <div class="chart-header">
                    <div>
                        <h5 class="chart-title">Monthly Trend</h5>
                        <p class="chart-subtitle">Order lists created over the last 12 months</p>
                    </div>
                </div>
                <div id="monthlyChart" style="height: 300px;"></div>
            </div>

            <!-- Category Distribution Chart -->
            <div class="chart-container">
                <div class="chart-header">
                    <div>
                        <h5 class="chart-title">Category Distribution</h5>
                        <p class="chart-subtitle">Distribution by urgency category</p>
                    </div>
                </div>
                <div id="categoryChart" style="height: 300px;"></div>
            </div>
        </div>

        <!-- Sidebar Column -->
        <div class="col-lg-4">
            <!-- Expiring Soon Alerts -->
            @if($expiringSoon->count() > 0)
            <div class="alert-card">
                <h6 class="alert-title">
                    <i data-feather="alert-triangle" class="me-1"></i>
                    Expiring Soon
                </h6>
                <p class="alert-content">The following order lists will expire in the next 7 days:</p>
                
                <div class="custom-scrollbar" style="max-height: 300px; overflow-y: auto;">
                    @foreach($expiringSoon as $ol)
                    <div class="activity-card">
                        <div class="activity-header">
                            <h6 class="activity-title">{{ $ol->nomor_ol }}</h6>
                            <span class="activity-badge badge-{{ $ol->category === 'urgent' ? 'danger' : 'info' }}">
                                {{ ucfirst($ol->category) }}
                            </span>
                        </div>
                        <div class="activity-meta">
                            <i data-feather="calendar" class="me-1"></i>
                            Expires: {{ $ol->masa_aktif->format('d/m/Y') }}
                            <br>
                            <i data-feather="package" class="me-1"></i>
                            {{ $ol->details->count() }} items
                        </div>
                        <p class="activity-description">
                            {{ $ol->unit_name }} - {{ $ol->serial_number }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Recent Activity -->
            <div class="chart-container">
                <div class="chart-header">
                    <h5 class="chart-title">Recent Activity</h5>
                    <p class="chart-subtitle">Latest order lists created</p>
                </div>
                
                <div class="custom-scrollbar" style="max-height: 400px; overflow-y: auto;">
                    @forelse($recentActivity as $ol)
                    <div class="activity-card">
                        <div class="activity-header">
                            <h6 class="activity-title">{{ $ol->nomor_ol }}</h6>
                            <span class="activity-badge badge-{{ $ol->status === 'draft' ? 'secondary' : ($ol->status === 'processed_to_po' ? 'success' : 'warning') }}">
                                {{ ucfirst(str_replace('_', ' ', $ol->status)) }}
                            </span>
                        </div>
                        <div class="activity-meta">
                            <i data-feather="user" class="me-1"></i>
                            {{ $ol->creator->name ?? 'Unknown' }}
                            <br>
                            <i data-feather="clock" class="me-1"></i>
                            {{ $ol->created_at->diffForHumans() }}
                        </div>
                        <p class="activity-description">
                            {{ $ol->unit_name }} - {{ $ol->details->count() }} items
                        </p>
                    </div>
                    @empty
                    <div class="text-center text-muted py-3">
                        <i data-feather="inbox" class="me-2"></i>
                        No recent activity
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Top Units -->
            <div class="chart-container">
                <div class="chart-header">
                    <h5 class="chart-title">Top Units</h5>
                    <p class="chart-subtitle">Units with most order lists</p>
                </div>
                
                <div class="custom-scrollbar" style="max-height: 300px; overflow-y: auto;">
                    @forelse($topUnits as $unit)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <strong>{{ $unit->unit_name }}</strong>
                        </div>
                        <span class="badge bg-primary">{{ $unit->count }}</span>
                    </div>
                    @empty
                    <div class="text-center text-muted py-3">
                        <i data-feather="inbox" class="me-2"></i>
                        No data available
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset('app-assets/vendors/js/charts/apexcharts.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status Distribution Chart
    const statusChart = new ApexCharts(document.querySelector("#statusChart"), {
        chart: {
            type: 'donut',
            height: 300
        },
        series: @json(array_values($chartData['status']['data'] ?? [])),
        labels: @json($chartData['status']['labels'] ?? []),
        colors: @json($chartData['status']['colors'] ?? []),
        plotOptions: {
            pie: {
                donut: {
                    size: '65%',
                    labels: {
                        show: true,
                        name: {
                            show: true,
                            fontSize: '16px',
                            fontFamily: 'inherit',
                            color: '#6c757d'
                        },
                        value: {
                            show: true,
                            fontSize: '18px',
                            fontFamily: 'inherit',
                            color: '#333',
                            formatter: function (val) {
                                return val;
                            }
                        },
                        total: {
                            show: true,
                            label: 'Total',
                            fontSize: '16px',
                            fontFamily: 'inherit',
                            color: '#6c757d',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                            }
                        }
                    }
                }
            }
        },
        legend: {
            position: 'bottom',
            fontSize: '14px'
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                },
                legend: {
                    position: 'bottom'
                }
            }
        }]
    });
    statusChart.render();

    // Monthly Trend Chart
    const monthlyChart = new ApexCharts(document.querySelector("#monthlyChart"), {
        chart: {
            type: 'area',
            height: 300,
            toolbar: {
                show: false
            }
        },
        series: [{
            name: 'Order Lists',
            data: @json($chartData['monthly']['data'] ?? [])
        }],
        xaxis: {
            categories: @json($chartData['monthly']['labels'] ?? []),
            labels: {
                style: {
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            labels: {
                style: {
                    fontSize: '12px'
                }
            }
        },
        colors: ['#667eea'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.9,
                stops: [0, 90, 100]
            }
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        dataLabels: {
            enabled: false
        },
        grid: {
            borderColor: '#f1f1f1'
        }
    });
    monthlyChart.render();

    // Category Distribution Chart
    const categoryChart = new ApexCharts(document.querySelector("#categoryChart"), {
        chart: {
            type: 'pie',
            height: 300
        },
        series: @json(array_values($chartData['category']['data'] ?? [])),
        labels: @json($chartData['category']['labels'] ?? []),
        colors: @json($chartData['category']['colors'] ?? []),
        plotOptions: {
            pie: {
                dataLabels: {
                    offset: -5
                }
            }
        },
        legend: {
            position: 'bottom',
            fontSize: '14px'
        },
        dataLabels: {
            formatter: function (val, opts) {
                return opts.w.globals.seriesTotals[opts.seriesIndex];
            }
        }
    });
    categoryChart.render();
});

// Helper function for string manipulation
function ucfirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}
</script>
@endpush 