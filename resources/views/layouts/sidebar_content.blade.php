<div class="sidebar-brand d-flex align-items-center gap-2">
    <div class="rounded bg-white text-dark d-flex align-items-center justify-content-center fw-bold" style="height: 36px; width: 36px;">
        <i class="fas fa-boxes text-theme"></i>
    </div>
    <div class="overflow-hidden">
        <div class="fw-bold text-truncate">{{ $companySetting->app_name ?? 'SIAK' }}</div>
        <div class="small text-white-50 text-truncate" style="font-size: 0.72rem;">{{ $companySetting->company_name ?? 'PT Maju Sejahtera' }}</div>
    </div>
</div>

<nav class="nav flex-column py-2 flex-grow-1">
    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>

    <div class="sidebar-heading">Menu Utama</div>
    <a href="{{ route('orders.index') }}" class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
        <i class="fas fa-shopping-cart"></i> Pesanan
    </a>
    <a href="{{ route('payments.index') }}" class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
        <i class="fas fa-credit-card"></i> Pembayaran
    </a>
    <a href="{{ route('shipments.index') }}" class="nav-link {{ request()->routeIs('shipments.*') ? 'active' : '' }}">
        <i class="fas fa-truck"></i> Pengiriman
    </a>
    <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
        <i class="fas fa-file-alt"></i> Laporan
    </a>

    <div class="sidebar-heading">System</div>
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="nav-link btn btn-link text-start w-100 text-decoration-none">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </form>
</nav>
