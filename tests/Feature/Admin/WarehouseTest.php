<?php

namespace Tests\Feature\Admin;

use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class WarehouseTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    public const string DATABASE = 'warehouses';
    protected const string INDEX_URI = '/admin/warehouses';
    protected const string CREATE_URI = '/admin/warehouses/create';
    protected const string STORE_URI = '/admin/warehouses';
    protected const string EDIT_URI_TEMPLATE = '/admin/warehouses/{id}/edit';
    protected const string SHOW_URI_TEMPLATE = '/admin/warehouses/{id}';
    protected const string UPDATE_URI_TEMPLATE = '/admin/warehouses/{id}';
    protected const string DESTROY_URI_TEMPLATE = '/admin/warehouses/{id}';

    public function test_a_warehouse_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $parentWarehouse = Warehouse::factory()->create([
            'title' => 'Parent warehouse',
        ]);
        Warehouse::factory(10)->create([
            'parent_id' => $parentWarehouse->id,
        ]);
        $warehouses = Warehouse::all();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertSeeHtml($warehouses->pluck('id')->toArray());
        $response->assertSeeHtml($warehouses->pluck('title')->toArray());
        $response->assertSeeHtml($warehouses->pluck('uuid')->toArray());
        $response->assertSeeHtml($warehouses->pluck('region')->toArray());
        $response->assertSeeHtml($warehouses->pluck('city')->toArray());
        $response->assertSeeHtml($warehouses->pluck('parent_id')->toArray());
    }

    public function test_a_warehouse_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_warehouse_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertForbidden();
    }

    public function test_a_warehouse_create_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertOk();
    }

    public function test_a_warehouse_create_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_warehouse_create_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertForbidden();
    }

    public function test_a_warehouse_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $warehouse = Warehouse::query()->first();
        $this->assertEquals($data['title'], $warehouse->title);
        $this->assertEquals($data['uuid'], $warehouse->uuid);
        $this->assertEquals($data['region'], $warehouse->region);
        $this->assertEquals($data['city'], $warehouse->city);
        $this->assertEquals($data['address'], $warehouse->address);
        $response->assertJsonFragment(['id' => $warehouse->id]);
        $response->assertJsonFragment(['title' => $warehouse->title]);
        $response->assertJsonFragment(['uuid' => $warehouse->uuid]);
        $response->assertJsonFragment(['region' => $warehouse->region]);
        $response->assertJsonFragment(['city' => $warehouse->city]);
        $response->assertJsonFragment(['address' => $warehouse->address]);
    }

    public function test_a_warehouse_cannot_be_stored_by_guest(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_cannot_be_stored_by_user(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        Warehouse::factory()->create([
            'title' => 'Parent warehouse',
        ]);
        $data = [
            'title'       => 'Test warehouse',
            'uuid'        => 'test_uuid',
            'region'      => 'Test region',
            'city'        => 'Test city',
            'address'     => 'Test address',
            'latitude'    => 55,
            'longitude'   => 37,
            'phone'       => '+70001234567',
            'comment'     => 'Test comment',
            'parent_id'   => 1,
            'parent_term' => 5,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 2);
        $warehouse = Warehouse::query()->find(2);
        $this->assertEquals($data['title'], $warehouse->title);
        $this->assertEquals($data['uuid'], $warehouse->uuid);
        $this->assertEquals($data['region'], $warehouse->region);
        $this->assertEquals($data['city'], $warehouse->city);
        $this->assertEquals($data['address'], $warehouse->address);
        $this->assertEquals($data['latitude'], $warehouse->latitude);
        $this->assertEquals($data['longitude'], $warehouse->longitude);
        $this->assertEquals($data['phone'], $warehouse->phone);
        $this->assertEquals($data['comment'], $warehouse->comment);
        $this->assertEquals($data['parent_id'], $warehouse->parent_id);
        $this->assertEquals($data['parent_term'], $warehouse->parent_term);
        $response->assertJsonFragment(['id' => $warehouse->id]);
        $response->assertJsonFragment(['title' => $warehouse->title]);
        $response->assertJsonFragment(['uuid' => $warehouse->uuid]);
        $response->assertJsonFragment(['region' => $warehouse->region]);
        $response->assertJsonFragment(['city' => $warehouse->city]);
        $response->assertJsonFragment(['address' => $warehouse->address]);
        $response->assertJsonFragment(['latitude' => $warehouse->latitude]);
        $response->assertJsonFragment(['longitude' => $warehouse->longitude]);
        $response->assertJsonFragment(['phone' => $warehouse->phone]);
        $response->assertJsonFragment(['comment' => $warehouse->comment]);
        $response->assertJsonFragment(['parent_id' => $warehouse->parent_id]);
        $response->assertJsonFragment(['parent_term' => $warehouse->parent_term]);
    }

    public function test_a_warehouse_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors([
            'title',
            'uuid',
            'region',
            'city',
            'address',
        ]);
        $response->assertInvalid('title');
        $response->assertInvalid('uuid');
        $response->assertInvalid('region');
        $response->assertInvalid('city');
        $response->assertInvalid('address');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_empty_title_cannot_be_stored(): void
    {
        $data = [
            'title'   => '',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_type_of_title_cannot_be_stored(): void
    {
        $data = [
            'title'   => 123,
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_empty_uuid_cannot_be_stored(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => '',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('uuid');
        $response->assertInvalid('uuid');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_type_of_uuid_cannot_be_stored(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 123,
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('uuid');
        $response->assertInvalid('uuid');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_value_of_uuid_cannot_be_stored(): void
    {
        Warehouse::factory()->create(['uuid' => 'test_uuid']);
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('uuid');
        $response->assertInvalid('uuid');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_warehouse_with_empty_region_cannot_be_stored(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => '',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('region');
        $response->assertInvalid('region');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_type_of_region_cannot_be_stored(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 123,
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('region');
        $response->assertInvalid('region');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_empty_city_cannot_be_stored(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => '',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('city');
        $response->assertInvalid('city');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_type_of_city_cannot_be_stored(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 123,
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('city');
        $response->assertInvalid('city');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_empty_address_cannot_be_stored(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('address');
        $response->assertInvalid('address');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_type_of_address_cannot_be_stored(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('address');
        $response->assertInvalid('address');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_type_of_latitude_cannot_be_stored(): void
    {
        $data = [
            'title'    => 'Test warehouse',
            'uuid'     => 'test_uuid',
            'region'   => 'Test region',
            'city'     => 'Test city',
            'address'  => 'Test address',
            'latitude' => 'test',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('latitude');
        $response->assertInvalid('latitude');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_value_of_latitude_cannot_be_stored(): void
    {
        $data = [
            'title'    => 'Test warehouse',
            'uuid'     => 'test_uuid',
            'region'   => 'Test region',
            'city'     => 'Test city',
            'address'  => 'Test address',
            'latitude' => -1000,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('latitude');
        $response->assertInvalid('latitude');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_type_of_longitude_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test warehouse',
            'uuid'      => 'test_uuid',
            'region'    => 'Test region',
            'city'      => 'Test city',
            'address'   => 'Test address',
            'longitude' => 'test',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('longitude');
        $response->assertInvalid('longitude');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_value_of_longitude_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test warehouse',
            'uuid'      => 'test_uuid',
            'region'    => 'Test region',
            'city'      => 'Test city',
            'address'   => 'Test address',
            'longitude' => -1000,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('longitude');
        $response->assertInvalid('longitude');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_type_of_phone_cannot_be_stored(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
            'phone'   => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('phone');
        $response->assertInvalid('phone');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_type_of_parent_id_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test warehouse',
            'uuid'      => 'test_uuid',
            'region'    => 'Test region',
            'city'      => 'Test city',
            'address'   => 'Test address',
            'parent_id' => 'test',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_value_of_parent_id_cannot_be_stored(): void
    {
        $data = [
            'title'     => 'Test warehouse',
            'uuid'      => 'test_uuid',
            'region'    => 'Test region',
            'city'      => 'Test city',
            'address'   => 'Test address',
            'parent_id' => 10,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_with_invalid_type_of_parent_term_cannot_be_stored(): void
    {
        $data = [
            'title'       => 'Test warehouse',
            'uuid'        => 'test_uuid',
            'region'      => 'Test region',
            'city'        => 'Test city',
            'address'     => 'Test address',
            'parent_term' => 'test',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('parent_term');
        $response->assertInvalid('parent_term');
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_warehouse_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $parentWarehouse = Warehouse::factory()->create([
            'title' => 'Parent warehouse',
        ]);
        $warehouse = Warehouse::factory()->create([
            'parent_id' => $parentWarehouse->id,
        ]);
        $response = $this->actingAsAdmin()->get($this->getShowUri($warehouse->id));
        $response->assertOk();
        $response->assertSeeHtml($warehouse->id);
        $response->assertSeeHtml($warehouse->title);
        $response->assertSeeHtml($warehouse->uuid);
        $response->assertSeeHtml($warehouse->region);
        $response->assertSeeHtml($warehouse->city);
        $response->assertSeeHtml($warehouse->address);
        $response->assertSeeHtml($warehouse->latitude);
        $response->assertSeeHtml($warehouse->longitude);
        $response->assertSeeHtml($warehouse->phone);
        $response->assertSeeHtml($warehouse->comment);
        $response->assertSeeHtml($warehouse->parent_id);
        $response->assertSeeHtml($warehouse->parent_term);
    }

    public function test_a_warehouse_show_cannot_be_viewed_by_guest(): void
    {
        $warehouse = Warehouse::factory()->create();
        $response = $this->get($this->getShowUri($warehouse->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_warehouse_show_cannot_be_viewed_by_user(): void
    {
        $warehouse = Warehouse::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($warehouse->id));
        $response->assertForbidden();
    }

    public function test_a_warehouse_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_warehouse_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }

    public function test_a_warehouse_edit_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $parentWarehouse = Warehouse::factory()->create([
            'title' => 'Parent warehouse',
        ]);
        $warehouse = Warehouse::factory()->create([
            'parent_id' => $parentWarehouse->id,
        ]);
        $response = $this->actingAsAdmin()->get($this->getEditUri($warehouse->id));
        $response->assertOk();
        $response->assertSeeHtml($warehouse->title);
        $response->assertSeeHtml($warehouse->uuid);
        $response->assertSeeHtml($warehouse->region);
        $response->assertSeeHtml($warehouse->city);
        $response->assertSeeHtml($warehouse->address);
        $response->assertSeeHtml($warehouse->latitude);
        $response->assertSeeHtml($warehouse->longitude);
        $response->assertSeeHtml($warehouse->phone);
        $response->assertSeeHtml($warehouse->comment);
        $response->assertSeeHtml($warehouse->parent_id);
        $response->assertSeeHtml($warehouse->parent_term);
    }

    public function test_a_warehouse_edit_cannot_be_viewed_by_guest(): void
    {
        $warehouse = Warehouse::factory()->create();
        $response = $this->get($this->getEditUri($warehouse->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_warehouse_edit_cannot_be_viewed_by_user(): void
    {
        $warehouse = Warehouse::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($warehouse->id));
        $response->assertForbidden();
    }

    public function test_a_warehouse_edit_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_warehouse_edit_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }

    public function test_a_warehouse_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertOk();
        $updatedWarehouse = Warehouse::query()->find($warehouse->id);
        $this->assertEquals($data['title'], $updatedWarehouse->title);
        $this->assertEquals($data['uuid'], $updatedWarehouse->uuid);
        $this->assertEquals($data['region'], $updatedWarehouse->region);
        $this->assertEquals($data['city'], $updatedWarehouse->city);
        $this->assertEquals($data['address'], $updatedWarehouse->address);
        $response->assertJsonFragment(['id' => $updatedWarehouse->id]);
        $response->assertJsonFragment(['title' => $updatedWarehouse->title]);
        $response->assertJsonFragment(['uuid' => $updatedWarehouse->uuid]);
        $response->assertJsonFragment(['region' => $updatedWarehouse->region]);
        $response->assertJsonFragment(['city' => $updatedWarehouse->city]);
        $response->assertJsonFragment(['address' => $updatedWarehouse->address]);
    }

    public function test_a_warehouse_cannot_be_updated_by_guest(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_warehouse_cannot_be_updated_by_user(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertForbidden();
    }

    public function test_a_warehouse_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Warehouse::factory(2)->create();
        $warehouse = Warehouse::factory()->create([
            'title'     => 'Test warehouse before update',
            'parent_id' => 1,
        ]);
        $data = [
            'title'       => 'Test warehouse after update',
            'uuid'        => 'test_uuid',
            'region'      => 'Test region',
            'city'        => 'Test city',
            'address'     => 'Test address',
            'latitude'    => 55,
            'longitude'   => 37,
            'phone'       => '+70001234567',
            'comment'     => 'Test comment',
            'parent_id'   => 2,
            'parent_term' => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertOk();
        $updatedWarehouse = Warehouse::query()->find($warehouse->id);
        $this->assertEquals($data['title'], $updatedWarehouse->title);
        $this->assertEquals($data['uuid'], $updatedWarehouse->uuid);
        $this->assertEquals($data['region'], $updatedWarehouse->region);
        $this->assertEquals($data['city'], $updatedWarehouse->city);
        $this->assertEquals($data['address'], $updatedWarehouse->address);
        $this->assertEquals($data['latitude'], $updatedWarehouse->latitude);
        $this->assertEquals($data['longitude'], $updatedWarehouse->longitude);
        $this->assertEquals($data['phone'], $updatedWarehouse->phone);
        $this->assertEquals($data['comment'], $updatedWarehouse->comment);
        $this->assertEquals($data['parent_id'], $updatedWarehouse->parent_id);
        $this->assertEquals($data['parent_term'], $updatedWarehouse->parent_term);
        $response->assertJsonFragment(['id' => $updatedWarehouse->id]);
        $response->assertJsonFragment(['title' => $updatedWarehouse->title]);
        $response->assertJsonFragment(['uuid' => $updatedWarehouse->uuid]);
        $response->assertJsonFragment(['region' => $updatedWarehouse->region]);
        $response->assertJsonFragment(['city' => $updatedWarehouse->city]);
        $response->assertJsonFragment(['address' => $updatedWarehouse->address]);
        $response->assertJsonFragment(['latitude' => $updatedWarehouse->latitude]);
        $response->assertJsonFragment(['longitude' => $updatedWarehouse->longitude]);
        $response->assertJsonFragment(['phone' => $updatedWarehouse->phone]);
        $response->assertJsonFragment(['comment' => $updatedWarehouse->comment]);
        $response->assertJsonFragment(['parent_id' => $updatedWarehouse->parent_id]);
        $response->assertJsonFragment(['parent_term' => $updatedWarehouse->parent_term]);
    }

    public function test_a_warehouse_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        Warehouse::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $this->assertNotEmpty($warehouse->latitude);
        $this->assertNotEmpty($warehouse->longitude);
        $this->assertNotEmpty($warehouse->phone);
        $this->assertNotEmpty($warehouse->comment);
        $data = [
            'title'       => $warehouse->title,
            'uuid'        => $warehouse->uuid,
            'region'      => $warehouse->region,
            'city'        => $warehouse->city,
            'address'     => $warehouse->address,
            'latitude'    => null,
            'longitude'   => null,
            'phone'       => null,
            'comment'     => null,
            'parent_id'   => null,
            'parent_term' => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertOk();
        $updatedWarehouse = Warehouse::query()->find($warehouse->id);
        $this->assertEquals($warehouse->id, $updatedWarehouse->id);
        $this->assertEmpty($updatedWarehouse->latitude);
        $this->assertEmpty($updatedWarehouse->longitude);
        $this->assertEmpty($updatedWarehouse->phone);
        $this->assertEmpty($updatedWarehouse->comment);
        $this->assertEmpty($updatedWarehouse->parent_id);
        $this->assertEmpty($updatedWarehouse->parent_term);
        $response->assertJsonFragment(['id' => $updatedWarehouse->id]);
        $response->assertJsonFragment(['latitude' => null]);
        $response->assertJsonFragment(['longitude' => null]);
        $response->assertJsonFragment(['phone' => null]);
        $response->assertJsonFragment(['comment' => null]);
        $response->assertJsonFragment(['parent_id' => null]);
        $response->assertJsonFragment(['parent_term' => 0]);
    }

    public function test_a_warehouse_with_empty_data_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id));
        $response->assertRedirectBackWithErrors([
            'title',
            'uuid',
            'region',
            'city',
            'address',
        ]);
        $response->assertInvalid('title');
        $response->assertInvalid('uuid');
        $response->assertInvalid('region');
        $response->assertInvalid('city');
        $response->assertInvalid('address');
    }

    public function test_a_warehouse_with_empty_title_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => '',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_warehouse_with_invalid_type_of_title_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 123,
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('title');
        $response->assertInvalid('title');
    }

    public function test_a_warehouse_with_empty_uuid_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => '',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('uuid');
        $response->assertInvalid('uuid');
    }

    public function test_a_warehouse_with_invalid_type_of_uuid_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 123,
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('uuid');
        $response->assertInvalid('uuid');
    }

    public function test_a_warehouse_with_invalid_value_of_uuid_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        Warehouse::factory()->create(['uuid' => 'test_uuid']);
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('uuid');
        $response->assertInvalid('uuid');
    }

    public function test_a_warehouse_with_empty_region_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => '',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('region');
        $response->assertInvalid('region');
    }

    public function test_a_warehouse_with_invalid_type_of_region_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 123,
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('region');
        $response->assertInvalid('region');
    }

    public function test_a_warehouse_with_empty_city_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => '',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('city');
        $response->assertInvalid('city');
    }

    public function test_a_warehouse_with_invalid_type_of_city_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 123,
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('city');
        $response->assertInvalid('city');
    }

    public function test_a_warehouse_with_empty_address_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('address');
        $response->assertInvalid('address');
    }

    public function test_a_warehouse_with_invalid_type_of_address_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('address');
        $response->assertInvalid('address');
    }

    public function test_a_warehouse_with_invalid_type_of_latitude_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'    => 'Test warehouse',
            'uuid'     => 'test_uuid',
            'region'   => 'Test region',
            'city'     => 'Test city',
            'address'  => 'Test address',
            'latitude' => 'test',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('latitude');
        $response->assertInvalid('latitude');
    }

    public function test_a_warehouse_with_invalid_value_of_latitude_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'    => 'Test warehouse',
            'uuid'     => 'test_uuid',
            'region'   => 'Test region',
            'city'     => 'Test city',
            'address'  => 'Test address',
            'latitude' => -1000,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('latitude');
        $response->assertInvalid('latitude');
    }

    public function test_a_warehouse_with_invalid_type_of_longitude_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'     => 'Test warehouse',
            'uuid'      => 'test_uuid',
            'region'    => 'Test region',
            'city'      => 'Test city',
            'address'   => 'Test address',
            'longitude' => 'test',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('longitude');
        $response->assertInvalid('longitude');
    }

    public function test_a_warehouse_with_invalid_value_of_longitude_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'     => 'Test warehouse',
            'uuid'      => 'test_uuid',
            'region'    => 'Test region',
            'city'      => 'Test city',
            'address'   => 'Test address',
            'longitude' => -1000,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('longitude');
        $response->assertInvalid('longitude');
    }

    public function test_a_warehouse_with_invalid_type_of_phone_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
            'phone'   => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('phone');
        $response->assertInvalid('phone');
    }

    public function test_a_warehouse_with_invalid_type_of_comment_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
            'comment' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('comment');
        $response->assertInvalid('comment');
    }

    public function test_a_warehouse_with_invalid_type_of_parent_id_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'     => 'Test warehouse',
            'uuid'      => 'test_uuid',
            'region'    => 'Test region',
            'city'      => 'Test city',
            'address'   => 'Test address',
            'parent_id' => 'test',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_warehouse_with_invalid_value_of_parent_id_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'     => 'Test warehouse',
            'uuid'      => 'test_uuid',
            'region'    => 'Test region',
            'city'      => 'Test city',
            'address'   => 'Test address',
            'parent_id' => 10,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('parent_id');
        $response->assertInvalid('parent_id');
    }

    public function test_a_warehouse_with_invalid_type_of_parent_term_cannot_be_updated(): void
    {
        $warehouse = Warehouse::factory()->create();
        $data = [
            'title'       => 'Test warehouse',
            'uuid'        => 'test_uuid',
            'region'      => 'Test region',
            'city'        => 'Test city',
            'address'     => 'Test address',
            'parent_term' => 'test',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($warehouse->id), $data);
        $response->assertRedirectBackWithErrors('parent_term');
        $response->assertInvalid('parent_term');
    }

    public function test_a_warehouse_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_warehouse_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'title'   => 'Test warehouse',
            'uuid'    => 'test_uuid',
            'region'  => 'Test region',
            'city'    => 'Test city',
            'address' => 'Test address',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_warehouse_can_be_destroyed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $warehouse = Warehouse::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri($warehouse->id));
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 0);
        $response->assertJsonFragment(['status' => self::STATUS_SUCCESS_PHRASE]);
    }

    public function test_a_warehouse_cannot_be_destroyed_by_guest(): void
    {
        $warehouse = Warehouse::factory()->create();
        $response = $this->delete($this->getDestroyUri($warehouse->id));
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_warehouse_cannot_be_destroyed_by_user(): void
    {
        $warehouse = Warehouse::factory()->create();
        $response = $this->actingAsUser()->delete($this->getDestroyUri($warehouse->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_warehouse_with_relation_to_the_parent_cannot_be_destroyed(): void
    {
        $warehouse = Warehouse::factory()->create();
        Warehouse::factory()->create(['parent_id' => $warehouse->id]);
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri($warehouse->id));
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_warehouse_with_invalid_type_of_id_cannot_be_destroyed(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri('test'));
        $response->assertNotFound();
    }

    public function test_a_warehouse_with_invalid_value_of_id_cannot_be_destroyed(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri(10));
        $response->assertNotFound();
    }
}
