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
            <li class="nav-item nav-toggle">
                <a class="nav-link modern-nav-toggle pe-0" data-bs-toggle="collapse">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x d-block d-xl-none text-primary toggle-icon font-medium-4">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-disc d-none d-xl-block collapse-toggle-icon primary font-medium-4">
                        <circle cx="12" cy="12" r="10"></circle>
                        <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                </a>
            </li>
        </ul>
    </div>
    <div class="shadow-bottom"></div>
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            <!-- Dashboard -->
            <li class="nav-item {{ request()->is('home') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('home') }}">
                    <i data-feather="home"></i>
                    <span class="menu-title text-truncate">Dashboard</span>
                </a>
            </li>

            <!-- Navigation Header: Operations -->
            <li class="navigation-header">
                <span data-i18n="Operations">Operasional</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                    <circle cx="12" cy="12" r="1"></circle>
                    <circle cx="19" cy="12" r="1"></circle>
                    <circle cx="5" cy="12" r="1"></circle>
                </svg>
            </li>

            <!-- Work Order -->
            @can('view_work_order')
            <li class="nav-item {{ request()->is('work-order*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('work-order.index') }}">
                    <i data-feather="file-text"></i>
                    <span class="menu-title text-truncate">Work Order</span>
                </a>
            </li>
            @endcan

            <!-- Order Management -->
            @canany(['view_order_list', 'purchase-order-list', 'delivery-order-list', 'purchase-invoice-list'])
            <li class="nav-item has-sub {{ request()->is('order-list*', 'purchase-order*', 'delivery-order*') ? 'open' : '' }}">
                <a class="d-flex align-items-center" href="#">
                    <i data-feather="shopping-bag"></i>
                    <span class="menu-title text-truncate">Order Management</span>
                </a>
                <ul class="menu-content">
                    @can('view_order_list')
                    <li class="nav-item {{ request()->is('order-list*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('order-list.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Order List</span>
                        </a>
                    </li>
                    @endcan
                    @can('purchase-order-list')
                    <li class="nav-item {{ request()->is('purchase-order*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('purchase-order.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Purchase Order</span>
                        </a>
                    </li>
                    @endcan
                    @can('delivery-order-list')
                    <li class="nav-item {{ request()->is('delivery-order*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('delivery-order.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Delivery Order</span>
                        </a>
                    </li>
                    @endcan
                    @can('purchase-invoice-list')
                    <li class="nav-item {{ request()->is('purchase-invoice*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('purchase-invoice.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Purchase Invoice</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            <!-- Inquiry -->
            @can('view_inquiry')
            <li class="nav-item {{ request()->is('inquiry*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('inquiry.index') }}">
                    <i data-feather="help-circle"></i>
                    <span class="menu-title text-truncate">Inquiry</span>
                </a>
            </li>
            @endcan

            <!-- Navigation Header: Master Data -->
            @canany(['view_lokasi', 'view_satuan', 'view_unit', 'view_merek', 'view_jenis_barang', 'view_posisi_barang', 'view_supplier', 'view_kelompok', 'view_jenis_unit', 'view_biaya_tambahan', 'view_status_order', 'view_sparepart', 'view_inventory', 'view_stock_opname', 'view_goods_receipt', 'view_stock_outs', 'view_satuan'])
            <li class="navigation-header">
                <span data-i18n="Master Data">Master Data</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                    <circle cx="12" cy="12" r="1"></circle>
                    <circle cx="19" cy="12" r="1"></circle>
                    <circle cx="5" cy="12" r="1"></circle>
                </svg>
            </li>

            <!-- Inventory Management -->
            @canany(['view_jenis_barang', 'view_posisi_barang', 'view_sparepart', 'view_satuan', 'view_inventory'])
            <li class="nav-item has-sub {{ request()->is('jenis-barang*', 'posisi-barang*', 'sparepart*', 'satuan*', 'inventory*') ? 'open' : '' }}">
                <a class="d-flex align-items-center" href="#">
                    <i data-feather="package"></i>
                    <span class="menu-title text-truncate">Inventory</span>
                </a>
                <ul class="menu-content">
                    @can('view_jenis_barang')
                    <li class="nav-item {{ request()->is('jenis-barang*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('jenis-barang.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Jenis Barang</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_posisi_barang')
                    <li class="nav-item {{ request()->is('posisi-barang*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('posisi-barang.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Posisi Barang</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_sparepart')
                    <li class="nav-item {{ request()->is('sparepart*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('sparepart.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Sparepart</span>
                        </a>
                    </li>
                    @endcan
                    @can('goods-receipt-list')
                    <li class="nav-item {{ request()->is('goods-receipt*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('goods-receipt.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Barang Masuk</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_stock_outs')
                    <li class="nav-item {{ request()->is('stock-outs*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('stock-outs.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Barang Keluar</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_satuan')
                    <li class="nav-item {{ request()->is('satuan*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('satuan.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Satuan</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_stock_management')
                    <li class="nav-item {{ request()->is('inventory*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('inventory.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Stock Management</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_stock_opname')
                    <li class="nav-item {{ request()->is('stock-opname*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('stock-opname.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Stock Opname</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            <!-- Equipment Management -->
            @canany(['view_unit', 'view_jenis_unit', 'view_merek', 'view_brand'])
            <li class="nav-item has-sub {{ request()->is('unit*', 'jenis-unit*', 'merek*', 'brand*') ? 'open' : '' }}">
                <a class="d-flex align-items-center" href="#">
                    <i data-feather="box"></i>
                    <span class="menu-title text-truncate">Equipment</span>
                </a>
                <ul class="menu-content">
                    @can('view_unit')
                    <li class="nav-item {{ request()->is('unit*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('unit.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Unit</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_jenis_unit')
                    <li class="nav-item {{ request()->is('jenis-unit*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('jenis-unit.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Jenis Unit</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_merek')
                    <li class="nav-item {{ request()->is('merek*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('merek.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Merek</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_brand')
                    <li class="nav-item {{ request()->is('brand*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('brand.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Brand</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            <!-- Location & Partners -->
            @canany(['view_lokasi', 'view_supplier'])
            <li class="nav-item has-sub {{ request()->is('lokasi*', 'supplier*') ? 'open' : '' }}">
                <a class="d-flex align-items-center" href="#">
                    <i data-feather="map-pin"></i>
                    <span class="menu-title text-truncate">Location & Partners</span>
                </a>
                <ul class="menu-content">
                    @can('view_lokasi')
                    <li class="nav-item {{ request()->is('lokasi*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('lokasi.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Lokasi</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_supplier')
                    <li class="nav-item {{ request()->is('supplier*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('supplier.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Supplier</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            <!-- Configuration -->
            @canany(['view_kelompok', 'view_biaya_tambahan', 'view_status_order', 'view_item_groups'])
            <li class="nav-item has-sub {{ request()->is('kelompok*', 'biaya-tambahan*', 'status-order*', 'item-groups*') ? 'open' : '' }}">
                <a class="d-flex align-items-center" href="#">
                    <i data-feather="settings"></i>
                    <span class="menu-title text-truncate">Configuration</span>
                </a>
                <ul class="menu-content">
                    @can('view_kelompok')
                    <li class="nav-item {{ request()->is('kelompok*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('kelompok.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Kelompok</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_item_groups')
                    <li class="nav-item {{ request()->is('item-groups*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('item-groups.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Kelompok Barang</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_biaya_tambahan')
                    <li class="nav-item {{ request()->is('biaya-tambahan*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('biaya-tambahan.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Biaya Tambahan</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_status_order')
                    <li class="nav-item {{ request()->is('status-order*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('status-order.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Status Order List</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            @endcanany

            <!-- Navigation Header: Analytics -->
            <li class="navigation-header">
                <span data-i18n="Analytics">Analytics</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                    <circle cx="12" cy="12" r="1"></circle>
                    <circle cx="19" cy="12" r="1"></circle>
                    <circle cx="5" cy="12" r="1"></circle>
                </svg>
            </li>

            <!-- Cross-Location Analytics -->
            <li class="nav-item {{ request()->is('dashboard-analytics*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('dashboard-analytics.index') }}">
                    <i data-feather="bar-chart-2"></i>
                    <span class="menu-title text-truncate">Cross-Location Analytics</span>
                </a>
            </li>

            <!-- Navigation Header: System -->
            <!-- Reports -->
            @can('view_reports')
            <li class="navigation-header">
                <span data-i18n="Reports">Laporan</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                    <circle cx="12" cy="12" r="1"></circle>
                    <circle cx="19" cy="12" r="1"></circle>
                    <circle cx="5" cy="12" r="1"></circle>
                </svg>
            </li>

            <li class="nav-item has-sub {{ request()->is('reports*') ? 'open' : '' }}">
                <a class="d-flex align-items-center" href="#">
                    <i data-feather="file-text"></i>
                    <span class="menu-title text-truncate">Laporan</span>
                </a>
                <ul class="menu-content">
                    @can('view_mutasi_stock')
                    <li class="nav-item {{ request()->is('reports/mutasi-stock*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('reports.mutasi-stock') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Mutasi Stock</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_mutasi_pembelian')
                    <li class="nav-item {{ request()->is('reports/mutasi-pembelian*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('reports.mutasi-pembelian') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Mutasi Pembelian</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_rekap_pengeluaran_unit')
                    <li class="nav-item {{ request()->is('reports/rekap-pengeluaran-unit*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('reports.rekap-pengeluaran-unit') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Rekap Pengeluaran Unit</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_detail_pengeluaran_unit')
                    <li class="nav-item {{ request()->is('reports/detail-pengeluaran-unit*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('reports.detail-pengeluaran-unit') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Detail Pengeluaran Unit</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_rekap_supplier')
                    <li class="nav-item {{ request()->is('reports/rekap-supplier*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('reports.rekap-supplier') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Rekap Supplier</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_detail_supplier')
                    <li class="nav-item {{ request()->is('reports/detail-supplier*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('reports.detail-supplier') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Detail Supplier</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcan

            @canany(['view_activities', 'manage_configs', 'view_users', 'view_roles', 'view_permissions'])
            <li class="navigation-header">
                <span data-i18n="System">Sistem</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                    <circle cx="12" cy="12" r="1"></circle>
                    <circle cx="19" cy="12" r="1"></circle>
                    <circle cx="5" cy="12" r="1"></circle>
                </svg>
            </li>

            <!-- Notifications -->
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

            <!-- Activities -->
            @can('view_activities')
            <li class="nav-item {{ request()->is('activities*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('activities.index') }}">
                    <i data-feather="clock"></i>
                    <span class="menu-title text-truncate">Activities</span>
                </a>
            </li>
            @endcan

            <!-- Application Configuration -->
            @can('manage_configs')
            <li class="nav-item {{ request()->is('configs*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('configs.index', ['group' => 'order_list']) }}">
                    <i data-feather="settings"></i>
                    <span class="menu-title text-truncate">Application Config</span>
                </a>
            </li>
            @endcan

            <!-- Documentation -->
            {{-- <li class="nav-item {{ request()->is('documentation*') ? 'active' : '' }}">
                <a class="d-flex align-items-center" href="{{ route('documentation.index') }}">
                    <i data-feather="book-open"></i>
                    <span class="menu-title text-truncate">Documentation</span>
                </a>
            </li> --}}

            <!-- User Management -->
            @canany(['manage_configs', 'view_users', 'view_roles', 'view_permissions', 'view_jabatan'])
            <li class="nav-item has-sub {{ request()->is('users*', 'roles*', 'permissions*', 'jabatan*') ? 'open' : '' }}">
                <a class="d-flex align-items-center" href="#">
                    <i data-feather="users"></i>
                    <span class="menu-title text-truncate">User Management</span>
                </a>
                <ul class="menu-content">
                    @can('view_users')
                    <li class="nav-item {{ request()->is('users*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('users.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Users</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_roles')
                    <li class="nav-item {{ request()->is('roles*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('roles.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Roles</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_permissions')
                    <li class="nav-item {{ request()->is('permissions*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('permissions.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Permissions</span>
                        </a>
                    </li>
                    @endcan
                    @can('view_jabatan')
                    <li class="nav-item {{ request()->is('jabatan*') ? 'active' : '' }}">
                        <a class="d-flex align-items-center" href="{{ route('jabatan.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-circle"><circle cx="12" cy="12" r="10"></circle></svg>
                            <span class="menu-title text-truncate">Jabatan</span>
                        </a>
                    </li>
                    @endcan
                </ul>
            </li>
            @endcanany

            @endcanany
        </ul>
    </div>
</div>
<!-- END: Main Menu-->
