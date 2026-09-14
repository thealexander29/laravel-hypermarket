<?php

namespace Tests\Unit\Models;

use App\Models\Order;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_transaction_is_model(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $transaction = Transaction::factory()->create([
            'order_id'   => $order->id,
        ]);
        $this->assertInstanceOf(Transaction::class, $transaction);
    }

    public function test_a_transaction_has_order(): void
    {
        $user = User::factory()->create();
        $createdOrder = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $order = Order::query()->find($createdOrder->id);
        $transaction = Transaction::factory()->create([
            'order_id'   => $order->id,
        ]);
        $this->assertEquals($order, $transaction->order);
        $this->assertInstanceOf(Order::class, $transaction->order);
    }
}
