@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($debitAccounts->isEmpty() || $revenueAccounts->isEmpty())
    <div class="alert alert-warning small">
        <i class="fas fa-exclamation-triangle me-1"></i>
        Pastikan Anda sudah memiliki minimal 1 akun bertipe <strong>Aset</strong> (Kas/Piutang) dan 1 akun bertipe <strong>Pendapatan</strong> pada menu <a href="{{ route('accounts.index') }}">Daftar Akun</a>.
    </div>
@endif

<div class="row g-3 mb-3">
    <div class="col-md-3">
        <label for="date" class="form-label">Tanggal Penjualan</label>
        <input type="date" name="date" id="date" class="form-control" value="{{ old('date', isset($sale) ? $sale->date->format('Y-m-d') : date('Y-m-d')) }}" required>
    </div>
    <div class="col-md-3">
        <label for="reference" class="form-label">Nomor Referensi / Faktur</label>
        <input type="text" name="reference" id="reference" class="form-control" value="{{ old('reference', $sale->reference ?? $defaultReference ?? '') }}" placeholder="PJ-001" required>
    </div>
    <div class="col-md-4">
        <label for="customer_name" class="form-label">Nama Pelanggan</label>
        <input type="text" name="customer_name" id="customer_name" class="form-control" value="{{ old('customer_name', $sale->customer_name ?? '') }}" placeholder="Contoh: Toko Sinar Jaya" required>
    </div>
    <div class="col-md-2">
        <label for="payment_type" class="form-label">Metode Pembayaran</label>
        <select name="payment_type" id="payment_type" class="form-select" required>
            <option value="cash" {{ old('payment_type', $sale->payment_type ?? 'cash') === 'cash' ? 'selected' : '' }}>Tunai</option>
            <option value="transfer" {{ old('payment_type', $sale->payment_type ?? 'cash') === 'transfer' ? 'selected' : '' }}>Transfer</option>
        </select>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="debit_account_id" class="form-label">Akun Debit (Kas / Bank)</label>
        <select name="debit_account_id" id="debit_account_id" class="form-select" required>
            <option value="">-- Pilih Akun Debit --</option>
            @foreach($debitAccounts as $account)
                <option
                    value="{{ $account->id }}"
                    data-label="{{ $account->code }} - {{ $account->name }}"
                    data-name="{{ strtolower($account->name) }}"
                    {{ (string) old('debit_account_id', $sale->debit_account_id ?? '') === (string) $account->id ? 'selected' : '' }}
                >
                    {{ $account->code }} - {{ $account->name }}
                </option>
            @endforeach
        </select>
        <div class="form-text">Tunai umumnya ke <em>Kas</em>, Transfer umumnya ke <em>Bank / Kas</em>.</div>
    </div>
    <div class="col-md-4">
        <label for="revenue_account_id" class="form-label">Akun Kredit (Penjualan / Pendapatan)</label>
        <select name="revenue_account_id" id="revenue_account_id" class="form-select" required>
            <option value="">-- Pilih Akun Pendapatan --</option>
            @foreach($revenueAccounts as $account)
                <option
                    value="{{ $account->id }}"
                    data-label="{{ $account->code }} - {{ $account->name }}"
                    {{ (string) old('revenue_account_id', $sale->revenue_account_id ?? ($revenueAccounts->first()->id ?? '')) === (string) $account->id ? 'selected' : '' }}
                >
                    {{ $account->code }} - {{ $account->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label for="amount" class="form-label">Nominal Penjualan (Rp)</label>
        <input type="number" step="0.01" min="0.01" name="amount" id="amount" class="form-control text-end" value="{{ old('amount', isset($sale) ? $sale->amount : '') }}" placeholder="0" required>
    </div>
</div>

<div class="mb-4">
    <label for="description" class="form-label">Keterangan <span class="text-muted fw-normal">(opsional)</span></label>
    <input type="text" name="description" id="description" class="form-control" value="{{ old('description', $sale->description ?? '') }}" placeholder="Jika dikosongkan akan terisi otomatis">
</div>

<div class="border rounded p-3 bg-light mb-4">
    <div class="fw-semibold small text-uppercase text-muted mb-2">
        <i class="fas fa-book me-1"></i> Preview Jurnal Otomatis
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered bg-white mb-0">
            <thead class="table-light">
                <tr>
                    <th>Akun</th>
                    <th class="text-end" style="width: 180px;">Debit</th>
                    <th class="text-end" style="width: 180px;">Kredit</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td id="previewDebitAccount">-</td>
                    <td class="text-end" id="previewDebitAmount">Rp 0</td>
                    <td class="text-end text-muted">Rp 0</td>
                </tr>
                <tr>
                    <td class="ps-4" id="previewRevenueAccount">-</td>
                    <td class="text-end text-muted">Rp 0</td>
                    <td class="text-end" id="previewCreditAmount">Rp 0</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paymentType = document.getElementById('payment_type');
    const debitSelect = document.getElementById('debit_account_id');
    const revenueSelect = document.getElementById('revenue_account_id');
    const amountInput = document.getElementById('amount');

    const previewDebitAccount = document.getElementById('previewDebitAccount');
    const previewRevenueAccount = document.getElementById('previewRevenueAccount');
    const previewDebitAmount = document.getElementById('previewDebitAmount');
    const previewCreditAmount = document.getElementById('previewCreditAmount');

    function formatRupiah(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount || 0);
    }

    function autoSelectDebitAccount() {
        const keywords = paymentType.value === 'transfer' ? ['bank', 'kas'] : ['kas'];
        let match = null;
        for (const keyword of keywords) {
            match = Array.from(debitSelect.options).find(opt => {
                const name = opt.getAttribute('data-name') || '';
                return name.includes(keyword);
            });
            if (match) break;
        }
        if (match) {
            debitSelect.value = match.value;
        }
        updatePreview();
    }

    function updatePreview() {
        const debitOpt = debitSelect.options[debitSelect.selectedIndex];
        const revenueOpt = revenueSelect.options[revenueSelect.selectedIndex];
        const amount = parseFloat(amountInput.value) || 0;

        previewDebitAccount.textContent = debitOpt && debitOpt.value ? debitOpt.getAttribute('data-label') : '-';
        previewRevenueAccount.textContent = revenueOpt && revenueOpt.value ? revenueOpt.getAttribute('data-label') : '-';
        previewDebitAmount.textContent = formatRupiah(amount);
        previewCreditAmount.textContent = formatRupiah(amount);
    }

    paymentType.addEventListener('change', autoSelectDebitAccount);
    debitSelect.addEventListener('change', updatePreview);
    revenueSelect.addEventListener('change', updatePreview);
    amountInput.addEventListener('input', updatePreview);

    if (!debitSelect.value) {
        autoSelectDebitAccount();
    } else {
        updatePreview();
    }
});
</script>
@endpush
