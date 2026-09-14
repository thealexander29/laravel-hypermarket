<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductGroupTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_group_is_model(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $this->assertInstanceOf(ProductGroup::class, $productGroup);
    }

    public function test_a_product_group_has_products(): void
    {
        $productGroup = ProductGroup::factory()->create();
        Category::factory()->create();
        $parentProduct = Product::factory()->create(['product_group_id' => $productGroup->id]);
        Product::factory(2)->create([
            'product_group_id' => $productGroup->id,
            'parent_id'        => $parentProduct->id,
        ]);
        $products = Product::query()
            ->where('product_group_id', $productGroup->id)
            ->whereNotNull('parent_id')
            ->get();
        $this->assertEquals($products, $productGroup->products);
        $this->assertInstanceOf(Collection::class, $productGroup->products);
    }
}
