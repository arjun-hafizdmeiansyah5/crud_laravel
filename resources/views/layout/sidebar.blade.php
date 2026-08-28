
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="https://adminlte.io/themes/v3/dist/img/AdminLTELogo.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><b>CRUD</b> LARAVEL</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- User Panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://adminlte.io/themes/v3/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ auth()->user()->name ?? 'Guest' }}</a>
                <small class="text-muted">
                    @if(auth()->check())
                        <span class="badge badge-sm badge-primary">{{ auth()->user()->role }}</span>
                    @endif
                </small>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                <!-- Dashboard - Semua role -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Data Barang - Admin & Operator Barang -->
                @if(auth()->user()->isAdmin() || auth()->user()->isOperatorBarang())
                <li class="nav-item">
                    <a href="{{ route('barang.index') }}" class="nav-link {{ request()->is('barang*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-boxes"></i>
                        <p>Data Barang</p>
                    </a>
                </li>
                @endif

                <!-- Data Mahasiswa - Admin & Operator Mahasiswa -->
                @if(auth()->user()->isAdmin() || auth()->user()->isOperatorMahasiswa())
                <li class="nav-item">
                    <a href="{{ route('mahasiswa.index') }}" class="nav-link {{ request()->is('mahasiswa*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>Data Mahasiswa</p>
                    </a>
                </li>
                @endif

                <!-- Data Pegawai - Hanya Admin -->
                @if(auth()->user()->isAdmin())
                <li class="nav-item">
                    <a href="{{ route('pegawai.index') }}" class="nav-link {{ request()->is('pegawai*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Data Pegawai</p>
                    </a>
                </li>
                @endif

                <!-- Kirim Email - Hanya Admin -->
                @if(auth()->user()->isAdmin())
                <li class="nav-item">
                    <a href="{{ route('email.index') }}" class="nav-link {{ request()->is('email*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-envelope"></i>
                        <p>Kirim Email</p>
                    </a>
                </li>
                @endif

                <!-- Data Akun - Hanya Admin -->
                @if(auth()->user()->isAdmin())
                <li class="nav-item">
                    <a href="{{ route('akun.index') }}" class="nav-link {{ request()->is('akun*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-cog"></i>
                        <p>Data Akun</p>
                    </a>
                </li>
                @endif

                <!-- Logout - Semua role -->
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-left" style="width:100%; color: #c2c7d0;">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </button>
                    </form>
                </li>

            </ul>
        </nav>
    </div>
</aside>

