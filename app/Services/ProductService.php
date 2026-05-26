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
        ImageService::storeBatch($product, $data);
        ImageService::deleteBatchByData($data);
        return $product->fresh();
    }

    public static function delete(Product $product): void
    {
        ImageService::deleteBatchByProduct($product);
        $product->delete();
    }
}
