<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') - {{ $companySetting->app_name ?? 'BABER APP' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: '#8B4500',
                        brandDark: '#723800',
                        brandSoft: '#C87F46',
                        surface: '#F2F2F2',
                        success: '#469B38',
                        successBg: '#C5DEC0',
                        navBg: '#E2E2E2',
                        navActive: '#7C4D5E',
                    },
                    fontFamily: {
                        serif: ['Georgia', 'Times New Roman', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#ece6d8] text-[#141414] font-serif flex justify-center min-h-screen">
    <div class="w-full max-w-[430px] min-h-screen bg-white relative pb-20 shadow-xl">
        @if(session('success'))
            <div class="mx-4 mt-3 px-3.5 py-2.5 rounded-xl font-sans text-sm bg-green-100 text-green-800 border border-green-300">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error') || $errors->any())
            <div class="mx-4 mt-3 px-3.5 py-2.5 rounded-xl font-sans text-sm bg-red-100 text-red-800 border border-red-300">
                {{ session('error') ?? $errors->first() }}
            </div>
        @endif

        @yield('content')

        <nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] h-14 bg-navBg grid grid-cols-4 items-center border-t border-neutral-300 z-50" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}" class="text-[15px] text-center py-3 {{ request()->routeIs('dashboard') ? 'text-navActive font-bold' : 'text-[#222222] font-medium' }}">Beranda</a>
            <a href="{{ route('sales.create') }}" class="text-[15px] text-center py-3 {{ request()->routeIs('sales.*') ? 'text-navActive font-bold' : 'text-[#222222] font-medium' }}">Penjualan</a>
            <a href="{{ route('journals.index') }}" class="text-[15px] text-center py-3 {{ request()->routeIs('journals.*') ? 'text-navActive font-bold' : 'text-[#222222] font-medium' }}">Jurnal</a>
            <a href="{{ route('reports.revenue') }}" class="text-[15px] text-center py-3 {{ request()->routeIs('reports.*') ? 'text-navActive font-bold' : 'text-[#222222] font-medium' }}">Laporan</a>
        </nav>
    </div>

    @stack('scripts')
</body>
</html>
