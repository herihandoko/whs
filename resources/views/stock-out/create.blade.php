@extends('layouts.admin')

@section('title', 'Barang Keluar (Stock Out)')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Transaksi Barang Keluar</h4>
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
                <form action="{{ route('stock-outs.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Pilih Kelompok Barang</label>
                        <select name="kelompok_id" id="kelompok_id" class="form-control" required>
                            <option value="">-- Pilih Kelompok --</option>
                            @foreach($kelompoks as $kelompok)
                                <option value="{{ $kelompok->id }}" {{ old('kelompok_id') == $kelompok->id ? 'selected' : '' }}>{{ $kelompok->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="sparepart-list">
                        <!-- Daftar sparepart utama + stok akan muncul di sini setelah kelompok dipilih -->
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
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
    $('#kelompok_id').change(function() {
        var kelompokId = $(this).val();
        if (!kelompokId) {
            $('#sparepart-list').html('');
            return;
        }
        // AJAX load daftar sparepart utama + stok + interchange
        $.get("{{ url('stock-outs/sparepart-list') }}/" + kelompokId, function(data) {
            $('#sparepart-list').html(data);
        });
    });
});
</script>
@endpush 