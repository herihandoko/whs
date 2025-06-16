<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('lokasi.index') }}">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label" for="lokasi_nama">Nama Lokasi</label>
                        <input type="text" class="form-control" id="lokasi_nama" name="lokasi_nama" value="{{ request('lokasi_nama') }}" placeholder="Cari nama lokasi...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label" for="lokasi_kota">Kota</label>
                        <input type="text" class="form-control" id="lokasi_kota" name="lokasi_kota" value="{{ request('lokasi_kota') }}" placeholder="Cari kota...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label" for="lokasi_provinsi">Provinsi</label>
                        <input type="text" class="form-control" id="lokasi_provinsi" name="lokasi_provinsi" value="{{ request('lokasi_provinsi') }}" placeholder="Cari provinsi...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label" for="lokasi_negara">Negara</label>
                        <input type="text" class="form-control" id="lokasi_negara" name="lokasi_negara" value="{{ request('lokasi_negara') }}" placeholder="Cari negara...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label" for="lokasi_kode_pos">Kode Pos</label>
                        <input type="text" class="form-control" id="lokasi_kode_pos" name="lokasi_kode_pos" value="{{ request('lokasi_kode_pos') }}" placeholder="Cari kode pos...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label" for="lokasi_telepon">Telepon</label>
                        <input type="text" class="form-control" id="lokasi_telepon" name="lokasi_telepon" value="{{ request('lokasi_telepon') }}" placeholder="Cari telepon...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label" for="lokasi_email">Email</label>
                        <input type="email" class="form-control" id="lokasi_email" name="lokasi_email" value="{{ request('lokasi_email') }}" placeholder="Cari email...">
                    </div>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('lokasi.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
