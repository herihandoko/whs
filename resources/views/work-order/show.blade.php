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
                    <h4 class="card-title">Detail Work Order</h4>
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
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: '{{ session('success') }}',
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                    confirmButtonText: 'OK'
                                });
                            });
                        </script>
                    @endif

                    @if (session('error'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    title: 'Error!',
                                    text: '{{ session('error') }}',
                                    icon: 'error',
                                    confirmButtonColor: '#d33',
                                    confirmButtonText: 'OK'
                                });
                            });
                        </script>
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
                                    <a href="#" 
                                       class="btn btn-info me-2" 
                                       onclick="confirmSubmit('{{ $permohonan->id }}', '{{ $permohonan->nomor_permohonan }}')">
                                        <i data-feather="send"></i> Submit
                                    </a>
                                    @endcan
                                    <button type="button" class="btn btn-danger" onclick="confirmCancel('{{ $permohonan->id }}', '{{ $permohonan->nomor_permohonan }}')">
                                        <i data-feather="x"></i> Cancel
                                    </button>
                                @elseif($permohonan->status == 'submitted')
                                    @can('acknowledge_work_order')
                                    <a href="#" class="btn btn-warning me-2" onclick="confirmAcknowledge('{{ route('work-order.acknowledge', $permohonan->id) }}', '{{ $permohonan->nomor_permohonan }}')">
                                        <i data-feather="check"></i> Acknowledge
                                    </a>
                                    @endcan
                                    @can('approve_work_order')
                                    <a href="#" class="btn btn-success me-2" onclick="confirmApprove('{{ route('work-order.approve', $permohonan->id) }}', '{{ $permohonan->nomor_permohonan }}')">
                                        <i data-feather="check"></i> Approve
                                    </a>
                                    <button type="button" class="btn btn-danger me-2" onclick="confirmReject('{{ $permohonan->id }}', '{{ $permohonan->nomor_permohonan }}')">
                                        <i data-feather="x"></i> Reject
                                    </button>
                                    @endcan
                                    @if($permohonan->canBeCancelled())
                                    <button type="button" class="btn btn-secondary" onclick="confirmCancel('{{ $permohonan->id }}', '{{ $permohonan->nomor_permohonan }}')">
                                        <i data-feather="x"></i> Cancel
                                    </button>
                                    @endif
                                @elseif($permohonan->status == 'acknowledged')
                                    @can('approve_work_order')
                                    <a href="#" class="btn btn-success me-2" onclick="confirmApprove('{{ route('work-order.approve', $permohonan->id) }}', '{{ $permohonan->nomor_permohonan }}')">
                                        <i data-feather="check"></i> Approve
                                    </a>
                                    <button type="button" class="btn btn-danger me-2" onclick="confirmReject('{{ $permohonan->id }}', '{{ $permohonan->nomor_permohonan }}')">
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



@endsection

@push('js')
<script>

// SweetAlert2 Confirmation Functions
function confirmSubmit(workOrderId, nomorWO) {
    Swal.fire({
        title: 'Konfirmasi Submit',
        text: `Apakah Anda yakin ingin submit Work Order "${nomorWO}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#17a2b8',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Submit!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '{{ url("work-order") }}/' + workOrderId + '/submit';
        }
    });
}

function confirmAcknowledge(url, nomorWO) {
    Swal.fire({
        title: 'Konfirmasi Acknowledge',
        text: `Apakah Anda yakin ingin mengakui Work Order "${nomorWO}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Acknowledge!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

function confirmApprove(url, nomorWO) {
    Swal.fire({
        title: 'Konfirmasi Approve',
        text: `Apakah Anda yakin ingin approve Work Order "${nomorWO}"?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Approve!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

function confirmReject(workOrderId, nomorWO) {
    Swal.fire({
        title: 'Reject Work Order',
        text: `Apakah Anda yakin ingin reject Work Order "${nomorWO}"?`,
        icon: 'warning',
        input: 'textarea',
        inputLabel: 'Alasan Penolakan',
        inputPlaceholder: 'Masukkan alasan penolakan work order...',
        inputAttributes: {
            'aria-label': 'Alasan Penolakan',
            'required': 'required'
        },
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Reject!',
        cancelButtonText: 'Batal',
        inputValidator: (value) => {
            if (!value) {
                return 'Alasan penolakan harus diisi!';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Create form and submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ url("work-order") }}/' + workOrderId + '/reject';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const rejectionReason = document.createElement('input');
            rejectionReason.type = 'hidden';
            rejectionReason.name = 'rejection_reason';
            rejectionReason.value = result.value;
            
            form.appendChild(csrfToken);
            form.appendChild(rejectionReason);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function confirmCancel(workOrderId, nomorWO) {
    Swal.fire({
        title: 'Cancel Work Order',
        text: `Apakah Anda yakin ingin cancel Work Order "${nomorWO}"?`,
        icon: 'warning',
        input: 'textarea',
        inputLabel: 'Alasan Pembatalan',
        inputPlaceholder: 'Masukkan alasan pembatalan work order...',
        inputAttributes: {
            'aria-label': 'Alasan Pembatalan',
            'required': 'required'
        },
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Cancel!',
        cancelButtonText: 'Batal',
        inputValidator: (value) => {
            if (!value) {
                return 'Alasan pembatalan harus diisi!';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Create form and submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ url("work-order") }}/' + workOrderId + '/cancel';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const cancelledReason = document.createElement('input');
            cancelledReason.type = 'hidden';
            cancelledReason.name = 'cancelled_reason';
            cancelledReason.value = result.value;
            
            form.appendChild(csrfToken);
            form.appendChild(cancelledReason);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

</script>
@endpush 