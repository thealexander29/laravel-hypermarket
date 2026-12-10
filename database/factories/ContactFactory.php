<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id' => Order::query()->get()->random()->id,
            'name'     => $this->faker->word,
            'email'    => $this->faker->safeEmail(),
            'phone'    => "+{$this->faker->numberBetween(10_000_000_000, 99_999_999_999)}",
        ];
    }
}
