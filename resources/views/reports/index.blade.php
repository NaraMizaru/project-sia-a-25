@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Laporan Pesanan, Pembayaran & Pengiriman</h4>
        <small class="text-muted">{{ $companySetting->company_name ?? 'PT Maju Sejahtera' }}</small>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm no-print">
        <i class="fas fa-print me-1"></i> Cetak
    </button>
</div>

<div class="card border-0 shadow-sm mb-4 no-print">
    <div class="card-body">
        <form action="{{ route('reports.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Total Pesanan</div>
                <h5 class="fw-bold mb-0">{{ $totalOrders }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Nilai Pesanan Aktif</div>
                <h5 class="fw-bold mb-0">Rp {{ number_format($totalOrderAmount, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Pembayaran Terverifikasi</div>
                <h5 class="fw-bold mb-0 text-success">Rp {{ number_format($totalVerifiedPayments, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Pengiriman Terkirim</div>
                <h5 class="fw-bold mb-0 text-primary">{{ $totalDelivered }}</h5>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Item</th>
                    <th class="text-end">Total Pesanan</th>
                    <th class="text-end">Total Dibayar</th>
                    <th>Pengiriman (Resi)</th>
                    <th>Status Pesanan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php
                        $paid = $order->payments->where('status', 'verified')->sum('amount');
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $order->order_number }}</td>
                        <td>{{ $order->order_date->format('d/m/Y') }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->item_name }} ({{ $order->quantity }}x)</td>
                        <td class="text-end">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($paid, 0, ',', '.') }}</td>
                        <td>
                            @if($order->shipment)
                                <div>{{ $order->shipment->tracking_number }} ({{ $order->shipment->courier }})</div>
                                <span class="badge bg-{{ $order->shipment->status_badge }}">{{ $order->shipment->status_label }}</span>
                            @else
                                <span class="text-muted small">Belum dikirim</span>
                            @endif
                        </td>
                        <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
