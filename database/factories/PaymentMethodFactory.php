<?php

namespace Database\Factories;

use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentMethod>
 */
class PaymentMethodFactory extends Factory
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
