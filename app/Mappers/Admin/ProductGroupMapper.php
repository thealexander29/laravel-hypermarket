<?php

namespace App\Mappers\Admin;

use App\Http\Resources\ProductGroup\ProductGroupResource;
use App\Models\ProductGroup;

class ProductGroupMapper
{
    public static function index(): array
    {
        $productGroups = ProductGroup::all();
        return [
            'productGroups' => ProductGroupResource::collection($productGroups)->resolve(),
        ];
    }

    public static function show(ProductGroup $productGroup): array
    {
        return [
            'productGroup' => ProductGroupResource::make($productGroup)->resolve(),
        ];
    }

    public static function edit(ProductGroup $productGroup): array
    {
        return [
            'productGroup' => ProductGroupResource::make($productGroup)->resolve(),
        ];
    }
}
