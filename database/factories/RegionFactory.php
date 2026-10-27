<?php

namespace Database\Factories;

use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Region>
 */
class RegionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'region' => $this->faker->city,
            'city'   => $this->faker->city,
            'sort'   => $this->faker->numberBetween(-1000, 1000),
        ];
    }
}
