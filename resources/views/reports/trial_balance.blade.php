@extends('layouts.app')

@section('title', 'Neraca Saldo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Neraca Saldo (Trial Balance)</h4>
        <small class="text-muted">{{ $companySetting->company_name ?? 'PT Maju Sejahtera' }}</small>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm no-print">
        <i class="fas fa-print me-1"></i> Cetak
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 120px;">Kode Akun</th>
                    <th>Nama Akun</th>
                    <th class="text-end" style="width: 220px;">Debit</th>
                    <th class="text-end" style="width: 220px;">Kredit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        <td>{{ $row['code'] }}</td>
                        <td>{{ $row['name'] }}</td>
                        <td class="text-end">{{ $row['debit'] != 0 ? 'Rp ' . number_format($row['debit'], 0, ',', '.') : '-' }}</td>
                        <td class="text-end">{{ $row['credit'] != 0 ? 'Rp ' . number_format($row['credit'], 0, ',', '.') : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="2" class="text-end">Total</td>
                    <td class="text-end">Rp {{ number_format($totalDebit, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($totalCredit, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@if(round($totalDebit, 2) === round($totalCredit, 2))
    <div class="alert alert-success mt-3 small">
        <i class="fas fa-check-circle me-1"></i> Neraca Saldo Seimbang: Total Debit sama dengan Total Kredit.
    </div>
@else
    <div class="alert alert-danger mt-3 small">
        <i class="fas fa-exclamation-triangle me-1"></i> Perhatian: Neraca Saldo tidak seimbang!
    </div>
@endif
@endsection
