{{--
    Partial: Form Feedback Supplier per Item Inquiry
    Usage: @include('inquiry.partials.supplier-feedback-form', ['inquiry' => $inquiry, 'supplier' => $supplier])
--}}
@php
    use App\Models\InquirySupplierFeedback;
    // Ambil semua feedback untuk inquiry, supplier, dan detail
    $feedbacks = InquirySupplierFeedback::where('inquiry_id', $inquiry->id)
        ->where('supplier_id', $supplier->id)
        ->get()
        ->groupBy('inquiry_detail_id');
@endphp

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i data-feather="check-circle" class="me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form method="POST" action="{{ route('inquiry.supplier-feedback', [$inquiry->id, $supplier->id]) }}">
    @csrf
    
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i data-feather="message-square" class="me-1"></i>
                        Feedback untuk {{ $supplier->nama_supplier }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-primary">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="25%">Sparepart</th>
                                    <th width="70%">Brand Feedback</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inquiry->details as $i => $detail)
                                <tr>
                                    <td class="text-center align-top">
                                        <span class="badge bg-primary">{{ $i+1 }}</span>
                                    </td>
                                    <td class="align-top">
                                        <div class="d-flex flex-column">
                                            <strong class="text-primary">{{ $detail->sparepart->nama_part ?? '-' }}</strong>
                                            <small class="text-muted">
                                                Qty: {{ $detail->qty }} {{ $detail->satuan->nama_satuan ?? '' }}
                                            </small>
                                        </div>
                                    </td>
                                    <td class="p-0">
                                        <div class="brand-feedback-container" data-detail-id="{{ $detail->id }}">
                                            <table class="table table-sm mb-0 brand-feedback-table" data-detail-id="{{ $detail->id }}">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th width="20%">Brand</th>
                                                        <th width="15%">Price</th>
                                                        <th width="10%">Stock</th>
                                                        <th width="10%">Weight</th>
                                                        <th width="20%">Location</th>
                                                        <th width="10%">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php $rows = $feedbacks[$detail->id] ?? collect([null]); @endphp
                                                    @foreach($rows as $j => $fb)
                                                    <tr class="brand-row">
                                                        <td>
                                                            <input type="text" 
                                                                   name="feedback[{{ $detail->id }}][{{ $j }}][brand]" 
                                                                   class="form-control form-control-sm" 
                                                                   value="{{ $fb->brand ?? '' }}" 
                                                                   placeholder="Nama brand..."
                                                                   required>
                                                        </td>
                                                        <td>
                                                            <div class="input-group input-group-sm">
                                                                <span class="input-group-text">Rp</span>
                                                                <input type="number" 
                                                                       name="feedback[{{ $detail->id }}][{{ $j }}][price]" 
                                                                       class="form-control" 
                                                                       value="{{ $fb->price ?? '' }}" 
                                                                       placeholder="0"
                                                                       required>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="number" 
                                                                   name="feedback[{{ $detail->id }}][{{ $j }}][stock]" 
                                                                   class="form-control form-control-sm" 
                                                                   value="{{ $fb->stock ?? '' }}" 
                                                                   placeholder="0"
                                                                   required>
                                                        </td>
                                                        <td>
                                                            <input type="number" 
                                                                   step="0.01" 
                                                                   name="feedback[{{ $detail->id }}][{{ $j }}][weight]" 
                                                                   class="form-control form-control-sm" 
                                                                   value="{{ $fb->weight ?? '' }}" 
                                                                   placeholder="0.00">
                                                        </td>
                                                        <td>
                                                            <input type="text" 
                                                                   name="feedback[{{ $detail->id }}][{{ $j }}][location]" 
                                                                   class="form-control form-control-sm" 
                                                                   value="{{ $fb->location ?? '' }}" 
                                                                   placeholder="Lokasi...">
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" 
                                                                    class="btn btn-outline-danger btn-sm btn-remove-brand" 
                                                                    title="Hapus Brand"
                                                                    data-bs-toggle="tooltip">
                                                                <i data-feather="trash-2" class="feather-sm"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <div class="mt-1 mb-1">
                                                <button type="button" 
                                                        class="btn btn-outline-primary btn-sm btn-add-brand" 
                                                        data-detail-id="{{ $detail->id }}">
                                                    <i data-feather="plus" class="feather-sm me-1"></i>
                                                    Tambah Brand
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-success">
                            <i data-feather="save" class="me-1"></i>
                            Submit Feedback
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Tambah brand row
    $('.btn-add-brand').on('click', function() {
        var detailId = $(this).data('detail-id');
        var table = $('.brand-feedback-table[data-detail-id="' + detailId + '"] tbody');
        var rowCount = table.find('tr').length;
        var newRow = `<tr class="brand-row">
            <td>
                <input type="text" 
                       name="feedback[${detailId}][${rowCount}][brand]" 
                       class="form-control form-control-sm" 
                       placeholder="Nama brand..."
                       required>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text">Rp</span>
                    <input type="number" 
                           name="feedback[${detailId}][${rowCount}][price]" 
                           class="form-control" 
                           placeholder="0"
                           required>
                </div>
            </td>
            <td>
                <input type="number" 
                       name="feedback[${detailId}][${rowCount}][stock]" 
                       class="form-control form-control-sm" 
                       placeholder="0"
                       required>
            </td>
            <td>
                <input type="number" 
                       step="0.01" 
                       name="feedback[${detailId}][${rowCount}][weight]" 
                       class="form-control form-control-sm" 
                       placeholder="0.00">
            </td>
            <td>
                <input type="text" 
                       name="feedback[${detailId}][${rowCount}][location]" 
                       class="form-control form-control-sm" 
                       placeholder="Lokasi...">
            </td>
            <td class="text-center">
                <button type="button" 
                        class="btn btn-outline-danger btn-sm btn-remove-brand" 
                        title="Hapus Brand"
                        data-bs-toggle="tooltip">
                    <i data-feather="trash-2" class="feather-sm"></i>
                </button>
            </td>
        </tr>`;
        table.append(newRow);
        
        // Reinitialize tooltips for new elements
        feather.replace();
        var newTooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        newTooltipTriggerList.forEach(function (tooltipTriggerEl) {
            if (!tooltipTriggerEl._tooltip) {
                new bootstrap.Tooltip(tooltipTriggerEl);
            }
        });
    });

    // Hapus brand row
    $(document).on('click', '.btn-remove-brand', function() {
        var table = $(this).closest('tbody');
        if (table.find('tr').length > 1) {
            $(this).closest('tr').fadeOut(300, function() {
                $(this).remove();
            });
        } else {
            // Jika hanya satu baris, kosongkan saja
            $(this).closest('tr').find('input').val('');
            $(this).closest('tr').find('input').first().focus();
        }
    });
});
</script>

<style>
.brand-feedback-container {
    border: 1px solid #e9ecef;
    border-radius: 0.375rem;
    overflow: hidden;
}

.brand-feedback-table {
    margin-bottom: 0 !important;
}

.brand-feedback-table th {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    font-size: 0.875rem;
    font-weight: 600;
}

.feather-sm {
    width: 14px;
    height: 14px;
}

.input-group-text {
    font-size: 0.875rem;
    background-color: #f8f9fa;
}
</style>
@endpush
