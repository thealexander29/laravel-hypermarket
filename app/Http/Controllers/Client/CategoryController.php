<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Category\ShowRequest;
use App\Mappers\Client\CategoryMapper;
use App\Models\Category;
use Inertia\Response;
use Inertia\ResponseFactory;

class CategoryController extends Controller
{
    public function index(): ResponseFactory|Response
    {
        return inertia('Client/Category/Index', CategoryMapper::index());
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
