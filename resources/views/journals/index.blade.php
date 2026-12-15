@extends('layouts.mobile')

@section('title', 'Jurnal Umum')

@section('content')
<div class="bg-brand text-white px-4 pt-4 pb-5">
    <div class="flex items-center justify-between mb-3.5">
        <div class="flex items-center gap-2">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center w-8 h-8 text-white font-sans text-2xl font-bold" aria-label="Kembali">&lt;</a>
            <h1 class="text-[28px] font-bold">Jurnal Umum</h1>
        </div>
        <span class="border border-white/85 rounded-full px-3 py-1 text-xs">{{ strtolower($headerDate) }}</span>
    </div>

    <div class="border border-white/75 rounded-[20px] px-4 pt-3.5 pb-4">
        <div class="text-sm opacity-95 mb-1.5">Total Pendapatan {{ $periodLabel }}</div>
        <div class="text-[32px] font-bold mb-2.5">Rp {{ number_format($periodTotalRevenue, 0, ',', '.') }}</div>
        <span class="inline-block border border-white/85 rounded-full px-5 py-1 text-sm">{{ $activeDaysCount }} Hari</span>
    </div>
</div>

<div class="px-4 pt-4 pb-8">
    <form method="GET" action="{{ route('journals.index') }}" class="mb-4">
        <select name="period" onchange="this.form.submit()" aria-label="Pilih Periode"
                class="appearance-none bg-surface border-[1.5px] border-navActive rounded-full px-4 py-1.5 font-serif text-[15px] font-bold text-[#111111] cursor-pointer">
            @foreach($availablePeriods as $item)
                <option value="{{ $item['value'] }}" {{ $period === $item['value'] ? 'selected' : '' }}>
                    Periode: {{ $item['label'] }}
                </option>
            @endforeach
        </select>
    </form>

    @forelse($journals as $journal)
        @php
            $jDate = $journal->date->locale('id');
        @endphp
        <div class="grid grid-cols-[44px_1fr] gap-3 items-start mb-4">
            <div class="bg-brand text-white rounded-md py-1.5 px-1 text-center leading-tight mt-2">
                <span class="block text-[15px] font-bold">{{ $jDate->format('d') }}</span>
                <span class="block text-[11px] uppercase">{{ strtoupper($jDate->translatedFormat('M')) }}</span>
            </div>

            <div class="bg-surface rounded-[18px] px-3.5 py-3">
                <div class="flex justify-between items-center border-b border-neutral-400 pb-1.5 mb-2.5">
                    <span class="text-[15px] font-bold">{{ $journal->description }}</span>
                    @if($journal->isBalanced())
                        <span class="bg-successBg text-success font-sans text-[11px] font-semibold px-2.5 py-0.5 rounded-full">seimbang</span>
                    @endif
                </div>

                @foreach($journal->details as $detail)
                    @php $isDebit = $detail->debit > 0; @endphp
                    <div class="flex justify-between items-start mb-2 last:mb-0">
                        <div class="flex items-start gap-2">
                            <span class="w-[18px] h-[18px] rounded-full font-sans text-[11px] font-bold inline-flex items-center justify-center mt-0.5 shrink-0 {{ $isDebit ? 'bg-successBg text-success' : 'bg-[#F4C056] text-[#C87128]' }}">
                                {{ $isDebit ? 'D' : 'K' }}
                            </span>
                            <div>
                                <div class="text-sm font-bold {{ $isDebit ? '' : 'pl-2' }}">
                                    {{ $detail->account->name ?? '-' }}
                                </div>
                                <div class="text-[11px] text-[#444444]">Reff {{ $detail->account->code ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="text-sm font-bold {{ $isDebit ? 'text-success' : 'text-[#D2834A]' }}">
                            Rp {{ number_format($isDebit ? $detail->debit : $detail->credit, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="text-center py-8 px-4 font-sans text-neutral-500 text-sm">
            Belum ada catatan jurnal pada periode {{ $periodLabel }}.
        </div>
    @endforelse
</div>

<a href="{{ route('journals.create') }}" title="Tambah Jurnal Manual" aria-label="Tambah Jurnal Manual"
   class="fixed bottom-[72px] right-[max(18px,calc(50%-197px))] w-12 h-12 rounded-full bg-[#ECA242] hover:bg-[#d98e2f] text-white inline-flex items-center justify-center font-sans text-3xl shadow-lg z-40 transition">
    +
</a>
@endsection
