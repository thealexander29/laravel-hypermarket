<?php

namespace App\Mappers\Admin;

use App\Http\Resources\Warehouse\WarehouseResource;
use App\Models\Warehouse;

class WarehouseMapper
{
    public static function index(): array
    {
        $warehouses = Warehouse::all();
        return [
            'warehouses' => WarehouseResource::collection($warehouses)->resolve(),
        ];
    }

    public static function create(): array
    {
        $warehouses = Warehouse::all();
        return [
            'warehouses' => WarehouseResource::collection($warehouses)->resolve(),
        ];
    }

    public static function show(Warehouse $warehouse): array
    {
        return [
            'warehouse' => WarehouseResource::make($warehouse)->resolve(),
        ];
    }

    public static function edit(Warehouse $warehouse): array
    {
        $warehouses = Warehouse::all();
        return [
            'warehouses' => WarehouseResource::collection($warehouses)->resolve(),
            'warehouse'  => WarehouseResource::make($warehouse)->resolve(),
        ];
    }
}
