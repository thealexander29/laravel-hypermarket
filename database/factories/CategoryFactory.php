<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'     => $this->faker->word,
            'parent_id' => Category::query()->count() > 0 ? Category::query()->get()->random()->id : null,
        ];
    }
}
