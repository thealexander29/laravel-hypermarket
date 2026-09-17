<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class ProductGroupTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    public const string DATABASE = 'product_groups';
    protected const string INDEX_URI = '/admin/product-groups';
    protected const string CREATE_URI = '/admin/product-groups/create';
    protected const string STORE_URI = '/admin/product-groups';
    protected const string EDIT_URI_TEMPLATE = '/admin/product-groups/{id}/edit';
    protected const string SHOW_URI_TEMPLATE = '/admin/product-groups/{id}';
    protected const string UPDATE_URI_TEMPLATE = '/admin/product-groups/{id}';
    protected const string DESTROY_URI_TEMPLATE = '/admin/product-groups/{id}';

    public function test_a_product_group_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        ProductGroup::factory(10)->create();
        $productGroups = ProductGroup::all();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertSeeHtml($productGroups->pluck('id')->toArray());
        $response->assertSeeHtml($productGroups->pluck('title')->toArray());
    }

    public function test_a_product_group_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_group_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertForbidden();
    }

    public function test_a_product_group_create_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertOk();
    }

    public function test_a_product_group_create_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_group_create_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertForbidden();
    }

    public function test_a_product_group_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title' => 'Test product group',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $productGroup = ProductGroup::query()->first();
        $this->assertEquals($data['title'], $productGroup->title);
        $response->assertJsonFragment(['id' => $productGroup->id]);
        $response->assertJsonFragment(['title' => $productGroup->title]);
    }

    public function test_a_product_group_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title' => 'Test product group',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_group_cannot_be_stored_by_user(): void
    {
        $data = [
            'title' => 'Test product group',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_group_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title']);
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_group_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title' => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_group_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title' => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_product_group_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $productGroup = ProductGroup::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getShowUri($productGroup->id));
        $response->assertOk();
        $response->assertSeeHtml($productGroup->id);
        $response->assertSeeHtml($productGroup->title);
    }

    public function test_a_product_group_show_cannot_be_viewed_by_guest(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $response = $this->get($this->getShowUri($productGroup->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_group_show_cannot_be_viewed_by_user(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($productGroup->id));
        $response->assertForbidden();
    }

    public function test_a_product_group_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_group_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }

    public function test_a_product_group_edit_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $productGroup = ProductGroup::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getEditUri($productGroup->id));
        $response->assertOk();
        $response->assertSeeHtml($productGroup->title);
    }

    public function test_a_product_group_edit_cannot_be_viewed_by_guest(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $response = $this->get($this->getEditUri($productGroup->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_group_edit_cannot_be_viewed_by_user(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($productGroup->id));
        $response->assertForbidden();
    }

    public function test_a_product_group_edit_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_group_edit_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }

    public function test_a_product_group_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'title' => 'Test product group',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productGroup->id), $data);
        $response->assertOk();
        $updatedProductGroup = ProductGroup::query()->find($productGroup->id);
        $this->assertEquals($productGroup->id, $updatedProductGroup->id);
        $this->assertEquals($data['title'], $updatedProductGroup->title);
        $response->assertJsonFragment(['id' => $updatedProductGroup->id]);
        $response->assertJsonFragment(['title' => $updatedProductGroup->title]);
    }

    public function test_a_product_group_cannot_be_updated_by_guest(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'title' => 'Test product group',
        ];
        $response = $this->patch($this->getUpdateUri($productGroup->id), $data);
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_product_group_cannot_be_updated_by_user(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'title' => 'Test product group',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($productGroup->id), $data);
        $response->assertForbidden();
    }

    public function test_a_product_group_with_empty_data_cannot_be_updated(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productGroup->id));
        $response->assertRedirectBackWithErrors(['title']);
        $response->assertInvalid('title');
    }

    public function test_a_product_group_with_empty_title_cannot_be_updated(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'title' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productGroup->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_product_group_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $data = [
            'title' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($productGroup->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_product_group_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test product group',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_product_group_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test product group',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_product_group_can_be_destroyed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $productGroup = ProductGroup::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri($productGroup->id));
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 0);
        $response->assertJsonFragment(['status' => self::STATUS_SUCCESS_PHRASE]);
    }

    public function test_a_product_group_cannot_be_destroyed_by_guest(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $response = $this->delete($this->getDestroyUri($productGroup->id));
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_group_cannot_be_destroyed_by_user(): void
    {
        $productGroup = ProductGroup::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDestroyUri($productGroup->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_product_group_with_relation_to_the_product_cannot_be_destroyed(): void
    {
        $productGroup = ProductGroup::factory()->create();
        Category::factory()->create();
        Product::factory()->create(['product_group_id' => $productGroup->id]);
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri($productGroup->id));
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount(ProductTest::DATABASE, 1);
    }

    public function test_a_product_group_with_invalid_type_of_id_cannot_be_destroyed(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri('test'));
        $response->assertNotFound();
    }

    public function test_a_product_group_with_invalid_value_of_id_cannot_be_destroyed(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri(10));
        $response->assertNotFound();
    }
}
