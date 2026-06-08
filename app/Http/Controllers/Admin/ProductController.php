<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Product\StoreRequest;
use App\Http\Requests\Admin\Product\UpdateRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Parameter\ParameterResource;
use App\Http\Resources\Product\ProductFormResource;
use App\Http\Resources\Product\ProductResource;
use App\Http\Resources\ProductGroup\ProductGroupResource;
use App\Models\Category;
use App\Models\Parameter;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response|ResponseFactory
    {
        $productCollection = Product::query()->whereNull('parent_id')->get();
        $products = ProductResource::collection($productCollection)->resolve();
        return inertia('Admin/Product/Index', compact('products'));
    }
    /**
     * Display a listing of the resource.
     */
    public function indexChild(Product $product): array
    {
        return ProductResource::collection($product->children)->resolve();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|ResponseFactory
    {
        $categories = CategoryResource::collection(Category::all())->resolve();
        $productGroups = ProductGroupResource::collection(ProductGroup::all())->resolve();
        $parameters = ParameterResource::collection(Parameter::all())->resolve();
        return inertia('Admin/Product/Create', compact(
            'categories',
            'productGroups',
            'parameters',
        ));
    }

    /**
     * Show the form for creating a new child resource.
     */
    public function createChild(Product $product): Response|ResponseFactory
    {
        $categories = CategoryResource::collection(Category::all())->resolve();
        $productGroups = ProductGroupResource::collection(ProductGroup::all())->resolve();
        $parameters = ParameterResource::collection(Parameter::all())->resolve();
        $product = ProductResource::make($product)->resolve();
        return inertia('Admin/Product/CreateChild', compact(
            'product',
            'categories',
            'productGroups',
            'parameters',
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validationData();
        $product = ProductService::store($data);
        return $product
            ? $this->sendSuccessResponse(data: ProductFormResource::make($product)->resolve())
            : $this->sendErrorResponse(self::HTTP_STATUS_BAD_REQUEST);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $productModel): Response|ResponseFactory
    {
        $product = ProductResource::make($productModel)->resolve();
        return inertia('Admin/Product/Show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $productModel): Response|ResponseFactory
    {
        $categories = CategoryResource::collection(Category::all())->resolve();
        $productGroups = ProductGroupResource::collection(ProductGroup::all())->resolve();
        $parameters = ParameterResource::collection(Parameter::all())->resolve();
        $product = ProductResource::make($productModel)->resolve();
        return inertia('Admin/Product/Edit', compact(
            'product',
            'categories',
            'productGroups',
            'parameters',
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Product $product): JsonResponse
    {
        $data = $request->validationData();
        $product = ProductService::update($product, $data);
        return $product
            ? $this->sendSuccessResponse(data: ProductFormResource::make($product)->resolve())
            : $this->sendErrorResponse(self::HTTP_STATUS_BAD_REQUEST);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): JsonResponse
    {
        $result = ProductService::delete($product);
        return $result
            ? $this->sendSuccessResponse()
            : $this->sendErrorResponse(self::HTTP_STATUS_BAD_REQUEST);
    }
}
