<?php

namespace Tests\Feature\Admin;

use App\Enums\Parameter\ParameterFilterTypeEnum;
use App\Models\Category;
use App\Models\Image;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Testing\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class ProductTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    public const string DATABASE = 'products';
    public const string IMAGES_DATABASE = 'images';
    public const string PARAMETER_PRODUCT_DATABASE = 'parameter_product';
    protected const string INDEX_URI = '/admin/products';
    protected const string INDEX_CHILD_URI = '/admin/products/{id}/children';
    protected const string CREATE_URI = '/admin/products/create';
    protected const string STORE_URI = '/admin/products';
    protected const string EDIT_URI_TEMPLATE = '/admin/products/{id}/edit';
    protected const string SHOW_URI_TEMPLATE = '/admin/products/{id}';
    protected const string UPDATE_URI_TEMPLATE = '/admin/products/{id}';
    protected const string DESTROY_URI_TEMPLATE = '/admin/products/{id}';
    protected const string REPLICATE_URI_TEMPLATE = '/admin/products/{id}/replicate';
    protected const string IMAGES_PATH = 'images/';

    protected function getIndexChildUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::INDEX_CHILD_URI);
    }

    protected function getReplicateUri(int|string $id): string
    {
        return str_replace('{id}', $id, self::REPLICATE_URI_TEMPLATE);
    }

    public function test_a_product_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory(10)->create();
        $products = Product::all();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertSeeHtml($products->pluck('id')->toArray());
        $response->assertSeeHtml($products->pluck('title')->toArray());
        foreach ($products->pluck('preview_image_url')->toArray() as $previewImageUrl) {
            $response->assertSeeHtml(str_replace('/', '\/', $previewImageUrl));
        }
        $response->assertSeeHtml($products->pluck('article')->toArray());
        $response->assertSeeHtml($products->pluck('price')->toArray());
        $response->assertSeeHtml($products->pluck('old_price')->toArray());
        $response->assertSeeHtml($products->pluck('quantity')->toArray());
    }

    public function test_a_product_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertForbidden();
    }

    public function test_a_product_index_child_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $parentProduct = Product::factory()->create();
        Product::factory(10)->create([
            'parent_id' => $parentProduct->id,
        ]);
        $products = Product::query()->where('parent_id', $parentProduct->id)->get();
        $response = $this->actingAsAdmin()->get($this->getIndexChildUri($parentProduct->id));
        $response->assertOk();
        $response->assertSeeHtml($products->pluck('id')->toArray());
        $response->assertSeeHtml($products->pluck('title')->toArray());
        foreach ($products->pluck('preview_image_url')->toArray() as $previewImageUrl) {
            $response->assertSeeHtml(str_replace('/', '\/', $previewImageUrl));
        }
        $response->assertSeeHtml($products->pluck('article')->toArray());
        $response->assertSeeHtml($products->pluck('price')->toArray());
        $response->assertSeeHtml($products->pluck('old_price')->toArray());
        $response->assertSeeHtml($products->pluck('quantity')->toArray());
    }

    public function test_a_product_index_child_cannot_be_viewed_by_guest(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $parentProduct = Product::factory()->create();
        $response = $this->get($this->getIndexChildUri($parentProduct->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_index_child_cannot_be_viewed_by_user(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $parentProduct = Product::factory()->create();
        $response = $this->actingAsUser()->get($this->getIndexChildUri($parentProduct->id));
        $response->assertForbidden();
    }

    public function test_a_product_index_child_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getIndexChildUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_index_child_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getIndexChildUri(10));
        $response->assertNotFound();
    }

    public function test_a_product_create_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertOk();
    }

    public function test_a_product_create_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_create_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertForbidden();
    }

    public function test_a_product_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $product = Product::query()->first();
        $this->assertEquals($data['product']['title'], $product->title);
        $this->assertEquals($data['product']['article'], $product->article);
        $this->assertEquals($data['product']['description'], $product->description);
        $this->assertEquals($data['product']['content'], $product->content);
        $this->assertEquals($data['product']['price'], $product->price);
        $this->assertEquals($data['product']['weight'], $product->weight);
        $this->assertEquals($data['product']['quantity'], $product->quantity);
        $this->assertEquals($data['product']['category_id'], $product->category_id);
        $this->assertEquals($data['product']['product_group_id'], $product->product_group_id);
        $response->assertJsonFragment(['id' => $product->id]);
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonFragment(['article' => $product->article]);
        $response->assertJsonFragment(['description' => $product->description]);
        $response->assertJsonFragment(['content' => $product->content]);
        $response->assertJsonFragment(['price' => $product->price]);
        $response->assertJsonFragment(['weight' => $product->weight]);
        $response->assertJsonFragment(['quantity' => $product->quantity]);
        $response->assertJsonFragment(['category_id' => $product->category_id]);
        $response->assertJsonFragment(['product_group_id' => $product->product_group_id]);
    }

    public function test_a_product_cannot_be_stored_by_guest(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_cannot_be_stored_by_user(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::INTEGER->value]);
        $parameter2 = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::SELECT->value]);
        $images = [
            File::create('test_image.jpg'),
            File::create('test_image2.jpg'),
        ];
        $parameters = [
            ['id' => $parameter->id, 'value' => '100'],
            ['id' => $parameter2->id, 'value' => 'test_parameter_value'],
        ];
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'old_price'        => 120,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'images'     => $images,
            'parameters' => $parameters,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $product = Product::query()->find(1);
        $this->assertEquals($data['product']['title'], $product->title);
        $this->assertEquals($data['product']['article'], $product->article);
        $this->assertEquals($data['product']['description'], $product->description);
        $this->assertEquals($data['product']['content'], $product->content);
        $this->assertEquals($data['product']['price'], $product->price);
        $this->assertEquals($data['product']['old_price'], $product->old_price);
        $this->assertEquals($data['product']['weight'], $product->weight);
        $this->assertEquals($data['product']['quantity'], $product->quantity);
        $this->assertEquals($data['product']['category_id'], $product->category_id);
        $this->assertEquals($data['product']['product_group_id'], $product->product_group_id);
        $response->assertJsonFragment(['id' => $product->id]);
        $response->assertJsonFragment(['title' => $product->title]);
        $response->assertJsonFragment(['article' => $product->article]);
        $response->assertJsonFragment(['description' => $product->description]);
        $response->assertJsonFragment(['content' => $product->content]);
        $response->assertJsonFragment(['price' => $product->price]);
        $response->assertJsonFragment(['old_price' => $product->old_price]);
        $response->assertJsonFragment(['weight' => $product->weight]);
        $response->assertJsonFragment(['quantity' => $product->quantity]);
        $response->assertJsonFragment(['category_id' => $product->category_id]);
        $response->assertJsonFragment(['product_group_id' => $product->product_group_id]);
        foreach ($product->images as $key => $value) {
            $this->assertEquals(self::IMAGES_PATH . $images[$key]->hashName(), $value->path);
            Storage::disk(self::STORAGE_DISK)->assertExists($value->path);
        }
        foreach ($product->parameters as $key => $productParameter) {
            $this->assertEquals($data['parameters'][$key]['id'], $productParameter->id);
            $this->assertEquals($data['parameters'][$key]['value'], $productParameter->getOriginal('pivot_value'));
            $response->assertJsonFragment(['id' => $productParameter->id]);
            $response->assertJsonFragment(['value' => $productParameter->getOriginal('pivot_value')]);
        }
    }

    public function test_a_product_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors([
            'product',
            'product.title',
            'product.article',
            'product.description',
            'product.content',
            'product.price',
            'product.weight',
            'product.quantity',
            'product.category_id',
            'product.product_group_id',
        ]);
        $response->assertInvalid('product');
        $response->assertInvalid('product.title');
        $response->assertInvalid('product.article');
        $response->assertInvalid('product.description');
        $response->assertInvalid('product.content');
        $response->assertInvalid('product.price');
        $response->assertInvalid('product.weight');
        $response->assertInvalid('product.quantity');
        $response->assertInvalid('product.category_id');
        $response->assertInvalid('product.product_group_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_product_cannot_be_stored(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $data = [
            'product' => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product');
        $response->assertInvalid('product');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_product_cannot_be_stored(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $data = [
            'product' => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product');
        $response->assertInvalid('product');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_title_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => '',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.title');
        $response->assertInvalid('product.title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 123,
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.title');
        $response->assertInvalid('product.title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_article_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => '',
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.article');
        $response->assertInvalid('product.article');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_article_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 'test_article',
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.article');
        $response->assertInvalid('product.article');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_article_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        Product::factory()->create(['article' => 1234567890]);
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.article');
        $response->assertInvalid('product.article');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_with_empty_description_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => '',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.description');
        $response->assertInvalid('product.description');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_description_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 123,
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.description');
        $response->assertInvalid('product.description');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_content_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => '',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.content');
        $response->assertInvalid('product.content');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_content_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 123,
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.content');
        $response->assertInvalid('product.content');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_price_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => '',
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.price');
        $response->assertInvalid('product.price');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_price_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 'test_price',
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.price');
        $response->assertInvalid('product.price');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_price_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => -1,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.price');
        $response->assertInvalid('product.price');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_weight_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => '',
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.weight');
        $response->assertInvalid('product.weight');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_weight_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 'test_weight',
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.weight');
        $response->assertInvalid('product.weight');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_weight_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => -1,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.weight');
        $response->assertInvalid('product.weight');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_quantity_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => '',
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.quantity');
        $response->assertInvalid('product.quantity');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_quantity_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 'test_quantity',
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.quantity');
        $response->assertInvalid('product.quantity');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_quantity_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => -1,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.quantity');
        $response->assertInvalid('product.quantity');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_category_id_cannot_be_stored(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => '',
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.category_id');
        $response->assertInvalid('product.category_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_category_id_cannot_be_stored(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => 'test_category_id',
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.category_id');
        $response->assertInvalid('product.category_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_category_id_cannot_be_stored(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => 10,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.category_id');
        $response->assertInvalid('product.category_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_product_group_id_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => '',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.product_group_id');
        $response->assertInvalid('product.product_group_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_product_group_id_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => 'test_product_group_id',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.product_group_id');
        $response->assertInvalid('product.product_group_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_product_group_id_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => 10,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.product_group_id');
        $response->assertInvalid('product.product_group_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_old_price_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
                'old_price'        => 'test_old_price',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.old_price');
        $response->assertInvalid('product.old_price');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_old_price_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
                'old_price'        => -1,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('product.old_price');
        $response->assertInvalid('product.old_price');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_images_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'images'  => 'test_images',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('images');
        $response->assertInvalid('images');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_image_item_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'images'  => [
                '',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('images.0');
        $response->assertInvalid('images.0');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_image_item_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'images'  => [
                'test_image',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('images.0');
        $response->assertInvalid('images.0');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_parameters_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => 'test_parameters',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parameters');
        $response->assertInvalid('parameters');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_parameters_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                'test_parameter',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'parameters.0.id',
            'parameters.0.value',
        ]);
        $response->assertInvalid('parameters.0.id');
        $response->assertInvalid('parameters.0.value');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_parameter_id_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                ['id' => '', 'value' => 'test_parameter_value'],
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parameters.0.id');
        $response->assertInvalid('parameters.0.id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_parameter_id_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                ['id' => 'test_parameter_id', 'value' => 'test_parameter_value'],
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parameters.0.id');
        $response->assertInvalid('parameters.0.id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_value_of_parameter_id_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                ['id' => 10, 'value' => 'test_parameter_value'],
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parameters.0.id');
        $response->assertInvalid('parameters.0.id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_empty_parameter_value_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::INTEGER->value]);
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                ['id' => $parameter->id, 'value' => ''],
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parameters.0.value');
        $response->assertInvalid('parameters.0.value');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_parameter_value_cannot_be_stored(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::INTEGER->value]);
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                ['id' => $parameter->id, 'value' => ['test_parameter_value']],
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parameters.0.value');
        $response->assertInvalid('parameters.0.value');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Image::factory(2)->create([
            'product_id' => $product->id,
        ]);
        $parameters = Parameter::factory(2)->create();
        $parameterIds = $parameters->pluck('id')->toArray();
        $product->parameters()->attach($parameterIds, [
            'value' => 'test_parameter_value',
        ]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($product->id));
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
        foreach ($product->images->pluck('path')->toArray() as $imagePath) {
            $response->assertSeeHtml(str_replace('/', '\/', $imagePath));
        }
        $response->assertSeeHtml($product->parameters->pluck('title')->toArray());
    }

    public function test_a_product_show_cannot_be_viewed_by_guest(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $response = $this->get($this->getShowUri($product->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_show_cannot_be_viewed_by_user(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($product->id));
        $response->assertForbidden();
    }

    public function test_a_product_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }

    public function test_a_product_edit_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Image::factory(2)->create([
            'product_id' => $product->id,
        ]);
        $parameters = Parameter::factory(2)->create();
        $parameterIds = $parameters->pluck('id')->toArray();
        $product->parameters()->attach($parameterIds, [
            'value' => 'test_parameter_value',
        ]);
        $response = $this->actingAsAdmin()->get($this->getEditUri($product->id));
        $response->assertOk();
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
        foreach ($product->images->pluck('path')->toArray() as $imagePath) {
            $response->assertSeeHtml(str_replace('/', '\/', $imagePath));
        }
        $response->assertSeeHtml($product->parameters->pluck('title')->toArray());
    }

    public function test_a_product_edit_cannot_be_viewed_by_guest(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $response = $this->get($this->getEditUri($product->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_edit_cannot_be_viewed_by_user(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($product->id));
        $response->assertForbidden();
    }

    public function test_a_product_edit_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_edit_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }

    public function test_a_product_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertOk();
        $updatedProduct = Product::query()->find($product->id);
        $this->assertEquals($data['product']['title'], $updatedProduct->title);
        $this->assertEquals($data['product']['article'], $updatedProduct->article);
        $this->assertEquals($data['product']['description'], $updatedProduct->description);
        $this->assertEquals($data['product']['content'], $updatedProduct->content);
        $this->assertEquals($data['product']['price'], $updatedProduct->price);
        $this->assertEquals($data['product']['weight'], $updatedProduct->weight);
        $this->assertEquals($data['product']['quantity'], $updatedProduct->quantity);
        $this->assertEquals($data['product']['category_id'], $updatedProduct->category_id);
        $this->assertEquals($data['product']['product_group_id'], $updatedProduct->product_group_id);
        $response->assertJsonFragment(['id' => $updatedProduct->id]);
        $response->assertJsonFragment(['title' => $updatedProduct->title]);
        $response->assertJsonFragment(['article' => $updatedProduct->article]);
        $response->assertJsonFragment(['description' => $updatedProduct->description]);
        $response->assertJsonFragment(['content' => $updatedProduct->content]);
        $response->assertJsonFragment(['price' => $updatedProduct->price]);
        $response->assertJsonFragment(['weight' => $updatedProduct->weight]);
        $response->assertJsonFragment(['quantity' => $updatedProduct->quantity]);
        $response->assertJsonFragment(['category_id' => $updatedProduct->category_id]);
        $response->assertJsonFragment(['product_group_id' => $updatedProduct->product_group_id]);
    }

    public function test_a_product_cannot_be_updated_by_guest(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_cannot_be_updated_by_user(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($product->id), $data);
        $response->assertForbidden();
    }

    public function test_a_product_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::INTEGER->value]);
        $parameter2 = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::SELECT->value]);
        $product = Product::factory()->create();
        $images = [
            File::create('test_image.jpg'),
            File::create('test_image2.jpg'),
        ];
        $parameters = [
            ['id' => $parameter->id, 'value' => '100'],
            ['id' => $parameter2->id, 'value' => 'test_parameter_value'],
        ];
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'old_price'        => 120,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'images'     => $images,
            'parameters' => $parameters,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertOk();
        $updatedProduct = Product::query()->find($product->id);
        $this->assertEquals($data['product']['title'], $updatedProduct->title);
        $this->assertEquals($data['product']['article'], $updatedProduct->article);
        $this->assertEquals($data['product']['description'], $updatedProduct->description);
        $this->assertEquals($data['product']['content'], $updatedProduct->content);
        $this->assertEquals($data['product']['price'], $updatedProduct->price);
        $this->assertEquals($data['product']['old_price'], $updatedProduct->old_price);
        $this->assertEquals($data['product']['weight'], $updatedProduct->weight);
        $this->assertEquals($data['product']['quantity'], $updatedProduct->quantity);
        $this->assertEquals($data['product']['category_id'], $updatedProduct->category_id);
        $this->assertEquals($data['product']['product_group_id'], $updatedProduct->product_group_id);
        $response->assertJsonFragment(['id' => $updatedProduct->id]);
        $response->assertJsonFragment(['title' => $updatedProduct->title]);
        $response->assertJsonFragment(['article' => $updatedProduct->article]);
        $response->assertJsonFragment(['description' => $updatedProduct->description]);
        $response->assertJsonFragment(['content' => $updatedProduct->content]);
        $response->assertJsonFragment(['price' => $updatedProduct->price]);
        $response->assertJsonFragment(['old_price' => $updatedProduct->old_price]);
        $response->assertJsonFragment(['weight' => $updatedProduct->weight]);
        $response->assertJsonFragment(['quantity' => $updatedProduct->quantity]);
        $response->assertJsonFragment(['category_id' => $updatedProduct->category_id]);
        $response->assertJsonFragment(['product_group_id' => $updatedProduct->product_group_id]);
        foreach ($updatedProduct->images as $key => $value) {
            $this->assertEquals(self::IMAGES_PATH . $images[$key]->hashName(), $value->path);
            Storage::disk(self::STORAGE_DISK)->assertExists($value->path);
        }
        foreach ($updatedProduct->parameters as $key => $productParameter) {
            $this->assertEquals($data['parameters'][$key]['id'], $productParameter->id);
            $this->assertEquals($data['parameters'][$key]['value'], $productParameter->getOriginal('pivot_value'));
            $response->assertJsonFragment(['id' => $productParameter->id]);
            $response->assertJsonFragment(['value' => $productParameter->getOriginal('pivot_value')]);
        }
    }

    public function test_a_product_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Image::factory(2)->create([
            'product_id' => $product->id,
        ]);
        $imagesClear = [];
        foreach ($product->images as $image) {
            $imagesClear[] = $image->id;
        }
        $parameters = Parameter::factory(2)->create();
        $parameterIds = $parameters->pluck('id')->toArray();
        $product->parameters()->attach($parameterIds, [
            'value' => 'test_parameter_value',
        ]);
        $this->assertNotEmpty($product->old_price);
        $this->assertNotEmpty($product->images);
        $this->assertNotEmpty($product->parameters);
        $data = [
            'product'      => [
                'title'            => $product->title,
                'article'          => $product->article,
                'description'      => $product->description,
                'content'          => $product->content,
                'price'            => $product->price,
                'old_price'        => null,
                'weight'           => $product->weight,
                'quantity'         => $product->quantity,
                'category_id'      => $product->category_id,
                'product_group_id' => $product->product_group_id,
            ],
            'images'       => null,
            'images_clear' => $imagesClear,
            'parameters'   => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertOk();
        $updatedProduct = Product::query()->find($product->id);
        $this->assertEquals($product->id, $updatedProduct->id);
        $this->assertEmpty($updatedProduct->old_price);
        $this->assertEmpty($updatedProduct->images);
        $this->assertEmpty($updatedProduct->parameters);
        $response->assertJsonFragment(['id' => $updatedProduct->id]);
        $response->assertJsonFragment(['old_price' => null]);
        $response->assertJsonFragment(['images' => []]);
        $response->assertJsonFragment(['parameters' => []]);
    }

    public function test_a_product_with_empty_data_cannot_be_updated(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id));
        $response->assertRedirectBackWithErrors([
            'product',
            'product.title',
            'product.article',
            'product.description',
            'product.content',
            'product.price',
            'product.weight',
            'product.quantity',
            'product.category_id',
            'product.product_group_id',
        ]);
        $response->assertInvalid('product');
        $response->assertInvalid('product.title');
        $response->assertInvalid('product.article');
        $response->assertInvalid('product.description');
        $response->assertInvalid('product.content');
        $response->assertInvalid('product.price');
        $response->assertInvalid('product.weight');
        $response->assertInvalid('product.quantity');
        $response->assertInvalid('product.category_id');
        $response->assertInvalid('product.product_group_id');
    }

    public function test_a_product_with_empty_product_cannot_be_updated(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product');
        $response->assertInvalid('product');
    }

    public function test_a_product_with_invalid_type_of_product_cannot_be_updated(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product');
        $response->assertInvalid('product');
    }

    public function test_a_product_with_empty_title_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => '',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.title');
        $response->assertInvalid('product.title');
    }

    public function test_a_product_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 123,
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.title');
        $response->assertInvalid('product.title');
    }

    public function test_a_product_with_empty_article_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => '',
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.article');
        $response->assertInvalid('product.article');
    }

    public function test_a_product_with_invalid_type_of_article_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 'test_article',
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.article');
        $response->assertInvalid('product.article');
    }

    public function test_a_product_with_invalid_value_of_article_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Product::factory()->create(['article' => 1234567890]);
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.article');
        $response->assertInvalid('product.article');
    }

    public function test_a_product_with_empty_description_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => '',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.description');
        $response->assertInvalid('product.description');
    }

    public function test_a_product_with_invalid_type_of_description_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 123,
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.description');
        $response->assertInvalid('product.description');
    }

    public function test_a_product_with_empty_content_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => '',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.content');
        $response->assertInvalid('product.content');
    }

    public function test_a_product_with_invalid_type_of_content_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 123,
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.content');
        $response->assertInvalid('product.content');
    }

    public function test_a_product_with_empty_price_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => '',
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.price');
        $response->assertInvalid('product.price');
    }

    public function test_a_product_with_invalid_type_of_price_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 'test_price',
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.price');
        $response->assertInvalid('product.price');
    }

    public function test_a_product_with_invalid_value_of_price_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => -1,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.price');
        $response->assertInvalid('product.price');
    }

    public function test_a_product_with_empty_weight_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => '',
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.weight');
        $response->assertInvalid('product.weight');
    }

    public function test_a_product_with_invalid_type_of_weight_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 'test_weight',
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.weight');
        $response->assertInvalid('product.weight');
    }

    public function test_a_product_with_invalid_value_of_weight_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => -1,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.weight');
        $response->assertInvalid('product.weight');
    }

    public function test_a_product_with_empty_quantity_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => '',
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.quantity');
        $response->assertInvalid('product.quantity');
    }

    public function test_a_product_with_invalid_type_of_quantity_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 'test_quantity',
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.quantity');
        $response->assertInvalid('product.quantity');
    }

    public function test_a_product_with_invalid_value_of_quantity_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => -1,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.quantity');
        $response->assertInvalid('product.quantity');
    }

    public function test_a_product_with_empty_category_id_cannot_be_updated(): void
    {
        Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => '',
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.category_id');
        $response->assertInvalid('product.category_id');
    }

    public function test_a_product_with_invalid_type_of_category_id_cannot_be_updated(): void
    {
        Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => 'test_category_id',
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.category_id');
        $response->assertInvalid('product.category_id');
    }

    public function test_a_product_with_invalid_value_of_category_id_cannot_be_updated(): void
    {
        Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => 10,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.category_id');
        $response->assertInvalid('product.category_id');
    }

    public function test_a_product_with_empty_product_group_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => '',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.product_group_id');
        $response->assertInvalid('product.product_group_id');
    }

    public function test_a_product_with_invalid_type_of_product_group_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => 'test_product_group_id',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.product_group_id');
        $response->assertInvalid('product.product_group_id');
    }

    public function test_a_product_with_invalid_value_of_product_group_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => 10,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.product_group_id');
        $response->assertInvalid('product.product_group_id');
    }

    public function test_a_product_with_invalid_type_of_old_price_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
                'old_price'        => 'test_old_price',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.old_price');
        $response->assertInvalid('product.old_price');
    }

    public function test_a_product_with_invalid_value_of_old_price_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
                'old_price'        => -1,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('product.old_price');
        $response->assertInvalid('product.old_price');
    }

    public function test_a_product_with_invalid_type_of_images_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'images'  => 'test_images',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('images');
        $response->assertInvalid('images');
    }

    public function test_a_product_with_empty_image_item_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'images'  => [
                '',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('images.0');
        $response->assertInvalid('images.0');
    }

    public function test_a_product_with_invalid_type_of_image_item_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'images'  => [
                'test_image',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('images.0');
        $response->assertInvalid('images.0');
    }

    public function test_a_product_with_invalid_type_of_parameters_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => 'test_parameters',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('parameters');
        $response->assertInvalid('parameters');
    }

    public function test_a_product_with_invalid_value_of_parameters_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                'test_parameter',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors([
            'parameters.0.id',
            'parameters.0.value',
        ]);
        $response->assertInvalid('parameters.0.id');
        $response->assertInvalid('parameters.0.value');
    }

    public function test_a_product_with_empty_parameter_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                ['id' => '', 'value' => 'test_parameter_value'],
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('parameters.0.id');
        $response->assertInvalid('parameters.0.id');
    }

    public function test_a_product_with_invalid_type_of_parameter_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                ['id' => 'test_parameter_id', 'value' => 'test_parameter_value'],
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('parameters.0.id');
        $response->assertInvalid('parameters.0.id');
    }

    public function test_a_product_with_invalid_value_of_parameter_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                ['id' => 10, 'value' => 'test_parameter_value'],
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('parameters.0.id');
        $response->assertInvalid('parameters.0.id');
    }

    public function test_a_product_with_empty_parameter_value_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::INTEGER->value]);
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                ['id' => $parameter->id, 'value' => ''],
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('parameters.0.value');
        $response->assertInvalid('parameters.0.value');
    }

    public function test_a_product_with_invalid_type_of_parameter_value_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $parameter = Parameter::factory()->create(['filter_type' => ParameterFilterTypeEnum::INTEGER->value]);
        $data = [
            'product'    => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
            'parameters' => [
                ['id' => $parameter->id, 'value' => ['test_parameter_value']],
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($product->id), $data);
        $response->assertRedirectBackWithErrors('parameters.0.value');
        $response->assertInvalid('parameters.0.value');
    }

    public function test_a_product_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_product_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'product' => [
                'title'            => 'Test product',
                'article'          => 1234567890,
                'description'      => 'Test description',
                'content'          => 'Test content',
                'price'            => 100,
                'weight'           => 100,
                'quantity'         => 10,
                'category_id'      => $category->id,
                'product_group_id' => $productGroup->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_product_can_be_destroyed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri($product->id));
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 0);
        $response->assertJsonFragment(['status' => self::STATUS_SUCCESS_PHRASE]);
    }

    public function test_a_product_cannot_be_destroyed_by_guest(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $response = $this->delete($this->getDestroyUri($product->id));
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_cannot_be_destroyed_by_user(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDestroyUri($product->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_with_relation_to_the_image_can_be_destroyed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Image::factory()->create(['product_id' => $product->id]);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount(self::IMAGES_DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri($product->id));
        $response->assertOk();
        $response->assertJsonFragment(['status' => self::STATUS_SUCCESS_PHRASE]);
        $this->assertDatabaseCount(self::DATABASE, 0);
        $this->assertDatabaseCount(self::IMAGES_DATABASE, 0);
    }

    public function test_a_product_with_relation_to_the_parent_can_be_destroyed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Product::factory()->create(['parent_id' => $product->id]);
        $this->assertDatabaseCount(self::DATABASE, 2);
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri($product->id));
        $response->assertOk();
        $response->assertJsonFragment(['status' => self::STATUS_SUCCESS_PHRASE]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_relation_to_the_parameter_can_be_destroyed(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $parameter = Parameter::factory()->create();
        $product->parameters()->attach($parameter->id, [
            'value' => 'Test value',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri($product->id));
        $response->assertOk();
        $response->assertJsonFragment(['status' => self::STATUS_SUCCESS_PHRASE]);
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_with_invalid_type_of_id_cannot_be_destroyed(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_with_invalid_value_of_id_cannot_be_destroyed(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri(10));
        $response->assertNotFound();
    }

    public function test_a_product_can_be_replicated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->post($this->getReplicateUri($product->id));
        $this->assertDatabaseCount(self::DATABASE, 2);
        $replicatedProduct = Product::query()->find(2);
        $response->assertRedirect($this->getEditUri($replicatedProduct->id));
    }

    public function test_a_product_cannot_be_replicated_by_guest(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $response = $this->post($this->getReplicateUri($product->id));
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_cannot_be_replicated_by_user(): void
    {
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $response = $this->actingAsUser()->post($this->getReplicateUri($product->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_with_relations_can_be_replicated(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $createdProduct = Product::factory()->create();
        $product = Product::query()->find($createdProduct->id);
        $file = File::create('test_image.jpg');
        $filePath = Storage::disk(self::STORAGE_DISK)->put('/images', $file);
        Image::factory()->create([
            'product_id' => $product->id,
            'path'       => $filePath,
        ]);
        $parameter = Parameter::factory()->create();
        $product->parameters()->attach($parameter->id, [
            'value' => 'Test value',
        ]);
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount(self::IMAGES_DATABASE, 1);
        $this->assertDatabaseCount(self::PARAMETER_PRODUCT_DATABASE, 1);
        $response = $this->actingAsAdmin()->post($this->getReplicateUri($product->id));
        $this->assertDatabaseCount(self::DATABASE, 2);
        $this->assertDatabaseCount(self::IMAGES_DATABASE, 2);
        $this->assertDatabaseCount(self::PARAMETER_PRODUCT_DATABASE, 2);
        $replicatedProduct = Product::query()->find(2);
        $response->assertRedirect($this->getEditUri($replicatedProduct->id));
    }
}
