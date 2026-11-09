<?php

namespace Database\Factories;

use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Warehouse>
 */
class WarehouseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'       => $this->faker->word,
            'uuid'        => $this->faker->unique()->word,
            'region'      => $this->faker->city,
            'city'        => $this->faker->city,
            'address'     => $this->faker->streetAddress,
            'latitude'    => $this->faker->latitude,
            'longitude'   => $this->faker->longitude,
            'phone'       => $this->faker->phoneNumber,
            'comment'     => $this->faker->sentence,
            'parent_id'   => Warehouse::query()->count() > 0 ? Warehouse::query()->get()->random()->id : null,
            'parent_term' => $this->faker->numberBetween(0, 30),
        ];
    }
}
