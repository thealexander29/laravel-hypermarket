<?php

namespace App\Mappers\Admin;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Parameter\ParameterResource;
use App\Http\Resources\Product\ProductResource;
use App\Http\Resources\ProductGroup\ProductGroupResource;
use App\Models\Category;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\ProductGroup;

class ProductMapper
{
    public static function create(): array
    {
        $allCategories = Category::query()->without(['parent', 'children'])->get();
        return [
            'categories'    => CategoryResource::collection($allCategories)->resolve(),
            'productGroups' => ProductGroupResource::collection(ProductGroup::all())->resolve(),
            'parameters'    => ParameterResource::collection(Parameter::all())->resolve(),
        ];
    }

    public static function edit(Product $product): array
    {
        $allCategories = Category::query()->without(['parent', 'children'])->get();
        return [
            'categories'    => CategoryResource::collection($allCategories)->resolve(),
            'productGroups' => ProductGroupResource::collection(ProductGroup::all())->resolve(),
            'parameters'    => ParameterResource::collection(Parameter::all())->resolve(),
            'product'       => ProductResource::make($product)->resolve(),
        ];
    }
}
