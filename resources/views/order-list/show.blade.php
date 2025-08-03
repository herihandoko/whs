@extends('layouts.admin')

@section('title', 'Detail Order List')

@section('content')


<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Detail Order List</h4>
                <div class="card-tools">
                    <a href="{{ route('order-list.index') }}" class="btn btn-warning">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                    <a href="{{ route('order-list.print', $orderList->id) }}" class="btn btn-info me-2" target="_blank">
                        <i data-feather="file-text"></i> Cetak PDF
                    </a>
                    <a href="{{ route('order-list.print-browser', $orderList->id) }}" class="btn btn-secondary me-2" target="_blank">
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
                        </table>
                    </div>
                </div>

                <!-- Work Orders Section -->
                @if($orderList->workOrders->count() > 0)
                <div class="row mt-3">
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
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Items</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nomor Part</th>
                                                <th>Nama Part</th>
                                                <th>Satuan</th>
                                                <th>Jumlah Permintaan</th>
                                                <th>Qty PO</th>
                                                <th>Sisa</th>
                                                <th>Status</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($orderList->details as $index => $detail)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $detail->nomor_part }}</td>
                                                <td>{{ $detail->nama_part }}</td>
                                                <td>{{ $detail->satuan ? $detail->satuan->nama_satuan : '-' }}</td>
                                                <td>{{ $detail->jumlah_permintaan }}</td>
                                                <td>{{ $detail->qty_po }}</td>
                                                <td>{{ $detail->remaining_qty }}</td>
                                                <td>
                                                    @php
                                                        // Check if this OL has been processed via DO workflow
                                                        $hasDO = \App\Models\DeliveryOrder::where('order_list_id', $orderList->id)->exists();
                                                        $hasGR = false;
                                                        if ($hasDO) {
                                                            $do = \App\Models\DeliveryOrder::where('order_list_id', $orderList->id)->first();
                                                            $hasGR = \App\Models\GoodsReceipt::where('delivery_order_id', $do->id)->exists();
                                                        }
                                                        
                                                        // For DO workflow, use status-based logic
                                                        if ($hasDO) {
                                                            if ($hasGR) {
                                                                $status = 'Fully Processed';
                                                                $badgeClass = 'bg-light-success';
                                                            } else {
                                                                $status = 'Processed to DO';
                                                                $badgeClass = 'bg-light-info';
                                                            }
                                                        } else {
                                                            // For PO workflow, use quantity-based logic
                                                            if($detail->isFullyProcessed()) {
                                                                $status = 'Fully Processed';
                                                                $badgeClass = 'bg-light-success';
                                                            } elseif($detail->isPartiallyProcessed()) {
                                                                $status = 'Partially Processed';
                                                                $badgeClass = 'bg-light-warning';
                                                            } else {
                                                                $status = 'Not Processed';
                                                                $badgeClass = 'bg-light-secondary';
                                                            }
                                                        }
                                                    @endphp
                                                    <span class="badge rounded-pill {{ $badgeClass }} me-1">{{ $status }}</span>
                                                </td>
                                                <td>{{ $detail->keterangan ?: '-' }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PO Information Section -->
                @if($poItems->count() > 0)
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">PO Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nomor Part</th>
                                                <th>Nama Part</th>
                                                <th>Nomor PO</th>
                                                <th>Supplier</th>
                                                <th>Qty PO</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($poItems as $index => $poItem)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $poItem->orderListDetail->nomor_part }}</td>
                                                <td>{{ $poItem->orderListDetail->nama_part }}</td>
                                                <td>{{ $poItem->nomor_po }}</td>
                                                <td>{{ $poItem->supplier_name }}</td>
                                                <td>{{ $poItem->qty_po }}</td>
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
                                        <div class="col-md-3">
                                            <div class="mb-1">
                                                <label for="order_list_detail_id" class="form-label">Item <span class="text-danger">*</span></label>
                                                <select class="form-control" name="order_list_detail_id" required>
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
                                        <div class="col-md-3">
                                            <div class="mb-1">
                                                <label for="nomor_po" class="form-label">Nomor PO <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="nomor_po" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-1">
                                                <label for="supplier_name" class="form-label">Supplier <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="supplier_name" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="mb-1">
                                                <label for="qty_po" class="form-label">Qty PO <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" name="qty_po" min="1" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary">
                                                <i data-feather="plus"></i> Tambah PO Info
                                            </button>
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
                            @if(in_array($orderList->status, ['draft', 'processed_to_po']))
                                @can('edit_order_list')
                                <a href="{{ route('order-list.edit', $orderList->id) }}" class="btn btn-warning me-2">
                                    <i data-feather="edit"></i> Edit
                                </a>
                                @endcan
                            @endif
                            
                            @if($orderList->status == 'draft')
                                @can('cancel_order_list')
                                <button type="button" class="btn btn-danger me-2" onclick="showCancelModal({{ $orderList->id }})">
                                    <i data-feather="x-circle"></i> Cancel
                                </button>
                                @endcan
                            @endif
                            
                            @if(in_array($orderList->status, ['processed_to_po', 'outstanding_po']))
                                @can('close_order_list')
                                <a href="{{ route('order-list.close', $orderList->id) }}" class="btn btn-success me-2" onclick="return confirm('Apakah Anda yakin ingin close Order List ini?')">
                                    <i data-feather="lock"></i> Close
                                </a>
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


</script>
@endpush 