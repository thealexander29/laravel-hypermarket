<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\ParameterProduct\GroupedParameterProductResource;
use App\Http\Resources\Product\ProductResource;
use App\Http\Resources\Product\ProductWithGroupedParameterResource;
use App\Models\Product;
use App\Services\CategoryService;
use App\Services\ParameterProductService;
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
        $breadcrumbs = CategoryResource::collection(
            CategoryService::getBreadcrumbs($product->category, true)
        )->resolve();
        $groupedParameterProducts = GroupedParameterProductResource::collection(
            ParameterProductService::getGroupsByParameter($product)
        )->resolve();
        $product = ProductWithGroupedParameterResource::make($product)->resolve();
        return inertia('Client/Product/Show', compact(
            'breadcrumbs',
            'product',
            'groupedParameterProducts'
        ));
    }
}
