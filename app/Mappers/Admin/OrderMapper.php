<?php

namespace App\Mappers\Admin;

use App\Exceptions\Order\OrderStoreDeliveryException;
use App\Http\Resources\Delivery\DeliveryResource;
use App\Http\Resources\Order\OrderResource;
use App\Http\Resources\Order\OrderWithCartResource;
use App\Models\Delivery;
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

    public static function updateDelivery(Order $order): array
    {
        return [
            'order'      => OrderWithCartResource::make($order)->resolve(),
            'deliveries' => DeliveryResource::collection($order->deliveries)->resolve(),
        ];
    }

    public static function errorUpdateDelivery(OrderStoreDeliveryException $exception): array
    {
        return [
            'order' => [
                $exception->getMessage(),
            ],
        ];
    }
}
