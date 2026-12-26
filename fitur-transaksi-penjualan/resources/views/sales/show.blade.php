@extends('layouts.app')

@section('title', 'Nota Penjualan ' . $sale->reference)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <div>
        <h4 class="fw-bold mb-0">Detail &amp; Nota Penjualan {{ $sale->reference }}</h4>
        <small class="text-muted">Tanggal: {{ $sale->date->format('d/m/Y') }}</small>
    </div>
    <div class="d-flex gap-2">
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="fas fa-print me-1"></i> Cetak Nota
        </button>
        <a href="{{ route('sales.edit', $sale) }}" class="btn btn-warning btn-sm">
            <i class="fas fa-edit me-1"></i> Ubah
        </a>
        <a href="{{ route('sales.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <h5 class="fw-bold mb-1">{{ $companySetting->company_name ?? 'PT Maju Sejahtera' }}</h5>
                @if(!empty($companySetting->address))
                    <div class="text-muted small">{{ $companySetting->address }}</div>
                @endif
            </div>
            <div class="text-end">
                <div class="text-uppercase fw-bold text-theme">Nota Penjualan</div>
                <div class="fw-semibold">{{ $sale->reference }}</div>
                <div class="text-muted small">{{ $sale->date->format('d/m/Y') }}</div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="text-muted small">Ditagihkan Kepada:</div>
                <div class="fw-bold fs-6">{{ $sale->customer_name }}</div>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <div class="text-muted small">Metode Pembayaran:</div>
                <span class="badge {{ $sale->payment_type === 'cash' ? 'bg-success' : 'bg-warning text-dark' }}">
                    {{ $sale->payment_type_label }}
                </span>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Keterangan</th>
                        <th class="text-end" style="width: 220px;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $sale->description ?: 'Penjualan kepada ' . $sale->customer_name }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($sale->amount, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td class="text-end">Total Penjualan</td>
                        <td class="text-end fs-6">Rp {{ number_format($sale->amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="row mt-5 pt-2 small text-center">
            <div class="col-6">
                <div class="text-muted mb-5">Penerima / Pelanggan</div>
                <div class="fw-semibold border-top d-inline-block px-4 pt-1">{{ $sale->customer_name }}</div>
            </div>
            <div class="col-6">
                <div class="text-muted mb-5">Hormat Kami</div>
                <div class="fw-semibold border-top d-inline-block px-4 pt-1">{{ $companySetting->company_name ?? 'Admin' }}</div>
            </div>
        </div>
    </div>
</div>

@if($sale->journalEntry)
<div class="card border-0 shadow-sm no-print">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="fas fa-book me-1"></i> Jurnal Otomatis Terkait ({{ $sale->journalEntry->reference }})</span>
        <a href="{{ route('journals.show', $sale->journalEntry) }}" class="btn btn-sm btn-outline-primary">
            Lihat di Jurnal Umum
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Akun</th>
                    <th class="text-end">Debit</th>
                    <th class="text-end">Kredit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->journalEntry->details as $detail)
                    <tr>
                        <td>{{ $detail->account->code }}</td>
                        <td>{{ $detail->account->name }}</td>
                        <td class="text-end">Rp {{ number_format($detail->debit, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($detail->credit, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
