<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Parameter\ParameterWithValuesResource;
use App\Http\Resources\Product\ProductResource;
use App\Models\Category;
use App\Services\CategoryService;
use App\Services\ParameterService;
use App\Services\ProductService;
use Inertia\Response;
use Inertia\ResponseFactory;

class CategoryController extends Controller
{
    public function productIndex(Category $category): ResponseFactory|Response
    {
        $categoryTree = CategoryService::getTree($category);
        $parameters = ParameterWithValuesResource::collection(ParameterService::indexByCategories($categoryTree))->resolve();
        $products = ProductResource::collection(ProductService::indexByCategories($categoryTree))->resolve();
        $breadcrumbs = CategoryResource::collection(CategoryService::getBreadcrumbs($category))->resolve();
        $category = CategoryResource::make($category)->resolve();
        return inertia('Client/Category/ProductIndex', compact(
            'breadcrumbs',
            'category',
            'parameters',
            'products',
        ));
    }
}
