<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="index.html" class="logo">
                <img src="assets/img/kaiadmin/logo_light.svg" alt="navbar brand" class="navbar-brand" height="20" />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-item">
                    <a href="/dashboard">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                @if (auth()->user()->role == 'admin')
                    <li class="nav-item {{ request()->is('pelanggan') ? 'active' : '' }}">
                        <a href="{{ route('pelanggan.index') }}">
                            <i class="fas fa-users"></i>
                            <p>Pelanggan</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('tagihan') ? 'active' : '' }}">

                        <a href="{{ route('tagihan.index') }}">
                            <i class="fas fa-money-bill-alt"></i>
                            <p>Tagihan</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('history-pembayaran') ? 'active' : '' }}">

                        <a href="{{ route('history-pembayaran.index') }}">
                            <i class="
 fas fa-book"></i>
                            <p>Riwayat Pembayaran</p>
                        </a>
                    </li>
                @endif
                <li class="nav-item {{ request()->is('profile') ? 'active' : '' }}">

                    <a href="{{ route('profile.edit') }}">
                        <i class="fas fa-user"></i>
                        <p>Profile</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->
