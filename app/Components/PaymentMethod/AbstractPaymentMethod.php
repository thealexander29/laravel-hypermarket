<?php

namespace App\Components\PaymentMethod;

abstract class AbstractPaymentMethod implements PaymentMethodInterface
{
    abstract public static function make(): self;

    public function isPostpay(): bool
    {
        return false;
    }

    public function isPrepay(): bool
    {
        return false;
    }
}
