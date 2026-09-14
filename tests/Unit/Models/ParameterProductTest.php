<?php

namespace Tests\Unit\Models;

use App\Enums\Parameter\ParameterFilterTypeEnum;
use App\Models\Category;
use App\Models\Parameter;
use App\Models\ParameterProduct;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParameterProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_parameter_product_is_model(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $parameter = Parameter::factory()->create();
        $product->parameters()->attach($parameter->id, [
            'value' => 'Test value',
        ]);
        $parameterProduct = ParameterProduct::query()->where('parameter_id', $parameter->id)->first();
        $this->assertInstanceOf(ParameterProduct::class, $parameterProduct);
    }

    public function test_a_parameter_product_has_parameter(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $createdParameter = Parameter::factory()->create();
        $parameter = Parameter::query()->find($createdParameter->id);
        $product->parameters()->attach($parameter->id, [
            'value' => 'Test value',
        ]);
        $parameterProduct = ParameterProduct::query()->where('parameter_id', $parameter->id)->first();
        $this->assertEquals($parameter, $parameterProduct->parameter);
        $this->assertInstanceOf(Parameter::class, $parameterProduct->parameter);
    }

    public function test_a_parameter_product_can_get_title_attribute(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $parameter = Parameter::factory()->create();
        $product->parameters()->attach($parameter->id, [
            'value' => 'Test value',
        ]);
        $parameterProduct = ParameterProduct::query()->where('parameter_id', $parameter->id)->first();
        $this->assertEquals($parameter->title, $parameterProduct->title);
    }

    public function test_a_parameter_product_can_scope_with_parameter(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $parentProduct = Product::factory()->create();
        $product = Product::factory()->create(['parent_id' => $parentProduct->id]);
        $parameter = Parameter::factory()->create(['is_show_card' => true]);
        $parameter2 = Parameter::factory()->create(['is_show_card' => true]);
        $product->parameters()->attach($parameter->id, [
            'value' => 'Test value 1',
        ]);
        $product->parameters()->attach($parameter2->id, [
            'value' => 'Test value 2',
        ]);
        $parameterProduct = ParameterProduct::query()->where('parameter_id', $parameter->id)->first();
        $parameterProduct2 = ParameterProduct::query()->where('parameter_id', $parameter2->id)->first();
        $parameterProducts = ParameterProduct::query()->withParameter($product)->get();
        $this->assertEquals(
            [$parameterProduct->value, $parameterProduct2->value],
            $parameterProducts->pluck('value')->toArray()
        );
        $this->assertInstanceOf(Collection::class, $parameterProducts);
    }
}
