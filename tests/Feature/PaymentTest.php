<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_payment_updates_pending_order_to_paid()
    {
        $this->actingAs(User::factory()->create());

        $order = Order::create([
            'order_number' => 'ORD-200',
            'customer_name' => 'Andi',
            'shipping_address' => 'Jl. Mawar',
            'order_date' => '2026-12-05',
            'item_name' => 'Printer',
            'quantity' => 1,
            'unit_price' => 800000,
            'total_amount' => 800000,
            'status' => 'pending',
        ]);

        $this->post(route('payments.store'), [
            'order_id' => $order->id,
            'payment_number' => 'PAY-200',
            'payment_date' => '2026-12-05',
            'payment_method' => 'transfer',
            'amount' => 800000,
            'status' => 'verified',
        ])->assertRedirect(route('payments.index'));

        $this->assertDatabaseHas('payments', ['payment_number' => 'PAY-200']);
        $this->assertEquals('paid', $order->fresh()->status);
    }
}
