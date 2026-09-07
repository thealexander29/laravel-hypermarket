<?php

namespace App\Mappers\Admin;

use App\Enums\Parameter\ParameterFilterTypeEnum;
use App\Http\Resources\Parameter\ParameterResource;
use App\Models\Parameter;

class ParameterMapper
{
    public static function index(): array
    {
        $parameters = Parameter::all();
        return [
            'parameters' => ParameterResource::collection($parameters)->resolve(),
        ];
    }

    public static function create(): array
    {
        return [
            'filterTypes' => ParameterFilterTypeEnum::collection(),
        ];
    }

    public static function show(Parameter $parameter): array
    {
        return [
            'parameter' => ParameterResource::make($parameter)->resolve(),
        ];
    }

    public static function edit(Parameter $parameter): array
    {
        return [
            'filterTypes' => ParameterFilterTypeEnum::collection(),
            'parameter'   => ParameterResource::make($parameter)->resolve(),
        ];
    }
}
