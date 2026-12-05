<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_order()
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('orders.store'), [
            'order_number' => 'ORD-100',
            'customer_name' => 'Rina Kartika',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 1',
            'order_date' => '2026-12-05',
            'item_name' => 'Tablet Kasir',
            'quantity' => 2,
            'unit_price' => 1500000,
            'status' => 'pending',
        ])->assertRedirect(route('orders.index'));

        $order = Order::where('order_number', 'ORD-100')->firstOrFail();
        $this->assertEquals(3000000.0, (float) $order->total_amount);

        $this->put(route('orders.update', $order), [
            'order_number' => 'ORD-100',
            'customer_name' => 'Rina Kartika Updated',
            'customer_phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka No. 1',
            'order_date' => '2026-12-05',
            'item_name' => 'Tablet Kasir',
            'quantity' => 3,
            'unit_price' => 1500000,
            'status' => 'paid',
        ])->assertRedirect(route('orders.index'));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'customer_name' => 'Rina Kartika Updated',
            'total_amount' => 4500000,
            'status' => 'paid',
        ]);

        $this->delete(route('orders.destroy', $order))->assertRedirect(route('orders.index'));
        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }
}
