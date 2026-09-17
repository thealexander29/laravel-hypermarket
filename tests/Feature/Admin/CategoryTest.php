<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class CategoryTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    public const string DATABASE = 'categories';
    protected const string INDEX_URI = '/admin/categories';
    protected const string CREATE_URI = '/admin/categories/create';
    protected const string STORE_URI = '/admin/categories';
    protected const string EDIT_URI_TEMPLATE = '/admin/categories/{id}/edit';
    protected const string SHOW_URI_TEMPLATE = '/admin/categories/{id}';
    protected const string UPDATE_URI_TEMPLATE = '/admin/categories/{id}';
    protected const string DESTROY_URI_TEMPLATE = '/admin/categories/{id}';

    public function test_a_category_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $parentCategory = Category::query()->create([
            'title' => 'Parent category',
        ]);
        Category::factory(10)->create([
            'parent_id' => $parentCategory->id,
        ]);
        $categories = Category::all();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertSeeHtml($categories->pluck('id')->toArray());
        $response->assertSeeHtml($categories->pluck('title')->toArray());
        $response->assertSeeHtml($categories->pluck('parent_id')->toArray());
    }

    public function test_a_category_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_category_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertForbidden();
    }

    public function test_a_category_create_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertOk();
    }

    public function test_a_category_create_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_category_create_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertForbidden();
    }

    public function test_a_category_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title' => 'Test category',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $category = Category::query()->first();
        $this->assertEquals($data['title'], $category->title);
        $response->assertJsonFragment(['id' => $category->id]);
        $response->assertJsonFragment(['title' => $category->title]);
    }

    public function test_a_category_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title' => 'Test category',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_cannot_be_stored_by_user(): void
    {
        $data = [
            'title' => 'Test category',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        Category::query()->create([
            'title' => 'Parent category',
        ]);
        $data = [
            'title'     => 'Test category',
            'parent_id' => 1,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 2);
        $category = Category::query()->find(2);
        $this->assertEquals($data['title'], $category->title);
        $this->assertEquals($data['parent_id'], $category->parent_id);
        $response->assertJsonFragment(['id' => $category->id]);
        $response->assertJsonFragment(['title' => $category->title]);
        $response->assertJsonFragment(['parent_id' => $category->parent_id]);
    }

    public function test_a_category_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title']);
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title' => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title' => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_invalid_type_of_parent_id_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test category',
            'parent_id' => 'test_parent_id',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_with_invalid_value_of_parent_id_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test category',
            'parent_id' => 10,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_category_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $parentCategory = Category::query()->create([
            'title' => 'Parent category',
        ]);
        $category = Category::factory()->create([
            'parent_id' => $parentCategory->id,
        ]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($category->id));
        $response->assertOk();
        $response->assertSeeHtml($category->id);
        $response->assertSeeHtml($category->title);
        $response->assertSeeHtml($category->parent_id);
    }

    public function test_a_category_show_cannot_be_viewed_by_guest(): void
    {
        $category = Category::factory()->create();
        $response = $this->get($this->getShowUri($category->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_category_show_cannot_be_viewed_by_user(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($category->id));
        $response->assertForbidden();
    }

    public function test_a_category_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_category_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }

    public function test_a_category_edit_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $parentCategory = Category::query()->create([
            'title' => 'Parent category',
        ]);
        $category = Category::factory()->create([
            'parent_id' => $parentCategory->id,
        ]);
        $response = $this->actingAsAdmin()->get($this->getEditUri($category->id));
        $response->assertOk();
        $response->assertSeeHtml($category->title);
        $response->assertSeeHtml($category->parent_id);
    }

    public function test_a_category_edit_cannot_be_viewed_by_guest(): void
    {
        $category = Category::factory()->create();
        $response = $this->get($this->getEditUri($category->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_category_edit_cannot_be_viewed_by_user(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($category->id));
        $response->assertForbidden();
    }

    public function test_a_category_edit_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_category_edit_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }

    public function test_a_category_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $data = [
            'title' => 'Test category',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertOk();
        $updatedCategory = Category::query()->find($category->id);
        $this->assertEquals($category->id, $updatedCategory->id);
        $this->assertEquals($data['title'], $updatedCategory->title);
        $response->assertJsonFragment(['id' => $updatedCategory->id]);
        $response->assertJsonFragment(['title' => $updatedCategory->title]);
    }

    public function test_a_category_cannot_be_updated_by_guest(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => 'Test category',
        ];
        $response = $this->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_category_cannot_be_updated_by_user(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => 'Test category',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($category->id), $data);
        $response->assertForbidden();
    }

    public function test_a_category_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Category::factory(2)->create();
        $category = Category::factory()->create([
            'title'     => 'Test category before update',
            'parent_id' => 1,
        ]);
        $data = [
            'title'     => 'Test category after update',
            'parent_id' => 2,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertOk();
        $updatedCategory = Category::query()->find($category->id);
        $this->assertEquals($category->id, $updatedCategory->id);
        $this->assertEquals($data['title'], $updatedCategory->title);
        $this->assertEquals($data['parent_id'], $updatedCategory->parent_id);
        $response->assertJsonFragment(['id' => $updatedCategory->id]);
        $response->assertJsonFragment(['title' => $updatedCategory->title]);
        $response->assertJsonFragment(['parent_id' => $updatedCategory->parent_id]);
    }

    public function test_a_category_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Category::factory()->create();
        $category = Category::factory()->create([
            'title'     => 'Test category',
            'parent_id' => 1,
        ]);
        $this->assertNotEmpty($category->parent_id);
        $data = [
            'title'     => $category->title,
            'parent_id' => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertOk();
        $updatedCategory = Category::query()->find($category->id);
        $this->assertEquals($category->id, $updatedCategory->id);
        $this->assertEmpty($updatedCategory->parent_id);
        $response->assertJsonFragment(['id' => $updatedCategory->id]);
        $response->assertJsonFragment(['parent_id' => null]);
    }

    public function test_a_category_with_empty_data_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id));
        $response->assertRedirectBackWithErrors(['title']);
        $response->assertInvalid('title');
    }

    public function test_a_category_with_empty_title_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_category_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_category_with_invalid_type_of_parent_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title'     => $category->title,
            'parent_id' => 'test_parent_id',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_category_with_invalid_value_of_parent_id_cannot_be_updated(): void
    {
        $category = Category::factory()->create();
        $data = [
            'title'     => $category->title,
            'parent_id' => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($category->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_category_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test category',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_category_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title' => 'Test category',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_category_can_be_destroyed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $category = Category::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri($category->id));
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 0);
        $response->assertJsonFragment(['status' => self::STATUS_SUCCESS_PHRASE]);
    }

    public function test_a_category_cannot_be_destroyed_by_guest(): void
    {
        $category = Category::factory()->create();
        $response = $this->delete($this->getDestroyUri($category->id));
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_category_cannot_be_destroyed_by_user(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDestroyUri($category->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_category_with_relation_to_the_parent_cannot_be_destroyed(): void
    {
        $category = Category::factory()->create();
        Category::factory()->create(['parent_id' => $category->id]);
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri($category->id));
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_category_with_relation_to_the_product_cannot_be_destroyed(): void
    {
        $category = Category::factory()->create();
        ProductGroup::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri($category->id));
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount(ProductTest::DATABASE, 1);
    }

    public function test_a_category_with_invalid_type_of_id_cannot_be_destroyed(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri('test'));
        $response->assertNotFound();
    }

    public function test_a_category_with_invalid_value_of_id_cannot_be_destroyed(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri(10));
        $response->assertNotFound();
    }
}
