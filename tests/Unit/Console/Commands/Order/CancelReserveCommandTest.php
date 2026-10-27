<?php

namespace Tests\Unit\Console\Commands\Order;

use App\Enums\Cart\CartStatusEnum;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CancelReserveCommandTest extends TestCase
{
    use RefreshDatabase;
    protected const string COMMAND_NAME = 'order:cancel-reserve';

    public function test_an_order_cancel_reserve_command_can_be_ran(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $order2 = Order::factory()->create([
            'user_id' => $user->id,
        ]);
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['quantity' => 5]);
        $product2 = Product::factory()->create(['quantity' => 1]);
        $cart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
            'order_id'   => $order->id,
            'article'    => $product->article,
            'title'      => $product->title,
            'price'      => $product->price,
            'old_price'  => $product->old_price,
            'quantity'   => 1,
            'status'     => CartStatusEnum::RESERVED->value,
        ]);
        $cart2 = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product2->id,
            'order_id'   => $order2->id,
            'article'    => $product2->article,
            'title'      => $product2->title,
            'price'      => $product2->price,
            'old_price'  => $product2->old_price,
            'quantity'   => 2,
            'status'     => CartStatusEnum::RESERVED->value,
        ]);
        $this->artisan(self::COMMAND_NAME)
            ->expectsOutput("Заказ #{$order->id} не зарезервирован.")
            ->expectsOutput("Заказ #{$order2->id} не зарезервирован.")
            ->assertExitCode(0);
        $updatedCart = Cart::query()->find($cart->id);
        $updatedCart2 = Cart::query()->find($cart2->id);
        $updatedProduct = Product::query()->find($product->id);
        $updatedProduct2 = Product::query()->find($product2->id);
        $this->assertEquals(CartStatusEnum::NOT_RESERVED->value, $updatedCart->status);
        $this->assertEquals(CartStatusEnum::NOT_RESERVED->value, $updatedCart2->status);
        $this->assertEquals(6, $updatedProduct->quantity);
        $this->assertEquals(3, $updatedProduct2->quantity);
    }
}
