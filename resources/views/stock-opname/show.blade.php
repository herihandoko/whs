@extends('layouts.admin')

@section('title', 'Detail Stock Opname')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="float-end">
                    @if($stockOpname->status === 'draft')
                        @can('edit_stock_opname')
                        <a href="{{ route('stock-opname.edit', $stockOpname->id) }}" class="btn btn-warning">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        @endcan

                        @if($stockOpname->canBeStarted())
                        <form action="{{ route('stock-opname.start', $stockOpname->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirmStart(event)">
                                <i class="fa fa-play"></i> Start
                            </button>
                        </form>
                        @endif
                    @endif

                    @if($stockOpname->status === 'in_progress')
                        @if($stockOpname->canBeCompleted())
                        <form action="{{ route('stock-opname.complete', $stockOpname->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirmComplete(event)">
                                <i class="fa fa-check"></i> Complete
                            </button>
                        </form>
                        @endif
                    @endif

                    @if(in_array($stockOpname->status, ['draft', 'in_progress']))
                        <form action="{{ route('stock-opname.cancel', $stockOpname->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-danger" onclick="return confirmCancel(event)">
                                <i class="fa fa-times"></i> Cancel
                            </button>
                        </form>
                    @endif

                    @if($stockOpname->status === 'completed' && !$stockOpname->approved_by)
                        @can('approve_stock_opname')
                        <form action="{{ route('stock-opname.approve', $stockOpname->id) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirmApprove(event)">
                                <i class="fa fa-check-circle"></i> Approve
                            </button>
                        </form>
                        @endcan
                    @endif

                    <a href="{{ route('stock-opname.print-browser', $stockOpname->id) }}" target="_blank" class="btn btn-info">
                        <i class="fa fa-print"></i> Print
                    </a>
                </div>
            </div>
        </div>

        <div class="content-body">
            <div class="row">
                <!-- Stock Opname Information -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Informasi Stock Opname</h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <td class="font-weight-bold">Nomor Opname:</td>
                                        <td>{{ $stockOpname->nomor_opname }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Title:</td>
                                        <td>{{ $stockOpname->title }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Status:</td>
                                        <td>
                                            <span class="badge {{ $stockOpname->status_badge_class }}">
                                                {{ $stockOpname->status_label }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Type:</td>
                                        <td>
                                            <span class="badge badge-info">{{ $stockOpname->type_label }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Lokasi:</td>
                                        <td>{{ $stockOpname->lokasi->lokasi_nama ?? '-' }}</td>
                                    </tr>
                                    @if($stockOpname->jenis_barang_id)
                                    <tr>
                                        <td class="font-weight-bold">Jenis Barang:</td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $stockOpname->jenisBarang->nama_jenis ?? 'Unknown' }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td class="font-weight-bold">Tanggal Opname:</td>
                                        <td>{{ $stockOpname->tanggal_opname ? $stockOpname->tanggal_opname->format('d/m/Y') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Tanggal Selesai:</td>
                                        <td>{{ $stockOpname->tanggal_selesai ? $stockOpname->tanggal_selesai->format('d/m/Y') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Created By:</td>
                                        <td>{{ $stockOpname->creator->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Approved By:</td>
                                        <td>{{ $stockOpname->approver->name ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold">Approved At:</td>
                                        <td>{{ $stockOpname->approved_at ? $stockOpname->approved_at->format('d/m/Y H:i') : '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress and Statistics -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Progress dan Statistik</h4>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <!-- Progress Bar -->
                                <div class="mb-3">
                                    <h6>Progress Stock Opname</h6>
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar bg-success" role="progressbar"
                                             style="width: {{ $stockOpname->getProgressPercentage() }}%"
                                             aria-valuenow="{{ $stockOpname->getProgressPercentage() }}"
                                             aria-valuemin="0" aria-valuemax="100">
                                            {{ $stockOpname->getProgressPercentage() }}%
                                        </div>
                                    </div>
                                    <small class="text-muted">
                                        {{ $stockOpname->getCountedItems() }} dari {{ $stockOpname->getTotalItems() }} items telah dihitung
                                    </small>
                                </div>

                                <!-- Statistics Cards -->
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card bg-primary text-white">
                                            <div class="card-body text-center">
                                                <h4>{{ $stockOpname->getTotalItems() }}</h4>
                                                <small>Total Items</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-success text-white">
                                            <div class="card-body text-center">
                                                <h4>{{ $stockOpname->getCountedItems() }}</h4>
                                                <small>Counted Items</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-warning text-white">
                                            <div class="card-body text-center">
                                                <h4>{{ $stockOpname->getVerifiedItems() }}</h4>
                                                <small>Verified Items</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-info text-white">
                                            <div class="card-body text-center">
                                                <h4>{{ $stockOpname->getTotalVariance() }}</h4>
                                                <small>Total Variance</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Description and Notes -->
                                @if($stockOpname->description || $stockOpname->notes)
                                <div class="mt-3">
                                    @if($stockOpname->description)
                                    <div class="mb-2">
                                        <h6>Description:</h6>
                                        <p class="text-muted">{{ $stockOpname->description }}</p>
                                    </div>
                                    @endif

                                    @if($stockOpname->notes)
                                    <div>
                                        <h6>Notes:</h6>
                                        <p class="text-muted">{{ $stockOpname->notes }}</p>
                                    </div>
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock Opname Details -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Detail Items</h4>
                            @if($stockOpname->status === 'in_progress')
                                <a class="heading-elements-toggle"><i class="la la-ellipsis-h font-medium-3"></i></a>
                                <div class="heading-elements">
                                    <ul class="list-inline mb-0">
                                        <li><a href="#" class="btn btn-sm btn-primary" onclick="addNewItem()">
                                            <i class="feather icon-plus"></i> Tambah Item
                                        </a></li>
                                    </ul>
                                </div>
                            @endif
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                @if($stockOpname->details->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Part Number</th>
                                                <th>Part Name</th>
                                                <th>System Qty</th>
                                                <th>Physical Qty</th>
                                                <th>Variance</th>
                                                <th>Adjusted Qty</th>
                                                <th>Unit</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($stockOpname->details as $index => $detail)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $detail->sparepart->nomor_part ?? '-' }}</td>
                                                <td>{{ $detail->sparepart->nama_part ?? '-' }}</td>
                                                <td class="text-right">{{ number_format($detail->system_quantity, 0) }}</td>
                                                <td class="text-right">
                                                    @if($stockOpname->status === 'in_progress' && $detail->status === 'pending')
                                                        <input type="number" class="form-control form-control-sm physical-qty-input"
                                                               data-detail-id="{{ $detail->id }}"
                                                               value="{{ $detail->physical_quantity }}"
                                                               min="0" step="0.01" style="width: 80px;">
                                                    @else
                                                        {{ number_format($detail->physical_quantity, 0) }}
                                                    @endif
                                                </td>
                                                <td class="text-right">
                                                    <span class="badge {{ $detail->variance_class }}">
                                                        {{ number_format($detail->variance, 0) }}
                                                    </span>
                                                </td>
                                                <td class="text-right">{{ number_format($detail->adjusted_quantity, 0) }}</td>
                                                <td>{{ $detail->unit }}</td>
                                                <td>
                                                    <span class="badge {{ $detail->status_badge_class }}">
                                                        {{ $detail->status_label }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        @if($stockOpname->status === 'in_progress')
                                                            @if($detail->status === 'pending')
                                                                <button type="button" class="btn btn-success btn-sm"
                                                                        onclick="markAsCounted({{ $detail->id }})"
                                                                        title="Mark as Counted">
                                                                    <i class="fa fa-check"></i>
                                                                </button>
                                                            @endif

                                                            @if($detail->status === 'counted' && $detail->variance != 0)
                                                                <button type="button" class="btn btn-warning btn-sm"
                                                                        onclick="applyAdjustment({{ $detail->id }})"
                                                                        title="Apply Adjustment">
                                                                    <i class="fa fa-edit"></i>
                                                                </button>
                                                            @endif

                                                            @if($detail->status === 'adjusted')
                                                                <button type="button" class="btn btn-info btn-sm"
                                                                        onclick="verifyDetail({{ $detail->id }})"
                                                                        title="Verify">
                                                                    <i class="fa fa-eye"></i>
                                                                </button>
                                                            @endif
                                                        @endif

                                                        <button type="button" class="btn btn-warning btn-sm"
                                                                onclick="showDetailNotes({{ $detail->id }})"
                                                                title="Notes">
                                                            <i class="fa fa-file-text"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @else
                                <div class="text-center py-4">
                                    <i class="feather icon-package" style="font-size: 48px; color: #ccc;"></i>
                                    <h5 class="mt-2">Belum ada items</h5>
                                    <p class="text-muted">Items akan muncul setelah Stock Opname dimulai.</p>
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

<!-- Modal for Adjustment -->
<div class="modal fade" id="adjustmentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Apply Adjustment</h5>
                <button type="button" class="close" onclick="closeModal('adjustmentModal')">
                    <span>&times;</span>
                </button>
            </div>
            <form id="adjustmentForm">
                <div class="modal-body">
                    <input type="hidden" id="detailId" name="detail_id">
                    <div class="form-group">
                        <label for="adjustedQuantity">Adjusted Quantity</label>
                        <input type="number" class="form-control" id="adjustedQuantity" name="adjusted_quantity"
                               min="0" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="adjustmentNotes">Notes</label>
                        <textarea class="form-control" id="adjustmentNotes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('adjustmentModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Apply Adjustment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Notes -->
<div class="modal fade" id="notesModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Item Notes</h5>
                <button type="button" class="close" onclick="closeModal('notesModal')">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="notesContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('notesModal')">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Add New Item -->
<div class="modal fade" id="addItemModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Item Baru</h5>
                <button type="button" class="close" onclick="closeModal('addItemModal')">
                    <span>&times;</span>
                </button>
            </div>
            <form id="addItemForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sparepartId">Pilih Sparepart <span class="text-danger">*</span></label>
                                <select class="form-control" id="sparepartId" name="sparepart_id" required>
                                    <option value="">-- Pilih Sparepart --</option>
                                    @foreach($availableSpareparts as $sparepart)
                                        <option value="{{ $sparepart->id }}"
                                                data-part-number="{{ $sparepart->nomor_part }}"
                                                data-part-name="{{ $sparepart->nama_part }}"
                                                data-unit="{{ $sparepart->unit }}"
                                                data-system-qty="{{ $sparepart->current_stock }}">
                                            {{ $sparepart->nomor_part }} - {{ $sparepart->nama_part }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="systemQuantity">System Quantity</label>
                                <input type="number" class="form-control" id="systemQuantity" name="system_quantity" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="physicalQuantity">Physical Quantity <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="physicalQuantity" name="physical_quantity"
                                       min="0" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="unit">Unit</label>
                                <input type="text" class="form-control" id="unit" name="unit" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="itemNotes">Notes</label>
                        <textarea class="form-control" id="itemNotes" name="notes" rows="3"
                                  placeholder="Tambahkan catatan untuk item ini (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addItemModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Tambah Item
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Show SweetAlert for session messages
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}'
        });
    @endif

    // Modal event handlers
    $('#adjustmentModal').on('hidden.bs.modal', function () {
        $('#adjustmentForm')[0].reset();
    });

    $('#notesModal').on('hidden.bs.modal', function () {
        $('#notesContent').html('');
    });

    $('#addItemModal').on('hidden.bs.modal', function () {
        $('#addItemForm')[0].reset();
        $('#systemQuantity').val('');
        $('#unit').val('');
    });

    // Handle sparepart selection change
    $('#sparepartId').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        const systemQty = selectedOption.data('system-qty');
        const unit = selectedOption.data('unit');

        $('#systemQuantity').val(systemQty || 0);
        $('#unit').val(unit || '');
        $('#physicalQuantity').val(systemQty || 0);
    });

    // Close modal when clicking outside or pressing ESC
    $(document).on('click', '.modal-backdrop', function() {
        $('.modal').modal('hide');
    });

    // Close modal with ESC key
    $(document).keyup(function(e) {
        if (e.key === "Escape") {
            $('.modal').modal('hide');
        }
    });

    // Auto-save physical quantity changes
    $('.physical-qty-input').on('change', function() {
        const detailId = $(this).data('detail-id');
        const physicalQty = $(this).val();

        $.ajax({
            url: '{{ route("stock-opname.update-physical-quantity", ":detail") }}'.replace(':detail', detailId),
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                physical_quantity: physicalQty
            },
            success: function(response) {
                if (response.success) {
                    // Update variance display
                    location.reload();
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Terjadi kesalahan saat menyimpan data', 'error');
            }
        });
    });
});

function markAsCounted(detailId) {
    Swal.fire({
        title: 'Mark as Counted?',
        text: 'Item ini akan ditandai sebagai telah dihitung',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("stock-opname.update-physical-quantity", ":detail") }}'.replace(':detail', detailId),
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    mark_as_counted: true
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Terjadi kesalahan', 'error');
                }
            });
        }
    });
}

function applyAdjustment(detailId) {
    $('#detailId').val(detailId);
    $('#adjustmentModal').modal('show');
}

function verifyDetail(detailId) {
    Swal.fire({
        title: 'Verify Item?',
        text: 'Item ini akan ditandai sebagai telah diverifikasi',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route("stock-opname.verify-detail", ":detail") }}'.replace(':detail', detailId),
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Terjadi kesalahan', 'error');
                }
            });
        }
    });
}

