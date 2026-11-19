@extends('layouts.app')

@section('title', 'Laporan Perubahan Modal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Laporan Perubahan Modal (Statement of Owner's Equity)</h4>
        <small class="text-muted">{{ $companySetting->company_name ?? 'PT Maju Sejahtera' }}</small>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm no-print">
        <i class="fas fa-print me-1"></i> Cetak
    </button>
</div>

<div class="card border-0 shadow-sm" style="max-width: 700px;">
    <div class="card-body">
        <table class="table align-middle mb-0">
            <tbody>
                <tr>
                    <td>Modal Awal</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($modalAwal, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>{{ $netIncome >= 0 ? 'Laba Bersih Periode Berjalan' : 'Rugi Bersih Periode Berjalan' }}</td>
                    <td class="text-end {{ $netIncome >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $netIncome >= 0 ? '+' : '-' }} Rp {{ number_format(abs($netIncome), 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <td>Prive (Pengambilan Pribadi Pemilik)</td>
                    <td class="text-end text-danger">- Rp {{ number_format($prive, 0, ',', '.') }}</td>
                </tr>
            </tbody>
            <tfoot class="table-light fw-bold fs-5">
                <tr>
                    <td>Modal Akhir</td>
                    <td class="text-end text-primary">Rp {{ number_format($modalAkhir, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
