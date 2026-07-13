<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\Product\ProductResource;
use App\Http\Resources\Product\ProductWithGroupedParameterResource;
use App\Models\Product;
use Inertia\Response;
use Inertia\ResponseFactory;

class ProductController extends Controller
{
    public function index(): ResponseFactory|Response
    {
        $products = ProductResource::collection(Product::query()->whereNull('parent_id')->get())->resolve();
        return inertia('Client/Product/Index', compact('products'));
    }

    public function show(Product $product): ResponseFactory|Response
    {
        $product = ProductWithGroupedParameterResource::make($product)->resolve();
        return inertia('Client/Product/Show', compact('product'));
    }
}
