@extends('layouts.admin')

@section('title', 'Stock Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Stock Management</h4>
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        @can('create_stock_management')
                        <li>
                            <a href="{{ route('stock-management.create') }}" class="btn btn-primary">
                                <i class="feather icon-plus"></i> Add New
                            </a>
                        </li>
                        @endcan
                    </ul>
                </div>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="text-center py-5">
                                <i class="feather icon-package" style="font-size: 64px; color: #ccc;"></i>
                                <h3 class="mt-3">Stock Management</h3>
                                <p class="text-muted">Stock management functionality is coming soon.</p>

                                <div class="mt-4">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="card bg-primary text-white">
                                                <div class="card-body text-center">
                                                    <i class="feather icon-trending-up" style="font-size: 32px;"></i>
                                                    <h5 class="mt-2">Stock Tracking</h5>
                                                    <p class="mb-0">Monitor stock levels and movements</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-success text-white">
                                                <div class="card-body text-center">
                                                    <i class="feather icon-bar-chart-2" style="font-size: 32px;"></i>
                                                    <h5 class="mt-2">Analytics</h5>
                                                    <p class="mb-0">Stock analysis and reporting</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-warning text-white">
                                                <div class="card-body text-center">
                                                    <i class="feather icon-alert-triangle" style="font-size: 32px;"></i>
                                                    <h5 class="mt-2">Alerts</h5>
                                                    <p class="mb-0">Low stock and reorder alerts</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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

@push('scripts')
<script>
$(document).ready(function() {
    // Show SweetAlert for session messages
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}'
        });
    @endif
});
</script>
@endpush
