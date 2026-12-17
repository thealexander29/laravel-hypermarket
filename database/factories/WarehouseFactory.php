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
            'region'      => $this->faker->word,
            'city'        => $this->faker->word,
            'address'     => $this->faker->sentence(5),
            'latitude'    => $this->faker->numberBetween(-90, 90),
            'longitude'   => $this->faker->numberBetween(0, 180),
            'phone'       => $this->faker->phoneNumber,
            'comment'     => $this->faker->sentence(5),
            'parent_id'   => Warehouse::query()->count() > 0 ? Warehouse::query()->get()->random()->id : null,
            'parent_term' => $this->faker->numberBetween(0, 30),
        ];
    }
}
