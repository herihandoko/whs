<!-- BEGIN: Header-->
<nav class="header-navbar navbar navbar-expand-lg align-items-center floating-nav navbar-light navbar-shadow container-xxl">
    <div class="navbar-container d-flex content">
        <div class="bookmark-wrapper d-flex align-items-center">
            <ul class="nav navbar-nav d-xl-none">
                <li class="nav-item"><a class="nav-link menu-toggle" href="#"><i class="ficon" data-feather="menu"></i></a></li>
            </ul>
        </div>
        <ul class="nav navbar-nav align-items-center ms-auto">
            <li class="nav-item dropdown dropdown-location">
                <a class="nav-link dropdown-toggle" id="dropdown-location" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i data-feather="map-pin" style="width: 16px; height: 16px;"></i>
                    <span class="selected-location">
                        @if(Auth::user()->lokasi)
                            {{ Auth::user()->lokasi->lokasi_nama }}
                        @else
                            Lokasi
                        @endif
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-location">
                    @if(Auth::user()->lokasi)
                        <div class="dropdown-item">
                            <i data-feather="map-pin" style="width: 14px; height: 14px; margin-right: 8px;"></i>
                            <strong>{{ Auth::user()->lokasi->lokasi_nama }}</strong>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="dropdown-item text-muted" style="font-size: 11px;">
                            <i data-feather="map-pin" style="width: 10px; height: 10px; margin-right: 6px;"></i>
                            {{ Auth::user()->lokasi->lokasi_kota }}, {{ Auth::user()->lokasi->lokasi_provinsi }}
                        </div>
                        <div class="dropdown-item text-muted" style="font-size: 11px;">
                            <i data-feather="info" style="width: 10px; height: 10px; margin-right: 6px;"></i>
                            Lokasi saat ini
                        </div>
                    @else
                        <div class="dropdown-item text-muted">
                            <i data-feather="alert-circle" style="width: 14px; height: 14px; margin-right: 8px;"></i>
                            Lokasi tidak tersedia
                        </div>
                    @endif
                </div>
            </li>
            <!-- Notification Dropdown -->
            <li class="nav-item dropdown dropdown-notification me-25">
                <a class="nav-link" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bell ficon">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span class="badge badge-light-danger rounded-pill" id="notification-count" style="display: none;">0</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-media dropdown-menu-end">
                    <li class="dropdown-menu-header">
                        <div class="dropdown-header d-flex">
                            <h4 class="notification-title mb-0 me-auto">Notifikasi</h4>
                            <div class="badge rounded-pill badge-light-primary" id="notification-total-count">0</div>
                        </div>
                    </li>
                    <li class="scrollable-container media-list" id="notification-list">
                        <!-- Notifications will be loaded here -->
                    </li>
                    <li class="dropdown-menu-footer">
                        <a class="btn btn-primary w-100" href="{{ route('notifications.index') }}">Lihat Semua</a>
                    </li>
                </ul>
            </li>
            
            <li class="nav-item dropdown dropdown-user">
                <a class="nav-link dropdown-toggle dropdown-user-link" id="dropdown-user" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="user-nav d-sm-flex d-none">
                        <span class="user-name fw-bolder">{{ Auth::user()->name }}</span>
                        <span class="user-status">{{ Auth::user()->roles->first()->name }}</span>
                    </div>
                    <span class="avatar">
                        <img class="round" src="{{ asset('app-assets/images/portrait/small/avatar-s-11.jpg') }}" alt="avatar" height="40" width="40">
                        <span class="avatar-status-online"></span>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown-user">
                    <a class="dropdown-item" href="{{ route('profile.show') }}">
                        <i class="me-50" data-feather="user"></i> Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    @if(session('impersonate'))
                        <a class="dropdown-item" href="{{ route('users.switchBackAdmin') }}">
                            <i class="me-50" data-feather="log-out"></i> Kembali ke Admin
                        </a>
                        <div class="dropdown-divider"></div>
                    @endif
                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="me-50" data-feather="power"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>
