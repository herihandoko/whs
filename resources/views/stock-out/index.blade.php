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
                                <th>Nomor Barang Keluar</th>
                                <th>Tanggal</th>
                                <th>Site/Lokasi</th>
                                <th>Status</th>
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
                                <td>{{ $out->nomor_barang_keluar }}</td>
                                <td>{{ \Carbon\Carbon::parse($out->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $out->lokasi ? $out->lokasi->lokasi_nama : '-' }}</td>
                                <td>
                                    @php
                                        $statusClass = '';
                                        switch($out->status) {
                                            case 'draft':
                                                $statusClass = 'bg-secondary';
                                                break;
                                            case 'submitted':
                                                $statusClass = 'bg-warning';
                                                break;
                                            case 'approved':
                                                $statusClass = 'bg-success';
                                                break;
                                            case 'rejected':
                                                $statusClass = 'bg-danger';
                                                break;
                                            case 'cancelled':
                                                $statusClass = 'bg-dark';
                                                break;
                                        }
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ ucfirst($out->status) }}</span>
                                </td>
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
                                            @if($out->status === 'draft')
                                            <a class="dropdown-item" href="{{ route('stock-outs.edit', $out->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            <form action="{{ route('stock-outs.destroy', $out->id) }}" method="POST" class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item">
                                                    <i data-feather="trash" class="me-50"></i>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                            @endif
                                            @if($out->status === 'submitted')
                                            <form action="{{ route('stock-outs.approve', $out->id) }}" method="POST" class="d-inline approve-form">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i data-feather="check" class="me-50"></i>
                                                    <span>Approve</span>
                                                </button>
                                            </form>
                                            <form action="{{ route('stock-outs.reject', $out->id) }}" method="POST" class="d-inline reject-form">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i data-feather="x" class="me-50"></i>
                                                    <span>Reject</span>
                                                </button>
                                            </form>
                                            @endif
                                            @if(in_array($out->status, ['draft', 'submitted']))
                                            <form action="{{ route('stock-outs.cancel', $out->id) }}" method="POST" class="d-inline cancel-form">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i data-feather="x-circle" class="me-50"></i>
                                                    <span>Cancel</span>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">Belum ada transaksi barang keluar</td>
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

@push('scripts')
<script>
$(document).ready(function() {
    // Delete confirmation
    $('.delete-form').on('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin ingin menghapus transaksi barang keluar ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });

    // Approve confirmation
    $('.approve-form').on('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin ingin approve transaksi barang keluar ini? Stok akan berkurang setelah approval.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Approve',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });

    // Reject confirmation
    $('.reject-form').on('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Alasan Reject',
            input: 'textarea',
            inputPlaceholder: 'Masukkan alasan reject...',
            inputValidator: (value) => {
                if (!value) {
                    return 'Alasan reject harus diisi!';
                }
            },
            showCancelButton: true,
            confirmButtonText: 'Reject',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = this;
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'rejection_reason';
                input.value = result.value;
                form.appendChild(input);
                form.submit();
            }
        });
    });

    // Cancel confirmation
    $('.cancel-form').on('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Alasan Cancel',
            input: 'textarea',
            inputPlaceholder: 'Masukkan alasan cancel...',
            inputValidator: (value) => {
                if (!value) {
                    return 'Alasan cancel harus diisi!';
                }
            },
            showCancelButton: true,
            confirmButtonText: 'Cancel',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = this;
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'cancellation_reason';
                input.value = result.value;
                form.appendChild(input);
                form.submit();
            }
        });
    });

    // Display session messages
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            confirmButtonText: 'OK'
        });
    @endif

    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session("error") }}',
            confirmButtonText: 'OK'
        });
    @endif
});
</script>
@endpush 