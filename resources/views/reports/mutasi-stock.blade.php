@extends('layouts.admin')

@section('title', 'Laporan Mutasi Stock')

@section('header')
<div class="content-header-left col-md-6 col-12 mb-2">
    <h3 class="content-header-title">Laporan Mutasi Stock</h3>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Filter Laporan</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form method="GET" action="{{ route('reports.mutasi-stock') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="start_date">Tanggal Awal</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" 
                                           value="{{ $startDate }}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="end_date">Tanggal Akhir</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" 
                                           value="{{ $endDate }}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="lokasi_id">Lokasi</label>
                                    <select class="form-control" id="lokasi_id" name="lokasi_id">
                                        <option value="">Semua Lokasi</option>
                                        @foreach($lokasi as $lokasiItem)
                                            <option value="{{ $lokasiItem->id }}" 
                                                    {{ $lokasiId == $lokasiItem->id ? 'selected' : '' }}>
                                                {{ $lokasiItem->lokasi_nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="sparepart_id">Sparepart</label>
                                    <select class="form-control" id="sparepart_id" name="sparepart_id">
                                        <option value="">Semua Sparepart</option>
                                        @foreach($spareparts as $sparepart)
                                            <option value="{{ $sparepart->id }}" 
                                                    {{ $sparepartId == $sparepart->id ? 'selected' : '' }}>
                                                {{ $sparepart->nomor_part }} - {{ $sparepart->nama_part }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="search">Cari (Part Number/Nama Part)</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="{{ $search }}" placeholder="Masukkan part number atau nama part...">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                                            <i class="fa fa-search"></i> Filter
                                        </button>
                                        <a href="{{ route('reports.mutasi-stock') }}" class="btn btn-warning waves-effect waves-float waves-light">
                                            <i class="fa fa-refresh"></i> Reset
                                        </a>
                                        <a href="{{ route('reports.mutasi-stock.print', request()->query()) }}" 
                                        class="btn btn-info waves-effect waves-float waves-light" target="_blank">
                                            <i class="fa fa-print"></i> Print
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Data Mutasi Stock</h4>
                <div class="heading-elements">
                    <span class="badge badge-primary">Total: {{ $inventoryItems->count() }} items</span>
                </div>
            </div>
            <div class="card-content">
                <div class="card-body">
                    @if($inventoryItems->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Part Number</th>
                                        <th>Nama Part</th>
                                        <th>Lokasi</th>
                                        <th>Unit</th>
                                        <th class="text-right">Stock Awal</th>
                                        <th class="text-right">Stock Masuk</th>
                                        <th class="text-right">Stock Keluar</th>
                                        <th class="text-right">Adjustment</th>
                                        <th class="text-right">Stock Akhir</th>
                                        <th class="text-right">Stock Aktual</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($inventoryItems as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $item->nomor_part }}</td>
                                        <td>{{ $item->nama_part }}</td>
                                        <td>{{ $item->lokasi_nama }}</td>
                                        <td>{{ $item->unit }}</td>
                                        <td class="text-right">{{ number_format($item->stock_awal, 0) }}</td>
                                        <td class="text-right text-success">{{ number_format($item->stock_masuk, 0) }}</td>
                                        <td class="text-right text-danger">{{ number_format($item->stock_keluar, 0) }}</td>
                                        <td class="text-right {{ $item->adjustment >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ $item->adjustment >= 0 ? '+' : '' }}{{ number_format($item->adjustment, 0) }}
                                        </td>
                                        <td class="text-right font-weight-bold">{{ number_format($item->stock_akhir_calculated, 0) }}</td>
                                        <td class="text-right {{ $item->stock_akhir_calculated == $item->stock_akhir ? 'text-success' : 'text-warning' }}">
                                            {{ number_format($item->stock_akhir, 0) }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="font-weight-bold">
                                        <td colspan="5" class="text-center">TOTAL</td>
                                        <td class="text-right">{{ number_format($inventoryItems->sum('stock_awal'), 0) }}</td>
                                        <td class="text-right text-success">{{ number_format($inventoryItems->sum('stock_masuk'), 0) }}</td>
                                        <td class="text-right text-danger">{{ number_format($inventoryItems->sum('stock_keluar'), 0) }}</td>
                                        <td class="text-right">{{ number_format($inventoryItems->sum('adjustment'), 0) }}</td>
                                        <td class="text-right">{{ number_format($inventoryItems->sum('stock_akhir_calculated'), 0) }}</td>
                                        <td class="text-right">{{ number_format($inventoryItems->sum('stock_akhir'), 0) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="feather icon-package" style="font-size: 48px; color: #ccc;"></i>
                            <h5 class="mt-2">Tidak ada data</h5>
                            <p class="text-muted">Tidak ada data mutasi stock untuk periode yang dipilih.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row">
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card">
            <div class="card-content">
                <div class="card-body">
                    <div class="media d-flex">
                        <div class="align-self-center">
                            <i class="feather icon-package primary font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($inventoryItems->count(), 0) }}</h3>
                            <span>Total Items</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card">
            <div class="card-content">
                <div class="card-body">
                    <div class="media d-flex">
                        <div class="align-self-center">
                            <i class="feather icon-arrow-up-circle success font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($inventoryItems->sum('stock_masuk'), 0) }}</h3>
                            <span>Total Masuk</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card">
            <div class="card-content">
                <div class="card-body">
                    <div class="media d-flex">
                        <div class="align-self-center">
                            <i class="feather icon-arrow-down-circle danger font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($inventoryItems->sum('stock_keluar'), 0) }}</h3>
                            <span>Total Keluar</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card">
            <div class="card-content">
                <div class="card-body">
                    <div class="media d-flex">
                        <div class="align-self-center">
                            <i class="feather icon-edit warning font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($inventoryItems->sum('adjustment'), 0) }}</h3>
                            <span>Total Adjustment</span>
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
    // Initialize date pickers
    $('#start_date, #end_date').on('change', function() {
        // Ensure end date is not before start date
        if ($('#start_date').val() && $('#end_date').val()) {
            if ($('#end_date').val() < $('#start_date').val()) {
                Swal.fire('Error', 'Tanggal akhir tidak boleh sebelum tanggal awal', 'error');
                $('#end_date').val($('#start_date').val());
            }
        }
    });

    // Auto-submit form when filters change
    $('#lokasi_id, #sparepart_id').on('change', function() {
        $(this).closest('form').submit();
    });

    // Show loading when form is submitted
    $('form').on('submit', function() {
        Swal.fire({
            title: 'Loading...',
            text: 'Memproses data laporan',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    });
});
</script>
@endpush
