<?php

namespace App\Mappers\Admin;

use App\Http\Resources\Order\OrderResource;
use App\Http\Resources\Order\OrderWithCartResource;
use App\Models\Order;

class OrderMapper
{
    public static function index(): array
    {
        $orders = Order::all();
        return [
            'orders' => OrderResource::collection($orders)->resolve(),
        ];
    }

    public static function show(Order $order): array
    {
        return [
            'order' => OrderWithCartResource::make($order)->resolve(),
        ];
    }
}
