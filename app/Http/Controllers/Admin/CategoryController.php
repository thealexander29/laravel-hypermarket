<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\StoreRequest;
use App\Http\Requests\Admin\Category\UpdateRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Mappers\Admin\CategoryMapper;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response|ResponseFactory
    {
        return inertia('Admin/Category/Index', CategoryMapper::index());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|ResponseFactory
    {
        return inertia('Admin/Category/Create', CategoryMapper::create());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();
        $category = CategoryService::store($data);
        return $category
            ? $this->sendSuccessResponse(data: CategoryResource::make($category)->resolve())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): Response|ResponseFactory
    {
        return inertia('Admin/Category/Show', CategoryMapper::show($category));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): Response|ResponseFactory
    {
        return inertia('Admin/Category/Edit', CategoryMapper::edit($category));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Category $category): JsonResponse
    {
        $data = $request->validated();
        $category = CategoryService::update($category, $data);
        return $category
            ? $this->sendSuccessResponse(data: CategoryResource::make($category)->resolve())
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): JsonResponse
    {
        $result = CategoryService::delete($category);
        return $result
            ? $this->sendSuccessResponse()
            : $this->sendErrorResponse(HttpResponse::HTTP_BAD_REQUEST);
    }
}
