<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('stock-outs.index') }}">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Transaksi</label>
                    <input type="text" class="form-control" name="nomor_transaksi" value="{{ request('nomor_transaksi') }}" placeholder="Cari nomor transaksi...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Barang Keluar</label>
                    <input type="text" class="form-control" name="nomor_barang_keluar" value="{{ request('nomor_barang_keluar') }}" placeholder="Cari nomor barang keluar...">
                </div>
                <div class="col-md-2 mb-1">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" value="{{ request('tanggal') }}">
                </div>
                <div class="col-md-2 mb-1">
                    <label class="form-label">Status</label>
                    <select class="form-control" name="status">
                        <option value="">Semua Status</option>
                        @foreach($statusLabels as $value => $label)
                            <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-1">
                    <label class="form-label">Kelompok</label>
                    <input type="text" class="form-control autocomplete-input" name="kelompok_id" id="kelompok-autocomplete" value="{{ request('kelompok_id') ? ($kelompoks->firstWhere('id', request('kelompok_id'))?->name ?? request('kelompok_id')) : '' }}" placeholder="Ketik minimal 2 karakter...">
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('stock-outs.index') }}" class="btn btn-warning">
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
    const kelompoks = @json($kelompoks);
    $('#kelompok-autocomplete').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 2) {
                response([]);
                return;
            }
            const matches = kelompoks.filter(k => k.name.toLowerCase().includes(term)).map(k => ({
                label: k.name,
                value: k.id
            }));
            response(matches.slice(0, 10));
        },
        minLength: 2,
        delay: 200,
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
    // If form submitted, ensure kelompok_id is set
    $('#kelompok-autocomplete').closest('form').on('submit', function() {
        const val = $('#kelompok-autocomplete').val();
        const match = kelompoks.find(k => k.name === val);
        if (match) {
            if ($('#kelompok_id_hidden').length === 0) {
                $('<input>').attr({type: 'hidden', name: 'kelompok_id', id: 'kelompok_id_hidden', value: match.id}).appendTo($(this));
            } else {
                $('#kelompok_id_hidden').val(match.id);
            }
        }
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