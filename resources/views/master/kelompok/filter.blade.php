
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('kelompok.index') }}">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label" for="kode_kelompok">Kode Kelompok</label>
                        <input type="text"
                            class="form-control"
                            id="kode_kelompok"
                            name="kode_kelompok"
                            value="{{ request('kode_kelompok') }}"
                            placeholder="Cari kode kelompok...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label" for="nama_kelompok">Nama Kelompok</label>
                        <input type="text"
                            class="form-control"
                            id="nama_kelompok"
                            name="nama_kelompok"
                            value="{{ request('nama_kelompok') }}"
                            placeholder="Cari nama kelompok...">
                    </div>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('kelompok.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
