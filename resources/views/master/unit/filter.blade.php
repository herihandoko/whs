<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('unit.index') }}">
            <div class="row">
                <div class="col-md-2 mb-1">
                    <label class="form-label">Kode Unit</label>
                    <input type="text" class="form-control" name="kode_unit" value="{{ request('kode_unit') }}" placeholder="Cari kode unit...">
                </div>
                <div class="col-md-2 mb-1">
                    <label class="form-label">Nama Unit</label>
                    <input type="text" class="form-control" name="nama_unit" value="{{ request('nama_unit') }}" placeholder="Cari nama unit...">
                </div>
                <div class="col-md-2 mb-1">
                    <label class="form-label">Serial Number</label>
                    <input type="text" class="form-control" name="serial_number" value="{{ request('serial_number') }}" placeholder="Cari serial number...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Brand</label>
                    <input type="text" class="form-control autocomplete-input" name="brand_id" value="{{ request('brand_id') }}" placeholder="Ketik minimal 3 karakter..." data-source="brands" data-field="id" data-display="nama_brand">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Jenis Unit</label>
                    <input type="text" class="form-control autocomplete-input" name="jenis_unit_id" value="{{ request('jenis_unit_id') }}" placeholder="Ketik minimal 3 karakter..." data-source="jenis_units" data-field="id" data-display="nama_jenis">
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('unit.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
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
    const brands = @json($brands);
    const jenisUnits = @json($jenisUnits);

    console.log('Brands data:', brands);
    console.log('Jenis Units data:', jenisUnits);

    // Function to get brand name by ID
    function getBrandNameById(id) {
        const brandItem = brands.find(brand => brand.id == id);
        return brandItem ? brandItem.nama_brand : '';
    }

    // Function to get jenis unit name by ID
    function getJenisUnitNameById(id) {
        const jenisItem = jenisUnits.find(jenis => jenis.id == id);
        return jenisItem ? jenisItem.nama : '';
    }

    // Set display values if IDs are present
    const currentBrandId = $('input[name="brand_id"]').val();
    if (currentBrandId) {
        const brandName = getBrandNameById(currentBrandId);
        if (brandName) {
            $('input[name="brand_id"]').val(brandName);
        }
    }

    const currentJenisUnitId = $('input[name="jenis_unit_id"]').val();
    if (currentJenisUnitId) {
        const jenisUnitName = getJenisUnitNameById(currentJenisUnitId);
        if (jenisUnitName) {
            $('input[name="jenis_unit_id"]').val(jenisUnitName);
        }
    }

    // Initialize autocomplete for Brand
    $('input[name="brand_id"]').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }

            const matches = brands.filter(brand =>
                brand.nama_brand.toLowerCase().includes(term)
            ).map(brand => ({
                label: brand.nama_brand,
                value: brand.id
            }));

            response(matches.slice(0, 10)); // Limit to 10 results
        },
        minLength: 3,
        delay: 300,
        autoFocus: true,
        classes: {
            "ui-autocomplete": "autocomplete-dropdown"
        }
    }).on('autocompleteselect', function(event, ui) {
        // Set the display value to the label (nama brand)
        $(this).val(ui.item.label);

        // Create a hidden input to store the actual brand_id
        let hiddenInput = $('input[name="brand_id_hidden"]');
        if (hiddenInput.length === 0) {
            hiddenInput = $('<input type="hidden" name="brand_id_hidden" value="' + ui.item.value + '">');
            $(this).after(hiddenInput);
        } else {
            hiddenInput.val(ui.item.value);
        }

        // Prevent the default behavior
        event.preventDefault();
    });

    // Initialize autocomplete for Jenis Unit
    $('input[name="jenis_unit_id"]').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }

            const matches = jenisUnits.filter(jenis =>
                jenis.nama.toLowerCase().includes(term)
            ).map(jenis => ({
                label: jenis.nama,
                value: jenis.id
            }));

            response(matches.slice(0, 10)); // Limit to 10 results
        },
        minLength: 3,
        delay: 300,
        autoFocus: true,
        classes: {
            "ui-autocomplete": "autocomplete-dropdown"
        }
    }).on('autocompleteselect', function(event, ui) {
        // Set the display value to the label (nama jenis unit)
        $(this).val(ui.item.label);

        // Create a hidden input to store the actual ID
        let hiddenInput = $('input[name="jenis_unit_id_hidden"]');
        if (hiddenInput.length === 0) {
            hiddenInput = $('<input type="hidden" name="jenis_unit_id_hidden" value="' + ui.item.value + '">');
            $(this).after(hiddenInput);
        } else {
            hiddenInput.val(ui.item.value);
        }

        // Prevent the default behavior
        event.preventDefault();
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
