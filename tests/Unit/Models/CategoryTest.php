<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Parameter;
use App\Models\ParameterProduct;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_category_is_model(): void
    {
        $category = Category::factory()->create();
        $this->assertInstanceOf(Category::class, $category);
    }

    public function test_a_category_has_products(): void
    {
        $category = Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(2)->create(['category_id' => $category->id]);
        $products = Product::query()->where('category_id', $category->id)->get();
        $this->assertEquals($products, $category->products);
        $this->assertInstanceOf(Collection::class, $category->products);
    }

    public function test_a_category_has_parameter_products(): void
    {
        $category = Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(2)->create(['category_id' => $category->id]);
        $products = Product::query()->where('category_id', $category->id)->get();
        $parameter = Parameter::factory()->create();
        foreach ($products as $product) {
            $product->parameters()->attach($parameter->id, [
                'value' => "Test value {$product->id}",
            ]);
        }
        foreach ($category->parameterProducts as $parameterProduct) {
            $product = $products->find($parameterProduct->product_id);
            $this->assertEquals($product->id, $parameterProduct->product_id);
            $this->assertInstanceOf(ParameterProduct::class, $parameterProduct);
        }
        $this->assertInstanceOf(Collection::class, $category->parameterProducts);
    }

    public function test_a_category_has_parent(): void
    {
        $createdParent = Category::factory()->create();
        $parent = Category::query()->find($createdParent->id);
        $category = Category::factory()->create(['parent_id' => $parent->id]);
        $this->assertEquals($parent->title, $category->parent->title);
        $this->assertInstanceOf(Category::class, $category->parent);
    }

    public function test_a_category_has_children(): void
    {
        $category = Category::factory()->create();
        Category::factory(2)->create(['parent_id' => $category->id]);
        $children = Category::query()->where('parent_id', $category->id)->get();
        $this->assertEquals(
            $children->pluck('title')->toArray(),
            $category->children->pluck('title')->toArray()
        );
        $this->assertInstanceOf(Collection::class, $category->children);
    }
}
