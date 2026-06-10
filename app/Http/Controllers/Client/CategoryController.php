<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductResource;
use App\Models\Category;
use App\Models\Product;
use App\Services\CategoryService;
use App\Services\ProductService;
use Inertia\Response;
use Inertia\ResponseFactory;

class CategoryController extends Controller
{
    public function productIndex(Category $category): ResponseFactory|Response
    {
        $categoryTree = CategoryService::getCategoryTree($category);
        $productCollection = ProductService::indexByCategories($categoryTree);
        $products = ProductResource::collection($productCollection)->resolve();
        return inertia('Client/Category/ProductIndex', compact('products'));
    }
}
