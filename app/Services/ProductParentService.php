<?php

namespace App\Services;

use App\Models\ProductParent;

class ProductParentService
{
    public static function store(array $data): ProductParent
    {
        return ProductParent::query()->create($data);
    }

    public static function update(ProductParent $productParent, array $data): ProductParent
    {
        $productParent->update($data);
        return $productParent->fresh();
    }
    public static function delete(ProductParent $productParent): void
    {
        $productParent->delete();
    }
}
