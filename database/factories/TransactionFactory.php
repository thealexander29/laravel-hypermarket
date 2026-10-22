<?php

namespace Database\Factories;

use App\Enums\Transaction\PaymentStatusEnum;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id'          => Order::query()->get()->random()->id,
            'payment_method_id' => PaymentMethod::query()->get()->random()->id,
            'amount'            => $this->faker->numberBetween(500, 5000),
            'external_amount'   => $this->faker->numberBetween(500, 5000),
            'payment_uuid'      => $this->faker->word(),
            'status'            => PaymentStatusEnum::random()->value,
        ];
    }
}
