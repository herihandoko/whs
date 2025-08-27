@extends('layouts.admin')

@section('title', 'Laporan Mutasi Pembelian')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush



@section('header')
<div class="content-header-left col-md-6 col-12 mb-2">
    <h3 class="content-header-title">Laporan Mutasi Pembelian</h3>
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
                    <form method="GET" action="{{ route('reports.mutasi-pembelian') }}">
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
                                        @foreach($lokasi as $loc)
                                            <option value="{{ $loc->id }}" {{ $lokasiId == $loc->id ? 'selected' : '' }}>
                                                {{ $loc->lokasi_nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="supplier_id">Supplier</label>
                                    <select class="form-control" id="supplier_id" name="supplier_id">
                                        <option value="">Semua Supplier</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" {{ $supplierId == $supplier->id ? 'selected' : '' }}>
                                                {{ $supplier->nama_supplier }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="part_number">Part Number</label>
                                    <input type="text" class="form-control autocomplete" id="part_number" name="part_number" 
                                           value="{{ request('part_number') }}" placeholder="Cari part number..." data-type="part_number">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="nama_part">Nama Part</label>
                                    <input type="text" class="form-control autocomplete" id="nama_part" name="nama_part" 
                                           value="{{ request('nama_part') }}" placeholder="Cari nama part..." data-type="nama_part">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="nomor_po">Nomor PO</label>
                                    <input type="text" class="form-control autocomplete" id="nomor_po" name="nomor_po" 
                                           value="{{ request('nomor_po') }}" placeholder="Cari nomor PO..." data-type="nomor_po">
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                                            <i class="fa fa-search"></i> Filter
                                        </button>
                                        <a href="{{ route('reports.mutasi-pembelian') }}" class="btn btn-warning waves-effect waves-float waves-light">
                                            <i class="fa fa-refresh"></i> Reset
                                        </a>
                                        <a href="{{ route('reports.mutasi-pembelian.print', request()->query()) }}" 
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
                <h4 class="card-title">Data Mutasi Pembelian</h4>
                <div class="heading-elements">
                    <span class="badge badge-primary">Total: {{ $purchaseItems->count() }} items</span>
                </div>
            </div>
            <div class="card-content">
                <div class="card-body">
                    @if($purchaseItems->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Part Number</th>
                                        <th>Nama Part</th>
                                        <th>Merk</th>
                                        <th>PO</th>
                                        <th>Supplier</th>
                                        <th class="text-right">Qty</th>
                                        @if(!Auth::user()->hasRole('site'))
                                        <th class="text-right">Harga Satuan</th>
                                        <th class="text-right">Total Harga</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchaseItems as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal_po)->format('d/m/Y') }}</td>
                                        <td>{{ $item->nomor_part }}</td>
                                        <td>{{ $item->nama_part }}</td>
                                        <td>{{ $item->nama_merek }}</td>
                                        <td>{{ $item->nomor_po }}</td>
                                        <td>{{ $item->supplier_name }}</td>
                                        <td class="text-right">{{ number_format($item->qty, 0) }}</td>
                                        @if(!Auth::user()->hasRole('site'))
                                        <td class="text-right">{{ number_format($item->harga_satuan, 0) }}</td>
                                        <td class="text-right font-weight-bold">{{ number_format($item->total_harga, 0) }}</td>
                                        @endif
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr style="background: #f8f9fa; font-weight: bold;">
                                        <td colspan="7" class="text-right">TOTAL:</td>
                                        <td class="text-right">{{ number_format($purchaseItems->sum('qty'), 0) }}</td>
                                        @if(!Auth::user()->hasRole('site'))
                                        <td class="text-right">-</td>
                                        <td class="text-right">{{ number_format($purchaseItems->sum('total_harga'), 0) }}</td>
                                        @endif
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i>
                            Tidak ada data pembelian untuk periode yang dipilih.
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
                            <i class="feather icon-shopping-cart primary font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($purchaseItems->count(), 0) }}</h3>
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
                            <i class="feather icon-package success font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($purchaseItems->sum('qty'), 0) }}</h3>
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
                            <i class="feather icon-dollar-sign warning font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($purchaseItems->avg('harga_satuan'), 0) }}</h3>
                            <span>Rata-rata Harga</span>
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
                            <i class="feather icon-credit-card danger font-large-2 float-left"></i>
                        </div>
                        <div class="media-body text-right">
                            <h3>{{ number_format($purchaseItems->sum('total_harga'), 0) }}</h3>
                            <span>Total Nilai</span>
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
console.log('=== DEBUG START ===');
console.log('Script loaded!');
console.log('jQuery available:', typeof $ !== 'undefined');
if (typeof $ !== 'undefined') {
    console.log('jQuery version:', $.fn.jquery);
}
console.log('Select2 available:', typeof $.fn.select2 !== 'undefined');
console.log('=== DEBUG END ===');

$(document).ready(function() {
    console.log('Document ready!');
    
    // Initialize Select2 with dynamic data from server
    $('#part_number').select2({
        placeholder: 'Cari part number...',
        allowClear: true,
        data: [
            @foreach($initialPartNumbers as $partNumber)
                {id: '{{ $partNumber }}', text: '{{ $partNumber }}'},
            @endforeach
        ],
        ajax: {
            url: '{{ route("reports.autocomplete") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    type: 'part_number',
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
    
    $('#nama_part').select2({
        placeholder: 'Cari nama part...',
        allowClear: true,
        data: [
            @foreach($initialNamaParts as $namaPart)
                {id: '{{ $namaPart }}', text: '{{ $namaPart }}'},
            @endforeach
        ],
        ajax: {
            url: '{{ route("reports.autocomplete") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    type: 'nama_part',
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
    
    $('#nomor_po').select2({
        placeholder: 'Cari nomor PO...',
        allowClear: true,
        data: [
            @foreach($initialNomorPOs as $nomorPO)
                {id: '{{ $nomorPO }}', text: '{{ $nomorPO }}'},
            @endforeach
        ],
        ajax: {
            url: '{{ route("reports.autocomplete") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    type: 'nomor_po',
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
    
    $('#supplier_id').select2({
        placeholder: 'Pilih supplier...',
        allowClear: true
    });
    
    console.log('Select2 initialized for all fields with AJAX');
    
    console.log('Select2 initialized for part_number');
});
$(document).ready(function() {
    console.log('Second document ready!');
    
    // Auto date range functionality
    $('#start_date').on('change', function() {
        var startDate = new Date($(this).val());
        if (startDate) {
            var endDate = new Date(startDate);
            endDate.setDate(endDate.getDate() + 90);
            $('#end_date').val(endDate.toISOString().split('T')[0]);
        }
    });
    
    console.log('Date range functionality added');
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
