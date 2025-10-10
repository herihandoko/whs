@extends('layouts.admin')

@section('title', 'Detail Order List')

@section('content')
<style>
    /* Compact table styling */
    .table-sm {
        font-size: 0.8rem;
    }

    .table-sm th,
    .table-sm td {
        padding: 0.4rem 0.5rem;
        vertical-align: middle;
    }

    .table-sm .badge {
        font-size: 0.7rem;
    }

    /* Ensure proper alignment for rowspan cells */
    .align-middle {
        vertical-align: middle !important;
    }

    /* Compact form styling */
    .form-control-sm {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
    }

    .form-label-sm {
        font-size: 0.8rem;
        margin-bottom: 0.2rem;
    }
</style>


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Detail Order List</h4>
                <div class="card-tools">
                    <a href="{{ route('order-list.index') }}" class="btn btn-warning">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                    <a href="{{ route('order-list.print', $orderList->id) }}" class="btn btn-info me-2" target="_blank">
                        <i class="fas fa-file-pdf"></i> Cetak PDF
                    </a>
                    <a href="{{ route('order-list.print-browser', $orderList->id) }}" class="btn btn-secondary me-2" target="_blank">
                        <i class="fas fa-print"></i> Print
                    </a>
                    @if($orderList->canBeRevised() && !$orderList->isExpired())
                    <a href="{{ route('order-list.revision-history', $orderList->id) }}" class="btn btn-info me-2">
                        <i class="fas fa-history"></i> History Revisi
                    </a>
                    @endif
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
                                <td width="30%"><strong>Nomor OL</strong></td>
                                <td width="5%">:</td>
                                <td>{{ $orderList->nomor_ol }}</td>
                            </tr>
                            <tr>
                                <td><strong>Unit Code</strong></td>
                                <td>:</td>
                                <td>{{ $orderList->unit_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Unit Name</strong></td>
                                <td>:</td>
                                <td>{{ $orderList->unit_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Serial Number</strong></td>
                                <td>:</td>
                                <td>{{ $orderList->serial_number }}</td>
                            </tr>
                            <tr>
                                <td><strong>Category</strong></td>
                                <td>:</td>
                                <td>
                                    <span class="badge rounded-pill {{ $orderList->category_badge_class }}">{{ $orderList->category_label }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Jenis Barang</strong></td>
                                <td>:</td>
                                <td>{{ $orderList->jenis_barang ?: '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%"><strong>Status</strong></td>
                                <td width="5%">:</td>
                                <td>
                                    <span class="badge rounded-pill {{ $orderList->status_badge_class }}">{{ $orderList->status_label }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal OL</strong></td>
                                <td>:</td>
                                <td>{{ $orderList->tanggal_ol ? $orderList->tanggal_ol->format('d/m/Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Masa Aktif</strong></td>
                                <td>:</td>
                                <td>{{ $orderList->masa_aktif ? $orderList->masa_aktif->format('d/m/Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Keterangan</strong></td>
                                <td>:</td>
                                <td>{{ $orderList->keterangan ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Created By</strong></td>
                                <td>:</td>
                                <td>{{ $orderList->creator ? $orderList->creator->name : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Created At</strong></td>
                                <td>:</td>
                                <td>{{ $orderList->created_at ? $orderList->created_at->format('d/m/Y H:i') : '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Revision</strong></td>
                                <td>:</td>
                                <td>
                                    <span class="badge rounded-pill {{ $orderList->revision_number == 0 ? 'bg-success' : 'bg-info' }}">
                                        {{ $orderList->revision_number == 0 ? 'Original' : "Revisi ke-{$orderList->revision_number}" }}
                                    </span>
                                    @if($orderList->canBeRevised() && !$orderList->isExpired())
                                        <a href="{{ route('order-list.revision-history', $orderList->id) }}" class="btn btn-sm btn-outline-info ms-2">
                                            <i class="fas fa-history"></i> Lihat History
                                        </a>
                                    @endif
                                </td>
                            </tr>
                            @if($orderList->revision_reason)
                            <tr>
                                <td><strong>Revision Reason</strong></td>
                                <td>:</td>
                                <td>
                                    <div class="alert alert-warning alert-sm mb-0">
                                        {{ $orderList->revision_reason }}
                                    </div>
                                </td>
                            </tr>
                            @endif

                            @if($orderList->cancelled_reason)
                            <tr>
                                <td><strong>Cancelled Reason</strong></td>
                                <td>:</td>
                                <td>
                                    <div class="alert alert-danger alert-sm mb-0">
                                        {{ $orderList->cancelled_reason }}
                                    </div>
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>

                <!-- Work Orders Section -->
                @if($orderList->workOrders->count() > 0)
                <div class="row mt-1">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Work Orders</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nomor WO</th>
                                                <th>Tanggal Periode</th>
                                                <th>Keperluan</th>
                                                <th>Requested By</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($orderList->workOrders as $index => $wo)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $wo->nomor_permohonan }}</td>
                                                <td>{{ $wo->tanggal_periode ? $wo->tanggal_periode->format('d/m/Y') : '-' }}</td>
                                                <td>{{ Str::limit($wo->keperluan, 50) }}</td>
                                                <td>{{ $wo->requested_by }}</td>
                                                <td>
                                                    <span class="badge rounded-pill {{ $wo->status_badge_class }}">{{ $wo->status_label }}</span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Items Section -->
                <div class="row mt-1">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Items</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm" style="font-size: 0.8rem;">
                                        <thead>
                                            <tr>
                                                <th style="width: 3%;">No</th>
                                                <th style="width: 12%;">Nomor Part</th>
                                                <th style="width: 20%;">Nama Part</th>
                                                <th style="width: 8%;">Satuan</th>
                                                <th style="width: 8%;">Jumlah Permintaan</th>
                                                <th style="width: 8%;">Qty PO</th>
                                                <th style="width: 8%;">Sisa</th>
                                                <th style="width: 8%;">Status</th>
                                                <th style="width: 15%;">Nomor PO</th>
                                                <th style="width: 12%;">Supplier</th>
                                                <th style="width: 8%;">Tanggal PO</th>
                                                <th style="width: 10%;">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                // Group items by nomor_part, satuan, nomor_po, supplier_name, and tanggal_po
                                                $groupedItems = [];
                                                $rowIndex = 1;

                                                foreach($orderList->details as $detail) {
                                                    $detailPoItems = $poItems->where('order_list_detail_id', $detail->id)->values();

                                                    if($detailPoItems->count() > 0) {
                                                        // Group PO items by nomor_po, supplier_name, and tanggal_po
                                                        $poGroups = $detailPoItems->groupBy(function($poItem) {
                                                            return $poItem->nomor_po . '|' . $poItem->supplier_name . '|' . ($poItem->tanggal_po ? $poItem->tanggal_po->format('Y-m-d') : 'null');
                                                        });

                                                        foreach($poGroups as $groupKey => $groupItems) {
                                                            $firstItem = $groupItems->first();
                                                            $totalQtyPo = $groupItems->sum('qty_po');

                                                            $groupedItems[] = [
                                                                'row_index' => $rowIndex++,
                                                                'nomor_part' => $detail->nomor_part,
                                                                'nama_part' => $detail->nama_part,
                                                                'satuan' => $detail->satuan ? $detail->satuan->nama_satuan : '-',
                                                                'jumlah_permintaan' => $detail->jumlah_permintaan,
                                                                'qty_po' => $totalQtyPo,
                                                                'remaining_qty' => $detail->remaining_qty,
                                                                'processing_status' => $detail->getProcessingStatus(),
                                                                'keterangan' => $detail->keterangan ?: '-',
                                                                'nomor_po' => $firstItem->nomor_po,
                                                                'supplier_name' => $firstItem->supplier_name,
                                                                'tanggal_po' => $firstItem->tanggal_po ? $firstItem->tanggal_po->format('d/m/Y') : '-',
                                                                'is_grouped' => true,
                                                                'group_count' => $groupItems->count()
                                                            ];
                                                        }
                                                    } else {
                                                        $groupedItems[] = [
                                                            'row_index' => $rowIndex++,
                                                            'nomor_part' => $detail->nomor_part,
                                                            'nama_part' => $detail->nama_part,
                                                            'satuan' => $detail->satuan ? $detail->satuan->nama_satuan : '-',
                                                            'jumlah_permintaan' => $detail->jumlah_permintaan,
                                                            'qty_po' => $detail->qty_po,
                                                            'remaining_qty' => $detail->remaining_qty,
                                                            'processing_status' => $detail->getProcessingStatus(),
                                                            'keterangan' => $detail->keterangan ?: '-',
                                                            'nomor_po' => '-',
                                                            'supplier_name' => '-',
                                                            'tanggal_po' => '-',
                                                            'is_grouped' => false,
                                                            'group_count' => 1
                                                        ];
                                                    }
                                                }
                                            @endphp

                                            @foreach($groupedItems as $item)
                                                <tr>
                                                    <td>{{ $item['row_index'] }}</td>
                                                    <td>{{ $item['nomor_part'] }}</td>
                                                    <td>{{ $item['nama_part'] }}</td>
                                                    <td>{{ $item['satuan'] }}</td>
                                                    <td>{{ $item['jumlah_permintaan'] }}</td>
                                                    <td>{{ $item['qty_po'] }}</td>
                                                    <td>{{ $item['remaining_qty'] }}</td>
                                                    <td>
                                                        <span class="badge rounded-pill {{ $item['processing_status']['badge_class'] }} me-1" title="{{ $item['processing_status']['title'] }}">{{ $item['processing_status']['status'] }}</span>
                                                    </td>
                                                    <td>
                                                        @if($item['nomor_po'] && $item['nomor_po'] != '-')
                                                            <a href="{{ route('purchase-order.view-from-ol', ['po' => $item['nomor_po']]) }}"
                                                               class="text-primary text-decoration-none"
                                                               target="_blank"
                                                               title="Lihat detail Purchase Order (View Only)">
                                                                {{ $item['nomor_po'] }}
                                                                <i class="fas fa-external-link-alt ms-1" style="font-size: 0.7em;"></i>
                                                            </a>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>{{ $item['supplier_name'] }}</td>
                                                    <td>{{ $item['tanggal_po'] }}</td>
                                                    <td>{{ $item['keterangan'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- Add PO Information Form -->
                @if(in_array($orderList->status, ['outstanding_po']))
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Tambah Informasi PO</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('order-list.add-po-info', $orderList->id) }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="mb-1">
                                                <label for="order_list_detail_id" class="form-label-sm">Item <span class="text-danger">*</span></label>
                                                <select class="form-control form-control-sm" name="order_list_detail_id" required>
                                                    <option value="">Pilih Item</option>
                                                    @foreach($orderList->details as $detail)
                                                        @if($detail->remaining_qty > 0)
                                                        <option value="{{ $detail->id }}">
                                                            {{ $detail->nomor_part }} - {{ $detail->nama_part }} (Sisa: {{ $detail->remaining_qty }})
                                                        </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-1">
                                                <label for="nomor_po" class="form-label-sm">Nomor PO <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" name="nomor_po" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-1">
                                                <label for="supplier_name" class="form-label-sm">Supplier <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm" name="supplier_name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-1">
                                                <label for="tanggal_po" class="form-label-sm">Tanggal PO</label>
                                                <input type="date" class="form-control form-control-sm" name="tanggal_po">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-1">
                                                <label for="qty_po" class="form-label-sm">Qty PO <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control form-control-sm" name="qty_po" min="1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-1">
                                                <label class="form-label-sm">&nbsp;</label>
                                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                                    <i class="fas fa-plus"></i> Tambah PO Info
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="d-flex justify-content-start">
                            @if(in_array($orderList->status, ['draft', 'revision', 'processed_to_po']))
                                @can('edit_order_list')
                                @php
                                    $processingStatus = $orderList->getProcessingStatus();
                                @endphp
                                @if($processingStatus['status'] !== 'Expired')
                                <a href="{{ route('order-list.edit', $orderList->id) }}" class="btn btn-warning me-2">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                @else
                                <button type="button" class="btn btn-warning me-2" onclick="showExpiredAlert()">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                @endif
                                @endcan
                            @endif

                            @if($orderList->status == 'draft')
                                @can('cancel_order_list')
                                @php
                                    $processingStatus = $orderList->getProcessingStatus();
                                @endphp
                                @if($processingStatus['status'] !== 'Expired')
                                <button type="button" class="btn btn-danger me-2" onclick="showCancelModal({{ $orderList->id }})">
                                    <i class="fas fa-times-circle"></i> Cancel
                                </button>
                                @else
                                <button type="button" class="btn btn-danger me-2" onclick="showExpiredAlert()">
                                    <i class="fas fa-times-circle"></i> Cancel
                                </button>
                                @endif
                                @endcan
                            @endif

                            @if($orderList->status == 'submitted')
                                @can('edit_order_list')
                                @php
                                    $processingStatus = $orderList->getProcessingStatus();
                                @endphp
                                @if($processingStatus['status'] !== 'Expired')
                                <button type="button" class="btn btn-warning me-2" onclick="showRevisionModal({{ $orderList->id }}, '{{ $orderList->nomor_ol }}')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                @else
                                <button type="button" class="btn btn-warning me-2" onclick="showExpiredAlert()">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                @endif
                                @endcan
                            @endif

                            @if($orderList->status == 'revision')
                                @can('edit_order_list')
                                @php
                                    $processingStatus = $orderList->getProcessingStatus();
                                @endphp
                                @if($processingStatus['status'] !== 'Expired')
                                <button type="button" class="btn btn-info me-2" onclick="confirmResubmitOrderList({{ $orderList->id }})">
                                    <i class="fas fa-paper-plane"></i> Submit Ulang
                                </button>
                                @else
                                <button type="button" class="btn btn-info me-2" onclick="showExpiredAlert()">
                                    <i class="fas fa-paper-plane"></i> Submit Ulang
                                </button>
                                @endif
                                @endcan
                            @endif

                            @if(in_array($orderList->status, ['revision', 'processed_to_po', 'outstanding_po']))
                                @can('close_order_list')
                                <button type="button" class="btn btn-success me-2" onclick="confirmCloseOrderList({{ $orderList->id }})">
                                    <i class="fas fa-lock"></i> Close
                                </button>
                                @endcan
                            @endif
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
                <h5 class="modal-title" id="cancelModalLabel">Cancel Order List</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="cancelForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-1">
                        <label for="cancelled_reason" class="form-label">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="cancelled_reason" name="cancelled_reason" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Cancel Order List</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
function showCancelModal(orderListId) {
    document.getElementById('cancelForm').action = '{{ url("order-list") }}/' + orderListId + '/cancel';
    document.getElementById('cancelled_reason').value = '';
    new bootstrap.Modal(document.getElementById('cancelModal')).show();
}

function showRevisionModal(orderListId, olNumber) {
    // Check revision eligibility first
    fetch('{{ url("order-list") }}/' + orderListId + '/check-revision-eligibility')
        .then(response => response.json())
        .then(data => {
            if (data.can_revise) {
                // Show confirmation dialog for editing
                Swal.fire({
                    title: 'Konfirmasi Edit',
                    text: 'Anda yakin ingin edit OL Number ' + olNumber + '?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Edit!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect to revision form like PO does
                        window.location.href = '{{ url("order-list") }}/' + orderListId + '/revision-form';
                    }
                });
            } else {
                // Show SweetAlert with error message for related PO/DO
                Swal.fire({
                    title: 'Tidak Dapat Diedit',
                    text: data.message,
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                title: 'Error',
                text: 'Terjadi kesalahan saat mengecek kelayakan edit.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
}

function showExpiredAlert() {
    Swal.fire({
        title: 'Tidak Dapat Diproses',
        text: 'Order List tidak bisa di edit atau di cancel karena OL sudah expired',
        icon: 'warning',
        confirmButtonText: 'OK'
    });
}

function confirmResubmitOrderList(orderListId) {
    Swal.fire({
        title: 'Konfirmasi Submit Ulang',
        text: 'Apakah Anda yakin ingin submit ulang Order List ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Submit Ulang!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '{{ url("order-list") }}/' + orderListId + '/submit';
        }
    });
}

function confirmCloseOrderList(orderListId) {
    Swal.fire({
        title: 'Konfirmasi Close',
        text: 'Apakah Anda yakin ingin close Order List ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Close!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '{{ url("order-list") }}/' + orderListId + '/close';
        }
    });
}
</script>
@endpush
