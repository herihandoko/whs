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
                    <label class="form-label">Unit</label>
                    <select name="unit_code" class="form-control">
                        <option value="">Semua Unit</option>
                        @foreach(\App\Models\MasterUnit::all() as $unit)
                            <option value="{{ $unit->kode_unit }}" {{ request('unit_code') == $unit->kode_unit ? 'selected' : '' }}>
                                {{ $unit->kode_unit }} - {{ $unit->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <label class="form-label">Keperluan</label>
                    <input type="text" class="form-control" name="keperluan" value="{{ request('keperluan') }}" placeholder="Cari keperluan...">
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