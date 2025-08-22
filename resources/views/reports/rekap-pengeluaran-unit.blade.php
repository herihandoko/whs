@extends('layouts.admin')

@section('title', 'Rekap Laporan Pengeluaran Unit')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Filter Laporan</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form method="GET" action="{{ route('reports.rekap-pengeluaran-unit') }}">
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
                                    <label for="unit_id">Unit</label>
                                    <select class="form-control" id="unit_id" name="unit_id">
                                        <option value="">Semua Unit</option>
                                        @foreach($units as $unit)
                                            <option value="{{ $unit->id }}" 
                                                    {{ $unitId == $unit->id ? 'selected' : '' }}>
                                                {{ $unit->kode_unit }} - {{ $unit->nama_unit }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="search">Cari (Kode Unit/Nama Unit/Serial Number)</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="{{ $search }}" placeholder="Masukkan kode unit, nama unit, atau serial number...">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                                            <i class="fa fa-search"></i> Filter
                                        </button>
                                        <a href="{{ route('reports.rekap-pengeluaran-unit') }}" class="btn btn-warning waves-effect waves-float waves-light">
                                            <i class="fa fa-refresh"></i> Reset
                                        </a>
                                        <a href="{{ route('reports.rekap-pengeluaran-unit.print', request()->query()) }}" 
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
                <h4 class="card-title">Data Rekap Pengeluaran Unit</h4>
                <div class="heading-elements">
                    <span class="badge badge-primary">Total: {{ $unitExpenditures->count() }} unit</span>
                </div>
            </div>
            <div class="card-content">
                <div class="card-body">
                    @if($unitExpenditures->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered" style="font-size: 11px; white-space: nowrap;">
                                <thead>
                                    <tr style="background-color: #f8f9fa;">
                                        <th style="width: 3%; font-size: 10px;">No</th>
                                        <th style="width: 8%; font-size: 10px;">Kode Unit</th>
                                        <th style="width: 15%; font-size: 10px;">Nama Unit</th>
                                        <th style="width: 10%; font-size: 10px;">Serial Number</th>
                                        <th style="width: 12%; font-size: 10px;">Lokasi</th>
                                        <th style="width: 8%; font-size: 10px;" class="text-center">Jumlah OL</th>
                                                                                        <th style="width: 8%; font-size: 10px;" class="text-center">Jumlah PO</th>
                                                <th style="width: 10%; font-size: 10px;" class="text-center">Total Qty</th>
                                                @if(!Auth::user()->hasRole('site'))
                                                <th style="width: 12%; font-size: 10px;" class="text-center">Total Value</th>
                                                @endif
                                        <th style="width: 14%; font-size: 10px;">Nomor PO</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($unitExpenditures as $index => $unit)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td><strong>{{ $unit->kode_unit }}</strong></td>
                                        <td>{{ $unit->nama_unit }}</td>
                                        <td>{{ $unit->serial_number }}</td>
                                        <td>{{ $unit->lokasi_nama }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-info" style="color: #000;">{{ number_format($unit->jumlah_transaksi, 0) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-success" style="color: #000;">{{ number_format($unit->jumlah_po ?? 0, 0) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <strong style="color: #000;">{{ number_format($unit->total_quantity, 0) }}</strong>
                                        </td>
                                        @if(!Auth::user()->hasRole('site'))
                                        <td class="text-right">
                                            <strong style="color: #000;">Rp {{ number_format($unit->total_value, 0) }}</strong>
                                        </td>
                                        @endif
                                        <td style="font-size: 9px;" title="{{ $unit->nomor_pos ?? '-' }}">
                                            @if($unit->nomor_pos && $unit->nomor_pos != '-')
                                                @php
                                                    $poArray = explode(', ', $unit->nomor_pos);
                                                @endphp
                                                @foreach($poArray as $index => $po)
                                                    <a href="{{ route('reports.detail-pengeluaran-unit', array_merge(request()->query(), ['nomor_po' => trim($po)])) }}" 
                                                       class="text-primary" style="text-decoration: underline;">{{ trim($po) }}</a>@if($index < count($poArray) - 1), @endif
                                                @endforeach
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr style="background-color: #e9ecef; font-weight: bold;">
                                        <td colspan="5" class="text-center">TOTAL</td>
                                        <td class="text-center">{{ number_format($unitExpenditures->sum('jumlah_transaksi'), 0) }}</td>
                                        <td class="text-center">{{ number_format($unitExpenditures->sum('jumlah_po'), 0) }}</td>
                                        <td class="text-center">{{ number_format($unitExpenditures->sum('total_quantity'), 0) }}</td>
                                        @if(!Auth::user()->hasRole('site'))
                                        <td class="text-right">Rp {{ number_format($unitExpenditures->sum('total_value'), 0) }}</td>
                                        @endif
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="feather icon-truck" style="font-size: 48px; color: #ccc;"></i>
                            <h5 class="mt-2">Tidak ada data</h5>
                            <p class="text-muted">Tidak ada data pengeluaran unit untuk periode yang dipilih.</p>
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
                            <i class="feather icon-truck primary font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($unitExpenditures->count(), 0) }}</h3>
                            <span>Total Unit</span>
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
                            <i class="feather icon-file-text success font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($unitExpenditures->sum('jumlah_transaksi'), 0) }}</h3>
                            <span>Total Transaksi</span>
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
                            <i class="feather icon-package warning font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($unitExpenditures->sum('total_quantity'), 0) }}</h3>
                            <span>Total Quantity</span>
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
                            <i class="feather icon-dollar-sign danger font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>Rp {{ number_format($unitExpenditures->sum('total_value'), 0) }}</h3>
                            <span>Total Value</span>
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
    $('#lokasi_id, #unit_id').on('change', function() {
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
