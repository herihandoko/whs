<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('stock-outs.index') }}">
            <div class="row">
                <div class="col-md-4 mb-1">
                    <label class="form-label">Nomor Transaksi</label>
                    <input type="text" class="form-control" name="nomor_transaksi" value="{{ request('nomor_transaksi') }}" placeholder="Cari nomor transaksi...">
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" value="{{ request('tanggal') }}">
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">Kelompok</label>
                    <select class="form-control" name="kelompok_id">
                        <option value="">Semua Kelompok</option>
                        @foreach($kelompoks as $kelompok)
                            <option value="{{ $kelompok->id }}" {{ request('kelompok_id') == $kelompok->id ? 'selected' : '' }}>{{ $kelompok->name }}</option>
                        @endforeach
                    </select>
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