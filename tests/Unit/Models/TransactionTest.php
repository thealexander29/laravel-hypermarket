<?php

namespace Tests\Unit\Models;

use App\Enums\Transaction\PaymentStatusEnum;
use App\Models\Order;
use App\Models\PaymentMethod;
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
        $paymentMethod = PaymentMethod::factory()->create();
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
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
        $paymentMethod = PaymentMethod::factory()->create();
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
        ]);
        $this->assertEquals($order, $transaction->order);
        $this->assertInstanceOf(Order::class, $transaction->order);
    }

    public function test_a_transaction_can_get_date_added_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'created_at'        => '2026-01-01 12:00:00',
        ]);
        $this->assertEquals('01.01.2026 12:00', $transaction->date_added);
    }

    public function test_a_transaction_can_get_status_title_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'status'            => PaymentStatusEnum::SUCCEEDED->value,
        ]);
        $this->assertEquals(
            PaymentStatusEnum::titles()[PaymentStatusEnum::SUCCEEDED->value],
            $transaction->status_title
        );
    }

    public function test_a_transaction_can_get_is_paid_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'status'            => PaymentStatusEnum::SUCCEEDED->value,
        ]);
        $transaction2 = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $this->assertTrue($transaction->is_paid);
        $this->assertFalse($transaction2->is_paid);
    }

    public function test_a_transaction_can_get_is_canceled_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $paymentMethod = PaymentMethod::factory()->create();
        $transaction = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'status'            => PaymentStatusEnum::CANCELED->value,
        ]);
        $transaction2 = Transaction::factory()->create([
            'order_id'          => $order->id,
            'payment_method_id' => $paymentMethod->id,
            'status'            => PaymentStatusEnum::PENDING->value,
        ]);
        $this->assertTrue($transaction->is_canceled);
        $this->assertFalse($transaction2->is_canceled);
    }
}
