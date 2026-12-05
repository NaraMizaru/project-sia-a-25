@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard</h4>
        <small class="text-muted">Ringkasan pesanan, pembayaran, dan pengiriman</small>
    </div>
    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Pesanan
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Total Pesanan</div>
                    <h4 class="fw-bold mb-0 mt-1">{{ $totalPesanan }}</h4>
                    <small class="text-muted">Rp {{ number_format($totalNilaiPesanan, 0, ',', '.') }}</small>
                </div>
                <div class="fs-2 text-primary"><i class="fas fa-shopping-cart"></i></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Pembayaran Terverifikasi</div>
                    <h5 class="fw-bold mb-0 mt-1 text-success">Rp {{ number_format($totalPembayaranMasuk, 0, ',', '.') }}</h5>
                </div>
                <div class="fs-2 text-success"><i class="fas fa-credit-card"></i></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Dalam Pengiriman</div>
                    <h4 class="fw-bold mb-0 mt-1 text-info">{{ $dalamPengiriman }}</h4>
                </div>
                <div class="fs-2 text-info"><i class="fas fa-truck"></i></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Pesanan Selesai</div>
                    <h4 class="fw-bold mb-0 mt-1 text-success">{{ $pesananSelesai }}</h4>
                </div>
                <div class="fs-2 text-success"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Status Pesanan</div>
            <div class="card-body">
                <canvas id="orderStatusChart" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Pesanan Terbaru</span>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('orders.show', $order) }}" class="fw-semibold text-decoration-none">
                                        {{ $order->order_number }}
                                    </a>
                                    <div class="small text-muted">{{ $order->order_date->format('d/m/Y') }}</div>
                                </td>
                                <td>
                                    <div>{{ $order->customer_name }}</div>
                                    <small class="text-muted">{{ $order->item_name }} ({{ $order->quantity }}x)</small>
                                </td>
                                <td class="text-end">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada pesanan.</td>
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
    const ctx = document.getElementById('orderStatusChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Menunggu', 'Dibayar', 'Dikirim', 'Selesai', 'Dibatalkan'],
                datasets: [{
                    label: 'Jumlah Pesanan',
                    data: [
                        {{ $statusCounts['pending'] }},
                        {{ $statusCounts['paid'] }},
                        {{ $statusCounts['shipped'] }},
                        {{ $statusCounts['completed'] }},
                        {{ $statusCounts['cancelled'] }}
                    ],
                    backgroundColor: ['#ffc107', '#0dcaf0', '#0d6efd', '#198754', '#dc3545'],
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    }
</script>
@endpush
