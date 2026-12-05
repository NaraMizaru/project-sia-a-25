@extends('layouts.app')

@section('title', 'Pengiriman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Daftar Pengiriman</h4>
        <small class="text-muted">Kelola resi, kurir, dan status pengiriman pesanan</small>
    </div>
    <a href="{{ route('shipments.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Pengiriman
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Resi</th>
                    <th>No. Pesanan</th>
                    <th>Kurir</th>
                    <th>Tgl Kirim</th>
                    <th>Tgl Diterima</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shipments as $shipment)
                    <tr>
                        <td class="fw-semibold">{{ $shipment->tracking_number }}</td>
                        <td>
                            <a href="{{ route('orders.show', $shipment->order) }}" class="text-decoration-none">
                                {{ $shipment->order->order_number }}
                            </a>
                            <div class="small text-muted">{{ $shipment->order->customer_name }}</div>
                        </td>
                        <td>{{ $shipment->courier }}</td>
                        <td>{{ optional($shipment->shipped_date)->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ optional($shipment->delivered_date)->format('d/m/Y') ?? '-' }}</td>
                        <td><span class="badge bg-{{ $shipment->status_badge }}">{{ $shipment->status_label }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('shipments.edit', $shipment) }}" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data pengiriman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data pengiriman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($shipments->hasPages())
        <div class="card-footer bg-white">{{ $shipments->links() }}</div>
    @endif
</div>
@endsection
