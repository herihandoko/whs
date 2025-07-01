<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('purchase-order.index') }}" id="filterForm">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor PO</label>
                    <input type="text" class="form-control" name="nomor_po" value="{{ request('nomor_po') }}" placeholder="Cari nomor PO...">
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
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-control">
                        <option value="">Semua Priority</option>
                        @foreach($priorities as $key => $label)
                            <option value="{{ $key }}" {{ request('priority') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal PO</label>
                    <input type="date" class="form-control" name="tanggal_po" value="{{ request('tanggal_po') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Dibutuhkan</label>
                    <input type="date" class="form-control" name="tanggal_dibutuhkan" value="{{ request('tanggal_dibutuhkan') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Range Tanggal</label>
                    <select name="date_range" class="form-control">
                        <option value="">Semua Tanggal</option>
                        <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="week" {{ request('date_range') == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                        <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                        <option value="quarter" {{ request('date_range') == 'quarter' ? 'selected' : '' }}>Kuartal Ini</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Dibuat</label>
                    <input type="date" class="form-control" name="created_at" value="{{ request('created_at') }}">
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('purchase-order.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Auto submit filter form when select changes
document.querySelectorAll('#filterForm select').forEach(select => {
    select.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
});
</script> 