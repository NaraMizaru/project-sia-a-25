@extends('layouts.app')

@section('title', 'Ubah Penjualan')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Ubah Transaksi Penjualan ({{ $sale->reference }})</h4>
    <small class="text-muted">Perubahan penjualan akan otomatis memperbarui jurnal dan laporan keuangan</small>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('sales.update', $sale) }}" method="POST">
            @csrf
            @method('PUT')
            @include('sales._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Perbarui Penjualan
                </button>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
