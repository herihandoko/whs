@extends('layouts.admin')

@section('title', 'Edit Kelompok Barang')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="card-title">Edit Kelompok Barang</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('item-groups.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('item-groups.update', $itemGroup->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="name" class="form-label">Nama Kelompok <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name', $itemGroup->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-1">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description" name="description" rows="3">{{ old('description', $itemGroup->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="mb-1">
                                <label class="form-label">Pilih Barang <span class="text-danger">*</span></label>

                                @if(!auth()->user()->hasRole('super-admin'))
                                <div class="alert alert-info mb-2">
                                    <i data-feather="info"></i>
                                    <strong>Info:</strong> Barang yang ditampilkan sudah difilter berdasarkan lokasi Anda:
                                    <strong>{{ auth()->user()->lokasi->lokasi_nama ?? 'Tidak ada lokasi' }}</strong>
                                </div>
                                @endif

                                <!-- Search and Filter Controls -->
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <input type="text" id="search-sparepart" class="form-control" placeholder="Cari nomor part atau nama part...">
                                    </div>
                                    <div class="col-md-3">
                                        <select id="filter-jenis-barang" class="form-control select2-filter">
                                            <option value="">Semua Jenis Barang</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button type="button" id="clear-filters" class="btn btn-warning btn-sm">
                                            <i data-feather="refresh-ccw"></i> Reset
                                        </button>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered" id="spareparts-table">
                                        <thead>
                                            <tr>
                                                <th width="50">
                                                    <input type="checkbox" id="select-all" class="form-check-input">
                                                </th>
                                                <th>Nomor Part</th>
                                                <th>Nama Part</th>
                                                <th>Jenis Barang</th>
                                                <th>Default</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $selectedSparepartIds = $itemGroup->items->pluck('sparepart_id')->toArray();
                                                $defaultSparepartId = $itemGroup->items->where('is_default', true)->first()->sparepart_id ?? null;
                                            @endphp
                                            @foreach($spareparts as $sparepart)
                                            <tr class="sparepart-row"
                                                data-nomor="{{ $sparepart->nomor_part }}"
                                                data-nama="{{ $sparepart->nama_part }}"
                                                data-jenis-barang="{{ $sparepart->jenisBarang->nama_jenis ?? '' }}">
                                                <td>
                                                    <input type="checkbox" name="sparepart_ids[]"
                                                           value="{{ $sparepart->id }}"
                                                           class="form-check-input sparepart-checkbox"
                                                           {{ in_array($sparepart->id, $selectedSparepartIds) ? 'checked' : '' }}>
                                                </td>
                                                <td>{{ $sparepart->nomor_part }}</td>
                                                <td>{{ $sparepart->nama_part }}</td>
                                                <td>{{ $sparepart->jenisBarang->nama_jenis ?? '-' }}</td>
                                                <td>
                                                    <input type="radio" name="default_sparepart_id"
                                                           value="{{ $sparepart->id }}"
                                                           class="form-check-input default-radio"
                                                           {{ $sparepart->id == $defaultSparepartId ? 'checked' : '' }}>
                                                </td>
                                            </tr>
                                            @php
                                                // Ambil relasi interchange untuk sparepart ini
                                                $interchangeIds = $sparepart->interchanges->pluck('id')->toArray();
                                            @endphp
                                            <tr class="interchange-row" id="interchange-row-{{ $sparepart->id }}" style="display:{{ in_array($sparepart->id, $selectedSparepartIds) ? 'table-row' : 'none' }};">
                                                <td colspan="5">
                                                    <label class="form-label">Sparepart Interchange/Substitute untuk <b>{{ $sparepart->nomor_part }} - {{ $sparepart->nama_part }}</b></label>
                                                    <select name="interchanges[{{ $sparepart->id }}][]" class="form-control select2-interchange" multiple="multiple" style="width:100%">
                                                        @foreach($spareparts as $sub)
                                                            @if($sub->id != $sparepart->id)
                                                                <option value="{{ $sub->id }}" {{ in_array($sub->id, $interchangeIds) ? 'selected' : '' }}>{{ $sub->nomor_part }} - {{ $sub->nama_part }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @error('sparepart_ids')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                                @error('default_sparepart_id')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                                <i data-feather="save"></i> Update
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
#name {
    text-transform: uppercase;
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

@push('scripts')
<script>
$(document).ready(function() {
    // Uppercase transformation for nama kelompok
    $('#name').on('input', function() {
        $(this).val($(this).val().toUpperCase());
    });

    // Initialize filter dropdowns
    initializeFilters();

    // Search functionality
    $('#search-sparepart').on('input', function() {
        filterSpareparts();
    });

    // Filter by jenis barang
    $('#filter-jenis-barang').on('change', function() {
        filterSpareparts();
    });

    // Clear filters
    $('#clear-filters').on('click', function() {
        $('#search-sparepart').val('');
        $('#filter-jenis-barang').val('');
        filterSpareparts();
    });

    // Select all functionality
    $('#select-all').change(function() {
        $('.sparepart-checkbox:visible').prop('checked', $(this).is(':checked'));
        updateDefaultRadios();
    });

    // Update select all when individual checkboxes change
    $('.sparepart-checkbox').change(function() {
        updateSelectAll();
        updateDefaultRadios();
    });

    // Enable/disable default radio based on checkbox selection
    function updateDefaultRadios() {
        var checkedBoxes = $('.sparepart-checkbox:checked');

        // Enable/disable default radios based on checkbox selection
        $('.default-radio').prop('disabled', true);
        checkedBoxes.each(function() {
            var sparepartId = $(this).val();
            $('input[name="default_sparepart_id"][value="' + sparepartId + '"]').prop('disabled', false);
        });

        // If no checkboxes selected, disable all radios
        if (checkedBoxes.length === 0) {
            $('.default-radio').prop('disabled', true);
        }

        // Auto-select default radio when only one item is selected
        if (checkedBoxes.length === 1) {
            var sparepartId = checkedBoxes.val();
            $('input[name="default_sparepart_id"][value="' + sparepartId + '"]').prop('checked', true);
        }
    }

    function updateSelectAll() {
        var visibleCheckboxes = $('.sparepart-checkbox:visible');
        var checkedVisibleCheckboxes = $('.sparepart-checkbox:visible:checked');

        if (checkedVisibleCheckboxes.length === visibleCheckboxes.length && visibleCheckboxes.length > 0) {
            $('#select-all').prop('checked', true);
        } else {
            $('#select-all').prop('checked', false);
        }
    }

    function initializeFilters() {
        var jenisBarangOptions = new Set();

        $('.sparepart-row').each(function() {
            var jenisBarang = $(this).data('jenis-barang');

            if (jenisBarang && jenisBarang !== '-') {
                jenisBarangOptions.add(jenisBarang);
            }
        });

        // Populate jenis barang filter
        jenisBarangOptions.forEach(function(jenisBarang) {
            $('#filter-jenis-barang').append('<option value="' + jenisBarang + '">' + jenisBarang + '</option>');
        });
    }

    function filterSpareparts() {
        var searchTerm = $('#search-sparepart').val().toLowerCase();
        var selectedJenisBarang = $('#filter-jenis-barang').val();

        $('.sparepart-row').each(function() {
            var row = $(this);
            var nomor = row.data('nomor').toLowerCase();
            var nama = row.data('nama').toLowerCase();
            var jenisBarang = row.data('jenis-barang');

            var matchesSearch = nomor.includes(searchTerm) || nama.includes(searchTerm);
            var matchesJenisBarang = !selectedJenisBarang || jenisBarang === selectedJenisBarang;

            if (matchesSearch && matchesJenisBarang) {
                row.show();
            } else {
                row.hide();
            }
        });

        updateSelectAll();
    }

    // Initialize on page load
    $('.sparepart-checkbox').trigger('change');

    // Tampilkan/hide interchange select jika sparepart dicentang
    $('.sparepart-checkbox').on('change', function() {
        var sparepartId = $(this).val();
        if ($(this).is(':checked')) {
            $('#interchange-row-' + sparepartId).show();
        } else {
            $('#interchange-row-' + sparepartId).hide();
            // Reset value jika uncheck
            $('#interchange-row-' + sparepartId + ' select').val(null).trigger('change');
        }
    });

    // Inisialisasi Select2 untuk semua interchange select
    $('.select2-interchange').select2({
        placeholder: 'Pilih sparepart interchange (bisa lebih dari satu)',
        allowClear: true,
        width: 'resolve'
    });

    // Inisialisasi Select2 untuk filter jenis barang
    $('#filter-jenis-barang').select2({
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
});
</script>
@endpush
