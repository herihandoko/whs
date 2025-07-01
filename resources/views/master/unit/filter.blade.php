
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('unit.index') }}">
            <div class="row">
                <div class="col-md-4 mb-1">
                    <label class="form-label">Kode Unit</label>
                    <input type="text" class="form-control" name="kode_unit" value="{{ request('kode_unit') }}" placeholder="Cari kode unit...">
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">Nama Unit</label>
                    <input type="text" class="form-control" name="nama_unit" value="{{ request('nama_unit') }}" placeholder="Cari nama unit...">
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">Merek</label>
                    <select name="kode_merek" class="form-control">
                        <option value="">Semua Merek</option>
                        @foreach($merek as $m)
                        <option value="{{ $m->kode_merek }}" {{ request('kode_merek') == $m->kode_merek ? 'selected' : '' }}>
                            {{ $m->nama_merek }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">Jenis Unit</label>
                    <select name="id_jenis_unit" class="form-control">
                        <option value="">Semua Jenis Unit</option>
                        @foreach($jenisUnit as $ju)
                        <option value="{{ $ju->id }}" {{ request('id_jenis_unit') == $ju->id ? 'selected' : '' }}>
                            {{ $ju->nama }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-1">
                    <label class="form-label">Serial Number</label>
                    <input type="text" class="form-control" name="serial_number" value="{{ request('serial_number') }}" placeholder="Cari serial number...">
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('unit.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
