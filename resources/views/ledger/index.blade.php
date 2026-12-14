@extends('layouts.app')

@section('title', 'Buku Besar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Buku Besar (General Ledger)</h4>
        <small class="text-muted">Riwayat mutasi transaksi per akun</small>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm no-print">
        <i class="fas fa-print me-1"></i> Cetak
    </button>
</div>

<div class="card border-0 shadow-sm mb-4 no-print">
    <div class="card-body">
        <form action="{{ route('ledger.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label for="account_id" class="form-label">Pilih Akun</label>
                <select name="account_id" id="account_id" class="form-select" onchange="this.form.submit()">
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" {{ optional($selectedAccount)->id === $account->id ? 'selected' : '' }}>
                            {{ $account->code }} - {{ $account->name }} (Saldo Normal: {{ ucfirst($account->normal_balance) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

@if($selectedAccount)
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <span class="fw-bold">{{ $selectedAccount->code }} - {{ $selectedAccount->name }}</span>
                <span class="badge bg-secondary ms-2">{{ $selectedAccount->type_label }}</span>
            </div>
            <span class="small text-muted">Saldo Normal: <strong>{{ ucfirst($selectedAccount->normal_balance) }}</strong></span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Referensi</th>
                        <th>Keterangan</th>
                        <th class="text-end">Debit</th>
                        <th class="text-end">Kredit</th>
                        <th class="text-end">Saldo Berjalan</th>
                    </tr>
                </thead>
                <tbody>
                    @if((float) $selectedAccount->opening_balance != 0)
                        <tr class="table-light">
                            <td>-</td>
                            <td class="fw-semibold">SALDO AWAL</td>
                            <td>Saldo awal akun</td>
                            <td class="text-end">{{ $selectedAccount->normal_balance === 'debit' ? 'Rp ' . number_format($selectedAccount->opening_balance, 0, ',', '.') : '-' }}</td>
                            <td class="text-end">{{ $selectedAccount->normal_balance === 'credit' ? 'Rp ' . number_format($selectedAccount->opening_balance, 0, ',', '.') : '-' }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($selectedAccount->opening_balance, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    @forelse($mutations as $row)
                        <tr>
                            <td>{{ $row['date']->format('d/m/Y') }}</td>
                            <td class="fw-semibold">{{ $row['reference'] }}</td>
                            <td>{{ $row['description'] }}</td>
                            <td class="text-end">Rp {{ number_format($row['debit'], 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($row['credit'], 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($row['balance'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        @if((float) $selectedAccount->opening_balance == 0)
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi untuk akun ini.</td>
                            </tr>
                        @endif
                    @endforelse
                </tbody>
                @if($mutations->isNotEmpty() || (float) $selectedAccount->opening_balance != 0)
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="5" class="text-end">Saldo Akhir</td>
                            <td class="text-end">Rp {{ number_format($runningBalance, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endif
@endsection
