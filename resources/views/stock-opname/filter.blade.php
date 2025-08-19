<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('stock-opname.index') }}" class="filter-form">
            <div class="row">
                <!-- Search -->
                <div class="col-md-3 mb-1">
                    <label class="form-label" for="search">Cari</label>
                    <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Nomor Opname, Title...">
                </div>

                <!-- Status -->
                <div class="col-md-2 mb-1">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-control" id="status" name="status">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <!-- Type -->
                <div class="col-md-2 mb-1">
                    <label class="form-label" for="type">Type</label>
                    <select class="form-control" id="type" name="type">
                        <option value="">Semua Type</option>
                        <option value="monthly" {{ request('type') === 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="quarterly" {{ request('type') === 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                        <option value="yearly" {{ request('type') === 'yearly' ? 'selected' : '' }}>Yearly</option>
                        <option value="special" {{ request('type') === 'special' ? 'selected' : '' }}>Special</option>
                    </select>
                </div>

                <!-- Date Range -->
                <div class="col-md-2 mb-1">
                    <label class="form-label" for="date_from">Tanggal Dari</label>
                    <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                </div>

                <div class="col-md-2 mb-1">
                    <label class="form-label" for="date_to">Tanggal Sampai</label>
                    <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                </div>

                @if(auth()->user()->hasRole('super-admin'))
                <!-- Lokasi (Super Admin only) -->
                <div class="col-md-3 mb-1">
                    <label class="form-label">Lokasi</label>
                    <input type="text" class="form-control autocomplete-input" name="lokasi_id" value="{{ request('lokasi_id') }}" placeholder="Ketik minimal 3 karakter..." data-source="lokasi" data-field="id" data-display="lokasi_nama">
                </div>
                @endif

                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('stock-opname.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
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
    const lokasi = @json($lokasi);

    function getLokasiNameById(id) {
        const lokasiItem = lokasi.find(function(loc){ return loc.id == id });
        return lokasiItem ? lokasiItem.lokasi_nama : '';
    }

    const $lokasiInput = $('input[name="lokasi_id"]');
    if ($lokasiInput.length) {
        const currentLokasiId = $lokasiInput.val();
        if (currentLokasiId) {
            const lokasiName = getLokasiNameById(currentLokasiId);
            if (lokasiName) {
                $lokasiInput.val(lokasiName);
            }
        }

        $lokasiInput.autocomplete({
            source: function(request, response) {
                const term = request.term.toLowerCase();
                if (term.length < 3) {
                    response([]);
                    return;
                }
                const matches = lokasi.filter(function(loc){
                    return (loc.lokasi_nama || '').toLowerCase().includes(term);
                }).map(function(loc){
                    return { label: loc.lokasi_nama, value: loc.id };
                });
                response(matches.slice(0, 10));
            },
            minLength: 3,
            delay: 300,
            autoFocus: true,
            classes: { "ui-autocomplete": "autocomplete-dropdown" }
        }).on('autocompleteselect', function(event, ui) {
            $(this).val(ui.item.label);
            let hiddenInput = $('input[name="lokasi_id_hidden"]');
            if (hiddenInput.length === 0) {
                hiddenInput = $('<input type="hidden" name="lokasi_id_hidden" value="' + ui.item.value + '">');
                $(this).after(hiddenInput);
            } else {
                hiddenInput.val(ui.item.value);
            }
            event.preventDefault();
        });
    }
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
.autocomplete-dropdown .ui-menu-item { padding: 8px 12px; cursor: pointer; border-bottom: 1px solid #f0f0f0; }
.autocomplete-dropdown .ui-menu-item:hover,
.autocomplete-dropdown .ui-menu-item.ui-state-focus { background-color: #f8f9fa; color: #495057; }
.autocomplete-dropdown .ui-menu-item:last-child { border-bottom: none; }
</style>
@endpush
