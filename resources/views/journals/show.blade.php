@extends('layouts.app')

@section('title', 'Detail Jurnal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Detail Jurnal {{ $journal->reference }}</h4>
        <small class="text-muted">Tanggal: {{ $journal->date->format('d/m/Y') }}</small>
    </div>
    <div class="d-flex gap-2 no-print">
        <a href="{{ route('journals.edit', $journal) }}" class="btn btn-warning btn-sm">
            <i class="fas fa-edit me-1"></i> Ubah
        </a>
        <a href="{{ route('journals.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <p class="mb-4"><strong>Keterangan:</strong> {{ $journal->description }}</p>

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
                    @foreach($journal->details as $detail)
                        <tr>
                            <td>{{ $detail->account->code }}</td>
                            <td>{{ $detail->account->name }}</td>
                            <td class="text-end">Rp {{ number_format($detail->debit, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($detail->credit, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="2" class="text-end">Total</td>
                        <td class="text-end">Rp {{ number_format($journal->details->sum('debit'), 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($journal->details->sum('credit'), 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
