<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public static function store(array $data): Category
    {
        return Category::query()->create($data);
    }

    public static function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category->fresh();
    }

    public static function delete(Category $category): void
    {
        $category->delete();
    }
}
