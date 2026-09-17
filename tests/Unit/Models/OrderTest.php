<?php

namespace Tests\Unit\Models;

use App\Enums\Order\OrderStatusEnum;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_is_model(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $this->assertInstanceOf(Order::class, $order);
    }

    public function test_an_order_has_carts(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $product2 = Product::factory()->create();
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
        ]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'order_id'   => $order->id,
        ]);
        $carts = Cart::query()->where('order_id', $order->id)->get();
        $this->assertEquals($carts, $order->carts);
    }

    public function test_an_order_can_get_date_added_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id'    => $user->id,
            'created_at' => '2026-01-01 12:00:00',
        ]);
        $this->assertEquals('01.01.2026 12:00', $order->date_added);
    }

    public function test_an_order_can_get_total_sum_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['price' => 100]);
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
            'quantity'   => 2,
        ]);
        $this->assertEquals(200, $order->total_sum);
    }

    public function test_an_order_has_transactions(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Transaction::factory(2)->create([
            'order_id'   => $order->id,
        ]);
        $transactions = Transaction::query()->where('order_id', $order->id)->get();
        $this->assertEquals($transactions, $order->transactions);
    }

    public function test_an_order_can_get_status_title_attribute(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'status'  => OrderStatusEnum::SUCCEEDED->value,
        ]);
        $this->assertEquals(OrderStatusEnum::titles()[OrderStatusEnum::SUCCEEDED->value], $order->status_title);
    }
}
