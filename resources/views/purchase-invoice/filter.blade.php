@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush
@push('styles')
<style>
.select2-container--default .select2-selection--single .select2-selection__arrow {
    display: none;
}
.select2-container--bootstrap-5 .select2-selection {
    min-height: 38px;
    border: 1px solid #dce7f1;
}
.select2-container--bootstrap-5 .select2-selection--single {
    padding: 0.375rem 0.75rem;
}
.select2-container--bootstrap-5 .select2-selection__rendered {
    padding-left: 0;
    line-height: 1.5;
}
.select2-container--bootstrap-5 .select2-selection__arrow {
    height: 36px;
    display: none;
}
</style>
@endpush

<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
        <a class="heading-elements-toggle"><i class="la la-ellipsis-h font-medium-3"></i></a>
        <div class="heading-elements">
            <ul class="list-inline mb-0">
                <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
            </ul>
        </div>
    </div>
    <div class="card-content collapse show">
        <div class="card-body">
            <form id="filter-form" method="GET" action="{{ route('purchase-invoice.index') }}">
                <div class="row">
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Nomor Invoice</label>
                        <input type="text" class="form-control" name="nomor_invoice" value="{{ request('nomor_invoice') }}" placeholder="Cari nomor invoice">
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Nomor PO</label>
                        <input type="text" class="form-control" name="nomor_po" value="{{ request('nomor_po') }}" placeholder="Cari nomor PO">
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Supplier</label>
                        <select name="supplier_id" class="form-control filter-select" id="supplier-filter">
                            <option value="">Cari Supplier...</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->nama_supplier }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control filter-select" id="status-filter">
                            <option value="">Cari Status...</option>
                            @foreach($statuses as $key => $status)
                                <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-control filter-select" id="priority-filter">
                            <option value="">Cari Priority...</option>
                            @foreach($priorities as $key => $priority)
                                <option value="{{ $key }}" {{ request('priority') == $key ? 'selected' : '' }}>
                                    {{ $priority }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Tanggal Invoice</label>
                        <input type="date" class="form-control" name="tanggal_invoice" value="{{ request('tanggal_invoice') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-1 d-flex align-items-left justify-content-left">
                        <button type="submit" class="btn btn-primary mr-1 me-1">
                            <i data-feather="search"></i> Filter
                        </button>
                        <a href="{{ route('purchase-invoice.index') }}" class="btn btn-warning">
                            <i data-feather="refresh-ccw"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery !== 'undefined') {
        jQuery('#supplier-filter').select2({
            theme: 'bootstrap-5',
            placeholder: 'Cari Supplier...',
            allowClear: true,
            width: '100%'
        });
        jQuery('#status-filter').select2({
            theme: 'bootstrap-5',
            placeholder: 'Cari Status...',
            allowClear: true,
            width: '100%'
        });
        jQuery('#priority-filter').select2({
            theme: 'bootstrap-5',
            placeholder: 'Cari Priority...',
            allowClear: true,
            width: '100%'
        });
    }
});
</script> 