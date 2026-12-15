@extends('layouts.mobile')

@section('title', 'Tambah Jurnal Manual')

@section('content')
<div class="px-4 pt-5 pb-5">
    <a href="{{ route('journals.index') }}" class="inline-flex items-center justify-center w-8 h-8 text-[#111111] font-sans text-2xl font-bold mb-2.5" aria-label="Kembali">&lt;</a>
    <h1 class="text-[26px] font-bold mb-4">Tambah Jurnal Manual</h1>

    <form method="POST" action="{{ route('journals.store') }}">
        @csrf

        <div class="bg-surface rounded-[18px] p-4 mb-4 space-y-3">
            <div>
                <label class="block font-sans text-sm font-semibold mb-1" for="date">Tanggal</label>
                <input type="date" id="date" name="date" value="{{ old('date', now()->toDateString()) }}" required
                       class="w-full px-3 py-2.5 border border-neutral-300 rounded-xl font-sans text-sm bg-white outline-none focus:border-brand">
            </div>
            <div>
                <label class="block font-sans text-sm font-semibold mb-1" for="reference">No. Referensi</label>
                <input type="text" id="reference" name="reference" value="{{ old('reference', $defaultReference) }}" required
                       class="w-full px-3 py-2.5 border border-neutral-300 rounded-xl font-sans text-sm bg-white outline-none focus:border-brand">
            </div>
            <div>
                <label class="block font-sans text-sm font-semibold mb-1" for="description">Keterangan</label>
                <input type="text" id="description" name="description" value="{{ old('description') }}" placeholder="Contoh: Penjualan Batagor / Beban Listrik" required
                       class="w-full px-3 py-2.5 border border-neutral-300 rounded-xl font-sans text-sm bg-white outline-none focus:border-brand">
            </div>
        </div>

        <div class="bg-surface rounded-[18px] p-4 mb-4">
            <div class="font-sans text-sm font-semibold mb-2.5">Detail Akun (Debit &amp; Kredit harus seimbang)</div>

            @for($i = 0; $i < 2; $i++)
                <div class="bg-white border border-neutral-200 rounded-xl p-3 mb-2.5 last:mb-0">
                    <select name="details[{{ $i }}][account_id]" required
                            class="w-full px-3 py-2.5 border border-neutral-300 rounded-lg font-sans text-sm bg-white outline-none focus:border-brand">
                        <option value="">-- Pilih Akun --</option>
                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}" {{ old("details.$i.account_id") == $account->id ? 'selected' : '' }}>
                                {{ $account->code }} - {{ $account->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="grid grid-cols-2 gap-2 mt-2">
                        <div>
                            <label class="block font-sans text-xs font-semibold mb-1">Debit (Rp)</label>
                            <input type="number" name="details[{{ $i }}][debit]" min="0" step="1" value="{{ old("details.$i.debit", 0) }}"
                                   class="w-full px-3 py-2 border border-neutral-300 rounded-lg font-sans text-sm bg-white outline-none focus:border-brand">
                        </div>
                        <div>
                            <label class="block font-sans text-xs font-semibold mb-1">Kredit (Rp)</label>
                            <input type="number" name="details[{{ $i }}][credit]" min="0" step="1" value="{{ old("details.$i.credit", 0) }}"
                                   class="w-full px-3 py-2 border border-neutral-300 rounded-lg font-sans text-sm bg-white outline-none focus:border-brand">
                        </div>
                    </div>
                </div>
            @endfor
        </div>

        <button type="submit"
                class="w-full bg-brand hover:bg-brandDark text-white rounded-[18px] py-3.5 font-serif text-base font-bold transition cursor-pointer">
            Simpan Jurnal
        </button>
    </form>
</div>
@endsection
