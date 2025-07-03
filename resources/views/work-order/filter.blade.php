<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('work-order.index') }}">
            <div class="row">
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor WO</label>
                    <input type="text" class="form-control" name="nomor_permohonan" value="{{ request('nomor_permohonan') }}" placeholder="Cari nomor WO...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Periode</label>
                    <input type="date" class="form-control" name="tanggal_periode" value="{{ request('tanggal_periode') }}">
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
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Requested By</label>
                    <input type="text" class="form-control" name="requested_by" value="{{ request('requested_by') }}" placeholder="Cari requested by...">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Tanggal Dibuat</label>
                    <input type="date" class="form-control" name="created_at" value="{{ request('created_at') }}">
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Nomor Sparepart</label>
                    <input type="text" class="form-control" name="nomor_part" value="{{ request('nomor_part') }}" placeholder="Cari nomor sparepart...">
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('work-order.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div> 