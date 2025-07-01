@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Dashboard Test</div>
                <div class="card-body">
                    <h5>Welcome {{ Auth::user()->name }}!</h5>
                    <p>You are successfully logged in.</p>
                    <p>Email: {{ Auth::user()->email }}</p>
                    <p>Role: {{ Auth::user()->roles->first()->name ?? 'User' }}</p>
                    
                    <div class="mt-3">
                        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 