@extends('layouts.admin')

@section('title', 'Documentation')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Documentation</h4>
                <p class="card-text">Pilih dokumentasi yang ingin Anda baca</p>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($files as $file)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0">
                                        <i data-feather="file-text" class="me-1 text-primary"></i>
                                        {{ $file['title'] }}
                                    </h5>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('documentation.show', $file['name']) }}">
                                                <i data-feather="eye" class="me-50"></i>
                                                <span>View</span>
                                            </a>
                                            <a class="dropdown-item" href="{{ route('documentation.download', $file['name']) }}">
                                                <i data-feather="download" class="me-50"></i>
                                                <span>Download</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <p class="card-text text-muted small">
                                    <i data-feather="calendar" class="me-1"></i>
                                    Modified: {{ \Carbon\Carbon::parse($file['modified'])->format('d M Y H:i') }}
                                </p>
                                <p class="card-text text-muted small">
                                    <i data-feather="file" class="me-1"></i>
                                    Size: {{ number_format($file['size'] / 1024, 2) }} KB
                                </p>
                                <a href="{{ route('documentation.show', $file['name']) }}" class="btn btn-primary btn-sm">
                                    <i data-feather="book-open" class="me-1"></i>
                                    Read Documentation
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i data-feather="file-text" class="text-muted" style="width: 64px; height: 64px;"></i>
                            <h5 class="mt-2 text-muted">No documentation found</h5>
                            <p class="text-muted">Documentation files will appear here once they are added to the docs folder.</p>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
.card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
</style>
@endpush 