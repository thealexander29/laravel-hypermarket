<?php

namespace App\Services;

use App\Models\Category;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CategoryService
{
    public static function store(array $data): Category|false
    {
        try {
            DB::beginTransaction();
            $category = Category::query()->create($data);
            if (empty($category)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $category;
    }

    public static function update(Category $category, array $data): Category|false
    {
        try {
            DB::beginTransaction();
            if ($category->update($data) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $category->fresh();
    }

    public static function delete(Category $category): bool
    {
        try {
            DB::beginTransaction();
            if ($category->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    public static function getMainCategories(): Collection
    {
        return Category::query()->whereNull('parent_id')->get();
    }

    public static function getTree(Category $category): Collection
    {
        $tree = collect([
            $category,
        ]);
        $categoryChildren = Category::query()->where('parent_id', $category->id)->get();
        foreach ($categoryChildren as $categoryChild) {
            $tree = $tree->merge(self::getTree($categoryChild));
        }
        return $tree;
    }

    public static function getBreadcrumbs(Category $category, bool $withCurrentCategory = false): Collection
    {
        if (empty($category->parent_id)) {
            return collect();
        }
        $parentCategory = Category::query()->find($category->parent_id);
        $breadcrumbs = self::getBreadcrumbs($parentCategory)->push($parentCategory);
        if ($withCurrentCategory) {
            $breadcrumbs->push($category);
        }
        return $breadcrumbs;
    }
}
