<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('merek.index') }}">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label" for="kode_merek">Kode Merek</label>
                        <input type="text"
                            class="form-control"
                            id="kode_merek"
                            name="kode_merek"
                            value="{{ request('kode_merek') }}"
                            placeholder="Cari kode merek...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label" for="nama_merek">Nama Merek</label>
                        <input type="text"
                            class="form-control"
                            id="nama_merek"
                            name="nama_merek"
                            value="{{ request('nama_merek') }}"
                            placeholder="Cari nama merek...">
                    </div>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('merek.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
