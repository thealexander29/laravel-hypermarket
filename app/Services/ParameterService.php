<?php

namespace App\Services;

use App\Models\Parameter;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ParameterService
{
    public static function store(array $data): Parameter|false
    {
        try {
            DB::beginTransaction();
            $parameter = Parameter::query()->create($data);
            if (empty($parameter)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $parameter;
    }

    public static function update(Parameter $parameter, array $data): Parameter|false
    {
        try {
            DB::beginTransaction();
            if ($parameter->update(self::prepareDataForUpdate($data)) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $parameter->fresh();
    }

    private static function prepareDataForUpdate(array $data): array
    {
        return array_merge($data, [
            'is_show_card' => $data['is_show_card'] ?? false,
        ]);
    }

    public static function delete(Parameter $parameter): bool
    {
        try {
            DB::beginTransaction();
            if ($parameter->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    public static function indexByCategories(Collection $categories): Collection
    {
        $allParameterProducts = collect();
        $categories->load('parameterProducts')->pluck('parameterProducts')->each(
            function (Collection $parameterProducts) use ($allParameterProducts) {
                $parameterProducts->each(function ($parameterProduct) use ($allParameterProducts) {
                    $allParameterProducts->push($parameterProduct);
                });
            }
        );
        $allParameterIds = $allParameterProducts->pluck('parameter_id')->unique();
        $parameters = Parameter::query()->whereIn('id', $allParameterIds)->get();
        $allParameterProducts = $allParameterProducts->groupBy('parameter_id');
        foreach ($parameters as $parameter) {
            if (empty($allParameterProducts[$parameter->id])) {
                continue;
            }
            $parameterProducts = $allParameterProducts[$parameter->id];
            $parameter->values = $parameterProducts->unique('value')->sortBy('value')->pluck('value')->toArray();
        }
        return $parameters;
    }
}
