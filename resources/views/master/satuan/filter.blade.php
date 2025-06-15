 <!-- Filter Form -->
 <div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('satuan.index') }}">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label">Kode Satuan</label>
                        <input type="text" class="form-control" name="kode_satuan" value="{{ request('kode_satuan') }}" placeholder="Cari kode satuan...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label">Nama Satuan</label>
                            <input type="text" class="form-control" name="nama_satuan" value="{{ request('nama_satuan') }}" placeholder="Cari nama satuan...">
                    </div>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('satuan.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
