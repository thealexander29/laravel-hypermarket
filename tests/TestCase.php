<?php

namespace Tests;

use App\Enums\Role\RoleEnum;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected const string HOME_URI = '/';
    protected const string ADMIN_URI = '/admin';
    protected const string LOGIN_URI = '/login';
    protected const string STATUS_SUCCESS_PHRASE = 'success';
    protected const string STORAGE_DISK = 'public';

    protected function getHomeUri(): string
    {
        return self::HOME_URI;
    }

    protected function getAdminUri(): string
    {
        return self::ADMIN_URI;
    }

    protected function getLoginUri(): string
    {
        return self::LOGIN_URI;
    }

    protected function makeUser(): User
    {
        return User::query()->firstOrcreate([
            'email' => 'test_user@test.ru',
        ], [
            'name'     => 'Test User',
            'email'    => 'test_user@test.ru',
            'phone'    => '+70001234567',
            'password' => 'test_user',
        ]);
    }

    protected function makeAdminUser(): User
    {
        $user = User::query()->firstOrcreate([
            'email' => 'test_admin@test.ru',
        ], [
            'name'     => 'Test Admin',
            'email'    => 'test_admin@test.ru',
            'phone'    => '+70001234567',
            'password' => 'test_admin',
        ]);
        $role = Role::query()->firstOrCreate(['title' => RoleEnum::ADMIN->value]);
        $user->roles()->sync($role->id);
        return $user->fresh();
    }

    protected function actingAsUser(): TestCase
    {
        return $this->actingAs($this->makeUser());
    }

    protected function actingAsAdmin(): TestCase
    {
        return $this->actingAs($this->makeAdminUser());
    }
}
