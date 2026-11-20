<?php

namespace App\Components\PaymentMethod;

use App\Components\Payment\PaymentInterface;
use App\Components\Payment\YookassaPayment;
use App\Enums\PaymentMethod\PaymentMethodEnum;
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

    public function isPostpay(): bool
    {
        return false;
    }

    public function isPrepay(): bool
    {
        return true;
    }
}
