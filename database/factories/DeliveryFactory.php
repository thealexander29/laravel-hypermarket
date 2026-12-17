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
        $minTerm = $this->faker->numberBetween(0, 50);
        return [
            'order_id'            => Order::query()->get()->random()->id,
            'shipping_method_id'  => ShippingMethod::query()->get()->random()->id,
            'shipping_uuid'       => $this->faker->word,
            'shipping_name'       => $this->faker->word,
            'region'              => $this->faker->city,
            'city'                => $this->faker->city,
            'address'             => $this->faker->streetAddress,
            'latitude'            => $this->faker->latitude,
            'longitude'           => $this->faker->longitude,
            'phone'               => $this->faker->phoneNumber,
            'comment'             => $this->faker->sentence,
            'warehouse_id'        => Warehouse::query()->get()->random()->id,
            'status'              => ShippingStatusEnum::random()->value,
            'min_term'            => $minTerm,
            'max_term'            => $this->faker->numberBetween($minTerm, 60),
            'cost'                => $this->faker->numberBetween(0, 500),
            'shipping_order_uuid' => $this->faker->word,
            'track_code'          => $this->faker->word,
        ];
    }
}
