<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('work-order.index') }}">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor WO</label>
                    <input type="text" class="form-control" name="nomor_permohonan" value="{{ request('nomor_permohonan') }}" placeholder="Cari nomor WO...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Periode</label>
                    <input type="date" class="form-control" name="tanggal_periode" value="{{ request('tanggal_periode') }}">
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
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-control">
                        <option value="">Semua Priority</option>
                        <option value="normal" {{ request('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Requested By</label>
                    <input type="text" class="form-control" name="requested_by" value="{{ request('requested_by') }}" placeholder="Cari requested by...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Dibuat</label>
                    <input type="date" class="form-control" name="created_at" value="{{ request('created_at') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Sparepart</label>
                    <select name="nomor_part" id="filter_nomor_part" class="form-control" data-placeholder="Ketik minimal 3 karakter...">
                        @if(request('nomor_part'))
                            <option value="{{ request('nomor_part') }}" selected>{{ request('nomor_part') }}</option>
                        @endif
                    </select>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('work-order.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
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

    // Initialize Select2 AJAX for Nomor Sparepart only
    if ($.fn.select2) {
        $('#filter_nomor_part').select2({
            placeholder: $('#filter_nomor_part').data('placeholder') || 'Cari nomor part...',
            allowClear: true,
            width: '100%',
            ajax: {
                url: '{{ route('work-order.sparepart.data') }}',
                dataType: 'json',
                delay: 300,
                data: function (params) {
                    return {
                        search: params.term || ''
                    };
                },
                processResults: function (data) {
                    const results = (data || []).map(function(item) {
                        return {
                            id: item.nomor_part,
                            text: item.nomor_part + (item.nama_part ? ' - ' + item.nama_part : '')
                        };
                    });
                    return { results: results };
                },
                cache: true
            },
            minimumInputLength: 3
        });
    }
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

/* Hide Select2 default arrow on single select */
.select2-container--default .select2-selection--single .select2-selection__arrow {
    display: none !important;
}

/* Adjust padding since arrow is hidden */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    padding-right: 8px !important;
}
</style>
@endpush
