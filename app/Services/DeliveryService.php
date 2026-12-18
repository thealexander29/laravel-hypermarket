<?php

namespace App\Services;

use App\Components\Order\OrderDraft;
use App\Components\ShippingMethod\CDEK;
use App\Enums\Delivery\ShippingStatusEnum;
use App\Enums\ShippingMethod\ShippingMethodEnum;
use App\Exceptions\Delivery\DeliverySendException;
use App\Exceptions\Delivery\DeliverySetReadyException;
use App\Exceptions\Delivery\DeliveryUpdateStatusException;
use App\Models\Delivery;
use App\Models\Order;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeliveryService
{
    public const string LOG_CHANNEL = 'delivery';

    /**
     * @throws DeliverySendException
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
            throw new DeliverySendException('Не удалось создать доставку.');
        }
    }

    /**
     * @throws DeliverySendException
     */
    public static function send(Delivery $delivery): void
    {
        try {
            if ($delivery->can_send === false) {
                throw new Exception('Невозможно отправить отгрузку.');
            }
            match ($delivery->shippingMethod->code) {
                ShippingMethodEnum::PICKUP->value => self::sendPickup($delivery),
                ShippingMethodEnum::CDEK->value   => self::sendCdek($delivery),
                default                           => throw new Exception('Неизвестный метод доставки.'),
            };
        } catch (Exception $exception) {
            Log::channel(self::LOG_CHANNEL)->error([
                'exception' => $exception->getMessage(),
            ]);
            throw new DeliverySendException($exception->getMessage());
        }
    }

    private static function sendPickup(Delivery $delivery): void
    {
        DeliveryService::updateStatus($delivery, ShippingStatusEnum::SENT);
    }

    /**
     * @throws Exception
     * @throws GuzzleException
     */
    private static function sendCdek(Delivery $delivery): void
    {
        $shippingOrderUuid = CDEK::make()->storeOrder($delivery);
        try {
            DB::beginTransaction();
            DeliveryService::updateShippingOrderId($delivery, $shippingOrderUuid);
            DeliveryService::updateStatus($delivery, ShippingStatusEnum::SENT);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            throw new Exception($exception->getMessage());
        }
    }

    /**
     * @throws DeliverySetReadyException
     */
    public static function setReady(Delivery $delivery): void
    {
        try {
            if ($delivery->can_set_ready === false) {
                throw new Exception('Невозможно установить готовность отгрузки к выдаче.');
            }
            match ($delivery->shippingMethod->code) {
                ShippingMethodEnum::PICKUP->value => self::setReadyPickup($delivery),
                default                           => throw new Exception('Неизвестный метод доставки.'),
            };
        } catch (Exception $exception) {
            Log::channel(self::LOG_CHANNEL)->error([
                'exception' => $exception->getMessage(),
            ]);
            throw new DeliverySetReadyException($exception->getMessage());
        }
    }

    private static function setReadyPickup(Delivery $delivery): void
    {
        DeliveryService::updateStatus($delivery, ShippingStatusEnum::WAS_READY_TO_ISSUE);
    }

    private static function updateStatus(Delivery $delivery, ShippingStatusEnum $shippingStatusEnum): void
    {
        $delivery->update([
            'status' => $shippingStatusEnum->value,
        ]);
    }

    private static function updateShippingOrderId(Delivery $delivery, string $shippingOrderUuid): void
    {
        $delivery->update([
            'shipping_order_uuid' => $shippingOrderUuid,
        ]);
    }

    public static function getToSynchronizeStatus(): Collection
    {
        $shippingMethods = ShippingMethodService::getByCodes(ShippingMethodEnum::withSyncronizeStatus());
        return Delivery::query()
            ->whereIn('shipping_method_id', $shippingMethods->pluck('id')->toArray())
            ->where('status', ShippingStatusEnum::SENT->value)
            ->get();
    }

    /**
     * @throws DeliveryUpdateStatusException
     * @throws Exception
     */
    public static function synchronizeStatus(Delivery $delivery): void
    {
        $shippingStatus = match ($delivery->shippingMethod->code) {
            ShippingMethodEnum::CDEK->value => CDEK::make()->getShippingStatus($delivery),
            default                         => throw new Exception('Неизвестный метод доставки.'),
        };
        if ($shippingStatus->value === $delivery->status) {
            throw new DeliveryUpdateStatusException('Текущий и новый статусы совпадают.');
        }
        DeliveryService::updateStatus($delivery, $shippingStatus);
    }
}
