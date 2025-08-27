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
                    <select name="stock_status" class="form-control" id="stock_status">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('stock_status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Stok Menipis</option>
                        <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Jenis Barang</label>
                    <select name="jenis_barang" class="form-control" id="jenis_barang">
                        <option value="">Semua Jenis Barang</option>
                        @foreach($jenisBarang as $jenis)
                            <option value="{{ $jenis }}" {{ request('jenis_barang') == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if(auth()->user()->hasRole('super-admin'))
                <div class="col-md-3 mb-1">
                    <label class="form-label">Lokasi</label>
                    <select name="lokasi_id" class="form-control" id="lokasi_id">
                        <option value="">Semua Lokasi</option>
                        @foreach($lokasi as $loc)
                            <option value="{{ $loc->id }}" {{ request('lokasi_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->lokasi_nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif
            </div>
            <div class="row">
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('#stock_status').select2({
        placeholder: 'Pilih status stock...',
        allowClear: true
    });
    
    $('#jenis_barang').select2({
        placeholder: 'Pilih jenis barang...',
        allowClear: true
    });
    
    $('#lokasi_id').select2({
        placeholder: 'Pilih lokasi...',
        allowClear: true
    });

    // Auto-submit form when filters change
    $('#stock_status, #jenis_barang, #lokasi_id').on('change', function() {
        $(this).closest('form').submit();
    });
});
</script>

<style>
.select2-container--default .select2-selection--single .select2-selection__arrow {
    display: none;
}
.select2-container--bootstrap-5 .select2-selection {
    min-height: 38px;
    border: 1px solid #dce7f1;
}
.select2-container--bootstrap-5 .select2-selection--single {
    padding: 0.375rem 0.75rem;
}
.select2-container--bootstrap-5 .select2-selection__rendered {
    padding-left: 0;
    line-height: 1.5;
}
.select2-container--bootstrap-5 .select2-selection__arrow {
    height: 36px;
    display: none;
}
.select2-container--bootstrap-5 .select2-dropdown {
    border: 1px solid #dce7f1;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.select2-container--bootstrap-5 .select2-results__option {
    padding: 8px 12px;
}
.select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
    background-color: #007bff;
    color: white;
}
.select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
    border: 1px solid #dce7f1;
    padding: 8px;
}
</style>
@endpush 