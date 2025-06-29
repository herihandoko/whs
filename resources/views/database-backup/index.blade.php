@extends('layouts.admin')

@section('header')
<div class="content-header-left col-md-9 col-12 mb-2">
    <div class="row breadcrumbs-top">
        <div class="col-12">
            <h2 class="content-header-title float-start mb-0">Backup & Restore Database</h2>
            <div class="breadcrumb-wrapper">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Backup & Restore DB</li>
                </ol>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Flash Messages -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i data-feather="check-circle" class="me-50"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i data-feather="alert-circle" class="me-50"></i>
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<div class="row match-height">
    <div class="col-lg-4 col-md-6 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Database Info</h4>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li><strong>Name:</strong> {{ $databaseInfo['name'] }}</li>
                    <li><strong>Tables:</strong> {{ $databaseInfo['tables'] }}</li>
                    <li><strong>Total Size:</strong> {{ $databaseInfo['total_size_mb'] }} MB</li>
                </ul>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Backup Database</h4>
            </div>
            <div class="card-body">
                <!-- Debug info -->
                <div class="alert alert-info">
                    <strong>Debug Info:</strong><br>
                    - Form action: {{ route('database-backup.create') }}<br>
                    - CSRF token: {{ csrf_token() }}<br>
                    - User: {{ auth()->user()->name ?? 'Not logged in' }}<br>
                    - User roles: {{ auth()->user()->roles->pluck('name')->implode(', ') ?? 'No roles' }}
                </div>
                
                <!-- Test button untuk debug -->
                <button type="button" id="test-js" class="btn btn-info w-100 mb-2">
                    Test JavaScript
                </button>
                
                <!-- Simple form tanpa AJAX -->
                <form method="POST" action="{{ route('database-backup.create') }}" id="backup-form">
                    @csrf
                    <div class="mb-1">
                        <label for="type" class="form-label">Backup Type</label>
                        <select class="form-select" id="type" name="type">
                            <option value="full">Full (Structure & Data)</option>
                            <option value="structure">Structure Only</option>
                            <option value="data">Data Only</option>
                        </select>
                    </div>
                    <div class="mb-1">
                        <label for="description" class="form-label">Description (optional)</label>
                        <input type="text" class="form-control" id="description" name="description" placeholder="Backup description">
                    </div>
                    <button type="submit" class="btn btn-primary w-100" id="backup-btn">
                        <i data-feather="download-cloud" class="me-50"></i> Backup Now
                    </button>
                </form>
                
                <!-- Test form submission -->
                <button type="button" id="test-form" class="btn btn-warning w-100 mt-2">
                    Test Form Submission
                </button>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Restore Database</h4>
            </div>
            <div class="card-body">
                <form id="restore-upload-form" method="POST" action="{{ route('database-backup.import-structure') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-1">
                        <label for="sql_file" class="form-label">Upload SQL File</label>
                        <input type="file" class="form-control" id="sql_file" name="sql_file" accept=".sql" required>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">
                        <i data-feather="upload-cloud" class="me-50"></i> Import Structure
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8 col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Backup Files</h4>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>File</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th>Size</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($backups as $backup)
                        <tr>
                            <td>{{ $backup['filename'] }}</td>
                            <td>{{ ucfirst($backup['type'] ?? 'full') }}</td>
                            <td>{{ $backup['description'] ?? '-' }}</td>
                            <td>{{ $backup['created_at_formatted'] ?? '-' }}</td>
                            <td>{{ $backup['size_formatted'] ?? '-' }}</td>
                            <td>
                                <a href="{{ route('database-backup.download', $backup['filename']) }}" class="btn btn-sm btn-success" title="Download">
                                    <i data-feather="download"></i>
                                </a>
                                <button class="btn btn-sm btn-danger btn-delete-backup" data-filename="{{ $backup['filename'] }}" title="Delete">
                                    <i data-feather="trash-2"></i>
                                </button>
                                <button class="btn btn-sm btn-warning btn-restore-backup" data-filename="{{ $backup['filename'] }}" title="Restore">
                                    <i data-feather="refresh-ccw"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No backup files found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
console.log('=== DATABASE BACKUP JS LOADED ===');

// Test if jQuery is available
if (typeof $ === 'undefined') {
    console.error('jQuery is not loaded!');
    alert('ERROR: jQuery is not loaded!');
} else {
    console.log('jQuery version:', $.fn.jquery);
}

// Test if elements exist
$(document).ready(function() {
    console.log('Document ready!');
    
    // Check if form exists
    if ($('#backup-form').length === 0) {
        console.error('Backup form not found!');
        alert('ERROR: Backup form not found!');
    } else {
        console.log('Backup form found!');
        console.log('Form action:', $('#backup-form').attr('action'));
        console.log('Form method:', $('#backup-form').attr('method'));
    }
    
    // Check if buttons exist
    if ($('#test-js').length === 0) {
        console.error('Test button not found!');
    } else {
        console.log('Test button found!');
    }
    
    if ($('#backup-btn').length === 0) {
        console.error('Backup button not found!');
    } else {
        console.log('Backup button found!');
    }
    
    if ($('#test-form').length === 0) {
        console.error('Test form button not found!');
    } else {
        console.log('Test form button found!');
    }
});

