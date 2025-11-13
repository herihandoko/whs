@extends('layouts.admin')

@section('title', 'View Environment Variables')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <i data-feather="file-text" class="me-1"></i>
                    Environment Variables (.env)
                </h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i data-feather="info" class="me-1"></i>
                    <strong>Info:</strong> Halaman ini menampilkan semua variabel dan nilai dari file .env
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 40%;">Variable</th>
                                <th style="width: 60%;">Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($envVars as $key => $value)
                            <tr>
                                <td><code>{{ $key }}</code></td>
                                <td>
                                    @if(strlen($value) > 100)
                                        <span class="text-truncate d-inline-block" style="max-width: 500px;" title="{{ $value }}">
                                            {{ $value }}
                                        </span>
                                        <button class="btn btn-sm btn-outline-primary ms-2" onclick="copyToClipboard('{{ addslashes($value) }}')">
                                            <i data-feather="copy" class="feather-sm"></i> Copy
                                        </button>
                                    @else
                                        <code>{{ $value }}</code>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center">Tidak ada variabel environment ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <p class="text-muted">
                        <small>
                            <i data-feather="alert-circle" class="feather-sm me-1"></i>
                            Total: <strong>{{ count($envVars) }}</strong> variabel
                        </small>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
function copyToClipboard(text) {
    // Create a temporary textarea element
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    
    try {
        document.execCommand('copy');
        // Show success message
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Copied!',
                text: 'Value copied to clipboard',
                showConfirmButton: false,
                timer: 2000
            });
        } else {
            alert('Value copied to clipboard!');
        }
    } catch (err) {
        // Fallback for modern browsers
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Copied!',
                        text: 'Value copied to clipboard',
                        showConfirmButton: false,
                        timer: 2000
                    });
                } else {
                    alert('Value copied to clipboard!');
                }
            });
        } else {
            alert('Failed to copy. Please copy manually.');
        }
    }
    
    document.body.removeChild(textarea);
}

$(document).ready(function() {
    // Initialize feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
});
</script>
@endpush

