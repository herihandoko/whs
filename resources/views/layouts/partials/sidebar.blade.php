<!-- BEGIN: Main Menu-->
<div class="main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
            <li class="nav-item me-auto">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ config_app_url('app_logo', asset('app-assets/images/logo/logo-runa.svg')) }}" 
                         alt="{{ config_app('app_name', 'WMS') }}" 
                         height="40">
                </a>
            </li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <li class="nav-item {{ request()->is('home') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('home') }}">
                    <i data-feather="home"></i>
                    <span class="menu-title text-truncate">Dashboard</span>
                </a>
            </li>
            @can('view_work_order')
            <li class="nav-item {{ request()->is('work-order*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('work-order.index') }}">
                    <i data-feather="file-text"></i>
                    <span class="menu-title text-truncate">Work Order</span>
                </a>
            </li>
            @endcan
            @can('view_order_list')
            <li class="nav-item {{ request()->is('order-list*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('order-list.index') }}">
                    <i data-feather="list"></i>
                    <span class="menu-title text-truncate">Order List</span>
                </a>
            </li>
            @endcan
            @can('purchase-order-list')
            <li class="nav-item {{ request()->is('purchase-order*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('purchase-order.index') }}">
                    <i data-feather="shopping-cart"></i>
                    <span class="menu-title text-truncate">Purchase Order</span>
                </a>
            </li>
            @endcan
            <li class="nav-item {{ request()->is('notifications*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('notifications.index') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bell ficon">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span class="menu-title text-truncate">Notifikasi</span>
                    <span class="badge badge-light-danger rounded-pill ms-auto me-2" id="sidebar-notification-count" style="display: none;">0</span>
                </a>
            </li>
            @canany(['view_lokasi', 'view_satuan', 'view_unit', 'view_merek', 'view_jenis_barang', 'view_posisi_barang', 'view_supplier', 'view_kelompok', 'view_jenis_unit', 'view_biaya_tambahan', 'view_status_order'])
            <li class="nav-item {{ request()->is('lokasi*', 'satuan*', 'unit*', 'merek*', 'jenis-barang*', 'posisi-barang*', 'supplier*', 'jenis-unit*', 'biaya-tambahan*', 'kelompok*', 'status-order*') ? 'open' : '' }}">
                <a class="nav-link d-flex align-items-center" href="#">
                    <i data-feather="database"></i>
                    <span class="menu-title text-truncate">Master Data</span>
                </a>
                <ul class="menu-content">
                    @can('view_lokasi')
                    <li class="nav-item {{ request()->is('lokasi*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('lokasi.index') }}">
                            <i data-feather="map-pin"></i>
                            <span class="menu-title text-truncate">Lokasi</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_satuan')
                    <li class="nav-item {{ request()->is('satuan*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('satuan.index') }}">
                            <i data-feather="tag"></i>
                            <span class="menu-title text-truncate">Satuan</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_unit')
                    <li class="nav-item {{ request()->is('unit*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('unit.index') }}">
                            <i data-feather="box"></i>
                            <span class="menu-title text-truncate">Unit</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_merek')
                    <li class="nav-item {{ request()->is('merek*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('merek.index') }}">
                            <i data-feather="tag"></i>
                            <span class="menu-title text-truncate">Merek</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_jenis_barang')
                    <li class="nav-item {{ request()->is('jenis-barang*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('jenis-barang.index') }}">
                            <i data-feather="package"></i>
                            <span class="menu-title text-truncate">Jenis Barang</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_posisi_barang')
                    <li class="nav-item {{ request()->is('posisi-barang*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('posisi-barang.index') }}">
                            <i data-feather="grid"></i>
                            <span class="menu-title text-truncate">Posisi Barang</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_supplier')
                    <li class="nav-item {{ request()->is('supplier*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('supplier.index') }}">
                            <i data-feather="truck"></i>
                            <span class="menu-title text-truncate">Supplier</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_jenis_unit')
                    <li class="nav-item {{ request()->is('jenis-unit*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('jenis-unit.index') }}">
                            <i data-feather="box"></i>
                            <span class="menu-title text-truncate">Jenis Unit</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_biaya_tambahan')
                    <li class="nav-item {{ request()->is('biaya-tambahan*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('biaya-tambahan.index') }}">
                            <i data-feather="dollar-sign"></i>
                            <span class="menu-title text-truncate">Biaya Tambahan</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_kelompok')
                    <li class="nav-item {{ request()->is('kelompok*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('kelompok.index') }}">
                            <i data-feather="layers"></i>
                            <span class="menu-title text-truncate">Kelompok</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_sparepart')
                    <li class="nav-item {{ request()->is('sparepart*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('sparepart.index') }}">
                            <i data-feather="tool"></i>
                            <span class="menu-title text-truncate">Sparepart</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_status_order')
                    <li class="nav-item {{ request()->is('status-order*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('status-order.index') }}">
                            <i data-feather="list"></i>
                            <span class="menu-title text-truncate">Status Order List</span>
                        </a>
                    </li>
                    @endcan
                    {{-- @can('view_karyawan')
                    <li class="nav-item {{ request()->is('karyawan*') ? 'active' : '' }}">
                        <a class="nav-link d-flex align-items-center" href="{{ route('karyawan.index') }}">
                            <i data-feather="users"></i>
                            <span class="menu-title text-truncate">Karyawan</span>
                        </a>
                    </li>
                    @endcan --}}
                </ul>
            </li>
            @endcanany
            @can('view_activities')
            <li class="nav-item {{ request()->is('activities*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('activities.index') }}">
                    <i data-feather="clock"></i>
                    <span class="menu-title text-truncate">Activities</span>
                </a>
            </li>
            @endcan
            @canany(['manage_configs','view_users','view_roles','view_permissions'])
                <li class=" navigation-header">
                    <span data-i18n="Apps &amp; Pages">Configuration</span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                </li>
                {{-- @can('manage_configs')
                <li class="nav-item {{ request()->is('configs*') ? 'active' : '' }}">
                    <a class="d-flex align-items-center" href="{{ route('configs.index') }}">
                        <i data-feather="settings"></i>
                        <span class="menu-title text-truncate">Application Settings</span>
                    </a>
                </li>
                @endcan --}}
                @can('view_users')
                <li class="nav-item {{ request()->is('users*') ? 'active' : '' }}">
                    <a class="d-flex align-items-center" href="{{ route('users.index') }}">
                        <i data-feather="users"></i>
                        <span class="menu-title text-truncate">Users</span>
                    </a>
                </li>
                @endcan
                @can('view_roles')
                <li class="nav-item {{ request()->is('roles*') ? 'active' : '' }}">
                    <a class="d-flex align-items-center" href="{{ route('roles.index') }}">
                        <i data-feather="shield"></i>
                        <span class="menu-title text-truncate">Roles</span>
                    </a>
                </li>
                @endcan
                @can('view_permissions')
                <li class="nav-item {{ request()->is('permissions*') ? 'active' : '' }}">
                    <a class="d-flex align-items-center" href="{{ route('permissions.index') }}">
                        <i data-feather="key"></i>
                        <span class="menu-title text-truncate">Permissions</span>
                    </a>
                </li>
                @endcan
            @endcanany
        </ul>
    </div>
</div>
<!-- END: Main Menu-->