// Setup CSRF token untuk AJAX request (untuk delete/restore)
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Fallback function untuk SweetAlert2
function showAlert(title, text, icon, callback) {
    console.log('showAlert called:', title, text, icon);
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: title,
            text: text,
            icon: icon,
            confirmButtonText: 'OK'
        }).then(callback);
    } else {
        alert(title + ': ' + text);
        if (callback) callback();
    }
}

// Test button untuk debug
$('#test-js').on('click', function() {
    console.log('=== TEST BUTTON CLICKED ===');
    alert('JavaScript is working! jQuery version: ' + $.fn.jquery);
    
    // Test AJAX
    $.ajax({
        url: '{{ route('database-backup.index') }}',
        method: 'GET',
        success: function() {
            console.log('AJAX test successful');
            alert('AJAX is working!');
        },
        error: function(xhr) {
            console.log('AJAX test failed:', xhr);
            alert('AJAX test failed: ' + xhr.status);
        }
    });
});

// Test form submission
$('#test-form').on('click', function() {
    console.log('=== TEST FORM SUBMISSION ===');
    
    var form = $('#backup-form');
    console.log('Form action:', form.attr('action'));
    console.log('Form method:', form.attr('method'));
    console.log('Form data:', form.serialize());
    
    // Try to submit form programmatically
    form.submit();
});

// Monitor form submission
$('#backup-form').on('submit', function(e) {
    console.log('=== FORM SUBMIT EVENT TRIGGERED ===');
    console.log('Form action:', $(this).attr('action'));
    console.log('Form method:', $(this).attr('method'));
    console.log('Form data:', $(this).serialize());
    
    // Don't prevent default - let it submit normally
    console.log('Allowing form to submit normally...');
});

// Monitor button click
$('#backup-btn').on('click', function(e) {
    console.log('=== BACKUP BUTTON CLICKED ===');
    console.log('Button text:', $(this).text());
    console.log('Button type:', $(this).attr('type'));
    
    // Don't prevent default - let it submit normally
    console.log('Allowing button click to proceed...');
});

// AJAX delete dengan konfirmasi
$('.btn-delete-backup').on('click', function() {
    console.log('Delete button clicked');
    var filename = $(this).data('filename');
    var btn = $(this);
    
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus backup file: ' + filename + '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                deleteBackup(filename, btn);
            }
        });
    } else {
        if (confirm('Apakah Anda yakin ingin menghapus backup file: ' + filename + '?')) {
            deleteBackup(filename, btn);
        }
    }
});

function deleteBackup(filename, btn) {
    console.log('deleteBackup called:', filename);
    btn.prop('disabled', true);
    $.ajax({
        url: '{{ url('database-backup/delete') }}/' + filename,
        method: 'DELETE',
        success: function(res) {
            showAlert('Deleted!', 'Backup file berhasil dihapus.', 'success', function() {
                window.location.reload();
            });
        },
        error: function(xhr) {
            btn.prop('disabled', false);
            showAlert('Error!', xhr.responseJSON?.message || 'Gagal menghapus backup file.', 'error');
        }
    });
}

// AJAX restore dengan konfirmasi
$('.btn-restore-backup').on('click', function() {
    console.log('Restore button clicked');
    var filename = $(this).data('filename');
    var btn = $(this);
    
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'PERINGATAN!',
            text: 'Restore database akan mengganti seluruh data yang ada dengan data dari backup. Proses ini tidak dapat dibatalkan! Apakah Anda yakin ingin melanjutkan?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f39c12',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Restore!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                restoreBackup(filename, btn);
            }
        });
    } else {
        if (confirm('PERINGATAN! Restore database akan mengganti seluruh data yang ada dengan data dari backup. Proses ini tidak dapat dibatalkan! Apakah Anda yakin ingin melanjutkan?')) {
            restoreBackup(filename, btn);
        }
    }
});

function restoreBackup(filename, btn) {
    console.log('restoreBackup called:', filename);
    btn.prop('disabled', true);
    $.ajax({
        url: '{{ route('database-backup.restore') }}',
        method: 'POST',
        data: { filename: filename },
        timeout: 600000, // 10 menit untuk restore
        success: function(res) {
            showAlert('Success!', res.message || 'Database berhasil di-restore!', 'success', function() {
                window.location.reload();
            });
        },
        error: function(xhr, textStatus) {
            btn.prop('disabled', false);
            var errorMessage = 'Restore gagal!';
            
            if (textStatus === 'timeout') {
                errorMessage = 'Proses restore terlalu lama. Silakan cek status database secara manual.';
            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }
            
            showAlert('Error!', errorMessage, 'error');
        }
    });
}

console.log('=== DATABASE BACKUP JS INITIALIZATION COMPLETE ===');
</script>
@endpush 