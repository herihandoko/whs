@extends('layouts.admin')

@section('title', 'Detail GI (Goods Issue)')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Detail GI (Goods Issue)</h4>
                <div class="d-flex gap-2">
                    @if($stockOut->status === 'draft')
                        <a href="{{ route('stock-outs.edit', $stockOut->id) }}" class="btn btn-primary btn-sm">
                            <i data-feather="edit"></i> Edit
                        </a>
                    @endif
                    @if($stockOut->status === 'submitted')
                        <button type="button" class="btn btn-success btn-sm" onclick="approveStockOut()">
                            <i data-feather="check"></i> Approve
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="rejectStockOut()">
                            <i data-feather="x"></i> Reject
                        </button>
                    @endif
                    @if(in_array($stockOut->status, ['draft', 'submitted']))
                        <button type="button" class="btn btn-dark btn-sm" onclick="cancelStockOut()">
                            <i data-feather="slash"></i> Cancel
                        </button>
                    @endif
                    <a href="{{ route('stock-outs.index') }}" class="btn btn-warning btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Header Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5 class="mb-3">Informasi Transaksi</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="180"><strong>Nomor Transaksi</strong></td>
                                <td>: {{ $stockOut->nomor_transaksi }}</td>
                            </tr>
                            <tr>
                                <td><strong>Nomor GI</strong></td>
                                <td>: {{ $stockOut->nomor_barang_keluar }}</td>
                            </tr>
                            <tr>
                                <td><strong>Unit</strong></td>
                                <td>: {{ $stockOut->unit ? $stockOut->unit->kode_unit . ' - ' . $stockOut->unit->nama_unit : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Serial Number</strong></td>
                                <td>: {{ $stockOut->unit ? $stockOut->unit->serial_number : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Request</strong></td>
                                <td>: {{ \Carbon\Carbon::parse($stockOut->tanggal)->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>: 
                                    @php
                                        $statusClass = '';
                                        switch($stockOut->status) {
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
                                    <span class="badge {{ $statusClass }}">{{ ucfirst($stockOut->status) }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3">Informasi Lokasi & User</h5>
                        <table class="table table-borderless">
                            <tr>
                                <td width="180"><strong>Site/Lokasi</strong></td>
                                <td>: {{ $stockOut->lokasi ? $stockOut->lokasi->lokasi_nama : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Request By</strong></td>
                                <td>: {{ $stockOut->creator ? $stockOut->creator->name : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Created At</strong></td>
                                <td>: {{ \Carbon\Carbon::parse($stockOut->created_at)->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Updated At</strong></td>
                                <td>: {{ \Carbon\Carbon::parse($stockOut->updated_at)->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Keterangan -->
                @if($stockOut->keterangan)
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="mb-2">Keterangan</h5>
                        <div class="alert alert-info">
                            {{ $stockOut->keterangan }}
                        </div>
                    </div>
                </div>
                @endif

                <!-- Items Table -->
                <div class="row">
                    <div class="col-12">
                        <h5 class="mb-3">Detail Barang Keluar</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th width="15%">Nomor Part</th>
                                        <th width="25%">Nama Part</th>
                                        <th width="10%">Jenis Barang</th>
                                        <th width="8%">Satuan</th>
                                        <th width="8%" class="text-center">Qty</th>
                                        <th width="15%">Keterangan</th>
                                        <th width="14%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($stockOut->items as $item)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $item->sparepart->nomor_part ?? '-' }}</strong>
                                        </td>
                                        <td>{{ $item->sparepart->nama_part ?? '-' }}</td>
                                        <td>
                                            @if($item->sparepart && $item->sparepart->jenisBarang)
                                                <span class="badge bg-info">{{ $item->sparepart->jenisBarang->nama_jenis }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->satuan)
                                                <span class="badge bg-secondary">{{ $item->satuan->nama_satuan }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary fs-6">{{ number_format($item->qty) }}</span>
                                        </td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                        <td class="text-center">
                                            @if($item->is_interchange)
                                                <span class="badge bg-warning text-dark">Interchange</span>
                                            @else
                                                <span class="badge bg-success">Normal</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            <i data-feather="inbox" class="me-2"></i>
                                            Tidak ada item barang keluar
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="alert alert-light">
                            <div class="row">
                                <div class="col-md-3">
                                    <strong>Total Items:</strong> {{ $stockOut->items->count() }}
                                </div>
                                <div class="col-md-3">
                                    <strong>Total Qty:</strong> {{ number_format($stockOut->items->sum('qty')) }}
                                </div>
                                <div class="col-md-3">
                                    <strong>Status:</strong> 
                                    <span class="badge {{ $statusClass }}">{{ ucfirst($stockOut->status) }}</span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Lokasi:</strong> {{ $stockOut->lokasi ? $stockOut->lokasi->lokasi_nama : '-' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Approve Modal -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Approve Barang Keluar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('stock-outs.approve', $stockOut->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin approve transaksi barang keluar ini?</p>
                    <p><strong>Nomor:</strong> {{ $stockOut->nomor_barang_keluar }}</p>
                    <p class="text-warning"><i data-feather="alert-triangle" class="me-1"></i> Setelah diapprove, stok akan berkurang secara otomatis.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Ya, Approve</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Barang Keluar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('stock-outs.reject', $stockOut->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin reject transaksi barang keluar ini?</p>
                    <p><strong>Nomor:</strong> {{ $stockOut->nomor_barang_keluar }}</p>
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Alasan Reject <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" required placeholder="Masukkan alasan reject..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Reject</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Barang Keluar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('stock-outs.cancel', $stockOut->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin cancel transaksi barang keluar ini?</p>
                    <p><strong>Nomor:</strong> {{ $stockOut->nomor_barang_keluar }}</p>
                    <div class="mb-3">
                        <label for="cancellation_reason" class="form-label">Alasan Cancel <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" rows="3" required placeholder="Masukkan alasan cancel..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark">Ya, Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function approveStockOut() {
    Swal.fire({
        title: 'Konfirmasi Approve',
        text: 'Apakah Anda yakin ingin approve transaksi barang keluar ini? Setelah diapprove, stok akan berkurang secara otomatis.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Approve',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.querySelector('form[action*="approve"]').submit();
        }
    });
}

function rejectStockOut() {
    Swal.fire({
        title: 'Reject Barang Keluar',
        html: `
            <p>Apakah Anda yakin ingin reject transaksi ini?</p>
            <p><strong>Nomor:</strong> {{ $stockOut->nomor_barang_keluar }}</p>
            <div class="mb-3">
                <label for="swal-rejection-reason" class="form-label">Alasan Reject <span class="text-danger">*</span></label>
                <textarea class="form-control" id="swal-rejection-reason" rows="3" placeholder="Masukkan alasan reject..."></textarea>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Reject',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            const reason = document.getElementById('swal-rejection-reason').value;
            if (!reason.trim()) {
                Swal.showValidationMessage('Alasan reject harus diisi');
                return false;
            }
            return reason;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("stock-outs.reject", $stockOut->id) }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const reasonInput = document.createElement('input');
            reasonInput.type = 'hidden';
            reasonInput.name = 'rejection_reason';
            reasonInput.value = result.value;
            
            form.appendChild(csrfToken);
            form.appendChild(reasonInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function cancelStockOut() {
    Swal.fire({
        title: 'Cancel Barang Keluar',
        html: `
            <p>Apakah Anda yakin ingin cancel transaksi ini?</p>
            <p><strong>Nomor:</strong> {{ $stockOut->nomor_barang_keluar }}</p>
            <div class="mb-3">
                <label for="swal-cancellation-reason" class="form-label">Alasan Cancel <span class="text-danger">*</span></label>
                <textarea class="form-control" id="swal-cancellation-reason" rows="3" placeholder="Masukkan alasan cancel..."></textarea>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Cancel',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            const reason = document.getElementById('swal-cancellation-reason').value;
            if (!reason.trim()) {
                Swal.showValidationMessage('Alasan cancel harus diisi');
                return false;
            }
            return reason;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("stock-outs.cancel", $stockOut->id) }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const reasonInput = document.createElement('input');
            reasonInput.type = 'hidden';
            reasonInput.name = 'cancellation_reason';
            reasonInput.value = result.value;
            
            form.appendChild(csrfToken);
            form.appendChild(reasonInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Display success/error messages
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session("success") }}',
        confirmButtonText: 'OK'
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '{{ session("error") }}',
        confirmButtonText: 'OK'
    });
@endif
</script>
@endpush 