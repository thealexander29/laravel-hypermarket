<?php

namespace App\Services;

use App\Components\Order\OrderDraft;
use App\Components\Shipment\AbstractShipment;
use App\Components\Shipment\CDEKShipment;
use App\Components\ShippingMethod\CDEK;
use App\Components\ShippingMethod\Pickup;
use App\Enums\Delivery\ShippingStatusEnum;
use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Exceptions\Order\OrderStoreDeliveryException;
use App\Models\Delivery;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log;

class DeliveryService
{
    public const string LOG_CHANNEL = 'delivery';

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
            throw new OrderStoreDeliveryException('Не удалось создать доставку.');
        }
    }

    /**
     * @throws OrderStoreDeliveryException
     */
    public static function storeShipment(Order $order, Delivery $delivery): void
    {
        try {
            if ($delivery->order->id !== $order->id) {
                throw new Exception('Доставка и заказ не соответствуют друг другу.');
            }
            if ($delivery->can_send === false) {
                throw new Exception('Невозможно отправить отгрузку.');
            }
            match ($delivery->shippingMethod->code) {
                ShippingMethodEnum::PICKUP->value => self::storePickupShipment($order, $delivery),
                ShippingMethodEnum::CDEK->value   => self::storeCdekShipment($order, $delivery),
                default                           => throw new Exception('Неизвестный метод доставки.'),
            };
        } catch (Exception $exception) {
            Log::channel(self::LOG_CHANNEL)->error([
                'exception' => $exception->getMessage(),
            ]);
            throw new OrderStoreDeliveryException($exception->getMessage());
        }
    }

    public static function storePickupShipment(Order $order, Delivery $delivery): void
    {
        DeliveryService::sendDelivery($delivery);
    }

    /**
     * @throws Exception
     */
    public static function storeCdekShipment(Order $order, Delivery $delivery): void
    {
        CDEK::make()->storeShipment($order, $delivery);
        DeliveryService::sendDelivery($delivery);
    }

    public static function sendDelivery(Delivery $delivery): void
    {
        $delivery->update([
            'status' => ShippingStatusEnum::SENT,
        ]);
    }
}
