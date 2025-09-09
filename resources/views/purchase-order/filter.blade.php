<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('purchase-order.index') }}" id="filterForm">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor PO</label>
                    <input type="text" class="form-control" name="nomor_po" value="{{ request('nomor_po') }}" placeholder="Cari nomor PO...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Supplier</label>
                    <input type="text" class="form-control autocomplete-input" name="supplier_id" id="supplier-autocomplete" value="{{ request('supplier_id') ? ($suppliers->firstWhere('id', request('supplier_id'))?->nama_supplier ?? request('supplier_id')) : '' }}" placeholder="Ketik minimal 2 karakter...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control select2-status">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-control">
                        <option value="">Semua Priority</option>
                        @foreach($priorities as $key => $label)
                            <option value="{{ $key }}" {{ request('priority') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-control">
                        <option value="">Semua Type</option>
                        <option value="inventory" {{ request('type') == 'inventory' ? 'selected' : '' }}>Inventory</option>
                        <option value="non_inventory" {{ request('type') == 'non_inventory' ? 'selected' : '' }}>Non-Inventory</option>
                        <option value="mixed" {{ request('type') == 'mixed' ? 'selected' : '' }}>Mixed</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal PO</label>
                    <input type="date" class="form-control" name="tanggal_po" value="{{ request('tanggal_po') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Dibutuhkan</label>
                    <input type="date" class="form-control" name="tanggal_dibutuhkan" value="{{ request('tanggal_dibutuhkan') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Range Tanggal</label>
                    <select name="date_range" class="form-control">
                        <option value="">Semua Tanggal</option>
                        <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="week" {{ request('date_range') == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                        <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                        <option value="quarter" {{ request('date_range') == 'quarter' ? 'selected' : '' }}>Kuartal Ini</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Dibuat</label>
                    <input type="date" class="form-control" name="created_at" value="{{ request('created_at') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Due Date Filter</label>
                    <select name="due_date_filter" class="form-control">
                        <option value="">Semua</option>
                        <option value="overdue" {{ request('due_date_filter') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                        <option value="due_soon" {{ request('due_date_filter') == 'due_soon' ? 'selected' : '' }}>Due Soon (≤3 days)</option>
                        <option value="due_this_week" {{ request('due_date_filter') == 'due_this_week' ? 'selected' : '' }}>Due This Week</option>
                        <option value="due_this_month" {{ request('due_date_filter') == 'due_this_month' ? 'selected' : '' }}>Due This Month</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Completion Status</label>
                    <select name="completion_status" class="form-control">
                        <option value="">Semua</option>
                        <option value="not_started" {{ request('completion_status') == 'not_started' ? 'selected' : '' }}>Not Started (0%)</option>
                        <option value="in_progress" {{ request('completion_status') == 'in_progress' ? 'selected' : '' }}>In Progress (1-99%)</option>
                        <option value="completed" {{ request('completion_status') == 'completed' ? 'selected' : '' }}>Completed (100%)</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Attendance</label>
                    <input type="text" class="form-control" name="attendance" value="{{ request('attendance') }}" placeholder="Cari attendance...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Part Number</label>
                    <input type="text" class="form-control autocomplete-input" name="nomor_part" id="part-autocomplete" value="{{ request('nomor_part') }}" placeholder="Ketik minimal 3 karakter..." data-source="spareparts" data-field="nomor_part" data-display="nomor_part">
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('purchase-order.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Auto submit filter form when select changes
document.querySelectorAll('#filterForm select').forEach(select => {
    select.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
});
</script>

@push('scripts')
<script>
$(document).ready(function() {
    const suppliers = @json($suppliers);
    const spareparts = @json($spareparts);
    
    $('#supplier-autocomplete').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 2) {
                response([]);
                return;
            }
            const matches = suppliers.filter(s => s.nama_supplier.toLowerCase().includes(term)).map(s => ({
                label: s.nama_supplier,
                value: s.id
            }));
            response(matches.slice(0, 10));
        },
        minLength: 2,
        delay: 200,
        autoFocus: true,
        select: function(event, ui) {
            $('#supplier-autocomplete').val(ui.item.label);
            if ($('#supplier_id_hidden').length === 0) {
                $('<input>').attr({type: 'hidden', name: 'supplier_id', id: 'supplier_id_hidden', value: ui.item.value}).appendTo($(this).closest('form'));
            } else {
                $('#supplier_id_hidden').val(ui.item.value);
            }
            return false;
        }
    });
    // If form submitted, ensure supplier_id is set
    $('#supplier-autocomplete').closest('form').on('submit', function() {
        const val = $('#supplier-autocomplete').val();
        const match = suppliers.find(s => s.nama_supplier === val);
        if (match) {
            if ($('#supplier_id_hidden').length === 0) {
                $('<input>').attr({type: 'hidden', name: 'supplier_id', id: 'supplier_id_hidden', value: match.id}).appendTo($(this));
            } else {
                $('#supplier_id_hidden').val(match.id);
            }
        }
    });
    
    // Initialize autocomplete for Part Number
    $('#part-autocomplete').autocomplete({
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

    $('.select2-status').select2({
        theme: 'bootstrap-5',
        width: '100%',
        allowClear: true,
    });
});
</script>
@endpush

<style>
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