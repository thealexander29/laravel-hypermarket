<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Category\ProductIndexRequest;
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
    public function index(): ResponseFactory|Response
    {
        $categories = CategoryResource::collection(CategoryService::getMainCategories())->resolve();
        return inertia('Client/Category/Index', compact('categories'));
    }

    public function productIndex(Category $category, ProductIndexRequest $request): array|ResponseFactory|Response
    {
        $data = $request->validated();
        $categoryTree = CategoryService::getTree($category);
        $products = ProductResource::collection(ProductService::indexByCategories($categoryTree, $data))->resolve();
        if ($request->wantsJson()) {
            return $products;
        }
        $parameters = ParameterWithValuesResource::collection(ParameterService::indexByCategories($categoryTree))->resolve();
        $breadcrumbs = CategoryResource::collection(CategoryService::getBreadcrumbs($category))->resolve();
        $categoryChildren = CategoryResource::collection($category->children)->resolve();
        $category = CategoryResource::make($category)->resolve();
        return inertia('Client/Category/ProductIndex', compact(
            'breadcrumbs',
            'category',
            'categoryChildren',
            'parameters',
            'products',
        ));
    }
}
