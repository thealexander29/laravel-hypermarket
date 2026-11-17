<?php

namespace Tests\Feature\Client;

use App\Models\Category;
use App\Models\Image;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class ProductTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    protected const string SHOW_URI_TEMPLATE = '/products/{id}';

    public function test_a_product_show_can_be_viewed_by_user(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($product->id));
        $response->assertOk();
        $response->assertSeeHtml($product->id);
        $response->assertSeeHtml($product->title);
        $response->assertSeeHtml($product->article);
        $response->assertSeeHtml($product->description);
        $response->assertSeeHtml($product->content);
        $response->assertSeeHtml($product->price);
        $response->assertSeeHtml($product->old_price);
        $response->assertSeeHtml($product->weight);
        $response->assertSeeHtml($product->quantity);
        $response->assertSeeHtml($product->category_id);
        $response->assertSeeHtml($product->product_group_id);
        $response->assertSeeHtml($product->parent_id);
        $response->assertSeeHtml(str_replace('/', '\/', $product->preview_image_url));
    }

    public function test_a_product_show_cannot_be_viewed_by_guest(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $response = $this->get($this->getShowUri($product->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_show_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $parentCategory = Category::factory()->create([
            'title' => 'Test parent category',
        ]);
        $category = Category::factory()->create([
            'title'     => 'Test category',
            'parent_id' => $parentCategory->id,
        ]);
        $anotherCategory = Category::factory()->create([
            'title'     => 'Test another category',
            'parent_id' => $parentCategory->id,
        ]);
        $childCategory = Category::factory()->create([
            'title'     => 'Test child category',
            'parent_id' => $category->id,
        ]);
        $productGroup = ProductGroup::factory()->create([
            'title' => 'Test product group',
        ]);
        $anotherProductGroup = ProductGroup::factory()->create([
            'title' => 'Test another product group',
        ]);
        $parentProduct = Product::factory()->create([
            'title'            => 'Test parent product',
            'category_id'      => $category->id,
            'product_group_id' => $productGroup->id,
            'parent_id'        => null,
        ]);
        $anotherParentProduct = Product::factory()->create([
            'title'            => 'Test another parent product',
            'category_id'      => $anotherCategory->id,
            'product_group_id' => $anotherProductGroup->id,
            'parent_id'        => null,
        ]);
        $createdGroupProducts = Product::factory(5)->create([
            'category_id'      => $category->id,
            'product_group_id' => $productGroup->id,
            'parent_id'        => $parentProduct->id,
        ]);
        $groupProducts = Product::query()->whereIn(
            'id',
            $createdGroupProducts->pluck('id')->toArray()
        )->get();
        $createdAnotherProducts = Product::factory(5)->create([
            'category_id'      => $anotherCategory->id,
            'product_group_id' => $anotherProductGroup->id,
            'parent_id'        => $anotherParentProduct->id,
        ]);
        $anotherProducts = Product::query()->whereIn(
            'id',
            $createdAnotherProducts->pluck('id')->toArray()
        )->get();
        $parameter = Parameter::factory()->create([
            'title'        => 'Test parameter',
            'is_show_card' => true,
        ]);
        $anotherParameter = Parameter::factory()->create([
            'title'        => 'Test another parameter',
            'is_show_card' => true,
        ]);
        foreach ($groupProducts as $groupProduct) {
            $groupProduct->update(['title' => "Test group product {$groupProduct->id}"]);
            $groupProduct->parameters()->attach($parameter->id, [
                'value' => "test_parameter_value_{$groupProduct->id}",
            ]);
            $groupProduct->fresh();
        }
        foreach ($anotherProducts as $anotherProduct) {
            $anotherProduct->update(['title' => "Test another product {$anotherProduct->id}"]);
            $anotherProduct->parameters()->attach($anotherParameter->id, [
                'value' => "test_another_parameter_value_{$anotherProduct->id}",
            ]);
            $anotherProduct->fresh();
        }
        $product = $groupProducts->first();
        Image::factory(2)->create([
            'product_id' => $product->id,
            'path'       => 'images/test_image.jpg',
        ]);
        $response = $this->actingAsUser()->get($this->getShowUri($product->id));
        $response->assertOk();
        $response->assertSeeHtml($product->title);
        foreach ($product->images->pluck('path')->toArray() as $imagePath) {
            $response->assertSeeHtml(str_replace('/', '\/', $imagePath));
        }
        $response->assertSeeHtml($parentCategory->title);
        $response->assertSeeHtml($category->title);
        $response->assertDontSeeHtml($childCategory->title);
        $response->assertSeeHtml($parameter->title);
        $response->assertDontSeeHtml($anotherParameter->title);
        foreach ($groupProducts as $groupProduct) {
            foreach ($groupProduct->parameters as $productParameter) {
                $response->assertSeeHtml($productParameter->getOriginal('pivot_value'));
            }
        }
        foreach ($anotherProducts as $anotherProduct) {
            $response->assertDontSeeHtml($anotherProduct->title);
            foreach ($anotherProduct->parameters as $anotherProductParameter) {
                $response->assertDontSeeHtml($anotherProductParameter->getOriginal('pivot_value'));
            }
        }
    }

    public function test_a_product_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsUser()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsUser()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
