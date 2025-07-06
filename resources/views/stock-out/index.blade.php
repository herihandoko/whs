@extends('layouts.admin')

@section('title', 'Daftar Barang Keluar (Stock Out)')

@section('content')
<div class="row">
    <div class="col-12">
        @include('stock-out.filter')
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Daftar Barang Keluar</h4>
                <a href="{{ route('stock-outs.create') }}" class="btn btn-primary btn-sm">
                    <i data-feather="plus"></i> Tambah Transaksi
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">    
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Transaksi</th>
                                <th>Tanggal</th>
                                <th>Kelompok</th>
                                <th>Keterangan</th>
                                <th>Dibuat Oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stockOuts as $out)
                            <tr>
                                <td>{{ $loop->iteration + $stockOuts->firstItem() - 1 }}</td>
                                <td>{{ $out->nomor_transaksi }}</td>
                                <td>{{ \Carbon\Carbon::parse($out->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $out->kelompok->name ?? '-' }}</td>
                                <td>{{ $out->keterangan ?? '-' }}</td>
                                <td>{{ $out->creator->name ?? '-' }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('stock-outs.show', $out->id) }}">
                                                <i data-feather="eye" class="me-50"></i>
                                                <span>Detail</span>
                                            </a>
                                            @can('edit_stock_outs')
                                            <a class="dropdown-item" href="{{ route('stock-outs.edit', $out->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @can('delete_stock_outs')
                                            <form action="{{ route('stock-outs.destroy', $out->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                    <i data-feather="trash" class="me-50"></i>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada transaksi barang keluar</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-2">
                    {{ $stockOuts->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 