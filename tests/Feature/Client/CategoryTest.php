<?php

namespace Tests\Feature\Client;

use App\Enums\Parameter\ParameterFilterTypeEnum;
use App\Models\Category;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class CategoryTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    protected const string INDEX_URI = '/categories';
    protected const string SHOW_URI_TEMPLATE = '/categories/{id}';

    protected function getShowUriWithParameters(int|string $id, array $parameters): string
    {
        return $this->getShowUri($id) . '?' . http_build_query($parameters);
    }

    public function test_a_category_index_can_be_viewed_by_user(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(10)->create();
        $categories = Category::all();
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertSeeHtml($categories->pluck('id')->toArray());
        $response->assertSeeHtml($categories->pluck('title')->toArray());
    }

    public function test_a_category_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_category_index_with_empty_categories_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertOk();
    }

    public function test_a_category_index_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(3)->create();
        Category::factory(3)->create(['parent_id' => 1]);
        Category::factory(3)->create(['parent_id' => 2]);
        Category::factory(3)->create(['parent_id' => 4]);
        $mainCategories = Category::query()
            ->whereNull('parent_id')
            ->get();
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertSeeHtml($mainCategories->pluck('id')->toArray());
        $response->assertSeeHtml($mainCategories->pluck('title')->toArray());
    }

    public function test_a_category_show_can_be_viewed_by_user(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($category->id));
        $response->assertOk();
        $response->assertSeeHtml($category->id);
        $response->assertSeeHtml($category->title);
    }

    public function test_a_category_show_cannot_be_viewed_by_guest(): void
    {
        $category = Category::factory()->create();
        $response = $this->get($this->getShowUri($category->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_category_show_with_relations_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $parentCategory = Category::factory()->create([
            'title' => 'Test parent category',
        ]);
        $category = Category::factory()->create([
            'title'     => 'Test category',
            'parent_id' => $parentCategory->id,
        ]);
        $childCategory = Category::factory()->create([
            'title'     => 'Test child category',
            'parent_id' => $category->id,
        ]);
        $parentProductGroup = ProductGroup::factory()->create([
            'title' => 'Test parent product group',
        ]);
        $productGroup = ProductGroup::factory()->create([
            'title' => 'Test product group',
        ]);
        $childProductGroup = ProductGroup::factory()->create([
            'title' => 'Test child product group',
        ]);
        $mainProduct = Product::factory()->create([
            'title'            => 'Test main product',
            'category_id'      => $parentCategory->id,
            'product_group_id' => $parentProductGroup->id,
        ]);
        $createdParentProducts = Product::factory(5)->create([
            'title'            => 'Test parent product',
            'category_id'      => $parentCategory->id,
            'product_group_id' => $parentProductGroup->id,
            'parent_id'        => $mainProduct->id,
        ]);
        $parentProducts = Product::query()->whereIn(
            'id',
            $createdParentProducts->pluck('id')->toArray()
        )->get();
        $createdProducts = Product::factory(5)->create([
            'title'            => 'Test product',
            'category_id'      => $category->id,
            'product_group_id' => $productGroup->id,
            'parent_id'        => $mainProduct->id,
        ]);
        $products = Product::query()->whereIn(
            'id',
            $createdProducts->pluck('id')->toArray()
        )->get();
        $createdChildrenProducts = Product::factory(5)->create([
            'title'            => 'Test child product',
            'category_id'      => $childCategory->id,
            'product_group_id' => $childProductGroup->id,
            'parent_id'        => $mainProduct->id,
        ]);
        $childrenProducts = Product::query()->whereIn(
            'id',
            $createdChildrenProducts->pluck('id')->toArray()
        )->get();
        $parentParameter = Parameter::factory()->create([
            'title'        => 'Test parent parameter',
            'is_show_card' => true,
        ]);
        $parameter = Parameter::factory()->create([
            'title'        => 'Test parameter',
            'is_show_card' => true,
        ]);
        $childParameter = Parameter::factory()->create([
            'title'        => 'Test child parameter',
            'is_show_card' => true,
        ]);
        foreach ($parentProducts as $parentProduct) {
            $parentProduct->parameters()->attach($parentParameter->id, [
                'value' => 'test_parent_parameter_value',
            ]);
        }
        foreach ($products as $product) {
            $product->parameters()->attach($parameter->id, [
                'value' => 'test_parameter_value',
            ]);
        }
        foreach ($childrenProducts as $childProduct) {
            $childProduct->parameters()->attach($childParameter->id, [
                'value' => 'test_child_parameter_value',
            ]);
        }
        $response = $this->actingAsUser()->get($this->getShowUri($category->id));
        $response->assertOk();
        $response->assertSeeHtml($parentCategory->title);
        $response->assertSeeHtml($category->title);
        $response->assertSeeHtml($childCategory->title);
        $response->assertDontSeeHtml($parentProducts->pluck('title')->toArray());
        $response->assertSeeHtml($products->pluck('title')->toArray());
        $response->assertSeeHtml($childrenProducts->pluck('title')->toArray());
        $response->assertDontSeeHtml($parentParameter->title);
        $response->assertSeeHtml($parameter->title);
        $response->assertSeeHtml($childParameter->title);
        foreach ($parentProducts->first()->parameters as $parentProductParameter) {
            $response->assertDontSeeHtml($parentProductParameter->getOriginal('pivot_value'));
        }
        foreach ($products->first()->parameters as $productParameter) {
            $response->assertSeeHtml($productParameter->getOriginal('pivot_value'));
        }
        foreach ($childrenProducts->first()->parameters as $childProductParameter) {
            $response->assertSeeHtml($childProductParameter->getOriginal('pivot_value'));
        }
    }

    public function test_a_category_show_with_full_data_can_be_viewed(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        ProductGroup::factory()->create();
        $parentProduct = Product::factory()->create(['category_id' => $category->id]);
        $createdProducts = Product::factory(10)->create([
            'category_id' => $category->id,
            'parent_id'   => $parentProduct->id,
        ]);
        $products = Product::query()->whereIn('id', $createdProducts->pluck('id')->toArray())->get();
        $parameterInteger = Parameter::factory()->create([
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ]);
        $parameterSelect = Parameter::factory()->create([
            'filter_type' => ParameterFilterTypeEnum::SELECT->value,
        ]);
        $parameterCheckbox = Parameter::factory()->create([
            'filter_type' => ParameterFilterTypeEnum::CHECKBOX->value,
        ]);
        foreach ($products as $product) {
            $parameterValueInteger = (string)($product->id * 1000);
            $parameterValueSelect = $product->id >= 5 ? 'big' : 'small';
            $parameterValueCheckbox = $product->id % 3;
            $product->update(['title' => "Test product {$product->id}"]);
            $product->parameters()->attach($parameterInteger->id, [
                'value' => $parameterValueInteger,
            ]);
            $product->parameters()->attach($parameterSelect->id, [
                'value' => "test_select_{$parameterValueSelect}",
            ]);
            $product->parameters()->attach($parameterCheckbox->id, [
                'value' => "test_checkbox_{$parameterValueCheckbox}",
            ]);
            $product->fresh();
        }
        $data = [
            'integer'  => [
                'from' => [
                    $parameterInteger->id => 3000,
                ],
                'to'   => [
                    $parameterInteger->id => 8000,
                ],
            ],
            'select'   => [
                $parameterSelect->id => 'test_select_big',
            ],
            'checkbox' => [
                $parameterCheckbox->id => [
                    'test_checkbox_1',
                    'test_checkbox_2',
                ],
            ],
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertOk();
        foreach ($products as $product) {
            match ($product->id) {
                5, 7, 8 => $response->assertJsonFragment(['title' => $product->title]),
                default => $response->assertJsonMissing(['title' => $product->title]),
            };
        }
    }

    public function test_a_category_show_with_invalid_type_of_integer_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $data = [
            'integer' => 'test',
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('integer');
    }

    public function test_a_category_show_with_empty_integer_from_item_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::INTEGER->value]);
        $data = [
            'integer' => [
                'from' => [
                    $parameter->id => '',
                ],
            ],
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('integer.from.1');
    }

    public function test_a_category_show_with_invalid_type_of_integer_from_item_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::INTEGER->value]);
        $data = [
            'integer' => [
                'from' => [
                    $parameter->id => 'test',
                ],
            ],
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('integer.from.1');
    }

    public function test_a_category_show_with_empty_integer_to_item_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::INTEGER->value]);
        $data = [
            'integer' => [
                'to' => [
                    $parameter->id => '',
                ],
            ],
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('integer.to.1');
    }

    public function test_a_category_show_with_invalid_type_of_integer_to_item_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::INTEGER->value]);
        $data = [
            'integer' => [
                'to' => [
                    $parameter->id => 'test',
                ],
            ],
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('integer.to.1');
    }

    public function test_a_category_show_with_invalid_type_of_select_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $data = [
            'select' => 'test',
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('select');
    }

    public function test_a_category_show_with_empty_select_item_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::SELECT->value]);
        $data = [
            'select' => [
                $parameter->id => '',
            ],
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('select.1');
    }

    public function test_a_category_show_with_invalid_type_of_select_item_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::SELECT->value]);
        $data = [
            'select' => [
                $parameter->id => ['test'],
            ],
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('select.1');
    }

    public function test_a_category_show_with_invalid_type_of_checkbox_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $data = [
            'checkbox' => 'test',
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('checkbox');
    }

    public function test_a_category_show_with_empty_checkbox_item_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::CHECKBOX->value]);
        $data = [
            'checkbox' => [
                $parameter->id => '',
            ],
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('checkbox.1');
    }

    public function test_a_category_show_with_invalid_type_of_checkbox_item_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::CHECKBOX->value]);
        $data = [
            'checkbox' => [
                $parameter->id => 'test',
            ],
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('checkbox.1');
    }

    public function test_a_category_show_with_empty_checkbox_sub_item_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::CHECKBOX->value]);
        $data = [
            'checkbox' => [
                $parameter->id => [
                    '',
                ],
            ],
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('checkbox.1.0');
    }

    public function test_a_category_show_with_invalid_type_of_checkbox_sub_item_cannot_be_viewed(): void
    {
        $category = Category::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::CHECKBOX->value]);
        $data = [
            'checkbox' => [
                $parameter->id => [
                    ['test'],
                ],
            ],
        ];
        $response = $this->actingAsUser()->getJson($this->getShowUriWithParameters($category->id, $data));
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('checkbox.1.0');
    }

    public function test_a_category_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsUser()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_category_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsUser()->get($this->getShowUri(10));
        $response->assertNotFound();
    }
}
