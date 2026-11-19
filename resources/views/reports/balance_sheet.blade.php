@extends('layouts.app')

@section('title', 'Neraca')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Neraca (Balance Sheet)</h4>
        <small class="text-muted">{{ $companySetting->company_name ?? 'PT Maju Sejahtera' }}</small>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm no-print">
        <i class="fas fa-print me-1"></i> Cetak
    </button>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold">ASET</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <tbody>
                        @foreach($assets as $asset)
                            <tr>
                                <td style="width: 90px;">{{ $asset['code'] }}</td>
                                <td>{{ $asset['name'] }}</td>
                                <td class="text-end">Rp {{ number_format($asset['balance'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="2">Total Aset</td>
                            <td class="text-end">Rp {{ number_format($totalAssets, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-bold">KEWAJIBAN & EKUITAS</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th colspan="3">Kewajiban</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($liabilities as $liability)
                            <tr>
                                <td style="width: 90px;">{{ $liability['code'] }}</td>
                                <td>{{ $liability['name'] }}</td>
                                <td class="text-end">Rp {{ number_format($liability['balance'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        <tr class="fw-semibold">
                            <td colspan="2">Total Kewajiban</td>
                            <td class="text-end">Rp {{ number_format($totalLiabilities, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>

                    <thead class="table-light">
                        <tr>
                            <th colspan="3">Ekuitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>301</td>
                            <td>Modal Akhir (Modal + Laba/Rugi - Prive)</td>
                            <td class="text-end">Rp {{ number_format($totalEquity, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>

                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="2">Total Kewajiban & Ekuitas</td>
                            <td class="text-end">Rp {{ number_format($totalLiabilitiesAndEquity, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

@if(round($totalAssets, 2) === round($totalLiabilitiesAndEquity, 2))
    <div class="alert alert-success mt-3 small">
        <i class="fas fa-check-circle me-1"></i> Neraca Seimbang: Total Aset (Rp {{ number_format($totalAssets, 0, ',', '.') }}) = Total Kewajiban + Ekuitas (Rp {{ number_format($totalLiabilitiesAndEquity, 0, ',', '.') }}).
    </div>
@else
    <div class="alert alert-danger mt-3 small">
        <i class="fas fa-exclamation-triangle me-1"></i> Perhatian: Neraca tidak seimbang!
    </div>
@endif
@endsection
