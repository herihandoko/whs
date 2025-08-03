@extends('layouts.admin')

@section('title', 'Order List')

@section('content')
<div class="row">
    <div class="col-12">
        @include('order-list.filter')
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Order List</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        @can('view_order_list')
                        <a href="{{ route('order-list.dashboard') }}" class="dt-button btn btn-info me-1">
                            <span>
                                <i data-feather="bar-chart-2"></i> Dashboard
                            </span>
                        </a>
                        @endcan
                        @can('create_order_list')
                        <a href="{{ route('order-list.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Buat Order List
                            </span>
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <br/>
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

                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor OL</th>
                                <th>Unit Code</th>
                                <th>Unit Name</th>
                                <th>Serial Number</th>
                                <th>Category</th>
                                <th>Processing Status</th>
                                <th>Status</th>
                                <th>Tanggal OL</th>
                                <th>Masa Aktif</th>
                                <th>Total Items</th>
                                <th>Created At</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orderLists as $orderList)
                            <tr>
                                <td>{{ $loop->iteration + $orderLists->firstItem() - 1 }}</td>
                                <td>{{ $orderList->nomor_ol }}</td>
                                <td>{{ $orderList->unit_code }}</td>
                                <td>{{ $orderList->unit_name }}</td>
                                <td>{{ $orderList->serial_number }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $orderList->category_badge_class }} me-1">{{ $orderList->category_label }}</span>
                                </td>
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
                                                $processingStatus = 'Fully Processed';
                                                $badgeClass = 'bg-success';
                                                $title = 'Order List sudah diproses menjadi DO dan GR';
                                            } else {
                                                $processingStatus = 'Processed to DO';
                                                $badgeClass = 'bg-info';
                                                $title = 'Order List sudah diproses menjadi DO';
                                            }
                                        } else {
                                            // For PO workflow, use quantity-based logic
                                            $totalItems = $orderList->details->count();
                                            $fullyProcessed = 0;
                                            $partiallyProcessed = 0;
                                            
                                            foreach($orderList->details as $detail) {
                                                $qtyPo = $detail->qty_po ?? 0;
                                                $qtyRequested = $detail->jumlah_permintaan;
                                                
                                                if($qtyPo >= $qtyRequested) {
                                                    $fullyProcessed++;
                                                } elseif($qtyPo > 0) {
                                                    $partiallyProcessed++;
                                                }
                                            }
                                            
                                            $notProcessed = $totalItems - $fullyProcessed - $partiallyProcessed;
                                            
                                            if($fullyProcessed == $totalItems) {
                                                $processingStatus = 'Fully Processed';
                                                $badgeClass = 'bg-success';
                                                $title = 'Semua items sudah diproses via PO';
                                            } elseif($fullyProcessed > 0 || $partiallyProcessed > 0) {
                                                $processingStatus = 'Partially Processed';
                                                $badgeClass = 'bg-warning';
                                                $title = "$fullyProcessed fully, $partiallyProcessed partial, $notProcessed not processed via PO";
                                            } else {
                                                $processingStatus = 'Not Processed';
                                                $badgeClass = 'bg-secondary';
                                                $title = 'Belum ada items yang diproses';
                                            }
                                        }
                                    @endphp
                                    <span class="badge {{ $badgeClass }}" title="{{ $title }}">{{ $processingStatus }}</span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $orderList->status_badge_class }} me-1">{{ $orderList->status_label }}</span>
                                </td>
                                <td>{{ $orderList->tanggal_ol ? $orderList->tanggal_ol->format('d/m/Y') : '-' }}</td>
                                <td>{{ $orderList->masa_aktif ? $orderList->masa_aktif->format('d/m/Y') : '-' }}</td>
                                <td>{{ $orderList->details_count ?? 0 }}</td>
                                <td>{{ $orderList->created_at ? $orderList->created_at->format('d/m/Y H:i') : '-' }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('view_order_list')
                                            <a class="dropdown-item" href="{{ route('order-list.show', $orderList->id) }}">
                                                <i data-feather="eye" class="me-50"></i>
                                                <span>View</span>
                                            </a>
                                            @endcan

                                            <a class="dropdown-item" href="{{ route('order-list.print', $orderList->id) }}" target="_blank">
                                                <i data-feather="file-text" class="me-50"></i>
                                                <span>Cetak PDF</span>
                                            </a>
                                            
                                            <a class="dropdown-item" href="{{ route('order-list.print-browser', $orderList->id) }}" target="_blank">
                                                <i data-feather="printer" class="me-50"></i>
                                                <span>Print</span>
                                            </a>

                                            @if(in_array($orderList->status, ['draft', 'processed_to_po']))
                                                @can('edit_order_list')
                                                <a class="dropdown-item" href="{{ route('order-list.edit', $orderList->id) }}">
                                                    <i data-feather="edit-2" class="me-50"></i>
                                                    <span>Edit</span>
                                                </a>
                                                @endcan
                                            @endif
                                            
                                            @if($orderList->status == 'draft')
                                                @can('submit_order_list')
                                                <a class="dropdown-item" href="{{ route('order-list.submit', $orderList->id) }}" onclick="return confirm('Apakah Anda yakin ingin submit Order List ini ke HO?')">
                                                    <i data-feather="send" class="me-50"></i>
                                                    <span>Submit ke HO</span>
                                                </a>
                                                @endcan
                                                @can('cancel_order_list')
                                                <a class="dropdown-item" href="#" onclick="showCancelModal({{ $orderList->id }})">
                                                    <i data-feather="x-circle" class="me-50"></i>
                                                    <span>Cancel</span>
                                                </a>
                                                @endcan
                                            @endif

                                            @if(in_array($orderList->status, ['processed_to_po', 'outstanding_po']))
                                                @can('close_order_list')
                                                <a class="dropdown-item" href="{{ route('order-list.close', $orderList->id) }}" onclick="return confirm('Apakah Anda yakin ingin close Order List ini?')">
                                                    <i data-feather="lock" class="me-50"></i>
                                                    <span>Close</span>
                                                </a>
                                                @endcan
                                            @endif

                                            @if($orderList->status == 'draft')
                                                @can('delete_order_list')
                                                <form action="{{ route('order-list.destroy', $orderList->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin menghapus Order List ini?')">
                                                        <i data-feather="trash" class="me-50"></i>
                                                        <span>Delete</span>
                                                    </button>
                                                </form>
                                                @endcan
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="13" class="text-center">Data tidak ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $orderLists->appends(request()->query())->links() }}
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
                    <div class="mb-3">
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
