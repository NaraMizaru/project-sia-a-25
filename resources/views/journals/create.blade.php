@extends('layouts.app')

@section('title', 'Tambah Jurnal')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Tambah Jurnal Umum</h4>
    <small class="text-muted">Pastikan total debit dan kredit seimbang sebelum menyimpan</small>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('journals.store') }}" method="POST">
            @csrf
            @include('journals._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan Jurnal
                </button>
                <a href="{{ route('journals.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
