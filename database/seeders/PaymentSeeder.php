<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run()
    {
        if (Payment::count() > 0) {
            return;
        }

        $orders = Order::pluck('id', 'order_number');

        $payments = [
            [
                'order_id' => $orders['ORD-001'],
                'payment_number' => 'PAY-001',
                'payment_date' => '2026-12-01',
                'payment_method' => 'transfer',
                'amount' => 5000000,
                'status' => 'verified',
                'notes' => 'Lunas via BCA',
            ],
            [
                'order_id' => $orders['ORD-002'],
                'payment_number' => 'PAY-002',
                'payment_date' => '2026-12-02',
                'payment_method' => 'qris',
                'amount' => 1950000,
                'status' => 'verified',
                'notes' => 'Lunas via QRIS',
            ],
            [
                'order_id' => $orders['ORD-003'],
                'payment_number' => 'PAY-003',
                'payment_date' => '2026-12-03',
                'payment_method' => 'ewallet',
                'amount' => 1800000,
                'status' => 'verified',
                'notes' => 'Lunas via GoPay',
            ],
        ];

        foreach ($payments as $payment) {
            Payment::create($payment);
        }
    }
}
