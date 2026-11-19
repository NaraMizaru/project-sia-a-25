@extends('layouts.app')

@section('title', 'Laporan Laba Rugi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Laporan Laba Rugi (Income Statement)</h4>
        <small class="text-muted">{{ $companySetting->company_name ?? 'PT Maju Sejahtera' }}</small>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm no-print">
        <i class="fas fa-print me-1"></i> Cetak
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h6 class="fw-bold text-uppercase text-muted mb-3">Pendapatan</h6>
        <table class="table table-sm mb-4">
            <tbody>
                @foreach($revenues as $rev)
                    <tr>
                        <td style="width: 100px;">{{ $rev['code'] }}</td>
                        <td>{{ $rev['name'] }}</td>
                        <td class="text-end">Rp {{ number_format($rev['balance'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="2">Total Pendapatan</td>
                    <td class="text-end">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <h6 class="fw-bold text-uppercase text-muted mb-3">Beban-Beban</h6>
        <table class="table table-sm mb-4">
            <tbody>
                @foreach($expenses as $exp)
                    <tr>
                        <td style="width: 100px;">{{ $exp['code'] }}</td>
                        <td>{{ $exp['name'] }}</td>
                        <td class="text-end">Rp {{ number_format($exp['balance'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="2">Total Beban</td>
                    <td class="text-end">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="p-3 rounded {{ $netIncome >= 0 ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis' }} d-flex justify-content-between align-items-center fw-bold fs-5">
            <span>{{ $netIncome >= 0 ? 'Laba Bersih' : 'Rugi Bersih' }}</span>
            <span>Rp {{ number_format(abs($netIncome), 0, ',', '.') }}</span>
        </div>
    </div>
</div>
@endsection
