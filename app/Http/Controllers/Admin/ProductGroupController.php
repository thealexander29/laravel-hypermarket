<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductGroup\StoreRequest;
use App\Http\Requests\Admin\ProductGroup\UpdateRequest;
use App\Http\Resources\ProductGroup\ProductGroupResource;
use App\Models\ProductGroup;
use App\Services\ProductGroupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class ProductGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response|ResponseFactory
    {
        $productGroupCollection = ProductGroup::all();
        $productGroups = ProductGroupResource::collection($productGroupCollection)->resolve();
        return inertia('Admin/ProductGroup/Index', compact('productGroups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|ResponseFactory
    {
        return inertia('Admin/ProductGroup/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $productGroup = ProductGroupService::store($data);
        return $productGroup
            ? $this->sendSuccessResponse(data: ProductGroupResource::make($productGroup)->resolve())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductGroup $productGroup): Response|ResponseFactory
    {
        $productGroup = ProductGroupResource::make($productGroup)->resolve();
        return inertia('Admin/ProductGroup/Show', compact('productGroup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductGroup $productGroup): Response|ResponseFactory
    {
        $productGroup = ProductGroupResource::make($productGroup)->resolve();
        return inertia('Admin/ProductGroup/Edit', compact('productGroup'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, ProductGroup $productGroup): JsonResponse
    {
        $data = $request->validated();
        $productGroup = ProductGroupService::update($productGroup, $data);
        return $productGroup
            ? $this->sendSuccessResponse(data: ProductGroupResource::make($productGroup)->resolve())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductGroup $productGroup): JsonResponse
    {
        $result = ProductGroupService::delete($productGroup);
        return $result
            ? $this->sendSuccessResponse()
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }
}
