
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('jenis-unit.index') }}">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label" for="nama">Nama Jenis Unit</label>
                        <input type="text"
                            class="form-control"
                            id="nama"
                            name="nama"
                            value="{{ request('nama') }}"
                            placeholder="Cari nama jenis unit...">
                    </div>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('jenis-unit.index') }}" class="btn btn-warning">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
