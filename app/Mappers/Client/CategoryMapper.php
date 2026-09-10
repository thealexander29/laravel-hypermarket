<?php

namespace App\Mappers\Client;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Parameter\ParameterWithValuesResource;
use App\Http\Resources\Product\ProductResource;
use App\Models\Category;
use App\Services\CategoryService;
use App\Services\ParameterService;
use App\Services\ProductService;

class CategoryMapper
{
    public static function index(): array
    {
        return [
            'categories' => CategoryResource::collection(CategoryService::getMainCategories())->resolve(),
        ];
    }

    public static function show(Category $category, array $data): array
    {
        $categoryTree = CategoryService::getTree($category);
        return [
            'products'         => ProductResource::collection(ProductService::indexByCategories($categoryTree, $data))->resolve(),
            'parameters'       => ParameterWithValuesResource::collection(ParameterService::indexByCategories($categoryTree))->resolve(),
            'breadcrumbs'      => CategoryResource::collection(CategoryService::getBreadcrumbs($category))->resolve(),
            'categoryChildren' => CategoryResource::collection($category->children)->resolve(),
            'category'         => CategoryResource::make($category)->resolve(),
        ];
    }

    public static function showAsJson(Category $category, array $data): array
    {
        $categoryTree = CategoryService::getTree($category);
        return ProductResource::collection(ProductService::indexByCategories($categoryTree, $data))->resolve();
    }
}
