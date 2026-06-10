<?php

namespace App\Services;

use App\Models\Category;
use Exception;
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

    public static function getCategoryTree(Category $category): array
    {
        $categoryTree = [
            $category,
        ];
        $categoryChildren = Category::query()->where('parent_id', $category->id)->get();
        foreach ($categoryChildren as $categoryChild) {
            $categoryTree = array_merge($categoryTree, self::getCategoryTree($categoryChild));
        }
        return $categoryTree;
    }
}
