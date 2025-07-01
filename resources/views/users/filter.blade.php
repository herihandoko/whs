 <!-- Filter Form -->
 <div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('users.index') }}">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label">Nama User</label>
                        <input type="text" class="form-control" name="name" value="{{ request('name') }}" placeholder="Cari nama user...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label">Email</label>
                            <input type="text" class="form-control" name="email" value="{{ request('email') }}" placeholder="Cari email user...">
                    </div>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
