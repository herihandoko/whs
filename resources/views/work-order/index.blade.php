@extends('layouts.admin')

@section('title', 'Work Order')

@section('content')
<div class="row">
    <div class="col-12">
        @include('work-order.filter')
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Work Order</h4>
                </div>
                @can('create_work_order')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('work-order.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Buat Work Order
                            </span>
                        </a>
                    </div>
                </div>
                @endcan
            </div>
            <div class="card-body">
                <br/>
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        <div class="alert-body">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        <div class="alert-body">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor WO</th>
                                <th>Tanggal Periode</th>
                                <th>Keperluan</th>
                                <th>Requested By</th>
                                <th>Status</th>
                                <th>Total Items</th>
                                <th>Created At</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($workOrders as $workOrder)
                            <tr>
                                <td>{{ $loop->iteration + $workOrders->firstItem() - 1 }}</td>
                                <td>{{ $workOrder->nomor_permohonan }}</td>
                                <td>{{ $workOrder->tanggal_periode ? \Carbon\Carbon::parse($workOrder->tanggal_periode)->format('d/m/Y') : '-' }}</td>
                                <td>{{ Str::limit($workOrder->keperluan, 50) }}</td>
                                <td>{{ $workOrder->requested_by }}</td>
                                <td>
                                    @if($workOrder->status == 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($workOrder->status == 'acknowledged')
                                        <span class="badge bg-info">Acknowledged</span>
                                    @elseif($workOrder->status == 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($workOrder->status == 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($workOrder->status) }}</span>
                                    @endif
                                </td>
                                <td>{{ $workOrder->details_count ?? 0 }}</td>
                                <td>{{ $workOrder->created_at ? \Carbon\Carbon::parse($workOrder->created_at)->format('d/m/Y H:i') : '-' }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('view_work_order')
                                            <a class="dropdown-item" href="{{ route('work-order.show', $workOrder->id) }}">
                                                <i data-feather="eye" class="me-50"></i>
                                                <span>View</span>
                                            </a>
                                            @endcan
                                            @can('edit_work_order')
                                            <a class="dropdown-item" href="{{ route('work-order.edit', $workOrder->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @if($workOrder->status == 'pending')
                                                @can('acknowledge_work_order')
                                                <form action="{{ route('work-order.acknowledge', $workOrder->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin acknowledge Work Order ini?')">
                                                        <i data-feather="check-circle" class="me-50"></i>
                                                        <span>Acknowledge</span>
                                                    </button>
                                                </form>
                                                @endcan
                                                @can('approve_work_order')
                                                <form action="{{ route('work-order.approve', $workOrder->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin approve Work Order ini?')">
                                                        <i data-feather="check-square" class="me-50"></i>
                                                        <span>Approve</span>
                                                    </button>
                                                </form>
                                                @endcan
                                            @endif
                                            @can('delete_work_order')
                                            <form action="{{ route('work-order.destroy', $workOrder->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin menghapus Work Order ini?')">
                                                    <i data-feather="trash" class="me-50"></i>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">Data tidak ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $workOrders->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 