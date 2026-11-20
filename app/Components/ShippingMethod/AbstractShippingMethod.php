<?php

namespace App\Components\ShippingMethod;

abstract class AbstractShippingMethod implements ShippingMethodInterface
{
    abstract public static function make(): self;

    abstract public static function getCode(): string;

    public function isEnabledPostpay(): bool
    {
        return true;
    }

    public function isEnabledPrepay(): bool
    {
        return true;
    }
}
