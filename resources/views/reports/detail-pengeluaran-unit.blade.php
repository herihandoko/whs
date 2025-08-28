@extends('layouts.admin')

@section('title', 'Detail Laporan Pengeluaran Unit')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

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
                                            <option value="{{ $unit->kode_unit }}" 
                                                    {{ $unitId == $unit->kode_unit ? 'selected' : '' }}>
                                                {{ $unit->kode_unit }} - {{ $unit->nama_unit }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="jenis_unit_id">Jenis Unit</label>
                                    <select class="form-control" id="jenis_unit_id" name="jenis_unit_id">
                                        <option value="">Semua Jenis Unit</option>
                                        @foreach($jenisUnits as $jenisUnit)
                                            <option value="{{ $jenisUnit->id }}" 
                                                    {{ $jenisUnitId == $jenisUnit->id ? 'selected' : '' }}>
                                                {{ $jenisUnit->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="kode_unit">Kode Unit</label>
                                    <input type="text" class="form-control autocomplete" id="kode_unit" name="kode_unit" 
                                           value="{{ request('kode_unit') }}" placeholder="Cari kode unit..." data-type="kode_unit">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="nama_unit">Nama Unit</label>
                                    <input type="text" class="form-control autocomplete" id="nama_unit" name="nama_unit" 
                                           value="{{ request('nama_unit') }}" placeholder="Cari nama unit..." data-type="nama_unit">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="serial_number">Serial Number</label>
                                    <input type="text" class="form-control autocomplete" id="serial_number" name="serial_number" 
                                           value="{{ request('serial_number') }}" placeholder="Cari serial number..." data-type="serial_number">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="nomor_po">Filter Nomor PO</label>
                                    <input type="text" class="form-control" id="nomor_po" name="nomor_po" 
                                           value="{{ $nomorPo }}" placeholder="Masukkan nomor PO...">
                                    @if($nomorPo)
                                        <small class="text-info">Menampilkan data untuk PO: <strong>{{ $nomorPo }}</strong></small>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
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
                                        <th style="width: 8%; font-size: 9px;">Tanggal</th>
                                        <th style="width: 8%; font-size: 9px;">Kode Unit</th>
                                        <th style="width: 12%; font-size: 9px;">Nama Unit</th>
                                        <th style="width: 10%; font-size: 9px;">Serial Number</th>
                                        <th style="width: 10%; font-size: 9px;">Part Number</th>
                                        <th style="width: 15%; font-size: 9px;">Nama Part</th>
                                        <th style="width: 6%; font-size: 9px;" class="text-center">Qty</th>
                                        @if(!Auth::user()->hasRole('site'))
                                        <th style="width: 10%; font-size: 9px;" class="text-center">Harga</th>
                                        <th style="width: 10%; font-size: 9px;" class="text-center">Total Value</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($expenditureDetails as $index => $detail)
                                    <tr>
                                        <td class="text-center">{{ ($expenditureDetails->currentPage() - 1) * $expenditureDetails->perPage() + $index + 1 }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($detail->tanggal_ol)->format('d/m/Y') }}</td>
                                        <td><strong>{{ $detail->kode_unit }}</strong></td>
                                        <td>{{ $detail->nama_unit }}</td>
                                        <td>{{ $detail->serial_number }}</td>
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
                            <span>Total Value (Harga × Qty)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('#lokasi_id').select2({
        placeholder: 'Pilih lokasi...',
        allowClear: true
    });
    
    $('#unit_id').select2({
        placeholder: 'Pilih unit...',
        allowClear: true
    });
    
    $('#jenis_unit_id').select2({
        placeholder: 'Pilih jenis unit...',
        allowClear: true
    });

    // Initialize Select2 with AJAX autocomplete for unit filters
    $('#kode_unit').select2({
        placeholder: 'Cari kode unit...',
        allowClear: true,
        data: [
            @foreach($initialKodeUnits as $kodeUnit)
                {id: '{{ $kodeUnit }}', text: '{{ $kodeUnit }}'},
            @endforeach
        ],
        ajax: {
            url: '{{ route("reports.autocomplete") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    type: 'kode_unit',
                    query: params.term || '',
                    start_date: $('#start_date').val(),
                    end_date: $('#end_date').val()
                };
            },
            processResults: function(data) {
                return {
                    results: data.map(function(item) {
                        return {
                            id: item,
                            text: item
                        };
                    })
                };
            },
            cache: true
        },
        minimumInputLength: 0
    });
    
    $('#nama_unit').select2({
        placeholder: 'Cari nama unit...',
        allowClear: true,
        data: [
            @foreach($initialNamaUnits as $namaUnit)
                {id: '{{ $namaUnit }}', text: '{{ $namaUnit }}'},
            @endforeach
        ],
        ajax: {
            url: '{{ route("reports.autocomplete") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    type: 'nama_unit',
                    query: params.term || '',
                    start_date: $('#start_date').val(),
                    end_date: $('#end_date').val()
                };
            },
            processResults: function(data) {
                return {
                    results: data.map(function(item) {
                        return {
                            id: item,
                            text: item
                        };
                    })
                };
            },
            cache: true
        },
        minimumInputLength: 0
    });
    
    $('#serial_number').select2({
        placeholder: 'Cari serial number...',
        allowClear: true,
        data: [
            @foreach($initialSerialNumbers as $serialNumber)
                {id: '{{ $serialNumber }}', text: '{{ $serialNumber }}'},
            @endforeach
        ],
        ajax: {
            url: '{{ route("reports.autocomplete") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    type: 'serial_number',
                    query: params.term || '',
                    start_date: $('#start_date').val(),
                    end_date: $('#end_date').val()
                };
            },
            processResults: function(data) {
                return {
                    results: data.map(function(item) {
                        return {
                            id: item,
                            text: item
                        };
                    })
                };
            },
            cache: true
        },
        minimumInputLength: 0
    });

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
    $('#lokasi_id, #unit_id, #jenis_unit_id').on('change', function() {
        $(this).closest('form').submit();
    });

    // Show loading when form is submitted (disabled for now)
    /*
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
    */
});
</script>

<style>
.select2-container--default .select2-selection--single .select2-selection__arrow {
    display: none;
}
.select2-container--bootstrap-5 .select2-selection {
    min-height: 38px;
    border: 1px solid #dce7f1;
}
.select2-container--bootstrap-5 .select2-selection--single {
    padding: 0.375rem 0.75rem;
}
.select2-container--bootstrap-5 .select2-selection__rendered {
    padding-left: 0;
    line-height: 1.5;
}
.select2-container--bootstrap-5 .select2-selection__arrow {
    height: 36px;
    display: none;
}
.select2-container--bootstrap-5 .select2-dropdown {
    border: 1px solid #dce7f1;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.select2-container--bootstrap-5 .select2-results__option {
    padding: 8px 12px;
}
.select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
    background-color: #007bff;
    color: white;
}
.select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
    border: 1px solid #dce7f1;
    padding: 8px;
}
</style>
@endpush
