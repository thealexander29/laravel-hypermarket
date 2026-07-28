<?php

namespace App\Services;

use App\Models\Cart;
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
            if (CartService::isUserCart($cart) === false || $cart->update($data) === false) {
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
            if (CartService::isUserCart($cart) === false || $cart->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    private static function isUserCart(Cart $cart): bool
    {
        return $cart->user_id === auth()->user()->id;
    }
}
