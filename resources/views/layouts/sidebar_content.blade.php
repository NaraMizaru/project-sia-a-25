<div class="sidebar-brand d-flex align-items-center gap-2">
    @if(!empty($companySetting->logo))
        <img src="{{ asset('storage/' . $companySetting->logo) }}" alt="Logo" class="rounded bg-white p-1" style="height: 36px; width: 36px; object-fit: contain;">
    @else
        <div class="rounded bg-white text-dark d-flex align-items-center justify-content-center fw-bold" style="height: 36px; width: 36px;">
            <i class="fas fa-calculator text-theme"></i>
        </div>
    @endif
    <div class="overflow-hidden">
        <div class="fw-bold text-truncate">{{ $companySetting->app_name ?? 'SIAK' }}</div>
        <div class="small text-white-50 text-truncate" style="font-size: 0.72rem;">{{ $companySetting->company_name ?? 'PT Maju Sejahtera' }}</div>
    </div>
</div>

<nav class="nav flex-column py-2 flex-grow-1">
    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>

    <div class="sidebar-heading">Master Data</div>
    <a href="{{ route('accounts.index') }}" class="nav-link {{ request()->routeIs('accounts.*') ? 'active' : '' }}">
        <i class="fas fa-list-ol"></i> Daftar Akun
    </a>
    <a href="{{ route('settings.edit') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
        <i class="fas fa-building"></i> Pengaturan Perusahaan
    </a>

    <div class="sidebar-heading">Transaksi</div>
    <a href="{{ route('journals.index') }}" class="nav-link {{ request()->routeIs('journals.*') ? 'active' : '' }}">
        <i class="fas fa-book"></i> Jurnal Umum
    </a>
    <a href="{{ route('sales.index') }}" class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
        <i class="fas fa-cash-register"></i> Penjualan
    </a>

    <div class="sidebar-heading">Laporan</div>
    <a href="{{ route('ledger.index') }}" class="nav-link {{ request()->routeIs('ledger.*') ? 'active' : '' }}">
        <i class="fas fa-book-open"></i> Buku Besar
    </a>
    <a href="{{ route('reports.trial-balance') }}" class="nav-link {{ request()->routeIs('reports.trial-balance') ? 'active' : '' }}">
        <i class="fas fa-balance-scale"></i> Neraca Saldo
    </a>
    <a href="{{ route('reports.income-statement') }}" class="nav-link {{ request()->routeIs('reports.income-statement') ? 'active' : '' }}">
        <i class="fas fa-chart-line"></i> Laba Rugi
    </a>
    <a href="{{ route('reports.equity-statement') }}" class="nav-link {{ request()->routeIs('reports.equity-statement') ? 'active' : '' }}">
        <i class="fas fa-coins"></i> Perubahan Modal
    </a>
    <a href="{{ route('reports.balance-sheet') }}" class="nav-link {{ request()->routeIs('reports.balance-sheet') ? 'active' : '' }}">
        <i class="fas fa-file-invoice-dollar"></i> Neraca
    </a>

    <div class="sidebar-heading">System</div>
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="nav-link btn btn-link text-start w-100 text-decoration-none">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </form>
</nav>
