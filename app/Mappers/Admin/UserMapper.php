<?php

namespace App\Mappers\Admin;

use App\Http\Resources\Role\RoleResource;
use App\Http\Resources\User\UserResource;
use App\Models\Role;
use App\Models\User;

class UserMapper
{
    public static function index(): array
    {
        $users = User::all();
        return [
            'users' => UserResource::collection($users)->resolve(),
        ];
    }

    public static function create(): array
    {
        $roles = Role::all();
        return [
            'roles' => RoleResource::collection($roles)->resolve(),
        ];
    }

    public static function show(User $user): array
    {
        return [
            'user' => UserResource::make($user)->resolve(),
        ];
    }

    public static function edit(User $user): array
    {
        $roles = Role::all();
        return [
            'user'  => UserResource::make($user)->resolve(),
            'roles' => RoleResource::collection($roles)->resolve(),
        ];
    }
}
