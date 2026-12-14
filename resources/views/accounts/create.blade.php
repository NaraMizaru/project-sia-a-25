@extends('layouts.app')

@section('title', 'Tambah Akun')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Tambah Akun Baru</h4>
    <small class="text-muted">Tambahkan akun ke dalam Chart of Accounts</small>
</div>

<div class="card border-0 shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('accounts.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="code" class="form-label">Kode Akun</label>
                <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code') }}" placeholder="Contoh: 104" required>
                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Akun</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Sewa Dibayar Dimuka" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Kategori Akun</label>
                <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach(\App\Models\Account::TYPES as $key => $label)
                        <option value="{{ $key }}" {{ old('type') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="normal_balance" class="form-label">Saldo Normal</label>
                <select name="normal_balance" id="normal_balance" class="form-select @error('normal_balance') is-invalid @enderror" required>
                    <option value="">-- Pilih Saldo Normal --</option>
                    <option value="debit" {{ old('normal_balance') === 'debit' ? 'selected' : '' }}>Debit</option>
                    <option value="credit" {{ old('normal_balance') === 'credit' ? 'selected' : '' }}>Kredit</option>
                </select>
                @error('normal_balance') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="opening_balance" class="form-label">Saldo Awal (Rp)</label>
                <input type="number" name="opening_balance" id="opening_balance" class="form-control @error('opening_balance') is-invalid @enderror" value="{{ old('opening_balance', 0) }}" min="0" step="0.01" placeholder="0">
                <div class="form-text">Opsional. Isi 0 jika akun belum memiliki saldo awal.</div>
                @error('opening_balance') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
                <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
