@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Transaksi Penjualan</h4>
        <small class="text-muted">Pencatatan penjualan tunai &amp; transfer (otomatis terhubung ke Jurnal Umum)</small>
    </div>
    <a href="{{ route('sales.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Penjualan
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Referensi</th>
                    <th>Pelanggan</th>
                    <th>Metode</th>
                    <th>Akun Debit / Kredit</th>
                    <th class="text-end">Nominal</th>
                    <th class="text-end" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                    <tr>
                        <td>{{ $sale->date->format('d/m/Y') }}</td>
                        <td class="fw-semibold">{{ $sale->reference }}</td>
                        <td>
                            <div>{{ $sale->customer_name }}</div>
                            @if($sale->description)
                                <small class="text-muted">{{ $sale->description }}</small>
                            @endif
                        </td>
                        <td>
                            @if($sale->payment_type === 'cash')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Tunai</span>
                            @else
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Transfer</span>
                            @endif
                        </td>
                        <td class="small">
                            <div><span class="text-muted">D:</span> {{ $sale->debitAccount->code ?? '-' }} - {{ $sale->debitAccount->name ?? '-' }}</div>
                            <div><span class="text-muted">K:</span> {{ $sale->revenueAccount->code ?? '-' }} - {{ $sale->revenueAccount->name ?? '-' }}</div>
                        </td>
                        <td class="text-end fw-semibold">Rp {{ number_format($sale->amount, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-info" title="Detail & Cetak Nota">
                                <i class="fas fa-print"></i>
                            </a>
                            <a href="{{ route('sales.edit', $sale) }}" class="btn btn-sm btn-outline-warning" title="Ubah">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus transaksi penjualan ini? Jurnal terkait juga akan ikut terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($sales->hasPages())
        <div class="card-footer bg-white">
            {{ $sales->links() }}
        </div>
    @endif
</div>
@endsection
