<?php

namespace App\Services;

use App\Components\Order\OrderDraft;
use App\Exceptions\Order\OrderStoreDeliveryException;
use App\Models\Order;
use Exception;

class DeliveryService
{
    /**
     * @throws OrderStoreDeliveryException
     */
    public static function store(Order $order, OrderDraft $orderDraft): void
    {
        $shippingMethod = $orderDraft->getShippingMethod();
        $shipping = $orderDraft->getShipping();
        $delivery = $orderDraft->getDelivery();
        try {
            $order->deliveries()->create([
                'shipping_method_id' => $shippingMethod->id,
                'shipping_uuid'      => $shipping->uuid,
                'shipping_name'      => $shipping->name,
                'region'             => $shipping->region,
                'city'               => $shipping->city,
                'address'            => $shipping->address,
                'latitude'           => $shipping->latitude,
                'longitude'          => $shipping->longitude,
                'phone'              => $shipping->phone,
                'comment'            => $shipping->comment,
                'warehouse_id'       => $shipping->getWarehouse()->id,
                'min_term'           => $delivery->min,
                'max_term'           => $delivery->max,
                'cost'               => $delivery->cost,
            ]);
        } catch (Exception $exception) {
            throw new OrderStoreDeliveryException('Не удалось создать отгрузку.');
        }
    }
}
