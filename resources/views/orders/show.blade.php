@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Detail Pesanan {{ $order->order_number }}</h4>
        <small class="text-muted">Tanggal: {{ $order->order_date->format('d/m/Y') }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit me-1"></i> Ubah</a>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Informasi Pesanan</div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr><th style="width: 150px;">Pelanggan</th><td>{{ $order->customer_name }} ({{ $order->customer_phone ?? '-' }})</td></tr>
                    <tr><th>Alamat</th><td>{{ $order->shipping_address }}</td></tr>
                    <tr><th>Item</th><td>{{ $order->item_name }}</td></tr>
                    <tr><th>Jumlah</th><td>{{ $order->quantity }} x Rp {{ number_format($order->unit_price, 0, ',', '.') }}</td></tr>
                    <tr><th>Total</th><td class="fw-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td></tr>
                    <tr><th>Status</th><td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td></tr>
                    <tr><th>Catatan</th><td>{{ $order->notes ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Riwayat Pembayaran</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>No. Bayar</th><th>Tanggal</th><th>Metode</th><th class="text-end">Nominal</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($order->payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_number }}</td>
                                <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                                <td>{{ $payment->method_label }}</td>
                                <td class="text-end">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                <td><span class="badge bg-{{ $payment->status_badge }}">{{ $payment->status_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Informasi Pengiriman</div>
            <div class="card-body">
                @if($order->shipment)
                    <table class="table table-sm mb-0">
                        <tr><th style="width: 140px;">No. Resi</th><td class="fw-semibold">{{ $order->shipment->tracking_number }}</td></tr>
                        <tr><th>Kurir</th><td>{{ $order->shipment->courier }}</td></tr>
                        <tr><th>Tgl Kirim</th><td>{{ optional($order->shipment->shipped_date)->format('d/m/Y') ?? '-' }}</td></tr>
                        <tr><th>Tgl Diterima</th><td>{{ optional($order->shipment->delivered_date)->format('d/m/Y') ?? '-' }}</td></tr>
                        <tr><th>Status</th><td><span class="badge bg-{{ $order->shipment->status_badge }}">{{ $order->shipment->status_label }}</span></td></tr>
                    </table>
                @else
                    <p class="text-muted mb-0">Belum ada data pengiriman untuk pesanan ini.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
