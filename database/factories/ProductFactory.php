<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $price = $this->faker->numberBetween(1, 5000);
        return [
            'title'            => $this->faker->word,
            'description'      => $this->faker->sentence(5),
            'content'          => $this->faker->text,
            'article'          => $this->faker->unique()->numberBetween(1, 1_000_000_000),
            'price'            => $price,
            'old_price'        => $this->faker->numberBetween($price, 6000),
            'weight'           => $this->faker->numberBetween(100, 3000),
            'quantity'         => $this->faker->numberBetween(0, 100),
            'category_id'      => Category::query()->get()->random()->id,
            'product_group_id' => ProductGroup::query()->get()->random()->id,
            'parent_id'        => Product::query()->count() > 0 ? Product::query()->get()->random()->id : null,
        ];
    }
}
