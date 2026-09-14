<?php

namespace Tests\Unit\Models\Traits;

use App\Enums\Parameter\ParameterFilterTypeEnum;
use App\Http\Filters\ProductFilter;
use App\Models\Category;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HasFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_model_can_scope_filter(): void
    {
        Category::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create(['title' => 'Test product 1']);
        $product2 = Product::factory()->create(['title' => 'Test product 2']);
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::SELECT->value]);
        $product->parameters()->attach($parameter->id, [
            'value' => 'Test value 1',
        ]);
        $product2->parameters()->attach($parameter->id, [
            'value' => 'Test value 2',
        ]);
        $data = [
            'select' => [
                $parameter->id => 'Test value 1',
            ],
        ];
        $builder = Product::query();
        $builderWithFilter = $product->scopeFilter($builder, $data);
        $this->assertInstanceOf(Builder::class, $builderWithFilter);
        $products = $builderWithFilter->get();
        $this->assertEquals([$product->title], $products->pluck('title')->toArray());
    }
}
