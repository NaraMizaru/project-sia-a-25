@extends('layouts.app')

@section('title', 'Pengaturan Perusahaan')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Pengaturan Perusahaan & Aplikasi</h4>
    <small class="text-muted">Kustomisasi identitas perusahaan, nama aplikasi, logo, warna tema, dan footer</small>
</div>

<div class="card border-0 shadow-sm" style="max-width: 700px;">
    <div class="card-body">
        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="app_name" class="form-label">Nama Aplikasi</label>
                <input type="text" name="app_name" id="app_name" class="form-control @error('app_name') is-invalid @enderror" value="{{ old('app_name', $setting->app_name) }}" required>
                @error('app_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="company_name" class="form-label">Nama Perusahaan</label>
                <input type="text" name="company_name" id="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $setting->company_name) }}" required>
                @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Alamat Perusahaan</label>
                <textarea name="address" id="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $setting->address) }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="primary_color" class="form-label">Warna Utama Aplikasi</label>
                    <input type="color" name="primary_color" id="primary_color" class="form-control form-control-color w-100 @error('primary_color') is-invalid @enderror" value="{{ old('primary_color', $setting->primary_color) }}">
                    @error('primary_color') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="logo" class="form-label">Logo Perusahaan (Opsional)</label>
                    <input type="file" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                    @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if($setting->logo)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo saat ini" style="height: 45px;" class="border rounded p-1">
                        </div>
                    @endif
                </div>
            </div>

            <div class="mb-4">
                <label for="footer_text" class="form-label">Informasi Footer</label>
                <input type="text" name="footer_text" id="footer_text" class="form-control @error('footer_text') is-invalid @enderror" value="{{ old('footer_text', $setting->footer_text) }}">
                @error('footer_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Simpan Pengaturan
            </button>
        </form>
    </div>
</div>
@endsection
