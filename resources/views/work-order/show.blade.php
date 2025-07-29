@extends('layouts.admin')

@section('title', 'Detail Work Order')

@section('content')
<style>
    /* Compact styling for detail barang table */
    .detail-barang-table {
        font-size: 0.875rem;
    }

    .detail-barang-table th,
    .detail-barang-table td {
        padding: 0.5rem;
        vertical-align: middle;
        border: 1px solid #dee2e6;
    }

    .detail-barang-table th {
        background-color: #f8f9fa;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .detail-barang-table td {
        font-size: 0.8rem;
    }

    /* Responsive table */
    .table-responsive {
        margin-bottom: 0;
    }

    /* Compact card styling */
    .compact-card .card-body {
        padding: 1rem;
    }

    .compact-card h5 {
        font-size: 1.1rem;
        margin-bottom: 0.75rem;
    }

    .compact-card h6 {
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }

    /* Summary section styling */
    .summary-card {
        font-size: 0.875rem;
    }

    .summary-card p {
        margin-bottom: 0.5rem;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card compact-card">
                <div class="card-header">
                    <h4 class="card-title">Detail Permohonan Permintaan Barang</h4>
                    <div class="card-tools">
                        <a href="{{ route('work-order.index') }}" class="btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                        <a href="{{ route('work-order.print', $permohonan->id) }}" class="btn btn-success ms-2" target="_blank">
                            <i data-feather="file-text"></i> Cetak PDF
                        </a>
                        <a href="{{ route('work-order.print-browser', $permohonan->id) }}" class="btn btn-secondary ms-2" target="_blank">
                            <i data-feather="printer"></i> Print
                        </a>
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
                                    <td><strong>Unit</strong></td>
                                    <td>:</td>
                                    <td>
                                        @if($permohonan->unit_code)
                                            {{ $permohonan->unit_code }} - {{ $permohonan->unit ? $permohonan->unit->nama_unit : 'N/A' }} 
                                            @if($permohonan->unit && $permohonan->unit->serial_number)
                                                (SN: {{ $permohonan->unit->serial_number }})
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Keperluan</strong></td>
                                    <td>:</td>
                                    <td>{{ $permohonan->keperluan }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Priority</strong></td>
                                    <td>:</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $permohonan->priority_badge_class }} me-1">{{ $permohonan->priority_label }}</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Status</strong></td>
                                    <td width="5%">:</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $permohonan->status_badge_class }} me-1">{{ $permohonan->status_label }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Requested By</strong></td>
                                    <td>:</td>
                                    <td>{{ $permohonan->requested_by ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Requested At</strong></td>
                                    <td>:</td>
                                    <td>{{ $permohonan->requested_at ? $permohonan->requested_at->format('d/m/Y H:i') : '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Diketahui Oleh</strong></td>
                                    <td>:</td>
                                    <td>{{ $permohonan->acknowledged_by ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Diketahui At</strong></td>
                                    <td>:</td>
                                    <td>{{ $permohonan->acknowledged_at ? $permohonan->acknowledged_at->format('d/m/Y H:i') : '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Di Setujui Oleh</strong></td>
                                    <td>:</td>
                                    <td>{{ $permohonan->approved_by ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Di Setujui At</strong></td>
                                    <td>:</td>
                                    <td>{{ $permohonan->approved_at ? $permohonan->approved_at->format('d/m/Y H:i') : '-' }}</td>
                                </tr>
                                @if($permohonan->status == 'cancelled')
                                <tr>
                                    <td><strong>Alasan Pembatalan</strong></td>
                                    <td>:</td>
                                    <td>{{ $permohonan->cancelled_reason }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                    <hr>
                    <!-- Items Table -->
                    <div class="row">
                        <div class="col-12">
                            <h5>Detail Barang</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered detail-barang-table">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="15%">Nomor Part</th>
                                            <th width="25%">Nama Part</th>
                                            <th width="8%">Satuan</th>
                                            <th width="10%">Stock</th>
                                            <th width="10%">Qty</th>
                                            <th width="27%">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($permohonan->details as $index => $detail)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ $detail->nomor_part ?? '-' }}</td>
                                                <td>{{ $detail->nama_part ?? '-' }}</td>
                                                <td class="text-center">{{ $detail->satuan->kode_satuan ?? '-' }}</td>
                                                <td class="text-center">{{ number_format($detail->sisa_barang ?? 0) }}</td>
                                                <td class="text-center">{{ number_format($detail->jumlah_permintaan ?? 0) }}</td>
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
                            <div class="card bg-light summary-card">
                                <div class="card-body">
                                    <h6>Ringkasan</h6>
                                    <p><strong>Total Items:</strong> {{ $permohonan->details->count() }}</p>
                                    <p><strong>Total Jumlah Permintaan:</strong> {{ number_format($permohonan->details->sum('jumlah_permintaan')) }}</p>
                                    <p><strong>Dibuat oleh:</strong> {{ $permohonan->creator ? $permohonan->creator->name : '-' }}</p>
                                    <p><strong>Dibuat pada:</strong> {{ $permohonan->created_at->format('d/m/Y H:i') }}</p>
                                    @if($permohonan->updated_at != $permohonan->created_at)
                                        <p><strong>Terakhir diperbarui:</strong> {{ $permohonan->updated_at->format('d/m/Y H:i') }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <!-- Workflow Actions -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-start">
                                @if($permohonan->status == 'draft')
                                    @can('edit_work_order')
                                    <a href="{{ route('work-order.edit', $permohonan->id) }}" class="btn btn-warning me-2">
                                        <i data-feather="edit"></i> Edit
                                    </a>
                                    @endcan
                                    @can('submit_work_order')
                                    <a href="{{ route('work-order.submit', $permohonan->id) }}" 
                                       class="btn btn-info me-2" 
                                       onclick="return confirmSubmit('{{ $permohonan->id }}')">
                                        <i data-feather="send"></i> Submit
                                    </a>
                                    @endcan
                                    <button type="button" class="btn btn-danger" onclick="showCancelModal({{ $permohonan->id }})">
                                        <i data-feather="x"></i> Cancel
                                    </button>
                                @elseif($permohonan->status == 'submitted')
                                    @can('acknowledge_work_order')
                                    <a href="{{ route('work-order.acknowledge', $permohonan->id) }}" class="btn btn-warning me-2" onclick="return confirm('Apakah Anda yakin ingin mengakui Work Order ini?')">
                                        <i data-feather="check"></i> Acknowledge
                                    </a>
                                    @endcan
                                    @can('approve_work_order')
                                    <a href="{{ route('work-order.approve', $permohonan->id) }}" class="btn btn-success me-2" onclick="return confirm('Apakah Anda yakin ingin approve Work Order ini?')">
                                        <i data-feather="check"></i> Approve
                                    </a>
                                    <button type="button" class="btn btn-danger me-2" onclick="showRejectModal({{ $permohonan->id }})">
                                        <i data-feather="x"></i> Reject
                                    </button>
                                    @endcan
                                    @if($permohonan->canBeCancelled())
                                    <button type="button" class="btn btn-secondary" onclick="showCancelModal({{ $permohonan->id }})">
                                        <i data-feather="x"></i> Cancel
                                    </button>
                                    @endif
                                @elseif($permohonan->status == 'acknowledged')
                                    @can('approve_work_order')
                                    <a href="{{ route('work-order.approve', $permohonan->id) }}" class="btn btn-success me-2" onclick="return confirm('Apakah Anda yakin ingin approve Work Order ini?')">
                                        <i data-feather="check"></i> Approve
                                    </a>
                                    <button type="button" class="btn btn-danger me-2" onclick="showRejectModal({{ $permohonan->id }})">
                                        <i data-feather="x"></i> Reject
                                    </button>
                                    @endcan
                                    @if($permohonan->canBeCancelled())
                                    <button type="button" class="btn btn-secondary" onclick="showCancelModal({{ $permohonan->id }})">
                                        <i data-feather="x"></i> Cancel
                                    </button>
                                    @endif
                                @elseif($permohonan->status == 'approved')
                                    <div class="alert alert-success">
                                        <i data-feather="check-circle"></i> Work Order telah disetujui dan siap untuk diproses ke Order List.
                                    </div>
                                @elseif($permohonan->status == 'rejected')
                                    <div class="alert alert-danger">
                                        <i data-feather="x-circle"></i> Work Order telah ditolak.
                                        @if($permohonan->rejection_reason)
                                            <br><strong>Alasan:</strong> {{ $permohonan->rejection_reason }}
                                        @endif
                                    </div>
                                @elseif($permohonan->status == 'cancelled')
                                    <div class="alert alert-warning">
                                        <i data-feather="alert-circle"></i> Work Order telah dibatalkan.
                                        @if($permohonan->cancelled_reason)
                                            <br><strong>Alasan:</strong> {{ $permohonan->cancelled_reason }}
                                        @endif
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

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelModalLabel">Cancel Work Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="cancelForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="cancelled_reason" class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="cancelled_reason" name="cancelled_reason" rows="3" required placeholder="Masukkan alasan pembatalan work order..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Cancel Work Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Reject Work Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" required placeholder="Masukkan alasan penolakan work order..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Reject Work Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
function showCancelModal(workOrderId) {
    document.getElementById('cancelForm').action = '{{ url("work-order") }}/' + workOrderId + '/cancel';
    document.getElementById('cancelled_reason').value = '';
    new bootstrap.Modal(document.getElementById('cancelModal')).show();
}

function showRejectModal(workOrderId) {
    document.getElementById('rejectForm').action = '{{ url("work-order") }}/' + workOrderId + '/reject';
    document.getElementById('rejection_reason').value = '';
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

function confirmSubmit(workOrderId) {
    // Show confirmation dialog
    if (confirm('Apakah Anda yakin ingin submit Work Order ini?')) {
        // Force redirect after a small delay to ensure console logs are visible
        setTimeout(function() {
            window.location.href = '{{ url("work-order") }}/' + workOrderId + '/submit';
        }, 100);
        
        return true;
    } else {
        return false;
    }
}

</script>
@endpush 