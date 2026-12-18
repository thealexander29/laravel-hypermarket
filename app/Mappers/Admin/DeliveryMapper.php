<?php

namespace App\Mappers\Admin;

use App\Exceptions\Delivery\DeliverySendException;
use App\Exceptions\Delivery\DeliverySetReadyException;
use App\Http\Resources\Delivery\DeliveryResource;
use App\Http\Resources\Order\OrderWithCartResource;
use App\Models\Delivery;

class DeliveryMapper
{
    public static function send(Delivery $delivery): array
    {
        $order = $delivery->order;
        return [
            'order'      => OrderWithCartResource::make($order)->resolve(),
            'deliveries' => DeliveryResource::collection($order->deliveries)->resolve(),
        ];
    }

    public static function errorSend(DeliverySendException $exception): array
    {
        return [
            'order' => [
                $exception->getMessage(),
            ],
        ];
    }
    public static function setReady(Delivery $delivery): array
    {
        $order = $delivery->order;
        return [
            'order'      => OrderWithCartResource::make($order)->resolve(),
            'deliveries' => DeliveryResource::collection($order->deliveries)->resolve(),
        ];
    }

    public static function errorSetReady(DeliverySetReadyException $exception): array
    {
        return [
            'order' => [
                $exception->getMessage(),
            ],
        ];
    }
}
