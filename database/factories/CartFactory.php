<?php

namespace Database\Factories;

use App\Enums\Order\OrderStatusEnum;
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
        return [
            'product_id' => Product::query()->get()->random()->id,
            'user_id'    => User::query()->get()->random()->id,
            'order_id'   => Order::query()->count() > 0 ? Order::query()->get()->random()->id : null,
            'quantity'   => $this->faker->numberBetween(1, 10),
            'status'     => OrderStatusEnum::class::random()->value,
        ];
    }
}
