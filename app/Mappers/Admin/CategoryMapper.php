<?php

namespace App\Mappers\Admin;

use App\Http\Resources\Category\CategoryResource;
use App\Models\Category;

class CategoryMapper
{
    public static function index(): array
    {
        $categories = Category::query()->without(['parent', 'children'])->get();
        return [
            'categories' => CategoryResource::collection($categories)->resolve(),
        ];
    }

    public static function create(): array
    {
        $categories = Category::query()->without(['parent', 'children'])->get();
        return [
            'categories' => CategoryResource::collection($categories)->resolve(),
        ];
    }

    public static function show(Category $category): array
    {
        return [
            'category' => CategoryResource::make($category)->resolve(),
        ];
    }

    public static function edit(Category $category): array
    {
        $categories = Category::query()->without(['parent', 'children'])->get();
        return [
            'categories' => CategoryResource::collection($categories->except($category->id))->resolve(),
            'category'   => CategoryResource::make($category)->resolve(),
        ];
    }
}
