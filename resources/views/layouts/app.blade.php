<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - {{ $companySetting->app_name ?? 'SIAK' }}</title>

    <!-- Bootstrap 5.3 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: {{ $companySetting->primary_color ?? '#0d6efd' }};
        }

        body {
            background-color: #f4f6f9;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #1e293b;
            color: #e2e8f0;
            flex-shrink: 0;
        }

        .sidebar-brand {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background-color: var(--primary-color);
            color: #ffffff;
        }

        .sidebar-heading {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94a3b8;
            padding: 1rem 1.25rem 0.35rem;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 0.55rem 1.25rem;
            font-size: 0.92rem;
            border-left: 3px solid transparent;
            transition: all 0.15s ease;
        }

        .sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.07);
        }

        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.12);
            border-left-color: var(--primary-color);
            font-weight: 600;
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 0.5rem;
        }

        .btn-primary, .bg-theme {
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
        }

        .text-theme {
            color: var(--primary-color) !important;
        }

        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }
        }

        @media print {
            .sidebar, .navbar, footer, .no-print {
                display: none !important;
            }
            body {
                background-color: #ffffff;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex flex-grow-1">
        <!-- Desktop Sidebar -->
        <aside class="sidebar d-none d-lg-flex flex-column">
            @include('layouts.sidebar_content')
        </aside>

        <!-- Mobile Offcanvas Sidebar -->
        <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar" style="width: 260px; background-color: #1e293b !important;">
            <div class="offcanvas-body p-0 d-flex flex-column">
                @include('layouts.sidebar_content')
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-3 px-lg-4 py-2">
                <div class="d-flex align-items-center">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div>
                        <span class="fw-semibold text-dark">{{ $companySetting->company_name ?? 'PT Maju Sejahtera' }}</span>
                        @if(!empty($companySetting->address))
                            <small class="text-muted d-none d-md-inline ms-2">&bull; {{ $companySetting->address }}</small>
                        @endif
                    </div>
                </div>

                <div class="ms-auto d-flex align-items-center gap-3">
                    <span class="text-muted small">
                        <i class="fas fa-user-circle me-1"></i>
                        {{ auth()->user()->name ?? 'Admin' }}
                    </span>
                </div>
            </nav>

            <main class="p-3 p-lg-4 flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                        <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                        <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="bg-white border-top py-3 px-4 text-center text-muted small">
                {{ $companySetting->footer_text ?? 'SIAK - Sistem Informasi Akuntansi Keuangan' }}
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>
</html>
