<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('order-list.index') }}">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor OL</label>
                    <input type="text" class="form-control" name="nomor_ol" value="{{ request('nomor_ol') }}" placeholder="Cari nomor OL...">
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
                    <label class="form-label">Serial Number</label>
                    <input type="text" class="form-control" name="serial_number" value="{{ request('serial_number') }}" placeholder="Cari serial number...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option value="">Semua Category</option>
                        @foreach($categoryData as $value => $label)
                            <option value="{{ $value }}" {{ request('category') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Jenis Barang</label>
                    <select name="jenis_barang" class="form-control">
                        <option value="">Semua Jenis Barang</option>
                        @foreach($jenisBarangData as $jenis)
                            <option value="{{ $jenis }}" {{ request('jenis_barang') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        @foreach($statusData as $value => $label)
                            <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Processing Status</label>
                    <select name="processing_status" class="form-control">
                        <option value="">Semua Processing Status</option>
                        @foreach($processingStatusData as $value => $label)
                            <option value="{{ $value }}" {{ request('processing_status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal OL</label>
                    <input type="date" class="form-control" name="tanggal_ol" value="{{ request('tanggal_ol') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Dibuat</label>
                    <input type="date" class="form-control" name="created_at" value="{{ request('created_at') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Sparepart</label>
                    <select name="nomor_sparepart" id="filter_nomor_part" class="form-control" data-placeholder="Ketik minimal 3 karakter...">
                        @if(request('nomor_sparepart'))
                            <option value="{{ request('nomor_sparepart') }}" selected>{{ request('nomor_sparepart') }}</option>
                        @endif
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor PO</label>
                    <input type="text" class="form-control autocomplete-input" name="nomor_po" value="{{ request('nomor_po') }}" placeholder="Ketik minimal 3 karakter..." data-source="pos" data-field="nomor_po" data-display="nomor_po">
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('order-list.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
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
    const units = @json($units);
    const pos = @json($pos);

    // Initialize autocomplete for Unit Code
    $('input[name="unit_code"]').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }

            const matches = units.filter(unit =>
                unit.kode_unit.toLowerCase().includes(term) ||
                unit.nama_unit.toLowerCase().includes(term)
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
                unit.nama_unit.toLowerCase().includes(term) ||
                unit.kode_unit.toLowerCase().includes(term)
            ).map(unit => ({
                label: `${unit.nama_unit} (${unit.kode_unit})`,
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

    // Initialize autocomplete for Nomor Sparepart
    $('input[name="nomor_sparepart"]').autocomplete({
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

    // Initialize autocomplete for Nomor PO
    $('input[name="nomor_po"]').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }

            const matches = pos.filter(po =>
                po.nomor_po.toLowerCase().includes(term) ||
                (po.supplier_name && po.supplier_name.toLowerCase().includes(term))
            ).map(po => ({
                label: `${po.nomor_po}${po.supplier_name ? ' - ' + po.supplier_name : ''}`,
                value: po.nomor_po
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

@include('partials.select2-sparepart', ['selector' => '#filter_nomor_part'])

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
