<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public static function store(array $data): Product
    {
        return Product::query()->create($data['product']);
    }

    public static function update(Product $product, array $data): Product
    {
        $product->update($data['product']);
        return $product->fresh();
    }
    public static function delete(Product $product): void
    {
        $product->delete();
    }
}
