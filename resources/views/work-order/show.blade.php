@extends('layouts.admin')

@section('title', 'Detail Work Order')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Detail Work Order</h4>
                    <div>
                        <a href="{{ route('work-order.index') }}" class="btn btn-secondary">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                        @if(!$permohonan->approved_by && auth()->user()->can('edit_work_order'))
                            <a href="{{ route('work-order.edit', $permohonan->id) }}" class="btn btn-warning">
                                <i data-feather="edit"></i> Edit
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        <div class="alert-body">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        <div class="alert-body">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <!-- Header Information -->
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%"><strong>Nomor WO</strong></td>
                                <td width="5%">:</td>
                                <td>{{ $permohonan->nomor_permohonan }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Periode</strong></td>
                                <td>:</td>
                                <td>{{ $permohonan->tanggal_periode ? $permohonan->tanggal_periode->format('d/m/Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Periode Bulan</strong></td>
                                <td>:</td>
                                <td>{{ $permohonan->periode_bulan ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Keperluan</strong></td>
                                <td>:</td>
                                <td>{{ $permohonan->keperluan }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%"><strong>Status</strong></td>
                                <td width="5%">:</td>
                                <td>
                                    @if($permohonan->approved_by)
                                        <span class="badge badge-success">Approved</span>
                                    @elseif($permohonan->acknowledged_by)
                                        <span class="badge badge-warning">Acknowledged</span>
                                    @else
                                        <span class="badge badge-info">Pending</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Requested By</strong></td>
                                <td>:</td>
                                <td>{{ $permohonan->requested_by }}</td>
                            </tr>
                            <tr>
                                <td><strong>Requested At</strong></td>
                                <td>:</td>
                                <td>{{ $permohonan->requested_at ? $permohonan->requested_at->format('d/m/Y H:i') : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Acknowledged By</strong></td>
                                <td>:</td>
                                <td>{{ $permohonan->acknowledged_by ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Acknowledged At</strong></td>
                                <td>:</td>
                                <td>{{ $permohonan->acknowledged_at ? $permohonan->acknowledged_at->format('d/m/Y H:i') : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Approved By</strong></td>
                                <td>:</td>
                                <td>{{ $permohonan->approved_by ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Approved At</strong></td>
                                <td>:</td>
                                <td>{{ $permohonan->approved_at ? $permohonan->approved_at->format('d/m/Y H:i') : '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <!-- Approval Actions -->
                @if(!$permohonan->approved_by)
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="d-flex justify-content-end">
                                @if(!$permohonan->acknowledged_by && auth()->user()->can('acknowledge_work_order'))
                                    <form action="{{ route('work-order.acknowledge', $permohonan->id) }}" method="POST" class="me-2">
                                        @csrf
                                        <button type="submit" class="btn btn-warning" onclick="return confirm('Apakah Anda yakin ingin mengetahui Work Order ini?')">
                                            <i data-feather="check-circle"></i> Diketahui
                                        </button>
                                    </form>
                                @endif
                                @if($permohonan->acknowledged_by && !$permohonan->approved_by && auth()->user()->can('approve_work_order'))
                                    <form action="{{ route('work-order.approve', $permohonan->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success" onclick="return confirm('Apakah Anda yakin ingin menyetujui Work Order ini?')">
                                            <i data-feather="check"></i> Setujui
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Items Table -->
                <div class="row">
                    <div class="col-12">
                        <h5>Detail Barang</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nomor Part</th>
                                        <th>Nama Part</th>
                                        <th>Merek</th>
                                        <th>Sisa Barang</th>
                                        <th>Jumlah Permintaan</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($permohonan->details as $detail)
                                        <tr>
                                            <td>{{ $detail->no_item }}</td>
                                            <td>{{ $detail->nomor_part }}</td>
                                            <td>{{ $detail->nama_part }}</td>
                                            <td>{{ $detail->nama_merek }}</td>
                                            <td>{{ $detail->sisa_barang }}</td>
                                            <td>{{ $detail->jumlah_permintaan }}</td>
                                            <td>{{ $detail->keterangan ?: '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6>Ringkasan</h6>
                                <p><strong>Total Items:</strong> {{ $permohonan->details->count() }}</p>
                                <p><strong>Total Jumlah Permintaan:</strong> {{ $permohonan->details->sum('jumlah_permintaan') }}</p>
                                <p><strong>Dibuat oleh:</strong> {{ $permohonan->creator ? $permohonan->creator->name : '-' }}</p>
                                <p><strong>Dibuat pada:</strong> {{ $permohonan->created_at->format('d/m/Y H:i') }}</p>
                                @if($permohonan->updated_at != $permohonan->created_at)
                                    <p><strong>Terakhir diperbarui:</strong> {{ $permohonan->updated_at->format('d/m/Y H:i') }}</p>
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