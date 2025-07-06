<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('brand.index') }}">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label" for="nama_brand">Nama Brand</label>
                        <input type="text"
                            class="form-control"
                            id="nama_brand"
                            name="nama_brand"
                            value="{{ request('nama_brand') }}"
                            placeholder="Cari nama brand...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label" for="keterangan">Keterangan</label>
                        <input type="text"
                            class="form-control"
                            id="keterangan"
                            name="keterangan"
                            value="{{ request('keterangan') }}"
                            placeholder="Cari keterangan...">
                    </div>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('brand.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div> 