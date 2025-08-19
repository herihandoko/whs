@extends('layouts.admin')

@section('title', 'Stock Opname')

@section('content')
<div class="row">
    <div class="col-12">
        @include('stock-opname.filter')
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Stock Opname</h4>
                </div>
                @can('create_stock_opname')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('stock-opname.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Buat Stock Opname
                            </span>
                        </a>
                    </div>
                </div>
                @endcan
            </div>
            <div class="card-body">
                <br/>

                @if($stockOpnames->count() > 0)
                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Opname</th>
                                <th>Title</th>
                                <th>Lokasi</th>
                                <th>Tanggal Opname</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Created By</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stockOpnames as $index => $stockOpname)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <a href="{{ route('stock-opname.show', $stockOpname->id) }}" class="text-primary font-weight-bold">
                                        {{ $stockOpname->nomor_opname }}
                                    </a>
                                </td>
                                <td>{{ $stockOpname->title }}</td>
                                <td>{{ $stockOpname->lokasi->lokasi_nama ?? '-' }}</td>
                                <td>{{ $stockOpname->tanggal_opname ? $stockOpname->tanggal_opname->format('d/m/Y') : '-' }}</td>
                                <td>
                                    <span class="badge {{ $stockOpname->status_badge_class }}">
                                        {{ $stockOpname->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $stockOpname->getProgressPercentage() }}%"
                                             aria-valuenow="{{ $stockOpname->getProgressPercentage() }}" 
                                             aria-valuemin="0" aria-valuemax="100">
                                            {{ $stockOpname->getProgressPercentage() }}%
                                        </div>
                                    </div>
                                    <small class="text-muted">
                                        {{ $stockOpname->getCountedItems() }}/{{ $stockOpname->getTotalItems() }} items
                                    </small>
                                </td>
                                <td>{{ $stockOpname->creator->name ?? '-' }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('stock-opname.show', $stockOpname->id) }}">
                                                <i data-feather="eye" class="me-50"></i>
                                                <span>Detail</span>
                                            </a>
                                            
                                            @if($stockOpname->status === 'draft')
                                                @can('edit_stock_opname')
                                                <a class="dropdown-item" href="{{ route('stock-opname.edit', $stockOpname->id) }}">
                                                    <i data-feather="edit-2" class="me-50"></i>
                                                    <span>Edit</span>
                                                </a>
                                                @endcan
                                                
                                                @if($stockOpname->canBeStarted())
                                                <form action="{{ route('stock-opname.start', $stockOpname->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item" onclick="return confirmStart(event)">
                                                        <i data-feather="play" class="me-50"></i>
                                                        <span>Start</span>
                                                    </button>
                                                </form>
                                                @endif
                                            @endif
                                            
                                            @if($stockOpname->status === 'in_progress')
                                                @if($stockOpname->canBeCompleted())
                                                <form action="{{ route('stock-opname.complete', $stockOpname->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item" onclick="return confirmComplete(event)">
                                                        <i data-feather="check" class="me-50"></i>
                                                        <span>Complete</span>
                                                    </button>
                                                </form>
                                                @endif
                                            @endif
                                            
                                            @if(in_array($stockOpname->status, ['draft', 'in_progress']))
                                                <form action="{{ route('stock-opname.cancel', $stockOpname->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirmCancel(event)">
                                                        <i data-feather="x" class="me-50"></i>
                                                        <span>Cancel</span>
                                                    </button>
                                                </form>
                                            @endif
                                            
                                            @if($stockOpname->status === 'completed' && !$stockOpname->approved_by)
                                                @can('approve_stock_opname')
                                                <form action="{{ route('stock-opname.approve', $stockOpname->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-success" onclick="return confirmApprove(event)">
                                                        <i data-feather="check-circle" class="me-50"></i>
                                                        <span>Approve</span>
                                                    </button>
                                                </form>
                                                @endcan
                                            @endif
                                            
                                            <div class="dropdown-divider"></div>
                                            
                                            <a class="dropdown-item" href="{{ route('stock-opname.print-browser', $stockOpname->id) }}" target="_blank">
                                                <i data-feather="printer" class="me-50"></i>
                                                <span>Print Browser</span>
                                            </a>
                                            <a class="dropdown-item" href="{{ route('stock-opname.print', $stockOpname->id) }}" target="_blank">
                                                <i data-feather="download" class="me-50"></i>
                                                <span>Print PDF</span>
                                            </a>
                                            
                                            @if($stockOpname->status === 'draft')
                                                @can('delete_stock_opname')
                                                <div class="dropdown-divider"></div>
                                                <form action="{{ route('stock-opname.destroy', $stockOpname->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger" onclick="return confirmDelete(event)">
                                                        <i data-feather="trash-2" class="me-50"></i>
                                                        <span>Delete</span>
                                                    </button>
                                                </form>
                                                @endcan
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $stockOpnames->appends(request()->query())->links() }}
                </div>
                @else
                <div class="text-center py-4">
                    <i class="feather icon-inbox" style="font-size: 48px; color: #ccc;"></i>
                    <h5 class="mt-2">Tidak ada data Stock Opname</h5>
                    <p class="text-muted">Belum ada Stock Opname yang dibuat.</p>
                    @can('create_stock_opname')
                    <a href="{{ route('stock-opname.create') }}" class="btn btn-primary">
                        <i class="feather icon-plus"></i> Buat Stock Opname Pertama
                    </a>
                    @endcan
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Show SweetAlert for session messages
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif
    
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}'
        });
    @endif
    
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Auto-submit filter form on change
    $('.filter-form select, .filter-form input[type="date"]').change(function() {
        $('.filter-form').submit();
    });
});

// SweetAlert confirmation functions
function confirmStart(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Mulai Stock Opname ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Mulai!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.closest('form').submit();
        }
    });
}

function confirmComplete(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Selesaikan Stock Opname ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Selesaikan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.closest('form').submit();
        }
    });
}

function confirmCancel(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Batalkan Stock Opname ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Batalkan!',
        cancelButtonText: 'Tidak'
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.closest('form').submit();
        }
    });
}

function confirmApprove(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Approve Stock Opname ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Approve!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.closest('form').submit();
        }
    });
}

function confirmDelete(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Hapus Stock Opname ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.closest('form').submit();
        }
    });
}
</script>
@endpush
