<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductResource;
use App\Models\Category;
use Inertia\Response;
use Inertia\ResponseFactory;

class CategoryController extends Controller
{
    public function productIndex(Category $category): ResponseFactory|Response
    {
        $products = ProductResource::collection($category->products()->whereNull('parent_id')->get())->resolve();
        return inertia('Client/Category/ProductIndex', compact('products'));
    }
}
