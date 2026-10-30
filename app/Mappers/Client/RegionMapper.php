<?php

namespace App\Mappers\Client;

use App\Http\Resources\Region\RegionResource;
use App\Http\Resources\User\UserWithCartResource;
use Illuminate\Database\Eloquent\Collection;

class RegionMapper
{
    public static function search(Collection $regions): array
    {
        return [
            'regions' => RegionResource::collection($regions)->resolve(),
        ];
    }

    public static function save(): array
    {
        return [
            'user' => UserWithCartResource::make(auth()->user()->refresh())->resolve(),
        ];
    }
}
