@extends('layouts.admin')

@section('title', 'Detail Laporan Supplier')

@section('content')
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Filter Laporan</h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <form method="GET" action="{{ route('reports.detail-supplier') }}">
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
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="status">Status</label>
                                                <select class="form-control" id="status" name="status">
                                                    <option value="">Semua Status</option>
                                                    @foreach($statusOptions as $value => $label)
                                                        <option value="{{ $value }}" {{ $status == $value ? 'selected' : '' }}>
                                                            {{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="nomor_po">Filter Nomor PO</label>
                                                <input type="text" class="form-control" id="nomor_po" name="nomor_po" 
                                                       value="{{ $nomorPo }}" placeholder="Masukkan nomor PO...">
                                                @if($nomorPo)
                                                    <small class="text-info">Menampilkan data untuk PO: <strong>{{ $nomorPo }}</strong></small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="search">Cari (Nomor PO/Nama Supplier/Part Number)</label>
                                                <input type="text" class="form-control" id="search" name="search" 
                                                       value="{{ $search }}" placeholder="Masukkan nomor PO, nama supplier, atau part number...">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>&nbsp;</label>
                                                <div>
                                                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                                                        <i class="fa fa-search"></i> Filter
                                                    </button>
                                                    <a href="{{ route('reports.detail-supplier') }}" class="btn btn-warning waves-effect waves-float waves-light">
                                                        <i class="fa fa-refresh"></i> Reset
                                                    </a>
                                                    <a href="{{ route('reports.detail-supplier.print', request()->query()) }}" 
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
                            <h4 class="card-title">Data Detail Supplier</h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered" style="font-size: 10px; white-space: nowrap;">
                                        <thead>
                                            <tr style="background-color: #f8f9fa;">
                                                <th style="width: 3%; font-size: 9px;">No</th>
                                                <th style="width: 6%; font-size: 9px;">Tanggal</th>
                                                <th style="width: 8%; font-size: 9px;">Nomor PO</th>
                                                <th style="width: 6%; font-size: 9px;">Status</th>
                                                <th style="width: 6%; font-size: 9px;">Priority</th>
                                                <th style="width: 12%; font-size: 9px;">Nama Supplier</th>
                                                <th style="width: 8%; font-size: 9px;">Lokasi</th>
                                                <th style="width: 8%; font-size: 9px;">Part Number</th>
                                                <th style="width: 12%; font-size: 9px;">Nama Part</th>
                                                <th style="width: 8%; font-size: 9px;">Merek</th>
                                                <th style="width: 5%; font-size: 9px;" class="text-center">Qty</th>
                                                @if(!Auth::user()->hasRole('site'))
                                                <th style="width: 8%; font-size: 9px;" class="text-center">Harga Satuan</th>
                                                <th style="width: 8%; font-size: 9px;" class="text-center">Total Harga</th>
                                                @endif
                                                <th style="width: 4%; font-size: 9px;">Unit</th>
                                                <th style="width: 6%; font-size: 9px;">Created By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($supplierDetails as $index => $detail)
                                            <tr>
                                                <td class="text-center">{{ ($supplierDetails->currentPage() - 1) * $supplierDetails->perPage() + $index + 1 }}</td>
                                                <td class="text-center">{{ \Carbon\Carbon::parse($detail->tanggal_po)->format('d/m/Y') }}</td>
                                                <td>
                                                    <a href="{{ route('purchase-order.show', $detail->id) }}" target="_blank" class="text-primary">
                                                        <strong>{{ $detail->nomor_po }}</strong>
                                                    </a>
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $statusClasses = [
                                                            'draft' => 'badge-light-secondary',
                                                            'submitted' => 'badge-light-warning',
                                                            'approved' => 'badge-light-success',
                                                            'processed' => 'badge-light-info',
                                                            'closed' => 'badge-light-primary',
                                                            'cancelled' => 'badge-light-danger'
                                                        ];
                                                        $statusClass = $statusClasses[$detail->status] ?? 'badge-light-secondary';
                                                    @endphp
                                                    <span class="badge {{ $statusClass }}" style="font-size: 8px;">{{ ucfirst(str_replace('_', ' ', $detail->status)) }}</span>
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $priorityClasses = [
                                                            'low' => 'badge-light-success',
                                                            'medium' => 'badge-light-warning',
                                                            'high' => 'badge-light-danger'
                                                        ];
                                                        $priorityClass = $priorityClasses[$detail->priority] ?? 'badge-light-secondary';
                                                    @endphp
                                                    <span class="badge {{ $priorityClass }}" style="font-size: 8px;">{{ ucfirst($detail->priority) }}</span>
                                                </td>
                                                <td><strong>{{ $detail->nama_supplier }}</strong></td>
                                                <td>{{ $detail->lokasi_nama }}</td>
                                                <td><strong>{{ $detail->nomor_part }}</strong></td>
                                                <td>{{ $detail->nama_part }}</td>
                                                <td>{{ $detail->nama_merek }}</td>
                                                <td class="text-center">
                                                    <span class="badge badge-info" style="font-size: 8px; color: #000;">{{ number_format($detail->quantity, 0) }}</span>
                                                </td>
                                                @if(!Auth::user()->hasRole('site'))
                                                <td class="text-right">Rp {{ number_format($detail->harga_satuan, 0) }}</td>
                                                <td class="text-right">
                                                    <strong>Rp {{ number_format($detail->total_harga, 0) }}</strong>
                                                </td>
                                                @endif
                                                <td class="text-center">{{ $detail->unit }}</td>
                                                <td>{{ $detail->created_by_name }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr style="background-color: #e9ecef; font-weight: bold;">
                                                <td colspan="10" class="text-center">TOTAL</td>
                                                <td class="text-center">{{ number_format($supplierDetails->sum('quantity'), 0) }}</td>
                                                @if(!Auth::user()->hasRole('site'))
                                                <td colspan="2">-</td>
                                                <td class="text-right">Rp {{ number_format($supplierDetails->sum('total_harga'), 0) }}</td>
                                                @endif
                                                <td colspan="2">-</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                @if($supplierDetails->isEmpty())
                                <div class="text-center py-4">
                                    <i class="fa fa-inbox text-muted" style="font-size: 48px;"></i>
                                    <p class="text-muted mt-2">Tidak ada data detail supplier untuk periode yang dipilih.</p>
                                </div>
                                @endif

                                <!-- Pagination -->
                                <div class="d-flex justify-content-center">
                                    {{ $supplierDetails->appends(request()->query())->links() }}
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
