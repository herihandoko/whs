@extends('layouts.admin')

@section('header')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">Activities</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Activities</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        @include('activities.filter')
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">User Activities / Log</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive mt-1" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>User</th>
                                <th>Deskripsi</th>
                                <th>Properties</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($activities as $activity)
                            <tr>
                                <td>{{ $activity->created_at->format('Y-m-d H:i:s') }}</td>
                                <td>{{ optional($activity->causer)->name ?? '-' }}</td>
                                <td>{{ $activity->description }}</td>
                                <td><pre style="white-space: pre-wrap; word-break: break-all;">{{ json_encode($activity->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada aktivitas.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-2">
                    {{ $activities->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
