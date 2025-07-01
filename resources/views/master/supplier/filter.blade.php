<!-- Filter Form -->
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('supplier.index') }}">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-1">
                        <label class="form-label">Nama Supplier</label>
                            <input type="text" class="form-control" name="nama_supplier" value="{{ request('nama_supplier') }}" placeholder="Cari nama supplier...">
                    </div>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('supplier.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>