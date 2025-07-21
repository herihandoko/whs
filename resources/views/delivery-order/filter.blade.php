<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
        <a class="heading-elements-toggle"><i class="la la-ellipsis-h font-medium-3"></i></a>
        <div class="heading-elements">
            <ul class="list-inline mb-0">
                <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
            </ul>
        </div>
    </div>

    <div class="card-content collapse show">
        <div class="card-body">
            <form id="filter-form" method="GET" action="{{ route('delivery-order.index') }}">
                <div class="row">
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Nomor DO</label>
                        <input type="text" class="form-control" name="nomor_do" value="{{ request('nomor_do') }}" placeholder="Cari nomor DO">
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Nomor PO</label>
                        <input type="text" class="form-control" name="nomor_po" value="{{ request('nomor_po') }}" placeholder="Cari nomor PO">
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Supplier</label>
                        <select name="supplier_id" class="form-control filter-select">
                            <option value="">Semua Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->nama_supplier }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control filter-select">
                            <option value="">Semua Status</option>
                            @foreach($statuses as $key => $status)
                                <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-control filter-select">
                            <option value="">Semua Priority</option>
                            @foreach($priorities as $key => $priority)
                                <option value="{{ $key }}" {{ request('priority') == $key ? 'selected' : '' }}>
                                    {{ $priority }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Tanggal DO</label>
                        <input type="date" class="form-control" name="tanggal_do" value="{{ request('tanggal_do') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-2 mb-1">
                        <label class="form-label">Estimasi Tiba</label>
                        <input type="date" class="form-control" name="tanggal_estimasi_tiba" value="{{ request('tanggal_estimasi_tiba') }}">
                    </div>
                    <div class="col-md-10 mb-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-1">
                            <i class="fas fa-search"></i> Filter
                        </button>&nbsp;
                        <a href="{{ route('delivery-order.index') }}" class="btn btn-warning ml-1">
                            <i class="fas fa-refresh"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div> 