<!-- END: Header-->

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load notifications on page load
    loadNotifications();
    
    // Refresh notifications every 30 seconds
    setInterval(loadNotifications, 30000);
    
    function loadNotifications() {
        // Load unread count
        fetch('{{ route("notifications.unread-count") }}')
            .then(response => response.json())
            .then(data => {
                const countElement = document.getElementById('notification-count');
                const totalCountElement = document.getElementById('notification-total-count');
                const sidebarCountElement = document.getElementById('sidebar-notification-count');
                
                if (data.count > 0) {
                    countElement.textContent = data.count;
                    countElement.style.display = 'inline';
                    totalCountElement.textContent = data.count;
                    
                    // Update sidebar badge
                    if (sidebarCountElement) {
                        sidebarCountElement.textContent = data.count;
                        sidebarCountElement.style.display = 'inline';
                    }
                } else {
                    countElement.style.display = 'none';
                    totalCountElement.textContent = '0';
                    
                    // Hide sidebar badge
                    if (sidebarCountElement) {
                        sidebarCountElement.style.display = 'none';
                    }
                }
            })
            .catch(error => {
                console.error('Error loading notification count:', error);
            });
        
        // Load recent notifications
        fetch('{{ route("notifications.recent") }}')
            .then(response => response.json())
            .then(data => {
                const notificationList = document.getElementById('notification-list');
                
                if (data.length === 0) {
                    notificationList.innerHTML = '<li class="dropdown-item">Tidak ada notifikasi baru</li>';
                    return;
                }
                
                // Clear existing content
                notificationList.innerHTML = '';
                
                // Add notifications using createElement for safety
                data.forEach(notification => {
                    const li = document.createElement('li');
                    li.className = 'dropdown-item';
                    li.style.cursor = 'pointer';
                    li.setAttribute('data-id', notification.id);
                    li.setAttribute('data-url', notification.url || '');
                    
                    // Create structure using createElement to avoid innerHTML issues
                    const div = document.createElement('div');
                    div.className = 'd-flex';
                    
                    const avatarDiv = document.createElement('div');
                    avatarDiv.className = 'me-1';
                    avatarDiv.innerHTML = `
                        <div class="avatar">
                            <div class="avatar-content">
                                <i data-feather="bell" class="text-primary"></i>
                            </div>
                        </div>
                    `;
                    
                    const contentDiv = document.createElement('div');
                    contentDiv.className = 'd-flex flex-column';
                    
                    const titleSpan = document.createElement('span');
                    titleSpan.className = 'fw-bolder';
                    titleSpan.textContent = notification.work_order_number || 'N/A';
                    
                    const messageSmall = document.createElement('small');
                    messageSmall.className = 'text-muted';
                    messageSmall.textContent = notification.message || 'N/A';
                    
                    const timeSmall = document.createElement('small');
                    timeSmall.className = 'text-muted';
                    timeSmall.textContent = notification.created_at || 'N/A';
                    
                    contentDiv.appendChild(titleSpan);
                    contentDiv.appendChild(messageSmall);
                    contentDiv.appendChild(timeSmall);
                    
                    div.appendChild(avatarDiv);
                    div.appendChild(contentDiv);
                    li.appendChild(div);
                    
                    li.addEventListener('click', function() {
                        handleNotificationClick(this);
                    });
                    
                    notificationList.appendChild(li);
                });
            });
    }
    
    window.markAsRead = function(notificationId) {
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
                loadNotifications();
            }
        });
    };

    window.handleNotificationClick = function(element) {
        // Get data from element attributes
        const notificationId = element.getAttribute('data-id');
        const url = element.getAttribute('data-url');
        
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
                loadNotifications();
                // Redirect to Work Order if URL exists
                if (url && url !== '#' && url !== '' && url !== 'undefined') {
                    window.location.href = url;
                }
            }
        })
        .catch(error => {
            console.error('Error marking notification as read:', error);
        });
    };
});
</script>
