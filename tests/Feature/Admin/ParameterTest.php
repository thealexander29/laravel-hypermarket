<?php

namespace Admin;

use App\Enums\Parameter\ParameterFilterTypeEnum;
use App\Models\Category;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\ProductGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Admin\ProductTest;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class ParameterTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    public const string DATABASE = 'parameters';
    protected const string INDEX_URI = '/admin/parameters';
    protected const string CREATE_URI = '/admin/parameters/create';
    protected const string STORE_URI = '/admin/parameters';
    protected const string EDIT_URI_TEMPLATE = '/admin/parameters/{id}/edit';
    protected const string SHOW_URI_TEMPLATE = '/admin/parameters/{id}';
    protected const string UPDATE_URI_TEMPLATE = '/admin/parameters/{id}';
    protected const string DELETE_URI_TEMPLATE = '/admin/parameters/{id}';

    public function test_a_parameter_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        Parameter::factory(10)->create();
        $parameters = Parameter::all();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertSeeHtml($parameters->pluck('id')->toArray());
        $response->assertSeeHtml($parameters->pluck('title')->toArray());
        $response->assertSeeHtml($parameters->pluck('label')->toArray());
        $response->assertSeeHtml($parameters->pluck('filter_type')->toArray());
        $response->assertSeeHtml($parameters->pluck('is_show_card')->toArray());
    }

    public function test_a_parameter_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_parameter_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertForbidden();
    }

    public function test_a_parameter_create_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertOk();
    }

    public function test_a_parameter_create_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_parameter_create_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertForbidden();
    }

    public function test_a_parameter_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $parameter = Parameter::query()->first();
        $this->assertEquals($data['title'], $parameter->title);
        $this->assertEquals($data['filter_type'], $parameter->filter_type);
        $response->assertJsonFragment(['id' => $parameter->id]);
        $response->assertJsonFragment(['title' => $parameter->title]);
        $response->assertJsonFragment(['filter_type' => $parameter->filter_type]);
    }

    public function test_a_parameter_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_parameter_cannot_be_stored_by_user(): void
    {
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_parameter_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title'        => 'Test parameter',
            'filter_type'  => ParameterFilterTypeEnum::INTEGER->value,
            'label'        => 'test_label',
            'is_show_card' => 1,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $parameter = Parameter::query()->find(1);
        $this->assertEquals($data['title'], $parameter->title);
        $this->assertEquals($data['filter_type'], $parameter->filter_type);
        $this->assertEquals($data['label'], $parameter->label);
        $this->assertEquals($data['is_show_card'], $parameter->is_show_card);
        $response->assertJsonFragment(['id' => $parameter->id]);
        $response->assertJsonFragment(['title' => $parameter->title]);
        $response->assertJsonFragment(['filter_type' => $parameter->filter_type]);
        $response->assertJsonFragment(['label' => $parameter->label]);
        $response->assertJsonFragment(['is_show_card' => $parameter->is_show_card]);
    }

    public function test_a_parameter_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors(['title', 'filter_type']);
        $response->assertInvalid('title');
        $response->assertInvalid('filter_type');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_parameter_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title'       => '',
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_parameter_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title'       => 123,
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_parameter_with_empty_filter_type_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('filter_type');
        $response->assertInvalid('filter_type');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_parameter_with_invalid_type_of_filter_type_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => 'test_filter_type',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('filter_type');
        $response->assertInvalid('filter_type');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_parameter_with_invalid_value_of_filter_type_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => 100,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('filter_type');
        $response->assertInvalid('filter_type');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_parameter_with_invalid_type_of_label_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
            'label'       => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('label');
        $response->assertInvalid('label');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_parameter_with_invalid_type_of_is_show_card_cannot_be_stored(): void
    {
        $data = [
            'title'        => 'Test parameter',
            'filter_type'  => ParameterFilterTypeEnum::INTEGER->value,
            'is_show_card' => 'test_is_show_card',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('is_show_card');
        $response->assertInvalid('is_show_card');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_parameter_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $parameter = Parameter::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getShowUri($parameter->id));
        $response->assertOk();
        $response->assertSeeHtml($parameter->id);
        $response->assertSeeHtml($parameter->title);
        $response->assertSeeHtml($parameter->filter_type);
        $response->assertSeeHtml($parameter->label);
        $response->assertSeeHtml($parameter->is_show_card);
    }

    public function test_a_parameter_show_cannot_be_viewed_by_guest(): void
    {
        $parameter = Parameter::factory()->create();
        $response = $this->get($this->getShowUri($parameter->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_parameter_show_cannot_be_viewed_by_user(): void
    {
        $parameter = Parameter::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($parameter->id));
        $response->assertForbidden();
    }

    public function test_a_parameter_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_parameter_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }

    public function test_a_parameter_edit_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $parameter = Parameter::factory()->create();
        $response = $this->actingAsAdmin()->get($this->getEditUri($parameter->id));
        $response->assertOk();
        $response->assertSeeHtml($parameter->title);
        $response->assertSeeHtml($parameter->filter_type);
        $response->assertSeeHtml($parameter->label);
        $response->assertSeeHtml($parameter->is_show_card);
    }

    public function test_a_parameter_edit_cannot_be_viewed_by_guest(): void
    {
        $parameter = Parameter::factory()->create();
        $response = $this->get($this->getEditUri($parameter->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_parameter_edit_cannot_be_viewed_by_user(): void
    {
        $parameter = Parameter::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($parameter->id));
        $response->assertForbidden();
    }

    public function test_a_parameter_edit_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_parameter_edit_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }

    public function test_a_parameter_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $parameter = Parameter::factory()->create();
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($parameter->id), $data);
        $response->assertOk();
        $updatedParameter = Parameter::query()->find($parameter->id);
        $this->assertEquals($parameter->id, $updatedParameter->id);
        $this->assertEquals($data['title'], $updatedParameter->title);
        $this->assertEquals($data['filter_type'], $updatedParameter->filter_type);
        $response->assertJsonFragment(['id' => $updatedParameter->id]);
        $response->assertJsonFragment(['title' => $updatedParameter->title]);
        $response->assertJsonFragment(['filter_type' => $updatedParameter->filter_type]);
    }

    public function test_a_parameter_cannot_be_updated_by_guest(): void
    {
        $parameter = Parameter::factory()->create();
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->patch($this->getUpdateUri($parameter->id), $data);
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_parameter_cannot_be_updated_by_user(): void
    {
        $parameter = Parameter::factory()->create();
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($parameter->id), $data);
        $response->assertForbidden();
    }

    public function test_a_parameter_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $parameter = Parameter::factory()->create();
        $data = [
            'title'        => 'Test parameter',
            'filter_type'  => ParameterFilterTypeEnum::INTEGER->value,
            'label'        => 'test_label',
            'is_show_card' => 1,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($parameter->id), $data);
        $response->assertOk();
        $updatedParameter = Parameter::query()->find($parameter->id);
        $this->assertEquals($parameter->id, $updatedParameter->id);
        $this->assertEquals($data['title'], $updatedParameter->title);
        $this->assertEquals($data['filter_type'], $updatedParameter->filter_type);
        $this->assertEquals($data['label'], $updatedParameter->label);
        $this->assertEquals($data['is_show_card'], $updatedParameter->is_show_card);
        $response->assertJsonFragment(['id' => $updatedParameter->id]);
        $response->assertJsonFragment(['title' => $updatedParameter->title]);
        $response->assertJsonFragment(['filter_type' => $updatedParameter->filter_type]);
        $response->assertJsonFragment(['label' => $updatedParameter->label]);
        $response->assertJsonFragment(['is_show_card' => $updatedParameter->is_show_card]);
    }

    public function test_a_parameter_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $parameter = Parameter::factory()->create([
            'title'        => 'Test parameter',
            'filter_type'  => ParameterFilterTypeEnum::INTEGER->value,
            'label'        => 'test_label',
            'is_show_card' => 1,
        ]);
        $this->assertNotEmpty($parameter->label);
        $this->assertNotEmpty($parameter->is_show_card);
        $data = [
            'title'        => $parameter->title,
            'filter_type'  => $parameter->filter_type,
            'label'        => null,
            'is_show_card' => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($parameter->id), $data);
        $response->assertOk();
        $updatedParameter = Parameter::query()->find($parameter->id);
        $this->assertEquals($parameter->id, $updatedParameter->id);
        $this->assertEmpty($updatedParameter->label);
        $this->assertEmpty($updatedParameter->is_show_card);
        $response->assertJsonFragment(['id' => $updatedParameter->id]);
        $response->assertJsonFragment(['label' => null]);
        $response->assertJsonFragment(['is_show_card' => 0]);
    }

    public function test_a_parameter_with_empty_data_cannot_be_updated(): void
    {
        $parameter = Parameter::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($parameter->id));
        $response->assertRedirectBackWithErrors(['title', 'filter_type']);
        $response->assertInvalid('title');
        $response->assertInvalid('filter_type');
    }

    public function test_a_parameter_with_empty_title_cannot_be_updated(): void
    {
        $parameter = Parameter::factory()->create();
        $data = [
            'title'       => '',
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($parameter->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_parameter_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $parameter = Parameter::factory()->create();
        $data = [
            'title'       => 123,
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($parameter->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_parameter_with_empty_filter_type_cannot_be_updated(): void
    {
        $parameter = Parameter::factory()->create();
        $data = [
            'title'       => $parameter->title,
            'filter_type' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($parameter->id), $data);
        $response->assertRedirectBackWithErrors('filter_type');
        $response->assertInvalid('filter_type');
    }

    public function test_a_parameter_with_invalid_type_of_filter_type_cannot_be_updated(): void
    {
        $parameter = Parameter::factory()->create();
        $data = [
            'title'       => $parameter->title,
            'filter_type' => 'test_filter_type',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($parameter->id), $data);
        $response->assertRedirectBackWithErrors('filter_type');
        $response->assertInvalid('filter_type');
    }

    public function test_a_parameter_with_invalid_type_of_label_cannot_be_updated(): void
    {
        $parameter = Parameter::factory()->create();
        $data = [
            'title'       => $parameter->title,
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
            'label'       => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($parameter->id), $data);
        $response->assertRedirectBackWithErrors('label');
        $response->assertInvalid('label');
    }

    public function test_a_parameter_with_invalid_type_of_is_show_card_cannot_be_updated(): void
    {
        $parameter = Parameter::factory()->create();
        $data = [
            'title'        => $parameter->title,
            'filter_type'  => ParameterFilterTypeEnum::INTEGER->value,
            'is_show_card' => 'test_is_show_card',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($parameter->id), $data);
        $response->assertRedirectBackWithErrors('is_show_card');
        $response->assertInvalid('is_show_card');
    }

    public function test_a_parameter_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_parameter_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title'       => 'Test parameter',
            'filter_type' => ParameterFilterTypeEnum::INTEGER->value,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_parameter_can_be_deleted_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $parameter = Parameter::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($parameter->id));
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 0);
        $response->assertJsonFragment(['status' => self::STATUS_SUCCESS_PHRASE]);
    }

    public function test_a_parameter_cannot_be_deleted_by_guest(): void
    {
        $parameter = Parameter::factory()->create();
        $response = $this->delete($this->getDeleteUri($parameter->id));
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_parameter_cannot_be_deleted_by_user(): void
    {
        $parameter = Parameter::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDeleteUri($parameter->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_parameter_with_relation_to_the_product_cannot_be_deleted(): void
    {
        $parameter = Parameter::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        $product->parameters()->attach($parameter->id, [
            'value' => 'Test value',
        ]);
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri($parameter->id));
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $this->assertDatabaseCount(ProductTest::DATABASE, 1);
    }

    public function test_a_parameter_with_invalid_type_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri('test'));
        $response->assertNotFound();
    }

    public function test_a_parameter_with_invalid_value_of_id_cannot_be_deleted(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDeleteUri(10));
        $response->assertNotFound();
    }
}
