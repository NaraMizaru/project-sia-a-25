@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Daftar Akun (Chart of Accounts)</h4>
        <small class="text-muted">Kelola kode dan kategori akun untuk pencatatan jurnal</small>
    </div>
    <a href="{{ route('accounts.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Akun
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 120px;">Kode Akun</th>
                    <th>Nama Akun</th>
                    <th>Kategori</th>
                    <th>Saldo Normal</th>
                    <th class="text-end">Saldo Awal</th>
                    <th class="text-end" style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $account)
                    <tr>
                        <td class="fw-semibold">{{ $account->code }}</td>
                        <td>{{ $account->name }}</td>
                        <td><span class="badge bg-secondary">{{ $account->type_label }}</span></td>
                        <td>
                            <span class="badge {{ $account->normal_balance === 'debit' ? 'bg-primary' : 'bg-success' }}">
                                {{ ucfirst($account->normal_balance) }}
                            </span>
                        </td>
                        <td class="text-end">Rp {{ number_format($account->opening_balance, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <a href="{{ route('accounts.edit', $account) }}" class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('accounts.destroy', $account) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data akun.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($totalOpeningDebit > 0 || $totalOpeningCredit > 0)
    @if(round($totalOpeningDebit, 2) === round($totalOpeningCredit, 2))
        <div class="alert alert-success mt-3 small">
            <i class="fas fa-check-circle me-1"></i> Saldo Awal Seimbang: Total Debit (Rp {{ number_format($totalOpeningDebit, 0, ',', '.') }}) = Total Kredit (Rp {{ number_format($totalOpeningCredit, 0, ',', '.') }}).
        </div>
    @else
        <div class="alert alert-warning mt-3 small">
            <i class="fas fa-exclamation-triangle me-1"></i> Perhatian: Total Saldo Awal Debit (Rp {{ number_format($totalOpeningDebit, 0, ',', '.') }}) belum sama dengan Total Kredit (Rp {{ number_format($totalOpeningCredit, 0, ',', '.') }}). Pastikan keduanya seimbang agar Neraca tetap seimbang.
        </div>
    @endif
@endif
@endsection
