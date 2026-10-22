<?php

namespace Database\Factories;

use App\Enums\PaymentMethod\PaymentMethodEnum;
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
            'code'       => PaymentMethodEnum::random()->value,
            'is_default' => $this->faker->boolean,
        ];
    }
}
