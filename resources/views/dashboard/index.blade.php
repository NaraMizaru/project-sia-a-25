@extends('layouts.mobile')

@section('title', 'Beranda')

@section('content')
<div class="px-4 pt-5 pb-5">
    <div class="flex justify-between items-start mb-3.5">
        <div>
            <div class="text-sm text-[#222222] mb-0.5">{{ $formattedDate }}</div>
            <h1 class="text-[32px] font-bold text-[#111111] leading-tight">Beranda</h1>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-surface border border-neutral-300 rounded-full px-3 py-1.5 font-sans text-xs text-neutral-700 hover:bg-neutral-200 cursor-pointer">
                Keluar
            </button>
        </form>
    </div>

    <div class="bg-brand text-white rounded-[22px] px-5 pt-4 pb-5 mb-4">
        <div class="text-base opacity-95 mb-1.5">Pendapatan Hari Ini</div>
        <div class="text-[38px] leading-tight mb-1.5">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
        <div class="text-base opacity-95 pl-1.5">{{ $todayPortions }} porsi terjual</div>
    </div>

    <div class="grid grid-cols-2 gap-3.5 mb-4">
        <div class="bg-surface rounded-[20px] px-3 pt-3.5 pb-4 text-center">
            <div class="text-[15px] tracking-wider mb-2 text-[#111111]">TUNAI</div>
            <div class="text-2xl text-[#111111]">Rp {{ number_format($todayCash, 0, ',', '.') }}</div>
        </div>
        <div class="bg-surface rounded-[20px] px-3 pt-3.5 pb-4 text-center">
            <div class="text-[15px] tracking-wider mb-2 text-[#111111]">QRIS</div>
            <div class="text-2xl text-[#111111]">Rp {{ number_format($todayQris, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="bg-surface rounded-[14px] px-4 py-3 flex justify-between items-center mb-4">
        <div>
            <div class="text-[15px] font-bold mb-1">Jurnal hari ini</div>
            <div class="text-xs text-[#333333]">
                Debit Rp{{ number_format($todayJournalDebit, 0, ',', '.') }} = Kredit Rp{{ number_format($todayJournalCredit, 0, ',', '.') }}
            </div>
        </div>
        <div class="text-right">
            @if($isJournalBalanced)
                <span class="inline-block bg-successBg text-success font-sans text-[11px] font-semibold px-2.5 py-0.5 rounded-full mb-1">seimbang</span>
            @else
                <span class="inline-block bg-red-100 text-red-700 font-sans text-[11px] font-semibold px-2.5 py-0.5 rounded-full mb-1">tidak seimbang</span>
            @endif
            <a href="{{ route('journals.index') }}" class="block text-navActive text-xs hover:underline">Lihat jurnal &gt;</a>
        </div>
    </div>

    <a href="{{ route('sales.create') }}"
       class="block w-full bg-brand hover:bg-brandDark text-white text-center text-lg font-bold py-3.5 px-5 rounded-[18px] mb-5 transition">
        Catat Penjualan
    </a>

    <div class="bg-[#F8F8F8] border border-neutral-400 rounded-[18px] px-4 py-3.5">
        <div class="flex justify-between items-center mb-2.5">
            <div class="text-[15px] font-bold">Transaksi terakhir</div>
            <a href="{{ route('journals.index') }}" class="text-navActive text-xs hover:underline">Lihat jurnal &gt;</a>
        </div>

        @forelse($recentSales as $sale)
            <div class="flex justify-between items-center py-1 text-[15px]">
                <span>
                    {{ $sale->portions }} Porsi . {{ $sale->payment_method === 'qris' ? 'QRIS' : 'Tunai' }} . {{ $sale->sold_at->format('H.i') }}
                </span>
                <span class="text-success font-bold">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
            </div>
        @empty
            <div class="font-sans text-sm text-neutral-500 text-center py-2">Belum ada transaksi hari ini.</div>
        @endforelse
    </div>
</div>
@endsection
