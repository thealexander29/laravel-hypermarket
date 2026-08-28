<?php

namespace App\Components;

use App\Models\Order;
use YooKassa\Client;
use YooKassa\Request\Payments\CreatePaymentResponse;

class Yookassa
{
    private static Client $client;

    public static function make(): Yookassa
    {
        self::$client = new Client();
        self::$client->setAuth(config('yookassa.shop_id'), config('yookassa.key'));
        return new self();
    }

    public function storePayment(Order $order): CreatePaymentResponse
    {
        return self::$client->createPayment([
            'amount'       => [
                'value'    => $order->total_sum,
                'currency' => 'RUB',
            ],
            'confirmation' => [
                'type'       => 'redirect',
                'return_url' => url('categories'),
            ],
            'capture'      => true,
            'description'  => "Заказ #{$order->id}",
        ], uniqid('', true));
    }
}
