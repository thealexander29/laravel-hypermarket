<?php

namespace App\Services;

use App\Models\Parameter;
use Exception;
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
            if ($parameter->update($data) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $parameter->fresh();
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
}
