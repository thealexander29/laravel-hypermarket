<?php

namespace Database\Factories;

use App\Models\ProductGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductGroup>
 */
class ProductGroupFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->word,
        ];
    }
}
