<?php

namespace Database\Factories;

use App\Enums\Order\OrderStatusEnum;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::query()->get()->random()->id,
            'status'  => OrderStatusEnum::class::random()->value,
        ];
    }
}
