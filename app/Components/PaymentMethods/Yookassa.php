<?php

namespace App\Components\PaymentMethods;

use App\Components\Payments\PaymentInterface;
use App\Components\Payments\YookassaPayment;
use App\Models\Order;
use YooKassa\Client;

class Yookassa extends AbstractPaymentMethod implements PaymentMethodInterface
{
    private static Client $client;

    public static function make(): self
    {
        self::$client = new Client();
        self::$client->setAuth(config('yookassa.shop_id'), config('yookassa.key'));
        return app(self::class);
    }

    public function storePayment(Order $order): PaymentInterface
    {
        $response = self::$client->createPayment([
            'amount'       => [
                'value'    => $order->need_to_pay_amount,
                'currency' => 'RUB',
            ],
            'confirmation' => [
                'type'       => 'redirect',
                'return_url' => url('categories'),
            ],
            'capture'      => true,
            'description'  => "Заказ #{$order->id}",
        ], uniqid('', true));
        return YookassaPayment::makeFromResponse($response);
    }
}
