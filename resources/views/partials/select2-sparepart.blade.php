@push('scripts')
<script>
$(document).ready(function() {
    var selector = @json($selector ?? null);
    if (!selector) return;

    var $el = $(selector);
    if (!$el.length) return;

    if ($.fn.select2) {
        var placeholder = $el.data('placeholder') || 'Cari nomor part...';
        $el.select2({
            placeholder: placeholder,
            allowClear: true,
            width: '100%',
            ajax: {
                url: '{{ route('filters.spareparts') }}',
                dataType: 'json',
                delay: 300,
                data: function (params) {
                    return { search: params.term || '' };
                },
                processResults: function (data) {
                    var results = (data || []).map(function(item) {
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

<style>
/* Stronger, global selectors to hide Select2 arrow (fallback if styles stack not used) */
.select2-container .select2-selection--single .select2-selection__arrow,
.select2-container .select2-selection--single .select2-selection__arrow b {
    display: none !important;
    width: 0 !important;
    height: 0 !important;
    overflow: hidden !important;
}
.select2-container .select2-selection--single .select2-selection__rendered {
    padding-right: 8px !important;
}
</style>
@endpush

@push('styles')
<style>
/* Hide Select2 default arrow on single select globally for filters */
.select2-container--default .select2-selection--single .select2-selection__arrow,
.select2-container--default .select2-selection--single .select2-selection__arrow b {
    display: none !important;
}
/* Adjust padding since arrow is hidden */
.select2-container--default .select2-selection--single .select2-selection__rendered {
    padding-right: 8px !important;
}
</style>
@endpush
