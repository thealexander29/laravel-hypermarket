<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public static function store(array $data): Product
    {
        $product = Product::query()->create($data['product']);
        ProductService::attachBatchParameters($product, $data);
        ImageService::storeBatch($product, $data);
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

    public static function update(Product $product, array $data): Product
    {
        $product->update($data['product']);
        ProductService::syncBatchParameters($product, $data);
        ImageService::deleteBatch($data);
        ImageService::storeBatch($product, $data);
        return $product->fresh();
    }

    public static function syncBatchParameters(Product $product, array $data): void
    {
        $product->parameters()->detach();
        ProductService::attachBatchParameters($product, $data);
    }

    public static function delete(Product $product): void
    {
        $product->delete();
    }
}
