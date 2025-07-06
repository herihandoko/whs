@extends('layouts.admin')

@section('title', 'Detail Barang Keluar (Stock Out)')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Detail Barang Keluar</h4>
                <a href="{{ route('stock-outs.index') }}" class="btn btn-warning btn-sm">
                    <i data-feather="arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-3">
                    <tr>
                        <td width="180"><strong>Nomor Transaksi</strong></td>
                        <td>: {{ $stockOut->nomor_transaksi }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal</strong></td>
                        <td>: {{ \Carbon\Carbon::parse($stockOut->tanggal)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Kelompok</strong></td>
                        <td>: {{ $stockOut->kelompok->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Keterangan</strong></td>
                        <td>: {{ $stockOut->keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Dibuat Oleh</strong></td>
                        <td>: {{ $stockOut->creator->name ?? '-' }}</td>
                    </tr>
                </table>
                <h5 class="mb-2">Daftar Barang Keluar</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Part</th>
                                <th>Nama Part</th>
                                <th>Qty</th>
                                <th>Interchange?</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stockOut->items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->sparepart->nomor_part ?? '-' }}</td>
                                <td>{{ $item->sparepart->nama_part ?? '-' }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>
                                    @if($item->is_interchange)
                                        <span class="badge bg-info text-dark">Ya</span>
                                    @else
                                        <span class="badge bg-success">Tidak</span>
                                    @endif
                                </td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada item</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 