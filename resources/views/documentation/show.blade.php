@extends('layouts.admin')

@section('title', $title)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">{{ $title }}</h4>
                    <small class="text-muted">{{ $filename }}</small>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('documentation.index') }}" class="dt-button btn btn-warning">
                            <span>
                                <i data-feather="arrow-left"></i> Back to Documentation
                            </span>
                        </a>
                        <a href="{{ route('documentation.download', $filename) }}" class="dt-button btn btn-primary ms-1">
                            <span>
                                <i data-feather="download"></i> Download
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="documentation-content">
                    {!! $htmlContent !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<style>
.documentation-content {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: #333;
}

.documentation-content h1 {
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 10px;
    margin-bottom: 20px;
    font-size: 2.2rem;
    font-weight: 600;
}

.documentation-content h2 {
    color: #34495e;
    border-bottom: 1px solid #ecf0f1;
    padding-bottom: 8px;
    margin-top: 30px;
    margin-bottom: 15px;
    font-size: 1.8rem;
    font-weight: 500;
}

.documentation-content h3 {
    color: #2c3e50;
    margin-top: 25px;
    margin-bottom: 12px;
    font-size: 1.4rem;
    font-weight: 500;
}

.documentation-content p {
    margin-bottom: 15px;
    text-align: justify;
}

.documentation-content ul {
    margin-bottom: 15px;
    padding-left: 20px;
}

.documentation-content li {
    margin-bottom: 8px;
}

.documentation-content code {
    background-color: #f8f9fa;
    color: #e83e8c;
    padding: 2px 6px;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    font-size: 0.9em;
}

.documentation-content pre {
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 6px;
    padding: 15px;
    margin: 15px 0;
    overflow-x: auto;
}

.documentation-content pre code {
    background-color: transparent;
    color: #333;
    padding: 0;
}

.documentation-content strong {
    font-weight: 600;
    color: #2c3e50;
}

.documentation-content em {
    font-style: italic;
    color: #7f8c8d;
}

.documentation-content a {
    color: #3498db;
    text-decoration: none;
}

.documentation-content a:hover {
    color: #2980b9;
    text-decoration: underline;
}

/* Table styling */
.documentation-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 15px 0;
    background-color: white;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.documentation-content th {
    background-color: #3498db;
    color: white;
    padding: 12px;
    text-align: left;
    font-weight: 600;
}

.documentation-content td {
    padding: 12px;
    border-bottom: 1px solid #ecf0f1;
}

.documentation-content tr:hover {
    background-color: #f8f9fa;
}

/* Blockquote styling */
.documentation-content blockquote {
    border-left: 4px solid #3498db;
    margin: 15px 0;
    padding: 10px 20px;
    background-color: #f8f9fa;
    font-style: italic;
}

/* Responsive */
@media (max-width: 768px) {
    .documentation-content h1 {
        font-size: 1.8rem;
    }
    
    .documentation-content h2 {
        font-size: 1.5rem;
    }
    
    .documentation-content h3 {
        font-size: 1.2rem;
    }
    
    .documentation-content table {
        font-size: 0.9rem;
    }
    
    .documentation-content th,
    .documentation-content td {
        padding: 8px;
    }
}
</style>
@endpush 