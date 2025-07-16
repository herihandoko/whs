<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('inquiry.index') }}">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Inquiry</label>
                    <input type="text" class="form-control" name="nomor_inquiry" value="{{ request('nomor_inquiry') }}" placeholder="Cari nomor inquiry...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Inquiry</label>
                    <input type="date" class="form-control" name="tanggal_inquiry" value="{{ request('tanggal_inquiry') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-control">
                        <option value="">Semua Kategori</option>
                        <option value="urgent" {{ request('category') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                        <option value="normal" {{ request('category') == 'normal' ? 'selected' : '' }}>Normal</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Unit Code</label>
                    <input type="text" class="form-control autocomplete-input" name="unit_code" value="{{ request('unit_code') }}" placeholder="Ketik minimal 3 karakter..." data-source="units" data-field="kode_unit" data-display="kode_unit">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Unit Name</label>
                    <input type="text" class="form-control autocomplete-input" name="unit_name" value="{{ request('unit_name') }}" placeholder="Ketik minimal 3 karakter..." data-source="units" data-field="nama_unit" data-display="nama_unit">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Supplier</label>
                    <input type="text" class="form-control autocomplete-input" name="supplier" value="{{ request('supplier') }}" placeholder="Ketik minimal 3 karakter..." data-source="suppliers" data-field="nama_supplier" data-display="nama_supplier">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Lokasi</label>
                    <select name="lokasi_id" class="form-control">
                        <option value="">Semua Lokasi</option>
                        @foreach($lokasi as $loc)
                            <option value="{{ $loc->id }}" {{ request('lokasi_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->lokasi_nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Dibuat Oleh</label>
                    <input type="text" class="form-control" name="created_by" value="{{ request('created_by') }}" placeholder="Cari pembuat...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Dibuat</label>
                    <input type="date" class="form-control" name="created_at" value="{{ request('created_at') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Sparepart</label>
                    <input type="text" class="form-control autocomplete-input" name="nomor_part" value="{{ request('nomor_part') }}" placeholder="Ketik minimal 3 karakter..." data-source="spareparts" data-field="nomor_part" data-display="nomor_part">
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('inquiry.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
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
    // Data for autocomplete
    const suppliers = @json($suppliers);
    const spareparts = @json($spareparts);
    const units = @json($units);
    
    // Initialize autocomplete for Supplier
    $('input[name="supplier"]').autocomplete({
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
                value: supplier.nama_supplier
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
    
    // Initialize autocomplete for Nomor Sparepart
    $('input[name="nomor_part"]').autocomplete({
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

    // Initialize autocomplete for Unit Code
    $('input[name="unit_code"]').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }
            
            const matches = units.filter(unit => 
                unit.kode_unit.toLowerCase().includes(term)
            ).map(unit => ({
                label: `${unit.kode_unit} - ${unit.nama_unit}`,
                value: unit.kode_unit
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

    // Initialize autocomplete for Unit Name
    $('input[name="unit_name"]').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }
            
            const matches = units.filter(unit => 
                unit.nama_unit.toLowerCase().includes(term)
            ).map(unit => ({
                label: `${unit.kode_unit} - ${unit.nama_unit}`,
                value: unit.nama_unit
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