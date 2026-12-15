@extends('layouts.mobile')

@section('title', 'Tambah Jurnal')

@section('content')
<div class="bg-[#4A1912] text-white px-4 pt-5 pb-10">
    <div class="flex items-center gap-3">
        <a href="{{ route('journals.index') }}" class="inline-flex items-center justify-center w-8 h-8 text-white font-sans text-2xl font-bold" aria-label="Kembali">&lt;</a>
        <h1 class="text-[26px] font-bold">Tambah Jurnal</h1>
    </div>
</div>

<div class="bg-[#FAF6F0] -mt-6 rounded-t-[28px] px-4 pt-5 pb-8 min-h-[calc(100vh-120px)]">
    <form method="POST" action="{{ route('journals.store') }}" id="journalForm">
        @csrf

        <div class="grid grid-cols-2 gap-3 mb-4">
            <div>
                <label class="block font-sans text-xs text-[#6D5A54] mb-1.5 pl-1" for="date">Tanggal</label>
                <input type="date" id="date" name="date" value="{{ old('date', now()->toDateString()) }}" required
                       class="w-full px-3.5 py-2.5 rounded-2xl border-[1.5px] border-[#4A1912] bg-white font-serif text-sm text-[#141414] outline-none">
            </div>
            <div>
                <label class="block font-sans text-xs text-[#6D5A54] mb-1.5 pl-1" for="reference">No. Jurnal</label>
                <input type="text" id="reference" name="reference" value="{{ old('reference', $defaultReference) }}" required
                       class="w-full px-3.5 py-2.5 rounded-2xl bg-[#EAE3D9] font-serif text-sm text-[#6D5A54] outline-none border border-transparent focus:border-[#4A1912]">
            </div>
        </div>

        <div class="mb-5">
            <label class="block font-sans text-xs text-[#6D5A54] mb-1.5 pl-1" for="description">Keterangan transaksi</label>
            <input type="text" id="description" name="description" value="{{ old('description') }}" placeholder="Contoh: Penjualan Batagor" required
                   class="w-full px-4 py-3 rounded-2xl bg-white border border-[#E6DFD5] font-serif text-[15px] text-[#141414] outline-none focus:border-[#4A1912]">
        </div>

        <div class="text-lg font-bold text-[#141414] mb-3">Rincian Akun</div>

        @php
            $oldDetails = old('details', [
                ['account_id' => $accounts->firstWhere('code', '111')->id ?? '', 'debit' => '', 'credit' => 0],
                ['account_id' => $accounts->firstWhere('code', '411')->id ?? '', 'debit' => 0, 'credit' => ''],
            ]);
        @endphp

        <div id="rowsContainer" class="space-y-3 mb-3.5">
            @foreach($oldDetails as $idx => $detail)
                @php
                    $isCredit = ((float) ($detail['credit'] ?? 0) > 0) || ($idx === 1 && (float) ($detail['debit'] ?? 0) == 0);
                    $amountVal = $isCredit ? ($detail['credit'] ?? '') : ($detail['debit'] ?? '');
                    if ((float) $amountVal === 0.0) { $amountVal = ''; }
                @endphp
                <div class="account-row bg-white border border-[#E6DFD5] rounded-2xl p-3.5" data-index="{{ $idx }}" data-side="{{ $isCredit ? 'credit' : 'debit' }}">
                    <div class="flex items-center justify-between mb-3">
                        <button type="button" class="side-toggle font-sans text-[11px] font-bold px-3 py-1 rounded-full tracking-wider cursor-pointer {{ $isCredit ? 'bg-[#F8DEC4] text-[#C87128]' : 'bg-[#D5EAD8] text-[#2A6B35]' }}">
                            {{ $isCredit ? 'KREDIT' : 'DEBIT' }}
                        </button>
                        <div class="flex items-center gap-2">
                            <span class="ref-label font-sans text-xs text-[#6D5A54]">Ref -</span>
                            @if($idx >= 2)
                                <button type="button" class="remove-row font-sans text-xs text-red-600 hover:text-red-800 px-1.5 py-0.5 cursor-pointer" aria-label="Hapus baris">&times;</button>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-[1fr_140px] gap-2.5 items-center">
                        <select name="details[{{ $idx }}][account_id]" required
                                class="account-select w-full px-3 py-2.5 rounded-xl border border-[#D8CFC4] bg-white font-serif text-sm text-[#141414] outline-none focus:border-[#4A1912]">
                            <option value="" data-code="-">-- Pilih Akun --</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}" data-code="{{ $account->code }}" {{ ($detail['account_id'] ?? '') == $account->id ? 'selected' : '' }}>
                                    {{ $account->name }}
                                </option>
                            @endforeach
                        </select>

                        <div class="flex items-center px-3 py-2 rounded-xl border-[1.5px] border-[#4A1912] bg-white">
                            <span class="font-serif text-sm font-bold text-[#141414] mr-1">Rp</span>
                            <input type="number" min="0" step="1" value="{{ $amountVal }}" placeholder="0"
                                   class="amount-input w-full text-right font-serif text-sm font-bold text-[#141414] outline-none bg-transparent">
                        </div>
                    </div>

                    <input type="hidden" name="details[{{ $idx }}][debit]" class="debit-hidden" value="{{ $isCredit ? 0 : ($amountVal ?: 0) }}">
                    <input type="hidden" name="details[{{ $idx }}][credit]" class="credit-hidden" value="{{ $isCredit ? ($amountVal ?: 0) : 0 }}">
                </div>
            @endforeach
        </div>

        <button type="button" id="btnAddRow"
                class="w-full py-3 px-4 rounded-2xl border-[1.5px] border-dashed border-[#6D5A54] bg-transparent font-serif text-sm font-bold text-[#4A1912] hover:bg-white/60 transition mb-4 cursor-pointer">
            + &nbsp; Tambah baris akun
        </button>

        <div class="bg-[#4A1912] text-white rounded-2xl p-4 mb-5">
            <div class="flex justify-between text-sm mb-1.5">
                <span class="opacity-90">Total Debit</span>
                <span id="totalDebitDisplay" class="font-bold">Rp 0</span>
            </div>
            <div class="flex justify-between text-sm pb-3 border-b border-white/25 mb-3">
                <span class="opacity-90">Total Kredit</span>
                <span id="totalCreditDisplay" class="font-bold">Rp 0</span>
            </div>
            <div class="flex justify-between items-center">
                <span id="diffDisplay" class="text-sm">Selisih Rp 0</span>
                <span id="balanceBadge" class="font-sans text-xs font-bold px-3 py-1 rounded-full bg-[#D5EAD8] text-[#2A6B35]">seimbang</span>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('journals.index') }}"
               class="flex-1 py-3.5 px-4 rounded-2xl border-[1.5px] border-[#4A1912] bg-white text-center font-serif text-base font-bold text-[#4A1912]">
                Batal
            </a>
            <button type="submit"
                    class="flex-[2] py-3.5 px-5 rounded-2xl bg-[#4A1912] hover:bg-[#38120d] text-white font-serif text-base font-bold transition cursor-pointer">
                Simpan Jurnal
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const container = document.getElementById('rowsContainer');
        const btnAddRow = document.getElementById('btnAddRow');
        const totalDebitDisplay = document.getElementById('totalDebitDisplay');
        const totalCreditDisplay = document.getElementById('totalCreditDisplay');
        const diffDisplay = document.getElementById('diffDisplay');
        const balanceBadge = document.getElementById('balanceBadge');

        let nextIndex = container.querySelectorAll('.account-row').length;

        const accountOptionsHtml = `
            <option value="" data-code="-">-- Pilih Akun --</option>
            @foreach($accounts as $account)
                <option value="{{ $account->id }}" data-code="{{ $account->code }}">{{ $account->name }}</option>
            @endforeach
        `;

        function formatRp(num) {
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
        }

        function updateRow(row) {
            const side = row.getAttribute('data-side');
            const select = row.querySelector('.account-select');
            const refLabel = row.querySelector('.ref-label');
            const amountInput = row.querySelector('.amount-input');
            const debitHidden = row.querySelector('.debit-hidden');
            const creditHidden = row.querySelector('.credit-hidden');
            const toggleBtn = row.querySelector('.side-toggle');

            const selectedOpt = select.options[select.selectedIndex];
            const code = selectedOpt ? (selectedOpt.getAttribute('data-code') || '-') : '-';
            refLabel.textContent = 'Ref ' + code;

            const val = Math.max(0, parseFloat(amountInput.value || '0') || 0);
            if (side === 'debit') {
                debitHidden.value = val;
                creditHidden.value = 0;
                toggleBtn.textContent = 'DEBIT';
                toggleBtn.className = 'side-toggle font-sans text-[11px] font-bold px-3 py-1 rounded-full tracking-wider cursor-pointer bg-[#D5EAD8] text-[#2A6B35]';
            } else {
                debitHidden.value = 0;
                creditHidden.value = val;
                toggleBtn.textContent = 'KREDIT';
                toggleBtn.className = 'side-toggle font-sans text-[11px] font-bold px-3 py-1 rounded-full tracking-wider cursor-pointer bg-[#F8DEC4] text-[#C87128]';
            }
        }

        function recalculateTotals() {
            let totalDebit = 0;
            let totalCredit = 0;

            container.querySelectorAll('.account-row').forEach(function (row) {
                updateRow(row);
                totalDebit += parseFloat(row.querySelector('.debit-hidden').value || '0') || 0;
                totalCredit += parseFloat(row.querySelector('.credit-hidden').value || '0') || 0;
            });

            const diff = Math.abs(totalDebit - totalCredit);
            totalDebitDisplay.textContent = formatRp(totalDebit);
            totalCreditDisplay.textContent = formatRp(totalCredit);
            diffDisplay.textContent = 'Selisih ' + formatRp(diff);

            if (diff < 0.01) {
                balanceBadge.textContent = 'seimbang';
                balanceBadge.className = 'font-sans text-xs font-bold px-3 py-1 rounded-full bg-[#D5EAD8] text-[#2A6B35]';
            } else {
                balanceBadge.textContent = 'tidak seimbang';
                balanceBadge.className = 'font-sans text-xs font-bold px-3 py-1 rounded-full bg-red-100 text-red-700';
            }
        }

        function bindRowEvents(row) {
            row.querySelector('.side-toggle').addEventListener('click', function () {
                const current = row.getAttribute('data-side');
                row.setAttribute('data-side', current === 'debit' ? 'credit' : 'debit');
                recalculateTotals();
            });

            row.querySelector('.account-select').addEventListener('change', recalculateTotals);
            row.querySelector('.amount-input').addEventListener('input', recalculateTotals);

            const removeBtn = row.querySelector('.remove-row');
            if (removeBtn) {
                removeBtn.addEventListener('click', function () {
                    row.remove();
                    recalculateTotals();
                });
            }
        }

        container.querySelectorAll('.account-row').forEach(bindRowEvents);

        btnAddRow.addEventListener('click', function () {
            const idx = nextIndex++;
            const div = document.createElement('div');
            div.className = 'account-row bg-white border border-[#E6DFD5] rounded-2xl p-3.5';
            div.setAttribute('data-index', idx);
            div.setAttribute('data-side', 'debit');
            div.innerHTML = `
                <div class="flex items-center justify-between mb-3">
                    <button type="button" class="side-toggle font-sans text-[11px] font-bold px-3 py-1 rounded-full tracking-wider cursor-pointer bg-[#D5EAD8] text-[#2A6B35]">
                        DEBIT
                    </button>
                    <div class="flex items-center gap-2">
                        <span class="ref-label font-sans text-xs text-[#6D5A54]">Ref -</span>
                        <button type="button" class="remove-row font-sans text-xs text-red-600 hover:text-red-800 px-1.5 py-0.5 cursor-pointer" aria-label="Hapus baris">&times;</button>
                    </div>
                </div>
                <div class="grid grid-cols-[1fr_140px] gap-2.5 items-center">
                    <select name="details[${idx}][account_id]" required class="account-select w-full px-3 py-2.5 rounded-xl border border-[#D8CFC4] bg-white font-serif text-sm text-[#141414] outline-none focus:border-[#4A1912]">
                        ${accountOptionsHtml}
                    </select>
                    <div class="flex items-center px-3 py-2 rounded-xl border-[1.5px] border-[#4A1912] bg-white">
                        <span class="font-serif text-sm font-bold text-[#141414] mr-1">Rp</span>
                        <input type="number" min="0" step="1" value="" placeholder="0" class="amount-input w-full text-right font-serif text-sm font-bold text-[#141414] outline-none bg-transparent">
                    </div>
                </div>
                <input type="hidden" name="details[${idx}][debit]" class="debit-hidden" value="0">
                <input type="hidden" name="details[${idx}][credit]" class="credit-hidden" value="0">
            `;
            container.appendChild(div);
            bindRowEvents(div);
            recalculateTotals();
        });

        document.getElementById('journalForm').addEventListener('submit', recalculateTotals);
        recalculateTotals();
    })();
</script>
@endpush
