<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run()
    {
        if (Order::count() > 0) {
            return;
        }

        $orders = [
            [
                'order_number' => 'ORD-001',
                'customer_name' => 'Budi Santoso',
                'customer_phone' => '081234567890',
                'shipping_address' => 'Jl. Sudirman No. 10, Jakarta',
                'order_date' => '2026-12-01',
                'item_name' => 'Paket Mesin Kasir POS',
                'quantity' => 2,
                'unit_price' => 2500000,
                'total_amount' => 5000000,
                'status' => 'completed',
                'notes' => 'Pesanan prioritas',
            ],
            [
                'order_number' => 'ORD-002',
                'customer_name' => 'Siti Aminah',
                'customer_phone' => '081298765432',
                'shipping_address' => 'Jl. Asia Afrika No. 25, Bandung',
                'order_date' => '2026-12-02',
                'item_name' => 'Printer Thermal Bluetooth',
                'quantity' => 3,
                'unit_price' => 650000,
                'total_amount' => 1950000,
                'status' => 'shipped',
                'notes' => null,
            ],
            [
                'order_number' => 'ORD-003',
                'customer_name' => 'Andi Wijaya',
                'customer_phone' => '081345678901',
                'shipping_address' => 'Jl. Pemuda No. 88, Surabaya',
                'order_date' => '2026-12-03',
                'item_name' => 'Barcode Scanner Wireless',
                'quantity' => 4,
                'unit_price' => 450000,
                'total_amount' => 1800000,
                'status' => 'paid',
                'notes' => 'Siap dikemas',
            ],
            [
                'order_number' => 'ORD-004',
                'customer_name' => 'Dewi Lestari',
                'customer_phone' => '085612345678',
                'shipping_address' => 'Jl. Malioboro No. 5, Yogyakarta',
                'order_date' => '2026-12-04',
                'item_name' => 'Laci Uang (Cash Drawer)',
                'quantity' => 2,
                'unit_price' => 550000,
                'total_amount' => 1100000,
                'status' => 'pending',
                'notes' => 'Menunggu konfirmasi transfer',
            ],
        ];

        foreach ($orders as $order) {
            Order::create($order);
        }
    }
}
