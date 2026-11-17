<?php

namespace Database\Factories;

use App\Enums\Cart\CartStatusEnum;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cart>
 */
class CartFactory extends Factory
{
    public function definition(): array
    {
        $product = Product::query()->get()->random();
        $orderId = Order::query()->count() > 0 ? Order::query()->get()->random()->id : null;
        return [
            'product_id' => $product->id,
            'user_id'    => User::query()->get()->random()->id,
            'order_id'   => $orderId,
            'article'    => $orderId ? $product->article : null,
            'title'      => $orderId ? $product->title : null,
            'price'      => $orderId ? $product->price : null,
            'old_price'  => $orderId ? $product->old_price : null,
            'weight'     => $this->faker->numberBetween(100, 3000),
            'quantity'   => $this->faker->numberBetween(1, 10),
            'status'     => CartStatusEnum::random()->value,
        ];
    }
}
