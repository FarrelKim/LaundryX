<!-- Sidebar -->
<nav class="sidebar">
    <div class="brand">
        <i class="fas fa-soap"></i>
        <span>LaundryX</span>
    </div>

    <ul class="nav flex-column">
        @if(auth()->user()->role === 'admin')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                   href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}" 
                   href="{{ route('admin.transaksi.index') }}">
                    <i class="fas fa-receipt"></i>
                    <span>Transaksi</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.outlet.*') ? 'active' : '' }}" 
                   href="{{ route('admin.outlet.index') }}">
                    <i class="fas fa-store"></i>
                    <span>Outlet</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.member.*') ? 'active' : '' }}" 
                   href="{{ route('admin.member.index') }}">
                    <i class="fas fa-users"></i>
                    <span>Member</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.paket.*') ? 'active' : '' }}" 
                   href="{{ route('admin.paket.index') }}">
                    <i class="fas fa-box"></i>
                    <span>Paket</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}" 
                   href="{{ route('admin.user.index') }}">
                    <i class="fas fa-user-tie"></i>
                    <span>User</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('kasir.laporan.*') ? 'active' : '' }}" 
                   href="{{ route('kasir.laporan.index') }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Laporan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('kasir.financial.*') ? 'active' : '' }}" 
                   href="{{ route('kasir.financial.index') }}">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>Laporan Keuangan</span>
                </a>
            </li>
        @elseif(auth()->user()->role === 'kasir')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}" 
                   href="{{ route('kasir.dashboard') }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('kasir.transaksi.*') ? 'active' : '' }}" 
                   href="{{ route('kasir.transaksi.index') }}">
                    <i class="fas fa-receipt"></i>
                    <span>Transaksi</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('kasir.laporan.*') ? 'active' : '' }}" 
                   href="{{ route('kasir.laporan.index') }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Laporan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('kasir.financial.*') ? 'active' : '' }}" 
                   href="{{ route('kasir.financial.index') }}">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>Laporan Keuangan</span>
                </a>
            </li>
        @elseif(auth()->user()->role === 'owner')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}" 
                   href="{{ route('owner.dashboard') }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        @endif
    </ul>

    <div class="nav-divider"></div>

    <div class="logout-btn">
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="nav-link w-100 text-start">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</nav>