function showDetailNotes(detailId) {
    // This would typically fetch notes from the server
    $('#notesContent').html('<p>Loading notes...</p>');
    $('#notesModal').modal('show');

    // For now, just show a placeholder
    setTimeout(function() {
        $('#notesContent').html('<p class="text-muted">No notes available for this item.</p>');
    }, 500);
}

$('#adjustmentForm').on('submit', function(e) {
    e.preventDefault();

    const detailId = $('#detailId').val();
    const adjustedQuantity = $('#adjustedQuantity').val();
    const notes = $('#adjustmentNotes').val();

    $.ajax({
        url: '{{ route("stock-opname.apply-adjustment", ":detail") }}'.replace(':detail', detailId),
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            adjusted_quantity: adjustedQuantity,
            notes: notes
        },
        success: function(response) {
            if (response.success) {
                $('#adjustmentModal').modal('hide');
                location.reload();
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'Terjadi kesalahan saat apply adjustment', 'error');
        }
    });
});

$('#addItemForm').on('submit', function(e) {
    e.preventDefault();

    const formData = {
        _token: '{{ csrf_token() }}',
        sparepart_id: $('#sparepartId').val(),
        system_quantity: $('#systemQuantity').val(),
        physical_quantity: $('#physicalQuantity').val(),
        unit: $('#unit').val(),
        notes: $('#itemNotes').val()
    };

    // Show loading
    Swal.fire({
        title: 'Menambahkan Item...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: '{{ route("stock-opname.add-item", $stockOpname->id) }}',
        method: 'POST',
        data: formData,
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Item berhasil ditambahkan',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    $('#addItemModal').modal('hide');
                    location.reload();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function(xhr) {
            let errorMessage = 'Terjadi kesalahan saat menambahkan item';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }
            Swal.fire('Error', errorMessage, 'error');
        }
    });
});

