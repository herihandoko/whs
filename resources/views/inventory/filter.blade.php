<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('inventory.index') }}">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Part</label>
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Cari nomor part atau nama part...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Status Stock</label>
                    <select name="stock_status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('stock_status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Stok Menipis</option>
                        <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>
                @if(auth()->user()->hasRole('super-admin'))
                <div class="col-md-3 mb-1">
                    <label class="form-label">Lokasi</label>
                    <input type="text" class="form-control autocomplete-input" name="lokasi_id" value="{{ request('lokasi_id') }}" placeholder="Ketik minimal 3 karakter..." data-source="lokasi" data-field="id" data-display="lokasi_nama">
                </div>
                @endif
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('inventory.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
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
    console.log('Inventory filter script loaded');
    
    // Data for autocomplete
    const lokasi = @json($lokasi);
    
    // Function to get lokasi name by ID
    function getLokasiNameById(id) {
        const lokasiItem = lokasi.find(loc => loc.id == id);
        return lokasiItem ? lokasiItem.lokasi_nama : '';
    }
    
    // Set display value if lokasi_id is present
    const currentLokasiId = $('input[name="lokasi_id"]').val();
    if (currentLokasiId) {
        const lokasiName = getLokasiNameById(currentLokasiId);
        if (lokasiName) {
            $('input[name="lokasi_id"]').val(lokasiName);
        }
    }
    
    // Initialize autocomplete for Lokasi
    $('input[name="lokasi_id"]').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }
            
            const matches = lokasi.filter(loc => 
                loc.lokasi_nama.toLowerCase().includes(term)
            ).map(loc => ({
                label: loc.lokasi_nama,
                value: loc.id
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
        // Set the display value to the label (nama lokasi)
        $(this).val(ui.item.label);
        
        // Create a hidden input to store the actual ID
        let hiddenInput = $('input[name="lokasi_id_hidden"]');
        if (hiddenInput.length === 0) {
            hiddenInput = $('<input type="hidden" name="lokasi_id_hidden" value="' + ui.item.value + '">');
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