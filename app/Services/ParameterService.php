<?php

namespace App\Services;

use App\Models\Parameter;

class ParameterService
{
    public static function store(array $data): Parameter
    {
        return Parameter::query()->create($data);
    }

    public static function update(Parameter $parameter, array $data): Parameter
    {
        $parameter->update($data);
        return $parameter->fresh();
    }

    public static function delete(Parameter $parameter): void
    {
        $parameter->delete();
    }
}