function addNewItem() {
    $('#addItemModal').modal('show');
}

// Modal close functions
function closeAdjustmentModal() {
    $('#adjustmentModal').modal('hide');
    // Reset form
    $('#adjustmentForm')[0].reset();
}

function closeNotesModal() {
    $('#notesModal').modal('hide');
}

// Alternative close functions using jQuery
function closeModal(modalId) {
    console.log('Closing modal:', modalId);
    $('#' + modalId).modal('hide');
    // Reset form if it's adjustment modal
    if (modalId === 'adjustmentModal') {
        $('#adjustmentForm')[0].reset();
    }
    // Clear content if it's notes modal
    if (modalId === 'notesModal') {
        $('#notesContent').html('');
    }
    // Reset form if it's add item modal
    if (modalId === 'addItemModal') {
        $('#addItemForm')[0].reset();
        $('#systemQuantity').val('');
        $('#unit').val('');
    }
}

// SweetAlert confirmation functions
function confirmStart(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Mulai Stock Opname ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Mulai!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.closest('form').submit();
        }
    });
}

function confirmComplete(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Selesaikan Stock Opname ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Selesaikan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.closest('form').submit();
        }
    });
}

function confirmCancel(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Batalkan Stock Opname ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Batalkan!',
        cancelButtonText: 'Tidak'
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.closest('form').submit();
        }
    });
}

function confirmApprove(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Approve Stock Opname ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Approve!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.closest('form').submit();
        }
    });
}
</script>
@endpush
