<?php

namespace App\Mappers\Client;

use App\Exceptions\Order\OrderStoreException;
use App\Exceptions\Order\OrderStoreTransactionException;
use App\Http\Resources\Cart\CartWithProductResource;
use App\Http\Resources\Order\OrderResource;
use App\Http\Resources\Order\OrderWithCartResource;
use App\Http\Resources\PaymentMethod\PaymentMethodResource;
use App\Http\Resources\ShippingMethod\ShippingMethodResource;
use App\Http\Resources\User\UserWithCartResource;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\ShippingMethod;

class OrderMapper
{
    public static function index(): array
    {
        return [
            'orders' => OrderResource::collection(auth()->user()->orders)->resolve(),
        ];
    }

    public static function create(): array
    {
        return [
            'carts'            => CartWithProductResource::collection(auth()->user()->carts)->resolve(),
            'user'             => UserWithCartResource::make(auth()->user()->refresh())->resolve(),
            'shipping_methods' => ShippingMethodResource::collection(ShippingMethod::all())->resolve(),
            'payment_methods'  => PaymentMethodResource::collection(PaymentMethod::all())->resolve(),
        ];
    }

    public static function store(Order $order): array
    {
        return [
            'order' => OrderWithCartResource::make($order)->resolve(),
            'user'  => UserWithCartResource::make(auth()->user()->refresh())->resolve(),
        ];
    }

    public static function errorStore(OrderStoreException $exception): array
    {
        return [
            'order' => [
                $exception->getMessage(),
            ],
        ];
    }

    public static function show(Order $order): array
    {
        return [
            'order' => OrderWithCartResource::make($order)->resolve(),
        ];
    }

    public static function errorStoreTransaction(Order $order, OrderStoreTransactionException $exception): array
    {
        return [
            'errors'   => [
                $exception->getMessage(),
            ],
            'backUrl'  => route('client.orders.show', $order->id),
            'backText' => 'Вернуться к заказу',
        ];
    }
}
