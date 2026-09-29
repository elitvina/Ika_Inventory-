<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-row" data-widget="treeview" role="menu" data-accordion="false">

        <!-- Admin -->
        @role('admin')
        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="nav-icon fas fa-home"></i>
                <p>Dashboard</p>
            </a>
        </li>
        <!-- Data Master -->
         <li class="nav-item">
            <a href="{{ route('user.index') }}" 
                class="nav-link {{ request()->is('user') ? 'active' : '' }}">
                <i class="nav-icon fas fa-users"></i>
                <p>Data User</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('vendor.index') }}" 
                class="nav-link {{ request()->is('vendor') ? 'active' : '' }}">
                <i class="nav-icon fas fa-truck"></i>
                <p>Data Vendor</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('barang.index') }}" 
                class="nav-link {{ request()->is('barang') ? 'active' : '' }}">
                <i class="nav-icon fas fa-box"></i>
                <p>Daftar Barang</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('kategori.index') }}"
                class="nav-link {{ request()->is('kategori') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tags"></i>
                <p>Data Kategori</p>
            </a>
        </li>

        <!--Transaksi-->
        <li class="nav-item">
            <a href="{{ route('barang-masuk.index') }}" 
                class="nav-link {{ request()->is('barang-masuk') ? 'active' : '' }}">
                <i class="nav-icon fas fa-arrow-down"></i>
                <p>Barang Masuk</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('barang-keluar.index') }}" 
                class="nav-link {{ request()->is('barang-keluar') ? 'active' : '' }}">
                <i class="nav-icon fas fa-arrow-up"></i>
                <p>Barang Keluar</p>
            </a>
        </li>

        <!--Laporan-->
        <li class="nav-item">
            <a href="{{ route('laporan.stok') }}"
                class="nav-link {{ request()->is('laporan-stok') ? 'active' : '' }}">
                <i class="nav-icon fas fa-chart-bar"></i>
                <p>Laporan Stok</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('laporan.barang.masuk') }}" 
                class="nav-link {{ request()->is('laporan-barang-masuk') ? 'active' : '' }}">
                <i class="nav-icon fas fa-file-alt"></i>
                <p>Laporan Barang Masuk</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('laporan.barang.keluar') }}"
                class="nav-link {{ request()->is('laporan-barang-keluar') ? 'active' : '' }}">
                <i class="nav-icon fas fa-file-alt"></i>
                <p>Laporan Barang Keluar</p>
            </a>
        </li>
        @endrole

        <!-- Owner -->
        @role('owner')
        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="nav-icon fas fa-home"></i>
                <p>Dashboard</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('barang-masuk.index') }}" 
                class="nav-link {{ request()->is('barang-masuk') ? 'active' : '' }}">
                <i class="nav-icon fas fa-arrow-down"></i>
                <p>Barang Masuk</p>
            </a>
        </li>
            <!--Laporan-->
        <li class="nav-item">
            <a href="{{ route('laporan.stok') }}" 
                class="nav-link {{ request()->is('laporan-stok') ? 'active' : '' }}">
                <i class="nav-icon fas fa-chart-bar"></i>
                <p>Laporan Stok</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('laporan.barang.masuk') }}" 
                class="nav-link {{ request()->is('laporan-barang-masuk') ? 'active' : '' }}">
                <i class="nav-icon fas fa-file-alt"></i>
                <p>Laporan Barang Masuk</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('laporan.barang.keluar') }}"
                class="nav-link {{ request()->is('laporan-barang-keluar') ? 'active' : '' }}">
                <i class="nav-icon fas fa-file-alt"></i>
                <p>Laporan Barang Keluar</p>
            </a>
        </li>
        </li>
        @endrole   
    </ul>
</nav>
