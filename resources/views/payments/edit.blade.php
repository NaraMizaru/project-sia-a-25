@extends('layouts.app')

@section('title', 'Ubah Pembayaran')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Ubah Pembayaran ({{ $payment->payment_number }})</h4>
    <small class="text-muted">Perbarui data pembayaran</small>
</div>

<div class="card border-0 shadow-sm" style="max-width: 700px;">
    <div class="card-body">
        <form action="{{ route('payments.update', $payment) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="order_id" class="form-label">Pilih Pesanan</label>
                <select name="order_id" id="order_id" class="form-select @error('order_id') is-invalid @enderror" required>
                    @foreach($orders as $order)
                        <option value="{{ $order->id }}" {{ old('order_id', $payment->order_id) == $order->id ? 'selected' : '' }}>
                            {{ $order->order_number }} - {{ $order->customer_name }} (Rp {{ number_format($order->total_amount, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
                @error('order_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="payment_number" class="form-label">No. Pembayaran</label>
                    <input type="text" name="payment_number" id="payment_number" class="form-control @error('payment_number') is-invalid @enderror" value="{{ old('payment_number', $payment->payment_number) }}" required>
                    @error('payment_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="payment_date" class="form-label">Tanggal Pembayaran</label>
                    <input type="date" name="payment_date" id="payment_date" class="form-control @error('payment_date') is-invalid @enderror" value="{{ old('payment_date', $payment->payment_date->format('Y-m-d')) }}" required>
                    @error('payment_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="payment_method" class="form-label">Metode</label>
                    <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                        @foreach(\App\Models\Payment::METHODS as $key => $label)
                            <option value="{{ $key }}" {{ old('payment_method', $payment->payment_method) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('payment_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="amount" class="form-label">Nominal (Rp)</label>
                    <input type="number" step="0.01" min="1" name="amount" id="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $payment->amount) }}" required>
                    @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach(\App\Models\Payment::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ old('status', $payment->status) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="notes" class="form-label">Catatan (Opsional)</label>
                <input type="text" name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" value="{{ old('notes', $payment->notes) }}">
                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Perbarui</button>
                <a href="{{ route('payments.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
