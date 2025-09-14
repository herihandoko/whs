@extends('layouts.admin')

@section('title', 'Inventory Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Inventory Dashboard</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('inventory.index') }}" class="dt-button btn btn-warning">
                            <span>
                                <i data-feather="arrow-left"></i> Kembali
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Summary Cards -->
                <div class="row mt-2">
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="text-white">{{ $totalItems }}</h4>
                                        <p class="mb-0">Total Items</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i data-feather="package" class="text-white" style="width: 48px; height: 48px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="text-white">{{ $availableItems }}</h4>
                                        <p class="mb-0">Available</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i data-feather="check-circle" class="text-white" style="width: 48px; height: 48px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="text-white">{{ $lowStockItems }}</h4>
                                        <p class="mb-0">Low Stock</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i data-feather="alert-triangle" class="text-white" style="width: 48px; height: 48px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4 class="text-white">{{ $outOfStockItems }}</h4>
                                        <p class="mb-0">Out of Stock</p>
                                    </div>
                                    <div class="align-self-center">
                                        <i data-feather="x-circle" class="text-white" style="width: 48px; height: 48px;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row mt-2">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Stock Status Distribution</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="stockStatusChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Stock by Location</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="locationChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Low Stock Alert -->
                @if($lowStockItems > 0)
                <div class="row mt-2">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title text-warning">
                                    <i data-feather="alert-triangle"></i> Low Stock Alert
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Part Number</th>
                                                <th>Part Name</th>
                                                <th>Location</th>
                                                <th>Current Stock</th>
                                                <th>Min Stock</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($lowStockAlerts as $index => $item)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $item->sparepart->nomor_part }}</td>
                                                <td>{{ $item->sparepart->nama_part }}</td>
                                                <td>{{ $item->lokasi->lokasi_nama }}</td>
                                                <td>
                                                    <span class="font-weight-bold">{{ $item->quantity }}</span>
                                                </td>
                                                <td>{{ $item->min_stock }}</td>
                                                <td>
                                                    @if($item->stock_status == 'out_of_stock')
                                                        <span class="badge badge-danger">Habis</span>
                                                    @else
                                                        <span class="badge badge-warning">Stok Menipis</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('inventory.show', $item->id) }}" 
                                                       class="btn btn-sm btn-info">
                                                        <i data-feather="eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Recent Activities -->
                <div class="row mt-2">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Recent Stock Activities</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Part</th>
                                                <th>Location</th>
                                                <th>Activity</th>
                                                <th>Quantity</th>
                                                <th>User</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentActivities as $activity)
                                            <tr>
                                                <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                                                <td>{{ $activity->subject->sparepart->nomor_part ?? 'N/A' }}</td>
                                                <td>{{ $activity->subject->lokasi->lokasi_nama ?? 'N/A' }}</td>
                                                <td>
                                                    @if(str_contains($activity->description, 'added'))
                                                        <span class="badge rounded-pill badge-light-success me-1">Added</span>
                                                    @elseif(str_contains($activity->description, 'reduced'))
                                                        <span class="badge rounded-pill badge-light-warning me-1">Reduced</span>
                                                    @else
                                                        <span class="badge rounded-pill badge-light-info me-1">Updated</span>
                                                    @endif
                                                </td>
                                                <td>{{ $activity->description }}</td>
                                                <td>{{ $activity->causer->name ?? 'System' }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No recent activities</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset("assets/offline/chart.min.js") }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Stock Status Chart
    const stockStatusCtx = document.getElementById('stockStatusChart').getContext('2d');
    new Chart(stockStatusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Available', 'Low Stock', 'Out of Stock'],
            datasets: [{
                data: [{{ $availableItems }}, {{ $lowStockItems }}, {{ $outOfStockItems }}],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Location Chart
    const locationCtx = document.getElementById('locationChart').getContext('2d');
    new Chart(locationCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($locationData->pluck('lokasi_nama')) !!},
            datasets: [{
                label: 'Total Items',
                data: {!! json_encode($locationData->pluck('total_items')) !!},
                backgroundColor: '#007bff',
                borderColor: '#0056b3',
                borderWidth: 1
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