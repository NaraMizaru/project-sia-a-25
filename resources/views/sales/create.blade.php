@extends('layouts.mobile')

@section('title', 'Catat Penjualan')

@section('content')
<div class="px-4 pt-5 pb-5">
    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center w-8 h-8 text-[#111111] font-sans text-2xl font-bold mb-2.5" aria-label="Kembali">&lt;</a>

    <div class="text-sm text-[#222222] mb-0.5">{{ $formattedDate }}</div>
    <h1 class="text-[32px] font-bold text-[#111111] leading-tight mb-4">Catat Penjualan</h1>

    <form method="POST" action="{{ route('sales.store') }}" id="saleForm">
        @csrf
        <input type="hidden" name="portions" id="portionsInput" value="{{ old('portions', 1) }}">
        <input type="hidden" name="payment_method" id="paymentMethodInput" value="{{ old('payment_method', 'tunai') }}">

        <div class="bg-surface rounded-[22px] px-5 pt-4 pb-5 text-center mb-5">
            <div class="text-[17px] mb-3.5">Jumlah porsi</div>
            <div class="flex items-center justify-center gap-8 mb-3.5">
                <button type="button" id="btnMinus" aria-label="Kurangi porsi"
                        class="w-14 h-14 rounded-full text-3xl leading-none inline-flex items-center justify-center border-[1.5px] border-navActive bg-surface text-[#111111] active:scale-95 transition cursor-pointer">
                    -
                </button>
                <div id="portionDisplay" class="text-[42px] min-w-[54px] text-center">{{ old('portions', 1) }}</div>
                <button type="button" id="btnPlus" aria-label="Tambah porsi"
                        class="w-14 h-14 rounded-full text-3xl leading-none inline-flex items-center justify-center border-[1.5px] border-navActive bg-[#D2834A] text-[#111111] active:scale-95 transition cursor-pointer">
                    +
                </button>
            </div>
            <div class="text-sm text-[#222222]">Harga per porsi Rp {{ number_format($pricePerPortion, 0, ',', '.') }}</div>
        </div>

        <div class="bg-[#D89460] rounded-[18px] px-3.5 pt-3 pb-4 mb-5">
            <div class="text-white text-[15px] font-bold mb-2.5 pl-1.5">Metode Pembayaran</div>
            <div class="grid grid-cols-2 gap-3">
                <button type="button" data-method="tunai"
                        class="pay-option rounded-full py-2.5 px-3 text-center text-base font-bold text-white border-[1.5px] transition cursor-pointer {{ old('payment_method', 'tunai') === 'tunai' ? 'bg-brand border-white shadow-md' : 'bg-brandSoft border-white/90' }}">
                    Tunai
                </button>
                <button type="button" data-method="qris"
                        class="pay-option rounded-full py-2.5 px-3 text-center text-base font-bold text-white border-[1.5px] transition cursor-pointer {{ old('payment_method', 'tunai') === 'qris' ? 'bg-brand border-white shadow-md' : 'bg-brandSoft border-white/90' }}">
                    QRIS
                </button>
            </div>
        </div>

        <div class="bg-surface rounded-[18px] px-6 py-4 flex justify-between items-center mb-14">
            <span class="text-[15px]">Total</span>
            <span class="text-[30px] font-bold" id="totalDisplay">Rp {{ number_format((int) old('portions', 1) * $pricePerPortion, 0, ',', '.') }}</span>
        </div>

        <button type="submit"
                class="block w-full bg-brand hover:bg-brandDark text-white rounded-[18px] py-3.5 px-5 font-serif text-[17px] font-bold transition cursor-pointer">
            Simpan Penjualan
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const pricePerPortion = {{ (int) $pricePerPortion }};
        const portionsInput = document.getElementById('portionsInput');
        const portionDisplay = document.getElementById('portionDisplay');
        const totalDisplay = document.getElementById('totalDisplay');
        const paymentInput = document.getElementById('paymentMethodInput');
        const payButtons = document.querySelectorAll('.pay-option');

        function formatRupiah(amount) {
            return 'Rp ' + amount.toLocaleString('id-ID');
        }

        function updatePortions(nextVal) {
            const val = Math.max(1, nextVal);
            portionsInput.value = val;
            portionDisplay.textContent = val;
            totalDisplay.textContent = formatRupiah(val * pricePerPortion);
        }

        document.getElementById('btnMinus').addEventListener('click', function () {
            updatePortions(parseInt(portionsInput.value || '1', 10) - 1);
        });

        document.getElementById('btnPlus').addEventListener('click', function () {
            updatePortions(parseInt(portionsInput.value || '1', 10) + 1);
        });

        payButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                payButtons.forEach(function (b) {
                    b.classList.remove('bg-brand', 'border-white', 'shadow-md');
                    b.classList.add('bg-brandSoft', 'border-white/90');
                });
                btn.classList.remove('bg-brandSoft', 'border-white/90');
                btn.classList.add('bg-brand', 'border-white', 'shadow-md');
                paymentInput.value = btn.getAttribute('data-method');
            });
        });
    })();
</script>
@endpush
