@extends('layouts.admin')

@section('title', 'Edit Barang Keluar (Stock Out)')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Transaksi Barang Keluar</h4>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('stock-outs.index') }}" class="dt-button create-new btn btn-warning">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <form action="{{ route('stock-outs.update', $stockOut->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-2">
                        <label class="form-label">Pilih Kelompok Barang</label>
                        <select name="kelompok_id" id="kelompok_id" class="form-control" required>
                            <option value="">-- Pilih Kelompok --</option>
                            @foreach($kelompoks as $kelompok)
                                <option value="{{ $kelompok->id }}" {{ old('kelompok_id', $stockOut->kelompok_id) == $kelompok->id ? 'selected' : '' }}>{{ $kelompok->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="sparepart-list">
                        <!-- Daftar sparepart utama + stok akan muncul di sini setelah kelompok dipilih -->
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Update Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    function loadSparepartList() {
        var kelompokId = $('#kelompok_id').val();
        if (!kelompokId) {
            $('#sparepart-list').html('');
            return;
        }
        $.get("{{ url('stock-outs/sparepart-list') }}/" + kelompokId, function(data) {
            $('#sparepart-list').html(data);
            // Set value qty dan interchange dari data lama
            var oldQty = @json($stockOut->items->where('is_interchange', false)->pluck('qty', 'sparepart_id'));
            var oldInterchange = @json($stockOut->items->where('is_interchange', true)->groupBy('keterangan'));
            // Set qty utama
            for (const [id, val] of Object.entries(oldQty)) {
                $("input[name='qty["+id+"]']").val(val);
            }
            // Set qty interchange
            for (const [keterangan, items] of Object.entries(oldInterchange)) {
                items.forEach(function(item) {
                    var utamaId = keterangan.replace('Interchange untuk ', '');
                    $("input[name='interchange_qty["+utamaId+"]["+item.sparepart_id+"]']").val(item.qty);
                });
            }
        });
    }
    $('#kelompok_id').change(loadSparepartList);
    // Load pertama kali
    loadSparepartList();
});
</script>
@endpush 