<?php

namespace App\Services;

use App\Models\Region;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class UserService
{
    public static function store(array $data): User|false
    {
        try {
            DB::beginTransaction();
            $user = User::query()->create($data['user']);
            if (empty($user)) {
                throw new Exception('Не удалось выполнить store');
            }
            UserService::attachBatchRoles($user, $data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $user;
    }

    public static function attachBatchRoles(User $user, array $data): void
    {
        foreach ($data['role_ids'] as $roleId) {
            $user->roles()->attach($roleId);
        }
    }

    public static function update(User $user, array $data): User|false
    {
        try {
            DB::beginTransaction();
            if ($user->update($data['user']) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            UserService::syncBatchRoles($user, $data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $user->fresh();
    }

    public static function syncBatchRoles(User $user, array $data): void
    {
        $user->roles()->detach();
        UserService::attachBatchRoles($user, $data);
    }

    public static function delete(User $user): bool
    {
        try {
            DB::beginTransaction();
            if ($user->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    public static function setRegion(Region $region): void
    {
        auth()->user()->update([
            'region_id' => $region->id,
        ]);
    }
}
