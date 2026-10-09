<?php

namespace App\Services;

use App\Exceptions\Order\OrderStoreException;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * @throws \Throwable
     * @throws OrderStoreException
     */
    public static function store(): Order
    {
        try {
            if (OrderService::canStore() === false) {
                CartService::syncCarts();
                throw new OrderStoreException('Некоторые товары на складе закончились. Состав заказа был изменен.');
            }
            DB::beginTransaction();
            $order = auth()->user()->orders()->create();
            if (empty($order)) {
                throw new Exception('Не удалось выполнить store');
            }
            auth()->user()->carts()->update(['order_id' => $order->id]);
            DB::commit();
        } catch (OrderStoreException $exception) {
            throw new OrderStoreException($exception->getMessage());
        } catch (Exception $exception) {
            DB::rollBack();
            throw new OrderStoreException('Не удалось создать заказ по техническим причинам.');
        }
        return $order->fresh();
    }

    public static function canStore(): bool
    {
        foreach (auth()->user()->carts as $cart) {
            if ($cart->quantity > $cart->product->quantity) {
                return false;
            }
        }
        return true;
    }
}
