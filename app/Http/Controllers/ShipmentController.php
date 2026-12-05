<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with('order')
            ->orderByDesc('id')
            ->paginate(10);

        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        $orders = Order::whereDoesntHave('shipment')
            ->orderByDesc('order_date')
            ->get();

        $nextNumber = (Shipment::max('id') ?? 0) + 1;
        $defaultTrackingNumber = 'RESI-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('shipments.create', compact('orders', 'defaultTrackingNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id', 'unique:shipments,order_id'],
            'tracking_number' => ['required', 'string', 'max:50', 'unique:shipments,tracking_number'],
            'courier' => ['required', 'string', 'max:100'],
            'shipped_date' => ['nullable', 'date'],
            'delivered_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(array_keys(Shipment::STATUSES))],
            'notes' => ['nullable', 'string'],
        ]);

        $shipment = Shipment::create($validated);
        $this->syncOrderStatus($shipment);

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Data pengiriman berhasil ditambahkan.');
    }

    public function edit(Shipment $shipment)
    {
        $orders = Order::whereDoesntHave('shipment')
            ->orWhere('id', $shipment->order_id)
            ->orderByDesc('order_date')
            ->get();

        return view('shipments.edit', compact('shipment', 'orders'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id', Rule::unique('shipments', 'order_id')->ignore($shipment->id)],
            'tracking_number' => ['required', 'string', 'max:50', Rule::unique('shipments', 'tracking_number')->ignore($shipment->id)],
            'courier' => ['required', 'string', 'max:100'],
            'shipped_date' => ['nullable', 'date'],
            'delivered_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(array_keys(Shipment::STATUSES))],
            'notes' => ['nullable', 'string'],
        ]);

        $shipment->update($validated);
        $this->syncOrderStatus($shipment);

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Data pengiriman berhasil diperbarui.');
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Data pengiriman berhasil dihapus.');
    }

    private function syncOrderStatus(Shipment $shipment): void
    {
        if ($shipment->status === 'in_transit') {
            $shipment->order->update(['status' => 'shipped']);
        } elseif ($shipment->status === 'delivered') {
            $shipment->order->update(['status' => 'completed']);
        }
    }
}
