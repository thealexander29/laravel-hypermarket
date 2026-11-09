<?php

namespace App\Services;

use App\Models\Warehouse;
use Exception;
use Illuminate\Support\Facades\DB;

class WarehouseService
{
    public static function store(array $data): Warehouse|false
    {
        try {
            DB::beginTransaction();
            $warehouse = Warehouse::query()->create($data);
            if (empty($warehouse)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $warehouse;
    }

    public static function update(Warehouse $warehouse, array $data): Warehouse|false
    {
        try {
            DB::beginTransaction();
            if ($warehouse->update(self::prepareDataForUpdate($data)) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $warehouse->fresh();
    }

    private static function prepareDataForUpdate(array $data): array
    {
        return array_merge($data, [
            'parent_term' => $data['parent_term'] ?? 0,
        ]);
    }

    public static function delete(Warehouse $warehouse): bool
    {
        try {
            DB::beginTransaction();
            if ($warehouse->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }
}
