<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_shipment_status_syncs_order_status()
    {
        $this->actingAs(User::factory()->create());

        $order = Order::create([
            'order_number' => 'ORD-300',
            'customer_name' => 'Dewi',
            'shipping_address' => 'Jl. Melati',
            'order_date' => '2026-12-05',
            'item_name' => 'Scanner',
            'quantity' => 1,
            'unit_price' => 500000,
            'total_amount' => 500000,
            'status' => 'paid',
        ]);

        $this->post(route('shipments.store'), [
            'order_id' => $order->id,
            'tracking_number' => 'RESI-300',
            'courier' => 'JNE',
            'shipped_date' => '2026-12-05',
            'status' => 'in_transit',
        ])->assertRedirect(route('shipments.index'));

        $this->assertEquals('shipped', $order->fresh()->status);

        $shipment = Shipment::where('tracking_number', 'RESI-300')->firstOrFail();

        $this->put(route('shipments.update', $shipment), [
            'order_id' => $order->id,
            'tracking_number' => 'RESI-300',
            'courier' => 'JNE',
            'shipped_date' => '2026-12-05',
            'delivered_date' => '2026-12-06',
            'status' => 'delivered',
        ])->assertRedirect(route('shipments.index'));

        $this->assertEquals('completed', $order->fresh()->status);
    }
}
