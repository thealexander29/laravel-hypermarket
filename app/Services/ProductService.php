<?php

namespace App\Services;

use App\Models\Product;
use Exception;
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

    public static function replicate(Product $product): Product|false
    {
        try {
            DB::beginTransaction();
            $cloneProduct = $product->replicate();
            $cloneProduct->article = fake()->randomNumber(7);
            $cloneProduct->parent_id = $product->id;
            $cloneProduct->push();
            ImageService::replicateBatch($product, $cloneProduct);
            ParameterProductService::replicateBatch($product, $cloneProduct);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $cloneProduct;
    }

    public static function indexByCategories(Collection $categories, array $data): Collection
    {
        $productsBuilder = Product::query()->byCategories($categories)->orderBy('id', 'asc')->filter($data);
        return $productsBuilder->distinct('parent_id')->get();
    }
}
