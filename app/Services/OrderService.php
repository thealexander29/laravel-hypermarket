<?php

namespace App\Services;

use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public static function store(): Order|false
    {
        try {
            DB::beginTransaction();
            $order = auth()->user()->orders()->create();
            if (empty($order)) {
                throw new Exception('Не удалось выполнить store');
            }
            auth()->user()->carts()->update(['order_id' => $order->id]);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $order;
    }
}
