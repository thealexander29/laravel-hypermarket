<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Category\ShowRequest;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Parameter\ParameterWithValuesResource;
use App\Http\Resources\Product\ProductResource;
use App\Mappers\Client\CategoryMapper;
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

    public function show(Category $category, ShowRequest $request): array|ResponseFactory|Response
    {
        $data = $request->validated();
        if ($request->wantsJson()) {
            return CategoryMapper::showAsJson($category, $data);
        }
        return inertia('Client/Category/Show', CategoryMapper::show($category, $data));
    }
}
