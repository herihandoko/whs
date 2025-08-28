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
            <form id="filter-form" method="GET" action="{{ route('delivery-order.index') }}">
                <div class="row">
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Nomor DO</label>
                        <input type="text" class="form-control" name="nomor_do" value="{{ request('nomor_do') }}" placeholder="Cari nomor DO">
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
                        <label class="form-label">Tanggal DO</label>
                        <input type="date" class="form-control" name="tanggal_do" value="{{ request('tanggal_do') }}">
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Part Number</label>
                        <input type="text" class="form-control autocomplete-input" name="nomor_part" id="part-autocomplete" value="{{ request('nomor_part') }}" placeholder="Ketik minimal 3 karakter..." data-source="spareparts" data-field="nomor_part" data-display="nomor_part">
                    </div>
                </div>
                <div class="row">

                    <div class="col-md-10 mb-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-1">
                            <i class="fas fa-search"></i> Filter
                        </button>&nbsp;
                        <a href="{{ route('delivery-order.index') }}" class="btn btn-warning ml-1">
                            <i class="fas fa-refresh"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pastikan jQuery tersedia
    if (typeof jQuery !== 'undefined') {
        // Initialize Select2 for searchable dropdowns
        jQuery('#supplier-filter').select2({
            placeholder: 'Cari Supplier...',
            allowClear: true,
            width: '100%'
        });
        
        jQuery('#status-filter').select2({
            placeholder: 'Cari Status...',
            allowClear: true,
            width: '100%'
        });
        
        jQuery('#priority-filter').select2({
            placeholder: 'Cari Priority...',
            allowClear: true,
            width: '100%'
        });
        
        // Initialize autocomplete for Part Number
        const spareparts = @json($spareparts);
        jQuery('#part-autocomplete').autocomplete({
            source: function(request, response) {
                const term = request.term.toLowerCase();
                if (term.length < 3) {
                    response([]);
                    return;
                }
                
                const matches = spareparts.filter(sparepart => 
                    sparepart.nomor_part.toLowerCase().includes(term) ||
                    sparepart.nama_part.toLowerCase().includes(term)
                ).map(sparepart => ({
                    label: `${sparepart.nomor_part} - ${sparepart.nama_part}`,
                    value: sparepart.nomor_part
                }));
                
                response(matches.slice(0, 10)); // Limit to 10 results
            },
            minLength: 3,
            delay: 300,
            autoFocus: true,
            classes: {
                "ui-autocomplete": "autocomplete-dropdown"
            }
        });
    }
});
</script>

<style>
/* Hide dropdown arrow for Select2 in filter */
#supplier-filter + .select2-container .select2-selection__arrow,
#status-filter + .select2-container .select2-selection__arrow,
#priority-filter + .select2-container .select2-selection__arrow {
    display: none !important;
}

#supplier-filter + .select2-container .select2-selection--single,
#status-filter + .select2-container .select2-selection--single,
#priority-filter + .select2-container .select2-selection--single {
    padding-right: 0.75rem !important;
}

/* Autocomplete dropdown styling */
.autocomplete-dropdown {
    max-height: 200px;
    overflow-y: auto;
    overflow-x: hidden;
    border: 1px solid #ddd;
    border-radius: 4px;
    background: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    z-index: 9999;
}

.autocomplete-dropdown .ui-menu-item {
    padding: 8px 12px;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
}

.autocomplete-dropdown .ui-menu-item:hover,
.autocomplete-dropdown .ui-menu-item.ui-state-focus {
    background-color: #f8f9fa;
    color: #495057;
}

.autocomplete-dropdown .ui-menu-item:last-child {
    border-bottom: none;
}
</style> 