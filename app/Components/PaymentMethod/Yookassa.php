<?php

namespace App\Components\PaymentMethod;

use App\Components\Payment\PaymentInterface;
use App\Components\Payment\YookassaPayment;
use App\Enums\PaymentMethod\PaymentMethodEnum;
use App\Models\Transaction;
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

    public static function getCode(): string
    {
        return PaymentMethodEnum::YOOKASSA->value;
    }

    public function storePayment(Transaction $transaction): PaymentInterface
    {
        $response = self::$client->createPayment([
            'amount'       => [
                'value'    => $transaction->amount,
                'currency' => 'RUB',
            ],
            'confirmation' => [
                'type'       => 'redirect',
                'return_url' => url('categories'),
            ],
            'capture'      => true,
            'description'  => "Заказ #{$transaction->order->id}",
        ], uniqid('', true));
        return YookassaPayment::makeFromResponse($response);
    }
}
