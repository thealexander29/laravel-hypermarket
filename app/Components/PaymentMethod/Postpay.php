<?php

namespace App\Components\PaymentMethod;

use App\Enums\PaymentMethod\PaymentMethodEnum;

class Postpay extends AbstractPaymentMethod implements PaymentMethodInterface
{
    public static function make(): self
    {
        return app(self::class);
    }

    public function isPostpay(): bool
    {
        return true;
    }

    public function isPrepay(): bool
    {
        return false;
    }
}
