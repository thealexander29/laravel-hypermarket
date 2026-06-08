<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Category\StoreRequest;
use App\Http\Requests\Admin\Category\UpdateRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response|ResponseFactory
    {
        $categoryCollection = Category::all();
        $categories = CategoryResource::collection($categoryCollection)->resolve();
        return inertia('Admin/Category/Index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|ResponseFactory
    {
        $categories = CategoryResource::collection(Category::all())->resolve();
        return inertia('Admin/Category/Create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request): array
    {
        $data = $request->validated();
        $category = CategoryService::store($data);
        return $category ? CategoryResource::make($category)->resolve() : [
            'success' => false,
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category): Response|ResponseFactory
    {
        $category = CategoryResource::make($category)->resolve();
        return inertia('Admin/Category/Show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category): Response|ResponseFactory
    {
        $categories = CategoryResource::collection(Category::all()->except($category->id))->resolve();
        $category = CategoryResource::make($category)->resolve();
        return inertia('Admin/Category/Edit', compact('category', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Category $category): array
    {
        $data = $request->validated();
        $category = CategoryService::update($category, $data);
        return CategoryResource::make($category)->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category): JsonResponse
    {
        CategoryService::delete($category);
        return response()->json([
            'message' => 'Success',
        ]);
    }
}
