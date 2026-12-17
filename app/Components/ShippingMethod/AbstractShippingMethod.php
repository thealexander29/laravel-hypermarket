<?php

namespace App\Components\ShippingMethod;

use App\Enums\ShippingMethod\ShippingMethodEnum;

abstract class AbstractShippingMethod implements ShippingMethodInterface
{
    abstract public static function make(): self;

    abstract public static function getCode(): string;

    public function isEnabledPostpay(): bool
    {
        return in_array(static::getCode(), ShippingMethodEnum::enabledPostpay(), true);
    }

    public function isEnabledPrepay(): bool
    {
        return in_array(static::getCode(), ShippingMethodEnum::enabledPrepay(), true);
    }
}
