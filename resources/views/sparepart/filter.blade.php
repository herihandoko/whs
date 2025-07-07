<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('sparepart.index') }}">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Part</label>
                    <input type="text" class="form-control" name="nomor_part" value="{{ request('nomor_part') }}" placeholder="Cari nomor part...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nama Part</label>
                    <input type="text" class="form-control" name="nama_part" value="{{ request('nama_part') }}" placeholder="Cari nama part...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Kelompok</label>
                    <input type="text" class="form-control autocomplete-input" name="kelompok_id" id="kelompok-autocomplete" value="{{ request('kelompok_id') ? ($kelompoks->firstWhere('id', request('kelompok_id'))?->nama_kelompok ?? request('kelompok_id')) : '' }}" placeholder="Ketik minimal 3 karakter...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Supplier</label>
                    <input type="text" class="form-control autocomplete-input" name="supplier_id" id="supplier-autocomplete" value="{{ request('supplier_id') ? ($suppliers->firstWhere('id', request('supplier_id'))?->nama_supplier ?? request('supplier_id')) : '' }}" placeholder="Ketik minimal 3 karakter...">
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('sparepart.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    console.log('Sparepart filter script loaded');
    
    // Data for autocomplete
    const kelompoks = @json($kelompoks);
    const suppliers = @json($suppliers);
    
    // Initialize autocomplete for Kelompok
    $('#kelompok-autocomplete').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }
            
            const matches = kelompoks.filter(kelompok => 
                kelompok.nama_kelompok.toLowerCase().includes(term)
            ).map(kelompok => ({
                label: kelompok.nama_kelompok,
                value: kelompok.id
            }));
            
            response(matches.slice(0, 10)); // Limit to 10 results
        },
        minLength: 3,
        delay: 300,
        autoFocus: true,
        select: function(event, ui) {
            $('#kelompok-autocomplete').val(ui.item.label);
            if ($('#kelompok_id_hidden').length === 0) {
                $('<input>').attr({type: 'hidden', name: 'kelompok_id', id: 'kelompok_id_hidden', value: ui.item.value}).appendTo($(this).closest('form'));
            } else {
                $('#kelompok_id_hidden').val(ui.item.value);
            }
            return false;
        }
    });
    
    // Initialize autocomplete for Supplier
    $('#supplier-autocomplete').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }
            
            const matches = suppliers.filter(supplier => 
                supplier.nama_supplier.toLowerCase().includes(term)
            ).map(supplier => ({
                label: supplier.nama_supplier,
                value: supplier.id
            }));
            
            response(matches.slice(0, 10)); // Limit to 10 results
        },
        minLength: 3,
        delay: 300,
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
    
    // If form submitted, ensure IDs are set
    $('#kelompok-autocomplete').closest('form').on('submit', function() {
        const kelompokVal = $('#kelompok-autocomplete').val();
        const kelompokMatch = kelompoks.find(k => k.nama_kelompok === kelompokVal);
        if (kelompokMatch) {
            if ($('#kelompok_id_hidden').length === 0) {
                $('<input>').attr({type: 'hidden', name: 'kelompok_id', id: 'kelompok_id_hidden', value: kelompokMatch.id}).appendTo($(this));
            } else {
                $('#kelompok_id_hidden').val(kelompokMatch.id);
            }
        }
        
        const supplierVal = $('#supplier-autocomplete').val();
        const supplierMatch = suppliers.find(s => s.nama_supplier === supplierVal);
        if (supplierMatch) {
            if ($('#supplier_id_hidden').length === 0) {
                $('<input>').attr({type: 'hidden', name: 'supplier_id', id: 'supplier_id_hidden', value: supplierMatch.id}).appendTo($(this));
            } else {
                $('#supplier_id_hidden').val(supplierMatch.id);
            }
        }
    });
});
</script>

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
@endpush
