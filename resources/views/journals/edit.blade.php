@extends('layouts.app')

@section('title', 'Ubah Jurnal')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Ubah Jurnal Umum ({{ $journal->reference }})</h4>
    <small class="text-muted">Perubahan jurnal akan otomatis memperbarui seluruh laporan keuangan</small>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('journals.update', $journal) }}" method="POST">
            @csrf
            @method('PUT')
            @include('journals._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Perbarui Jurnal
                </button>
                <a href="{{ route('journals.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
