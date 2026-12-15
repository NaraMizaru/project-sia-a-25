@extends('layouts.mobile')

@section('title', 'Laporan Pendapatan')

@section('content')
<div class="px-4 pt-5 pb-5">
    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center w-8 h-8 text-[#111111] font-sans text-2xl font-bold mb-2.5" aria-label="Kembali">&lt;</a>

    <div class="text-[15px] text-[#222222] mb-0.5 pl-1">{{ $subtitle }}</div>
    <h1 class="text-[30px] font-bold text-[#111111] leading-tight mb-4">Laporan Pendapatan</h1>

    <div class="grid grid-cols-3 gap-2.5 mb-5">
        <a href="{{ route('reports.revenue', ['tab' => 'harian']) }}"
           class="text-center py-3 px-2 rounded-2xl text-[15px] font-bold border transition {{ $tab === 'harian' ? 'bg-brand text-white border-brand' : 'bg-surface text-[#111111] border-navActive' }}">
            Harian
        </a>
        <a href="{{ route('reports.revenue', ['tab' => 'mingguan']) }}"
           class="text-center py-3 px-2 rounded-2xl text-[15px] font-bold border transition {{ $tab === 'mingguan' ? 'bg-brand text-white border-brand' : 'bg-surface text-[#111111] border-navActive' }}">
            Mingguan
        </a>
        <a href="{{ route('reports.revenue', ['tab' => 'bulanan']) }}"
           class="text-center py-3 px-2 rounded-2xl text-[15px] font-bold border transition {{ $tab === 'bulanan' ? 'bg-brand text-white border-brand' : 'bg-surface text-[#111111] border-navActive' }}">
            Bulanan
        </a>
    </div>

    <div class="bg-surface rounded-[22px] px-4 pt-4 pb-4 mb-4">
        <div class="text-sm font-bold mb-1.5">Total Pendapatan</div>
        <div class="text-[34px] font-bold leading-tight mb-5">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>

        <div class="flex items-end justify-between gap-2 h-[175px] pt-4 px-1">
            @foreach($bars as $bar)
                <div class="flex-1 flex flex-col items-center h-full justify-end" title="Rp {{ number_format($bar['value'], 0, ',', '.') }}">
                    @if($bar['top_label'])
                        <span class="text-xs text-[#D2834A] font-bold mb-0.5">{{ $bar['top_label'] }}</span>
                    @endif
                    <div class="w-full max-w-[44px] bg-brand rounded-t-[2px] transition-all duration-300" style="height: {{ $bar['height_pct'] }}%;"></div>
                    <span class="mt-2 text-[13px] text-[#222222]">{{ $bar['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-surface rounded-[18px] px-4 pt-3.5 pb-4 mb-4">
        <div class="text-sm mb-3">Tunai dan QRIS</div>
        <div class="w-full h-3 bg-white rounded-full overflow-hidden mb-2">
            <div class="h-full bg-brand rounded-full" style="width: {{ $cashPct }}%;"></div>
        </div>
        <div class="flex justify-between text-[13px]">
            <span>Tunai Rp {{ number_format($totalCash, 0, ',', '.') }}</span>
            <span>QRIS Rp {{ number_format($totalQris, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="bg-surface rounded-2xl px-4 py-3.5 flex justify-between items-center">
        <span class="text-sm">Penjualan Hari Ini</span>
        <span class="text-success text-xl font-bold">+Rp {{ number_format($todaySales, 0, ',', '.') }}</span>
    </div>
</div>
@endsection
