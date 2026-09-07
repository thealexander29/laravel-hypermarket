<?php

namespace Database\Factories;

use App\Models\Image;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Image>
 */
class ImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::query()->get()->random()->id,
            'path'       => $this->faker->imageUrl(),
        ];
    }
}
