<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Exception;
use Illuminate\Database\Eloquent\Collection;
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

    public static function indexByCategory(Category $category): Collection
    {
        $categoryTree = CategoryService::getTree($category);
        return Product::query()->byCategories($categoryTree)->get();
    }
}
