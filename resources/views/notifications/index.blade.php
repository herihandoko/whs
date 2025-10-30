@extends('layouts.admin')

@section('title', 'Notifikasi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title d-inline-block">Notifikasi</h4>
                <button type="button" class="btn btn-primary float-end" onclick="markAllAsRead()">
                    <i data-feather="check"></i> Tandai Semua Dibaca
                </button>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        <div class="alert-body">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Work Order</th>
                                <th>Pesan</th>
                                <th>Tipe</th>
                                <th>Status</th>
                                <th>Waktu</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($notifications as $notification)
                            <tr class="{{ $notification->read_at ? '' : 'table-active' }}">
                                <td>{{ $loop->iteration + $notifications->firstItem() - 1 }}</td>
                                <td>
                                    @if($notification->data && isset($notification->data['url']))
                                        <a href="{{ $notification->data['url'] }}" class="fw-bolder" onclick="markAsReadAndRedirect('{{ $notification->id }}', '{{ $notification->data['url'] }}')">
                                            {{ $notification->data['work_order_number'] ?? 'N/A' }}
                                        </a>
                                    @else
                                        <span class="fw-bolder">{{ $notification->data['work_order_number'] ?? 'N/A' }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($notification->message)
                                        {{ $notification->message }}
                                    @elseif($notification->data && isset($notification->data['message']))
                                        {{ $notification->data['message'] }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>
                                    @switch($notification->action ?? $notification->data['type'] ?? '')
                                        @case('submitted')
                                            <span class="badge rounded-pill badge-light-info">Submitted</span>
                                            @break
                                        @case('approved')
                                            <span class="badge rounded-pill badge-light-success">Approved</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge rounded-pill badge-light-danger">Rejected</span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge rounded-pill badge-light-danger">Cancelled</span>
                                            @break
                                        @case('closed')
                                            <span class="badge rounded-pill badge-light-primary">Closed</span>
                                            @break
                                        @default
                                            <span class="badge rounded-pill badge-light-secondary">Other</span>
                                    @endswitch
                                </td>
                                <td>
                                    @if($notification->read_at)
                                        <span class="badge rounded-pill badge-light-success">Dibaca</span>
                                    @else
                                        <span class="badge rounded-pill badge-light-warning">Belum Dibaca</span>
                                    @endif
                                </td>
                                <td>{{ $notification->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if(!$notification->read_at)
                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="markAsRead('{{ $notification->id }}')">
                                            <i data-feather="check"></i> Tandai Dibaca
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada notifikasi</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-2">
                    {{ $notifications->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
function markAsRead(notificationId) {
    fetch(`{{ url('notifications') }}/${notificationId}/mark-as-read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function markAllAsRead() {
    if (confirm('Apakah Anda yakin ingin menandai semua notifikasi sebagai dibaca?')) {
        fetch('{{ route("notifications.mark-all-as-read") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}

function markAsReadAndRedirect(notificationId, url) {
    // Mark as read first
    fetch(`{{ url('notifications') }}/${notificationId}/mark-as-read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Redirect to the URL
            if (url && url !== '#' && url !== '' && url !== 'undefined') {
                window.location.href = url;
            }
        }
    })
    .catch(error => {
        console.error('Error marking notification as read:', error);
        // Still redirect even if marking as read fails
        if (url && url !== '#' && url !== '' && url !== 'undefined') {
            window.location.href = url;
        }
    });
}
</script>
@endpush
