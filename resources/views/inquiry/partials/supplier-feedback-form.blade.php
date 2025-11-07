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
                                                        <th width="18%">Brand</th>
                                                        <th width="15%">Price</th>
                                                        <th width="10%">Stock</th>
                                                        <th width="10%">Weight</th>
                                                        <th width="12%">Satuan</th>
                                                        <th width="15%">Location</th>
                                                        <th width="10%">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                        // Tampilkan feedback yang sudah ada, atau 1 row kosong jika belum ada
                                                        $existingFeedbacks = $feedbacks[$detail->id] ?? collect();
                                                        $rows = $existingFeedbacks->count() > 0 ? $existingFeedbacks : collect([null]);
                                                    @endphp
                                                    @foreach($rows as $j => $fb)
                                                    <tr class="brand-row">
                                                        <td>
                                                            <input type="text"
                                                                   name="feedback[{{ $detail->id }}][{{ $j }}][brand]"
                                                                   class="form-control form-control-sm"
                                                                   value="{{ $fb->brand ?? '' }}"
                                                                   placeholder="Nama brand...">
                                                        </td>
                                                        <td>
                                                            <div class="input-group input-group-sm">
                                                                <span class="input-group-text">Rp</span>
                                                                <input type="text"
                                                                       name="feedback[{{ $detail->id }}][{{ $j }}][price]"
                                                                       class="form-control number-format"
                                                                       value="{{ $fb && $fb->price ? number_format($fb->price, 0, ',', '.') : '' }}"
                                                                       placeholder="0">
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <input type="text"
                                                                   name="feedback[{{ $detail->id }}][{{ $j }}][stock]"
                                                                   class="form-control form-control-sm number-format"
                                                                   value="{{ $fb && $fb->stock ? number_format($fb->stock, 0, ',', '.') : '' }}"
                                                                   placeholder="0">
                                                        </td>
                                                        <td>
                                                            <input type="text"
                                                                   name="feedback[{{ $detail->id }}][{{ $j }}][weight]"
                                                                   class="form-control form-control-sm number-format"
                                                                   value="{{ $fb && $fb->weight ? number_format($fb->weight, 2, ',', '.') : '' }}"
                                                                   placeholder="0,00">
                                                        </td>
                                                        <td>
                                                            <input type="text"
                                                                   name="feedback[{{ $detail->id }}][{{ $j }}][satuan]"
                                                                   class="form-control form-control-sm"
                                                                   value="{{ $fb ? $fb->satuan : '' }}"
                                                                   placeholder="PCS, KG, etc...">
                                                        </td>
                                                        <td>
                                                            <input type="text"
                                                                   name="feedback[{{ $detail->id }}][{{ $j }}][location]"
                                                                   class="form-control form-control-sm"
                                                                   value="{{ $fb ? $fb->location : '' }}"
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
                                            <div class="mt-1 mb-1 ms-1">
                                                <button type="button"
                                                        class="btn btn-outline-primary btn-sm btn-add-brand"
                                                        data-detail-id="{{ $detail->id }}">
                                                    <i data-feather="plus" class="feather-sm"></i>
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
// Script hanya dijalankan sekali untuk semua supplier feedback forms
if (typeof window.supplierFeedbackInitialized === 'undefined') {
    window.supplierFeedbackInitialized = true;
<<<<<<< HEAD

    console.log('=== SUPPLIER FEEDBACK SCRIPT LOADED (ONCE) ===');

=======

    // console.log('=== SUPPLIER FEEDBACK SCRIPT LOADED (ONCE) ===');

>>>>>>> main-heros
    $(document).ready(function() {
        // console.log('=== DOCUMENT READY ===');
        // Flag untuk mencegah multiple execution
        var isAddingRow = false;

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Format number function
        function formatNumber(input, decimals = 0) {
            let value = input.value.replace(/[^\d,]/g, '').replace(',', '.');
            if (value === '') return;

            let num = parseFloat(value);
            if (isNaN(num)) return;

            if (decimals === 0) {
                input.value = num.toLocaleString('id-ID');
            } else {
                input.value = num.toLocaleString('id-ID', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                });
            }
        }

        // Format number on input
        $(document).on('input', '.number-format', function() {
            let decimals = 0;
            if ($(this).attr('name').includes('[weight]')) {
                decimals = 2;
            }
            formatNumber(this, decimals);
        });

        // Format number on focus
        $(document).on('focus', '.number-format', function() {
            let value = $(this).val().replace(/\./g, '').replace(',', '.');
            $(this).val(value);
        });

        // Format number on blur
        $(document).on('blur', '.number-format', function() {
            let decimals = 0;
            if ($(this).attr('name').includes('[weight]')) {
                decimals = 2;
            }
            formatNumber(this, decimals);
        });

        // Tambah brand row - event handler yang spesifik per supplier
        $(document).off('click', '.btn-add-brand').on('click', '.btn-add-brand', function(e) {
            e.preventDefault();
            e.stopPropagation();
<<<<<<< HEAD

            console.log('=== ADD BRAND CLICKED ===');
            console.log('Event target:', e.target);
            console.log('Current target:', e.currentTarget);
            console.log('Button element:', this);

=======

            // console.log('=== ADD BRAND CLICKED ===');
            // console.log('Event target:', e.target);
            // console.log('Current target:', e.currentTarget);
            // console.log('Button element:', this);

>>>>>>> main-heros
            // Mencegah multiple execution
            if (isAddingRow) {
                // console.log('Already adding row, skipping...');
                return;
            }

            isAddingRow = true;

            var detailId = $(this).data('detail-id');
            var clickedButton = $(this);
            var supplierContainer = clickedButton.closest('.brand-feedback-container');
            var table = supplierContainer.find('.brand-feedback-table[data-detail-id="' + detailId + '"] tbody');
            var rowCount = table.find('tr').length;
<<<<<<< HEAD

            console.log('Adding brand row for detail:', detailId, 'current rows:', rowCount);
            console.log('Supplier container:', supplierContainer);

=======

            // console.log('Adding brand row for detail:', detailId, 'current rows:', rowCount);
            // console.log('Supplier container:', supplierContainer);

>>>>>>> main-heros
            // Pastikan hanya menambahkan 1 row
            if (rowCount >= 10) {
                alert('Maksimal 10 brand per item');
                isAddingRow = false;
                return;
            }

            var newRow = `<tr class="brand-row">
                <td>
                    <input type="text"
                           name="feedback[${detailId}][${rowCount}][brand]"
                           class="form-control form-control-sm"
                           placeholder="Nama brand...">
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">Rp</span>
                        <input type="text"
                               name="feedback[${detailId}][${rowCount}][price]"
                               class="form-control number-format"
                               placeholder="0">
                    </div>
                </td>
                <td>
                    <input type="text"
                           name="feedback[${detailId}][${rowCount}][stock]"
                           class="form-control form-control-sm number-format"
                           placeholder="0">
                </td>
                <td>
                    <input type="text"
                           name="feedback[${detailId}][${rowCount}][weight]"
                           class="form-control form-control-sm number-format"
                           placeholder="0,00">
                </td>
                <td>
                    <input type="text"
                           name="feedback[${detailId}][${rowCount}][satuan]"
                           class="form-control form-control-sm"
                           placeholder="PCS, KG, etc...">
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

            // Reset flag setelah selesai
            setTimeout(function() {
                isAddingRow = false;
            }, 100);
        });

        // Hapus brand row - event handler yang spesifik per supplier
        $(document).on('click', '.btn-remove-brand', function() {
            var clickedButton = $(this);
            var supplierContainer = clickedButton.closest('.brand-feedback-container');
            var table = supplierContainer.find('tbody');

            // console.log('=== REMOVE BRAND CLICKED ===');
            // console.log('Supplier container:', supplierContainer);
            // console.log('Table rows:', table.find('tr').length);

            if (table.find('tr').length > 1) {
                clickedButton.closest('tr').fadeOut(300, function() {
                    $(this).remove();
                });
            } else {
                // Jika hanya satu baris, kosongkan saja
                clickedButton.closest('tr').find('input').val('');
                clickedButton.closest('tr').find('input').first().focus();
            }
        });

        // Convert number format before submit
        $('form').on('submit', function(e) {
            // Convert all number-format inputs to pure numbers
            $('.number-format').each(function() {
                let value = $(this).val();
                if (value) {
                    // Remove all dots and replace comma with dot for decimal
                    let cleanValue = value.replace(/\./g, '').replace(',', '.');
                    $(this).val(cleanValue);
                }
            });
        });
    });
}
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
    font-size: 0.874rem;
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
