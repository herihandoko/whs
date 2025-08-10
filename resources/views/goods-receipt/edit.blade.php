@extends('layouts.admin')

@section('title', 'Edit Goods Receipt')

@push('css')
<style>
    /* Priority dropdown styling */
    #priority option.priority-normal {
        background-color: #e3f2fd;
        color: #1976d2;
        font-weight: 500;
    }
    
    #priority option.priority-urgent {
        background-color: #ffebee;
        color: #d32f2f;
        font-weight: 500;
    }
    
    #priority:focus {
        border-color: #7367f0;
        box-shadow: 0 0 0 0.2rem rgba(115, 103, 240, 0.25);
    }
    
    /* Priority badge styling */
    .priority-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .priority-badge.normal {
        background-color: #e3f2fd;
        color: #1976d2;
    }
    
    .priority-badge.urgent {
        background-color: #ffebee;
        color: #d32f2f;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Edit Goods Receipt - {{ $goodsReceipt->nomor_gr }}</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <a href="{{ route('goods-receipt.show', $goodsReceipt) }}" class="btn btn-warning">
                        <i data-feather="arrow-left"></i> Kembali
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
                        <i class="fas fa-exclamation-triangle"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('goods-receipt.update', $goodsReceipt) }}" method="POST" id="gr-form">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_debug" value="1">
                    
                    <!-- Workflow Information (Read-only) -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="info" class="me-1" style="width: 16px; height: 16px;"></i>
                                Informasi Sumber Goods Receipt
                            </h6>
                            <div class="alert alert-info">
                                @if($goodsReceipt->delivery_order_id)
                                    <strong>Sumber: Delivery Order</strong><br>
                                    <small>Delivery Order: {{ $goodsReceipt->deliveryOrder->nomor_do ?? 'N/A' }} - {{ $goodsReceipt->deliveryOrder->sendingLokasi->lokasi_nama ?? 'N/A' }} → {{ $goodsReceipt->deliveryOrder->receivingLokasi->lokasi_nama ?? 'N/A' }}</small>
                                @elseif($goodsReceipt->purchase_order_id)
                                    <strong>Sumber: Purchase Order</strong><br>
                                    <small>Purchase Order: {{ $goodsReceipt->purchaseOrder->nomor_po ?? 'N/A' }} - {{ $goodsReceipt->purchaseOrder->supplier_name ?? 'N/A' }}</small>
                                @else
                                    <strong>Sumber: Tidak diketahui</strong>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Header Information -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="file" class="me-1" style="width: 16px; height: 16px;"></i>
                                Informasi Goods Receipt
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nomor_gr" class="form-label">
                                            Nomor GR <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="nomor_gr" name="nomor_gr" value="{{ old('nomor_gr', $goodsReceipt->nomor_gr) }}" required readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tanggal_gr" class="form-label">
                                            Tanggal GR <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" class="form-control" id="tanggal_gr" name="tanggal_gr" value="{{ old('tanggal_gr', $goodsReceipt->tanggal_gr ? $goodsReceipt->tanggal_gr->format('Y-m-d') : '') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Source Information -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="database" class="me-1" style="width: 16px; height: 16px;"></i>
                                Informasi Sumber
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">
                                            @if($goodsReceipt->delivery_order_id)
                                                Delivery Order
                                            @else
                                                Purchase Order
                                            @endif
                                        </label>
                                        <input type="text" class="form-control" value="{{ $goodsReceipt->deliveryOrder->nomor_do ?? $goodsReceipt->purchaseOrder->nomor_po ?? '-' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="supplier_id" class="form-label">
                                            Supplier <span class="text-danger" id="supplier_required">{{ $goodsReceipt->purchase_order_id ? '*' : '' }}</span>
                                        </label>
                                        <select class="form-control select2" id="supplier_id" name="supplier_id" {{ $goodsReceipt->purchase_order_id ? 'required' : '' }}>
                                            <option value="">Pilih Supplier</option>
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}" {{ old('supplier_id', $goodsReceipt->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                                    {{ $supplier->nama_supplier }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted" id="supplier_note">
                                            @if($goodsReceipt->delivery_order_id)
                                                *Tidak diperlukan untuk GR dari Delivery Order
                                            @else
                                                *Hanya diperlukan untuk GR dari Purchase Order
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tanggal & Priority -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="calendar" class="me-1" style="width: 16px; height: 16px;"></i>
                                Tanggal & Priority
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="priority" class="form-label">
                                            Priority <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control" id="priority" name="priority" required>
                                            <option value="">Pilih Priority</option>
                                            <option value="normal" class="priority-normal" {{ old('priority', $goodsReceipt->priority) == 'normal' ? 'selected' : '' }}>
                                                📋 Normal
                                            </option>
                                            <option value="urgent" class="priority-urgent" {{ old('priority', $goodsReceipt->priority) == 'urgent' ? 'selected' : '' }}>
                                                🚨 Urgent
                                            </option>
                                        </select>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> Pilih prioritas berdasarkan urgensi kebutuhan
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tanggal_gr" class="form-label">
                                            Tanggal GR <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" class="form-control" id="tanggal_gr" name="tanggal_gr" value="{{ old('tanggal_gr', $goodsReceipt->tanggal_gr ? $goodsReceipt->tanggal_gr->format('Y-m-d') : '') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan & Remarks -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="edit-3" class="me-1" style="width: 16px; height: 16px;"></i>
                                Keterangan & Remarks
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="keterangan" class="form-label">
                                            Keterangan
                                        </label>
                                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Keterangan tambahan">{{ old('keterangan', $goodsReceipt->keterangan) }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="remarks" class="form-label">
                                            Remarks
                                        </label>
                                        <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Catatan khusus">{{ old('remarks', $goodsReceipt->remarks) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="list" class="me-1" style="width: 16px; height: 16px;"></i>
                                Detail Items dari {{ $goodsReceipt->delivery_order_id ? 'Delivery Order' : 'Purchase Order' }}
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="items-table">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="15%">Nomor Part</th>
                                            <th width="25%">Nama Part</th>
                                            <th width="10%">Merek</th>
                                            <th width="8%">Satuan</th>
                                            <th width="10%">Qty Ordered</th>
                                            <th width="10%">Qty Received</th>
                                            <th width="10%">Qty Accepted</th>
                                            <th width="7%">Unit Price</th>
                                            <th width="10%">Total Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($goodsReceipt->details as $index => $detail)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>{{ $detail->nomor_part }}</td>
                                            <td>{{ $detail->nama_part }}</td>
                                            <td>{{ $detail->nama_merek }}</td>
                                            <td>{{ $detail->satuan ? $detail->satuan->nama_satuan : '-' }}</td>
                                            <td class="text-center">{{ number_format($detail->qty_ordered, 0) }}</td>
                                            <td class="text-center">
                                                <input type="number" class="form-control form-control-sm text-center" 
                                                       name="details[{{ $detail->id }}][qty_received]" 
                                                       value="{{ old('details.' . $detail->id . '.qty_received', $detail->qty_received) }}" 
                                                       min="0" max="{{ $detail->qty_ordered }}" step="1">
                                            </td>
                                            <td class="text-center">
                                                <input type="number" class="form-control form-control-sm text-center" 
                                                       name="details[{{ $detail->id }}][qty_accepted]" 
                                                       value="{{ old('details.' . $detail->id . '.qty_accepted', $detail->qty_accepted) }}" 
                                                       min="0" max="{{ $detail->qty_ordered }}" step="1">
                                            </td>
                                            <td class="text-end">{{ number_format($detail->unit_price, 0) }}</td>
                                            <td class="text-end">{{ number_format($detail->total_price, 0) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Remarks -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea class="form-control" id="remarks" name="remarks" rows="3">{{ old('remarks', $goodsReceipt->remarks) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-left">
                                <button type="submit" name="action_type" value="update" class="btn btn-secondary me-2">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                                <button type="submit" name="action_type" value="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i> Submit Goods Receipt
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Select2
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: function() {
                return $(this).data('placeholder') || 'Pilih opsi...';
            }
        });

        // Form validation with SweetAlert2
        $('#gr-form').on('submit', function(e) {
            console.log('Form submitting...');
            console.log('Form data:', $(this).serialize());
            
            // Get the clicked button
            var actionType = e.submitter ? e.submitter.value : 'update';
            console.log('Action type:', actionType);
            
            // Check if all required fields are filled
            var requiredFields = $(this).find('[required]');
            var missingFields = [];
            
            requiredFields.each(function() {
                if (!$(this).val()) {
                    missingFields.push($(this).attr('name'));
                }
            });
            
            if (missingFields.length > 0) {
                console.error('Missing required fields:', missingFields);
                Swal.fire({
                    title: 'Error Validasi!',
                    text: 'Mohon lengkapi field yang wajib diisi: ' + missingFields.join(', '),
                    icon: 'error',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
                e.preventDefault();
                return false;
            }
            
            // Show confirmation based on action type
            if (actionType === 'submit') {
                e.preventDefault();
                Swal.fire({
                    title: 'Konfirmasi Submit',
                    text: 'Apakah Anda yakin ingin submit Goods Receipt ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Submit!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading state
                        $('button[name="action_type"][value="submit"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Submitting...');
                        // Submit form
                        $('#gr-form')[0].submit();
                    }
                });
                return false;
            } else {
                // Show loading state for update
                $('button[name="action_type"][value="update"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
            }
            
            console.log('Form validation passed, submitting...');
        });

        // Priority selection handler
        $('#priority').change(function() {
            var selectedPriority = $(this).val();
            var $priorityContainer = $(this).closest('.mb-3');
            
            // Remove existing badge
            $priorityContainer.find('.priority-display').remove();
            
            if (selectedPriority) {
                var badgeClass = selectedPriority === 'urgent' ? 'urgent' : 'normal';
                var badgeText = selectedPriority === 'urgent' ? '🚨 Urgent' : '📋 Normal';
                
                var $badge = $('<div class="priority-display mt-2">' +
                    '<span class="priority-badge ' + badgeClass + '">' + badgeText + '</span>' +
                '</div>');
                
                $priorityContainer.append($badge);
            }
        });

        // Display SweetAlert2 for backend errors and success messages
        @if($errors->any())
            Swal.fire({
                title: 'Error Validasi!',
                html: `
                    <div class="text-left">
                        <p>Mohon perbaiki error berikut:</p>
                        <ul class="text-left">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                `,
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        @endif

        @if(session('success'))
            Swal.fire({
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                icon: 'success',
                confirmButtonColor: '#28a745',
                confirmButtonText: 'OK'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                title: 'Error!',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        @endif

        // Show priority badge on page load if priority is already selected
        $(document).ready(function() {
            var currentPriority = $('#priority').val();
            
            // Handle supplier field based on GR source
            var grSource = '{{ $goodsReceipt->delivery_order_id ? "do" : "po" }}';
            if (grSource === 'do') {
                $('#supplier_id').prop('required', false);
                $('#supplier_required').hide();
                $('#supplier_note').text('*Tidak diperlukan untuk GR dari Delivery Order');
            } else {
                $('#supplier_id').prop('required', true);
                $('#supplier_required').show();
                $('#supplier_note').text('*Hanya diperlukan untuk GR dari Purchase Order');
            }
            if (currentPriority) {
                $('#priority').trigger('change');
            }
        });
        

    });
</script>
@endpush 