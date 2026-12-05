<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order')
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $orders = Order::orderByDesc('order_date')->orderByDesc('id')->get();
        $nextNumber = (Payment::max('id') ?? 0) + 1;
        $defaultPaymentNumber = 'PAY-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('payments.create', compact('orders', 'defaultPaymentNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'payment_number' => ['required', 'string', 'max:50', 'unique:payments,payment_number'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'amount' => ['required', 'numeric', 'min:1'],
            'status' => ['required', Rule::in(array_keys(Payment::STATUSES))],
            'notes' => ['nullable', 'string'],
        ]);

        $payment = Payment::create($validated);

        if ($payment->status === 'verified' && $payment->order->status === 'pending') {
            $payment->order->update(['status' => 'paid']);
        }

        return redirect()
            ->route('payments.index')
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function edit(Payment $payment)
    {
        $orders = Order::orderByDesc('order_date')->orderByDesc('id')->get();

        return view('payments.edit', compact('payment', 'orders'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'payment_number' => ['required', 'string', 'max:50', Rule::unique('payments', 'payment_number')->ignore($payment->id)],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'amount' => ['required', 'numeric', 'min:1'],
            'status' => ['required', Rule::in(array_keys(Payment::STATUSES))],
            'notes' => ['nullable', 'string'],
        ]);

        $payment->update($validated);

        if ($payment->status === 'verified' && $payment->order->status === 'pending') {
            $payment->order->update(['status' => 'paid']);
        }

        return redirect()
            ->route('payments.index')
            ->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()
            ->route('payments.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
