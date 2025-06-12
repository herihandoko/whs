<li class="nav-item">
    <a href="#" class="nav-link">
        <i data-feather="database"></i>
        <span class="menu-title text-truncate">Master Data</span>
    </a>
    <ul class="menu-content">
        @can('view_jenis_barang')
        <li>
            <a href="{{ route('jenis-barang.index') }}" class="d-flex align-items-center">
                <i data-feather="circle"></i>
                <span class="menu-item text-truncate">Jenis Barang</span>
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
    </ul>
</li> 