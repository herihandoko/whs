@extends('layouts.admin')

@section('title', 'Rekap Laporan Supplier')

@section('content')
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Filter Laporan</h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                                    <form method="GET" action="{{ route('reports.rekap-supplier') }}">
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
                                    <label for="search">Cari (Nama Supplier/Alamat/Nomor PO)</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="{{ $search }}" placeholder="Masukkan nama supplier, alamat, atau nomor PO...">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                                            <i class="fa fa-search"></i> Filter
                                        </button>
                                        <a href="{{ route('reports.rekap-supplier') }}" class="btn btn-warning waves-effect waves-float waves-light">
                                            <i class="fa fa-refresh"></i> Reset
                                        </a>
                                        <a href="{{ route('reports.rekap-supplier.print', request()->query()) }}" 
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
                <h4 class="card-title">Data Rekap Supplier</h4>
                <div class="heading-elements">
                    <span class="badge badge-primary">Total: {{ $supplierSummaries->count() }} supplier</span>
                </div>
            </div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" style="font-size: 11px; white-space: nowrap;">
                                        <thead>
                                            <tr style="background-color: #f8f9fa;">
                                                <th style="width: 3%; font-size: 10px;">No</th>
                                                <th style="width: 15%; font-size: 10px;">Nama Supplier</th>
                                                <th style="width: 20%; font-size: 10px;">Alamat</th>
                                                <th style="width: 10%; font-size: 10px;">Telepon</th>
                                                <th style="width: 10%; font-size: 10px;">Email</th>
                                                <th style="width: 12%; font-size: 10px;">Lokasi</th>
                                                <th style="width: 8%; font-size: 10px;" class="text-center">Jumlah PO</th>
                                                <th style="width: 10%; font-size: 10px;" class="text-center">Total Qty</th>
                                                @if(!Auth::user()->hasRole('site'))
                                                <th style="width: 12%; font-size: 10px;" class="text-center">Total Value</th>
                                                @endif
                                                <th style="width: 20%; font-size: 10px;">Nomor PO</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($supplierSummaries as $index => $supplier)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>
                                                    <a href="{{ route('reports.detail-supplier', array_merge(request()->query(), ['supplier_id' => $supplier->supplier_id])) }}" 
                                                       class="text-primary" style="text-decoration: underline;">
                                                        <strong>{{ $supplier->nama_supplier }}</strong>
                                                    </a>
                                                </td>
                                                <td>{{ $supplier->alamat }}</td>
                                                <td>{{ $supplier->telepon }}</td>
                                                <td>{{ $supplier->email }}</td>
                                                <td>{{ $supplier->lokasi_nama }}</td>
                                                <td class="text-center">
                                                    <span class="badge badge-info" style="color: #000;">{{ number_format($supplier->jumlah_po, 0) }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <strong>{{ number_format($supplier->total_quantity, 0) }}</strong>
                                                </td>
                                                @if(!Auth::user()->hasRole('site'))
                                                <td class="text-right">
                                                    <strong>Rp {{ number_format($supplier->total_value, 0) }}</strong>
                                                </td>
                                                @endif
                                                <td style="font-size: 9px;" title="{{ $supplier->nomor_pos ?? '-' }}">
                                                    @if($supplier->nomor_pos && $supplier->nomor_pos != '-')
                                                        @php
                                                            $poArray = explode(', ', $supplier->nomor_pos);
                                                        @endphp
                                                        @foreach($poArray as $index => $po)
                                                            <a href="{{ route('reports.detail-supplier', array_merge(request()->query(), ['nomor_po' => trim($po)])) }}" 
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
                                                <td colspan="6" class="text-center">TOTAL</td>
                                                <td class="text-center">{{ number_format($supplierSummaries->sum('jumlah_po'), 0) }}</td>
                                                <td class="text-center">{{ number_format($supplierSummaries->sum('total_quantity'), 0) }}</td>
                                                @if(!Auth::user()->hasRole('site'))
                                                <td class="text-right">Rp {{ number_format($supplierSummaries->sum('total_value'), 0) }}</td>
                                                @endif
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                @if($supplierSummaries->isEmpty())
                                <div class="text-center py-4">
                                    <i class="fa fa-inbox text-muted" style="font-size: 48px;"></i>
                                    <p class="text-muted mt-2">Tidak ada data supplier untuk periode yang dipilih.</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
