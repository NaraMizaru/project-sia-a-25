@extends('layouts.app')

@section('title', 'Tambah Penjualan')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Tambah Transaksi Penjualan</h4>
    <small class="text-muted">Jurnal umum akan dibuat otomatis saat transaksi disimpan</small>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('sales.store') }}" method="POST">
            @csrf
            @include('sales._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan Penjualan
                </button>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
