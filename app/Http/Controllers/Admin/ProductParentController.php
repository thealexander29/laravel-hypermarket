<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductParent\StoreRequest;
use App\Http\Requests\Admin\ProductParent\UpdateRequest;
use App\Http\Resources\ProductParent\ProductParentResource;
use App\Models\ProductParent;
use App\Services\ProductParentService;
use Illuminate\Http\JsonResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class ProductParentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response|ResponseFactory
    {
        $productParentCollection = ProductParent::all();
        $productParents = ProductParentResource::collection($productParentCollection)->resolve();
        return inertia('Admin/ProductParent/Index', compact('productParents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|ResponseFactory
    {
        return inertia('Admin/ProductParent/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): ProductParentResource
    {
        $data = $request->validated();
        $productParent = ProductParentService::store($data);
        return ProductParentResource::make($productParent)->resolve();
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductParent $productParent): Response|ResponseFactory
    {
        $productParent = ProductParentResource::make($productParent)->resolve();
        return inertia('Admin/ProductParent/Show', compact('productParent'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductParent $productParent): Response|ResponseFactory
    {
        $productParent = ProductParentResource::make($productParent)->resolve();
        return inertia('Admin/ProductParent/Edit', compact('productParent'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, ProductParent $productParent): ProductParentResource
    {
        $data = $request->validated();
        $productParent = ProductParentService::update($productParent, $data);
        return ProductParentResource::make($productParent)->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductParent $productParent): JsonResponse
    {
        ProductParentService::delete($productParent);
        return response()->json([
            'message' => 'Success',
        ]);
    }
}
