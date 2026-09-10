<?php

namespace App\Mappers\Client;

use App\Http\Resources\Order\OrderResource;
use App\Http\Resources\Order\OrderWithCartResource;
use App\Models\Order;

class OrderMapper
{
    public static function index(): array
    {
        return [
            'orders' => OrderResource::collection(auth()->user()->orders)->resolve(),
        ];
    }

    public static function show(Order $order): array
    {
        return [
            'order' => OrderWithCartResource::make($order)->resolve(),
        ];
    }

    public static function errorStoreTransaction(Order $order, array $errors): array
    {
        return [
            'errors'   => $errors,
            'backUrl'  => route('client.orders.show', $order->id),
            'backText' => 'Вернуться к заказу',
        ];
    }
}
