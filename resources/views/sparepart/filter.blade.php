<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('sparepart.index') }}">
            <div class="row">
                <div class="col-md-4 mb-1">
                    <label class="form-label">Nomor Part</label>
                    <input type="text" class="form-control" name="nomor_part" value="{{ request('nomor_part') }}" placeholder="Cari nomor part...">
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">Nama Part</label>
                    <input type="text" class="form-control" name="nama_part" value="{{ request('nama_part') }}" placeholder="Cari nama part...">
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">Jenis Barang</label>
                    <input type="text" class="form-control autocomplete-input" name="jenis_barang_id" id="jenis-barang-autocomplete" value="{{ request('jenis_barang_id') ? ($jenisBarangs->firstWhere('id', request('jenis_barang_id'))?->nama_jenis ?? request('jenis_barang_id')) : '' }}" placeholder="Ketik minimal 3 karakter...">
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
    const jenisBarangs = @json($jenisBarangs);

    // Initialize autocomplete for Jenis Barang
    $('#jenis-barang-autocomplete').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }

            const matches = jenisBarangs.filter(jenisBarang =>
                jenisBarang.nama_jenis.toLowerCase().includes(term)
            ).map(jenisBarang => ({
                label: jenisBarang.nama_jenis,
                value: jenisBarang.id
            }));

            response(matches.slice(0, 10)); // Limit to 10 results
        },
        minLength: 3,
        delay: 300,
        autoFocus: true,
        select: function(event, ui) {
            $('#jenis-barang-autocomplete').val(ui.item.label);
            if ($('#jenis_barang_id_hidden').length === 0) {
                $('<input>').attr({type: 'hidden', name: 'jenis_barang_id', id: 'jenis_barang_id_hidden', value: ui.item.value}).appendTo($(this).closest('form'));
            } else {
                $('#jenis_barang_id_hidden').val(ui.item.value);
            }
            return false;
        }
    });

    // If form submitted, ensure IDs are set
    $('#jenis-barang-autocomplete').closest('form').on('submit', function() {
        const jenisBarangVal = $('#jenis-barang-autocomplete').val();
        const jenisBarangMatch = jenisBarangs.find(j => j.nama_jenis === jenisBarangVal);
        if (jenisBarangMatch) {
            if ($('#jenis_barang_id_hidden').length === 0) {
                $('<input>').attr({type: 'hidden', name: 'jenis_barang_id', id: 'jenis_barang_id_hidden', value: jenisBarangMatch.id}).appendTo($(this));
            } else {
                $('#jenis_barang_id_hidden').val(jenisBarangMatch.id);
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
