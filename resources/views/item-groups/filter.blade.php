<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('item-groups.index') }}">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nama Kelompok</label>
                    <input type="text" class="form-control" name="name" value="{{ request('name') }}" placeholder="Cari nama kelompok...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Deskripsi</label>
                    <input type="text" class="form-control" name="description" value="{{ request('description') }}" placeholder="Cari deskripsi...">
                </div>
                <div class="col-md-2 mb-1">
                    <label class="form-label">Kode Sparepart</label>
                    <input type="text" class="form-control autocomplete-input" name="kode_sparepart" value="{{ request('kode_sparepart') }}" placeholder="Ketik minimal 3 karakter..." data-source="spareparts" data-field="nomor_part" data-display="nomor_part">
                </div>
                <div class="col-md-2 mb-1">
                    <label class="form-label">Nama Sparepart</label>
                    <input type="text" class="form-control autocomplete-input" name="nama_sparepart" value="{{ request('nama_sparepart') }}" placeholder="Ketik minimal 3 karakter..." data-source="spareparts" data-field="nama_part" data-display="nama_part">
                </div>
                <div class="col-md-2 mb-1">
                    <label class="form-label">Jenis Barang</label>
                    <select class="form-control select2-jenis-barang" name="jenis_barang_id">
                        <option value="">Semua Jenis</option>
                        @foreach($jenisBarang ?? [] as $jenis)
                            <option value="{{ $jenis->id }}" {{ request('jenis_barang_id') == $jenis->id ? 'selected' : '' }}>
                                {{ $jenis->nama_jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('item-groups.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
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
    console.log('Item Groups filter script loaded');
    
    // Initialize Select2 for Jenis Barang filter
    $('.select2-jenis-barang').select2({
        placeholder: 'Pilih jenis barang...',
        allowClear: true,
        width: '100%',
        language: {
            noResults: function() {
                return "Tidak ada hasil yang ditemukan";
            },
            searching: function() {
                return "Mencari...";
            }
        }
    });
    
    // Data for autocomplete
    const spareparts = @json($spareparts ?? []);
    
    // Initialize autocomplete for Kode Sparepart
    $('input[name="kode_sparepart"]').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }
            
            const matches = spareparts.filter(sparepart => 
                sparepart.nomor_part.toLowerCase().includes(term)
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
    
    // Initialize autocomplete for Nama Sparepart
    $('input[name="nama_sparepart"]').autocomplete({
        source: function(request, response) {
            const term = request.term.toLowerCase();
            if (term.length < 3) {
                response([]);
                return;
            }
            
            const matches = spareparts.filter(sparepart => 
                sparepart.nama_part.toLowerCase().includes(term)
            ).map(sparepart => ({
                label: `${sparepart.nama_part} (${sparepart.nomor_part})`,
                value: sparepart.nama_part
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

/* Hide Select2 dropdown arrow */
.select2-container--default .select2-selection--single .select2-selection__arrow {
    display: none !important;
}

.select2-container--default .select2-selection--single {
    background-image: none !important;
}
</style>
@endpush 