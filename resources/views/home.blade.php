@extends('layouts.admin')

@section('header')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">Dashboard</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item active">Home</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Dashboard Analytics Start -->
<section id="dashboard-analytics">
    <!-- Welcome Card -->
    <div class="row match-height">
        <div class="col-lg-6 col-md-12 col-sm-12">
            <div class="card card-congratulations">
                <div class="card-body text-center">
                    <img src="{{ asset('app-assets/images/elements/decore-left.png') }}" class="congratulations-img-left" alt="card-img-left" />
                    <img src="{{ asset('app-assets/images/elements/decore-right.png') }}" class="congratulations-img-right" alt="card-img-right" />
                    <div class="avatar avatar-xl bg-primary shadow">
                        @if(Auth::user()->avatar)
                            <img src="{{ route('test.avatar', Auth::user()->id) . '?t=' . time() }}" class="avatar-content" alt="Profile Picture" style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%;">
                        @else
                            <div class="avatar-content">
                                <i data-feather="award" class="font-large-1"></i>
                            </div>
                        @endif
                    </div>
                    <div class="text-center">
                        <h1 class="mb-1 text-white">Welcome {{ Auth::user()->name }},</h1>
                        <p class="card-text m-auto w-75">
                            You are logged in as <strong>{{ Auth::user()->roles->first()->name ?? 'User' }}</strong>
                        </p>
                        <p class="card-text m-auto w-75">
                            <small>Warehouse Management System Dashboard</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-6 col-md-12 col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Quick Actions</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-2">
                            <a href="{{ route('order-list.create') }}" class="btn btn-primary btn-block w-100">
                                <i data-feather="plus" class="me-50"></i>
                                New Order List
                            </a>
                        </div>
                        <div class="col-6 mb-2">
                            <a href="{{ route('purchase-order.create') }}" class="btn btn-success btn-block w-100">
                                <i data-feather="shopping-cart" class="me-50"></i>
                                New Purchase Order
                            </a>
                        </div>
                        <div class="col-6 mb-2">
                            <a href="{{ route('inventory.index') }}" class="btn btn-info btn-block w-100">
                                <i data-feather="package" class="me-50"></i>
                                View Inventory
                            </a>
                        </div>
                        <div class="col-6 mb-2">
                            <a href="{{ route('reports.mutasi-pembelian') }}" class="btn btn-warning btn-block w-100">
                                <i data-feather="file-text" class="me-50"></i>
                                Mutasi Pembelian
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row match-height">
        <!-- Order List Stats -->
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start pb-0">
                    <div class="avatar bg-light-primary p-50 m-0">
                        <div class="avatar-content">
                            <i data-feather="clipboard" class="font-medium-5 text-primary"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ number_format($stats['orderList']->total ?? 0) }}</h2>
                    <p class="card-text">Total Order Lists</p>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <small class="text-muted">Draft: {{ $stats['orderList']->draft ?? 0 }}</small>
                        <small class="text-muted">Pending: {{ $stats['orderList']->outstanding_po ?? 0 }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Purchase Order Stats -->
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start pb-0">
                    <div class="avatar bg-light-success p-50 m-0">
                        <div class="avatar-content">
                            <i data-feather="shopping-cart" class="font-medium-5 text-success"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ number_format($stats['purchaseOrder']->total ?? 0) }}</h2>
                    <p class="card-text">Purchase Orders</p>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <small class="text-muted">Pending: {{ $stats['purchaseOrder']->pending_approval ?? 0 }}</small>
                        <small class="text-muted">Value: Rp {{ number_format($stats['purchaseOrder']->total_value ?? 0) }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inventory Stats -->
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start pb-0">
                    <div class="avatar bg-light-warning p-50 m-0">
                        <div class="avatar-content">
                            <i data-feather="package" class="font-medium-5 text-warning"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ number_format($stats['inventory']->total_items ?? 0) }}</h2>
                    <p class="card-text">Inventory Items</p>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <small class="text-danger">Low Stock: {{ $stats['inventory']->low_stock ?? 0 }}</small>
                        <small class="text-danger">Out of Stock: {{ $stats['inventory']->out_of_stock ?? 0 }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Work Order Stats -->
        <div class="col-lg-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-header flex-column align-items-start pb-0">
                    <div class="avatar bg-light-info p-50 m-0">
                        <div class="avatar-content">
                            <i data-feather="file-text" class="font-medium-5 text-info"></i>
                        </div>
                    </div>
                    <h2 class="fw-bolder mt-1">{{ number_format($stats['workOrder']->total ?? 0) }}</h2>
                    <p class="card-text">Work Orders</p>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <small class="text-muted">Draft: {{ $stats['workOrder']->draft ?? 0 }}</small>
                        <small class="text-muted">Approved: {{ $stats['workOrder']->approved ?? 0 }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row match-height">
        <!-- Order List Trend Chart -->
        <div class="col-lg-8 col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Order List Trend (Last 6 Months)</h4>
                    @if($chartData['orderListTrend']->count() == 0)
                        <small class="text-muted">Showing sample data for demonstration</small>
                    @endif
                </div>
                <div class="card-body">
                    <div id="orderListTrendChart" style="height: 300px; width: 100%; position: relative;"></div>
                </div>
            </div>
        </div>

        <!-- Status Distribution Chart -->
        <div class="col-lg-4 col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Order List Status</h4>
                    @if($chartData['statusDistribution']['orderList']->count() == 0)
                        <small class="text-muted">Showing sample data for demonstration</small>
                    @endif
                </div>
                <div class="card-body">
                    <div id="statusDistributionChart" style="height: 300px; width: 100%; position: relative;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data Tables -->
    <div class="row match-height">
        <!-- Recent Order Lists -->
        <div class="col-lg-6 col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Recent Order Lists</h4>
                    <a href="{{ route('order-list.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Order No</th>
                                    <th>Unit</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentData['orderLists'] as $orderList)
                                <tr>
                                    <td>
                                        <a href="{{ route('order-list.show', $orderList->id) }}" class="fw-bold">
                                            {{ $orderList->nomor_ol }}
                                        </a>
                                    </td>
                                    <td>{{ $orderList->unit_name }}</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $orderList->status_badge_class }}">
                                            {{ $orderList->status_label }}
                                        </span>
                                    </td>
                                    <td>{{ $orderList->created_at->format('d/m/Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No recent order lists</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Purchase Orders -->
        <div class="col-lg-6 col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Recent Purchase Orders</h4>
                    <a href="{{ route('purchase-order.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>PO No</th>
                                    <th>Supplier</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentData['purchaseOrders'] as $po)
                                <tr>
                                    <td>
                                        <a href="{{ route('purchase-order.show', $po->id) }}" class="fw-bold">
                                            {{ $po->nomor_po }}
                                        </a>
                                    </td>
                                    <td>{{ $po->supplier_name }}</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $po->status_badge_class }}">
                                            {{ $po->status_label }}
                                        </span>
                                    </td>
                                    <td>Rp {{ number_format($po->total_amount) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No recent purchase orders</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock Alerts -->
    <div class="row match-height">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title text-danger">
                        <i data-feather="alert-triangle" class="me-50"></i>
                        Low Stock Alerts
                    </h4>
                    <a href="{{ route('inventory.index') }}" class="btn btn-sm btn-primary">View Inventory</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Sparepart</th>
                                    <th>Location</th>
                                    <th>Current Stock</th>
                                    <th>Min Stock</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentData['lowStockItems'] as $item)
                                <tr>
                                    <td>
                                        @if($item->sparepart)
                                            <strong>{{ $item->sparepart->nama_part ?? 'Unknown Sparepart' }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $item->sparepart->nomor_part ?? 'No Code' }}</small>
                                        @else
                                            <strong class="text-muted">Sparepart Not Found</strong>
                                            <br>
                                            <small class="text-muted">ID: {{ $item->sparepart_id ?? 'N/A' }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->lokasi)
                                            {{ $item->lokasi->lokasi_nama ?? 'Unknown Location' }}
                                        @else
                                            <span class="text-muted">Location Not Found</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="fw-bold {{ $item->quantity <= 0 ? 'text-danger' : 'text-warning' }}">
                                            {{ $item->quantity }} {{ $item->unit ?? 'units' }}
                                        </span>
                                    </td>
                                    <td>{{ $item->min_stock ?? 0 }} {{ $item->unit ?? 'units' }}</td>
                                    <td>
                                        @if($item->quantity <= 0)
                                            <span class="badge rounded-pill badge-light-danger">Out of Stock</span>
                                        @else
                                            <span class="badge rounded-pill badge-light-warning">Low Stock</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('inventory.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                            <i data-feather="edit" class="me-25"></i>
                                            Update
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-success">
                                        <i data-feather="check-circle" class="me-50"></i>
                                        All items are well stocked!
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Dashboard Analytics end -->
@endsection

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/pages/dashboard-ecommerce.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/plugins/charts/chart-apex.css') }}">
@endpush

@push('js')
<script src="{{ asset('app-assets/vendors/js/charts/apexcharts.min.js') }}?v={{ time() }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check if ApexCharts is loaded
    if (typeof ApexCharts === 'undefined') {
        console.error('ApexCharts is not loaded!');
        return;
    }

    // Order List Trend Chart
    var orderListTrendData = {!! json_encode($chartData['orderListTrend']->pluck('count')) !!};
    var orderListTrendMonths = {!! json_encode($chartData['orderListTrend']->pluck('month')->map(function($month) {
        return date('M', mktime(0, 0, 0, $month, 1));
    })) !!};

    // Check if data is empty
    if (orderListTrendData.length === 0) {
        // No data available, will use sample data
    }

    // If no data, use sample data for demonstration
    if (!orderListTrendData || orderListTrendData.length === 0) {
        orderListTrendData = [0, 0, 0, 0, 0, 1]; // Sample data to show the chart (more realistic)
        orderListTrendMonths = ['Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep']; // Last 6 months
    }

    var orderListTrendOptions = {
        series: [{
            name: 'Order Lists',
            data: orderListTrendData
        }],
        chart: {
            type: 'area',
            height: 300,
            toolbar: {
                show: false
            },
            zoom: {
                enabled: false
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth',
            width: 3,
            colors: ['#7367F0']
        },
        colors: ['#7367F0'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.1,
                stops: [0, 90, 100],
                colorStops: [{
                    offset: 0,
                    color: '#7367F0',
                    opacity: 0.7
                }, {
                    offset: 100,
                    color: '#7367F0',
                    opacity: 0.1
                }]
            }
        },
        xaxis: {
            categories: orderListTrendMonths,
            labels: {
                style: {
                    fontSize: '12px',
                    fontFamily: 'inherit'
                }
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            }
        },
        yaxis: {
            labels: {
                style: {
                    fontSize: '12px',
                    fontFamily: 'inherit'
                }
            }
        },
        grid: {
            borderColor: '#f1f1f1',
            strokeDashArray: 3,
            xaxis: {
                lines: {
                    show: false
                }
            },
            yaxis: {
                lines: {
                    show: true
                }
            }
        },
        tooltip: {
            x: {
                format: 'MMM'
            },
            y: {
                formatter: function (val) {
                    return val + " orders"
                }
            }
        },
        legend: {
            show: false
        }
    };

    try {
        var trendChartElement = document.querySelector("#orderListTrendChart");
        if (trendChartElement) {
            var orderListTrendChart = new ApexCharts(trendChartElement, orderListTrendOptions);
            orderListTrendChart.render();
        }
    } catch (error) {
        console.error('Error rendering Order List Trend Chart:', error);
    }

    // Status Distribution Chart
    var statusData = {!! json_encode($chartData['statusDistribution']['orderList']) !!};
    var statusLabels = [];
    var statusCounts = [];

    // Check if status data is available
    if (statusData.length === 0) {
        // No data available, will use sample data
    }

    if (statusData && statusData.length > 0) {
        statusLabels = statusData.map(function(item) {
            return item.status;
        });
        statusCounts = statusData.map(function(item) {
            return parseInt(item.count);
        });
    } else {
        // Use sample data for demonstration
        statusLabels = ['Draft', 'Submitted', 'Approved'];
        statusCounts = [1, 1, 1]; // Sample data to show the chart (more realistic)
    }

    var statusDistributionOptions = {
        series: statusCounts,
        chart: {
            type: 'donut',
            height: 300,
            toolbar: {
                show: false
            }
        },
        labels: statusLabels,
        colors: ['#7367F0', '#28C76F', '#FF9F43', '#EA5455', '#82868B'],
        legend: {
            position: 'bottom',
            fontSize: '14px',
            fontFamily: 'inherit'
        },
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
                            showAlways: false,
                            label: 'Total',
                            fontSize: '16px',
                            fontFamily: 'inherit',
                            color: '#6c757d',
                            formatter: function (w) {
                                return w.globals.seriesTotals.reduce((a, b) => {
                                    return a + b
                                }, 0)
                            }
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: false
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
    };

    try {
        var statusChartElement = document.querySelector("#statusDistributionChart");
        if (statusChartElement) {
            var statusDistributionChart = new ApexCharts(statusChartElement, statusDistributionOptions);
            statusDistributionChart.render();
        }
    } catch (error) {
        console.error('Error rendering Status Distribution Chart:', error);
    }
});
</script>
@endpush
