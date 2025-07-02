<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('order-list.index') }}">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor OL</label>
                    <input type="text" class="form-control" name="nomor_ol" value="{{ request('nomor_ol') }}" placeholder="Cari nomor OL...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Unit Code</label>
                    <input type="text" class="form-control" name="unit_code" value="{{ request('unit_code') }}" placeholder="Cari unit code...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Unit Name</label>
                    <input type="text" class="form-control" name="unit_name" value="{{ request('unit_name') }}" placeholder="Cari unit name...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Serial Number</label>
                    <input type="text" class="form-control" name="serial_number" value="{{ request('serial_number') }}" placeholder="Cari serial number...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option value="">Semua Category</option>
                        <option value="urgent" {{ request('category') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                        <option value="normal" {{ request('category') == 'normal' ? 'selected' : '' }}>Normal</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                        <option value="processed_to_po" {{ request('status') == 'processed_to_po' ? 'selected' : '' }}>Processed to PO</option>
                        <option value="outstanding_po" {{ request('status') == 'outstanding_po' ? 'selected' : '' }}>Outstanding PO</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal OL</label>
                    <input type="date" class="form-control" name="tanggal_ol" value="{{ request('tanggal_ol') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Dibuat</label>
                    <input type="date" class="form-control" name="created_at" value="{{ request('created_at') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Sparepart</label>
                    <input type="text" class="form-control" name="nomor_sparepart" value="{{ request('nomor_sparepart') }}" placeholder="Cari nomor sparepart...">
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('order-list.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div> 