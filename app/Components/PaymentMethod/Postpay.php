<?php

namespace App\Components\PaymentMethod;

use App\Enums\PaymentMethod\PaymentMethodEnum;

class Postpay extends AbstractPaymentMethod implements PaymentMethodInterface
{
    public static function make(): self
    {
        return app(self::class);
    }

    public static function getCode(): string
    {
        return PaymentMethodEnum::POSTPAY->value;
    }
}
