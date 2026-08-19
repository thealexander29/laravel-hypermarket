<?php

namespace App\Services;

use App\Models\Category;
use Exception;
use Illuminate\Database\Eloquent\Collection;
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
        $tree = Category::query()->hydrate([]);
        $tree->push($category);
        foreach ($category->children as $categoryChild) {
            $tree = $tree->merge(self::getTree($categoryChild));
        }
        return $tree;
    }

    public static function getBreadcrumbs(Category $category, bool $withCurrentCategory = false): Collection
    {
        if (empty($category->parent_id)) {
            return Category::query()->hydrate([]);
        }
        $breadcrumbs = self::getBreadcrumbs($category->parent)->push($category->parent);
        if ($withCurrentCategory) {
            $breadcrumbs->push($category);
        }
        return $breadcrumbs;
    }
}
