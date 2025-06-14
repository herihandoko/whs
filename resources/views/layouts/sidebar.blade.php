<!-- Master Data -->
<li class="nav-item">
    <a class="nav-link d-flex align-items-center" href="#">
        <i data-feather="database"></i>
        <span class="menu-title text-truncate">Master Data</span>
    </a>
    <ul class="menu-content">
        @can('view_lokasi')
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('lokasi.index') }}">
                <i data-feather="map-pin"></i>
                <span class="menu-title text-truncate">Lokasi</span>
            </a>
        </li>
        @endcan
        @can('view_satuan')
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('satuan.index') }}">
                <i data-feather="tag"></i>
                <span class="menu-title text-truncate">Satuan</span>
            </a>
        </li>
        @endcan
        @can('view_unit')
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('unit.index') }}">
                <i data-feather="box"></i>
                <span class="menu-title text-truncate">Unit</span>
            </a>
        </li>
        @endcan
        @can('view_merek')
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('merek.index') }}">
                <i data-feather="tag"></i>
                <span class="menu-title text-truncate">Merek</span>
            </a>
        </li>
        @endcan
        @can('view_jenis_barang')
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('jenis-barang.index') }}">
                <i data-feather="package"></i>
                <span class="menu-title text-truncate">Jenis Barang</span>
            </a>
        </li>
        @endcan
        @can('view_posisi_barang')
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('posisi-barang.index') }}">
                <i data-feather="grid"></i>
                <span class="menu-title text-truncate">Posisi Barang</span>
            </a>
        </li>
        @endcan
        @can('view_supplier')
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('supplier.index') }}">
                <i data-feather="truck"></i>
                <span class="menu-title text-truncate">Supplier</span>
            </a>
        </li>
        @endcan
        @can('view_jenis_unit')
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('jenis-unit.index') }}">
                <i data-feather="box"></i>
                <span class="menu-title text-truncate">Jenis Unit</span>
            </a>
        </li>
        @endcan
        @can('view_biaya_tambahan')
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('biaya-tambahan.index') }}">
                <i data-feather="dollar-sign"></i>
                <span class="menu-title text-truncate">Biaya Tambahan</span>
            </a>
        </li>
        @endcan
        @can('view_kelompok')
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('kelompok.index') }}">
                <i data-feather="layers"></i>
                <span class="menu-title text-truncate">Kelompok</span>
            </a>
        </li>
        @endcan
        <li class="nav-item">
            <a href="{{ route('karyawan.index') }}" class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-users"></i>
                <p>Karyawan</p>
            </a>
        </li>
    </ul>
</li> 