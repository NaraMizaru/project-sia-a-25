@extends('layouts.app')

@section('title', 'Jurnal Umum')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Jurnal Umum</h4>
        <small class="text-muted">Pencatatan transaksi keuangan perusahaan (Double-Entry)</small>
    </div>
    <a href="{{ route('journals.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Jurnal
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Referensi</th>
                    <th>Keterangan</th>
                    <th class="text-end">Total Debit</th>
                    <th class="text-end">Total Kredit</th>
                    <th class="text-end" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($journals as $journal)
                    <tr>
                        <td>{{ $journal->date->format('d/m/Y') }}</td>
                        <td class="fw-semibold">{{ $journal->reference }}</td>
                        <td>{{ $journal->description }}</td>
                        <td class="text-end">Rp {{ number_format($journal->details->sum('debit'), 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($journal->details->sum('credit'), 0, ',', '.') }}</td>
                        <td class="text-end">
                            <a href="{{ route('journals.show', $journal) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('journals.edit', $journal) }}" class="btn btn-sm btn-outline-warning" title="Ubah">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('journals.destroy', $journal) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jurnal ini?')">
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
                        <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi jurnal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($journals->hasPages())
        <div class="card-footer bg-white">
            {{ $journals->links() }}
        </div>
    @endif
</div>
@endsection
