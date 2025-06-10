@extends('layouts.admin')

@section('title', 'Edit Permission')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Permission</h4>
                <a href="{{ route('permissions.index') }}" class="btn btn-primary waves-effect waves-float waves-light">
                    <i data-feather="arrow-left"></i> Back to List
                </a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('permissions.update', $permission->id) }}" class="form form-horizontal">
                    @csrf
                    @method('PUT')
                    <div class="row mb-1">
                        <div class="col-sm-3">
                            <label class="col-form-label" for="name">Permission Name</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                id="name" 
                                name="name" 
                                placeholder="Enter permission name"
                                value="{{ old('name', $permission->name) }}" 
                                required />
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <small class="text-muted">Format: action_module (e.g., create_users, edit_roles)</small>
                        </div>
                    </div>

                    <div class="row mb-1">
                        <div class="col-sm-3">
                            <label class="col-form-label" for="guard_name">Guard Name</label>
                        </div>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('guard_name') is-invalid @enderror" 
                                id="guard_name" 
                                name="guard_name" 
                                placeholder="Enter guard name"
                                value="{{ old('guard_name', $permission->guard_name) }}" 
                                required />
                            @error('guard_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary me-1">Submit</button>
                            <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 