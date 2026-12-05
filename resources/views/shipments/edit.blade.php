@extends('layouts.app')

@section('title', 'Ubah Pengiriman')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Ubah Pengiriman ({{ $shipment->tracking_number }})</h4>
    <small class="text-muted">Perbarui status dan informasi pengiriman</small>
</div>

<div class="card border-0 shadow-sm" style="max-width: 700px;">
    <div class="card-body">
        <form action="{{ route('shipments.update', $shipment) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="order_id" class="form-label">Pilih Pesanan</label>
                <select name="order_id" id="order_id" class="form-select @error('order_id') is-invalid @enderror" required>
                    @foreach($orders as $order)
                        <option value="{{ $order->id }}" {{ old('order_id', $shipment->order_id) == $order->id ? 'selected' : '' }}>
                            {{ $order->order_number }} - {{ $order->customer_name }} ({{ $order->item_name }})
                        </option>
                    @endforeach
                </select>
                @error('order_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="tracking_number" class="form-label">No. Resi</label>
                    <input type="text" name="tracking_number" id="tracking_number" class="form-control @error('tracking_number') is-invalid @enderror" value="{{ old('tracking_number', $shipment->tracking_number) }}" required>
                    @error('tracking_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="courier" class="form-label">Kurir / Ekspedisi</label>
                    <input type="text" name="courier" id="courier" class="form-control @error('courier') is-invalid @enderror" value="{{ old('courier', $shipment->courier) }}" required>
                    @error('courier') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="shipped_date" class="form-label">Tanggal Kirim</label>
                    <input type="date" name="shipped_date" id="shipped_date" class="form-control @error('shipped_date') is-invalid @enderror" value="{{ old('shipped_date', optional($shipment->shipped_date)->format('Y-m-d')) }}">
                    @error('shipped_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="delivered_date" class="form-label">Tanggal Diterima</label>
                    <input type="date" name="delivered_date" id="delivered_date" class="form-control @error('delivered_date') is-invalid @enderror" value="{{ old('delivered_date', optional($shipment->delivered_date)->format('Y-m-d')) }}">
                    @error('delivered_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach(\App\Models\Shipment::STATUSES as $key => $label)
                            <option value="{{ $key }}" {{ old('status', $shipment->status) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="notes" class="form-label">Catatan (Opsional)</label>
                <input type="text" name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" value="{{ old('notes', $shipment->notes) }}">
                @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Perbarui</button>
                <a href="{{ route('shipments.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
