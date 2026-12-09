<?php

namespace Tests\Feature\Admin;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Tests\Traits\EntityTrait;

class UserTest extends TestCase
{
    use EntityTrait;
    use RefreshDatabase;
    public const string DATABASE = 'users';
    public const string ROLE_USER_DATABASE = 'role_user';
    protected const string INDEX_URI = '/admin/users';
    protected const string CREATE_URI = '/admin/users/create';
    protected const string STORE_URI = '/admin/users';
    protected const string EDIT_URI_TEMPLATE = '/admin/users/{id}/edit';
    protected const string SHOW_URI_TEMPLATE = '/admin/users/{id}';
    protected const string UPDATE_URI_TEMPLATE = '/admin/users/{id}';
    protected const string DESTROY_URI_TEMPLATE = '/admin/users/{id}';

    public function test_a_user_index_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        User::factory(9)->create();
        $users = User::all();
        $response = $this->actingAsAdmin()->get($this->getIndexUri());
        $response->assertOk();
        $response->assertSeeHtml($users->pluck('id')->toArray());
        $response->assertSeeHtml($users->pluck('name')->toArray());
        $response->assertSeeHtml($users->pluck('email')->toArray());
        $response->assertSeeHtml($users->pluck('phone')->toArray());
    }

    public function test_a_user_index_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getIndexUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_user_index_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getIndexUri());
        $response->assertForbidden();
    }

    public function test_a_user_create_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $response = $this->actingAsAdmin()->get($this->getCreateUri());
        $response->assertOk();
    }

    public function test_a_user_create_cannot_be_viewed_by_guest(): void
    {
        $response = $this->get($this->getCreateUri());
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_user_create_cannot_be_viewed_by_user(): void
    {
        $response = $this->actingAsUser()->get($this->getCreateUri());
        $response->assertForbidden();
    }

    public function test_a_user_can_be_stored_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 2);
        $user = User::query()->find(2);
        $this->assertEquals($data['user']['name'], $user->name);
        $this->assertEquals($data['user']['email'], $user->email);
        $this->assertTrue(Hash::check($data['user']['password'], $user->password));
        $response->assertJsonFragment(['id' => $user->id]);
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['email' => $user->email]);
    }

    public function test_a_user_cannot_be_stored_by_guest(): void
    {
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
        ];
        $response = $this->post($this->getStoreUri(), $data);
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 0);
    }

    public function test_a_user_cannot_be_stored_by_user(): void
    {
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
        ];
        $response = $this->actingAsUser()->post($this->getStoreUri(), $data);
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_full_data_can_be_stored(): void
    {
        $this->withoutExceptionHandling();
        $role = Role::factory()->create();
        $data = [
            'user'     => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'phone'                 => '+70001234567',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
            'role_ids' => [
                $role->id,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 2);
        $user = User::query()->find(2);
        $this->assertEquals($data['user']['name'], $user->name);
        $this->assertEquals($data['user']['email'], $user->email);
        $this->assertEquals($data['user']['phone'], $user->phone);
        $this->assertTrue(Hash::check($data['user']['password'], $user->password));
        $response->assertJsonFragment(['id' => $user->id]);
        $response->assertJsonFragment(['name' => $user->name]);
        $response->assertJsonFragment(['email' => $user->email]);
        $response->assertJsonFragment(['phone' => $user->phone]);
        foreach ($user->roles as $key => $userRole) {
            $this->assertEquals($data['role_ids'][$key], $userRole->id);
            $response->assertJsonFragment([$userRole->id]);
        }
    }

    public function test_a_user_with_empty_data_cannot_be_stored(): void
    {
        $response = $this->actingAsAdmin()->post($this->getStoreUri());
        $response->assertRedirectBackWithErrors([
            'user',
            'user.name',
            'user.email',
            'user.password',
        ]);
        $response->assertInvalid('user');
        $response->assertInvalid('user.name');
        $response->assertInvalid('user.email');
        $response->assertInvalid('user.password');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_empty_user_cannot_be_stored(): void
    {
        $data = [
            'user' => '',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user');
        $response->assertInvalid('user');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_user_cannot_be_stored(): void
    {
        $data = [
            'user' => 123,
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user');
        $response->assertInvalid('user');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_empty_name_cannot_be_stored(): void
    {
        $data = [
            'user' => [
                'name'                  => '',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.name');
        $response->assertInvalid('user.name');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_name_cannot_be_stored(): void
    {
        $data = [
            'user' => [
                'name'                  => 123,
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.name');
        $response->assertInvalid('user.name');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_empty_email_cannot_be_stored(): void
    {
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => '',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.email');
        $response->assertInvalid('user.email');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_email_cannot_be_stored(): void
    {
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 123,
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.email');
        $response->assertInvalid('user.email');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_value_format_of_email_cannot_be_stored(): void
    {
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.email');
        $response->assertInvalid('user.email');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_value_unique_of_email_cannot_be_stored(): void
    {
        User::factory()->create(['email' => 'test_email@test.ru']);
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.email');
        $response->assertInvalid('user.email');
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_user_with_empty_password_cannot_be_stored(): void
    {
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => '',
                'password_confirmation' => '',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.password');
        $response->assertInvalid('user.password');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_password_cannot_be_stored(): void
    {
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 123123123,
                'password_confirmation' => 123123123,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.password');
        $response->assertInvalid('user.password');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_value_length_of_password_cannot_be_stored(): void
    {
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test',
                'password_confirmation' => 'test',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.password');
        $response->assertInvalid('user.password');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_value_confirmation_of_password_cannot_be_stored(): void
    {
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.password');
        $response->assertInvalid('user.password');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_phone_cannot_be_stored(): void
    {
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'phone'                 => ['test'],
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.phone');
        $response->assertInvalid('user.phone');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_value_of_phone_cannot_be_stored(): void
    {
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'phone'                 => 'test_phone',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('user.phone');
        $response->assertInvalid('user.phone');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_role_ids_cannot_be_stored(): void
    {
        $data = [
            'user'     => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
            'role_ids' => 'test_role_ids',
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('role_ids');
        $response->assertInvalid('role_ids');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_empty_role_id_cannot_be_stored(): void
    {
        $data = [
            'user'    => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
            'role_ids' => [
                '',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors('role_ids.0');
        $response->assertInvalid('role_ids.0');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_type_of_role_id_cannot_be_stored(): void
    {
        $data = [
            'user'     => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
            'role_ids' => [
                'test_role_id',
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'role_ids.0',
        ]);
        $response->assertInvalid('role_ids.0');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_invalid_value_of_role_id_cannot_be_stored(): void
    {
        $data = [
            'user'     => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
            'role_ids' => [
                10,
            ],
        ];
        $response = $this->actingAsAdmin()->post($this->getStoreUri(), $data);
        $response->assertRedirectBackWithErrors([
            'role_ids.0',
        ]);
        $response->assertInvalid('role_ids.0');
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_show_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $roles = Role::factory(2)->create();
        $roleIds = $roles->pluck('id')->toArray();
        $user->roles()->attach($roleIds);
        $response = $this->actingAsAdmin()->get($this->getShowUri($user->id));
        $response->assertOk();
        $response->assertSeeHtml($user->id);
        $response->assertSeeHtml($user->name);
        $response->assertSeeHtml($user->email);
        $response->assertSeeHtml($user->phone);
        $response->assertSeeHtml($user->roles->pluck('title')->toArray());
    }

    public function test_a_user_show_cannot_be_viewed_by_guest(): void
    {
        $user = User::factory()->create();
        $response = $this->get($this->getShowUri($user->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_user_show_cannot_be_viewed_by_user(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAsUser()->get($this->getShowUri($user->id));
        $response->assertForbidden();
    }

    public function test_a_user_show_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri('test'));
        $response->assertNotFound();
    }

    public function test_a_user_show_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getShowUri(10));
        $response->assertNotFound();
    }

    public function test_a_user_edit_can_be_viewed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $roles = Role::factory(2)->create();
        $roleIds = $roles->pluck('id')->toArray();
        $user->roles()->attach($roleIds);
        $response = $this->actingAsAdmin()->get($this->getEditUri($user->id));
        $response->assertOk();
        $response->assertSeeHtml($user->name);
        $response->assertSeeHtml($user->email);
        $response->assertSeeHtml($user->phone);
        $response->assertSeeHtml($user->roles->pluck('title')->toArray());
    }

    public function test_a_user_edit_cannot_be_viewed_by_guest(): void
    {
        $user = User::factory()->create();
        $response = $this->get($this->getEditUri($user->id));
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_user_edit_cannot_be_viewed_by_user(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAsUser()->get($this->getEditUri($user->id));
        $response->assertForbidden();
    }

    public function test_a_user_edit_with_invalid_type_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri('test'));
        $response->assertNotFound();
    }

    public function test_a_user_edit_with_invalid_value_of_id_cannot_be_viewed(): void
    {
        $response = $this->actingAsAdmin()->get($this->getEditUri(10));
        $response->assertNotFound();
    }

    public function test_a_user_can_be_updated_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertOk();
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($data['user']['name'], $updatedUser->name);
        $this->assertEquals($data['user']['email'], $updatedUser->email);
        $response->assertJsonFragment(['id' => $updatedUser->id]);
        $response->assertJsonFragment(['name' => $updatedUser->name]);
        $response->assertJsonFragment(['email' => $updatedUser->email]);
    }

    public function test_a_user_cannot_be_updated_by_guest(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
            ],
        ];
        $response = $this->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirect($this->getLoginUri());
    }

    public function test_a_user_cannot_be_updated_by_user(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
            ],
        ];
        $response = $this->actingAsUser()->patch($this->getUpdateUri($user->id), $data);
        $response->assertForbidden();
    }

    public function test_a_user_with_full_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $role = Role::factory()->create();
        $role2 = Role::factory()->create();
        $user = User::factory()->create();
        $data = [
            'user'    => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'phone'                 => '+70001234567',
                'password'              => 'test_password',
                'password_confirmation' => 'test_password',
            ],
            'role_ids' => [
                $role->id,
                $role2->id,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertOk();
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($data['user']['name'], $updatedUser->name);
        $this->assertEquals($data['user']['email'], $updatedUser->email);
        $this->assertEquals($data['user']['phone'], $updatedUser->phone);
        $this->assertTrue(Hash::check($data['user']['password'], $updatedUser->password));
        $response->assertJsonFragment(['id' => $updatedUser->id]);
        $response->assertJsonFragment(['name' => $updatedUser->name]);
        $response->assertJsonFragment(['email' => $updatedUser->email]);
        $response->assertJsonFragment(['phone' => $updatedUser->phone]);
        foreach ($updatedUser->roles as $key => $userRole) {
            $this->assertEquals($data['role_ids'][$key], $userRole->id);
            $response->assertJsonFragment([$userRole->id]);
        }
    }

    public function test_a_user_with_clear_data_can_be_updated(): void
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $roles = Role::factory(2)->create();
        $roleIds = $roles->pluck('id')->toArray();
        $user->roles()->attach($roleIds);
        $this->assertNotEmpty($user->phone);
        $this->assertNotEmpty($user->roles);
        $data = [
            'user'     => [
                'name'     => $user->name,
                'email'    => $user->email,
                'phone'    => null,
                'password' => null,
            ],
            'role_ids' => null,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertOk();
        $updatedUser = User::query()->find($user->id);
        $this->assertEquals($user->id, $updatedUser->id);
        $this->assertEquals($user->password, $updatedUser->password);
        $this->assertEmpty($updatedUser->phone);
        $this->assertEmpty($updatedUser->roles);
        $response->assertJsonFragment(['role_ids' => []]);
    }

    public function test_a_user_with_empty_data_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id));
        $response->assertRedirectBackWithErrors([
            'user',
            'user.name',
            'user.email',
        ]);
        $response->assertInvalid('user');
        $response->assertInvalid('user.name');
        $response->assertInvalid('user.email');
    }

    public function test_a_user_with_empty_user_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => '',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user');
        $response->assertInvalid('user');
    }

    public function test_a_user_with_invalid_type_of_user_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => 123,
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user');
        $response->assertInvalid('user');
    }

    public function test_a_user_with_empty_name_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'  => '',
                'email' => 'test_email@test.ru',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user.name');
        $response->assertInvalid('user.name');
    }

    public function test_a_user_with_invalid_type_of_name_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'  => 123,
                'email' => 'test_email@test.ru',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user.name');
        $response->assertInvalid('user.name');
    }

    public function test_a_user_with_empty_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'  => 'Test user',
                'email' => '',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user.email');
        $response->assertInvalid('user.email');
    }

    public function test_a_user_with_invalid_type_of_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'  => 'Test user',
                'email' => 123,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user.email');
        $response->assertInvalid('user.email');
    }

    public function test_a_user_with_invalid_value_format_of_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'  => 'Test user',
                'email' => 'test_email',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user.email');
        $response->assertInvalid('user.email');
    }

    public function test_a_user_with_invalid_value_unique_of_email_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        User::factory()->create(['email' => 'test_email@test.ru']);
        $data = [
            'user' => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user.email');
        $response->assertInvalid('user.email');
    }

    public function test_a_user_with_invalid_type_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 123123123,
                'password_confirmation' => 123123123,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user.password');
        $response->assertInvalid('user.password');
    }

    public function test_a_user_with_invalid_value_length_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test',
                'password_confirmation' => 'test',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user.password');
        $response->assertInvalid('user.password');
    }

    public function test_a_user_with_invalid_value_confirmation_of_password_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'                  => 'Test user',
                'email'                 => 'test_email@test.ru',
                'password'              => 'test_password',
                'password_confirmation' => 'test',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user.password');
        $response->assertInvalid('user.password');
    }

    public function test_a_user_with_invalid_type_of_phone_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
                'phone' => ['test'],
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user.phone');
        $response->assertInvalid('user.phone');
    }

    public function test_a_user_with_invalid_value_of_phone_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user' => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
                'phone' => 'test_phone',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('user.phone');
        $response->assertInvalid('user.phone');
    }

    public function test_a_user_with_invalid_type_of_role_ids_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user'     => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
            ],
            'role_ids' => 'test_rol_ides',
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors('role_ids');
        $response->assertInvalid('role_ids');
    }

    public function test_a_user_with_empty_role_id_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user'     => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
            ],
            'role_ids' => [
                '',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors([
            'role_ids.0',
        ]);
        $response->assertInvalid('role_ids.0');
    }

    public function test_a_user_with_invalid_type_of_role_id_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user'     => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
            ],
            'role_ids' => [
                'test_role',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors([
            'role_ids.0',
        ]);
        $response->assertInvalid('role_ids.0');
    }

    public function test_a_user_with_invalid_value_of_role_id_cannot_be_updated(): void
    {
        $user = User::factory()->create();
        $data = [
            'user'     => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
            ],
            'role_ids' => [
                10,
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri($user->id), $data);
        $response->assertRedirectBackWithErrors([
            'role_ids.0',
        ]);
        $response->assertInvalid('role_ids.0');
    }

    public function test_a_user_with_invalid_type_of_id_cannot_be_updated(): void
    {
        $data = [
            'user' => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri('test'), $data);
        $response->assertNotFound();
    }

    public function test_a_user_with_invalid_value_of_id_cannot_be_updated(): void
    {
        $data = [
            'user' => [
                'name'  => 'Test user',
                'email' => 'test_email@test.ru',
            ],
        ];
        $response = $this->actingAsAdmin()->patch($this->getUpdateUri(10), $data);
        $response->assertNotFound();
    }

    public function test_a_user_can_be_destroyed_by_admin(): void
    {
        $this->withoutExceptionHandling();
        $actingUser = $this->makeAdminUser();
        $user = User::factory()->create();
        $this->assertDatabaseCount(self::DATABASE, 2);
        $response = $this->actingAs($actingUser)->delete($this->getDestroyUri($user->id));
        $response->assertOk();
        $this->assertDatabaseCount(self::DATABASE, 1);
        $response->assertJsonFragment(['status' => self::STATUS_SUCCESS_PHRASE]);
    }

    public function test_a_user_cannot_be_destroyed_by_guest(): void
    {
        $user = User::factory()->create();
        $response = $this->delete($this->getDestroyUri($user->id));
        $response->assertRedirect($this->getLoginUri());
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_cannot_be_destroyed_by_user(): void
    {
        $actingUser = $this->makeUser();
        $user = User::factory()->create();
        $response = $this->actingAs($actingUser)->delete($this->getDestroyUri($user->id));
        $response->assertForbidden();
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_user_with_relation_to_the_role_can_be_destroyed(): void
    {
        $this->withoutExceptionHandling();
        $actingUser = $this->makeAdminUser();
        $user = User::factory()->create();
        $role = Role::factory()->create();
        $user->roles()->attach($role->id);
        $this->assertDatabaseCount(self::DATABASE, 2);
        $response = $this->actingAs($actingUser)->delete($this->getDestroyUri($user->id));
        $response->assertOk();
        $response->assertJsonFragment(['status' => self::STATUS_SUCCESS_PHRASE]);
        $this->assertDatabaseCount(self::DATABASE, 1);
    }

    public function test_a_user_with_relation_to_the_cart_cannot_be_destroyed(): void
    {
        $actingUser = $this->makeAdminUser();
        $user = User::factory()->create();
        Category::factory()->create();
        ProductGroup::factory()->create();
        $product = Product::factory()->create();
        Cart::factory()->create([
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);
        $response = $this->actingAs($actingUser)->delete($this->getDestroyUri($user->id));
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_user_with_relation_to_the_order_cannot_be_destroyed(): void
    {
        $actingUser = $this->makeAdminUser();
        $user = User::factory()->create();
        Order::factory()->create([
            'user_id' => $user->id,
        ]);
        $response = $this->actingAs($actingUser)->delete($this->getDestroyUri($user->id));
        $response->assertBadRequest();
        $this->assertDatabaseCount(self::DATABASE, 2);
    }

    public function test_a_user_with_invalid_type_of_id_cannot_be_destroyed(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri('test'));
        $response->assertNotFound();
    }

    public function test_a_user_with_invalid_value_of_id_cannot_be_destroyed(): void
    {
        $response = $this->actingAsAdmin()->delete($this->getDestroyUri(10));
        $response->assertNotFound();
    }
}
