<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public static function store(array $data): Product
    {
        $product = Product::query()->create($data['product']);
        ImageService::storeBatch($product, $data);
        return $product;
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
