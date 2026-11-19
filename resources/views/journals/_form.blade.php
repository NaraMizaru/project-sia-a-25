@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <label for="date" class="form-label">Tanggal Transaksi</label>
        <input type="date" name="date" id="date" class="form-control" value="{{ old('date', isset($journal) ? $journal->date->format('Y-m-d') : date('Y-m-d')) }}" required>
    </div>
    <div class="col-md-3">
        <label for="reference" class="form-label">Nomor Referensi</label>
        <input type="text" name="reference" id="reference" class="form-control" value="{{ old('reference', $journal->reference ?? $defaultReference ?? '') }}" placeholder="JU-001" required>
    </div>
    <div class="col-md-6">
        <label for="description" class="form-label">Keterangan Transaksi</label>
        <input type="text" name="description" id="description" class="form-control" value="{{ old('description', $journal->description ?? '') }}" placeholder="Contoh: Penerimaan pendapatan jasa tunai" required>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h6 class="fw-bold mb-0">Rincian Akun (Minimal 2 Baris)</h6>
    <button type="button" class="btn btn-sm btn-outline-primary" id="addRowBtn">
        <i class="fas fa-plus me-1"></i> Tambah Baris
    </button>
</div>

<div class="table-responsive mb-3">
    <table class="table table-bordered align-middle" id="journalDetailsTable">
        <thead class="table-light">
            <tr>
                <th>Akun</th>
                <th style="width: 200px;">Debit (Rp)</th>
                <th style="width: 200px;">Kredit (Rp)</th>
                <th style="width: 60px;" class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php
                $rows = old('details', isset($journal) ? $journal->details->toArray() : [
                    ['account_id' => '', 'debit' => 0, 'credit' => 0],
                    ['account_id' => '', 'debit' => 0, 'credit' => 0],
                ]);
            @endphp

            @foreach($rows as $index => $row)
                <tr class="detail-row">
                    <td>
                        <select name="details[{{ $index }}][account_id]" class="form-select" required>
                            <option value="">-- Pilih Akun --</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->id }}" {{ (string)($row['account_id'] ?? '') === (string)$account->id ? 'selected' : '' }}>
                                    {{ $account->code }} - {{ $account->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="details[{{ $index }}][debit]" class="form-control text-end debit-input" value="{{ $row['debit'] ?? 0 }}">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="details[{{ $index }}][credit]" class="form-control text-end credit-input" value="{{ $row['credit'] ?? 0 }}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-row-btn" title="Hapus Baris">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="table-light fw-bold">
            <tr>
                <td class="text-end">Total</td>
                <td class="text-end" id="totalDebitDisplay">Rp 0</td>
                <td class="text-end" id="totalCreditDisplay">Rp 0</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
</div>

<div id="balanceStatus" class="alert alert-secondary py-2 small mb-4">
    Masukkan nominal debit dan kredit yang seimbang.
</div>

<template id="accountOptionsTemplate">
    <option value="">-- Pilih Akun --</option>
    @foreach($accounts as $account)
        <option value="{{ $account->id }}">{{ $account->code }} - {{ $account->name }}</option>
    @endforeach
</template>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.querySelector('#journalDetailsTable tbody');
    const addRowBtn = document.getElementById('addRowBtn');
    const totalDebitDisplay = document.getElementById('totalDebitDisplay');
    const totalCreditDisplay = document.getElementById('totalCreditDisplay');
    const balanceStatus = document.getElementById('balanceStatus');
    const optionsHtml = document.getElementById('accountOptionsTemplate').innerHTML;

    function formatRupiah(amount) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
    }

    function recalculate() {
        let totalDebit = 0;
        let totalCredit = 0;

        tbody.querySelectorAll('.detail-row').forEach(row => {
            const d = parseFloat(row.querySelector('.debit-input').value) || 0;
            const c = parseFloat(row.querySelector('.credit-input').value) || 0;
            totalDebit += d;
            totalCredit += c;
        });

        totalDebitDisplay.textContent = formatRupiah(totalDebit);
        totalCreditDisplay.textContent = formatRupiah(totalCredit);

        if (totalDebit > 0 && Math.abs(totalDebit - totalCredit) < 0.01) {
            balanceStatus.className = 'alert alert-success py-2 small mb-4';
            balanceStatus.innerHTML = '<i class="fas fa-check-circle me-1"></i> Seimbang (Balance): Total Debit dan Kredit sama.';
        } else {
            balanceStatus.className = 'alert alert-warning py-2 small mb-4';
            balanceStatus.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Belum Seimbang: Selisih ' + formatRupiah(Math.abs(totalDebit - totalCredit));
        }
    }

    function reindexRows() {
        tbody.querySelectorAll('.detail-row').forEach((row, idx) => {
            row.querySelector('select').name = `details[${idx}][account_id]`;
            row.querySelector('.debit-input').name = `details[${idx}][debit]`;
            row.querySelector('.credit-input').name = `details[${idx}][credit]`;
        });
    }

    addRowBtn.addEventListener('click', function () {
        const idx = tbody.querySelectorAll('.detail-row').length;
        const tr = document.createElement('tr');
        tr.className = 'detail-row';
        tr.innerHTML = `
            <td><select name="details[${idx}][account_id]" class="form-select" required>${optionsHtml}</select></td>
            <td><input type="number" step="0.01" min="0" name="details[${idx}][debit]" class="form-control text-end debit-input" value="0"></td>
            <td><input type="number" step="0.01" min="0" name="details[${idx}][credit]" class="form-control text-end credit-input" value="0"></td>
            <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-row-btn" title="Hapus Baris"><i class="fas fa-times"></i></button></td>
        `;
        tbody.appendChild(tr);
        recalculate();
    });

    tbody.addEventListener('click', function (e) {
        const btn = e.target.closest('.remove-row-btn');
        if (!btn) return;
        if (tbody.querySelectorAll('.detail-row').length <= 2) {
            alert('Minimal harus terdapat 2 baris detail jurnal.');
            return;
        }
        btn.closest('.detail-row').remove();
        reindexRows();
        recalculate();
    });

    tbody.addEventListener('input', function (e) {
        if (e.target.classList.contains('debit-input') && parseFloat(e.target.value) > 0) {
            e.target.closest('.detail-row').querySelector('.credit-input').value = 0;
        }
        if (e.target.classList.contains('credit-input') && parseFloat(e.target.value) > 0) {
            e.target.closest('.detail-row').querySelector('.debit-input').value = 0;
        }
        recalculate();
    });

    recalculate();
});
</script>
@endpush
