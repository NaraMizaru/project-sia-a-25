@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard Keuangan</h4>
        <small class="text-muted">Ringkasan kondisi keuangan {{ $companySetting->company_name ?? 'PT Maju Sejahtera' }}</small>
    </div>
    <a href="{{ route('journals.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Catat Jurnal
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Aset</div>
                        <h5 class="fw-bold mb-0 mt-1">Rp {{ number_format($totalAset, 0, ',', '.') }}</h5>
                    </div>
                    <div class="fs-3 text-primary"><i class="fas fa-wallet"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Kewajiban</div>
                        <h5 class="fw-bold mb-0 mt-1">Rp {{ number_format($totalKewajiban, 0, ',', '.') }}</h5>
                    </div>
                    <div class="fs-3 text-warning"><i class="fas fa-file-invoice"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Modal (Ekuitas Akhir)</div>
                        <h5 class="fw-bold mb-0 mt-1">Rp {{ number_format($totalModal, 0, ',', '.') }}</h5>
                    </div>
                    <div class="fs-3 text-info"><i class="fas fa-landmark"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Pendapatan</div>
                        <h5 class="fw-bold mb-0 mt-1 text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h5>
                    </div>
                    <div class="fs-3 text-success"><i class="fas fa-arrow-trend-up"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Total Beban</div>
                        <h5 class="fw-bold mb-0 mt-1 text-danger">Rp {{ number_format($totalBeban, 0, ',', '.') }}</h5>
                    </div>
                    <div class="fs-3 text-danger"><i class="fas fa-arrow-trend-down"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">{{ $labaRugi >= 0 ? 'Laba Bersih' : 'Rugi Bersih' }}</div>
                        <h5 class="fw-bold mb-0 mt-1 {{ $labaRugi >= 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format(abs($labaRugi), 0, ',', '.') }}
                        </h5>
                    </div>
                    <div class="fs-3 {{ $labaRugi >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Ringkasan Keuangan</div>
            <div class="card-body">
                <canvas id="financeChart" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Transaksi Terbaru</span>
                <a href="{{ route('journals.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Referensi</th>
                            <th>Keterangan</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentJournals as $journal)
                            <tr>
                                <td>{{ $journal->date->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('journals.show', $journal) }}" class="text-decoration-none fw-semibold">
                                        {{ $journal->reference }}
                                    </a>
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($journal->description, 45) }}</td>
                                <td class="text-end">Rp {{ number_format($journal->details->sum('debit'), 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi jurnal.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('financeChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Aset', 'Kewajiban', 'Modal', 'Pendapatan', 'Beban'],
                datasets: [{
                    label: 'Nominal (Rp)',
                    data: [
                        {{ $totalAset }},
                        {{ $totalKewajiban }},
                        {{ $totalModal }},
                        {{ $totalPendapatan }},
                        {{ $totalBeban }}
                    ],
                    backgroundColor: [
                        '#0d6efd',
                        '#ffc107',
                        '#0dcaf0',
                        '#198754',
                        '#dc3545'
                    ],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
</script>
@endpush
