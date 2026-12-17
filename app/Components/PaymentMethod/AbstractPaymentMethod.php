<?php

namespace App\Components\PaymentMethod;

use App\Enums\PaymentMethod\PaymentMethodEnum;

abstract class AbstractPaymentMethod implements PaymentMethodInterface
{
    abstract public static function make(): self;
    abstract public static function getCode(): string;

    public function isPostpay(): bool
    {
        return in_array(static::getCode(), PaymentMethodEnum::postpay(), true);
    }

    public function isPrepay(): bool
    {
        return in_array(static::getCode(), PaymentMethodEnum::prepay(), true);
    }
}
