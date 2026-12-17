<?php

namespace App\Services;

use App\Components\Order\OrderDraft;
use App\Enums\Cart\CartStatusEnum;
use App\Exceptions\Cart\CartReserveException;
use App\Exceptions\Order\OrderStoreDeliveryException;
use App\Exceptions\Order\OrderStoreException;
use App\Models\Cart;
use App\Models\Delivery;
use App\Models\Order;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    public const string LOG_CHANNEL = 'order';

    public static function calculate(array $data): OrderDraft
    {
        return new OrderDraft($data);
    }

    /**
     * @throws \Throwable
     * @throws OrderStoreException
     */
    public static function store(array $data): Order
    {
        try {
            DB::beginTransaction();
            $orderDraft = new OrderDraft($data);
            OrderService::checkForStore($orderDraft);
            $order = auth()->user()->orders()->create();
            if (empty($order)) {
                throw new Exception('Не удалось выполнить store');
            }
            CartService::setOrder($order);
            DeliveryService::store($order, $orderDraft);
            TransactionService::store($order, $orderDraft);
            ContactService::store($order, $data);
            DB::commit();
        } catch (OrderStoreException $exception) {
            DB::rollBack();
            throw new OrderStoreException($exception->getMessage());
        } catch (Exception $exception) {
            DB::rollBack();
            throw new OrderStoreException('Не удалось создать заказ по техническим причинам.');
        }
        return $order->fresh();
    }

    /**
     * @throws OrderStoreException
     */
    public static function checkForStore(OrderDraft $orderDraft): void
    {
        OrderService::checkCartsForStore();
        OrderService::checkOrderDraftForStore($orderDraft);
    }

    /**
     * @throws OrderStoreException
     */
    public static function checkCartsForStore(): void
    {
        foreach (auth()->user()->carts as $cart) {
            if ($cart->quantity > $cart->product->quantity) {
                CartService::syncQuantity();
                throw new OrderStoreException('Некоторые товары на складе закончились. Состав заказа был изменен.');
            }
        }
    }

    /**
     * @throws OrderStoreException
     */
    public static function checkOrderDraftForStore(OrderDraft $orderDraft): void
    {
        if ($orderDraft->getShippingMethod() === null
            || $orderDraft->getShipping() === null
            || $orderDraft->getDelivery() === null
        ) {
            throw new OrderStoreException('Не удалось применить доставку.');
        }
        if ($orderDraft->getPaymentMethod() === null) {
            throw new OrderStoreException('Не удалось применить оплату.');
        }
    }

    public static function getToReserve(): Collection
    {
        $carts = Cart::query()
            ->where('status', CartStatusEnum::NOT_RESERVED)
            ->whereNotNull('order_id')
            ->get();
        return Order::query()->whereIn('id', $carts->pluck('order_id')->toArray())->get();
    }

    /**
     * @throws \Throwable
     */
    public static function reserve(Order $order): bool
    {
        try {
            OrderService::reserveCarts($order);
        } catch (CartReserveException $exception) {
            Log::channel(self::LOG_CHANNEL)->error($exception->getMessage());
            return false;
        }
        return true;
    }

    /**
     * @throws \Throwable
     * @throws CartReserveException
     */
    public static function reserveCarts(Order $order): void
    {
        try {
            $carts = $order->carts()->where('status', CartStatusEnum::NOT_RESERVED)->get();
            foreach ($carts as $cart) {
                if (CartService::canReserve($cart) === false) {
                    throw new CartReserveException('Недостаточно товара в наличии');
                }
            }
            foreach ($carts as $cart) {
                CartService::runReserve($cart);
            }
        } catch (CartReserveException $exception) {
            throw new CartReserveException($exception->getMessage());
        }
    }

    public static function getToCancelReserve(): Collection
    {
        $carts = Cart::query()
            ->where('status', CartStatusEnum::RESERVED)
            ->whereNotNull('order_id')
            ->get();
        return Order::query()->whereIn('id', $carts->pluck('order_id')->toArray())->get();
    }

    /**
     * @throws \Throwable
     */
    public static function cancelReserve(Order $order): bool
    {
        try {
            OrderService::cancelReserveCarts($order);
        } catch (CartReserveException $exception) {
            Log::channel(self::LOG_CHANNEL)->error($exception->getMessage());
            return false;
        }
        return true;
    }

    /**
     * @throws \Throwable
     * @throws CartReserveException
     */
    public static function cancelReserveCarts(Order $order): void
    {
        try {
            $carts = $order->carts()->where('status', CartStatusEnum::RESERVED)->get();
            foreach ($carts as $cart) {
                CartService::cancelReserve($cart);
            }
        } catch (CartReserveException $exception) {
            throw new CartReserveException($exception->getMessage());
        }
    }

    /**
     * @throws OrderStoreDeliveryException
     */
    public static function updateDelivery(Order $order, Delivery $delivery): void
    {
        try {
            if ($delivery->order->id !== $order->id) {
                throw new Exception('Доставка и заказ не соответствуют друг другу.');
            }
            if ($delivery->can_send === false) {
                throw new Exception('Невозможно отправить отгрузку.');
            }
            DeliveryService::send($order, $delivery);
        } catch (Exception $exception) {
            Log::channel(self::LOG_CHANNEL)->error([
                'exception' => $exception->getMessage(),
            ]);
            throw new OrderStoreDeliveryException($exception->getMessage());
        }
    }
}
