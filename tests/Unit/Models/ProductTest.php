<?php

namespace Tests\Unit\Models;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Image;
use App\Models\Parameter;
use App\Models\ParameterProduct;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\User;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_is_model(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $this->assertInstanceOf(Product::class, $product);
    }

    public function test_a_product_has_category(): void
    {
        $createdCategory = Category::factory()->create();
        $category = Category::query()->find($createdCategory->id);
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);
        $this->assertEquals($category, $product->category);
        $this->assertInstanceOf(Category::class, $product->category);
    }

    public function test_a_product_has_images(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Image::factory(2)->create([
            'product_id' => $product->id,
        ]);
        $images = Image::query()->where('product_id', $product->id)->get();
        $this->assertEquals($images, $product->images);
        $this->assertInstanceOf(Collection::class, $product->images);
    }

    public function test_a_product_has_parameters(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Parameter::factory(2)->create();
        $parameters = Parameter::all();
        $parameterIds = $parameters->pluck('id')->toArray();
        $product->parameters()->attach($parameterIds, [
            'value' => "Test value {$product->id}",
        ]);
        $this->assertEquals($parameterIds, $product->parameters->pluck('id')->toArray());
        $this->assertInstanceOf(Collection::class, $product->parameters);
    }

    public function test_a_product_has_parent(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $createdParent = Product::factory()->create();
        $parent = Product::query()->find($createdParent->id);
        $product = Product::factory()->create(['parent_id' => $parent->id]);
        $this->assertEquals($parent->title, $product->parent->title);
        $this->assertInstanceOf(Product::class, $product->parent);
    }

    public function test_a_product_has_sibling_products(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $createdParent = Product::factory()->create();
        $parent = Product::query()->find($createdParent->id);
        $products = Product::factory(3)->create(['parent_id' => $parent->id]);
        $product = $products->first();
        $siblingProducts = Product::query()->where('parent_id', $parent->id)->get();
        $this->assertEquals(
            $siblingProducts->pluck('title')->toArray(),
            $product->siblingProducts->pluck('title')->toArray()
        );
        $this->assertInstanceOf(Collection::class, $product->siblingProducts);
        $this->assertEmpty($parent->siblingProducts);
        $this->assertInstanceOf(Collection::class, $parent->siblingProducts);
    }

    public function test_a_product_has_children(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Product::factory(2)->create(['parent_id' => $product->id]);
        $children = Product::query()->where('parent_id', $product->id)->get();
        $this->assertEquals(
            $children->pluck('title')->toArray(),
            $product->children->pluck('title')->toArray()
        );
        $this->assertInstanceOf(Collection::class, $product->children);
    }

    public function test_a_product_get_has_children_attribute(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Product::factory(2)->create(['parent_id' => $product->id]);
        $children = Product::query()->where('parent_id', $product->id)->get();
        $this->assertTrue($product->has_children);
        foreach ($children as $child) {
            $this->assertFalse($child->has_children);
        }
    }

    public function test_a_product_can_get_preview_image_url_attribute(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $product2 = Product::factory()->create();
        $images = Image::factory(2)->create([
            'product_id' => $product->id,
        ]);
        $image = $images->first();
        $this->assertEquals($image->url, $product->preview_image_url);
        $this->assertEquals('/storage/no_image.jpg', $product2->preview_image_url);
    }

    public function test_a_product_can_scope_by_categories(): void
    {
        $parentCategory = Category::factory()->create();
        $category = Category::factory()->create();
        $category2 = Category::factory()->create();
        ProductGroup::factory()->create();
        $parentProduct = Product::factory()->create(['category_id' => $parentCategory->id]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'parent_id'   => $parentProduct->id,
        ]);
        $product2 = Product::factory()->create([
            'category_id' => $category2->id,
            'parent_id'   => $parentProduct->id,
        ]);
        $categories = Category::query()->whereIn('id', [
            $category->id,
            $category2->id,
        ])->get();
        $products = Product::query()->byCategories($categories)->get();
        $this->assertEquals(
            [$product->title, $product2->title],
            $products->pluck('title')->toArray()
        );
        $this->assertInstanceOf(Collection::class, $products);
    }

    public function test_a_product_has_parameter_products(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $parameter = Parameter::factory()->create();
        $product->parameters()->attach($parameter->id, [
            'value' => "Test value {$product->id}",
        ]);
        $parameterProducts = ParameterProduct::query()->where('product_id', $product->id)->get();
        $this->assertEquals($parameterProducts, $product->parameterProducts);
        $this->assertInstanceOf(Collection::class, $product->parameterProducts);
    }

    public function test_a_product_can_get_grouped_parameters_attribute(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $parameter = Parameter::factory()->create();
        $parameter2 = Parameter::factory()->create();
        $product->parameters()->attach($parameter->id, [
            'value' => "Test value {$product->id} {$parameter->id}",
        ]);
        $product->parameters()->attach($parameter2->id, [
            'value' => "Test value {$product->id} {$parameter2->id}",
        ]);
        $this->assertIsArray($product->groupedParameters);
        $result = [
            [
                'title'  => $parameter->title,
                'label'  => $parameter->label,
                'values' => ["Test value {$product->id} {$parameter->id}"],
            ], [
                'title'  => $parameter2->title,
                'label'  => $parameter2->label,
                'values' => ["Test value {$product->id} {$parameter2->id}"],
            ]
        ];
        $this->assertEquals($result, $product->groupedParameters);
    }

    public function test_a_product_has_product_group(): void
    {
        $createdProductGroup = ProductGroup::factory()->create();
        $productGroup = ProductGroup::query()->find($createdProductGroup->id);
        Category::factory()->create();
        $product = Product::factory()->create(['product_group_id' => $productGroup->id]);
        $this->assertEquals($productGroup, $product->productGroup);
        $this->assertInstanceOf(ProductGroup::class, $product->productGroup);
    }

    public function test_a_product_can_get_group_products_attribute(): void
    {
        $parentProductGroup = ProductGroup::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        Category::factory()->create();
        $parentProduct = Product::factory()->create(['product_group_id' => $parentProductGroup->id]);
        $parentProduct2 = Product::factory()->create(['product_group_id' => $parentProductGroup->id]);
        $product = Product::factory()->create([
            'product_group_id' => $productGroup->id,
            'parent_id'        => $parentProduct->id,
        ]);
        $product2 = Product::factory()->create([
            'product_group_id' => $productGroup->id,
            'parent_id'        => $parentProduct2->id,
        ]);
        $this->assertInstanceOf(SupportCollection::class, $product->group_products);
        foreach ($product->group_products as $groupProduct) {
            $this->assertEquals($product2->title, $groupProduct->title);
        }
    }

    public function test_a_product_can_get_cart_attribute(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $product2 = Product::factory()->create();
        $user = User::factory()->create();
        $createdCart = Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);
        $cart = Cart::query()->find($createdCart->id);
        $this->actingAs($user)->assertEquals($cart, $product->cart);
        $this->actingAs($user)->assertInstanceOf(Cart::class, $product->cart);
        $this->actingAs($user)->assertEmpty($product2->cart);
    }
}
