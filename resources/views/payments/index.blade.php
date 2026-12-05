@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Daftar Pembayaran</h4>
        <small class="text-muted">Catat dan verifikasi pembayaran pesanan</small>
    </div>
    <a href="{{ route('payments.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Catat Pembayaran
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Pembayaran</th>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th class="text-end">Nominal</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td class="fw-semibold">{{ $payment->payment_number }}</td>
                        <td>
                            <a href="{{ route('orders.show', $payment->order) }}" class="text-decoration-none">
                                {{ $payment->order->order_number }}
                            </a>
                            <div class="small text-muted">{{ $payment->order->customer_name }}</div>
                        </td>
                        <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                        <td>{{ $payment->method_label }}</td>
                        <td class="text-end">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $payment->status_badge }}">{{ $payment->status_label }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('payments.destroy', $payment) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pembayaran ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
        <div class="card-footer bg-white">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
