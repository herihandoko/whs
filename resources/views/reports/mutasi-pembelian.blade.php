@extends('layouts.admin')

@section('title', 'Laporan Mutasi Pembelian')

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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="search">Cari (Part Number/Nama Part/PO/Supplier)</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="{{ $search }}" placeholder="Masukkan part number, nama part, nomor PO, atau supplier...">
                                </div>
                            </div>
                            <div class="col-md-6">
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

@section('scripts')
<script>
$(document).ready(function() {
    // Initialize any JavaScript functionality here
});
</script>
@endsection
