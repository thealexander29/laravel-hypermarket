<?php

namespace App\Mappers\Client;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\ParameterProduct\GroupedParameterProductResource;
use App\Http\Resources\Product\ProductWithGroupedParameterResource;
use App\Models\Product;
use App\Services\CategoryService;
use App\Services\ParameterProductService;

class ProductMapper
{
    public static function show(Product $product): array
    {
        $breadcrumbs = CategoryResource::collection(
            CategoryService::getBreadcrumbs($product->category, true)
        )->resolve();
        $groupedParameterProducts = GroupedParameterProductResource::collection(
            ParameterProductService::getGroupsByParameter($product)
        )->resolve();
        $product = ProductWithGroupedParameterResource::make($product)->resolve();
        return [
            'breadcrumbs'              => $breadcrumbs,
            'groupedParameterProducts' => $groupedParameterProducts,
            'product'                  => $product,
        ];
    }
}
