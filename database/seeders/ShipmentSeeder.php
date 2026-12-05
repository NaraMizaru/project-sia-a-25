<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
    public function run()
    {
        if (Shipment::count() > 0) {
            return;
        }

        $orders = Order::pluck('id', 'order_number');

        $shipments = [
            [
                'order_id' => $orders['ORD-001'],
                'tracking_number' => 'RESI-001',
                'courier' => 'JNE Express',
                'shipped_date' => '2026-12-01',
                'delivered_date' => '2026-12-03',
                'status' => 'delivered',
                'notes' => 'Diterima oleh Budi Santoso',
            ],
            [
                'order_id' => $orders['ORD-002'],
                'tracking_number' => 'RESI-002',
                'courier' => 'SiCepat',
                'shipped_date' => '2026-12-03',
                'delivered_date' => null,
                'status' => 'in_transit',
                'notes' => 'Sedang dalam perjalanan ke Bandung',
            ],
        ];

        foreach ($shipments as $shipment) {
            Shipment::create($shipment);
        }
    }
}
