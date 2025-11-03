@extends('layouts.admin')

@section('title', 'Stock Management')

@push('css')
<link href="{{ asset("assets/offline/select2.min.css") }}" rel="stylesheet" />
<link href="{{ asset("assets/offline/select2-bootstrap-5-theme.min.css") }}" rel="stylesheet" />
<link href="{{ asset("assets/offline/sweetalert2.min.css") }}" rel="stylesheet">
<style>
    .interchange-info {
        max-width: 150px;
    }

    .interchange-info .badge {
        font-size: 0.7rem;
        cursor: help;
        margin-bottom: 0.25rem;
    }

    .interchange-info .badge:hover {
        opacity: 0.8;
    }

    .table th, .table td {
        vertical-align: middle;
    }

    /* Responsive table */
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.875rem;
        }

        .interchange-info .badge {
            font-size: 0.65rem;
            margin-bottom: 0.2rem;
        }

        .interchange-info {
            max-width: 120px;
        }
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        @include('inventory.filter')
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Stock Management</h4>
                </div>
                @can('create_inventory')
                @php
                    // Check if user has HO location
                    $hoLocation = \App\Models\MasterDataLokasi::where('lokasi_initial', 'HO')->first();
                    $isHOLocation = $hoLocation && auth()->user()->id_lokasi == $hoLocation->id;
                @endphp
                @if($isHOLocation)
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('inventory.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Tambah Stock
                            </span>
                        </a>
                        <a href="{{ route('inventory.dashboard') }}" class="dt-button btn btn-info ms-1">
                            <span>
                                <i data-feather="bar-chart-2"></i> Dashboard
                            </span>
                        </a>
                        <a href="{{ route('inventory.export') }}" class="dt-button btn btn-success ms-1">
                            <span>
                                <i data-feather="download"></i> Export
                            </span>
                        </a>
                    </div>
                </div>
                @else
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('inventory.dashboard') }}" class="dt-button btn btn-info">
                            <span>
                                <i data-feather="bar-chart-2"></i> Dashboard
                            </span>
                        </a>
                        <a href="{{ route('inventory.export') }}" class="dt-button btn btn-success ms-1">
                            <span>
                                <i data-feather="download"></i> Export
                            </span>
                        </a>
                    </div>
                </div>
                @endif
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
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Part</th>
                                <th>Nama Part</th>
                                <th>Interchange/Substitute</th>
                                <th>Jenis Barang</th>
                                <th>Lokasi</th>
                                <th>Quantity</th>
                                <th>Min Stock</th>
                                <th>Max Stock</th>
                                <th>Unit</th>
                                @if(Auth::user()->hasRole('ho') || Auth::user()->hasRole('super-admin'))
                                <th>Unit Price</th>
                                <th>Total Price</th>
                                @endif
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inventories as $inventory)
                            <tr>
                                <td>{{ $loop->iteration + $inventories->firstItem() - 1 }}</td>
                                <td>{{ $inventory->sparepart->nomor_part }}</td>
                                <td>{{ $inventory->sparepart->nama_part }}</td>
                                <td>
                                    @if($inventory->sparepart->interchanges && $inventory->sparepart->interchanges->count() > 0)
                                        <div class="interchange-info">
                                            @foreach($inventory->sparepart->interchanges as $interchange)
                                                <span class="badge bg-info text-dark me-1 mb-1" title="{{ $interchange->nama_part }}">
                                                    {{ $interchange->nomor_part }}
                                                </span>
                                            @endforeach
                                            <small class="text-muted d-block mt-1">
                                                {{ $inventory->sparepart->interchanges->count() }} interchange available
                                            </small>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $inventory->sparepart->jenisBarang->nama_jenis ?? '-' }}</td>
                                <td>{{ $inventory->lokasi->lokasi_nama }}</td>
                                <td>
                                    <span class="font-weight-bold">{{ $inventory->quantity }}</span>
                                </td>
                                <td>{{ $inventory->min_stock }}</td>
                                <td>{{ $inventory->max_stock ?? '-' }}</td>
                                <td>{{ $inventory->unit }}</td>
                                @if(Auth::user()->hasRole('ho') || Auth::user()->hasRole('super-admin'))
                                <td class="text-right">
                                    @if(isset($inventory->last_unit_price) && $inventory->last_unit_price > 0)
                                        <span class="font-weight-bold text-success">Rp {{ number_format($inventory->last_unit_price, 0) }}</span>
                                    @else
                                        <span class="text-muted">Rp {{ number_format($inventory->unit_price, 0) }}</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @if(isset($inventory->last_unit_price) && $inventory->last_unit_price > 0)
                                        <span class="font-weight-bold text-success">Rp {{ number_format($inventory->last_unit_price * $inventory->quantity, 0) }}</span>
                                    @else
                                        <span class="text-muted">Rp {{ number_format($inventory->unit_price * $inventory->quantity, 0) }}</span>
                                    @endif
                                </td>
                                @endif
                                <td>
                                    @if($inventory->stock_status == 'out_of_stock')
                                        <span class="badge rounded-pill badge-habis me-1">Habis</span>
                                    @elseif($inventory->stock_status == 'low_stock')
                                        <span class="badge rounded-pill badge-light-warning me-1">Stok Menipis</span>
                                    @else
                                        <span class="badge rounded-pill badge-light-success me-1">Tersedia</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('edit_inventory')
                                            <a class="dropdown-item" href="{{ route('inventory.show', $inventory->id) }}">
                                                <i data-feather="eye" class="me-50"></i>
                                                <span>Detail</span>
                                            </a>
                                            <a class="dropdown-item" href="{{ route('inventory.edit', $inventory->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @can('delete_inventory')
                                            <form action="{{ route('inventory.destroy', $inventory->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
                                <td colspan="{{ Auth::user()->hasRole('ho') || Auth::user()->hasRole('super-admin') ? '13' : '12' }}" class="text-center">Data tidak ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $inventories->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset("assets/offline/sweetalert2.min.js") }}"></script>
<script>
$(document).ready(function() {
    // Initialize tooltips for interchange badges
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Add click event to interchange badges to show details
    $('.interchange-info .badge').on('click', function() {
        const partNumber = $(this).text();
        const partName = $(this).attr('title');

        // Show modal or alert with interchange details
        Swal.fire({
            title: 'Interchange Detail',
            html: `
                <div class="text-start">
                    <p><strong>Part Number:</strong> ${partNumber}</p>
                    <p><strong>Part Name:</strong> ${partName}</p>
                    <p><strong>Status:</strong> <span class="badge bg-success">Available as Substitute</span></p>
                </div>
            `,
            icon: 'info',
            confirmButtonText: 'OK',
            confirmButtonColor: '#3085d6'
        });
    });

    // Add hover effect for interchange badges
    $('.interchange-info .badge').hover(
        function() {
            $(this).css('transform', 'scale(1.05)');
        },
        function() {
            $(this).css('transform', 'scale(1)');
        }
    );
});
</script>
@endpush
