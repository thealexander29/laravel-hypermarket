<?php

namespace App\Services;

use App\Enums\Cart\CartStatusEnum;
use App\Exceptions\Cart\CartReserveException;
use App\Models\Cart;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\DB;

class CartService
{
    public static function store(array $data): Cart|false
    {
        try {
            DB::beginTransaction();
            $cart = auth()->user()->carts()->create($data);
            if (empty($cart)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $cart;
    }

    public static function update(Cart $cart, array $data): Cart|false
    {
        try {
            DB::beginTransaction();
            if ($cart->update($data) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $cart->fresh();
    }

    public static function delete(Cart $cart): bool
    {
        try {
            DB::beginTransaction();
            if ($cart->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    public static function syncQuantity(): void
    {
        foreach (auth()->user()->carts as $cart) {
            $productQuantity = $cart->product->quantity;
            if ($productQuantity === 0) {
                $cart->delete();
                continue;
            }
            if ($cart->quantity <= $productQuantity) {
                continue;
            }
            $cart->update([
                'quantity' => $productQuantity,
            ]);
            $cart->fresh();
        }
    }

    public static function setOrder(Order $order): void
    {
        foreach (auth()->user()->carts as $cart) {
            $product = $cart->product;
            $cart->update([
                'order_id'  => $order->id,
                'article'   => $product->article,
                'title'     => $product->title,
                'price'     => $product->price,
                'old_price' => $product->old_price,
                'weight'    => $product->weight,
            ]);
        }
    }

    public static function canReserve(Cart $cart): bool
    {
        return $cart->quantity <= $cart->product->quantity;
    }

    /**
     * @throws \Throwable
     * @throws CartReserveException
     */
    public static function runReserve(Cart $cart): void
    {
        try {
            if (CartService::canReserve($cart) === false) {
                throw new CartReserveException('Недостаточно товара в наличии');
            }
            DB::beginTransaction();
            $cart->product()->update([
                'quantity' => $cart->product->quantity - $cart->quantity,
            ]);
            $cart->update([
                'status' => CartStatusEnum::RESERVED->value,
            ]);
            DB::commit();
        } catch (CartReserveException $exception) {
            throw new CartReserveException($exception->getMessage());
        } catch (Exception $exception) {
            DB::rollBack();
            throw new CartReserveException('Не удалось зарезервировать товар');
        }
    }

    /**
     * @throws \Throwable
     * @throws CartReserveException
     */
    public static function cancelReserve(Cart $cart): void
    {
        try {
            DB::beginTransaction();
            $cart->product()->update([
                'quantity' => $cart->product->quantity + $cart->quantity,
            ]);
            $cart->update([
                'status' => CartStatusEnum::NOT_RESERVED->value,
            ]);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            throw new CartReserveException('Не удалось зарезервировать товар');
        }
    }
}
