<!-- Filter Form -->
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('jabatan.index') }}">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label">Kode Jabatan</label>
                        <input type="text" class="form-control" name="kode" value="{{ request('kode') }}" placeholder="Cari kode jabatan...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label">Nama Jabatan</label>
                        <input type="text" class="form-control" name="nama" value="{{ request('nama') }}" placeholder="Cari nama jabatan...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-1">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('jabatan.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div> 