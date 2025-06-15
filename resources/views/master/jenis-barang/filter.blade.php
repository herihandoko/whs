
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('jenis-barang.index') }}">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label" for="nama_jenis">Nama Jenis</label>
                        <input type="text"
                            class="form-control"
                            id="nama_jenis"
                            name="nama_jenis"
                            value="{{ request('nama_jenis') }}"
                            placeholder="Cari nama jenis...">
                    </div>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('jenis-barang.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
