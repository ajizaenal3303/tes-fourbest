@php
    $role = Auth::user()->role;
@endphp
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('home') }}" class="brand-link">
        <i class="text-white ml-1" style="font-size: 1.5rem;"></i>
        <span class="brand-text font-weight-light">PT Four Best Synergi</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-header">TRANSACTION</li>

                @if (in_array($role, ['ADMIN', 'CHECKER']))
                    <li class="nav-item">
                        <a href="{{ route('booking') }}"
                            class="nav-link {{ request()->routeIs('booking') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-clipboard-check"></i>
                            <p>
                                Booking Tiket
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('konfirmasi') }}"
                            class="nav-link {{ request()->routeIs('konfirmasi') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-clipboard-check"></i>
                            <p>
                                Konfirmasi Pesanan
                            </p>
                        </a>
                    </li>
                @endif
                @if (in_array($role, ['ADMIN', 'CHECKER']))
                    <li class="nav-item">
                        <a href="{{ route('monitoring') }}"
                            class="nav-link {{ request()->routeIs('monitoring') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>
                                Monitoring
                            </p>
                        </a>
                    </li>
                @endif

                <li class="nav-item {{ request()->routeIs('tambahuser', 'gantipassword') ? 'menu-open' : '' }}">
                    <a href="#"
                        class="nav-link {{ request()->routeIs('tambahuser', 'gantipassword') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users-cog"></i>
                        <p>
                            Manajemen User
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @if (in_array($role, ['ADMIN']))
                            <li class="nav-item">
                                <a href="{{ route('tambahuser') }}"
                                    class="nav-link text-sm {{ request()->routeIs('tambahuser') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon text-sm"></i>
                                    <p>Tambah User</p>
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a href="{{ route('gantipassword') }}"
                                class="nav-link text-sm {{ request()->routeIs('gantipassword') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon text-sm"></i>
                                <p>Ganti Password</p>
                            </a>
                        </li>
                    </ul>
                </li>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>