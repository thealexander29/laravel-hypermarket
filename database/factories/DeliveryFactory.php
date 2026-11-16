<?php

namespace Database\Factories;

use App\Enums\Delivery\ShippingStatusEnum;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\ShippingMethod;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Delivery>
 */
class DeliveryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id'           => Order::query()->get()->random()->id,
            'shipping_method_id' => ShippingMethod::query()->get()->random()->id,
            'shipping_uuid'      => $this->faker->word(),
            'warehouse_id'       => Warehouse::query()->get()->random()->id,
            'status'             => ShippingStatusEnum::random()->value,
            'term'               => $this->faker->numberBetween(0, 50),
            'cost'               => $this->faker->numberBetween(0, 500),
        ];
    }
}
