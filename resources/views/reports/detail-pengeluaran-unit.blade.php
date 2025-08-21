@extends('layouts.admin')

@section('title', 'Detail Laporan Pengeluaran Unit')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Filter Laporan</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form method="GET" action="{{ route('reports.detail-pengeluaran-unit') }}">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="start_date">Tanggal Awal</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" 
                                           value="{{ $startDate }}" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="end_date">Tanggal Akhir</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" 
                                           value="{{ $endDate }}" required>
                                </div>
                            </div>
                            <div class="col-md-2">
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
                            <div class="col-md-2">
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
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="">Semua Status</option>
                                        @foreach($statusOptions as $key => $label)
                                            <option value="{{ $key }}" {{ $status == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="search">Cari</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="{{ $search }}" placeholder="Nomor OL, Unit, Part...">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="nomor_po">Filter Nomor PO</label>
                                    <input type="text" class="form-control" id="nomor_po" name="nomor_po" 
                                           value="{{ $nomorPo }}" placeholder="Masukkan nomor PO...">
                                    @if($nomorPo)
                                        <small class="text-info">Menampilkan data untuk PO: <strong>{{ $nomorPo }}</strong></small>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-8">
                                <!-- Space for future filters if needed -->
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                                        <i class="fa fa-search"></i> Filter
                                    </button>
                                    <a href="{{ route('reports.detail-pengeluaran-unit') }}" class="btn btn-warning waves-effect waves-float waves-light">
                                        <i class="fa fa-refresh"></i> Reset
                                    </a>
                                    <a href="{{ route('reports.detail-pengeluaran-unit.print', request()->query()) }}" 
                                    class="btn btn-info waves-effect waves-float waves-light" target="_blank">
                                        <i class="fa fa-print"></i> Print
                                    </a>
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
                <h4 class="card-title">Data Detail Pengeluaran Unit</h4>
                <div class="heading-elements">
                    <span class="badge badge-primary">Total: {{ $expenditureDetails->total() }} records</span>
                </div>
            </div>
            <div class="card-content">
                <div class="card-body">
                    @if($expenditureDetails->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered" style="font-size: 10px; white-space: nowrap;">
                                <thead>
                                    <tr style="background-color: #f8f9fa;">
                                        <th style="width: 3%; font-size: 9px;">No</th>
                                        <th style="width: 6%; font-size: 9px;">Tanggal</th>
                                        <th style="width: 8%; font-size: 9px;">Nomor OL</th>
                                        <th style="width: 6%; font-size: 9px;">Status</th>
                                        <th style="width: 6%; font-size: 9px;">Kode Unit</th>
                                        <th style="width: 12%; font-size: 9px;">Nama Unit</th>
                                        <th style="width: 8%; font-size: 9px;">Serial Number</th>
                                        <th style="width: 8%; font-size: 9px;">Lokasi</th>
                                        <th style="width: 8%; font-size: 9px;">Part Number</th>
                                        <th style="width: 12%; font-size: 9px;">Nama Part</th>
                                        <th style="width: 5%; font-size: 9px;" class="text-center">Qty</th>
                                        @if(!Auth::user()->hasRole('site'))
                                        <th style="width: 8%; font-size: 9px;" class="text-center">Harga</th>
                                        <th style="width: 8%; font-size: 9px;" class="text-center">Total Value</th>
                                        @endif
                                        <th style="width: 4%; font-size: 9px;">Unit</th>
                                        <th style="width: 6%; font-size: 9px;">Created By</th>
                                        <th style="width: 8%; font-size: 9px;">Nomor PO</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($expenditureDetails as $index => $detail)
                                    <tr>
                                        <td class="text-center">{{ ($expenditureDetails->currentPage() - 1) * $expenditureDetails->perPage() + $index + 1 }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($detail->tanggal_ol)->format('d/m/Y') }}</td>
                                        <td>
                                            <a href="{{ route('order-list.show', $detail->id) }}" target="_blank" class="text-primary">
                                                <strong>{{ $detail->nomor_ol }}</strong>
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            @php
                                                $statusClasses = [
                                                    'draft' => 'badge-light-secondary',
                                                    'submitted' => 'badge-light-info',
                                                    'processed_to_po' => 'badge-light-success',
                                                    'processed_to_do' => 'badge-light-success',
                                                    'outstanding_po' => 'badge-light-warning',
                                                    'closed' => 'badge-light-primary',
                                                    'cancelled' => 'badge-light-danger'
                                                ];
                                                $statusClass = $statusClasses[$detail->status] ?? 'badge-light-secondary';
                                            @endphp
                                            <span class="badge {{ $statusClass }}" style="font-size: 8px;">{{ ucfirst(str_replace('_', ' ', $detail->status)) }}</span>
                                        </td>
                                        <td><strong>{{ $detail->kode_unit }}</strong></td>
                                        <td>{{ $detail->nama_unit }}</td>
                                        <td>{{ $detail->serial_number }}</td>
                                        <td>{{ $detail->lokasi_nama }}</td>
                                        <td><strong>{{ $detail->nomor_part }}</strong></td>
                                        <td>{{ $detail->nama_part }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-info" style="font-size: 8px; color: #000;">{{ number_format($detail->quantity, 0) }}</span>
                                        </td>
                                        @if(!Auth::user()->hasRole('site'))
                                        <td class="text-right">Rp {{ number_format($detail->harga, 0) }}</td>
                                        <td class="text-right">
                                            <strong>Rp {{ number_format($detail->total_value, 0) }}</strong>
                                        </td>
                                        @endif
                                        <td class="text-center">{{ $detail->unit }}</td>
                                        <td>{{ $detail->created_by_name }}</td>
                                        <td style="font-size: 8px;" title="{{ $detail->nomor_pos ?? '-' }}">
                                            {{ $detail->nomor_pos ?? '-' }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-2">
                            {{ $expenditureDetails->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="feather icon-file-text" style="font-size: 48px; color: #ccc;"></i>
                            <h5 class="mt-2">Tidak ada data</h5>
                            <p class="text-muted">Tidak ada data detail pengeluaran unit untuk periode yang dipilih.</p>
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
                            <i class="feather icon-file-text primary font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($expenditureDetails->total(), 0) }}</h3>
                            <span>Total Records</span>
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
                            <i class="feather icon-truck success font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($expenditureDetails->unique('kode_unit')->count(), 0) }}</h3>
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
                            <i class="feather icon-package warning font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($expenditureDetails->sum('quantity'), 0) }}</h3>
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
                            <h3>Rp {{ number_format($expenditureDetails->sum('total_value'), 0) }}</h3>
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
    $('#lokasi_id, #unit_id, #status').on('change', function() {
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
