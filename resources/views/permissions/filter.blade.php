<!-- Filter Form -->
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Filter</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('permissions.index') }}">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label">Nama Permission</label>
                        <input type="text" class="form-control" name="name" value="{{ request('name') }}" placeholder="Cari nama permission...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-1">
                        <label class="form-label">Permission Group</label>
                        <select class="form-control" name="group">
                            <option value="">Semua Group</option>
                            @foreach($permissionGroups ?? [] as $group)
                                <option value="{{ $group->name }}" {{ request('group') == $group->name ? 'selected' : '' }}>
                                    {{ $group->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-12 mt-1 align-self-end">
                    <button type="submit" class="btn btn-primary waves-effect waves-float waves-light">
                        <i data-feather="search"></i> Cari
                    </button>
                    <a href="{{ route('permissions.index') }}" class="btn btn-warning waves-effect waves-float waves-light">
                        <i data-feather="refresh-ccw"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>