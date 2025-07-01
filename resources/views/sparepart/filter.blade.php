
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('sparepart.index') }}">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Part</label>
                    <input type="text" class="form-control" name="nomor_part" value="{{ request('nomor_part') }}" placeholder="Cari nomor part...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nama Part</label>
                    <input type="text" class="form-control" name="nama_part" value="{{ request('nama_part') }}" placeholder="Cari nama part...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Merek</label>
                    <select name="merek_id" class="form-control">
                        <option value="">Semua Merek</option>
                        @foreach($mereks as $merek)
                        <option value="{{ $merek->id }}" {{ request('merek_id') == $merek->id ? 'selected' : '' }}>
                            {{ $merek->nama_merek }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Jenis</label>
                    <select name="jenis_id" class="form-control">
                        <option value="">Semua Jenis</option>
                        @foreach($jenisBarangs as $jenis)
                        <option value="{{ $jenis->id }}" {{ request('jenis_id') == $jenis->id ? 'selected' : '' }}>
                            {{ $jenis->nama_jenis }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Kelompok</label>
                    <select name="kelompok_id" class="form-control">
                        <option value="">Semua Kelompok</option>
                        @foreach($kelompoks as $kelompok)
                        <option value="{{ $kelompok->id }}" {{ request('kelompok_id') == $kelompok->id ? 'selected' : '' }}>
                            {{ $kelompok->nama_kelompok }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-control">
                        <option value="">Semua Supplier</option>
                        @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->nama_supplier }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Satuan</label>
                    <select name="satuan_id" class="form-control">
                        <option value="">Semua Satuan</option>
                        @foreach($satuans as $satuan)
                        <option value="{{ $satuan->id }}" {{ request('satuan_id') == $satuan->id ? 'selected' : '' }}>
                            {{ $satuan->nama_satuan }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('sparepart.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
