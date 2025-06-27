<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('inventory.index') }}">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Part</label>
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Cari nomor part atau nama part...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Status Stock</label>
                    <select name="stock_status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('stock_status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="low_stock" {{ request('stock_status') == 'low_stock' ? 'selected' : '' }}>Stok Menipis</option>
                        <option value="out_of_stock" {{ request('stock_status') == 'out_of_stock' ? 'selected' : '' }}>Habis</option>
                    </select>
                </div>
                @if(auth()->user()->hasRole('super-admin'))
                <div class="col-md-3 mb-1">
                    <label class="form-label">Lokasi</label>
                    <select name="lokasi_id" class="form-control">
                        <option value="">Semua Lokasi</option>
                        @foreach($lokasi as $loc)
                        <option value="{{ $loc->id }}" {{ request('lokasi_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->lokasi_nama }}
                        </option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('inventory.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div> 