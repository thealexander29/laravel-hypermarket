<?php

namespace App\Services;

use App\Models\ProductGroup;
use Exception;
use Illuminate\Support\Facades\DB;

class ProductGroupService
{
    public static function store(array $data): ProductGroup|false
    {
        try {
            DB::beginTransaction();
            $productGroup = ProductGroup::query()->create($data);
            if (empty($productGroup)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $productGroup;
    }

    public static function update(ProductGroup $productGroup, array $data): ProductGroup
    {
        try {
            DB::beginTransaction();
            if ($productGroup->update($data) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $productGroup;
        }
        return $productGroup->fresh();
    }

    public static function delete(ProductGroup $productGroup): bool
    {
        try {
            DB::beginTransaction();
            if ($productGroup->delete() === false) {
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
