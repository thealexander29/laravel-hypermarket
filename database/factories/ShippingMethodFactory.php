<?php

namespace Database\Factories;

use App\Models\ShippingMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShippingMethod>
 */
class ShippingMethodFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'      => $this->faker->word,
            'code'       => $this->faker->unique()->word,
            'is_default' => $this->faker->boolean,
        ];
    }
}
