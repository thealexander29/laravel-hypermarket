<?php

namespace App\Services;

use App\Models\Product;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public static function store(array $data): Product|false
    {
        try {
            DB::beginTransaction();
            $product = Product::query()->create($data['product']);
            if (empty($product)) {
                throw new Exception('Не удалось выполнить store');
            }
            ProductService::attachBatchParameters($product, $data);
            ImageService::storeBatch($product, $data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $product;
    }

    public static function attachBatchParameters(Product $product, array $data): void
    {
        foreach ($data['parameters'] as $parameter) {
            $product->parameters()->attach($parameter['id'], [
                'value' => $parameter['value'],
            ]);
        }
    }

    public static function update(Product $product, array $data): Product|false
    {
        try {
            DB::beginTransaction();
            if ($product->update($data['product']) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            ProductService::syncBatchParameters($product, $data);
            ImageService::deleteBatch($data);
            ImageService::storeBatch($product, $data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $product->fresh();
    }

    public static function syncBatchParameters(Product $product, array $data): void
    {
        $product->parameters()->detach();
        ProductService::attachBatchParameters($product, $data);
    }

    public static function delete(Product $product): bool
    {
        try {
            DB::beginTransaction();
            if ($product->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    public static function indexByCategories(Collection $categories, array $data): Collection
    {
        $productsBuilder = Product::query()->byCategories($categories)->orderBy('id', 'asc');
        if (isset($data['filters']['integer']['from'])) {
            $productsBuilder->whereHas('parameterProducts', function (Builder $parameterProductsBuilder) use ($data) {
                foreach ($data['filters']['integer']['from'] as $parameterId => $value) {
                    if ($value === null) {
                        continue;
                    }
                    $parameterProductsBuilder->where('parameter_id', $parameterId);
                    $parameterProductsBuilder->whereRaw('CAST(value as SIGNED) >= ?', $value);
                }
            });
        }
        if (isset($data['filters']['integer']['to'])) {
            $productsBuilder->whereHas('parameterProducts', function (Builder $parameterProductsBuilder) use ($data) {
                foreach ($data['filters']['integer']['to'] as $parameterId => $value) {
                    if ($value === null) {
                        continue;
                    }
                    $parameterProductsBuilder->where('parameter_id', $parameterId);
                    $parameterProductsBuilder->whereRaw('CAST(value as SIGNED) <= ?', $value);
                }
            });

        }
        if (isset($data['filters']['select'])) {
            $productsBuilder->whereHas('parameterProducts', function (Builder $parameterProductsBuilder) use ($data) {
                foreach ($data['filters']['select'] as $parameterId => $value) {
                    $parameterProductsBuilder->where('parameter_id', $parameterId);
                    $parameterProductsBuilder->where('value', $value);
                }
            });
        }
        if (isset($data['filters']['checkbox'])) {
            $productsBuilder->whereHas('parameterProducts', function (Builder $parameterProductsBuilder) use ($data) {
                foreach ($data['filters']['checkbox'] as $parameterId => $values) {
                    $parameterProductsBuilder->where('parameter_id', $parameterId);
                    $parameterProductsBuilder->whereIn('value', $values);
                }
            });
        }
        return $productsBuilder->distinct('parent_id')->get();
    }
}
